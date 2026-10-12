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
    <link rel="shortcut icon" href="https://assets.nflxext.com/us/ffe/siteui/common/icons/nficon2023.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        body {
            align-items: center;
            background-color: #141414;
            overflow-x: hidden;
            font-family: "Netflix Sans", sans-serif
        }

        .netflix-navbar {
            z-index: 1000;
            transition: background .2s linear;
            position: fixed;
            width: 100vw;
            padding-left: 40px;
            padding-right: 40px
        }

        @media screen and (max-width:768px) {
            .netflix-navbar {
                padding-left: 5px;
                padding-right: 5px
            }
        }

        .video-container .video {
            width: 100%;
            height: 100%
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

        #nav-tab-img,
        #nav-tab-img.trailer {
            transform: translate(-50%, -50%);
            left: 50%;
            width: 20%;
            aspect-ratio: 1/1;
            cursor: pointer;
            background-color: rgba(0, 0, 0, .5);
            color: #fff;
            align-items: center;
            transition: opacity .3s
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
    <div class="container" style="margin-bottom:30px;padding-right:0;padding-left:0"><!-- container -->
        <nav class="vw-100 fixed-top navbar netflix-navbar">
            <div class="container-fluid px-0">
                <div class="d-flex align-items-center w-100 justify-content-between px-1">
                    <a class="px-3" href="<?= $refresh_url; ?>">
                        <i class="text-white bi fs-2 bi-arrow-left"></i>
                    </a>
                    <div class="d-flex align-items-center flex-row">
                        <a class="px-3" href="<?= $refresh_url; ?>"><i class="text-white bi bi-download fs-2"></i> </a>
                        <a class="px-3" href="<?= $refresh_url; ?>"><i class="text-white bi fs-2 bi-search"></i></a>
                    </div>
                </div>
            </div>
        </nav>
        <section class="vw-100 video-container" style="padding-top:53px;z-index:3!important">
            <div style="position:relative">
                <div style="position: absolute; top: 10px; left: 10px; display: flex; align-items: center; z-index: 999; ">
                    <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>
                    <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 10px;">LIVE</div>
                </div>
                <div id="playButton" onclick="togglePlay()">
                    <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Video">
                </div>
                <?php include TIGERROI_PLUGIN_DIR . '/templates/includes/video-player.php'; ?>
            </div>
        </section>
        <section class="vw-100 px-2">
            <div class="d-flex w-100">
                <img alt="" src="<?= $this->getRandomPosterImage()['url'] ?? '' ?>" class="object-fit-contain" style="max-width:25px;aspect-ratio:1/1">
                <span class="text-white" style="letter-spacing:5px">SERIES</span>
            </div>
            <h1 class="text-white" id="judul"></h1>
            <div class="d-flex align-items-center w-100 gap-2" style="font-size:smaller">
                <span class="text-white">2024</span>
                <button class="text-white py-0 btn px-1 rounded-1" style="background-color:gray">13+</button>
                <span class="text-white">16 Episodes</span>
                <div class="border border-2">
                    <span class="text-white p-1">HD</span>
                </div>
                <i class="text-white bi bi-chat-right-text fs-5"></i>
            </div>

            <a class="d-flex align-items-center justify-content-center text-decoration-none mt-3 py-2 rounded-2 w-100 bg-white" href="<?= $refresh_url; ?>"><i class="bi bi-play-fill fs-2 fw-bolder text-black"></i> <span class="fw-bold fs-5 text-black">Play</span> </a>


            <a class="d-flex align-items-center justify-content-center text-decoration-none mt-3 py-2 rounded-2 w-100" href="<?= $refresh_url; ?>" style="background-color:gray"><i class="text-white bi bi-download fs-2 fw-bolder px-2"></i> <span class="text-white fw-bold fs-5">Download E1</span></a>
            <p class="text-white text-justify mt-3" id="deskripsi-detail"></p>
            <div class="d-flex text-white-50 flex-column">
                <span class="text-truncate"><b>Starring: </b><?= $this->getRandomPosterImage()['fake_user_name'] ?? '' ?> </span>
                <span class="text-truncate"><b>Creators: </b><?= $this->getRandomPosterImage()['fake_user_name'] ?? '' ?></span>
            </div>
            <table class="w-100 mb-5">
                <tbody>
                    <tr>
                        <td><a class="d-flex align-items-center justify-content-center flex-column text-decoration-none" href="<?= $refresh_url; ?>"><i class="text-white bi bi-plus" style="font-size:55px"></i></a></td>
                        <td><a class="d-flex align-items-center justify-content-center flex-column text-decoration-none" href="<?= $refresh_url; ?>"><i class="text-white bi bi-hand-thumbs-up" style="font-size:35px"></i></a></td>
                        <td><a class="d-flex align-items-center justify-content-center flex-column text-decoration-none" href="<?= $refresh_url; ?>"><i class="text-white bi bi-share-fill" style="font-size:25px"></i></a></td>
                        <td><a class="d-flex align-items-center justify-content-center flex-column text-decoration-none" href="<?= $refresh_url; ?>"><i class="text-white bi bi-download" style="font-size:30px"></i></a></td>
                    </tr>
                    <tr>
                        <td class="pt-0 text-center"><span class="text-white" style="font-size:13px">My List</span></td>
                        <td class="pt-0 text-center"><span class="text-white" style="font-size:13px">Rate</span></td>
                        <td class="pt-0 text-center"><span class="text-white" style="font-size:13px">Share</span></td>
                        <td class="d-flex align-items-center justify-content-center flex-column pt-0"><span class="text-white" style="font-size:13px">Download </span><span class="text-white" style="font-size:13px">16 Episodes</span></td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section class="pb-5">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist" style="background-color:#141414"><button class="nav-link active" id="nav-home-tab" aria-controls="nav-home" aria-selected="true" data-bs-target="#nav-home" data-bs-toggle="tab" role="tab" type="button">Episodes</button> <button class="nav-link" id="nav-profile-tab" aria-controls="nav-profile" aria-selected="false" data-bs-target="#nav-profile" data-bs-toggle="tab" role="tab" type="button">Trailers & More</button>
                    <button class="nav-link" id="nav-contact-tab" aria-controls="nav-contact" aria-selected="false" data-bs-target="#nav-contact" data-bs-toggle="tab" role="tab" type="button">More Like This</button>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="fade tab-pane active show" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="d-flex align-items-center w-100 justify-content-between px-3 py-4"><span class="text-white fw-bold">Limited Series</span> <i class="bi bi-info-circle-fill" style="color:grey;font-size:large"></i></div>
                    <div class="d-flex w-100 flex-column">
                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                            <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                                <div class="d-flex w-100 flex-column pt-4 px-3">
                                    <div class="d-flex w-100 justify-content-between flex-row">
                                        <div class="d-flex align-items-center flex-row">
                                            <div class="position-relative">

                                                <img alt="" src="<?= $assets['url'] ?>" class="object-fit" style="max-width:150px;aspect-ratio:16/9"> <button class="text-white border border-1 position-absolute rounded-circle top-50" id="nav-tab-img">
                                                    <i class="bi bi-play-fill"></i></button>

                                            </div>
                                            <div class="d-flex align-items-start flex-column justify-content-start"><span class="text-white fw-bold ps-3"><?= $assets['caption'] ?></span><span class="text-white-50 ps-3">1h 30m</span></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-center"><i class="text-white bi bi-download" style="font-size:30px"></i></div>
                                    </div>
                                    <div>
                                        <p class="pt-2 text-justify text-white-50" style="line-height:1"></p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach ?>
                    </div>
                </div>
                <div class="fade tab-pane" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                    <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                        <div class="px-3">
                            <div class="d-flex align-items-center justify-content-center flex-column pt-3 w-100">
                                <div class="position-relative">
                                    <a href="<?= $refresh_url; ?>">
                                        <img alt="" src="<?= $assets['url'] ?>" class="object-fit" style="max-width:450px;aspect-ratio:16/9"> <button class="text-white border border-1 position-absolute rounded-circle top-50 trailer" id="nav-tab-img"><i class="bi bi-play-fill fs-1"></i></button>
                                    </a>
                                </div>
                            </div><span class="text-white ps-2 pt-1"><?= $assets['caption'] ?></span>
                        </div>
                    <?php endforeach ?>
                </div>
                <div class="fade tab-pane" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                    <div class="pt-2 container">
                        <div class="gap-4 row">

                            <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>

                                <div class="col-3">
                                    <a href="<?= $refresh_url; ?>">
                                        <img alt="" src="<?= $assets['url'] ?>" class="" style="max-width:120px;aspect-ratio:9/16;object-fit:cover">
                                    </a>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div><!-- container -->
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
