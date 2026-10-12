<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html lang="en-US">

<head itemscope itemtype="http://schema.org/WebSite">
    <meta charset="UTF-8">
    <meta content="width=device-width,initial-scale=1" name="viewport">
    <meta content="#9a1518" name="theme-color">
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65">
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        :root {
            --bebii-secondary: #383838;
            --warna-text: #FFFFFF !important;
            --secondary-color-root: #ffa310;
            --gray-color-root: #B8B8B8;
            --warna-text: #FFFFFF;
        }

        body {
            background-color: #383838
        }
    </style>
</head>

<body>
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>
    <nav class="navbar navbar-expand-lg" style="background-color:#212529">
        <div class="px-3 container-fluid py-1">
            <div class="d-flex flex-column">
                <a class="fw-bold my-0 navbar-brand py-0" href="<?= $refresh_url; ?>" style="font-size:2rem;color:#fff">PORN HUB</a>
            </div>
            <span class="--warna-text" href="<?= $refresh_url; ?>" style="font-size:1.5rem">
                <svg height="2.5rem" viewBox="0 0 512 512" width="2.5rem" xmlns="http://www.w3.org/2000/svg" fill="var(--bebii-primary)">
                    <line style="fill:var(--bebii-primary);stroke:#fff;stroke-linecap:round;stroke-miterlimit:10;stroke-width:48px" x1="88" x2="424" y1="152" y2="152"></line>
                    <line style="fill:var(--bebii-primary);stroke:#fff;stroke-linecap:round;stroke-miterlimit:10;stroke-width:48px" x1="88" x2="424" y1="256" y2="256"></line>
                    <line style="fill:var(--bebii-primary);stroke:#fff;stroke-linecap:round;stroke-miterlimit:10;stroke-width:48px" x1="88" x2="424" y1="360" y2="360"></line>
                </svg>
            </span>
        </div>
    </nav>
    <div class="container" style="margin-top:10px;margin-bottom:30px;padding-right:0;padding-left:0;color:var(--warna-text)">
        <div class="border-0 card col-12 mb-1 mt-3" style="background-color:var(--bebii-secondary)">
            <div style="position: relative; z-index: 10;">
                <div id="playButton" onclick="togglePlay()">
                    <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Video">
                </div>
                <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>
            </div>
            <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#FFFFFF;">
                <div class="text card-body" style="color:var(--warna-text)">
                    <div class="d-flex justify-content-between">
                        <h1 class="card-title" style="font-size:18px"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></h1>
                    </div>
                    <span><i class="bi bi-eye-fill"></i> <?= number_format(rand(1000000, 9999999)) ?> views</span>
                    <p></p>
                </div>
            </a>
        </div>

        <div class="d-flex flex-column w-100 --warna-text flex-grow-1">

            <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#FFFFFF;">
                    <div class="d-flex flex-column w-100 pt-4 px-3">
                        <div class="d-flex w-100 flex-row justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="position-relative">
                                    <svg height="2.5rem" viewBox="0 0 384 512" width="2.5rem" xmlns="http://www.w3.org/2000/svg" class="py-1 border border-3 border-white bottom-50 position-absolute ps-1 rounded-circle start-50" style="margin-left:-20px;margin-bottom:-20px">
                                        <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" fill="#efefef" />
                                    </svg>
                                    <img alt="" class="" height="100px" src="<?= $assets['url'] ?>" style="max-width:150px;aspect-ratio:16/9;object-fit:cover" width="100px">
                                </div>
                                <div class="d-flex flex-column align-items-start justify-content-start"><span class="fw-bold ps-3"><?= $assets['caption'] ?></span><span class="ps-3"><?= number_format(rand(10, 99)) ?>:<?= number_format(rand(10, 20)) ?></span></div>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach ?>
        </div>


    </div>
    <footer class="mt-4 py-3" style="background-color:var(--bebii-secondary);color:var(--warna-text)">
        <ul class="border-bottom justify-content-center mb-3 nav pb-3">
            <li class="nav-item"><a class="nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>" style="color:var(--bebii-primary)">Home</a></li>
            <li class="nav-item"><a class="nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>" style="color:var(--bebii-primary)">Features</a></li>
            <li class="nav-item"><a class="nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>" style="color:var(--bebii-primary)">Pricing</a></li>
            <li class="nav-item"><a class="nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>" style="color:var(--bebii-primary)">FAQs</a></li>
            <li class="nav-item"><a class="nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>" style="color:var(--bebii-primary)">About</a></li>
        </ul>
        <p class="text-center">©HUB</p>
    </footer>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
