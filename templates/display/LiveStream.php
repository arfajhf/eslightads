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
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>

    <style>
        body {
            background-color: #dfd2d2;
        }

        .fa,
        .fas {
            color: #55556c
        }

        a:hover {
            text-decoration: none
        }

        .vmodal {
            z-index: 5 !important
        }

        .modal-backdrop {
            z-index: 0 !important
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
    <div class="container" style="margin-bottom:30px;padding-right:0;padding-left:0">
        <nav class="navbar navbar-expand-lg navbar-light" style="background-color:body{background-color:#85d7c9;};border-bottom:2px solid #000">
            <div class="container-fluid"><a class="navbar-brand" href="<?= $refresh_url; ?>">Livestrem</a>
                <button class="navbar-toggler" type="button" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" data-bs-target="#navbarNav" data-bs-toggle="collapse"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="mb-2 mb-lg-0 me-auto navbar-nav">
                        <li class="nav-item"><a class="nav-link active" href="<?= $refresh_url; ?>" aria-current="page">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $refresh_url; ?>">Top Rated</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $refresh_url; ?>">Most Viewed</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $refresh_url; ?>">Populer</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>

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
                        <p class="info-word"><i class="fa fa-thumbs-o-up"></i> <span class="islike"><?= number_format(rand(10000, 100000) / 1000, 0) . 'M' ?></span></p>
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

        <div class="container">

            <div class="row" style="margin-top:10px">


                <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                    <div class="col-6 mx-0 my-0 px-0 py-0">
                        <div class="card mb-4 mx-1 my-1 select-host shadow-sm" style="box-shadow:rgba(0,0,0,.15) 1.95px 1.95px 2.6px" data-id="0" data-video-url="<?= $this->getRandomVideoUrl();  ?>">
                            <div style="position: relative; display: inline-block;">
                                <div style="position: absolute; top: 5px; left: 10px; display: flex; align-items: center; z-index: 3;">
                                    <div style="width: 10px; height: 10px; background-color: red; border-radius: 50%; margin-right: 8px; animation: blink 1s infinite;"></div>
                                    <div style="background-color: red; color: white; padding: 2px 5px; font-weight: bold; font-size: 7px;">
                                        LIVE
                                    </div>
                                </div>
                                <img alt="judul" class="card-img-top" data-video-url="<?= $this->getRandomVideoUrl(); ?>" src="<?= $assets['url'] ?>" style="height: 100%; object-fit: cover; width: 100%;">
                                <img src="<?= TIGERROI_PLUGIN_URL ?>assets/images/icon/play_video_icon.png" alt="Play Button" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 50px; height: 50px; cursor: pointer;">
                            </div>
                            <div class="card-body">
                                <p class="card-text"><?= mb_strimwidth($assets['caption'], 0, 30, "...")  ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"></script>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
