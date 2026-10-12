<?php
if (!defined('ABSPATH')) {
    exit; 
}
?> 

<!-- Image -->
<?php if ($this->landing_settings['template_file'] === 'UniversalLongScreenshot') : ?>
<div class="full-width-image" style="position: relative; z-index: 10;">
    <?php
    $universal_image_urls = json_decode($this->landing_settings['universal_image_urls'] ?? '[]', true);

    $randomImage = !empty($universal_image_urls)
        ? $universal_image_urls[array_rand($universal_image_urls)]
        : TIGERROI_PLUGIN_URL . 'assets/images/long_screenshot.webp';

    // cover_ads: klik screenshot tidak boleh reload/navigate
    $lp_img = '<img src="' . $randomImage . '" class="img-fluid" style="display:block; width:100%;">';
    ?>
    <?php if (!empty($this->cover_ads)) : ?>
        <?= $lp_img; ?>
    <?php else : ?>
        <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#FFFFFF;"><?= $lp_img; ?></a>
    <?php endif ?>
</div>
<?php endif ?>

<!-- Video -->
<?php
$floatingVideo = ($this->landing_settings['template_file'] === 'UniversalLongScreenshot' || $this->landing_settings['template_file'] === 'CustomHTML') ? $this->landing_settings['videos_floating_option'] === 'on' : $this->settings_template_builder['floating_video']  === 'yes';
$floatingVideoUrl = $this->getRandomVideoUrl();
?>

<?php if ($floatingVideo && !empty($floatingVideoUrl)) : ?>
<div class="video-container my-video" style="position: fixed; opacity: 1; width: 100%; z-index: 20; top: 35%; display: flex; justify-content: center; align-items: center;">

    <div id="closeButton" style="position: absolute; top: 1px; right: 2px; cursor: pointer; z-index: 2; background: transparent; display: none;">
        <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/btn_close.gif" alt="close">
    </div>

    <div style="position: absolute; top: 10px; left: 10px; display: flex; align-items: center; z-index: 3; ">

        <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>

        <!-- <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 10px;"> -->
        <!--     LIVE -->
        <!-- </div> -->
    </div>

    <div id="videoLoadingSpinner"></div>

    <div id="playButton" style="display:none;" onclick="togglePlay()">
        <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/play_video_icon.png" alt="Play Video">
    </div>

    <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>

</div>
<?php endif ?>

<?php if($this->landing_settings['template_file'] === 'CustomHTML') : ?>
    <?php if (!empty($this->settings_template_builder['html'])) : ?>
        <?= $this->replaceRandomPlaceholders(stripslashes($this->settings_template_builder['html'])); ?>
    <?php else : ?>
        <h1>tidak ada konten</h1>
    <?php endif ?>

     <?php if (!empty($this->settings_template_builder['jquery']) && $this->settings_template_builder['jquery'] === "yes") : ?>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <?php endif; ?>

    <?php if (!empty($bootstrap_cdns['js_bundle'])) : ?>
        <script src="<?= $bootstrap_cdns['js_bundle'] ?>"></script>
    <?php endif; ?>

    <?php if (!empty($this->settings_template_builder['custom_js'])) : ?>
        <script>
            <?= stripslashes($this->settings_template_builder['custom_js']); ?>
        </script>
    <?php endif; ?>
<?php endif ?>
