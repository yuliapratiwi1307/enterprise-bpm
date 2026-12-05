<?php
namespace App\Services;
final class SjrProjectEstimate
{
    private static function positive($v): bool { return is_numeric($v) && is_finite((float)$v) && (float)$v>0; }
    public static function material(array $m, ?array $ref): array
    {
        $saved=$m['mm05_snapshot']??null;
        if (is_array($saved) && $saved) {
            $same=$ref && ($saved['id']??null)==($ref['id']??null) && ($saved['unit']??null)===($ref['unit']??null) && ($saved['spec']??null)===($ref['spec']??null) && ($saved['sheet_length_cm']??null)==($ref['sheet_length_cm']??null) && ($saved['sheet_width_cm']??null)==($ref['sheet_width_cm']??null) && ($saved['specification_attributes']??[])==($ref['specification_attributes']??[]);
            $ref=$same?array_replace($saved,$ref):$saved;
        }
        $price=$ref['reference_price']??null;
        $price=is_numeric($price)&&is_finite((float)$price)&&(float)$price>=0?(float)$price:null;
        $r=['unit_price'=>$price,'supplier'=>$ref['price_vendor']??null,'effective_from'=>$ref['price_valid_from']??null,'unit'=>$ref['unit_label']??($m['unit']??null),'purchase_quantity'=>null,'purchase'=>null,'consumed'=>null,'remainder'=>null];
        if (!$ref || !self::positive($m['quantity']??null)) return $r;
        $cuts=$m['cut_sizes']??[];$count=null;$fraction=null;
        $category=$m['category']??null;
        $isBar=preg_match('/\bbatang\b/i',(string)($ref['unit_label']??$ref['unit']??''))||strtolower((string)($ref['unit']??''))==='btg';
        if ($category==='sheet' && !$isBar) {
            $w=(float)($ref['sheet_length_cm']??0);$h=(float)($ref['sheet_width_cm']??0);
            if ($w<=0||$h<=0||!$cuts) return $r;
            $area=0; $pieces=0;
            foreach($cuts as $c){if(!self::positive($c['length_cm']??null)||!self::positive($c['width_cm']??null)||!self::positive($c['quantity']??null))return $r;$area+=$c['length_cm']*$c['width_cm']*$c['quantity'];$pieces+=$c['quantity'];}
            $fraction=$area/($w*$h);
            $layout=$m['cut_layout']??[];
            if(count($layout['pieces']??[])==(int)$pieces && (float)($layout['stock_width']??0)===$w && (float)($layout['stock_height']??0)===$h && $pieces>0){$count=max(array_column($layout['pieces'],'sheet'))+1;if($count<$fraction-1e-8)$count=null;}
        } elseif ($isBar) {
            $length=null;
            foreach($ref['specification_attributes']??[] as $a){if(!preg_match('/panjang|length/i',(string)($a['name']??'')))continue;$n=str_replace(',','.',(string)($a['value']??''));$factor=match(strtolower(trim((string)($a['unit']??'')))){'mm','milimeter','millimeter'=>0.1,'cm','sentimeter','centimeter'=>1,'m','meter','metre'=>100,'km','kilometer'=>100000,default=>null};if($factor!==null&&self::positive($n))$length=(float)$n*$factor;break;}
            if(!$length||!$cuts)return $r;
            $kerf=(float)($m['cut_settings']['kerf_cm']??0);$margin=(float)($m['cut_settings']['edge_margin_cm']??0);$capacity=$length-2*$margin;
            if($kerf<0||$kerf>5||$margin<0||$margin>50||$capacity<=$kerf)return $r;
            $segments=[];$net=0;$pieces=0;
            foreach($cuts as $c){$q=$c['quantity']??0;$p=$c['length_cm']??0;if(!self::positive($p)||!self::positive($q)||(int)$q!=$q||($pieces+=$q)>2500)return $r;$net+=$p*$q;for($i=0;$i<$q;$i++){ $left=(float)$p;while($left>1e-7){if(count($segments)>=5000)return $r;$part=min($left,$capacity-$kerf);$segments[]=$part;$left-=$part;}}}
            rsort($segments,SORT_NUMERIC);$bars=[];foreach($segments as $segment){$placed=false;foreach($bars as &$used){if($used+$segment+$kerf<=$capacity+1e-8){$used+=$segment+$kerf;$placed=true;break;}}unset($used);if(!$placed)$bars[]=$segment+$kerf;}
            $count=count($bars);$fraction=$net/$length;
        } elseif (!$cuts && $category!=='profile') { $count=(float)$m['quantity'];$fraction=$count; }
        $r['purchase_quantity']=$count;
        if($price!==null){$r['purchase']=$count!==null?$count*$price:null;$r['consumed']=$fraction!==null?$fraction*$price:null;$r['remainder']=$r['purchase']!==null&&$r['consumed']!==null?max(0,$r['purchase']-$r['consumed']):null;}
        return $r;
    }
    /**
     * Reprice frozen material consumption when the offer can use the same cutting plan and unit.
     */
    public static function alternativeConsumedCost(array $material, object $offer): ?float
    {
        if (($material['source_type'] ?? null) === 'new_material_request') {
            $basis = self::newMaterialOfferBasis($material, $offer);
            return $basis && self::positive($offer->alternative_unit_price ?? null)
                ? (float) $material['quantity'] / $basis['quantity'] * (float) $offer->alternative_unit_price
                : null;
        }

        $reference = $material['procurement_reference'] ?? [];
        $normalized = static fn ($value): string => mb_strtolower(trim((string) $value));
        $unit = $normalized($reference['unit'] ?? null);
        $spec = $normalized($material['spec'] ?? null);
        $offerUnit = $normalized($offer->alternative_unit ?? null);

        if ($unit === '' || ($offerUnit !== '' && $unit !== $offerUnit)
            || $spec === '' || $spec !== $normalized($offer->alternative_spec ?? null)
            || $normalized($material['name'] ?? null) !== $normalized($offer->alternative_name ?? null)
            || !self::positive($reference['unit_price'] ?? null)
            || !self::positive($offer->alternative_unit_price ?? null)
            || !is_numeric($reference['consumed'] ?? null)
            || (float) $reference['consumed'] < 0) {
            return null;
        }

        return (float) $reference['consumed'] / (float) $reference['unit_price']
            * (float) $offer->alternative_unit_price;
    }

