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
            --secondary-color-root: #ffa310;
            --gray-color-root: #B8B8B8;
            --warna-text: #FFFFFF;
        }

        body,
        html {
            background-color: var(--base-color-root) !important;
            overflow-x: hidden
        }

        .pagination {
            --bs-pagination-color: white !important;
            --bs-pagination-bg: var(--base-color-root) !important;
            --bs-pagination-border-width: 1px !important;
            --bs-pagination-active-border-color: var(--secondary-color-root) !important;
            --bs-pagination-active-color: white !important;
            --bs-pagination-active-bg: var(--base-color-root) !important;
            --bs-pagination-border-color: transparent !important;
            --bs-pagination-disabled-border-color: transparent !important;
            --bs-pagination-disabled-color: gray !important;
            --bs-pagination-disabled-bg: var(--base-color-root) !important;
            --bs-pagination-hover-color: var(--secondary-color-root) !important;
            --bs-pagination-hover-bg: var(--base-color-root) !important;
            --bs-pagination-focus-color: var(--secondary-color-root) !important;
            --bs-pagination-focus-bg: var(--base-color-root) !important;
            --bs-pagination-focus-box-shadow: var(--secondary-color-root) !important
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
    <nav class="bg-dark navbar navbar-expand-lg shadow">
        <div class="py-1 container-fluid px-3">
            <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                <svg height="25px" viewBox="0 0 448 512" width="25px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z" fill="var(--secondary-color-root)" />
                </svg>
            </a>
            <h1 class="--warna-text fw-bold my-0 navbar-brand py-0" style="font-size:2rem">
                <span class="p-1 mx-1 rounded-2 text-dark" style="background-color:var(--secondary-color-root)"> <a href="<?= $refresh_url; ?>" class="text-dark" style="text-decoration: none; background-color:var(--secondary-color-root)">CORNHUB</a> </span>
            </h1>
            <div class="d-flex align-items-center gap-3 justify-content-center">
                <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                    <svg height="25px" viewBox="0 0 512 512" width="25px" xmlns="http://www.w3.org/2000/svg">
                        <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" fill="var(--gray-color-root)" />
                    </svg> <svg height="35px" viewBox="0 0 448 512" width="35px" xmlns="http://www.w3.org/2000/svg" class="p-1 rounded-circle" style="background-color:var(--gray-color-root)">
                        <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z" />
                    </svg>
                </a>
            </div>
        </div>
    </nav>
    <section class="d-flex gap-2 --warna-text mt-3 overflow-hidden ps-3 text-nowrap w-100">
        <a href="<?= $refresh_url; ?>" style="text-decoration: none;" class="bg-dark border border-secondary fw-bold px-3 py-2 rounded-5 text-warning">Gangbang </a>
        <a href="<?= $refresh_url; ?>" style="text-decoration: none;" class="bg-dark border border-secondary fw-bold px-3 py-2 rounded-5 text-warning">Blowjob </a>
        <a href="<?= $refresh_url; ?>" style="text-decoration: none;" class="bg-dark border border-secondary fw-bold px-3 py-2 rounded-5 text-warning">MILF </a>
        <a href="<?= $refresh_url; ?>" style="text-decoration: none;" class="bg-dark border border-secondary fw-bold px-3 py-2 rounded-5 text-warning">Anal </a>
        <a href="<?= $refresh_url; ?>" style="text-decoration: none;" class="bg-dark border border-secondary fw-bold px-3 py-2 rounded-5 text-warning">Hentai </a>
        <a href="<?= $refresh_url; ?>" style="text-decoration: none;" class="bg-dark border border-secondary fw-bold px-3 py-2 rounded-5 text-warning">Mature</a>
    </section>
    <div class="container-fluid">
        <section class="d-flex flex-column w-100 flex-grow-1 mt-3">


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


            <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                <div class="container p-2">
                    <div class="d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="--warna-text pe-2"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></span>
                            <svg height="20px" viewBox="0 0 24 24" width="20px" xmlns="http://www.w3.org/2000/svg" fill="rgba(13,110,253)">
                                <path d="M0 0h24v24H0V0z" fill="none"></path>
                            </svg>
                        </div>
                        <div class="d-flex gap-2">
                            <div class="d-flex align-items-center gap-1">
                                <svg height="16px" viewBox="0 0 16 16" width="16px" xmlns="http://www.w3.org/2000/svg" fill="var(--gray-color-root)">
                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"></path>
                                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"></path>
                                </svg>
                                <span style="color:var(--gray-color-root)">
                                    <script>
                                        var randomValue = Math.floor(100 * Math.random()) + 1,
                                            randomValue2 = Math.floor(10 * Math.random()) + 1;
                                        document.write(randomValue + "." + randomValue2 + "M")
                                    </script>
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <svg height="16px" viewBox="0 0 24 24" width="16px" xmlns="http://www.w3.org/2000/svg" fill="var(--gray-color-root)">
                                    <path d="M2 8.99997H5V21H2C1.44772 21 1 20.5523 1 20V9.99997C1 9.44769 1.44772 8.99997 2 8.99997ZM7.29289 7.70708L13.6934 1.30661C13.8693 1.13066 14.1479 1.11087 14.3469 1.26016L15.1995 1.8996C15.6842 2.26312 15.9026 2.88253 15.7531 3.46966L14.5998 7.99997H21C22.1046 7.99997 23 8.8954 23 9.99997V12.1043C23 12.3656 22.9488 12.6243 22.8494 12.8658L19.755 20.3807C19.6007 20.7554 19.2355 21 18.8303 21H8C7.44772 21 7 20.5523 7 20V8.41419C7 8.14897 7.10536 7.89462 7.29289 7.70708Z"></path>
                                </svg>
                                <span style="color:var(--gray-color-root)">
                                    <script>
                                        var randomValue = Math.floor(100 * Math.random()) + 1;
                                        document.write(randomValue + "%")
                                    </script>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                <div class="d-flex flex-column w-100">
                    <a href="<?= $refresh_url; ?>" class="text-dark" style="text-decoration: none;">
                        <div class="position-relative">
                            <svg height="2.5rem" viewBox="0 0 384 512" width="2.5rem" xmlns="http://www.w3.org/2000/svg" class="border border-3 border-white bottom-50 position-absolute ps-1 py-1 rounded-circle start-50" style="margin-left:-20px;margin-bottom:-20px">
                                <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" fill="white" />
                            </svg> <span class="--warna-text bg-secondary bottom-0 end-0 m-2 position-absolute px-2 rounded-2">
                                <script>
                                    var randomTime = Math.floor(60 * Math.random()) + 1,
                                        randomTime2 = Math.floor(60 * Math.random()) + 1;
                                    document.write(randomTime + ":" + randomTime2)
                                </script>
                            </span>
                            <img alt="" class="w-100" src="<?= $assets['url'] ?>" style="object-fit:cover;height:180px">
                        </div>

                        <div class="container p-2">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex align-items-center">
                                    <span class="--warna-text pe-2"><?= $assets['caption'] ?></span>
                                    <svg height="20px" viewBox="0 0 24 24" width="20px" xmlns="http://www.w3.org/2000/svg" fill="rgba(13,110,253)">
                                        <path d="M0 0h24v24H0V0z" fill="none"></path>
                                    </svg>
                                </div>
                                <div class="d-flex gap-2">
                                    <div class="d-flex align-items-center gap-1">
                                        <svg height="16px" viewBox="0 0 16 16" width="16px" xmlns="http://www.w3.org/2000/svg" fill="var(--gray-color-root)">
                                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"></path>
                                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"></path>
                                        </svg> <span style="color:var(--gray-color-root)">
                                            <script>
                                                var randomValue = Math.floor(100 * Math.random()) + 1,
                                                    randomValue2 = Math.floor(10 * Math.random()) + 1;
                                                document.write(randomValue + "." + randomValue2 + "M")
                                            </script>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <svg height="16px" viewBox="0 0 24 24" width="16px" xmlns="http://www.w3.org/2000/svg" fill="var(--gray-color-root)">
                                            <path d="M2 8.99997H5V21H2C1.44772 21 1 20.5523 1 20V9.99997C1 9.44769 1.44772 8.99997 2 8.99997ZM7.29289 7.70708L13.6934 1.30661C13.8693 1.13066 14.1479 1.11087 14.3469 1.26016L15.1995 1.8996C15.6842 2.26312 15.9026 2.88253 15.7531 3.46966L14.5998 7.99997H21C22.1046 7.99997 23 8.8954 23 9.99997V12.1043C23 12.3656 22.9488 12.6243 22.8494 12.8658L19.755 20.3807C19.6007 20.7554 19.2355 21 18.8303 21H8C7.44772 21 7 20.5523 7 20V8.41419C7 8.14897 7.10536 7.89462 7.29289 7.70708Z"></path>
                                        </svg> <span style="color:var(--gray-color-root)">
                                            <script>
                                                var randomValue = Math.floor(100 * Math.random()) + 1;
                                                document.write(randomValue + "%")
                                            </script>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach ?>

        </section>
        <section class="d-flex justify-content-center container container-fluid pt-4">
            <nav aria-label="...">
                <ul class="pagination">
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                    <li class="page-item active"><a class="page-link text-dark" href="javascript:void(0)">1</a></li>
                    <li class="page-item"><a class="page-link text-dark" href="javascript:void(0)">2</a></li>
                    <li class="page-item"><a class="page-link text-dark" href="javascript:void(0)">3</a></li>
                    <li class="page-item disabled "><a class="page-link text-dark" href="javascript:void(0)">...</a></li>
                    <li class="page-item"><a class="page-link text-dark" href="javascript:void(0)">2154</a></li>
                    <li class="page-item"><a class="page-link text-dark" href="javascript:void(0)">Next</a></li>
                </ul>
            </nav>
        </section>
    </div>
    <footer class="bg-dark mt-4 py-3">
        <ul class="border-bottom gap-4 justify-content-center mb-3 nav pb-3">
            <li class="nav-item"><svg height="25px" viewBox="0 0 512 512" width="25px" xmlns="http://www.w3.org/2000/svg" fill="black" class="p-1 rounded-circle bg-secondary">
                    <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path>
                </svg></li>
            <li class="nav-item"><svg height="27px" viewBox="0 0 24 24" width="27px" xmlns="http://www.w3.org/2000/svg" fill="black" class="p-1 rounded-circle bg-secondary">
                    <path d="M19.3034 5.33716C17.9344 4.71103 16.4805 4.2547 14.9629 4C14.7719 4.32899 14.5596 4.77471 14.411 5.12492C12.7969 4.89144 11.1944 4.89144 9.60255 5.12492C9.45397 4.77471 9.2311 4.32899 9.05068 4C7.52251 4.2547 6.06861 4.71103 4.70915 5.33716C1.96053 9.39111 1.21766 13.3495 1.5891 17.2549C3.41443 18.5815 5.17612 19.388 6.90701 19.9187C7.33151 19.3456 7.71356 18.73 8.04255 18.0827C7.41641 17.8492 6.82211 17.5627 6.24904 17.2231C6.39762 17.117 6.5462 17.0003 6.68416 16.8835C10.1438 18.4648 13.8911 18.4648 17.3082 16.8835C17.4568 17.0003 17.5948 17.117 17.7434 17.2231C17.1703 17.5627 16.576 17.8492 15.9499 18.0827C16.2789 18.73 16.6609 19.3456 17.0854 19.9187C18.8152 19.388 20.5875 18.5815 22.4033 17.2549C22.8596 12.7341 21.6806 8.80747 19.3034 5.33716ZM8.5201 14.8459C7.48007 14.8459 6.63107 13.9014 6.63107 12.7447C6.63107 11.5879 7.45884 10.6434 8.5201 10.6434C9.57071 10.6434 10.4303 11.5879 10.4091 12.7447C10.4091 13.9014 9.57071 14.8459 8.5201 14.8459ZM15.4936 14.8459C14.4535 14.8459 13.6034 13.9014 13.6034 12.7447C13.6034 11.5879 14.4323 10.6434 15.4936 10.6434C16.5442 10.6434 17.4038 11.5879 17.3825 12.7447C17.3825 13.9014 16.5548 14.8459 15.4936 14.8459Z"></path>
                </svg></li>
        </ul>
        <p class="text-center text-secondary"><svg height="20px" viewBox="0 0 512 512" width="20px" xmlns="http://www.w3.org/2000/svg" fill="gray">
                <path d="M480,48H32A16,16,0,0,0,16,64V384a16,16,0,0,0,16,16H200v32H128v32H384V432H312V400H480a16,16,0,0,0,16-16V64A16,16,0,0,0,480,48ZM460,84V300H52V84ZM240.13,354.08a16,16,0,1,1,13.79,13.79A16,16,0,0,1,240.13,354.08Z"></path>
            </svg> Desktop</p>
        <p class="text-center text-secondary">©CornHub, <?= date("Y") ?></p>
    </footer>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
