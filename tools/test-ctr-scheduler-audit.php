<?php
// Audit regression cases. Nonzero exit means the documented scheduler gaps persist.
ob_start();require __DIR__ . '/test-ctr-scheduler.php';ob_end_clean();
$failures=[];
// Probe 1: the per-LP HTTP lease exists but its former worker is no longer running.
reset_scheduler(rows(1));
$key='tgr_ctr_'.md5(TigerROI_CTR_Refresh::API_URL."\nlocal.test\nlp-1\n600\nctr-auto-v5").'_lock';
$GLOBALS['options'][$key]=(time()+15).':stale-owner';
$cron->run_scheduled_sync();
if (count($GLOBALS['calls'])===0&&!isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK])) $failures[]='A skipped checking/locked LP has no retry queued';
echo json_encode(['probe'=>'LP lease still held','http_calls'=>count($GLOBALS['calls']),'continuation_queued'=>isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK]),'cursor'=>get_option('tigerroi_ctr_sync_cursor',null),'result'=>isset($GLOBALS['events'][TigerROI_CTR_Refresh::BATCH_HOOK])?'Locked LP retained for retry':'Locked LP skipped without retry'],JSON_PRETTY_PRINT),"\n";
// Probe 2: same production scheduler with an injectable clock, no source edits.
function ctr_audit_now(){return $GLOBALS['audit_now'];}
$src=file_get_contents(dirname(__DIR__).'/includes/features/class-tigerroi-ctr-refresh.php');
$src=str_replace('class TigerROI_CTR_Refresh {','class TigerROI_CTR_Refresh_Audit {',$src);
$src=str_replace('time()','ctr_audit_now()',$src);
eval(substr($src,5));
$base=time()-time()%600;
foreach([5,56] as $count){
 reset_scheduler(rows($count));$GLOBALS['audit_now']=$base;$fetches=[];
 $GLOBALS['http']=static function($url)use(&$fetches){parse_str(parse_url($url,PHP_URL_QUERY),$q);$fetches[$q['slug']][]=$GLOBALS['audit_now'];$d=feed(12,'emergency');$d['slug']=$q['slug'];$d['synced_at']=gmdate('Y-m-d\TH:i:s\Z',$GLOBALS['audit_now']);$d['cached_until']=gmdate('Y-m-d\TH:i:s\Z',$GLOBALS['audit_now']+600);return ['code'=>200,'body'=>json_encode($d)];};
 $audit=new TigerROI_CTR_Refresh_Audit();$audit->ensure_schedule();
 // Simulate system cron waking WordPress every minute, using chronological due snapshots.
 for($elapsed=60;$elapsed<=2400;$elapsed+=60){
  $GLOBALS['audit_now']=$base+$elapsed;
  $due=array_filter($GLOBALS['events'],static function($e){return $e['time']<=$GLOBALS['audit_now'];});
  uasort($due,static function($a,$b){return $a['time']<=>$b['time'];});
  foreach($due as $hook=>$event){
   unset($GLOBALS['events'][$hook]);
   if($event['schedule']!==false)$GLOBALS['events'][$hook]=['time'=>$event['time']+600,'schedule'=>$event['schedule']];
   if($hook===TigerROI_CTR_Refresh::CRON_HOOK)$audit->run_scheduled_sync();else $audit->run_scheduled_batch();
  }
 }
 $times=$fetches['lp-1']??[];$gaps=[];for($i=1;$i<count($times);$i++)$gaps[]=$times[$i]-$times[$i-1];
 if(count($gaps)&&max($gaps)>600)$failures[]='With '.$count.' active LPs, fetch gap becomes '.max($gaps).' seconds';
 echo json_encode(['probe'=>'minute-based hosting cron + LP batches','active_LPs'=>$count,'first_LP_fetch_offsets'=>array_map(static function($t)use($base){return $t-$base;},$times),'first_LP_gaps_seconds'=>$gaps,'max_gap'=>count($gaps)?max($gaps):null],JSON_PRETTY_PRINT),"\n";
}

foreach($failures as $failure) echo "FAIL AUDIT: ".$failure."\n";
exit($failures ? 1 : 0);
