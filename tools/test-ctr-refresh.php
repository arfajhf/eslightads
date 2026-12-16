<?php
// Endpoint -> fake WordPress SQL table -> real governor source; no live network/database.
define('ABSPATH','/tmp/');define('ARRAY_A','ARRAY_A');define('TIGERROI_DB_PREFIX','tgrroi_');
define('TIGERROI_PLUGIN_DIR',dirname(__DIR__).'/');define('TIGERROI_PLUGIN_URL','https://local.test/plugin/');define('TIGERROI_TEST_MODE_KEY','audit');
$GLOBALS['options']=[];$GLOBALS['transients']=[];$GLOBALS['calls']=[];
function get_option($k,$d=false){return $GLOBALS['options'][$k]??$d;}
function update_option($k,$v,...$args){$GLOBALS['options'][$k]=$v;}
function delete_option($k){unset($GLOBALS['options'][$k]);}
function get_transient($k){$v=$GLOBALS['transients'][$k]??null;return $v&&$v[1]>time()?$v[0]:false;}
function set_transient($k,$v,$ttl){$GLOBALS['transients'][$k]=[$v,time()+$ttl];}
function wp_parse_url($u,$p=-1){return parse_url($u,$p);}
function home_url(){return 'https://local.test';}
function add_query_arg($q,$u){return $u.'?'.http_build_query($q);}
function add_action($k,$fn){$GLOBALS['hooks'][]=$k;}
function add_filter($k,$fn){$GLOBALS['filters'][]=$k;}
function wp_safe_remote_get($u,$a){$GLOBALS['calls'][]=[$u,$a];return $GLOBALS['http'];}
function wp_remote_retrieve_response_code($r){return $r['code'];}
function wp_remote_retrieve_body($r){return $r['body'];}
function is_wp_error($r){return $r instanceof WP_Error;}
class WP_Error{}
$wpdb=new class {
 public $prefix='wp_';public $rows=[];public $writes=0;public $reads=0;public $writeFails=false;public $afterWrite=null;
 public function prepare($sql,...$args){return [$sql,$args];}
 public function get_row($q,$format){$this->reads++;if(str_contains($q[0],'WHERE subdomain')){$rows=array_values(array_filter($this->rows,fn($r)=>$r['subdomain']===$q[1][0]));usort($rows,fn($a,$b)=>$b['fetched_at']<=>$a['fetched_at']);return $rows[0]??null;}return $this->rows[$q[1][0]]??null;}
 public function replace($table,$row,$formats){if($this->writeFails)return false;$this->writes++;$this->rows[$row['identity_hash']]=$row;if($this->afterWrite)($this->afterWrite)($this,$row);return 1;}
 public function get_charset_collate(){return 'DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';}
};
require getenv('TGR_CTR_TEST_SOURCE') ?: TIGERROI_PLUGIN_DIR.'includes/features/class-tigerroi-ctr-refresh.php';
function check($name,$ok){static $n=0;if(!$ok)throw new RuntimeException('FAIL '.$name);echo 'PASS '.++$n.': '.$name."\n";}
function feed($ctr=12,$impressions=1000,$slug='landing'){return ['subdomain'=>'local.test','slug'=>$slug,'ctr_percent'=>$ctr,'impressions'=>$impressions,'clicks'=>100,'ctr_status'=>'emergency','synced_at'=>'old','cached_until'=>'old'];}
function reset_feed($data=null){global $wpdb;$wpdb->rows=[];$wpdb->writes=$wpdb->reads=0;$wpdb->writeFails=false;$wpdb->afterWrite=null;$GLOBALS['options']=[];$GLOBALS['transients']=[];$GLOBALS['calls']=[];unset($_SERVER['HTTP_HOST']);$GLOBALS['http']=['code'=>200,'body'=>json_encode($data??feed())];}
foreach([[8,1000,false],[8.49,1000,false],[8.5,50,true],[8.99,49,false],[9,49,false],[9,50,true],[12,1000,true]] as [$ctr,$imp,$emergency]){
 reset_feed(feed($ctr,$imp));$r=TigerROI_CTR_Refresh::get_status('landing');
 check("DB snapshot boundary $ctr/$imp",$r['is_emergency']===$emergency&&$r['ctr_percent']==(float)$ctr&&$wpdb->writes===1);
}
reset_feed();$r=TigerROI_CTR_Refresh::get_status('landing');
check('endpoint data persisted before reading decision',$wpdb->writes===1&&$wpdb->reads===2&&count($wpdb->rows)===1);
$row=current($wpdb->rows);check('DB stores dashboard numbers, identity and metadata',$row['subdomain']==='local.test'&&$row['slug']==='landing'&&$row['ctr_percent']===12.0&&$row['impressions']===1000&&$row['synced_at']==='old');
TigerROI_CTR_Refresh::get_status('landing');check('transient caches DB result for five minutes',count($GLOBALS['calls'])===1&&current($GLOBALS['transients'])[1]>=time()+299);
$GLOBALS['transients']=[];TigerROI_CTR_Refresh::get_status('landing');check('fresh DB snapshot works after object cache eviction',count($GLOBALS['calls'])===1&&$wpdb->writes===1);
foreach($wpdb->rows as &$stored)$stored['fetched_at']=time()-301;unset($stored);$GLOBALS['transients']=[];$GLOBALS['http']=['code'=>200,'body'=>json_encode(feed(7))];
$r=TigerROI_CTR_Refresh::get_status('landing');check('next render after five minutes refreshes DB',$r['ctr_percent']===7.0&&count($GLOBALS['calls'])===2&&$wpdb->writes===2);
reset_feed();$wpdb->afterWrite=static function($db,$row){$db->rows[$row['identity_hash']]['ctr_percent']=7;};$r=TigerROI_CTR_Refresh::get_status('landing');check('governor consumes SQL row rather than original HTTP payload',$r['ctr_percent']===7.0&&!$r['is_emergency']);
reset_feed();$_SERVER['HTTP_HOST']='LOCAL.TEST:443';TigerROI_CTR_Refresh::get_status(' LANDING ');
parse_str(parse_url($GLOBALS['calls'][0][0],PHP_URL_QUERY),$q);check('reference host/slug normalization',$q===['subdomain'=>'local.test','slug'=>'landing']);
check('bounded HTTPS request without DB credentials',$GLOBALS['calls'][0][1]['timeout']===4&&$GLOBALS['calls'][0][1]['sslverify']&&$GLOBALS['calls'][0][1]['redirection']===0);
foreach([new WP_Error(),['code'=>503,'body'=>'error'],['code'=>200,'body'=>'bad JSON'],['code'=>200,'body'=>'{}']] as $httpCase){reset_feed();$GLOBALS['http']=$httpCase;$r=TigerROI_CTR_Refresh::get_status('landing');TigerROI_CTR_Refresh::get_status('landing');check('API failure returns reference safe default for five minutes',$r['status']==='safe'&&$r['ctr_percent']===0.0&&$wpdb->writes===0&&count($GLOBALS['calls'])===1);}
reset_feed();$wpdb->writeFails=true;$r=TigerROI_CTR_Refresh::get_status('landing');check('failed database write does not pretend the snapshot was stored',$r['status']==='safe'&&$wpdb->writes===0);
reset_feed();TigerROI_CTR_Refresh::get_status('landing');$GLOBALS['http']=['code'=>200,'body'=>json_encode(feed(7,1000,'other'))];TigerROI_CTR_Refresh::get_status('other');check('different LP snapshots cannot overwrite each other',count($wpdb->rows)===2&&$wpdb->writes===2);
reset_feed();TigerROI_CTR_Refresh::get_status('landing');$before=count($GLOBALS['calls']);$badge=TigerROI_CTR_Refresh::get_status('', 'local.test');check('reference subdomain-only admin badge reads persisted LP CTR',$badge['ctr_percent']===12.0&&count($GLOBALS['calls'])===$before&&$badge['slug']==='');
// Execute the real schema creation against captured dbDelta calls.
function dbDelta($sql){$GLOBALS['ddl'][]=$sql;}
class TigerROI_AutoPost_Jobs{static function ensure_table(){}}
require TIGERROI_PLUGIN_DIR.'includes/core/class-tigerroi-schema.php';
$schema=new ReflectionClass('TigerROI_Schema');$schema->getMethod('create_tables')->invoke(null);
$ddl=implode("\n",$GLOBALS['ddl']);check('upgrade adds CTR storage and threshold columns',str_contains($ddl,'wp_tgrroi_ctr_snapshots')&&str_contains($ddl,'identity_hash char(64)')&&str_contains($ddl,'ctr_threshold_high double')&&TigerROI_Schema::VERSION===2);
check('schema uses actual WordPress charset',!str_contains($ddl,'{$charset}')&&str_contains($ddl,'COLLATE utf8mb4_unicode_ci'));
echo "CTR endpoint-to-database tests passed\n";
