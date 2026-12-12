<?php
namespace YahnisElsts\PluginUpdateChecker\v5 {
    class PucFactory {
        public static function buildUpdateChecker(...$args) {
            $GLOBALS['factory_args']=$args;
            return $GLOBALS['checker'];
        }
    }
}
namespace {
    define('ABSPATH','/tmp/');
    define('TIGERROI_PLUGIN_FILE',dirname(__DIR__).'/tigerroi.php');
    $GLOBALS['filters']=[];
    function wp_parse_url($url,$component=-1){return parse_url($url,$component);}
    function add_filter($name,$callback,$priority=10,$args=1){$GLOBALS['filters'][$name][]=$callback;}
    function apply_filters($name,$value,...$args){foreach($GLOBALS['filters'][$name]??[] as $callback)$value=$callback($value,...$args);return $value;}
    class WP_Error {}
    function is_wp_error($value){return $value instanceof WP_Error;}
    require dirname(__DIR__).'/vendor/yahnis-elsts/plugin-update-checker/Puc/v5p7/Autoloader.php';
    new \YahnisElsts\PluginUpdateChecker\v5p7\Autoloader();
    class UpdaterTestApi extends \YahnisElsts\PluginUpdateChecker\v5p7\Vcs\GitHubApi {
        public $release; public $tag_calls=0; public $branch_calls=0; public $requests=[];
        protected function api($url,$queryParams=[]){$this->requests[]=$url;return $this->release;}
        public function getLatestTag(){$this->tag_calls++;throw new \RuntimeException('Unexpected tag fallback');}
        public function getBranch($branchName){$this->branch_calls++;throw new \RuntimeException('Unexpected branch fallback');}
    }
    $api=new UpdaterTestApi('https://github.com/arfajhf/eslightads/');
    $api->setStrategyFilterName('puc_vcs_update_detection_strategies-tigerroi');
    $api->setSlug('tigerroi');
    $GLOBALS['checker']=new class($api) {
        public $api;public $branch;
        public function __construct($api){$this->api=$api;}
        public function setBranch($branch){$this->branch=$branch;}
        public function getVcsApi(){return $this->api;}
        public function addFilter($name,$callback){add_filter('puc_'.$name.'-tigerroi',$callback);}
    };
    require $argv[1]??dirname(__DIR__).'/includes/core/class-tigerroi-updater.php';
    $updater=new TigerROI_Updater();$checks=0;
    function check($name,$condition){global $checks;if(!$condition)throw new \RuntimeException('FAIL: '.$name);$checks++;echo 'PASS: '.$name."\n";}
    function release_fixture(){return (object)[
        'tag_name'=>'v1.0.7','draft'=>false,'prerelease'=>false,'body'=>'',
        'created_at'=>'2026-12-12T00:00:00Z',
        'zipball_url'=>'https://api.github.com/repos/arfajhf/eslightads/zipball/v1.0.7',
        'assets'=>[(object)['name'=>'tigerroi-license-obfuscated.zip','download_count'=>0,'browser_download_url'=>'https://github.com/arfajhf/eslightads/releases/download/v1.0.7/tigerroi-license-obfuscated.zip']]
    ];}
    check('fixed public repository without PAT',TigerROI_Updater::github_repo()==='arfajhf/eslightads'&&TigerROI_Updater::resolve_pat()==='');
    check('factory identifies installed plugin and checks every 12h',$GLOBALS['factory_args']===['https://github.com/arfajhf/eslightads/',TIGERROI_PLUGIN_FILE,'tigerroi',12]);
    check('stable branch is main',$GLOBALS['checker']->branch==='main');
    $api->release=release_fixture();$ref=$api->chooseReference('main');
    check('actual PUC GitHub API selects complete release asset',$ref&&$ref->version==='1.0.7'&&str_ends_with($ref->downloadUrl,'/tigerroi-license-obfuscated.zip'));
    $info=(object)['version'=>'1.0.7','download_url'=>$ref->downloadUrl];
    check('valid stable release accepted',$updater->validate_release_info($info)===$info);
    foreach(['https://api.github.com/repos/arfajhf/eslightads/zipball/v1.0.7','https://github.com/arfajhf/eslightads/archive/refs/heads/main.zip','https://other.test/tigerroi-license-obfuscated.zip','https://github.com/other/repo/releases/download/v1.0.7/tigerroi-license-obfuscated.zip','https://github.com/arfajhf/eslightads/releases/download/v1.0.8/tigerroi-license-obfuscated.zip']as$url){
        check('unapproved archive/version/host rejected',$updater->validate_release_info((object)['version'=>'1.0.7','download_url'=>$url])===null);
    }
    foreach(['1.0.7-beta','1.0','v1.0.7','',null]as$version)check('nonstable version rejected',$updater->validate_release_info((object)['version'=>$version,'download_url'=>$info->download_url])===null);
    foreach(['draft','prerelease']as$key){$api->release=release_fixture();$api->release->$key=true;check($key.' is not offered',$api->chooseReference('main')===null);}
    $api->release=release_fixture();$api->release->assets=[];
    check('missing distribution ZIP cannot fall back to source/tag/branch',$api->chooseReference('main')===null&&$api->tag_calls===0&&$api->branch_calls===0);
    $api->release=release_fixture();$api->release->assets[0]->name='source.zip';
    check('wrong asset name rejected',$api->chooseReference('main')===null);
    $api->release=new WP_Error();
    check('network failure does not fall back to a branch',$api->chooseReference('main')===null&&$api->tag_calls===0&&$api->branch_calls===0);
    check('native per-plugin auto-update preference is not overridden',!isset($GLOBALS['filters']['auto_update_plugin']));
    check('no private auth header in GitHub update requests',!$api->isAuthenticationEnabled());
    echo "{$checks} updater tests passed (actual PUC release selection; no HTTP/download/install)\n";
}
