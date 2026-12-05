<?php
namespace App\Services;
use Illuminate\Validation\ValidationException;
final class SjrTechnicalReadiness
{
    public static function checks(array $item, ?object $draft): array
    {
        $result = [];
        foreach (['material','process','lead','notes'] as $key) {
            if (!$draft) { $result[$key] = 'Draft belum tersimpan.'; continue; }
            try { self::validateSection($key,$item,$draft); $result[$key] = null; }
            catch (ValidationException $e) { $messages=$e->errors(); $result[$key] = array_values($messages)[0][0] ?? 'Data belum valid.'; }
        }
        return $result;
    }
    private static function validateSection(string $key,array $item,object $draft): void
    {
        if ($key === 'material') {
            $materials = json_decode($draft->materials_json,true,512,JSON_THROW_ON_ERROR);
            if (!is_array($materials) || count($materials)<1) throw ValidationException::withMessages(['finalize'=>'Item '.$item['index'].': material wajib diisi.']);
                foreach ($materials as $materialIndex => $m) {
                    $context = 'Item '.$item['index'].' · Material '.($materialIndex+1).' ('.(is_array($m)?($m['name']??'tanpa nama'):'tidak valid').'): ';
                    if (! is_array($m) || trim((string) ($m['name'] ?? '')) === '' || ! is_numeric($m['quantity'] ?? null) || (float) $m['quantity'] <= 0) {
                        throw ValidationException::withMessages(['finalize' => $context.'nama material dan quantity wajib valid.']);
                    }
                    if (($m['source_type'] ?? null) === 'new_material_request') {
                        if (trim((string) ($m['spec'] ?? '')) === '') {
                            throw ValidationException::withMessages(['finalize' => $context.'spesifikasi material baru wajib diisi.']);
                        }
                        continue;
                    }
                    if (trim((string) ($m['unit'] ?? '')) === '') {
                        throw ValidationException::withMessages(['finalize' => $context.'satuan material MM-05 wajib valid.']);
                    }
                    $category = $m['category'] ?? null;
                    if (in_array($category,['sheet','profile'],true) && isset($m['cut_settings'])) {
                        $settings = $m['cut_settings'];
                        if (! is_array($settings) || ! is_numeric($settings['kerf_cm'] ?? null) || (float) $settings['kerf_cm'] < 0 || (float) $settings['kerf_cm'] > 5 || ! is_numeric($settings['edge_margin_cm'] ?? null) || (float) $settings['edge_margin_cm'] < 0 || (float) $settings['edge_margin_cm'] > 50) {
                            throw ValidationException::withMessages(['finalize' => $context.'pengaturan kerf atau margin tidak valid.']);
                        }
                    }
                    $required = ['sheet' => ['thickness_mm', 'length_cm', 'width_cm'], 'profile' => ['profile_size', 'length_m'], 'pipe' => ['diameter', 'length_m'], 'cable' => ['cable_type', 'length_m'], 'liquid' => ['variant', 'volume_l'], 'hardware' => ['type'], 'other' => ['description']];
                    if ($category !== null && ! isset($required[$category])) {
                        throw ValidationException::withMessages(['finalize' => $context.'jenis material tidak dikenal.']);
                    }
                    if ($category !== null) {
                        $attributes = $m['attributes'] ?? [];
                        if (! is_array($attributes)) {
                            throw ValidationException::withMessages(['finalize' => $context.'atribut material tidak valid.']);
                        }
                        $attributes = self::resolvedAttributes($m,$attributes,$context);
                        foreach ($required[$category] as $key) {
                            if (trim((string) ($attributes[$key] ?? '')) === '') {
                                throw ValidationException::withMessages(['finalize' => $context.'spesifikasi '.(self::LABELS[$key] ?? $key).' belum diisi.']);
                            }
                        }
                        $custom = $m['custom_attributes'] ?? [];
                        if (! is_array($custom) || count($custom) > 10) {
                            throw ValidationException::withMessages(['finalize' => $context.'atribut tambahan material tidak valid.']);
                        }
                        $names = [];
                        foreach ($custom as $attribute) {
                            $name = mb_strtolower(trim((string) ($attribute['name'] ?? '')));
                            $value = trim((string) ($attribute['value'] ?? ''));
                            if ($name === '' || $value === '' || isset($names[$name])) {
                                throw ValidationException::withMessages(['finalize' => $context.'atribut tambahan kosong atau duplikat.']);
                            }
                            $names[$name] = true;
                        }
                    } elseif (trim((string) ($m['spec'] ?? '')) === '') {
                        throw ValidationException::withMessages(['finalize' => $context.'spesifikasi material legacy tidak lengkap.']);
                    }
                }
        } elseif ($key === 'process') {
            $processes=json_decode($draft->processes_json,true,512,JSON_THROW_ON_ERROR);
            if (!is_array($processes)) throw ValidationException::withMessages(['finalize'=>'Item '.$item['index'].': data Proses/Jasa tidak valid.']);
            if (count($processes) === 0 && !self::noProcess($draft)) throw ValidationException::withMessages(['finalize'=>'Item '.$item['index'].': isi Proses/Jasa atau pilih Tidak memerlukan Proses/Jasa, lalu simpan draft.']);
            if (count($processes) > 0 && self::noProcess($draft)) throw ValidationException::withMessages(['finalize'=>'Item '.$item['index'].': pilihan tanpa Proses/Jasa bertentangan dengan daftar proses.']);
                foreach ($processes as $proc) {
                    if (! is_array($proc) || trim((string) ($proc['name'] ?? '')) === '' || trim((string) ($proc['unit'] ?? '')) === '' || ! is_numeric($proc['quantity'] ?? null) || (float) $proc['quantity'] <= 0 || ! is_numeric($proc['unit_price'] ?? null) || (float) $proc['unit_price'] < 0) {
                        throw ValidationException::withMessages(['finalize' => 'Item '.$item['index'].': nama, satuan, jumlah, dan harga Proses/Jasa wajib valid.']);
                    }
                }
        } elseif ($key === 'lead') {
                if (! is_numeric($draft->leadtime_days ?? null) || (int) $draft->leadtime_days < 1 || (int) $draft->leadtime_days > 3650 || (float) $draft->leadtime_days != (int) $draft->leadtime_days) {
                    throw ValidationException::withMessages(['finalize' => 'Item '.$item['index'].': lead time wajib diisi antara 1 sampai 3650 hari.']);
                }
        } elseif ($key === 'notes') {
                // Catatan opsional; sanitasi tetap dilakukan saat penyimpanan draft.
        }
    }

