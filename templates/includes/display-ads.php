<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$filter_ads_display = $this->filterAdsDisplay();
$_tgr_is_delayed    = intval($this->delay_ads_seconds ?? 0) > 0;
// behaviour_cover_ads: cover layer permanen (tidak pernah di-reveal oleh footer-script).
$_tgr_is_covered    = !empty($this->cover_ads);
$_tgr_behind_cover  = $_tgr_is_delayed || $_tgr_is_covered;
?>

<?php
if ((int)(bool)$this->landing_settings['is_skeleton_preserved']) {
    get_header();
}
?>

<?php if (!empty($filter_ads_display)) : ?>

    <?php if ($_tgr_behind_cover) : ?>
        <!-- ads -->
        <script>try{document.documentElement.classList.add('tgr-cover-active');}catch(e){}</script>
        <div id="tgr-delay-ads-wrap" class="<?= esc_attr($css_class) ?> tgr-behind-cover">
            <div class="display-ads-container">
                <?php if (!empty($show_btn_close_ads)) : ?>
                    <div id="close-pop-button" style="position: fixed; right: 10px; cursor: pointer; z-index: 10000; background: transparent;">
                        <img src="<?php echo esc_url(TIGERROI_PLUGIN_URL . 'assets/images/btn_close.gif'); ?>" alt="close">
                    </div>
                <?php endif; ?>
                <?php
                $ads_to_render = array_values($filter_ads_display);
                // slot_engine v2 keeps the stored order: a code's position is its identity.
                if ($display_mode === "acak" && !$this->slotEngineV2()) {
                    shuffle($ads_to_render);
                }
                $index = 1;
                ?>
                <?php foreach ($ads_to_render as $ad) : ?>
                    <?php if (!empty($ad)) : ?>
                        <?php $topPosition = (!in_array($display_mode, ["berurutan", "acak"]) && isset($ads_positions["ads{$index}"])) ? $ads_positions["ads{$index}"] . 'px' : 'auto'; ?>
                        <div class="display-ads"<?= $this->slotEngineKAttr($index - 1) ?> style="top: <?= esc_attr($topPosition) ?>;">
                            <?= $ad ?>
                        </div>
                    <?php endif; ?>
                    <?php $index++; ?>
                <?php endforeach; ?><?= $this->slotEngineReserveHtml() ?>
            </div>
        </div>

    <?php else : ?>

        <div class="<?= esc_attr($css_class) ?>">
            <div class="display-ads-container">
                <?php if (!empty($show_btn_close_ads)) : ?>
                    <div id="close-pop-button" style="position: fixed; right: 10px; cursor: pointer; z-index: 10000; background: transparent;">
                        <img src="<?php echo esc_url(TIGERROI_PLUGIN_URL . 'assets/images/btn_close.gif'); ?>" alt="close">
                    </div>
                <?php endif; ?>
                <?php
                if ($display_mode === "acak" && !$this->slotEngineV2()) {
                    shuffle($filter_ads_display);
                }
                $index = 1;
                ?>
                <?php foreach ($filter_ads_display as $key => $ad) : ?>
                    <?php if (!empty($ad)) : ?>
                        <?php $topPosition = (!in_array($display_mode, ["berurutan", "acak"]) && isset($ads_positions["ads{$index}"])) ? $ads_positions["ads{$index}"] . 'px' : 'auto'; ?>
                        <div class="display-ads"<?= $this->slotEngineKAttr($index - 1) ?> style="top: <?= esc_attr($topPosition) ?>;">
                            <?= $ad ?>
                        </div>
                    <?php endif; ?>
                    <?php $index++; ?>
                <?php endforeach; ?><?= $this->slotEngineReserveHtml() ?>
            </div>
        </div>

    <?php endif; ?>

<?php endif; ?>
