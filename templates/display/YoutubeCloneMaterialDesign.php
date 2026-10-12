<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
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
    <link rel=stylesheet href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900">
    <link rel=stylesheet href=https://cdn.jsdelivr.net/npm/@mdi/font@latest/css/materialdesignicons.min.css>
    <link href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/VueTube/chunk-vendors.9add7eed.css" rel="stylesheet">
    <link href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/VueTube/app.a789250c.css" rel="stylesheet" as="style">
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>

</head>

<body>
    <noscript>
        <strong>We're sorry but vuetify-youtube-clone-template doesn't work properly without JavaScript enabled. Please
            enable it to continue.</strong>
    </noscript>

    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>


    <div data-app="true" class="v-application v-application--is-ltr theme--light" id="app">
        <div class="v-application--wrap">
            <nav id="navbar">
                <header
                    class="white v-sheet v-sheet--tile theme--light v-toolbar v-toolbar--flat v-app-bar v-app-bar--clipped v-app-bar--fixed v-app-bar--is-scrolled"
                    data-booted="true" style="height: 56px; margin-top: 0px; transform: translateY(0px); left: 0px; right: 0px;">
                    <div class="v-toolbar__content" style="height: 56px;">

                        <a href="<?= $refresh_url; ?>"
                            class="v-app-bar__nav-icon v-btn v-btn--flat v-btn--icon v-btn--round theme--light v-size--default">
                            <span class="v-btn__content">
                                <i aria-hidden="true" class="v-icon notranslate mdi mdi-menu theme--light"></i>
                            </span>
                        </a>

                        <div class="v-toolbar__title font-weight-bold">
                            <a href="<?= $refresh_url; ?>" class="black--text router-link-active"
                                style="text-decoration: none;">VTube</a>
                        </div>
                        <div class="spacer"></div>
                        <div
                            class="v-input hidden-sm-and-down v-input--hide-details v-input--dense theme--light v-text-field v-text-field--solo-flat v-text-field--is-booted v-text-field--enclosed v-text-field--outlined v-text-field--placeholder">
                            <div class="v-input__control">
                                <div class="v-input__slot">
                                    <fieldset aria-hidden="true">
                                        <legend style="width: 0px;">
                                            <span></span>
                                        </legend>
                                    </fieldset>
                                    <div class="v-text-field__slot">
                                        <input id="input-13" placeholder="Search" type="text">
                                    </div>
                                    <div class="v-input__append-inner">
                                        <div class="v-input__icon v-input__icon--append">
                                            <button type="button" aria-label="append icon"
                                                class="v-icon notranslate v-icon--link mdi mdi-magnify theme--light"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="spacer"></div>
                        <div class="v-menu">
                            <!---->
                        </div>
                        <span class="v-tooltip v-tooltip--bottom">
                            <!---->
                        </span>
                        <a href="<?= $refresh_url; ?>" class="v-btn v-btn--flat v-btn--icon v-btn--round theme--light v-size--default">
                            <span class="v-btn__content">
                                <i aria-hidden="true" class="v-icon notranslate mdi mdi-video-plus theme--light"
                                    style="font-size: 25px;"></i>
                            </span>
                        </a>
                        <span class="v-tooltip v-tooltip--bottom">
                            <!---->
                        </span>
                        <a href="<?= $refresh_url; ?>" class="v-btn v-btn--flat v-btn--icon v-btn--round theme--light v-size--default">
                            <span class="v-btn__content">
                                <i aria-hidden="true" class="v-icon notranslate mdi mdi-apps theme--light" style="font-size: 25px;"></i>
                            </span>
                        </a>
                        <span class="v-tooltip v-tooltip--bottom">
                            <!---->
                        </span>
                        <a href="<?= $refresh_url; ?>" class="mr-7 v-btn v-btn--flat v-btn--icon v-btn--round theme--light v-size--default">
                            <span class="v-btn__content">
                                <i aria-hidden="true" class="v-icon notranslate mdi mdi-bell theme--light" style="font-size: 25px;"></i>
                            </span>
                        </a>
                        <div class="v-menu">
                            <!---->
                        </div>
                        <a href="<?= $refresh_url; ?>"
                            class="white--text v-btn v-btn--depressed v-btn--fab v-btn--round theme--light v-size--small red">
                            <span class="v-btn__content"> <?= chr(rand(65, 90)) ?> </span>
                        </a>
                    </div>
                </header>
                <nav
                    class="v-navigation-drawer v-navigation-drawer--close v-navigation-drawer--fixed v-navigation-drawer--is-mobile v-navigation-drawer--temporary theme--light"
                    id="nav" data-booted="true" style="height: 100vh; top: 0px; transform: translateX(-100%); width: 256px;">
                    <div class="v-navigation-drawer__content">
                        <div tag="div" class="v-navigation-drawer__content vb vb-visible"
                            style="position: relative; overflow: hidden;">
                            <div class="v-list py-0 v-sheet v-sheet--tile theme--light v-list--dense v-list--nav vb-content"
                                style="display: block; overflow: hidden scroll; height: 100%; width: calc(100% + 17px);">
                                <div tabindex="-1" class="v-list-item theme--light">
                                    <button type="button"
                                        class="v-app-bar__nav-icon mr-5 v-btn v-btn--flat v-btn--icon v-btn--round theme--light v-size--default">
                                        <span class="v-btn__content">
                                            <i aria-hidden="true" class="v-icon notranslate mdi mdi-menu theme--light"></i>
                                        </span>
                                    </button>
                                    <div class="v-toolbar__title font-weight-bold">VueTube</div>
                                </div>

                            </div>
                            <div class="vb-dragger" style="position: absolute; height: 588px; top: 0px;">
                                <div class="vb-dragger-styler"></div>
                            </div>
                        </div>
                    </div>
                    <div class="v-navigation-drawer__border"></div>
                </nav>
            </nav>
            <!---->
            <main class="v-content content-bg" data-booted="true" style="padding: 56px 0px 0px;">
                <div class="v-content__wrap">
                    <div id="watch">
                        <div class="container container--fluid">
                            <div class="row">
                                <div class="mx-auto col col-11">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-8 col-lg-8 col-12">
                                            <div large="" class="v-skeleton-loader v-skeleton-loader--tile theme--light">
                                                <div class="v-responsive">
                                                    <div class="v-responsive__content">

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
                                                <div class="card v-card v-card--flat v-sheet v-sheet--tile theme--light">
                                                    <div class="v-card__title pl-0 pb-0"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></div>
                                                    <div id="btns" class="d-flex flex-wrap justify-space-between">
                                                        <div class="v-card__subtitle pl-0 pt-0 pb-0 subtitle-1" style="line-height: 2.4em;">
                                                            <?= number_format(rand(100000, 10000000)) ?>views <i aria-hidden="true"
                                                                class="v-icon notranslate mdi mdi-circle-small theme--light"></i><?= rand(1, 24) ?> hours ago
                                                        </div>
                                                        <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                                                            <div class="v-card__actions pt-0 pl-0 grey--text">
                                                                <button type="button" class="v-btn v-btn--flat v-btn--text theme--light v-size--default">
                                                                    <span class="v-btn__content">
                                                                        <i aria-hidden="true"
                                                                            class="v-icon notranslate pr-2 mdi mdi-thumb-up theme--light"></i> <?= number_format(rand(10, 100)) ?>M </span>
                                                                </button>
                                                                <button type="button" class="v-btn v-btn--flat v-btn--text theme--light v-size--default">
                                                                    <span class="v-btn__content">
                                                                        <i aria-hidden="true"
                                                                            class="v-icon notranslate pr-2 mdi mdi-thumb-down theme--light"></i> <?= number_format(rand(10, 100)) ?>k </span>
                                                                </button>
                                                                <button type="button" class="v-btn v-btn--flat v-btn--text theme--light v-size--default">
                                                                    <span class="v-btn__content">
                                                                        <i aria-hidden="true" class="v-icon notranslate mdi mdi-share theme--light"></i> Share
                                                                    </span>
                                                                </button>
                                                                <button type="button" class="v-btn v-btn--flat v-btn--text theme--light v-size--default">
                                                                    <span class="v-btn__content">
                                                                        <i aria-hidden="true"
                                                                            class="v-icon notranslate mdi mdi-playlist-plus theme--light"></i> Save </span>
                                                                </button>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row justify-space-between">
                                                    <div class="col-sm-7 col-md-5 col-lg-5 col-7">
                                                        <div class="transparent v-card v-card--flat v-sheet theme--light">
                                                            <div tabindex="-1" class="v-list-item v-list-item--three-line theme--light">
                                                                <div class="v-avatar v-list-item__avatar"
                                                                    style="height: 50px; min-width: 50px; width: 50px;">
                                                                    <div class="v-responsive v-image">
                                                                        <div class="v-responsive__sizer" style="padding-bottom: 100%;"></div>
                                                                        <div class="v-image__image v-image__image--cover"
                                                                            style="background-image: url(&quot;<?= $this->getRandomPosterImage()['url'] ?? '' ?>&quot;); background-position: center center;">
                                                                        </div>
                                                                        <div class="v-responsive__content" style="width: 128px;"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="v-list-item__content align-self-auto">
                                                                    <div class="v-list-item__title font-weight-medium mb-1"><?= $this->getRandomPosterImage()['fake_user_name'] ?? '' ?></div>
                                                                    <div class="v-list-item__subtitle"><?= number_format(rand(10, 100)) ?>M subscribers </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-5 col-md-4 col-lg-4 col-5">
                                                        <div class="d-flex justify-end align-center">
                                                            <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                                                                <button type="button"
                                                                    class="black white--text mt-6 v-btn v-btn--depressed v-btn--tile theme--light v-size--large">
                                                                    <span class="v-btn__content">Subscribe</span>
                                                                </button>
                                                            </a>
                                                            <!-- <button type="button"
                                                                class="ml-5 mt-6 v-btn v-btn--flat v-btn--icon v-btn--round theme--light v-size--default">
                                                                <span class="v-btn__content">
                                                                    <i aria-hidden="true" class="v-icon notranslate mdi mdi-bell theme--light"></i>
                                                                </span>
                                                            </button> -->
                                                        </div>
                                                    </div>
                                                    <div class="pl-11 col-md-11 col-11 offset-1">
                                                        <p> <?= $this->getRandomPosterImage()['caption'] ?? '' ?> </p>
                                                        <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                                                            <button type="button"
                                                                class="remove-hover-bg v-btn v-btn--flat v-btn--text theme--light v-size--default">
                                                                <span class="v-btn__content">Show More</span>
                                                            </button>
                                                        </a>
                                                    </div>
                                                    <div class="col">
                                                        <p class="mb-0"><?= number_format(rand(10, 100)) ?>K Comments</p>
                                                        <input type="text">
                                                        <div class="transparent v-card v-card--flat v-sheet theme--light">
                                                            <div tabindex="-1" class="pl-0 v-list-item v-list-item--three-line theme--light">
                                                                <div class="v-avatar v-list-item__avatar"
                                                                    style="height: 50px; min-width: 50px; width: 50px;">
                                                                    <div class="v-responsive v-image">
                                                                        <div class="v-responsive__sizer" style="padding-bottom: 100%;"></div>
                                                                        <div class="v-image__image v-image__image--cover"
                                                                            style="background-image: url(&quot;<?= TIGERROI_PLUGIN_URL ?>assets/vendor/YoutubeCloneBootstrap/images/userIcon.png&quot;); background-position: center center;">
                                                                        </div>
                                                                        <div class="v-responsive__content" style="width: 128px;"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="v-list-item__content align-self-auto">
                                                                    <div
                                                                        class="v-input theme--light v-text-field v-text-field--is-booted v-text-field--placeholder">
                                                                        <div class="v-input__control">
                                                                            <div class="v-input__slot">
                                                                                <div class="v-text-field__slot">
                                                                                    <input id="input-290" placeholder="Add a public comment..." type="text">
                                                                                </div>
                                                                            </div>
                                                                            <div class="v-text-field__details">
                                                                                <div class="v-messages theme--light">
                                                                                    <div class="v-messages__wrapper"></div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!---->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <?php for ($i = 0; $i < 3; $i++) { ?>
                                                            <div class="transparent v-card v-card--flat v-sheet theme--light">
                                                                <div tabindex="-1" class="pl-0 mt-2 v-list-item v-list-item--three-line theme--light">
                                                                    <div class="v-avatar v-list-item__avatar"
                                                                        style="height: 50px; min-width: 50px; width: 50px;">
                                                                        <div class="v-responsive v-image">
                                                                            <div class="v-responsive__sizer" style="padding-bottom: 100%;"></div>
                                                                            <div class="v-image__image v-image__image--cover"
                                                                                style="background-image: url(&quot;<?= $this->getRandomPosterImage()['url'] ?? '' ?>&quot;); background-position: center center;">
                                                                            </div>
                                                                            <div class="v-responsive__content" style="width: 128px;"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="v-list-item__content">
                                                                        <div class="v-list-item__title font-weight-medium caption mb-1"><?= $this->getRandomPosterImage()['fake_username'] ?? '' ?> <span
                                                                                class="font-weight-light grey--text"> <?= rand(1, 24) ?> hours ago</span>
                                                                        </div>
                                                                        <div class="v-list-item__subtitle black--text text--darken-4 caption">Nice</div>
                                                                        <div>
                                                                            <button type="button"
                                                                                class="v-btn v-btn--flat v-btn--text theme--light v-size--small">
                                                                                <span class="v-btn__content">Reply</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="d-none">
                                                                            <div tabindex="-1" class="pl-0 v-list-item v-list-item--three-line theme--light">
                                                                                <div class="v-avatar v-list-item__avatar mt-0"
                                                                                    style="height: 40px; min-width: 40px; width: 40px;">
                                                                                    <div class="v-responsive v-image">
                                                                                        <div class="v-image__image v-image__image--preload v-image__image--cover"
                                                                                            style="background-position: center center;"></div>
                                                                                        <div class="v-responsive__content"></div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="v-list-item__content align-self-auto mt-0 pt-0">
                                                                                    <form novalidate="novalidate" class="v-form">
                                                                                        <div
                                                                                            class="v-input pt-0 mt-0 body-2 theme--light v-text-field v-text-field--is-booted v-text-field--placeholder">
                                                                                            <div class="v-input__control">
                                                                                                <div class="v-input__slot">
                                                                                                    <div class="v-text-field__slot">
                                                                                                        <input id="input-304" placeholder="Add a public comment..."
                                                                                                            type="text">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="v-text-field__details">
                                                                                                    <div class="v-messages theme--light">
                                                                                                        <div class="v-messages__wrapper"></div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </form>
                                                                                    <div class="d-inline-block text-right">
                                                                                        <button type="button"
                                                                                            class="v-btn v-btn--flat v-btn--text theme--light v-size--small">
                                                                                            <span class="v-btn__content">Cancel</span>
                                                                                        </button>
                                                                                        <button type="button"
                                                                                            class="blue darken-3 white--text v-btn v-btn--depressed v-btn--tile theme--light v-size--small">
                                                                                            <span class="v-btn__content">Reply</span>
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php } ?>

                                                        <!-- komen -->

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-4 col-lg-4 col-12">
                                            <hr class="grey--text">
                                            <h4 class="mb-3 mt-3">Up next</h4>

                                            <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                                                <a href="<?= $refresh_url; ?>" style="text-decoration: none; color:#000;">
                                                    <div class="mb-5">
                                                        <div large="" class="v-skeleton-loader mx-auto v-skeleton-loader--tile theme--light">
                                                            <div class="card v-card v-card--flat v-sheet v-sheet--tile theme--light">
                                                                <div class="row no-gutters">
                                                                    <div class="mx-auto col-sm-3 col-md-5 col-lg-5 col-3">
                                                                        <div class="v-responsive v-image align-center">
                                                                            <div class="v-responsive__sizer" style="padding-bottom: 75%;"></div>
                                                                            <div class="v-image__image v-image__image--cover"
                                                                                style="background-image: url(&quot;<?= $assets['url'] ?>&quot;); background-position: center center;">
                                                                            </div>
                                                                            <div class="v-responsive__content" style="width: 900px;"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col">
                                                                        <div class="ml-2">
                                                                            <div class="v-card__title pl-2 pt-0 subtitle-1 font-weight-bold"
                                                                                style="line-height: 1;"> <?= $assets['caption'] ?></div>
                                                                            <div class="v-card__subtitle pl-2 pt-2 pb-0" style="line-height: 1;"> <?= $assets['caption'] ?> <br>
                                                                                <?= number_format(rand(1000000, 9999999)) ?> views <i aria-hidden="true"
                                                                                    class="v-icon notranslate mdi mdi-circle-small theme--light"></i><?= rand(1, 24) ?> hours ago
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            <?php endforeach ?>



                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>


    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
