<?php
// Request-time governor must retire, not reschedule, the old background jobs.
ob_start();require __DIR__.'/test-ctr-refresh.php';ob_end_clean();
$GLOBALS['removed_hooks']=[];
function wp_unschedule_hook($hook){$GLOBALS['removed_hooks'][]=$hook;}
reset_feed();
$GLOBALS['options']['tigerroi_ctr_sync_cursor']=12;
$GLOBALS['options']['tigerroi_ctr_sync_worker']='old';
$governor=new TigerROI_CTR_Refresh();$governor->retire_background_polling();
check('old jobs unscheduled', $GLOBALS['removed_hooks']===[TigerROI_CTR_Refresh::CRON_HOOK,TigerROI_CTR_Refresh::BATCH_HOOK]);
check('old worker and cursor removed',!isset($GLOBALS['options']['tigerroi_ctr_sync_cursor'])&&!isset($GLOBALS['options']['tigerroi_ctr_sync_worker']));
$governor->retire_background_polling();
check('migration runs once',count($GLOBALS['removed_hooks'])===2);
check('no replacement background polling registered',!in_array('cron_schedules',$GLOBALS['filters']??[],true)&&!in_array(TigerROI_CTR_Refresh::CRON_HOOK,$GLOBALS['hooks']??[],true));
echo "Governor cron migration tests passed\n";
