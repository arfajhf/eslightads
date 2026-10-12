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
    <link rel="shortcut icon" href="https://assets.nflxext.com/us/ffe/siteui/common/icons/nficon2023.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        body {
            background-color: #6fd282;
            align-items: center;
            background-color: #141414;
            overflow-x: hidden;
            font-family: "Netflix Sans", sans-serif
        }

        .search-container {
            max-width: 600px;
            width: 100%;
            text-align: center
        }

        .search-input {
            border-radius: 50px;
            padding: 10px 20px;
            border: 1px solid #dfe1e5;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .1);
            width: 100%;
            height: calc(1.5em + .75rem + 2px)
        }

        .search-button {
            border-radius: 50px;
            padding: 0 20px;
            margin-left: 10px;
            height: calc(1.5em + .75rem + 2px);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffbe0b
        }

        .logo {
            margin-bottom: 20px;
            font-size: 2rem;
            font-weight: 700;
            color: #4285f4;
            padding: 20px 30px;
            border-radius: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, .3)
        }

        .huruf-awal {
            color: #fff;
            background-color: #ffbe0b;
            padding-top: 2px;
            padding-bottom: 5px;
            padding-right: 10px;
            padding-left: 10px;
            border-radius: 18%;
            margin-right: 4px
        }

        .netflix-navbar {
            z-index: 1000;
            transition: background .2s linear;
            position: fixed;
            width: 100vw;
            padding-left: 40px;
            padding-right: 40px
        }

        .netflix-logo::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            height: 5px;
            border-radius: 50%/100% 100% 0 0;
            background: 0 0
        }

        .navbar-brand img {
            width: 100px
        }

        .netflix-right-nav {
            padding: 10px
        }

        .netflix-image-title {
            margin-top: 30%;
            max-width: 700px;
            max-height: 700px
        }

        .netflix-desc-title {
            font-size: larger
        }

        .netflix-title-button button {
            font-size: large
        }

        .swiper {
            max-width: 100%;
            height: 100%
        }

        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #141414;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
            aspect-ratio: 16/9
        }

        .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .swiper-button-next,
        .swiper-button-prev {
            transform: translate(0, -110%);
            color: #fff;
            opacity: 0
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            opacity: 1
        }

        @media screen and (max-width:1200px) {
            .netflix-image-title {
                margin-top: 40%;
                max-width: 400px;
                max-height: 400px
            }
        }

        @media screen and (max-width:992px) {
            .netflix-image-title {
                margin-top: 25%
            }
        }

        @media screen and (max-width:768px) {
            .netflix-navbar {
                padding-left: 5px;
                padding-right: 5px
            }

            .navbar-brand img {
                width: 55px
            }

            .netflix-image-title {
                max-width: 200px;
                max-height: 200px
            }

            .netflix-desc-title {
                font-size: medium;
                line-height: normal
            }

            .netflix-title-button button {
                font-size: small
            }
        }

        @media screen and (max-width:576px) {
            .netflix-right-nav {
                padding: 5px
            }

            .netflix-image-title {
                margin-top: 10%
            }

            .netflix-desc-title {
                font-size: small;
                max-width: 70%
            }
        }

        .custom-popover {
            --bs-popover-bg: rgba(20, 20, 20, 0.8);
            --bs-popover-body-padding-y: 0
        }

        .custom-popover-2 {
            --bs-popover-bg: rgba(20, 20, 20, 0.8);
            --bs-popover-body-padding-y: 0;
            --bs-popover-border-radius: 0;
            --bs-popover-body-padding-x: 0
        }

        .video-container .video {
            width: 100%;
            height: 100%
        }

        #playButton {
            transform: translate(-50%, -50%);
            left: 50%;
            width: 15%;
            aspect-ratio: 1/1;
            cursor: pointer;
            background-color: rgba(0, 0, 0, .5);
            color: #fff;
            align-items: center;
            transition: opacity .3s ease
        }

        .video-container:hover #playButton {
            opacity: 1
        }

        #nav-tab {
            border-bottom: 0;
            border-top: 1px solid grey
        }

        #nav-tab .nav-link {
            color: #fff;
            border: 0;
            border-radius: 0;
            font-size: small
        }

        #nav-tab .nav-link.active {
            background-color: #141414;
            color: #fff;
            border: 0;
            border-top: 4px solid red;
            border-radius: 0
        }

        #nav-tab-img {
            transform: translate(-50%, -50%);
            left: 50%;
            width: 20%;
            aspect-ratio: 1/1;
            cursor: pointer;
            background-color: rgba(0, 0, 0, .5);
            color: #fff;
            align-items: center;
            transition: opacity .3s ease
        }

        #nav-tab-img.trailer {
            transform: translate(-50%, -50%);
            left: 50%;
            width: 20%;
            aspect-ratio: 1/1;
            cursor: pointer;
            background-color: rgba(0, 0, 0, .5);
            color: #fff;
            align-items: center;
            transition: opacity .3s ease
        }

        .slider {
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            display: flex;
            grid: auto/auto-flow max-content;
            grid-auto-rows: 100%;
            grid-auto-columns: 100%;
            grid-auto-flow: column;
            grid-gap: .2rem
        }

        .slider>* {
            scroll-snap-align: center;
            flex: 0 0 auto;
            height: 100px;
            aspect-ratio: 16/9;
            border-radius: 5px
        }

        .slider::-webkit-scrollbar {
            display: none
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
        <div>
            <nav class="navbar netflix-navbar">
                <div class="container-fluid">
                    <div class="d-flex align-items-center w-100 justify-content-between px-2">
                        <div class="d-flex align-items-center left">
                            <a class="navbar-brand" href="<?= $refresh_url; ?>">
                                <div class="d-flex flex-row align-items-start fw-bold netflix-logo" style="color:#e50815;transform:scaleY(1.5)"><span style="font-size:14.327033192304px">N</span><span style="font-size:14.412869246636px">e</span><span style="font-size:14.425930797088px">t</span><span style="font-size:14.003704078264px">f</span><span style="font-size:13.79195619295px">l</span><span style="font-size:14.347732274257px">i</span><span style="font-size:14.074970884051px">x</span></div>
                            </a>
                            <div class=""><a class="text-white text-decoration-none dropdown-toggle" href="javascript:void(0)" data-bs-custom-class="custom-popover" data-placement="bottom" data-popover-content="#a1" data-toggle="popover" data-trigger="focus" tabindex="0">Browse</a>
                                <div class="d-none" id="a1">
                                    <div class="popover-body">
                                        <ul aria-labelledby="dropdownMenuButton1" class="text-white list-unstyled pb-0 pt-2">
                                            <li><a class="py-1 dropdown-item" href="<?= $refresh_url; ?>">Home</a></li>
                                            <li><a class="py-1 dropdown-item" href="<?= $refresh_url; ?>">TV Shows</a></li>
                                            <li><a class="py-1 dropdown-item" href="<?= $refresh_url; ?>">Movies</a></li>
                                            <li><a class="py-1 dropdown-item" href="<?= $refresh_url; ?>">New & Popular</a></li>
                                            <li><a class="py-1 dropdown-item" href="<?= $refresh_url; ?>">My List</a></li>
                                            <li><a class="py-1 dropdown-item" href="<?= $refresh_url; ?>">Browse by Languages</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center right"><a class="netflix-right-nav" href="<?= $refresh_url; ?>">
                                <i class="text-white bi bi-search fs-4"></i> </a>
                            <a class="netflix-right-nav" href="<?= $refresh_url; ?>"><i class="text-white bi fs-4 bi-bell-fill"></i></a>
                            <div class="netflix-right-nav netflix-profile">
                                <a class="text-white text-decoration-none dropdown-toggle" href="javascript:void(0)" data-bs-custom-class="custom-popover-2" data-placement="bottom" data-popover-content="#a2" data-toggle="popover" data-trigger="focus" tabindex="0">
                                    <img alt="" src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/user_icon.png" class="object-fit-cover rounded-2" height="35px" width="35px">
                                </a>
                                <div class="d-none" id="a2">
                                    <div class="popover-body">
                                        <div class="pt-3 pb-1 px-2"><a class="text-decoration-none" href="<?= $refresh_url; ?>">
                                                <img alt="" src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/user_icon.png" class="object-fit-cover rounded-2" height="35px" width="35px"> <span class="text-white px-2">Profile 2</span></a>
                                        </div>
                                        <hr class="text-white mt-1 w-max">
                                        <div class="ps-2 pe-5">
                                            <ul aria-labelledby="dropdownMenuButton2" class="text-white py-0 list-unstyled">
                                                <li><a class="d-flex align-items-center dropdown-item py-1" href="<?= $refresh_url; ?>"><i class="bi fs-4 pe-3 ps-2 bi-pencil"></i> Manage Profiles</a></li>
                                                <li><a class="d-flex align-items-center dropdown-item py-1" href="<?= $refresh_url; ?>"><i class="bi fs-4 pe-3 ps-2 bi-person-square"></i> Transfer Profile</a></li>
                                                <li><a class="d-flex align-items-center dropdown-item py-1" href="<?= $refresh_url; ?>"><i class="bi fs-4 pe-3 ps-2 bi-person"></i> Account</a></li>
                                                <li><a class="d-flex align-items-center dropdown-item py-1" href="<?= $refresh_url; ?>"><i class="bi fs-4 pe-3 ps-2 bi-question-circle"></i> Help Center</a></li>
                                            </ul>
                                        </div>
                                        <hr class="text-white mt-1 w-max">
                                        <div class="text-center pb-3 px-2 w-max"><a class="text-white text-decoration-none py-1" href="<?= $refresh_url; ?>">Sign out of Netflix</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            <div class="">
                <section class="w-100 min position-relative z-10">
                    <div class="w-100 position-absolute top-0 h-50" style="background:linear-gradient(0deg,rgba(255,255,255,0) 50%,rgba(0,0,0,1) 100%)"></div>
                    <div class="w-100 position-absolute h-25 bottom-0" style="background:linear-gradient(180deg,rgba(255,255,255,0) 50%,#141414 100%)"></div>


                    <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>

                    <div class="d-flex w-100 position-absolute top-0 z-100">
                        <section class="ms-3 ms-md-4 ms-lg-5">
                            <div class="text-white mt-5 netflix-desc-title pt-5">
                                <p></p>
                            </div>
                            <div class="d-flex mt-2 netflix-title-button">
                                <a class="px-3 btn m-1 py-1 btn-light" href="javascript:void(0)" onclick="togglePlay()" style="text-decoration: none;"><i class="bi bi-play-fill" style="color:#000;padding:0"></i> Play</a>
                                <a class="px-3 btn m-1 py-1 btn-secondary" href="<?= $refresh_url; ?>" style="text-decoration: none;"><i class="bi bi-info-circle" style="color:#000;padding:0"></i> More Info</a>


                            </div>
                        </section>
                    </div>
                </section>
            </div>
            <div class="w-100 position-absolute h-25 pt-4" style="z-index:50">
                <div class="pt-3">
                    <span class="text-white fw-bold ms-3 ms-lg-5 ms-md-4 mt-3 py-0">Trending Now</span>
                    <div class="px-3 slider">
                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>

                            <img alt="<?= $assets['caption'] ?>" src="<?= $assets['url'] ?>" onclick="window.location.href='<?= $refresh_url; ?>';" style="cursor: pointer;">

                        <?php endforeach ?>

                    </div>
                </div>
                <div class="pt-3">
                    <span class="text-white fw-bold ms-3 ms-lg-5 ms-md-4 mt-3 py-0">Only on Netflix</span>
                    <div class="px-3 slider">
                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>

                            <img alt="<?= $assets['caption'] ?>" src="<?= $assets['url'] ?>" onclick="window.location.href='<?= $refresh_url; ?>';" style="cursor: pointer;">

                        <?php endforeach ?>
                    </div>
                </div>
                <div class="pt-3">
                    <span class="text-white fw-bold ms-3 ms-lg-5 ms-md-4 mt-3 py-0">International TV Show</span>
                    <div class="px-3 slider">
                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>

                            <img alt="<?= $assets['caption'] ?>" src="<?= $assets['url'] ?>" onclick="window.location.href='<?= $refresh_url; ?>';" style="cursor: pointer;">

                        <?php endforeach ?>
                    </div>
                </div>
                <div class="pt-3">
                    <span class="text-white fw-bold ms-3 ms-lg-5 ms-md-4 mt-3 py-0">My List</span>
                    <div class="px-3 slider">
                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                            <img alt="<?= $assets['caption'] ?>" src="<?= $assets['url'] ?>" onclick="window.location.href='<?= $refresh_url; ?>';" style="cursor: pointer;">

                        <?php endforeach ?>
                    </div>
                </div>

            </div>
        </div>


    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $(window).scroll(function() {
                100 < $(window).scrollTop() ? $(".netflix-navbar").css("background", "#0C0C0C") : $(".netflix-navbar").css("background", "transparent")
            })
        }), $(function() {
            $("[data-toggle=popover]").popover({
                html: !0,
                content: function() {
                    var o = $(this).attr("data-popover-content");
                    return $(o).children(".popover-body").html()
                },
                title: function() {
                    var o = $(this).attr("data-popover-content");
                    return $(o).children(".popover-heading").html()
                }
            }), $(document).on("click", function(o) {
                $(o.target).closest('[data-toggle="popover"]').length || $(o.target).closest(".popover").length || $('[data-toggle="popover"]').popover("hide")
            }), $(document).on("click", '[data-toggle="popover"]', function() {
                var o = $(this);
                $('[data-toggle="popover"]').not(o).popover("hide")
            })
        })
    </script>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
