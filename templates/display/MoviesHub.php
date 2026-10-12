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
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        @import url(https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css);

        .navbar-icon-top .navbar-nav .nav-link>.fa {
            position: relative;
            width: 36px;
            font-size: 24px;
            top: 3px;
            line-height: 12px
        }

        .navbar-icon-top .navbar-nav .nav-link>.fa>.badge {
            font-size: .75rem;
            position: absolute;
            right: 0;
            font-family: sans-serif;
            top: -10px
        }

        @media (min-width:576px) {
            .navbar-icon-top.navbar-expand-sm .navbar-nav .nav-link {
                text-align: center;
                display: table-cell;
                height: 70px;
                vertical-align: middle;
                padding-top: 0;
                padding-bottom: 0
            }

            .navbar-icon-top.navbar-expand-sm .navbar-nav .nav-link>.fa {
                display: block;
                width: 48px;
                margin: 2px auto 4px;
                top: 0;
                line-height: 24px
            }

            .navbar-icon-top.navbar-expand-sm .navbar-nav .nav-link>.fa>.badge {
                top: -7px
            }
        }

        @media (min-width:768px) {
            .navbar-icon-top.navbar-expand-md .navbar-nav .nav-link {
                text-align: center;
                display: table-cell;
                height: 70px;
                vertical-align: middle;
                padding-top: 0;
                padding-bottom: 0
            }

            .navbar-icon-top.navbar-expand-md .navbar-nav .nav-link>.fa {
                display: block;
                width: 48px;
                margin: 2px auto 4px;
                top: 0;
                line-height: 24px
            }

            .navbar-icon-top.navbar-expand-md .navbar-nav .nav-link>.fa>.badge {
                top: -7px
            }
        }

        @media (min-width:992px) {
            .navbar-icon-top.navbar-expand-lg .navbar-nav .nav-link {
                text-align: center;
                display: table-cell;
                height: 70px;
                vertical-align: middle;
                padding-top: 0;
                padding-bottom: 0
            }

            .navbar-icon-top.navbar-expand-lg .navbar-nav .nav-link>.fa {
                display: block;
                width: 48px;
                margin: 2px auto 4px;
                top: 0;
                line-height: 24px
            }

            .navbar-icon-top.navbar-expand-lg .navbar-nav .nav-link>.fa>.badge {
                top: -7px
            }
        }

        @media (min-width:1200px) {
            .navbar-icon-top.navbar-expand-xl .navbar-nav .nav-link {
                text-align: center;
                display: table-cell;
                height: 70px;
                vertical-align: middle;
                padding-top: 0;
                padding-bottom: 0
            }

            .navbar-icon-top.navbar-expand-xl .navbar-nav .nav-link>.fa {
                display: block;
                width: 48px;
                margin: 2px auto 4px;
                top: 0;
                line-height: 24px
            }

            .navbar-icon-top.navbar-expand-xl .navbar-nav .nav-link>.fa>.badge {
                top: -7px
            }
        }

        body {
            background-color: #383838
        }

        .info-bar {
            padding: .3rem;
            margin: -.1rem 0 0;
            background-color: #fff;
            box-shadow: 0 3px 6px rgba(0, 0, 0, .16), 0 3px 6px rgba(0, 0, 0, .23)
        }

        .info-word {
            font-size: 2.85rem;
            margin-top: .2rem;
            margin-bottom: .2rem;
            transition: .5s
        }

        .info-word:hover {
            color: #306a86
        }

        .islike {
            font-size: 1.85rem
        }

        .likes-col {
            padding-left: 2rem;
            text-align: left
        }

        .title {
            padding-left: 1rem;
            font-size: 2rem
        }

        .info-row {
            padding: 0 .5rem;
            text-align: center
        }

        .fa,
        .fas {
            color: #55556c
        }

        .fa-thumbs-up {
            color: #a0903f
        }

        .fa-thumbs-up:hover {
            color: #877b3b
        }

        a:hover {
            text-decoration: none
        }

        @media screen and (min-width:992px) {
            .h2-rel {
                font-size: 1.5rem
            }

            .col-lg-2 {
                padding: 0 10px 5px
            }
        }

        @media screen and (max-device-width:992px) {
            .h2-rel {
                font-size: 1.3rem
            }

            .info-row {
                text-align: left
            }
        }

        @media screen and (max-device-width:576px) {
            .info-word {
                font-size: 1rem
            }

            .islike {
                font-size: .7rem
            }

            .title {
                padding-left: 0;
                font-size: 1.15rem
            }

            .likes-col {
                padding-left: 1rem;
                text-align: left
            }

            .info-row {
                padding: 0 .2rem
            }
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


    <nav class="bg-dark navbar navbar-dark navbar-expand-lg navbar-icon-top" style="border-bottom:3px solid #df6700">
        <a href="<?= $refresh_url; ?>" class="navbar-brand"><span class="badge badge-danger">MoviHub</span></a>
        <button aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler" data-target="#navbarSupportedContent" data-toggle="collapse" type="button"><span class="navbar-toggler-icon"></span></button>
    </nav>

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
        <div class="info-bar">
            <div class="row info-row" style="margin:0;margin-bottom:10px">
                <div class="col-3 col-lg-3">
                    <p class="info-word"><i class="fa fa-thumbs-o-up"></i> <span class="islike"><?= number_format(rand(10000, 1000000) / 1000, 1) . 'M' ?></span></p>
                </div>
                <div class="col-3 col-lg-3">
                    <p class="info-word"><i class="fa fa-thumbs-o-down"></i> <span class="islike"><?= number_format(rand(1000, 10000) / 100, 1) . 'K' ?></span></p>
                </div>
                <div class="col-lg-2 col-2">
                    <p class="info-word"><i class="fa fa-indent"></i></p>
                </div>
                <div class="col-lg-2 col-2">
                    <p class="info-word"><i class="fa fa-share-alt"></i></p>
                </div>
                <div class="col-lg-2 col-2">
                    <p class="info-word"><i class="fa fa-flag"></i></p>
                </div>
            </div>
            <div class="row title-row" style="margin:0;margin-bottom:10px">
                <div class="col-12 col-md-9 title-col">
                    <h1 class="title"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></h1>
                </div>
                <div class="col-12 col-md-6 likes-col"><span class="badge badge-dark"><?= number_format(rand(5, 50)) ?>Min</span> <span class="badge badge-danger">1080p</span> <span class="badge badge-dark"><?= number_format(rand(10000, 100000) / 1000, 1) . 'M' ?> views</span></div>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top:10px;margin-bottom:10px">
        <div class="row" style="margin-bottom:10px">
            <div class="col-md-12">
                <div class="card mb-3" style="border:0;background-color:transparent;border-bottom:3px solid #dc3545">
                </div>
                <div class="card mb-3" style="border:0;background-color:transparent">
                    <div class="row">

                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>

                            <div class="col-12 col-md-6" style="margin-bottom:20px">
                                <div class="card-body" style="position:relative;background:#262626;padding:.55rem">
                                    <h2 style="font-size:.85rem;color:#e3e3e3;margin-top:3px;margin-bottom:5px"><i class="fa fa-film" style="color:#919191" aria-hidden="true"></i> <?= $assets['caption'] ?></h2>
                                    <a href="<?= $refresh_url; ?>" style="text-decoration: none;">
                                        <img alt="Related Videos" class="card-img-top img-fluid" src="<?= $assets['url'] ?>">
                                    </a>

                                    <div style="position:absolute;top:28px;right:7px"><span class="badge badge-danger" style="border-radius:0">1080p</span></div>
                                    <div class="row" style="margin-top:5px;padding-left:5px">
                                        <div class="col-lg-2 col-4" style="color:#e7e7e7;font-size:.75rem"><i class="fa fa-thumbs-o-up" style="color:#e7e7e7"></i> <span><?= number_format(rand(10000, 100000) / 1000, 1) . 'M' ?></span></div>
                                        <div class="col-lg-2 col-4" style="color:#e7e7e7;font-size:.75rem"><i class="fa fa-thumbs-o-down" style="color:#e7e7e7"></i> <span><?= number_format(rand(1000, 10000) / 100, 1) . 'K' ?></span></div>
                                        <div class="col-lg-2 col-4" style="color:#e7e7e7;font-size:.75rem"><i class="fa fa-eye" style="color:#e7e7e7"></i> <span><?= number_format(rand(10000, 100000) / 1000, 1) . 'M' ?></span></div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
