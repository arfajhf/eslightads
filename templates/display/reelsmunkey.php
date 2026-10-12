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
    <meta name="theme-color" content="#0F101F">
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
    <link rel="stylesheet" href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/reelsmunkey/css/style.css" />
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
    <style>
        .fixed_nav {
            z-index: 99 !important;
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
    <div id="__next">
        <nav class="w-full flex py-2 px-4 justify-between items-center navbar fixed_nav">
            <a href="<?= $refresh_url; ?>">
                <img alt="Reels Munkey logo"
                    src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/reelsmunkey/images/vercel.9862e11f.svg"
                    width="980" height="507" decoding="async" data-nimg="1" class="xs:w-[70px] md:w-[85px] h-32[px]"
                    loading="lazy" style="color: transparent;">
            </a>
            <div class="flex justify-between items-center">
                <div class=" flex justify-between items-center cursor-pointer search relative">
                    <img alt="search icon"
                        src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/reelsmunkey/images/search.98ddd8eb.svg"
                        width="288" height="288" decoding="async" data-nimg="1" class="xs:w-[30px] md:w-[30px] h-[30px]"
                        loading="lazy" style="color: transparent;"><input class="search_input" placeholder="Search something"
                        value="">
                    <div class="search_text">Search</div>
                </div>

                <div class="xs:hidden sm:block categories cursor-pointer">
                    <div class="f_13">Categories</div>

                </div>
                <div class="xs:block sm:hidden">
                    <img alt="navbar icon"
                        src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/reelsmunkey/images/nav-ico.webp"
                        width="64" height="64" decoding="async" data-nimg="1" class="h-[35px]" loading="lazy"
                        style="color: transparent;">
                </div>
            </div>
        </nav>
        <main class="md:container mx-auto mb-[30px]">
            <section class="pb-4 px-2 mx-auto xs:block sm:flex justify-between">
                <div class="xs:w-[100%] sm:w-[65%] mr-1">

                    <div class="relative">

                        <div style="position: relative; z-index: 10; top: 60px;">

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
                    <div class="flex xs:flex-col md:flex-row justify-between" style="margin-top: 60px;">
                        <h1 class="f_11 py-1"><?= $this->getRandomPosterImage()['caption'] ?? '' ?></h1>

                        <div class="flex items-center small_content">
                            <time><?= date("F j, Y",  mt_rand(strtotime("2024-01-01"), strtotime("2025-03-31"))) ?></time>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <ul class="flex items-center">
                            <li class="mr-1 capitalize px-1 border border-white-500 cursor-pointer"><a
                                    href="<?= $refresh_url; ?>">Thots</a></li>
                            <li class="mr-1 capitalize px-1 border border-white-500 cursor-pointer"><a
                                    href="<?= $refresh_url; ?>">Nudes</a></li>
                        </ul>

                    </div>
                </div>
                <section aria-label="Comments Section"
                    class="comments xs:w-[100%] sm:w-[35%] xs:px-0 sm:px-3 xs:h-[35vh] sm:h-[83vh] xs:mt-5 sm:mt-0">
                    <div class="flex flex-col h-[100%] comment-container">
                        <h2 class="f_11">Comments</h2>
                        <div class="comment-list flex-1" role="feed" aria-label="Comments list">
                            <?php $uname = $this->getRandomPosterImage()['fake_user_name']; ?>
                            <article class="comment mt-2 flex">
                                <div class="cmt_circle capitalize f_9 mt-[8px]"><?= substr($uname, 0, 1) ?></div>
                                <div class="fn12 w-[100%]">
                                    <div class="flex justify-between">
                                        <div class="clff f_9 capitalize"><?= $uname ?></div>
                                        <time class="fn_11"><?= date("F j, Y",  mt_rand(strtotime("2024-01-01"), strtotime("2025-03-31"))) ?></time>
                                    </div>

                                </div>
                            </article>
                        </div>
                        <div class="mainForm"><input type="email" name="enter your email"></div>
                        <div class="chat_input_box mt-2">
                            <div class="text-box"><input type="text" class="w-[100%]" maxlength="20" placeholder="Add your name...">
                            </div>
                        </div>
                        <div class="chat_input_box mt-2"><textarea maxlength="300" rows="3" placeholder="Type something..."
                                class="text-box f_14 empty-node" style="overflow: scroll;"></textarea>
                            <div class="chat_submit">
                                <img alt="submit message"
                                    src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/reelsmunkey/images/next.webp"
                                    width="50" height="50" decoding="async" data-nimg="1" class="" loading="lazy"
                                    style="color: transparent;">
                            </div>
                        </div>
                    </div>
                </section>
            </section>
            <section class="w-full">

                <section class="pt-4">
                    <h3 class="p-2 font-bold f_11">Related Reels :</h3>
                    <ul class="w-full flex flex-wrap mt1">
                        <?php foreach ($this->mergeAndShuffleImages() as $assets) : ?>
                            <li class="xs:w-1/2 sm:w-1/4 p-2 cursor-pointer">
                                <a href="<?= $refresh_url; ?>">
                                    <div class="images_cover relative">
                                        <img alt="<?= $assets['caption'] ?>"
                                            src="<?= $assets['url'] ?>"
                                            width="330" height="560" decoding="async" data-nimg="1" class="images"
                                            style="color: transparent; background-size: cover; background-position: 50% 50%; background-repeat: no-repeat;">
                                        <div class="cover_tag_container flex absolute">
                                            <div class="cover_tag">#nsfw</div>
                                            <div class="cover_tag">#nudes</div>
                                        </div>
                                    </div>
                                    <div>
                                        <h2 class="f_11"><?= $assets['caption'] ?></h2>
                                        <div class="small_content"> <time><?= date("F j, Y",  mt_rand(strtotime("2024-01-01"), strtotime("2025-03-31"))) ?></time></div>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </section>

            </section>
        </main>
        <footer class="md:container w-full mx-auto border-t p-2">
            <div class="w-full sm:flex items-center">

                <div class="xs:w-full sm:w-1/3 sm:px-[5px] xs:py-[3px] sm:py-[0px]">
                    <a href="<?= $refresh_url; ?>">Check our
                        supporters </a></b><b><a href="<?= $refresh_url; ?>">18 USC 2257</a></b>
                </div>
            </div>
    </div>

    </footer>
    </div>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
