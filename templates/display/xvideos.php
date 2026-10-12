<!DOCTYPE html>
<html class="xv-responsive" lang="en" style="--vh: 8.44px;">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, minimal-ui">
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

    <meta name="theme-color" content="#000000">
    <link rel="stylesheet" id="xvstyles" href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/xvideos/css/style.css">
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
</head>

<body class="video-page body--video">
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>

    <div class="head__top width-full-body">
        <header class="head__top__container width-main-container">
            <a href="<?= $refresh_url; ?>"
                class="animated-hamburger init-ok" id="header-menu-toggle" title="Toggle menu">
                <span class="an-h-1"></span>
                <span class="an-h-2"></span>
                <span class="an-h-3"></span>
                <span class="an-h-4"></span>
            </a>
            <button class="btn-clear head__btn--icf mobile-show" id="header-mobile-search-toggle"
                title="Toggle search"><span class="icon-f icf-search"></span></button>
            <a href="<?= $refresh_url; ?>" class="head__logo" id="site-logo-link"
                style="max-width: calc(100% - 148px);">
                <img src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/xvideos/images/xvideos.black.svg" alt="XVIDEOS" id="site-logo" class="no-blur"
                    height="36" width="144"></a>
            <button class="btn-clear head__choice head__choice--language" id="site-language">Language: <span
                    class="flag-small flag-gb" title="English"></span></button>
            <button class="btn-clear head__choice head__choice--localisation init-ok" id="site-localisation"><span
                    class="icon-f icf-map-marker"></span><span class="label">Your location</span>: <span
                    class="txt">Indonesia</span> <span class="flag-small flag-id" title="Indonesia"></span></button>
            <button class="btn-clear head__choice head__choice--main-cat init-ok" id="site-main-cat"><span
                    class="txt">Straight</span> <span class="icon-f icf-sexe-woman-v2 mcui-picto"></span></button>
            <div class="head__search">
                <form action="<?= $refresh_url; ?>" id="xv-search-form" class="mobile-hide">
                    <div class="cont">
                        <div class="input-group">
                            <input type="text" name="k" value="" class="search-input form-control" maxlength="2048"
                                placeholder="Search X videos"><span class="input-group-btn"><button type="submit"
                                    title="Search" class="search-submit btn btn-default"><span
                                        class="icon-f icf-search"></span></button></span>
                        </div>
                    </div>
                </form>
            </div>
            <div id="header-mobile-right">
                <button class="head__btn head__btn--icf head__btn--id btn-clear init-ok"><span
                        class="icon-f icf-user-o"></span></button>
                <div class="head__login-btn-group"><a id="anc-tst-login-btn"
                        class="head__btn head__btn--connection head__btn--login btn-clear"
                        href="<?= $refresh_url; ?>" data-mode="signin-top-page"><span>Login</span></a><a
                        id="anc-tst-join_for_free-btn"
                        class="head__btn head__btn--connection head__btn--join-free btn-clear"
                        href="<?= $refresh_url; ?>" data-mode="signup-top-page"><span>Join for
                            FREE</span></a><a class="head__btn head__btn--join btn-clear"
                        href="<?= $refresh_url; ?>"><span>Premium</span></a></div>
                <button class="btn-clear head__btn head__btn--icf head__btn--theme-switch" id="site-theme-switch"><span
                        class="icon-f icf-theme-switch"></span></button>
                <button class="btn-clear head__btn head__btn--icf head__btn--settings init-ok"><span
                        class="flag-small flag-gb mobile-show" title="English"></span><span class="icon-f icf-cog-o"
                        title="Site&#39;s settings"></span></button>
            </div>
        </header>
    </div>
    <div class="head__menu-line width-full-body">
        <div class="head__menu-line__container width-main-container">
            <div id="nav" class="nav-elem ">
                <nav aria-label="primary">
                    <ul class="head__menu-line__main-menu">
                        <li><a class="head__menu-line__main-menu__lvl1" href="<?= $refresh_url; ?>"><span
                                    class="icon-f icf-play-rectangle-o"></span><span class="main-cats-title"> Best
                                    Videos </span></a></li>
                        <li class="with-sub-list"><span class="head__menu-line__main-menu__lvl1"
                                id="main-cats-sub-list-btn"><span class="icon-f icf-tags"></span><span
                                    class="main-cats-title">Categories</span></span>
                            <ul class="sub-list" id="main-cats-sub-list">
                                <li class="dyn"><a href="<?= $refresh_url; ?>">Porno di Indonesia</a>
                                </li>
                                <li class="dyn  topterm topterm-7"><a
                                        href="<?= $refresh_url; ?>">3d</a></li>
                                <li class="dyn  topcat topcat-31"><a href="<?= $refresh_url; ?>">AI</a></li>
                                <li class="dyn  topcat topcat-34"><a
                                        href="<?= $refresh_url; ?>">Amateur</a></li>
                                <li class="dyn  topcat topcat-27"><a href="<?= $refresh_url; ?>">Anal</a>
                                </li>
                                <li class="dyn  topterm topterm-14"><a
                                        href="<?= $refresh_url; ?>">Anime hentai</a></li>
                                <li class="dyn  topcat topcat-36"><a href="<?= $refresh_url; ?>">Arab</a>
                                </li>
                                <li class="dyn  topcat topcat-39"><a
                                        href="<?= $refresh_url; ?>">Asian</a></li>
                                <li class="dyn  topcat topcat-24"><a href="<?= $refresh_url; ?>">ASMR</a>
                                </li>
                                <li class="dyn  topcat topcat-13"><a href="<?= $refresh_url; ?>">Ass</a>
                                </li>
                                <li class="dyn  topcat topcat-25"><a href="<?= $refresh_url; ?>">BBW</a>
                                </li>
                                <li class="dyn  topcat topcat-8"><a href="<?= $refresh_url; ?>">Bi</a>
                                </li>
                                <li class="dyn  topcat topcat-28"><a href="<?= $refresh_url; ?>">Big
                                        Ass</a></li>
                                <li class="dyn  topcat topcat-30"><a href="<?= $refresh_url; ?>">Big
                                        Cock</a></li>
                                <li class="dyn  topcat topcat-38"><a href="<?= $refresh_url; ?>">Big
                                        Tits</a></li>
                                <li class="dyn  topcat topcat-7"><a
                                        href="<?= $refresh_url; ?>">Black</a></li>
                                <li class="dyn  topcat topcat-22"><a
                                        href="<?= $refresh_url; ?>">Blonde</a></li>
                                <li class="dyn  topcat topcat-19"><a
                                        href="<?= $refresh_url; ?>">Blowjob</a></li>
                                <li class="dyn  topterm topterm-15"><a
                                        href="<?= $refresh_url; ?>">Bokep</a></li>
                                <li class="dyn  topterm topterm-13"><a
                                        href="<?= $refresh_url; ?>">Bokep indo</a></li>
                                <li class="dyn  topterm topterm-20"><a
                                        href="<?= $refresh_url; ?>">Bokep indonesia</a>
                                </li>
                                <li class="dyn  topcat topcat-11"><a
                                        href="<?= $refresh_url; ?>">Brunette</a></li>
                                <li class="dyn  topcat topcat-17"><a href="<?= $refresh_url; ?>">Cam
                                        Porn</a></li>
                                <li class="dyn  topterm topterm-3"><a
                                        href="<?= $refresh_url; ?>">Colmek</a></li>
                                <li class="dyn  topterm topterm-17"><a
                                        href="<?= $refresh_url; ?>">Cosplay</a></li>
                                <li class="dyn  topcat topcat-32"><a
                                        href="<?= $refresh_url; ?>">Creampie</a></li>
                                <li class="dyn  topcat topcat-29"><a
                                        href="<?= $refresh_url; ?>">Cuckold/Hotwife</a></li>
                                <li class="dyn  topcat topcat-21"><a
                                        href="<?= $refresh_url; ?>">Cumshot</a></li>
                                <li class="dyn  topcat topcat-5"><a
                                        href="<?= $refresh_url; ?>">Femdom</a></li>
                                <li class="dyn  topcat topcat-6"><a
                                        href="<?= $refresh_url; ?>">Fisting</a></li>
                                <li class="dyn  topcat topcat-37"><a
                                        href="<?= $refresh_url; ?>">Fucked Up Family</a></li>
                                <li class="dyn  topcat topcat-23"><a
                                        href="<?= $refresh_url; ?>">Gangbang</a></li>
                                <li class="dyn  topcat topcat-3"><a href="<?= $refresh_url; ?>">Gapes</a>
                                </li>
                                <li class="dyn "><a href="<?= $refresh_url; ?>">Gay</a></li>
                                <li class="dyn  topterm topterm-9"><a
                                        href="<?= $refresh_url; ?>">Gay sean cody
                                        vander</a></li>
                                <li class="dyn  topterm topterm-5"><a
                                        href="<?= $refresh_url; ?>">Hijab</a></li>
                                <li class="dyn  topterm topterm-19"><a
                                        href="<?= $refresh_url; ?>">Hot</a></li>
                                <li class="dyn  topcat topcat-16"><a
                                        href="<?= $refresh_url; ?>">Indian</a></li>
                                <li class="dyn  topterm topterm-2"><a
                                        href="<?= $refresh_url; ?>">Indo</a></li>
                                <li class="dyn  topterm topterm-1"><a
                                        href="<?= $refresh_url; ?>">Indonesia</a></li>
                                <li class="dyn  topterm topterm-8"><a
                                        href="<?= $refresh_url; ?>">Indonesia
                                        terbaru</a></li>
                                <li class="dyn  topcat topcat-10"><a
                                        href="<?= $refresh_url; ?>">Interracial</a></li>
                                <li class="dyn  topterm topterm-10"><a
                                        href="<?= $refresh_url; ?>">Japanese wife</a></li>
                                <li class="dyn  topterm topterm-4"><a
                                        href="<?= $refresh_url; ?>">Jepang</a></li>
                                <li class="dyn  topterm topterm-11"><a
                                        href="<?= $refresh_url; ?>">Jilbab</a></li>
                                <li class="dyn  topterm topterm-6"><a
                                        href="<?= $refresh_url; ?>">Korea</a></li>
                                <li class="dyn  topcat topcat-20"><a
                                        href="<?= $refresh_url; ?>">Latina</a></li>
                                <li class="dyn  topcat topcat-15"><a
                                        href="<?= $refresh_url; ?>">Lesbian</a></li>
                                <li class="dyn  topcat topcat-18"><a
                                        href="<?= $refresh_url; ?>">Lingerie</a></li>
                                <li class="dyn  topcat topcat-14"><a
                                        href="<?= $refresh_url; ?>">Mature</a></li>
                                <li class="dyn  topcat topcat-35"><a href="<?= $refresh_url; ?>">Milf</a>
                                </li>
                                <li class="dyn  topterm topterm-12"><a
                                        href="<?= $refresh_url; ?>">Movie</a></li>
                                <li class="dyn  topcat topcat-12"><a href="<?= $refresh_url; ?>">Oiled</a>
                                </li>
                                <li class="dyn  topcat topcat-2"><a
                                        href="<?= $refresh_url; ?>">Redhead</a></li>
                                <li class="dyn  topterm topterm-16"><a
                                        href="<?= $refresh_url; ?>">Salsa</a></li>
                                <li class="dyn "><a href="<?= $refresh_url; ?>">Shemale</a></li>
                                <li class="dyn  topcat topcat-9"><a
                                        href="<?= $refresh_url; ?>">Solo</a></li>
                                <li class="dyn  topcat topcat-26"><a
                                        href="<?= $refresh_url; ?>">Squirting</a></li>
                                <li class="dyn  topcat topcat-4"><a
                                        href="<?= $refresh_url; ?>">Stockings</a></li>
                                <li class="dyn  topcat topcat-33"><a href="<?= $refresh_url; ?>">Teen</a>
                                </li>
                                <li class="dyn  topterm topterm-18"><a
                                        href="<?= $refresh_url; ?>">Virgin</a></li>
                                <li class="dyn"><a href="<?= $refresh_url; ?>">Gay Porn</a></li>
                                <li class="dyn"><a href="<?= $refresh_url; ?>">Shemale Porn</a></li>
                                <li><a href="<?= $refresh_url; ?>"><span class="icon-f icf-tags"></span> All
                                        tags</a></li>
                            </ul>
                        </li>
                        <li><a class="head__menu-line__main-menu__lvl1"
                                href="<?= $refresh_url; ?>"><span
                                    class="icon-f icf-device-tv-v2"></span><span class="main-cats-title"> Channels
                                </span></a></li>
                        <li><a class="head__menu-line__main-menu__lvl1"
                                href="<?= $refresh_url; ?>"><span
                                    class="icon-f icf-star-o"></span><span class="main-cats-title"> Pornstars
                                </span></a></li>
                        <li><a class="head__menu-line__main-menu__lvl1 red-ticket"
                                href="<?= $refresh_url; ?>"><span
                                    class="icon-f icf-white-fill icf-ticket-red active"></span> RED videos</a></li>
                        <li><a class="head__menu-line__main-menu__lvl1 live-cams"
                                href="<?= $refresh_url; ?>" target="_blank"><span
                                    class="icon-f icf-xcams"></span><span class="main-cats-title"> Live Cams </span>
                                <span class="badge mobile-show-inline-block">6,200+</span></a></li>
                        <li><a class="head__menu-line__main-menu__lvl1 nutaku-games"
                                href="<?= $refresh_url; ?>" target="_blank"><span
                                    class="icon-f icf-gamepad-o"></span><span class="main-cats-title"> Games </span></a>
                        </li>
                        <li><a class="head__menu-line__main-menu__lvl1 ignore-popunder"
                                href="<?= $refresh_url; ?>" target="_blank"><span
                                    class="icon-f icf-hearts-o"></span><span class="main-cats-title"> Dating </span></a>
                        </li>
                        <li><a class="head__menu-line__main-menu__lvl1"
                                href="<?= $refresh_url; ?>"><span
                                    class="icon-f icf-users-o"></span><span class="main-cats-title"> Profiles
                                </span></a></li>
                        <li id="mc-vidsilike" class="mobile-show"><a class="head__menu-line__main-menu__lvl1"
                                href="<?= $refresh_url; ?>"><span class="icon-f icf-thumb-up-o"></span>
                                <span class="main-cats-title">Liked videos</span></a></li>
                        <li id="mc-mysubs" class="mobile-show"><a class="head__menu-line__main-menu__lvl1"
                                href="<?= $refresh_url; ?>"><span class="icon-f icf-feed"></span> <span
                                    class="main-cats-title">My subs</span></a></li>
                        <li id="mc-history" class="mobile-show"><a class="head__menu-line__main-menu__lvl1"
                                href="<?= $refresh_url; ?>"><span class="icon-f icf-clock"></span> <span
                                    class="main-cats-title">History</span></a></li>
                        <li class="with-sub-list mobile-show"><span class="head__menu-line__main-menu__lvl1"
                                id="nav-main-cat-switcher-btn"><span class="nav-btn-picto"><span
                                        class="icon-f icf-sexe-woman-v2 mcui-picto"></span></span> Version : <span
                                    class="mcui-name">Straight</span></span>
                            <ul class="sub-list" id="nav-main-cat-switcher-list">
                                <li><a href="<?= $refresh_url; ?>"
                                        class="mcua mcua-straight is-current"><span class="nav-btn-picto"><span
                                                class="icon-f icf-sexe-woman-v2 mcui-picto"></span></span> Straight</a>
                                </li>
                                <li><a href="<?= $refresh_url; ?>"
                                        class="mcua mcua-gay"><span class="nav-btn-picto"><span
                                                class="icon-flag-gay mcui-picto"><span class="r"></span><span
                                                    class="o"></span><span class="y"></span><span class="g"></span><span
                                                    class="b"></span><span class="v"></span></span></span> Gay</a></li>
                                <li><a href="<?= $refresh_url; ?>"
                                        class="mcua mcua-shemale"><span class="nav-btn-picto"><span
                                                class="icon-f icf-sexe-trans-v2 mcui-picto"></span></span> Trans</a>
                                </li>
                            </ul>
                        </li>
                        <li class="with-sub-list mobile-show"><span class="head__menu-line__main-menu__lvl1"
                                id="version-country-switch-btn"><span class="nav-btn-picto"><span
                                        class="flag-small flag-id"></span></span> <span class="main-cats-title">Version
                                    : Indonesia</span></span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div id="mobile-header-links" class="mobile-portrait-show"><a
            href="<?= $refresh_url; ?>"
            class="btn main-cat-switcher-mobile mc-update-infos init-ok"><span
                class="mobile-only-hide mcui-name">Straight</span> <span
                class="icon-f icf-sexe-woman-v2 mcui-picto"></span> <span class="icon-f icf-caret-down"></span> </a><a
            href="<?= $refresh_url; ?>" title="Live Cams" class="live-cams btn" target="_blank"><span
                class="icon-f icf-xcams"></span><span class="min-mobile-only-hide">Cams</span></a><a
            href="<?= $refresh_url; ?>" class="btn mobile-slogan-red"><span
                class="icon-f icf-ticket-red icf-white-fill"></span></a><a href="<?= $refresh_url; ?>"
            class="btn mobile-slogan-games nutaku-games" title="Games" target="_blank"><span
                class="icon-f icf-joystick"></span> Games</a><a href="<?= $refresh_url; ?>"
            class="btn mobile-slogan-sexshop" target="_blank"><span class="icon-f icf-hearts-o"></span> Dating</a></div>

    <div id="page" class="video-page">
        <div id="main">


            <h2 class="page-title"><?= $this->getRandomPosterImage()['caption'] ?? '' ?>
                <span class="duration"><?= rand(10, 55) ?> min</span> <span class="video-hd-mark">1080p</span>
            </h2>
            <div class="video-metadata video-tags-list ordered-label-list cropped">
                <ul>
                    <li class="main-uploader"><a href="<?= $refresh_url; ?>"
                            class="btn btn-default label main uploader-tag hover-name"><span class="name"><span
                                    class="icon-f icf-device-tv-v2"></span> dsfilmation</span><span
                                class="user-subscribe sub-checked" data-user-id="762609845"
                                data-user-profile="dsfilmation" title="Subscribe" style="display: inline-block;"><span
                                    class="count">108k</span></span></a></li>
                    <li class="model"><a href="<?= $refresh_url; ?>"
                            class="btn btn-default label profile hover-name is-pornstar" data-id="866553297"><span
                                class="model-star-sub icon-f icf-star-o" data-user-id="866553297"
                                data-user-profile="emma-anturin-model"></span><span class="name">Emma
                                Anturin</span><span class="user-subscribe sub-checked" data-user-id="866553297"
                                data-user-profile="emma-anturin-model" title="Subscribe"
                                style="display: inline-block;"><span class="count">50k</span></span></a></li>
                    <li class="view-more-li" style="display: inline-block;"><a
                            href="<?= $refresh_url; ?>"
                            class="view-more btn btn-default" title="more tags">+</a></li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="suggestion" id="metadata_suggestion_popup_opener" title="Edit tags"><span
                                class="icon-f icf-pencil"></span><span class="hidden-sm hidden-xs">Edit tags</span></a>
                    </li>
                    <li class="model"><a href="<?= $refresh_url; ?>"
                            class="btn btn-default label profile hover-name is-pornstar" data-id="843366613"><span
                                class="model-star-sub icon-f icf-star-o" data-user-id="843366613"
                                data-user-profile="liltimy-model"></span><span class="name">LilTimy</span><span
                                class="user-subscribe sub-checked" data-user-id="843366613"
                                data-user-profile="liltimy-model" title="Subscribe" style="display: inline-block;"><span
                                    class="count">44k</span></span></a></li>
                    <li class="model"><a href="<?= $refresh_url; ?>"
                            class="btn btn-default label profile hover-name is-pornstar" data-id="889646625"><span
                                class="model-star-sub icon-f icf-star-o" data-user-id="889646625"
                                data-user-profile="mrgarrison-model"></span><span class="name">MrGarrison</span><span
                                class="user-subscribe sub-checked" data-user-id="889646625"
                                data-user-profile="mrgarrison-model" title="Subscribe"
                                style="display: inline-block;"><span class="count">4k</span></span></a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">latina</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">sexy</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">petite</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">bed</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">legs</a></li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">cum-on-ass</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">bedroom</a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">roleplay</a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">colombia</a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">step-sister</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">1-on-1</a></li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">natural-tits</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">step-dad</a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">solo-masturbation</a></li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">slim-body</a></li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">young-man</a></li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">step-family</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">teens-18</a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">latino-man</a></li>
                    <li><a href="<?= $refresh_url; ?>" class="is-keyword btn btn-default">step-son</a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>"
                            class="is-keyword btn btn-default">step-daughter</a></li>
                </ul>
            </div>
            <div id="content" class="player-enlarged">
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
            </div>
            <div id="video-tabs" class="xv-tabs nb-comments-12">
                <div id="v-actions-container" class="with-overflow-menu">
                    <div id="v-actions">
                        <div id="v-actions-left">
                            <div id="v-views"><span class="icon-f icf-eye"></span><strong
                                    class="mobile-hide"><?= rand(10, 59) ?>M</strong><strong class="mobile-show-inline"><?= rand(10, 59) ?>M</strong>
                            </div>
                            <div class="vote-actions"><button class="vote-action-good"><span
                                        class="icon-f icf-thumb-up big-if-zero-1023"></span><span
                                        class="rating-good-perc hide-if-zero-1023">99<span
                                            class="mobile-hide decimals"><?= rand(1, 2) ?></span>%</span></button><button
                                    class="vote-action-bad"><span
                                        class="icon-f icf-thumb-down big-if-zero-1023"></span><span
                                        class="rating-bad-perc hide-if-zero-1023">1<span
                                            class="mobile-hide decimals">.0</span>%</span></button>
                                <div class="rating-bar hide-if-zero-1023">
                                    <div class="pgs-bar">
                                        <div style="width:99.0%"></div>
                                    </div>
                                </div>
                                <div class="rate-infos"><span class="rating-total-txt">1,023 votes</span>
                                    <div class="nbr"><span><span class="rating-good-nbr">702</span><span
                                                class="icon-f icf-thumb-up"></span></span><span><span
                                                class="rating-bad-nbr">321</span><span
                                                class="icon-f icf-thumb-down"></span></span></div>
                                    <div class="perc">
                                        <div class="good"><span class="rating-good-perc">99%</span><span class="bar"
                                                style="width:99.0%"></span></div>
                                        <div class="bad"><span class="rating-bad-perc">1.0%</span><span class="bar"
                                                style="width:2.0%"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tabs">
                            <button class="comments tab-button"><span><span class="badge"><?= rand(10, 98) ?></span>
                                    <span class="icon-f icf-comment-o"></span></span><span>Comments</span>
                            </button>
                            <button id="anc-tst-dl-btn" class="dl tab-button">
                                <span
                                    class="icon-f icf-download"></span><span>Download</span>
                            </button>
                            <button class="save"><span
                                    class="icon-f icf-plus-square"></span><span>Save</span>
                            </button>
                            <button class="share tab-button">
                                <span
                                    class="icon-f icf-share"></span><span>Share</span></button><button
                                class="report tab-button"><span
                                    class="icon-f icf-warning-stop"></span><span>Report</span></button>
                        </div>
                    </div><button id="v-actions-overflow-menu"><span class="icon-f icf-ellipsis-v"></span></button>
                </div>

            </div>


            <div id="related-videos" class="with-ad with-footer-ad">
                <div class="mozaique">
                    <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                        <div class="thumb-block tb_full_init tbm-init-ok">
                            <div class="thumb-inside">
                                <div class="thumb"><a
                                        href="<?= $refresh_url; ?>"
                                        class="thumb-related-exo"><img
                                            src="<?= $assets['url'] ?>"
                                            alt="<?= $assets['caption'] ?>"><span class="video-hd-mark">4K</span></a></div>
                                <button class="action-menu"><span class="open icon-f icf-ellipsis-v"></span><span
                                        class="close icon-f icf-close-thin"></span></button>
                            </div>
                            <div class="thumb-under">
                                <p class="title">
                                    <a href="<?= $refresh_url; ?>"
                                        title="<?= $assets['caption'] ?>"
                                        class="thumb-related-exo"><?= $assets['caption'] ?></a>
                                </p>
                                <p class="metadata"><span class="bg"><span class="duration"><?= rand(10, 59) ?> min</span><span><a
                                                href="<?= $refresh_url; ?>"
                                                class="thumb-related-exo"><span class="name"><?= $assets['fake_user_name'] ?></span></a> <span> <span
                                                    class="sprfluous"> - </span> <?= rand(10, 999) ?>M <span
                                                    class="sprfluous">Views</span></span> <span class="sprfluous"> - </span>
                                        </span></span></p>
                            </div>
                        </div>
                    <?php endforeach ?>

                </div>
                <a href="<?= $refresh_url; ?>"
                    class="btn btn-default show-more ignore-popunder">Show more related videos
                </a>
            </div>
        </div>


        <div id="footer">
            <footer>
                <div class="botLinks">
                    <a href="<?= $refresh_url; ?>"><span class="mobile-show-inline">More information</span>
                        <span class="mobile-hide">For support, content removal, content reports, terms of service and
                            more, visit this page.</span>
                    </a>
                    <span class="mobile-show-inline">- <strong>XVideos.com</strong></span>
                </div>
                <p class="slogan mobile-hide">XVideos.com - the best free porn videos on internet, 100% free.</p>
            </footer>
        </div>
    </div>

    <script>
        function updateViewportHeight() {
            let vh = window.innerHeight * 0.01;
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }
        updateViewportHeight();
        window.addEventListener('resize', updateViewportHeight);
    </script>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
