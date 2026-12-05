<?php
namespace Tests\Unit;
use App\Services\SjrProjectEstimate;
use PHPUnit\Framework\TestCase;
class SjrProjectEstimateTest extends TestCase {
 public function test_sheet_snapshot_uses_saved_layout_and_net_area(): void {
  $ref=['id'=>1,'unit'=>'sheet','unit_label'=>'Lembar','reference_price'=>325000,'sheet_length_cm'=>122,'sheet_width_cm'=>244];
  $m=['category'=>'sheet','quantity'=>5,'cut_sizes'=>[['length_cm'=>80,'width_cm'=>50,'quantity'=>3],['length_cm'=>50,'width_cm'=>40,'quantity'=>2]],'cut_layout'=>['stock_width'=>122,'stock_height'=>244,'pieces'=>array_fill(0,5,['sheet'=>0])]];
  $r=SjrProjectEstimate::material($m,$ref);
  $this->assertEquals(325000,$r['purchase']);$this->assertEquals(174684,round($r['consumed']));$this->assertEquals(150316,round($r['remainder']));
  $m['cut_layout']['pieces'][4]['sheet']=1;$this->assertEquals(650000,SjrProjectEstimate::material($m,$ref)['purchase']);
  unset($m['cut_layout']);$this->assertNull(SjrProjectEstimate::material($m,$ref)['purchase']);
 }
 public function test_bar_uses_ffd_and_keeps_missing_price_unknown(): void {
  $ref=['id'=>2,'unit'=>'btg','unit_label'=>'Batang','reference_price'=>161100,'specification_attributes'=>[['name'=>'Panjang','value'=>'600','unit'=>'cm']]];
  $m=['category'=>'profile','quantity'=>4,'cut_sizes'=>array_map(fn($n)=>['length_cm'=>$n,'quantity'=>1],[120,100,70,90])];$r=SjrProjectEstimate::material($m,$ref);
  $this->assertEquals(161100,$r['purchase']);$this->assertEquals(102030,$r['consumed']);$this->assertEquals(59070,$r['remainder']);
  $ref['reference_price']=null;$this->assertNull(SjrProjectEstimate::material($m,$ref)['purchase']);$this->assertEquals(1,SjrProjectEstimate::material($m,$ref)['purchase_quantity']);
 }
 public function test_manual_material_no_price_is_not_zero(): void {
  $r=SjrProjectEstimate::material(['quantity'=>1,'source_type'=>'new_material_request'],null);$this->assertNull($r['purchase']);$this->assertNull($r['consumed']);
 }
}
