<?php
// Exercise the actual legacy HTTP endpoint mappings, followed by the real SQL model.
// No WordPress boot or external HTTP request; DB fake enforces threshold NOT NULL.
define('ABSPATH','/tmp/');define('TIGERROI_DB_PREFIX','tgrroi_');
ini_set('error_log','/tmp/tiger-landing-api-test.log');
function sanitize_text_field($s){return trim(strip_tags((string)$s));}
function sanitize_textarea_field($s){return trim(strip_tags((string)$s));}
function esc_url_raw($s){return $s;}
require dirname(__DIR__).'/api/landing_page/template.landing.php';
$db=new class{
 public $prefix='wp_';public $insert_id=42;public $last_error='';public $written=[];
 function write($row){$this->written=$row;foreach(['ctr_threshold_high','ctr_threshold_low']as$key)if($row[$key]===null){$this->last_error="Column '$key' cannot be null";return false;}return 1;}
 function insert($table,$row){return $this->write($row);}
 function update($table,$row,$where){return $this->write($row);}
};
$checks=0;
foreach(['create','update']as$endpoint){
 $source=file_get_contents(dirname(__DIR__).'/api/landing_page/'.$endpoint.'.landing.php');
 $start=strpos($source,$endpoint==='create'?'$template->slug = $data->slug;':'$template->id = (int)$landing_page_id;');
 $end=strpos($source,$endpoint==='create'?'// Ambil data dari input':'// Panggil method update',$start);
 $mapping=substr($source,$start,$end-$start);
 foreach([[],['ctr_threshold_high'=>'12.5','ctr_threshold_low'=>'4.5'],['ctr_threshold_high'=>0,'ctr_threshold_low'=>0]]as$thresholds){
  $template=new Template($db);$payload=array_merge(['slug'=>'test-lp','title'=>'Test LP','title_option'=>'manual','description_option'=>'custom','template_name'=>'Universal','template_file'=>'Universal (Long Screenshot)','auto_refresh_option'=>'auto_safe_ctr'],$thresholds);
  $data=$endpoint==='create'?(object)$payload:$payload;$landing_page_id=42;$slug_to_check='test-lp';
  eval($mapping);
  $ok=$endpoint==='create'?$template->create():$template->update();
  $high=(float)($thresholds['ctr_threshold_high']??9);$low=(float)($thresholds['ctr_threshold_low']??5);
  if(!$ok||$db->written['ctr_threshold_high']!==$high||$db->written['ctr_threshold_low']!==$low)throw new RuntimeException($endpoint.' mapping failed: '.$db->last_error.' '.json_encode($db->written));
  $checks++;echo "PASS $endpoint thresholds $high/$low\n";
 }
}
$template=new Template($db);$row=(new ReflectionClass('Template'))->getMethod('get_all_properties_as_array')->invoke($template);
if($row['ctr_threshold_high']!==9.0||$row['ctr_threshold_low']!==5.0)throw new RuntimeException('model defaults must not be NULL');
echo (++$checks)." legacy landing API checks passed\n";