    private static function newMaterialOfferBasis(array $material, object $offer): ?array
    {
        $quantity = $material['quantity'] ?? null;
        $unit = trim((string) ($material['unit'] ?? ''));
        $offerUnit = trim((string) ($offer->alternative_unit ?? ''));
        if (!self::positive($quantity) || $offerUnit === '' || !empty($material['cut_sizes'])) {
            return null;
        }

        $basisQuantity = 1.0;
        $basisUnit = $offerUnit;
        $hasPackageQuantity = preg_match('/^(\d+(?:[.,]\d+)?)\s+([\p{L}]+)$/u', $offerUnit, $package) === 1;
        if ($hasPackageQuantity) {
            $basisQuantity = (float) str_replace(',', '.', $package[1]);
            $basisUnit = $package[2];
        }

        $fromSpec = $unit === '';
        if ($fromSpec) {
            $spec = trim((string) ($material['spec'] ?? ''));
            if (!$hasPackageQuantity
                || !preg_match('/(?:^|\s)(\d+(?:[.,]\d+)?)\s+([\p{L}]+)$/u', $spec, $requirement)
                || (float) str_replace(',', '.', $requirement[1]) !== (float) $quantity) {
                return null;
            }
            $unit = $requirement[2];
        }

        if (!self::positive($basisQuantity) || mb_strtolower($unit) !== mb_strtolower($basisUnit)) {
            return null;
        }

        return ['quantity' => $basisQuantity, 'unit' => $unit, 'fromSpec' => $fromSpec];
    }

    public static function consumedCostAtRate(array $reference, mixed $rate, ?string $unit): ?float
    {
        $referenceUnit = trim((string) ($reference['unit'] ?? ''));
        $consumed = $reference['consumed'] ?? null;
        if ($referenceUnit === '' || strcasecmp($referenceUnit, trim($unit ?? '')) !== 0
            || !self::positive($reference['unit_price'] ?? null) || !self::positive($rate)
            || !is_numeric($consumed) || !is_finite((float) $consumed) || $consumed < 0) {
            return null;
        }

        return (float) $consumed / (float) $reference['unit_price'] * (float) $rate;
    }

