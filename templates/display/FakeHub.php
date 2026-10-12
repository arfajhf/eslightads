<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html lang="en" class="language-en no-js gridSupported ios newIOS">

<head>
    <meta charset="utf-8">
    <meta name="language" content="en">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="cleartype" content="on">
    <meta name="theme-color" content="#1e1e1e">
    <title><?= $this->_title() ?></title>

    <link rel="stylesheet" href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/FakeHub/css/main.css">
    <link rel="stylesheet" href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/FakeHub/css/pagination.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        .imageLink {
            position: relative;
            display: inline-block;
        }

        .imageLink::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100px;
            height: 100px;
            background-image: url('<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png');
            background-size: contain;
            background-repeat: no-repeat;
            transform: translate(-50%, -50%);
            z-index: 2;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .imageLink:hover::after {
            opacity: 1;
        }

        .topNav {
            position: relative;
            text-align: center;
        }

        .logoWrapper {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0;
            }
        }

        img {
            display: unset !important;
        }
    </style>

</head>

<body class="logged-out cssTranstions">
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>

    <div id="svgHeaderElements" class="displayNone">
        <svg>
            <defs>
                <symbol viewBox="0 0 64 64">
                    <path d="M32 64C49.6731 64 64 49.6731 64 32C64 14.3269 49.6731 0 32 0C14.3269 0 0 14.3269 0 32C0 49.6731 14.3269 64 32 64Z" fill="url(#paint0_linear)"></path>
                    <path d="M47.8472 19.8323C43.5514 15.8813 36.8167 16.1067 32.8045 20.3383L32.0316 21.151L31.2586 20.3383C27.2452 16.1067 20.5111 15.879 16.2159 19.8323L16.1511 19.8917C15.1312 20.8229 14.3075 21.9482 13.7284 23.2019C13.1493 24.4556 12.8263 25.8123 12.7784 27.1924C12.7306 28.5726 12.9588 29.9484 13.4498 31.2391C13.9407 32.5299 14.6844 33.7096 15.6374 34.7091L17.4056 36.5737L31.9709 49.6056L46.5974 36.5095L48.3615 34.6497C49.3145 33.6502 50.0582 32.4704 50.5491 31.1797C51.0401 29.8889 51.2683 28.5131 51.2205 27.133C51.1726 25.7528 50.8496 24.3961 50.2705 23.1425C49.6913 21.8888 48.8677 20.7634 47.8478 19.8323H47.8472Z"
                        fill="white"></path>
                    <defs>
                        <linearGradient id="paint0_linear" x1="-32" y1="0" x2="-32" y2="64" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#E07959"></stop>
                            <stop offset="1" stop-color="#DB4C52"></stop>
                        </linearGradient>
                    </defs>
                </symbol>
                <symbol id="reportIcon" viewBox="0 0 16 17">
                    <path d="M9.9 2L9.66 0.8C9.57 0.34 9.16 0 8.68 0H1.5C0.95 0 0.5 0.45 0.5 1V16C0.5 16.55 0.95 17 1.5 17C2.05 17 2.5 16.55 2.5 16V10H8.1L8.34 11.2C8.43 11.67 8.84 12 9.32 12H14.5C15.05 12 15.5 11.55 15.5 11V3C15.5 2.45 15.05 2 14.5 2H9.9Z" fill="#C6C6C6"></path>
                </symbol>
            </defs>
        </svg>
    </div>
    <header id="mobileHeader" itemscope="" itemtype="http://schema.org/WPHeader" class="clearfix hideWhenOpened">
        <nav>


            <div class="topNav clearfix">
                <button id="mobileNavigation" type="button" aria-label="Mobile Navigation">
                    <i class="fa fa-bars" style="color: #FFFFFF" aria-hidden="true"></i>
                </button>
                <div class="logoWrapper" itemtype="http://schema.org/Organization">
                    <a href="<?= $refresh_url; ?>">
                        <img itemprop="logo" width="180" height="110" src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/FakeHub/images/FakeHub-Logo.png">
                    </a>
                </div>
                <button id="openSearch" type="button" aria-label="Open Search">
                    <i class="fa fa-search" style="color: #FFFFFF" aria-hidden="true"></i>
                </button>
                <button id="headerUserIcon" type="button" aria-label="User Icon">
                    <i class="fa fa-user-circle" style="color: #FFFFFF" aria-hidden="true"></i>
                </button>
            </div>
        </nav>
    </header>
    <div class="bottomNav clearfix">
        <hr>
    </div>




    <div id="mobileContainer" class="container clearfix notPremium">


        <div class="container" style="margin-top:10px;margin-bottom:30px;padding-right:0;padding-left:0">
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

            <div class="underThumb positionRelative clearfix">
                <center>
                    <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FFFFFF; "><i class="fa fa-eye" aria-hidden="true"></i> <?= number_format(rand(1000000, 9999999)) ?></a> |
                    <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FFFFFF; "><i class="fa fa-thumbs-up" aria-hidden="true"></i> 90%</a> |
                    <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FFFFFF; "><i class="fa-solid fa-clock"></i> &nbsp; <?= rand(1, 10) ?>min</a>
                </center>
                <br>
                <center style="margin-top: -10px;">
                    <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FF9900; font-weight: bold; font-size: 19px;"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></a>
                </center>
            </div>

        </div>



        <ul class="videoList clearfix latestThumbDesign" style="max-width: 100%;">

            <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                <li data-entrycode="VidPg-premVid" data-event-label="Recommended For You">
                    <div class="positionRelative videoWrapper">
                        <div class="positionRelative singleVideo">
                            <div class="bannerContent">


                                <a class="js-pop js-popUnder imageLink js-flipbookOn js-videoPreview webm-videoPreview" href="<?= $refresh_url; ?>" data-poster="<?= $assets['url'] ?>">
                                    <div class="webm-preloadLine js-preloadLineWebm"></div>

                                    <img class="videoThumb js-videoThumb js-videoThumbWebm" src="<?= $assets['url'] ?>" loading="lazy" data-path="<?= $image ?>" data-thumbs="16">


                                    <div class="videopv"></div>
                                </a>


                                <div class="duration thumbOverlay doNotHide">
                                    <span class="phpFreeBlock hideOnPreview newThumbLabel">
                                        <svg width="22" height="19" viewBox="0 0 22 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="22" height="20" rx="2" fill="#FF9000"></rect>
                                            <path transform="translate(0,1)"
                                                d="M11 12.5133L14.4467 14.5933C14.7 14.7466 15.0134 14.52 14.9467 14.2333L14.0333 10.3133L17.0734 7.67998C17.2934 7.48665 17.18 7.11998 16.88 7.09331L12.8734 6.75331L11.3067 3.05998C11.1934 2.78665 10.8067 2.78665 10.6934 3.05998L9.12668 6.75331L5.12002 7.09331C4.82668 7.11998 4.70668 7.48665 4.93335 7.67998L7.97335 10.3133L7.06002 14.2333C6.99335 14.52 7.30668 14.7466 7.56002 14.5933L11 12.5133Z"
                                                fill="black"></path>
                                        </svg>
                                        <span class="phpFree">Free</span>
                                    </span>
                                    <span class="bgEffect time"><?= sprintf('%02d:%02d',  rand(10, 59),  rand(0, 59)) ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="underThumb positionRelative clearfix">
                            <center>
                                <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FFFFFF; "><i class="fa fa-eye" aria-hidden="true"></i> <?= number_format(rand(1000000, 9999999)) ?></a> |
                                <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FFFFFF; "><i class="fa fa-thumbs-up" aria-hidden="true"></i> 90%</a> |
                                <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FFFFFF; "><i class="fa-solid fa-clock"></i> &nbsp; <?= rand(1, 10) ?>min</a>
                            </center>
                            <br>
                            <center style="margin-top: -10px;">
                                <a class="thumbnailTitle" href="<?= $refresh_url; ?>" style="color: #FF9900; font-weight: bold; font-size: 19px;"><?= $assets['caption'] ?></a>
                            </center>
                        </div>

                    </div>
                </li>
            <?php endforeach; ?>


        </ul>



        <div class="pagination">

            <div class="pagination3 paginationGated">
                <div class="greyButton page_previous disable">
                    <i class="ph-icon-chevron-left"></i>
                    <span class="prev">‹</span> <span class="btnText">Prev</span>
                </div>
                <div class="paginationContainer">
                    <div class="scrollableContainer">
                        <ul>
                            <li class="page_current"><span class="greyButton">1</span></li>
                            <li class="page_number"><a class="greyButton" href="<?= $refresh_url; ?>">2</a></li>
                            <li class="page_number"><a class="greyButton" href="<?= $refresh_url; ?>">3</a></li>
                            <li class="page_number"><a class="greyButton" href="<?= $refresh_url; ?>">4</a></li>
                            <li class="page_number"><a class="greyButton" href="<?= $refresh_url; ?>">5</a></li>
                            <li class="page_next_set"><a class="greyButton" href="<?= $refresh_url; ?>">10</a></li>
                        </ul>
                    </div>
                </div>
                <div class="greyButton page_next">
                    <span class="btnText">Next</span> <span class="next">›</span><i class="ph-icon-chevron-right"></i>
                </div>
            </div>

        </div>
    </div>




    <footer class="js-mainFooter">



        <hr>

        <p class="copyrightInfo">© Fakehub, 2024</p>
        <a href="<?= $refresh_url; ?>" rel="nofollow">
            <div class="rta">
                <img id="RTAImage" class="RTAImageMobile" width="88px" height="31px" alt="RTA" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
            </div>
        </a>
    </footer>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
