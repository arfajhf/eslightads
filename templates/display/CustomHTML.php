<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.

}
?>
<!DOCTYPE html>
<html lang="en-US">

<head itemscope="itemscope" itemtype="http://schema.org/WebSite">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->_title() ?></title>
    <link href="//www.youtube.com" rel="preconnect dns-prefetch">
    <link href="//pagead2.googlesyndication.com" rel="preconnect dns-prefetch">
    <link href="//googleads.g.doubleclick.net" rel="preconnect dns-prefetch">
    <link href="//ad.doubleclick.net" rel="preconnect dns-prefetch">
    <link href="//i.ytimg.com" rel="preconnect dns-prefetch">
    <link href="//www.gstatic.com" rel="preconnect dns-prefetch">
    <link href="//www.google.com" rel="preconnect dns-prefetch">
    <link href="//cse.google.com" rel="preconnect dns-prefetch">
    <link href="//tpc.googlesyndication.com" rel="preconnect dns-prefetch">
    <link href="//www.google-analytics.com" rel="preconnect dns-prefetch">
    <link href="//yt3.ggpht.com" rel="preconnect dns-prefetch">
    <link href="//cdn.jsdelivr.net" rel="preconnect dns-prefetch">
    <link href="//fonts.gstatic.com" rel="preconnect dns-prefetch">
    <link href="//adservice.google.com" rel="preconnect dns-prefetch">
    <link href="//ajax.cloudflare.com" rel="preconnect dns-prefetch">
    <link href="//www.googletagmanager.com" rel="preconnect dns-prefetch">
    <link href="//partner.googleadservices.com" rel="preconnect dns-prefetch">
    <link href="//www.googletagservices.com" rel="preconnect dns-prefetch">
    <link href="//static.doubleclick.net" rel="preconnect dns-prefetch">
    <?php if (!empty($bootstrap_cdns['css'])) : ?>
        <link href="<?= $bootstrap_cdns['css'] ?>" rel="stylesheet">
    <?php endif; ?>

    <?php if (!empty($this->settings_template_builder['font_awesome']) && $this->settings_template_builder['font_awesome'] === "yes") : ?>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <?php endif; ?>
    <?php if (!empty($this->settings_template_builder['custom_css'])) : ?>
        <style>
            <?= stripslashes($this->settings_template_builder['custom_css']); ?>
        </style>
    <?php endif; ?>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
</head>

<body>

    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>
    <?php require_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-layer.php'; ?>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