    public static function verifiedItemPreview(array $frozen, array $review, array $proposals): array
    {
        $totals = ['material' => 0.0, 'services' => 0.0, 'missing' => [], 'assumedUnits' => [], 'materialRows' => [], 'serviceRows' => []];
        foreach (array_values($frozen['materials'] ?? []) as $index => $material) {
            $submitted = $review['materials'][$index] ?? [];
            $reference = $material['procurement_reference'] ?? [];
            $verification = $submitted['verification'] ?? [];
            $proposal = $proposals[$index] ?? null;
            $name = $material['name'] ?? 'Material '.($index + 1);
            $cost = null;
            $displayUnit = $material['unit'] ?? $reference['unit'] ?? null;
            $reason = 'Biaya material terpakai belum tersedia';

            if ($proposal?->status === 'PENDING') {
                $reason = 'Usulan belum diputuskan';
            } elseif ($proposal?->status === 'APPROVED') {
                $cost = self::alternativeConsumedCost($material, $proposal);
                if (($material['source_type'] ?? null) === 'new_material_request') {
                    $basis = self::newMaterialOfferBasis($material, $proposal);
                    $reason = 'Satuan kebutuhan Production dan satuan penawaran belum dapat dicocokkan';
                    if ($cost !== null && $basis) {
                        $displayUnit = $basis['unit'];
                        if ($basis['fromSpec']) {
                            $totals['assumedUnits'][] = $name.' · Satuan kebutuhan dibaca dari spesifikasi Production';
                        }
                    }
                }
                if ($cost !== null && trim((string) ($proposal->alternative_unit ?? '')) === '') {
                    $totals['assumedUnits'][] = $name.' · Tarif diasumsikan per '.$reference['unit'];
                }
            } elseif (($verification['availability'] ?? null) !== 'unavailable') {
                $cost = self::consumedCostAtRate($reference, $verification['unit_price'] ?? null, $verification['purchase_unit'] ?? null);
            }

            if ($cost === null || !is_finite($cost)) {
                $totals['missing'][] = $name.' · '.$reason;
                $cost = null;
            } else {
                $totals['material'] += $cost;
            }

            $totals['materialRows'][] = [
                'name' => $name,
                'cuts' => $material['cut_sizes'] ?? [],
                'quantity' => $material['quantity'] ?? null,
                'unit' => $displayUnit,
                'cost' => $cost,
                'reason' => $cost === null ? $reason : null,
            ];
        }

        foreach (array_values($frozen['processes'] ?? []) as $index => $process) {
            $price = $review['processes'][$index]['verification']['unit_price'] ?? null;
            $quantity = $process['quantity'] ?? null;
            $name = $process['name'] ?? 'Proses / Jasa';
            $validPrice = is_numeric($price) && is_finite((float) $price) && $price >= 0;
            $cost = $validPrice && self::positive($quantity) ? (float) $price * (float) $quantity : null;
            if ($cost === null) {
                $totals['missing'][] = $name.' · Tarif atau jumlah kebutuhan belum tersedia';
            } else {
                $totals['services'] += $cost;
            }
            $totals['serviceRows'][] = [
                'name' => $name,
                'quantity' => $quantity,
                'unit' => $process['unit'] ?? null,
                'rate' => $validPrice ? $price : null,
                'cost' => $cost,
            ];
        }

        return $totals;
    }

    public static function totals(array $items, $drafts, array $catalog, ?object $final): array
    {
        $frozen=[];foreach(json_decode($final->technical_snapshot_json??'[]',true)?:[] as $i)$frozen[$i['item_id']]=$i;
        $totals=array_fill_keys(['purchase','remainder','consumed','internal','external','other','technical'],0.0);$unknown=array_fill_keys(array_keys($totals),0);$rows=[];
        foreach($items as $item){$d=$drafts[$item['item_id']]??null;$row=array_fill_keys(array_keys($totals),0.0);$missing=array_fill_keys(array_keys($totals),0);$materials=json_decode($d->materials_json??'[]',true)?:[];$processes=json_decode($d->processes_json??'[]',true)?:[];
            foreach($materials as $i=>$m){$r=$final?($frozen[$item['item_id']]['materials'][$i]['procurement_reference']??[]):self::material($m,$catalog[(int)($m['material_variant_id']??0)]??null);foreach(['purchase','remainder','consumed'] as $k){if(!isset($r[$k]))$missing[$k]++;else $row[$k]+=$r[$k];}}
            foreach($processes as $p){$k=match($p['work_type']??''){'internal'=>'internal','external'=>'external',default=>'other'};if(!is_numeric($p['unit_price']??null)||!self::positive($p['quantity']??null))$missing[$k]++;else $row[$k]+=$p['unit_price']*$p['quantity'];}
            if(!$materials)foreach(['purchase','remainder','consumed'] as $k)$missing[$k]++;
            if(!$processes)foreach(['internal','external','other'] as $k)$missing[$k]++;
            $row['technical']=$row['consumed']+$row['internal']+$row['external']+$row['other'];$missing['technical']=$missing['consumed']+$missing['internal']+$missing['external']+$missing['other'];
            foreach($totals as $k=>$v){$totals[$k]+=$row[$k];$unknown[$k]+=$missing[$k];}
            $rows[]=['name'=>$item['name'],'amounts'=>$row,'unknown'=>$missing];
        }
        return ['totals'=>$totals,'unknown'=>$unknown,'rows'=>$rows];
    }
}
