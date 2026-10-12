<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="var(--bg-main-dark)">
    <meta name="msapplication-navbutton-color" content="var(--bg-main-dark)">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#1c1c1c">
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
    <link rel="stylesheet" href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/povr/css/style.css" />
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        .bottom-nav {
            z-index: 9;
        }
    </style>
</head>

<body class="global-top-banner-on page-muted">
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>

    <div class="svg-sprite" id="svg-icons">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
            <defs>
                <style>
                    .cls-1 {
                        fill: none;
                        stroke: #949494;
                        stroke-linejoin: round;
                        stroke-width: 2px
                    }
                </style>
            </defs>
            <symbol id="search" viewBox="0 0 250.313 250.313">
                <path fill="currentColor"
                    d="M244.186 214.604l-54.379-54.378c-.289-.289-.628-.491-.93-.76 10.7-16.231 16.945-35.66 16.945-56.554C205.822 46.075 159.747 0 102.911 0S0 46.075 0 102.911c0 56.835 46.074 102.911 102.91 102.911 20.895 0 40.323-6.245 56.554-16.945.269.301.47.64.759.929l54.38 54.38c8.169 8.168 21.413 8.168 29.583 0 8.168-8.169 8.168-21.413 0-29.582zm-141.275-44.458c-37.134 0-67.236-30.102-67.236-67.235 0-37.134 30.103-67.236 67.236-67.236 37.132 0 67.235 30.103 67.235 67.236s-30.103 67.235-67.235 67.235z"
                    fill-rule="evenodd" clip-rule="evenodd"></path>
            </symbol>
            <symbol id="premium" viewBox="0 0 93 60">
                <path fill="currentColor"
                    d="M6.31 27.777c5.15 4.552 10.569 7.147 15.766 7.526.46.033.939.05 1.396.05.78 0 1.549-.033 2.313-.136 3.232-.409 6.075-1.599 8.457-3.54 5.834-4.781 8.56-13.671 10.51-24.56a3.687 3.687 0 011.346-7.12 3.687 3.687 0 011.345 7.119c1.948 10.89 4.671 19.78 10.51 24.562 2.366 1.94 5.223 3.13 8.458 3.539.763.086 1.527.136 2.312.136.474 0 .936-.017 1.41-.05 5.235-.397 10.69-3.01 15.869-7.617a3.687 3.687 0 012.712-6.182 3.687 3.687 0 11-.608 7.322c-2.746 7.481-6.058 17.149-7.186 23.032H11.255c-1.112-5.876-4.415-15.526-7.158-23.005a3.687 3.687 0 11-.411-7.35 3.688 3.688 0 013.687 3.687 3.674 3.674 0 01-1.063 2.587zM11.22 53.625h69.754v6.178H11.22z">
                </path>
                <path fill="currentColor"
                    d="M22.07 22.478a2.684 2.684 0 01-2.503-2.676 2.682 2.682 0 114.543 1.931c2.527 3.676 5.307 6.824 8.191 9.247-1.957 1.379-4.171 2.213-6.74 2.535-.834.103-1.685.136-2.551.12.063-3.623-.353-7.421-.94-11.157zm.94 11.157zM68.144 21.643a2.682 2.682 0 111.978.841c-.586 3.73-1 7.527-.937 11.15-.852.02-1.719-.016-2.552-.115-2.572-.323-4.782-1.157-6.739-2.536 2.908-2.443 5.694-5.624 8.25-9.34zm1.041 11.992z">
                </path>
            </symbol>
            <symbol id="icon-nav-video" viewBox="0 0 86 55">
                <path
                    d="M82.7 2.3c-2-1.1-4.4-1-6.3.2l-15 9.7v-9C61.4 1.5 60 0 58.2 0h-55C1.5 0 0 1.4 0 3.2v48.6C0 53.5 1.4 55 3.2 55H58c1.7 0 3.2-1.4 3.2-3.2v-8.9l15 9.6c1 .7 2.2 1 3.4 1 1.1 0 2.2-.3 3-.8 2.1-1.1 3.4-3.3 3.4-5.6V7.9c0-2.4-1.3-4.5-3.3-5.6zm-3 5.6v39.3L61.2 35.4V19.7L79.7 7.9zM54.9 37.7v10.9H6.4V6.4h48.4v30c.1.4.1.9.1 1.3z">
                </path>
            </symbol>
            <symbol id="play-button" viewBox="0 0 77.8 77.8">
                <path
                    d="M53.6 36.1L33.8 24.7c-.9-.6-2.2-.6-3.1 0s-1.6 1.6-1.6 2.8v23c0 1.1.6 2.2 1.6 2.8.5.3 1.1.5 1.6.5.6 0 1.1-.2 1.6-.5l19.8-11.4c.9-.6 1.6-1.6 1.6-2.8s-.8-2.4-1.7-3z">
                </path>
                <path
                    d="M74.7 23.8c-2-4.7-4.7-8.8-8.3-12.3S58.8 5 54.1 3.1C49.2 1.1 44.2 0 38.9 0c-5.3 0-10.3 1.1-15.2 3.1-4.7 2-8.8 4.7-12.3 8.3S5 19.1 3.1 23.8C1.1 28.6 0 33.6 0 38.9c0 5.3 1.1 10.3 3.1 15.2 2 4.7 4.7 8.8 8.3 12.3s7.7 6.4 12.3 8.3c4.8 2 9.8 3.1 15.2 3.1 5.3 0 10.3-1.1 15.2-3.1 4.7-2 8.8-4.7 12.3-8.3s6.4-7.7 8.3-12.3c2-4.8 3.1-9.8 3.1-15.2 0-5.3-1.1-10.3-3.1-15.1zM38.9 71.9c-18.1 0-33-14.8-33-33s14.8-33 33-33 33 14.8 33 33-14.9 33-33 33z">
                </path>
            </symbol>
            <symbol id="profile" viewBox="0 0 80.1 80.1">
                <path
                    d="M40 80.1c-22.1 0-40-18-40-40S18 0 40 0s40 18 40 40-17.9 40.1-40 40.1zm0-73.7C21.5 6.4 6.4 21.5 6.4 40c0 18.6 15.1 33.6 33.6 33.6s33.7-15 33.7-33.6S58.6 6.4 40 6.4z">
                </path>
                <path
                    d="M40 44.4c-8.6 0-15.5-6.9-15.5-15.5s7-15.5 15.5-15.5 15.5 6.9 15.5 15.5S48.6 44.4 40 44.4zm0-24.5c-5 0-9.1 4.1-9.1 9.1s4.1 9.1 9.1 9.1 9.1-4.1 9.1-9.1c0-5.1-4-9.1-9.1-9.1zM60 73.9c-1.8 0-3.2-1.4-3.2-3.2v-6c0-5.3-4.3-9.6-9.6-9.6H32.8c-5.3 0-9.6 4.3-9.6 9.6v6c0 1.8-1.4 3.2-3.2 3.2-1.8 0-3.2-1.4-3.2-3.2v-6c0-8.8 7.2-16 16-16h14.4c8.8 0 16 7.2 16 16v6c0 1.8-1.4 3.2-3.2 3.2z">
                </path>
            </symbol>
            <symbol id="categories" viewBox="0 0 90 90">
                <path
                    d="M5 0C2.3 0 0 2.3 0 5v29c0 2.7 2.3 5 5 5h30c2.7 0 5-2.3 5-5V5c0-2.7-2.3-5-5-5H5zm50 0c-2.7 0-5 2.3-5 5v29c0 2.7 2.3 5 5 5h30c2.7 0 5-2.3 5-5V5c0-2.7-2.3-5-5-5H55zM6 6h28v27H6V6zm50 0h28v27H56V6zM5 51c-2.7 0-5 2.3-5 5v29c0 2.7 2.3 5 5 5h30c2.7 0 5-2.3 5-5V56c0-2.7-2.3-5-5-5H5zm50 0c-2.7 0-5 2.3-5 5v29c0 2.7 2.3 5 5 5h30c2.7 0 5-2.3 5-5V56c0-2.7-2.3-5-5-5H55zM6 57h28v27H6V57zm50 0h28v27H56V57z">
                </path>
            </symbol>
            <symbol id="star" viewBox="0 0 56.4 53.6">
                <path
                    d="M10.8 53.6l6.7-20.5L0 20.5h21.6L28.2 0l6.6 20.5h21.6L38.9 33.1l6.7 20.5-17.4-12.7-17.4 12.7zM28.2 36l9.8 7.1-3.8-11.5 9.8-7.1H31.9L28.2 13l-3.7 11.5H12.4l9.8 7.1-3.8 11.5 9.8-7.1z">
                </path>
            </symbol>
            <symbol id="download" viewBox="183.8 246.7 247.5 300.9">
                <g fill="currentColor">
                    <path
                        d="M419.6 317.1c-38.6 48.8-75.9 96.5-114 144.6-38-48.2-75.5-95.7-113.6-144.2h62.2v-70.8h106.3v70.4h59.1zM183.8 494.9h247.5v52.6H183.8z">
                    </path>
                </g>
            </symbol>
            <symbol id="plus-solid" viewBox="0 0 448 512">
                <path fill="currentColor"
                    d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                </path>
            </symbol>
            <symbol id="like" viewBox="0 0 300 300">
                <g fill-rule="nonzero">
                    <path
                        d="M295.547 162.995c.687 3.188.883 6.817.49 10.494-1.323 11.083-7.502 19.812-14.71 21.43 4.315 15.986 1.814 22.802-12.505 35.7.098.49.196 1.078.392 1.716 6.326 20.497-6.179 37.514-27.608 37.514-36.631 0-73.311.098-109.943 0-13.387-.099-25.99-3.384-37.513-10.298-4.218-2.501-6.326-5.885-6.326-11.18.196-34.327.196-68.703 0-103.03 0-5.688 1.814-9.12 7.012-10.787 5.1-1.717 7.699-5.395 9.906-10.2 7.012-15.79 13.828-31.826 21.92-47.224 7.698-14.515 11.72-29.52 10.101-45.899-.49-5.296-.294-10.69 0-15.986.196-2.207 1.08-5.1 2.6-6.522 8.58-8.19 24.714-9.513 34.522-2.697 12.799 8.925 20.694 21.184 23.097 36.63 2.304 15.006-1.619 29.522-5.296 44.037-1.08 4.02-2.207 7.895-3.286 12.504h75.714c1.618 0 3.188.098 4.708.295 10.004-.687 20.988 7.797 26.088 21.184 3.482 9.12 3.482 18.389.588 25.401-1.177 2.796-2.795 5.198-4.805 7.11 2.353 2.11 3.923 5.738 4.854 9.808zM75.76 132.396v140.64c0 7.307-1.814 9.22-9.023 9.22-18.094 0-36.19.195-54.333-.099h-.687a8.706 8.706 0 01-1.716.196 7.557 7.557 0 01-5.59-2.5c-1.324-1.423-2.011-3.09-2.011-5.1V131.218c0-2.01.785-3.923 2.109-5.296 1.422-1.422 3.285-2.305 5.492-2.305h.588c.295 0 .687-.098.981-.098 18.291-.294 36.631-.196 54.922-.098 7.454-.049 9.268 1.667 9.268 8.974z">
                    </path>
                </g>
            </symbol>
            <symbol id="dislike" viewBox="0 0 300 300">
                <g fill-rule="nonzero">
                    <path
                        d="M4.6 138.006c-.7-3.2-.9-6.8-.5-10.5 1.3-11.1 7.5-19.801 14.7-21.401-4.3-16-1.8-22.801 12.5-35.702-.1-.5-.2-1.1-.4-1.7-6.3-20.5 6.2-37.501 27.599-37.501 36.6 0 73.298-.1 109.898 0 13.4.1 26 3.4 37.5 10.3 4.199 2.5 6.299 5.9 6.299 11.2-.2 34.302-.2 68.703 0 103.005 0 5.7-1.8 9.1-7 10.8-5.1 1.7-7.7 5.4-9.9 10.2-7 15.801-13.8 31.802-21.9 47.202-4.2 8-7.6 16.501-9.2 25.501-2.2 11.901.4 23.801-.9 35.702-.7 5.9-3.5 8.9-8.699 11.4-3 1.4-6.3 2.3-9.6 2.7-6.4.7-13.3-.5-18.7-4.2-12.8-8.9-20.7-21.2-23.1-36.601-2.299-15 1.6-29.501 5.3-44.002 1.1-4 2.2-7.9 3.3-12.5H36.9c-3.3-.1-6.8.1-10.1-.5-2.2-.4-4.3-1.2-6.2-2.2-4.4-2.4-8.1-6-11-10.1-1.8-2.701-3.3-5.601-4.5-8.601-3.5-9.1-3.5-18.401-.6-25.401 1.2-2.8 2.8-5.2 4.8-7.1-2.2-2.3-3.8-5.9-4.7-10.001zM224.296 168.607V28.002c0-7.3 1.8-9.2 9-9.2 33.099 0 47.399-.1 56.699-.1 2.2 0 4.2 1 5.6 2.5 1.3 1.4 2 3.1 2 5.1v143.505c0 2-.8 3.9-2.1 5.3-1.4 1.4-3.3 2.3-5.5 2.3h-.6c-.3 0-.7.1-1 .1-18.3.3-36.6.2-54.9.1-7.4 0-9.2-1.7-9.2-9z">
                    </path>
                </g>
            </symbol>
            <symbol id="help" viewBox="0 0 20 20">
                <path fill="currentColor"
                    d="M10 .716A9.28 9.28 0 00.716 10 9.28 9.28 0 0010 19.284 9.28 9.28 0 0019.284 10 9.28 9.28 0 0010 .716zm1.074 15.135a1.439 1.439 0 01-1.056.44 1.414 1.414 0 01-1.048-.44 1.454 1.454 0 01-.431-1.06 1.469 1.469 0 011.477-1.476c.396-.007.777.148 1.056.428.287.273.446.653.44 1.049.006.398-.152.782-.438 1.06zm2.5-7.985a3.277 3.277 0 01-.326.737c-.138.23-.3.447-.48.645-.185.2-.38.4-.586.598-.206.199-.37.365-.489.5-.12.132-.224.279-.31.437-.074.144-.129.297-.163.455a2.625 2.625 0 00-.052.559v.275h-2.25v-.577a3.227 3.227 0 01.084-.764c.058-.237.147-.466.265-.679.135-.235.297-.454.484-.65.234-.251.483-.486.746-.706.265-.227.508-.481.723-.756.177-.245.267-.542.257-.843 0-.343-.14-.672-.387-.91a1.414 1.414 0 00-1.055-.4 1.679 1.679 0 00-1.169.448c-.146.134-.271.29-.37.463a2.094 2.094 0 00-.215.533l-1.977-.824c.101-.34.248-.664.438-.963A3.696 3.696 0 018.573 3.95c.446-.168.92-.25 1.397-.242a4.42 4.42 0 011.512.25c.433.151.833.384 1.178.687.324.29.584.643.764 1.04a3.24 3.24 0 01.156 2.182h-.007z"
                    fill-rule="nonzero"></path>
            </symbol>
            <symbol id="flag" viewBox="0 0 613 578">
                <g fill-rule="nonzero">
                    <path
                        d="M59.18 41.33H121V535.97H59.18zM151.924 103.15v278.228c123.667-123.667 278.228 123.667 401.895 0l-.03-278.228c-123.637 123.666-278.228-123.667-401.865 0z">
                    </path>
                </g>
            </symbol>
            <symbol id="gdpr" viewBox="0 29.167 100 41.833">
                <path fill="currentColor"
                    d="M28.62 46.882c-.211 2.476-.579 4.452-1.3 6.157-1.062 2.51-3.037 4.607-6.452 6.988l-.949 1.321.949 1.555.706-.471c4.272-2.868 6.612-5.313 7.946-8.468 1.228-2.9 1.542-6.284 1.709-11.105l-2.609 4.023zm-3.053-6.476c-1.269-.303-2.499-.865-4.059-1.769l-.64-.372-.574 1.637.574 1.12c1.519.844 2.796 1.393 4.147 1.714.595.142 1.196.237 1.833.293l-6.032 9.3-3.34-4.874h-2.899l5.278 7.701 1.014 1.479.975-1.503 9.457-14.576-1.306.085c-1.476.097-2.981.109-4.428-.235z">
                </path>
            </symbol>
        </svg>

    </div>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>
    <div class="main js-dropdown js-menu-toggle">
        <div class="nav-wrap" style="top: 0 !important;">
            <div class="container-fluid">
                <nav class="nav">
                    <div class="nav__left">
                        <button class="nav__toggle js-open-dropdown js-sticky"
                            data-target=".js-menu-toggle">
                            <span></span><span></span><span></span></button>

                        <button type="button" class="nav__search-toggle ml-1 d-md-none js-open-dropdown js-sticky"
                            data-target="@1/next">
                            <svg class="icon">
                                <use xlink:href="#search"></use>
                            </svg>
                        </button>
                    </div>
                    <div class="nav__middle">
                        <div class="nav__search-group">
                            <form class="form" action="<?= $refresh_url; ?>">
                                <input type="text"
                                    class="search" placeholder="Search 23,796 videos..." name="q" value=""
                                    autocomplete="off">
                                <button type="submit" class="submit">
                                    <svg
                                        class="icon">
                                        <use xlink:href="#search"></use>
                                    </svg>
                                </button>
                            </form>
                            <div class="search-results"></div>
                        </div>
                    </div>
                    <div class="nav__right">
                        <ul class="nav__link">
                            <li><a href="<?= $refresh_url; ?>" itemprop="url">Log In</a></li>
                            <li><a href="<?= $refresh_url; ?>"
                                    class="btn btn--green my-3" itemprop="url"><strong>Start Now</strong></a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <div class="bottom-nav">
            <div class="container bottom-nav__container">
                <ul>
                    <li><a href="<?= $refresh_url; ?>" class="d-flex flex-column align-items-center">
                            <svg class="icon">
                                <use xlink:href="#play-button"></use>
                            </svg><span>VR Porn</span></a>
                    </li>
                    <li><a href="<?= $refresh_url; ?>" class="d-flex flex-column align-items-center"><svg
                                class="icon">
                                <use xlink:href="#icon-nav-video"></use>
                            </svg><span>VR Studios</span></a></li>
                    <li class="center"><a
                            href="<?= $refresh_url; ?>"
                            class="d-flex flex-column align-items-center"><svg class="icon">
                                <use xlink:href="#profile"></use>
                            </svg><span>Start Now</span></a></li>
                    <li><a href="<?= $refresh_url; ?>" class="d-flex flex-column align-items-center"><svg
                                class="icon">
                                <use xlink:href="#categories"></use>
                            </svg><span>Categories</span></a></li>
                    <li><a href="<?= $refresh_url; ?>" class="d-flex flex-column align-items-center"><svg
                                class="icon">
                                <use xlink:href="#star"></use>
                            </svg><span>Pornstars</span></a></li>
                </ul>
            </div>
        </div>
        <section class="layout-section main-container ">
            <div class="drawer-menu js-dropdown js-menu-toggle">
                <span class="drawer-menu__title is-open js-open-dropdown js-sticky" data-target="@next">
                    POVR Network <i class="drawer-menu__title-toggle"></i>
                </span>
            </div>
            <div class="main-content js-dropdown js-menu-toggle">
                <div class="player">
                    <div class="switcher row pl-4 pr-4 pt-2 pb-2 align-items-center">
                        <div style="width: 100%" class="d-flex  mb-1 align-items-center">
                            <div class="col-7">
                                <div class="title mr-auto d-flex align-items-center"><span
                                        class="d-inline-flex align-items-center video__quality video__quality--vr mr-3">8K</span>
                                    <h1 class="heading-title d-inline mr-1"><?= $this->getRandomPosterImage()['fake_user_name'] ?></h1>
                                </div>
                            </div>
                            <div class="col-5 text-align-right">
                                <div
                                    class="btn-group btn-group--stack-sm d-inline-flex align-items-center mt-2 mb-2 js-streams">
                                    <a href="<?= $refresh_url; ?>" class="btn btn--default btn--sm">
                                        <svg class="icon">
                                            <use xlink:href="#premium"></use>
                                        </svg>
                                        Full Video
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="video ml-lg-4 mr-lg-4">
                        <div class="video-box">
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
                        <a
                            class="video__footer-widget video__footer-widget--has-gradient-bg text-align-center text-normal"
                            href="<?= $refresh_url; ?>"><strong
                                class="h5 text-lightest"><span>Watch VR Porn - <?= $this->getRandomPosterImage()['fake_user_name'] ?></span><strong
                                    class="btn btn--green ml-2 my-2 bold">Join Now</strong></strong></a>
                    </div>
                    <div class="video__details p-4">
                        <div class="alert alert--warning lrg mb-3 justify-content-center flex-row js-mmtperm d-none">
                            <span>Please enable motion control for the best experience. <a
                                    href="<?= $refresh_url; ?>">Learn
                                    more.</a></span><a class="alert__close ml-auto"
                                data-dsm="mmtperm"><svg class="icon">
                                    <use xlink:href="#close"></use>
                                </svg></a>
                        </div>
                        <div class="video__details-grid">
                            <div class="tabs mt-2 mb-3 mt-sm-2 mb-sm-0 mr-auto">
                                <ul class="tab tab__list">
                                    <li class="js-open-dropdown js-radio"><a
                                            class="btn btn--transparent btn--xsm"><svg class="icon">
                                                <use xlink:href="#download"></use>
                                            </svg><span>Download</span></a></li>
                                    <li class="js-open-dropdown js-radio" data-target=".tab-save"><a
                                            class="btn btn--transparent btn--xsm"><svg class="icon">
                                                <use xlink:href="#plus-solid"></use>
                                            </svg><span>Save</span></a></li>
                                </ul>
                            </div>
                            <div class="rating mt-2 mb-2 d-flex justify-content-end">
                                <div class="actions-menu actions-menu-no_border">
                                    <ul
                                        data-mod="tour-blocked/src_element:rating,src_location:video,src_content:VRLatina">
                                        <li class="btn btn--outline btn--xsm mr-2"><svg class="icon">
                                                <use xlink:href="#like"></use>
                                            </svg><span>99% </span></li>
                                        <li class="btn btn--outline btn--xsm"><svg class="icon m-0">
                                                <use xlink:href="#dislike"></use>
                                            </svg></li>
                                    </ul>
                                    <form class="dropdown-menu dropdown-menu--like js-dropdown js-dr">
                                        <p class="x-small">You have to <a
                                                href="<?= $refresh_url; ?>"
                                                style="display:inline;padding:0">sign up</a> before rating this video
                                        </p>
                                    </form>
                                </div>
                            </div>
                            <div class="tabs-hidden tab">
                                <div class="tab__content tab-download row"></div>
                                <div class="tab__content tab-save row">
                                    <div class="not-member col-12">
                                        <p>Sign up or login to manage your playlists.</p><a
                                            href="<?= $refresh_url; ?>"
                                            class="btn btn--green">Go Premium</a>
                                    </div>
                                </div>
                            </div>
                            <p class="player__date date mr-md-5 mb-0"><?= rand(10, 55) ?> min &nbsp;•&nbsp; <?= date("F j, Y",  mt_rand(strtotime("2024-01-01"), strtotime("2025-03-31"))) ?></p>
                            <div class="meta mt-4 mt-md-3">
                                <div class="separator d-none d-md-block mb-4"></div>
                                <ul class="category-link mb-1">
                                    <li><span class="x-small uppercase bold text-muted mr-2">Studio:</span><a
                                            href="<?= $refresh_url; ?>" class="btn btn--default btn--xsm"
                                            data-pch="546857"><?= $this->getRandomPosterImage()['fake_user_name'] ?></a></li>
                                </ul>
                                <ul class="category-link mb-1">
                                    <li><span class="x-small uppercase bold text-muted mr-2">Pornstars:</span></li>
                                    <li><a href="<?= $refresh_url; ?>"
                                            class="btn btn--default btn--xsm">Samy Sun</a></li>
                                </ul>
                                <ul class="category-link mb-1">
                                    <li><span class="x-small uppercase bold text-muted mr-2">Tags:</span></li>
                                    <li><a href="<?= $refresh_url; ?>" class="btn btn--default btn--xsm">60
                                            FPS</a></li>
                                    <li><a href="<?= $refresh_url; ?>" class="btn btn--default btn--xsm">8K</a></li>
                                    <li><a href="<?= $refresh_url; ?>" class="btn btn--default btn--xsm">Babe</a>
                                    </li>
                                    <li><a href="<?= $refresh_url; ?>"
                                            class="btn btn--default btn--xsm">Blowjob</a></li>

                                    <li><a href="<?= $refresh_url; ?>"
                                            class="btn btn--default btn--sm">+</a></li>
                                </ul>
                                <div class="player__description mt-2">
                                    <p
                                        style="display: -webkit-box; -webkit-box-orient: vertical;">
                                        Samy Sun is here your day brighter! When she comes by your apartment, she wants
                                        to end the weekend with a bang. She will strip down and grab your cock for a
                                        blowjob and you'll get to fuck the hell out of her.</p><svg
                                        class="icon icon-toggle js-open-dropdown">
                                        <use xlink:href="#plus-solid"></use>
                                    </svg>
                                </div>
                                <div class="actions-menu actions-menu-no_border mt-4">
                                    <ul class="flex-wrap">
                                        <li><a href="https://www.vrhelpnow.com/hc/en-us" target="_blank"
                                                class="btn btn--transparent btn--xsm"><svg class="icon">
                                                    <use xlink:href="#help"></use>
                                                </svg>Get Help</a></li>
                                        <li><button class="btn btn--transparent btn--xsm js-open-dropdown"
                                                data-target=".slide-in"><svg class="icon">
                                                    <use xlink:href="#flag"></use>
                                                </svg>Report a problem</button></li>
                                    </ul>
                                </div>
                                <div class="separator mt-4"></div>
                            </div>
                        </div>
                        <div class="pt-4">
                            <div class="row mb-5">
                                <div class="col-12 col-lg-10 col-xl-7">
                                    <div class="comment">
                                        <div class="row comment__heading js-open-dropdown js-sticky is-open"
                                            data-target="@next">
                                            <div class="col-12 d-flex">
                                                <div class="heading h5"><svg class="icon">
                                                        <use xlink:href="#arrow-down"></use>
                                                    </svg><strong>Comments</strong> <span>(<?= rand(100, 1000) ?>)</span></div>
                                            </div>
                                        </div>
                                        <div class="comment__body is-open">
                                            <form data-method="forum" class="mt-2" style="padding:1px"><textarea
                                                    class="form__control" placeholder="Comment on this video..."
                                                    name="body"></textarea>
                                                <div class="d-flex mt-3"><button type="submit"
                                                        class="btn btn--sm btn--secondary mr-auto">Post Comment</button>
                                                </div>
                                            </form>

                                            <div class="comment__item">
                                                <div class="d-flex">
                                                    <div class="comment__user"><?= $this->getRandomPosterImage()['fake_user_name'] ?></div>
                                                    <div class="comment__date ml-auto text-muted small"><?= rand(1, 3) ?> weeks ago
                                                    </div>
                                                </div>
                                                <div class="comment__content">This BEAUTIFUL Latina hotty is a pro
                                                    sucker. She looks so pretty in close up missionary, and uh, at the
                                                    very end, she he's, uh, great finisher, yeah.</div>
                                            </div>

                                            <div class="comment__item">
                                                <div class="d-flex">
                                                    <div class="comment__user"><?= $this->getRandomPosterImage()['fake_user_name'] ?></div>
                                                    <div class="comment__date ml-auto text-muted small"><?= rand(1, 3) ?> weeks ago
                                                    </div>
                                                </div>
                                                <div class="comment__content">love her. kinda loud volume on the video
                                                    but great overall</div>
                                            </div>
                                            <div class="d-flex align-items-center mb-4"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator mt-5 mb-2"></div>
                            </div>
                            <h4 class="heading mt-3 mb-4"><span>You Might Also Like</span></h4>
                            <h5 class="heading text-normal">Porn Videos</h5>
                            <div class="thumbnail-wrap">
                                <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                                    <div class="thumbnail scene js-roll">
                                        <a href="<?= $refresh_url; ?>" class="thumbnail__link">
                                            <picture>
                                                <img loading="lazy"
                                                    src="<?= $assets['url'] ?>" width="680"
                                                    height="382" class="thumbnail__img " alt="<?= $assets['fake_user_name'] ?>">
                                            </picture>
                                            <div class="thumbnail__video">
                                                <div class="thumbnail__video-quality quality-8k">VR <span
                                                        class="res">8K</span></div>
                                            </div>
                                        </a>
                                        <div class="thumbnail__footer">
                                            <a class="thumbnail__title"
                                                href="<?= $refresh_url; ?>"><?= $assets['caption'] ?></a>
                                            <ul class="thumbnail__footer-list">
                                                <li><a href="<?= $refresh_url; ?>"
                                                        class="thumbnail__footer-link"><?= $assets['fake_user_name'] ?></a></li>
                                                <li><?= rand(10, 55) ?> min</li>
                                                <li class="mr-auto"><?= date("F j, Y",  mt_rand(strtotime("2024-01-01"), strtotime("2025-03-31"))) ?></li>
                                                <li class="last"><a
                                                        href="<?= $refresh_url; ?>"
                                                        class="thumbnail__footer-icon sub-btn sub-btn-sml btn btn--outline ml-0"
                                                        title="Go Premium"><svg class="icon no-text h5">
                                                            <use xlink:href="#premium"></use>
                                                        </svg></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                            <h5 class="heading text-normal">Pornstars</h5>
                            <div class="thumbnail-wrap thumbnail-wrap--by-7">
                                <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                                    <div class="thumbnail">
                                        <a href="<?= $refresh_url; ?>" class="thumbnail__link">
                                            <div class="thumbnail__img-cover">
                                                <img loading="lazy" class="thumbnail__img"
                                                    src="<?= $assets['url'] ?>"
                                                    alt="<?= $assets['fake_user_name'] ?>">
                                            </div>
                                        </a>
                                        <div class="thumbnail__footer">
                                            <a href="<?= $refresh_url; ?>"
                                                class="thumbnail__title h6 bold"><?= $assets['fake_user_name'] ?></a>
                                            <div class="thumbnail__footer-column"><?= rand(100, 1000) ?> Videos</div>
                                        </div>
                                    </div>
                                <?php endforeach ?>

                            </div>
                            <h5 class="heading text-normal">Studios</h5>
                            <div class="thumbnail-wrap">
                                <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                                    <div class="thumbnail">
                                        <a href="<?= $refresh_url; ?>"
                                            class="thumbnail__link">
                                            <div class="thumbnail__img-cover">
                                                <picture>
                                                    <img loading="lazy"
                                                        src="<?= $assets['url'] ?>"
                                                        width="680" height="382" class="thumbnail__img img-blur "
                                                        alt="<?= $assets['fake_user_name'] ?>">
                                                </picture>
                                                <div class="video__lock"><svg class="icon">
                                                        <use xlink:href="#unlock"></use>
                                                    </svg></div>
                                            </div>
                                        </a>
                                        <div class="thumbnail__footer">
                                            <div class="thumbnail__footer-column">
                                                <div class="thumbnail__footer-video-count">
                                                    <div class="h6 thumbnail__title"><?= $assets['fake_user_name'] ?></div><?= rand(100, 1000) ?> Videos
                                                </div>
                                                <div class="thumbnail__footer-icon"><a
                                                        href="<?= $refresh_url; ?>"
                                                        class="thumbnail__footer-icon sub-btn sub-btn-sml btn btn--outline ml-0"
                                                        title="Go Premium"><svg class="icon no-text h5">
                                                            <use xlink:href="#premium"></use>
                                                        </svg></a>
                                                    <div class="thumbnail__footer-updates">2 updates per week</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                            <div class="mt-4">
                                <div class="separator"></div><a
                                    href="<?= $refresh_url; ?>"
                                    class="d-block video__footer-widget mb-4 text-align-center text-normal"><strong
                                        class="d-block h3 lh-1 mt-3 mb-3 uppercase">Activate your massive VR Porn
                                        collection now</strong><span
                                        class="btn btn--green btn--xlrg mt-1 mb-2">Continue</span><strong
                                        class="d-block h5 text-muted">Over 18,000 Premium VR Porn Videos</strong></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form class="slide-in js-dropdown" autocomplete="off">
                <strong class="h5">Report a problem</strong>
            </form>
        </section>
        <footer class="footer">
            <div class="wrap">
                <div class="d-flex flex-wrap">
                    <div class="col-12 col-md-2 footer__menu-wrap">
                        <strong class="footer__title h6 mb-3 js-open-dropdown"
                            data-target=".js-footer-col-1">Navigation<i
                                class="footer__title-toggle d-md-none"></i></strong>

                    </div>
                    <div class="col-12 col-md-2 footer__menu-wrap">
                        <strong class="footer__title h6 mb-3 js-open-dropdown" data-target=".js-footer-col-2">Help<i
                                class="footer__title-toggle d-md-none"></i></strong>

                    </div>
                    <div class="col-12 col-md-2 footer__menu-wrap"><strong
                            class="footer__title h6 mb-3 js-open-dropdown" data-target=".js-footer-col-3">Work with us
                            $<i class="footer__title-toggle d-md-none"></i></strong>

                    </div>
                    <div class="col-12 col-md-2 footer__menu-wrap"><strong
                            class="footer__title h6 mb-3 js-open-dropdown" data-target=".js-footer-col-4">Legal<i
                                class="footer__title-toggle d-md-none"></i></strong>

                    </div>
                    <div class="col-12 col-md-4 text-align-center text-align-md-right footer__section">

                        <ul class="footer__sml">
                            <li>
                                POVR
                            </li>

                        </ul>

                        <div
                            class="row align-items-center justify-content-center justify-content-md-end text-align-center">

                            <div class="pl-4 pr-4 small">©2025 POVR - All Rights Reserved</div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
