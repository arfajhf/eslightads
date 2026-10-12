<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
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
            --base-color-root: #e5e5e5;
            --secondary-color-root: rgba(22, 195, 36, 0.824);

        }

        body,
        html {
            background-color: var(--base-color-root);
            overflow-x: hidden
        }

        .pagination {
            --bs-pagination-color: black;
            --bs-pagination-bg: var(--base-color-root);
            --bs-pagination-border-width: 0;
            --bs-pagination-active-color: var(--base-color-root);
            --bs-pagination-active-bg: var(--secondary-color-root);
            --bs-pagination-disabled-color: black;
            --bs-pagination-disabled-bg: var(--base-color-root);
            --bs-pagination-hover-color: var(--secondary-color-root);
            --bs-pagination-hover-bg: var(--base-color-root);
            --bs-pagination-focus-color: var(--secondary-color-root);
            --bs-pagination-focus-bg: var(--base-color-root);
            --bs-pagination-focus-box-shadow: var(--secondary-color-root)
        }
    </style>
</head>

<body class="position-relative min-vh-100">
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>
    <div class="container" style="margin-bottom:30px;padding-right:0;padding-left:0">
        <nav class="bg-white navbar navbar-expand-lg shadow">
            <div class="px-3 container-fluid py-1">
                <div class="d-flex flex-column">
                    <a class="my-0 py-0 fw-bold navbar-brand" href="<?= $refresh_url; ?>" style="font-size:2rem">123MOVIES</a>
                    <span class="my-0 py-0 fs-6">Watch Your Favorite Movies Online</span>
                </div>
                <a class="text-dark" href="<?= $refresh_url; ?>" style="font-size:1.5rem"><span class="navbar-toggler-icon"></span></a>
            </div>
        </nav>
        <section class="d-flex container container-fluid justify-content-between py-3">
            <a class="text-white btn rounded-1" href="<?= $refresh_url; ?>" style="background-color:var(--secondary-color-root)">Movies </a>
            <a class="text-white btn rounded-1" href="<?= $refresh_url; ?>" style="background-color:var(--secondary-color-root)">FILTER</a>
        </section>

        <div style="position: relative; z-index: 10;">

            <div style="position: absolute; top: 10px; left: 10px; display: flex; align-items: center; z-index: 3; ">

                <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>

                <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 10px;">LIVE</div>
            </div>
            <div id="playButton" onclick="togglePlay()">
                <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Video">
            </div>

            <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>
        </div>


        <section class="d-flex container container-fluid justify-content-center flex-column flex-grow-1">
            <main class="row row-cols-2 row-cols-sm-3">
                <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>

                    <a class="text-decoration-none border-0 card p-2 rounded-3" href="<?= $refresh_url; ?>" style="background-color:transparent">
                        <div class="rounded-3 overflow-hidden position-relative text-wrap">
                            <img alt="" class="rounded-3 img-fluid" src="<?= $assets['url'] ?>" style="object-fit:cover;aspect-ratio:3/4">
                            <span class="d-flex align-items-center badge bg-warning position-absolute rounded-1 text-dark z-1" style="top:3%;right:3%">HD</span>
                            <div class="text-white text-center overflow-hidden position-absolute px-1 w-100 z-1" style="bottom:3%;text-overflow:ellipsis;box-shadow:0 0 20px 20px rgba(0,0,0,.8) inset,0 3px 20px 20px rgba(0,0,0,.8)"><?= $assets['caption'] ?></div>
                        </div>
                    </a>

                <?php endforeach; ?>

            </main>
        </section>
        <section class="d-flex container container-fluid justify-content-center pt-4">
            <nav aria-label="...">
                <ul class="pagination">
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                    <li class="page-item active"><a class="page-link" href="<?= $refresh_url; ?>">1</a></li>
                    <li class="page-item"><a class="page-link" href="<?= $refresh_url; ?>">2</a></li>
                    <li class="page-item"><a class="page-link" href="<?= $refresh_url; ?>">3</a></li>
                    <li class="page-item disabled"><a class="page-link" href="<?= $refresh_url; ?>">...</a></li>
                    <li class="page-item"><a class="page-link" href="<?= $refresh_url; ?>">33</a></li>
                    <li class="page-item"><a class="page-link" href="<?= $refresh_url; ?>">Next</a></li>
                </ul>
            </nav>
        </section>

        <footer class="bg-dark mt-4 py-3">
            <ul class="border-bottom justify-content-center mb-3 nav pb-3">
                <li class="nav-item"><a class="text-white nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>">Home</a></li>
                <li class="nav-item"><a class="text-white nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>">Features</a></li>
                <li class="nav-item"><a class="text-white nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>">Pricing</a></li>
                <li class="nav-item"><a class="text-white nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>">FAQs</a></li>
                <li class="nav-item"><a class="text-white nav-link px-2 text-decoration-none" href="<?= $refresh_url; ?>">About</a></li>
            </ul>
            <p class="text-white text-center">© 2024 123Movies, Inc</p>
        </footer>
    </div>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
