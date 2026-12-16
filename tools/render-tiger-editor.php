<?php
ob_start();require __DIR__.'/test-ctr-refresh.php';ob_end_clean();
class TigerROI_Helpers{static function get_subdomain_ctr_status($host='',$slug=''){return TigerROI_CTR_Refresh::get_status($slug,$host);}}
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function selected($a,$b){if($a===$b)echo 'selected';}
reset_feed(feed(12));TigerROI_CTR_Refresh::get_status('landing');
$_SERVER['HTTP_HOST']='local.test';
$data=['slug'=>'landing','auto_refresh_option'=>$argv[1]??'auto_safe_ctr','ctr_threshold_high'=>9,'ctr_threshold_low'=>5];$min_refresh=4;$max_refresh=9;
$s=file_get_contents(TIGERROI_PLUGIN_DIR.'admin/views/LandingPage/tigerroi-edit-landing.php');
$a=strpos($s,'                                <select id="auto_refresh"');$b=strpos($s,'</select>',$a)+strlen('</select>');$dropdown=substr($s,$a,$b-$a);
$a=strpos($s,'                            <label class="block mb-2 text-sm font-semibold !text-slate-700 dark:!text-slate-300">Rentang Waktu Refresh Otomatis');$b=strpos($s,'<button type="button" id="ntb-nos-btn"',$a);$b=strrpos(substr($s,0,$b),'                        <div');$panel=substr($s,$a,$b-$a);
ob_start();eval('?>'.$dropdown.$panel);$html=ob_get_clean();file_put_contents($argv[2],'<html><head><meta charset="utf-8"></head><body>'.$html.'</body></html>');
