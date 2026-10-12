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
            --base-color-root: #383838;
            --secondary-color-root: #f22424;
            --text-color-root: #212529;
            --gray-color-root: #a6a6a6;
        }

        body,
        html {
            background-color: var(--base-color-root) !important;
            overflow-x: hidden
        }
    </style>

</head>

<body class="d-flex flex-column min-vh-100 position-relative" style="overflow-y:auto">
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>



    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>

    <nav class="d-flex align-items-center justify-content-between mb-1 p-2 shadow top-0 w-100" style="background-color:var(--base-color-root)">
        <div>
            <svg fill="#ffffff" height="25px" viewBox="0 0 1024 1024" width="25px" xmlns="http://www.w3.org/2000/svg">
                <path d="M904 160H120c-4.4 0-8 3.6-8 8v64c0 4.4 3.6 8 8 8h784c4.4 0 8-3.6 8-8v-64c0-4.4-3.6-8-8-8zm0 624H120c-4.4 0-8 3.6-8 8v64c0 4.4 3.6 8 8 8h784c4.4 0 8-3.6 8-8v-64c0-4.4-3.6-8-8-8zm0-312H120c-4.4 0-8 3.6-8 8v64c0 4.4 3.6 8 8 8h784c4.4 0 8-3.6 8-8v-64c0-4.4-3.6-8-8-8z"></path>
            </svg>
        </div>
        <h1 class="m-0" style="color:var(--secondary-color-root)">
            Hubtiful
        </h1>
        <div>
            <svg fill="#ffffff" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"></path>
            </svg>
        </div>
    </nav>
    <section class="d-flex flex-column flex-grow-1 pb-5 w-100" style="background-color:var(--base-color-root)">
        <div class="d-grid px-2" style="padding-bottom:30px;padding-top:20px">


            <div class="shadow card col-12 mb-3" style="background-color:var(--base-color-root)">

                <div style="position:relative">
                    <div style="position: absolute; top: 10px; left: 10px; display: flex; align-items: center; z-index: 3; ">

                        <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>

                        <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 10px;">LIVE</div>
                    </div>
                    <div id="playButton" onclick="togglePlay()">
                        <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Video">
                    </div>

                    <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>
                </div>



                <div class="card-body">
                    <h5 class="card-title" style="color:#fff"> <a href="<?= $refresh_url; ?>" style="text-decoration: none;color:#fff;"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></a></h5>
                    <span class="d-flex align-items-center gap-1" style="color:var(--secondary-color-root)">
                        <svg fill="currentColor" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"></path>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"></path>
                        </svg>
                        <span>
                            <script>
                                document.write((Math.floor(Math.random() * 1_000) + 301).toLocaleString());
                            </script>K
                        </span>
                        <svg fill="none" height="16" viewBox="0 0 48 48" width="16" xmlns="http://www.w3.org/2000/svg">
                            <rect fill="white" fill-opacity="0.01"></rect>
                            <path d="M24 33C28.9706 33 33 28.9706 33 24C33 19.0294 28.9706 15 24 15C19.0294 15 15 19.0294 15 24C15 28.9706 19.0294 33 24 33Z" stroke="currentColor" fill="currentColor" stroke-width="2"></path>
                        </svg> <span>
                            Live
                        </span></span>
                </div>
            </div>


            <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                <div class="shadow card col-12 mb-3" style="background-color:var(--base-color-root)">
                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                        <img alt="" class="w-100" src="<?= $assets['url']  ?>" style="object-fit:cover;height:180px;">
                    </a>

                    <div class="card-body">
                        <h5 class="card-title" style="color:#fff"> <a href="<?= $refresh_url; ?>" style="text-decoration: none;color:#fff;"><?= $assets['caption'] ?></a></h5>
                        <span class="d-flex align-items-center gap-1" style="color:var(--secondary-color-root)">
                            <svg fill="currentColor" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"></path>
                                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"></path>
                            </svg>
                            <span>
                                <script>
                                    document.write((Math.floor(Math.random() * 1_000) + 301).toLocaleString());
                                </script>K
                            </span>
                            <svg fill="none" height="16" viewBox="0 0 48 48" width="16" xmlns="http://www.w3.org/2000/svg">
                                <rect fill="white" fill-opacity="0.01"></rect>
                                <path d="M24 33C28.9706 33 33 28.9706 33 24C33 19.0294 28.9706 15 24 15C19.0294 15 15 19.0294 15 24C15 28.9706 19.0294 33 24 33Z" stroke="currentColor" fill="currentColor" stroke-width="2"></path>
                            </svg> <span>
                                <script>
                                    document.write((Math.floor(10 * Math.random()) + 1).toLocaleString())
                                </script>days ago
                            </span></span>
                    </div>
                </div>
            <?php endforeach ?>

            <div class="d-flex justify-content-center">
                <a class="w-100 btn fw-bold" href="<?= $refresh_url; ?>" style="background-color:var(--base-color-root);border-color:var(--gray-color-root);color:#fff;text-decoration: none;">
                    More Recommendation Videos
                </a>

            </div>
        </div>
    </section>

    <footer class="fixed-bottom" style="background-color:var(--base-color-root);color:#fff;z-index:1">
        <div class="d-flex gap-1 justify-content-around p-2" style="overflow-x:hidden;border-top:4px solid var(--secondary-color-root)">
            <div class="d-flex align-items-center flex-column justify-content-center"><svg fill="currentColor" height="1.4rem" viewBox="0 0 21 21" width="1.4rem" xmlns="http://www.w3.org/2000/svg" class="flex-grow-1 flex-shrink-1">
                    <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" transform="translate(1 1)">
                        <path d="m.5 9.5 9-9 9 9"></path>
                        <path d="m2.5 7.5v7c0 1.1045695.8954305 2 2 2h10c1.1045695 0 2-.8954305 2-2v-7"></path>
                    </g>
                </svg> <span>Home</span></div>
            <div class="d-flex align-items-center flex-column justify-content-center"><svg fill="currentColor" height="2rem" viewBox="0 0 21 21" width="2rem" xmlns="http://www.w3.org/2000/svg" class="flex-grow-1 flex-shrink-1">
                    <path d="m2.5.5h6c1.1045695 0 2 .8954305 2 2v4c0 1.1045695-.8954305 2-2 2h-6c-1.1045695 0-2-.8954305-2-2v-4c0-1.1045695.8954305-2 2-2zm8 3 2.4-1.8c.4418278-.33137085 1.0686292-.2418278 1.4.2.1298221.17309617.2.38362979.2.6v4c0 .55228475-.4477153 1-1 1-.2163702 0-.4269038-.07017787-.6-.2l-2.4-1.8z" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" transform="translate(3 6)"></path>
                </svg> <span>Videos</span></div>
            <div class="d-flex align-items-center flex-column justify-content-center"><svg fill="currentColor" height="1.4rem" viewBox="0 0 16 16" width="1.4rem" xmlns="http://www.w3.org/2000/svg" class="flex-grow-1 flex-shrink-1">
                    <path d="M2.5 3.5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1zm2-2a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1zM0 13a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 16 13V6a1.5 1.5 0 0 0-1.5-1.5h-13A1.5 1.5 0 0 0 0 6zm1.5.5A.5.5 0 0 1 1 13V6a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5z"></path>
                </svg> <span>Collections</span></div>
            <div class="d-flex align-items-center flex-column justify-content-center"><svg fill="none" height="1.4rem" viewBox="0 0 24 24" width="1.4rem" xmlns="http://www.w3.org/2000/svg" class="flex-grow-1 flex-shrink-1" color="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                    <path d="M6.57757 15.4816C5.1628 16.324 1.45336 18.0441 3.71266 20.1966C4.81631 21.248 6.04549 22 7.59087 22H16.4091C17.9545 22 19.1837 21.248 20.2873 20.1966C22.5466 18.0441 18.8372 16.324 17.4224 15.4816C14.1048 13.5061 9.89519 13.5061 6.57757 15.4816Z" stroke="currentColor"></path>
                    <path d="M16.5 6.5C16.5 8.98528 14.4853 11 12 11C9.51472 11 7.5 8.98528 7.5 6.5C7.5 4.01472 9.51472 2 12 2C14.4853 2 16.5 4.01472 16.5 6.5Z" stroke="currentColor"></path>
                </svg> <span>Account</span></div>
        </div>
    </footer>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
