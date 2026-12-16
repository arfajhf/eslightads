<?php
// Compare the reference template itself, not a rewritten approximation of its rules.
ob_start();require __DIR__.'/test-ctr-refresh.php';ob_end_clean();
function esc_js($s){return addslashes((string)$s);}
class TigerROI_Helpers { static function get_subdomain_ctr_status($host='',$slug=''){return TigerROI_CTR_Refresh::get_status($slug,$host);} }
require TIGERROI_PLUGIN_DIR.'includes/features/class-tigerroi-landing-manager.php';
$local=file_get_contents(TIGERROI_PLUGIN_DIR.'templates/includes/footer-script.php');
function block($s,$start,$end){$a=strpos($s,$start);$b=strpos($s,$end,$a);return substr($s,$a,$b-$a);}
$reference=file_get_contents(__DIR__.'/fixtures/tiger-governor-reference.php');
$actual=block($local,'    // behaviour shaping optimization','    if (closeVideoButton)');
check('governor executor is byte-identical to supplied TigerROI reference',$reference===$actual);
check('blank refresh executor is byte-identical',file_get_contents(__DIR__.'/fixtures/tiger-blank-reference.php')===block($local,'    // ── Hide blank slots','    // ── Hitung tayangan'));
$native='/home/arfaj/Downloads/Plugin-TIgerroi-main-des-26/Plugin-TIgerroi-main/templates/includes/footer-script.php';
if(is_file($native))check('committed fixture matches original user file',block(file_get_contents($native),'    // behaviour shaping optimization','    if (closeVideoButton)')===$reference);
$reflection=new ReflectionClass('TigerROI_Landing_Manager');$manager=$reflection->newInstanceWithoutConstructor();
$reflection->getProperty('slug')->setValue($manager,'landing');
$render=Closure::bind(function($template){$refresh_url='https://local.test/landing?auto_refresh=1';ob_start();eval('?>'.$template);return ob_get_clean();},$manager,'TigerROI_Landing_Manager');
$fixtures=[];
$cases=[
 ['name'=>'safe','mode'=>'auto_safe_ctr','ctr'=>8,'imp'=>1000],
 ['name'=>'low','mode'=>'auto_safe_ctr','ctr'=>8.5,'imp'=>50],
 ['name'=>'insufficient','mode'=>'auto_safe_ctr','ctr'=>8.5,'imp'=>49],
 ['name'=>'nine-low-impressions','mode'=>'auto_safe_ctr','ctr'=>9,'imp'=>49],
 ['name'=>'high','mode'=>'auto_safe_ctr','ctr'=>15.24,'imp'=>39447],
 ['name'=>'manual-zero','mode'=>'on_load','ctr'=>8,'imp'=>1000],
 ['name'=>'manual-custom','mode'=>'on_load','ctr'=>8,'imp'=>1000,'timer'=>'25-30'],
 ['name'=>'off','mode'=>'off','ctr'=>12,'imp'=>1000],
 ['name'=>'cap','mode'=>'auto_safe_ctr','ctr'=>12,'imp'=>1000,'hops'=>3],
 ['name'=>'test-off','mode'=>'off','ctr'=>8,'imp'=>1000,'test'=>true,'max'=>0],
 ['name'=>'custom-high','mode'=>'auto_safe_ctr','ctr'=>9,'imp'=>49,'high'=>20],
 ['name'=>'emergency-overrides-high','mode'=>'auto_safe_ctr','ctr'=>8.5,'imp'=>50,'high'=>20],
 ['name'=>'low-unused','mode'=>'auto_safe_ctr','ctr'=>8,'imp'=>1000,'low'=>99],
];
foreach($cases as $case){
 $reflection->getProperty('landing_settings')->setValue($manager,['auto_refresh_option'=>$case['mode'],'timer_auto_refresh'=>$case['timer']??'0-0','max_refresh'=>$case['max']??3,'ctr_threshold_high'=>$case['high']??9,'ctr_threshold_low'=>$case['low']??5]);
 $reflection->getProperty('refresh_hops')->setValue($manager,$case['hops']??0);
 $_GET=isset($case['test'])?['test_mode'=>'audit']:[];
 reset_feed(feed($case['ctr'],$case['imp']));srand(123);$expected=$render($reference);
 reset_feed(feed($case['ctr'],$case['imp']));srand(123);$js=$render($actual);
 check('rendered reference parity '.$case['name'],$expected===$js);
 $fixtures[]=['name'=>$case['name'],'js'=>$js];
}
if(isset($argv[1]))file_put_contents($argv[1],json_encode($fixtures));
check('server SQL counter is byte-identical to TigerROI',file_get_contents(__DIR__.'/fixtures/tiger-hop-counter.txt')===block(file_get_contents(TIGERROI_PLUGIN_DIR.'includes/core/class-tigerroi-helpers.php'),'public static function get_ip_counts(','public static function check_ads_alert'));
$source=file_get_contents(TIGERROI_PLUGIN_DIR.'includes/features/class-tigerroi-landing-manager.php');
check('server-hop counter is stored and restored with session',str_contains($source,"\$_SESSION['refresh_hops'] = \$this->refresh_hops;")&&str_contains($source,"\$this->refresh_hops = (int) (\$_SESSION['refresh_hops'] ?? 0);")&&str_contains($source,"isset(\$_GET['_arf'])"));
check('slot refresh follows reference governor gate',str_contains($local,'&& empty($tgr_should_refresh)')&&!str_contains($local,'window.__tgrPageRefreshPending'));
echo "TigerROI template parity tests passed\n";
