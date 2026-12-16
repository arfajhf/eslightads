<?php
ob_start();require __DIR__.'/test-ctr-refresh.php';ob_end_clean();
function sanitize_text_field($s){return trim(strip_tags((string)$s));}
function sanitize_textarea_field($s){return trim(strip_tags((string)$s));}
function esc_url_raw($s){return $s;}
require TIGERROI_PLUGIN_DIR.'api/landing_page/template.landing.php';
require TIGERROI_PLUGIN_DIR.'includes/core/class-tigerroi-settings-service.php';
$method=(new ReflectionClass('TigerROI_Settings_Service'))->getMethod('map_landing');
$dataMethod=(new ReflectionClass('Template'))->getMethod('get_all_properties_as_array');
foreach(['auto_safe_ctr','on_load','off'] as $mode){
 $model=new Template($wpdb);$method->invoke(null,$model,['auto_refresh_option'=>$mode,'timer_auto_refresh'=>'25-30','ctr_threshold_high'=>'12.5','ctr_threshold_low'=>'4.5'],'landing');$row=$dataMethod->invoke($model);
 check('mode/timer/thresholds survive actual DB model mapping '.$mode,$row['auto_refresh_option']===$mode&&$row['timer_auto_refresh']==='25-30'&&$row['ctr_threshold_high']===12.5&&$row['ctr_threshold_low']===4.5);
}
echo "CTR settings persistence tests passed\n";