    private const LABELS = ['thickness_mm'=>'Ketebalan (mm)','length_cm'=>'Panjang potongan (cm)','width_cm'=>'Lebar potongan (cm)','profile_size'=>'Ukuran profil','length_m'=>'Panjang (m)','diameter'=>'Diameter','cable_type'=>'Jenis kabel','variant'=>'Varian','volume_l'=>'Volume (L)','type'=>'Jenis','description'=>'Deskripsi'];

    // The server captures MM-05 snapshots at draft save. Never substitute stock dimensions for cut dimensions.
    private static function resolvedAttributes(array $m,array $attributes,string $context): array
    {
        $id=(int)($m['material_variant_id']??0);
        if (!$id) return $attributes;
        $snapshot=$m['mm05_snapshot']??[];
        if (!is_array($snapshot) || (int)($snapshot['id']??0)!==$id || ($snapshot['unit']??null)!==($m['unit']??null)) {
            throw ValidationException::withMessages(['finalize'=>$context.'referensi MM-05 tidak cocok. Pilih ulang material dan simpan draft.']);
        }
        $aliases=[
            'thickness_mm'=>['ketebalan','thickness','tebal','thickness_mm'],
            'profile_size'=>['ukuran','ukuran profil','profile size','profile_size','size','dimensi'],
            'diameter'=>['diameter','diameter luar','outer diameter'],
            'cable_type'=>['jenis kabel','tipe kabel','cable type','cable_type'],
            'variant'=>['varian','variant'], 'volume_l'=>['volume','volume_l','isi'],
            'type'=>['jenis','tipe','type'], 'description'=>['deskripsi','description'],
            'length_m'=>['panjang','length','length_m'],
        ];
        $master=[];
        foreach (($snapshot['specification_attributes']??[]) as $a) {
            if (!is_array($a)) continue;
            $name=mb_strtolower(trim((string)($a['name']??'')));
            $value=trim((string)($a['value']??''));
            if ($value==='') continue;
            foreach ($aliases as $key=>$names) {
                if (!in_array($name,$names,true)) continue;
                if (in_array($key,['thickness_mm','length_m','volume_l'],true)) {
                    $unit=mb_strtolower(trim((string)($a['unit']??'')));
                    $factor=match($key) {
                        'thickness_mm'=>match($unit){'mm','milimeter','millimeter'=>1,'cm','sentimeter','centimeter'=>10,'m','meter'=>1000,default=>null},
                        'length_m'=>match($unit){'mm','milimeter','millimeter'=>0.001,'cm','sentimeter','centimeter'=>0.01,'m','meter','metre'=>1,default=>null},
                        'volume_l'=>match($unit){'l','liter','litre'=>1,'ml','mililiter','milliliter'=>0.001,default=>null},
                    };
                    $number=str_replace(',','.',$value);
                    if ($factor===null || !is_numeric($number) || !is_finite((float)$number) || (float)$number<=0) continue;
                    $value=(string)((float)$number*$factor);
                }
                if (isset($master[$key]) && $master[$key]!==$value) throw ValidationException::withMessages(['finalize'=>$context.'spesifikasi master '.self::LABELS[$key].' ambigu.']);
                $master[$key]=$value;
            }
        }
        if (isset($master['thickness_mm']) && trim((string)($attributes['thickness_mm']??''))!=='') {
            $requested=str_replace(',','.',(string)$attributes['thickness_mm']);
            if (!is_numeric($requested) || abs((float)$requested-(float)$master['thickness_mm'])>0.00001) throw ValidationException::withMessages(['finalize'=>$context.'ketebalan berbeda dari MM-05. Pilih ulang material dan simpan draft.']);
        }
        $category=$m['category']??null;
        $cuts=$m['cut_sizes']??[];
        if (in_array($category,['sheet','profile'],true) && $cuts) {
            $sum=0;
            foreach ($cuts as $c) {
                if (!is_array($c)) throw ValidationException::withMessages(['finalize'=>$context.'data potongan tidak valid.']);
                foreach ($category==='sheet'?['length_cm','width_cm','quantity']:['length_cm','quantity'] as $field) {
                    $v=$c[$field]??null;
                    if (!is_numeric($v)||!is_finite((float)$v)||(float)$v<=0||($field==='quantity'&&(float)$v!=(int)$v)) throw ValidationException::withMessages(['finalize'=>$context.'ukuran atau jumlah potongan tidak valid.']);
                }
                $sum+=(int)$c['quantity'];
            }
            if ($sum!=(float)$m['quantity']) throw ValidationException::withMessages(['finalize'=>$context.'jumlah potongan tidak sesuai draft.']);
            $attributes['length_cm']=(string)$cuts[0]['length_cm'];
            if ($category==='sheet') $attributes['width_cm']=(string)$cuts[0]['width_cm'];
            if ($category==='profile') $attributes['length_m']=(string)($cuts[0]['length_cm']/100);
        }
        if ($category==='other' && trim((string)($snapshot['spec']??''))!=='') $master['description']=$master['description']??$snapshot['spec'];
        foreach ($master as $key=>$value) {
            if ($key==='length_m' && $category==='profile') continue; // stock length is not requested cut length
            if (trim((string)($attributes[$key]??''))==='') $attributes[$key]=$value;
        }
        return $attributes;
    }

    public static function noProcess(?object $draft): bool { return in_array($draft->no_process_required ?? false, [true,1,'1','t'], true); }
    public static function optional(string $key, ?object $draft): bool {
        if (!$draft) return false;
        return ($key === 'notes' && trim((string)($draft->instructions ?? '')) === '') || ($key === 'process' && self::noProcess($draft) && json_decode($draft->processes_json,true) === []);
    }
    public static function revision($drafts): string {
        $rows=[];foreach($drafts as $d){$rows[(int)$d->sjr_job_item_id]=[(string)$d->id,(string)$d->saved_at,$d->materials_json,$d->processes_json,$d->leadtime_days,$d->leadtime_note,$d->instructions,$d->instructions_html??null,$d->notes_attachments_json??null,self::noProcess($d)];}ksort($rows);return hash('sha256',json_encode($rows,JSON_THROW_ON_ERROR));
    }
    public static function ready(array $checks): bool { return !array_filter($checks,fn($v)=>$v!==null); }
}
