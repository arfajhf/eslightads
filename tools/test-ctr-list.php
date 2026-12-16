<?php
ob_start();require __DIR__.'/test-ctr-refresh.php';ob_end_clean();
$wpdb=new class {
 public $prefix='wp_';public $queries=[];public $rows=[];
 function prepare($sql,...$args){return [$sql,$args];}
 function get_results($q,$format){$this->queries[]=$q;return $this->rows;}
};
$GLOBALS['calls']=[];$_SERVER['HTTP_HOST']='LOCAL.TEST:443';
check('empty landing list does not query snapshots',TigerROI_CTR_Refresh::saved_snapshots([])===[]&&count($wpdb->queries)===0);
$wpdb->rows=[['slug'=>'zero','ctr_percent'=>'0','fetched_at'=>time()],['slug'=>'high','ctr_percent'=>'16.9','fetched_at'=>time()-400]];
$rows=TigerROI_CTR_Refresh::saved_snapshots(['zero',' HIGH ','zero']);
check('all rows use one SQL query and no API requests',count($wpdb->queries)===1&&count($GLOBALS['calls'])===0);
check('query is scoped to normalized host and requested slugs',$wpdb->queries[0][1]===[hash('sha256',"local.test\nzero"),hash('sha256',"local.test\nhigh")]);
check('zero CTR is preserved as data',isset($rows['zero'])&&(float)$rows['zero']['ctr_percent']===0.0);
$wpdb->rows=null;check('missing table/query failure renders empty state',TigerROI_CTR_Refresh::saved_snapshots(['zero'])===[]);
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function esc_html($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function number_format_i18n($n,$d){return number_format($n,$d,',','.');}
function wp_date($format,$time){return gmdate($format,$time);}
$s=file_get_contents(TIGERROI_PLUGIN_DIR.'admin/views/LandingPage/tigerroi-landing-page.php');$a=strpos($s,'<?php $ctr_snapshot =');$b=strpos($s,'<td class="px-6 py-5 text-center">',$a);$cell=substr($s,$a,$b-$a);
foreach([['missing',null,'Belum ada data'],['zero',['ctr_percent'=>0,'fetched_at'=>time()],'0,00%'],['high',['ctr_percent'=>16.9,'fetched_at'=>time()],'16,90%'],['stale',['ctr_percent'=>16.9,'fetched_at'=>time()-400],'Data lama']] as [$slug,$snapshot,$expected]){
 $row=['slug'=>$slug];$ctr_snapshots=$snapshot===null?[]:[$slug=>$snapshot];ob_start();eval('?>'.$cell);$html=ob_get_clean();check('render list snapshot '.$slug,str_contains($html,$expected));
}
echo "CTR list-column tests passed\n";
