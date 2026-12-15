<?php
// No live WordPress, network, or SQL writes. Actual scheduler + decision methods run against fakes.
define('TIGERROI_DB_PREFIX', 'tgrroi_');
define('ARRAY_A', 'ARRAY_A');
$GLOBALS['events'] = []; $GLOBALS['scheduled_calls'] = []; $GLOBALS['schedule_fails'] = false;
function wp_next_scheduled($hook) { return $GLOBALS['events'][$hook]['time'] ?? false; }
function wp_schedule_event($time, $schedule, $hook) {
    $GLOBALS['scheduled_calls'][] = [$time,$schedule,$hook];
    $GLOBALS['events'][$hook] = ['time'=>$time,'schedule'=>$schedule]; return true;
}
function wp_schedule_single_event($time, $hook) {
    if ($GLOBALS['schedule_fails']) return false;
    $GLOBALS['events'][$hook] = ['time'=>$time,'schedule'=>false]; return true;
}
function delete_option($key) { unset($GLOBALS['options'][$key]); }
// Import the existing HTTP/WordPress fakes and regression suite without printing its output.
ob_start(); require __DIR__ . '/test-ctr-refresh.php'; ob_end_clean();
$wpdb = new class {
    public $prefix = 'wp_'; public $options = 'wp_options'; public $last_error = ''; public $rows = []; public $queries = [];
    public function prepare($sql,...$args) { return [$sql,$args]; }
    public function query($query) {
        [$sql,$args]=$query; [$key,$value]=$args;
        if (($GLOBALS['options'][$key]??null)===$value) unset($GLOBALS['options'][$key]);
    }
    public function get_results($query,$format) {
        [$sql,$args]=$query; $this->queries[]=$query;
        if ($this->last_error !== '') return [];
        [$cursor,$limit]=$args;
        $rows=array_values(array_filter($this->rows,static function($r) use($cursor){return $r['id']>$cursor&&$r['status']===1&&$r['slug']!=='';}));
        usort($rows,static function($a,$b){return $a['id']<=>$b['id'];});
        return array_slice($rows,0,$limit);
    }
};
$cron=new TigerROI_CTR_Refresh();
function reset_scheduler(array $rows=[]): void {
    global $wpdb;
    reset_feed();$wpdb->rows=$rows;$wpdb->queries=[];$wpdb->last_error='';
    $GLOBALS['events']=[];$GLOBALS['scheduled_calls']=[];$GLOBALS['schedule_fails']=false;
    $GLOBALS['http']=static function($url){parse_str(parse_url($url,PHP_URL_QUERY),$query);$d=feed(12,'emergency');$d['slug']=$query['slug'];return ['code'=>200,'body'=>json_encode($d)];};
}
function rows($count): array {
    $rows=[];for($id=1;$id<=$count;$id++)$rows[]=['id'=>$id,'slug'=>'lp-'.$id,'status'=>1];return $rows;
}
reset_scheduler();
$schedules=$cron->cron_schedules(['existing'=>['interval'=>300]]);
check('cron recurrence is 600s and preserves other schedules',$schedules['tigerroi_ctr_ten_minutes']['interval']===600&&$schedules['existing']['interval']===300);
$cron->ensure_schedule();$cron->ensure_schedule();
check('upgrade automatically registers one recurring event',count($GLOBALS['scheduled_calls'])===1&&isset($GLOBALS['events'][TigerROI_CTR_Refresh::CRON_HOOK]));
$next=wp_next_scheduled(TigerROI_CTR_Refresh::CRON_HOOK);
check('server schedule aligns to ten-minute UTC/WIB boundaries',$next>time()&&$next<=time()+600&&$next%600===0);
reset_scheduler();$cron->run_scheduled_sync();
check('no LP means no HTTP request or continuation',count($GLOBALS['calls'])===0&&!isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]));
check('worker lock released on empty scan',!isset($GLOBALS['options']['tigerroi_ctr_sync_worker']));
reset_scheduler(rows(7));$wpdb->rows[]=['id'=>8,'slug'=>'inactive','status'=>0];$wpdb->rows[]=['id'=>9,'slug'=>'','status'=>1];
$cron->run_scheduled_sync();
check('background job fetches CTR without any page/controller',count($GLOBALS['calls'])===5);
check('worker bounds HTTP work to five LPs per batch',get_option('tigerroi_ctr_sync_cursor')===5&&isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]));
check('SQL selects active LPs in cursor order',strpos($wpdb->queries[0][0],'wp_tgrroi_landings')!==false&&strpos($wpdb->queries[0][0],'status = 1')!==false&&$wpdb->queries[0][1]===[0,6]);
$cron->run_scheduled_sync();
check('dispatcher does not start another scan while continuation queued',count($GLOBALS['calls'])===5);
unset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]);$cron->run_scheduled_batch();
check('continuation covers remaining active LPs',count($GLOBALS['calls'])===7);
check('completed scan clears cursor and stops continuation',!isset($GLOBALS['options']['tigerroi_ctr_sync_cursor'])&&!isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]));
$before=count($GLOBALS['calls']);$decision=TigerROI_CTR_Refresh::decision('lp-1');
check('visitor uses background snapshot without refetching',$decision['status']==='emergency'&&count($GLOBALS['calls'])===$before);
$cron->run_scheduled_sync();
check('next recurring run refetches even if visitor cache is fresh',count($GLOBALS['calls'])===$before+5);
reset_scheduler(rows(1));
$lp_lock='tgr_ctr_'.md5(TigerROI_CTR_Refresh::API_URL."\nlocal.test\nlp-1\n600\nctr-auto-v5").'_lock';
$GLOBALS['options'][$lp_lock]=(time()+15).':other-request';
$cron->run_scheduled_sync();
check('locked LP queues short retry without advancing cursor',count($GLOBALS['calls'])===0&&get_option('tigerroi_ctr_sync_cursor')===0&&wp_next_scheduled(TigerROI_CTR_Refresh::BATCH_HOOK)<=time()+5);
check('locked LP retry releases global worker lease',!isset($GLOBALS['options']['tigerroi_ctr_sync_worker']));
unset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]);$cron->run_scheduled_batch();
check('continued contention retains pending LP and queues another retry',count($GLOBALS['calls'])===0&&get_option('tigerroi_ctr_sync_cursor')===0&&wp_next_scheduled(TigerROI_CTR_Refresh::BATCH_HOOK)!==false);
unset($GLOBALS['options'][$lp_lock],$GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]);$cron->run_scheduled_batch();
check('released LP lock recovers on continuation and completes scan',count($GLOBALS['calls'])===1&&!isset($GLOBALS['options']['tigerroi_ctr_sync_cursor'])&&!isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]));
reset_scheduler(rows(1));$GLOBALS['options'][$lp_lock]=(time()+15).':other-request';$GLOBALS['schedule_fails']=true;$cron->run_scheduled_sync();
check('failed lock retry scheduling preserves LP for next root event',get_option('tigerroi_ctr_sync_cursor')===0&&!isset($GLOBALS['options']['tigerroi_ctr_sync_worker']));
unset($GLOBALS['options'][$lp_lock]);$GLOBALS['schedule_fails']=false;$cron->run_scheduled_sync();
check('root event recovers locked LP after retry scheduling failure',count($GLOBALS['calls'])===1&&!isset($GLOBALS['options']['tigerroi_ctr_sync_cursor']));
reset_scheduler(rows(1));$GLOBALS['options']['tigerroi_ctr_sync_worker']=(time()+45).':other-owner';$cron->run_scheduled_batch();
check('overlapping workers cannot both fetch',count($GLOBALS['calls'])===0);
$GLOBALS['options']['tigerroi_ctr_sync_worker']=(time()-1).':abandoned';$cron->run_scheduled_batch();
check('crashed worker lease is recovered',count($GLOBALS['calls'])===1&&!isset($GLOBALS['options']['tigerroi_ctr_sync_worker']));
reset_scheduler(rows(1));$GLOBALS['http']=static function($url)use($cron){$cron->run_scheduled_batch();$d=feed(12,'emergency');$d['slug']='lp-1';return ['code'=>200,'body'=>json_encode($d)];};$cron->run_scheduled_batch();
check('reentrant job is blocked by global worker lock',count($GLOBALS['calls'])===1);
reset_scheduler(rows(1));$GLOBALS['http']=new WP_Error();$cron->run_scheduled_batch();$decision=TigerROI_CTR_Refresh::decision('lp-1');
check('background network failure stops refresh and shares negative cache',$decision['status']==='unavailable'&&$decision['pollAfterSeconds']===600&&count($GLOBALS['calls'])===1);
check('network failure releases worker and LP locks',count($GLOBALS['options'])===1);
$GLOBALS['http']=static function(){ $d=feed(12,'emergency');$d['slug']='lp-1';return ['code'=>200,'body'=>json_encode($d)];};$cron->run_scheduled_sync();
check('next scheduled run can recover a cached API failure',count($GLOBALS['calls'])===2&&TigerROI_CTR_Refresh::decision('lp-1')['status']==='emergency');
reset_scheduler(rows(7));$GLOBALS['options']['tigerroi_ctr_sync_cursor']=3;$wpdb->last_error='temporary SQL error';$cron->run_scheduled_batch();
check('DB error preserves progress and releases lock',get_option('tigerroi_ctr_sync_cursor')===3&&!isset($GLOBALS['options']['tigerroi_ctr_sync_worker'])&&count($GLOBALS['calls'])===0);
reset_scheduler(rows(7));$GLOBALS['schedule_fails']=true;$cron->run_scheduled_sync();
check('schedule failure preserves progress for next root event',get_option('tigerroi_ctr_sync_cursor')===5&&!isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]));
$GLOBALS['schedule_fails']=false;$cron->run_scheduled_sync();
check('next root event resumes unfinished cursor',count($GLOBALS['calls'])===7&&!isset($GLOBALS['options']['tigerroi_ctr_sync_cursor']));
reset_scheduler(rows(7));$GLOBALS['http']=static function($url){delete_option('tigerroi_ctr_sync_worker');parse_str(parse_url($url,PHP_URL_QUERY),$q);$d=feed(12,'emergency');$d['slug']=$q['slug'];return ['code'=>200,'body'=>json_encode($d)];};$cron->run_scheduled_batch();
check('deactivation/lease loss cannot recreate continuation',count($GLOBALS['calls'])===1&&!isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK])&&!isset($GLOBALS['options']['tigerroi_ctr_sync_cursor']));
foreach (['includes/class-tigerroi-deactivator.php','uninstall.php'] as $file) {
    $source=file_get_contents(dirname(__DIR__).'/'.$file);
    check('cleanup removes recurring and batch jobs: '.$file,strpos($source,"wp_unschedule_hook('tigerroi_ctr_sync_event')")!==false&&strpos($source,"wp_unschedule_hook('tigerroi_ctr_sync_batch')")!==false&&strpos($source,"delete_option('tigerroi_ctr_sync_cursor')")!==false);
}
echo "Scheduler tests passed (no browser, database, or actual API required)\n";
