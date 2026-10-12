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
    <meta name="theme-color" content="#9a1518" />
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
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


    <div class="container-fluid">

        <div class="row py-3">
            <div class="col-sm-3 col-4 d-flex align-items-center">
                <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                    <img class="me-3 d-sm-block d-none" width="25px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/menuIcon.png" alt="">
                    <img width="90px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/328642.png" alt="">
                </a>
            </div>
            <div class="col">
                <div class="row d-sm-flex align-items-center d-none">
                    <div class="col">
                        <div class="row">
                            <div class="col-10 border border-2 rounded-4  d-flex align-items-center justify-content-between">
                                <input class="w-75 border-0 fs-6" placeholder="Search" type="text">
                                <img class="bg-secondary bg-opacity-25 p-2" width="40px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/searchIcon.png" alt="">
                            </div>
                            <div class="col d-flex align-items-center">
                                <img class="" width="25px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/micIcon.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-2 col-6 d-flex justify-content-between align-items-center">

                <div>
                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                        <img width="30px" class="d-sm-block d-none" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/createVideoIcon.png" alt="">
                    </a>
                </div>
                <div>
                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                        <img width="30px" class="d-sm-none d-block" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/castIcon.png" alt="">
                    </a>
                </div>
                <div>
                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                        <img width="30px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/notificationIcon.png" alt="">
                    </a>
                </div>
                <div>
                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                        <img class="d-sm-none d-block" width="30px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/searchIcon.png" alt="">
                    </a>
                </div>
                <div>
                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                        <img width="30px" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/userIcon.png" alt="">
                    </a>
                </div>

            </div>
        </div>

    </div>

    <div class="container-fluid">
        <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
            <div class="row">
                <div class="col-md-2 col-1 d-sm-block d-none">
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/homeIcon.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Home</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/exploreIcon.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Explore</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/shortsIcon.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Shorts</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/subscriptionsIcon.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Subscriptions</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/libraryIcon.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Library</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/historyIcon.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">History</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/yourVideo.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Your Videos</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/yourMovies.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Your Movies</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/watchLater.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Watch Later</p>
                        </div>
                    </div>
                    <div class="row py-2">
                        <div class="col d-flex">
                            <img width="25px" height="25px" class="me-4" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/showMore.png" alt="">
                            <p class="d-md-block d-none m-0 p-0 ">Show More</p>
                        </div>
                    </div>

                    <hr>


                </div>
                <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                    <div class="col-md-10 col-12 col-sm-11">
                        <div class="row my-1 py-1">
                            <div class="col d-flex overflow-hidden">
                                <span class="border rounded-2 px-2 bg-secondary bg-opacity-25 mx-1 py-1">All</span>
                                <span class="border rounded-2 px-2 bg-secondary bg-opacity-25 mx-1 py-1">Anal</span>
                                <span class="border rounded-2 px-2 bg-secondary bg-opacity-25 mx-1 py-1">Live Sex</span>
                                <span class="border rounded-2 px-2 bg-secondary bg-opacity-25 mx-1 py-1">Teen 18+</span>
                                <span class="border rounded-2 px-2 bg-secondary bg-opacity-25 mx-1 py-1">Masturbation</span>
                            </div>
                        </div>
                </a>
                <div class="row my-3">

                    <div class="col-lg-3 col-md-4 col-sm-6 pb-3">
                        <div class="row px-2">
                            <div class="col ">

                                <div style="position: relative;">

                                    <div style="position: absolute; top: 10px; left: 10px; display: flex; align-items: center; z-index: 3; ">

                                        <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>

                                        <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 10px;">LIVE</div>
                                    </div>

                                    <div id="playButton" onclick="togglePlay()">
                                        <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Video">
                                    </div>

                                    <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>
                                </div>

                            </div>
                        </div>
                        <div class="row px-2">
                            <div class="mt-2">
                                <h4 class="p-0 m-0"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></h4>
                            </div>
                        </div>
                        <div class="row px-2">

                            <div class="col-10">

                                <p class="p-0 m-0"><?= number_format(rand(1000000, 9999999)) ?> views</p>
                            </div>
                        </div>
                    </div>

                    <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                        <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                            <div class="col-lg-3 col-md-4 col-sm-6 pb-3">
                                <div class="row px-2">
                                    <div class="col ">

                                        <div style="position: relative;">
                                            <div style="position: absolute; top: 10px; left: 10px; display: flex; align-items: center; z-index: 3; ">

                                                <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>

                                                <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 10px;">LIVE</div>
                                            </div>
                                            <div class="playButton">
                                                <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Video">
                                            </div>
                                            <img
                                                alt=""
                                                class="landscape-image"
                                                src="<?= $assets['url'] ?>"
                                                style="aspect-ratio: 16 / 9; object-fit: cover; width: 100%; max-width: 100%;">


                                        </div>

                                    </div>
                                </div>
                                <div class="row px-2">
                                    <div class="mt-2">
                                        <h4 class="p-0 m-0"><?= $assets['caption'] ?></h4>
                                    </div>
                                </div>
                                <div class="row px-2">

                                    <div class="col-10">

                                        <p class="p-0 m-0"><?= number_format(rand(1000000, 9999999)) ?> views</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach ?>

                </div>

            </div>
        </a>
    </div>
    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
        <div class="row bg-white position-fixed bottom-0 d-sm-none d-flex" style="z-index: 999;">

            <div class="col"><img class="w-75" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/homeIcon.png" alt=""></div>
            <div class="col"><img class="w-75" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/shortsIcon.png" alt=""></div>
            <div class="col"><img class="w-75" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/plusIcon.png" alt=""></div>
            <div class="col"><img class="w-75" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/subscriptionsIcon.png" alt=""></div>
            <div class="col"><img class="w-75" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/libraryIcon.png" alt=""></div>

        </div>
    </a>
    </div>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
