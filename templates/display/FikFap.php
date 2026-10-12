<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html lang="en" style="--vh: 8.4399px;">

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
    <link rel="stylesheet" href="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/FikFap/css/style.css" />
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/header-script.php'; ?>
</head>

<body>
    <script>
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', () => {
            window.location.href = window.location.href;
        });
    </script>
    <noscript>
        If you just enable JavaScript, we'll deliver authentic porn
        optimized for your phone/tablet. Simply swipe to discover an endless
        stream of fresh content.
    </noscript>
    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/display-ads.php'; ?>
    <div class="flex flex-col min-h-screen-fixed touch-pan-y no-link-highlight">
        <div class="flex flex-col grow w-full mx-auto"
            style="padding-bottom: calc(56px + env(safe-area-inset-bottom));">
            <div class="relative flex flex-col grow items-center overflow-hidden">
                <div class="relative w-full grow touch-none overflow-hidden flex justify-center items-center ">
                    <div class="absolute top-0 bottom-0 left-0 right-0 will-change-transform" style="transform: none;">
                        <div class="relative h-full w-full flex m-auto bg-center bg-cover overflow-hidden justify-center rounded-md"
                            style="border-top: 1px solid black;">
                            <div class="relative w-full md:w-auto md:aspect-mobile">
                                <div class="absolute top-0 bottom-0 left-0 right-0 select-none">
                                    <video id="videoplayer" controlslist="nodownload"
                                        class="h-full w-full object-cover object-center pointer-events-none  rounded-md"
                                        preload="auto" playsinline="" loop="" autoplay loop muted
                                        src="" poster="https://i.pinimg.com/736x/cf/df/71/cfdf7123f69072b4986167c7133b814e.jpg"></video>

                                    <div class="absolute top-0 bottom-0 left-0 right-0 flex justify-center items-center " id="playButton" onclick="togglePlay()">
                                        <div class="h-16 w-16 opacity-70"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon">
                                                <path fill-rule="evenodd" d="M4.5 5.653c0-1.427 1.529-2.33 2.779-1.643l11.54 6.347c1.295.712 1.295 2.573 0 3.286L7.28 19.99c-1.25.687-2.779-.217-2.779-1.643V5.653Z" clip-rule="evenodd"></path>
                                            </svg></div>
                                    </div>

                                    <div
                                        class="absolute top-0 bottom-0 left-0 right-0 flex justify-center items-center pointer-events-none video-loader">
                                        <div class="h-16 w-16">
                                            <img src="<?= TIGERROI_PLUGIN_URL ?>assets/vendor/FikFap/images/loader.gif" alt="">

                                        </div>
                                    </div>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 top-0 select-none pointer-events-auto">
                                </div>
                                <div
                                    class="absolute bottom-0 left-0 right-0 h-60 bg-linear-to-t from-black opacity-30 pointer-events-none select-none">
                                </div>
                                <div class="absolute bottom-0 h-8 left-0 right-0 justify-center">
                                    <div
                                        class="absolute flex flex-col bottom-4 w-16 sidebar-position items-center justify-center select-none ">
                                        <div class="p-2">
                                            <div
                                                class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden border-2 relative mb-4 story-pulsating-brand border-brand">
                                                <div class="absolute top-0 w-10 flex justify-center">
                                                    <div class="font-bold text-center rounded-b select-none bg-brand"
                                                        style="font-size: 0.4em; line-height: 1; padding: 2px;">LIVE
                                                    </div>
                                                </div><img loading="eager" id="image-eager"
                                                    src="<?= $this->getRandomPosterImage()['url'] ?? '' ?>"
                                                    style="min-height: 40px; min-width: 40px;">
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-6">
                                            <div class="w-8 cursor-pointer ">
                                                <div class="  drop-shadow-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                        stroke="currentColor" aria-hidden="true" data-slot="icon">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z">
                                                        </path>
                                                    </svg></div>
                                                <div class="flex justify-center text-center text-xs select-none" id="video-likes">699
                                                </div>
                                            </div>
                                            <div class="w-8 cursor-pointer ">
                                                <div class="undefined drop-shadow-sm"><svg
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        aria-hidden="true" data-slot="icon">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z">
                                                        </path>
                                                    </svg></div>
                                            </div>
                                            <div>
                                                <div class="w-8 cursor-pointer ">
                                                    <div class="undefined drop-shadow-sm"><svg
                                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                            fill="currentColor" aria-hidden="true" data-slot="icon"
                                                            class="p-0.5">
                                                            <path
                                                                d="M12.232 4.232a2.5 2.5 0 0 1 3.536 3.536l-1.225 1.224a.75.75 0 0 0 1.061 1.06l1.224-1.224a4 4 0 0 0-5.656-5.656l-3 3a4 4 0 0 0 .225 5.865.75.75 0 0 0 .977-1.138 2.5 2.5 0 0 1-.142-3.667l3-3Z">
                                                            </path>
                                                            <path
                                                                d="M11.603 7.963a.75.75 0 0 0-.977 1.138 2.5 2.5 0 0 1 .142 3.667l-3 3a2.5 2.5 0 0 1-3.536-3.536l1.225-1.224a.75.75 0 0 0-1.061-1.06l-1.224 1.224a4 4 0 1 0 5.656 5.656l3-3a4 4 0 0 0-.225-5.865Z">
                                                            </path>
                                                        </svg></div>
                                                </div>
                                            </div>
                                            <div class="w-8 cursor-pointer ">
                                                <div class="undefined drop-shadow-sm"><svg
                                                        xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        aria-hidden="true" data-slot="icon">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z">
                                                        </path>
                                                    </svg></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="absolute bottom-4 left-4 right-20 pointer-events-none ">
                                        <div class="flex flex-row items-center gap-x-2 mb-2">
                                            <div>
                                                <img id="profile-picture"
                                                    src="<?= $this->getRandomPosterImage()['url'] ?? '' ?>"
                                                    class="h-10 w-10 rounded-full overflow-hidden cursor-pointer">
                                            </div>
                                            <div>
                                                <div class="flex items-center">
                                                    <h1 class="text-semi-bold pointer-events-auto cursor-pointer mt-2" id="video-username">
                                                        _YourDreamGirl_</h1>
                                                    <div class="ml-1 h-3 w-3 text-brand"><svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 122.88 116.87" height="100%" width="100%">
                                                            <polygon fill="currentColor"
                                                                points="61.37 8.24 80.43 0 90.88 17.79 111.15 22.32 109.15 42.85 122.88 58.43 109.2 73.87 111.15 94.55 91 99 80.43 116.87 61.51 108.62 42.45 116.87 32 99.08 11.73 94.55 13.73 74.01 0 58.43 13.68 42.99 11.73 22.32 31.88 17.87 42.45 0 61.37 8.24 61.37 8.24">
                                                            </polygon>
                                                            <path fill="#fff"
                                                                d="M37.92,65c-6.07-6.53,3.25-16.26,10-10.1,2.38,2.17,5.84,5.34,8.24,7.49L74.66,39.66C81.1,33,91.27,42.78,84.91,49.48L61.67,77.2a7.13,7.13,0,0,1-9.9.44C47.83,73.89,42.05,68.5,37.92,65Z">
                                                            </path>
                                                        </svg></div>
                                                </div>
                                            </div>
                                            <div><button class="flex flex-row items-center gap-x-1 h-6 py-0 px-3 rounded-full text-xs font-semibold border pointer-events-auto select-none cursor-pointer 
            px-2 
             transition-colors duration-100 ease-in  bg-white/0 hover-hover:hover:bg-white/20">Follow</button></div>
                                        </div>
                                        <div class="pointer-events-auto mb-2 text-sm font-accent-50 overflow-hidden gap-1 flex"
                                            data-test="content-label">
                                            <div class="text-ellipsis overflow-hidden grow whitespace-nowrap" id="video-description">
                                                xxx!</div><button class="whitespace-nowrap opacity-60">see
                                                more</button>
                                        </div>

                                        <div class="flex flex-row gap-2 flex-wrap">
                                            <div><button
                                                    class="flex flex-row items-center gap-x-1 h-6 px-1.5 rounded-full text-xs text-nowrap font-normal pointer-events-auto select-none cursor-pointer bg-white/20">
                                                    <div class="size-6 py-[2px]"><svg viewBox="0 0 400 400"
                                                            xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                            height="100%" width="100%">
                                                            <path
                                                                d="M137.5 75a125 125 0 1 0 125 125 125 125 0 0 0-125-125Zm0 162.5A37.5 37.5 0 1 1 175 200a37.45 37.45 0 0 1-37.5 37.5Z"
                                                                opacity=".8"></path>
                                                            <path
                                                                d="M278 168.75c31.76 9.14 69.25 0 69.25 0-10.88 47.5-45.38 77.25-95.13 80.87A124.73 124.73 0 0 1 137.5 325L175 205.81C213.55 83.3 233.31 75 324.73 75h62.77c-10.5 46.25-46.69 81.58-109.5 93.75Z">
                                                            </path>
                                                        </svg></div>
                                                </button></div>
                                            <div><button
                                                    class="flex flex-row items-center gap-x-1 h-6 px-2.5 rounded-full text-xs text-nowrap font-normal pointer-events-auto select-none cursor-pointer bg-white/20">#<div id="hastag"></div></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="absolute bottom-0 left-0 right-0 h-3 flex flex-col justify-end cursor-pointer no-touch">
                                        <div class="relative h-[2px] opacity-50 bg-white"
                                            id="video-progress" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute top-0 bottom-0 left-0 right-0 flex justify-center items-center pointer-events-none">
                        <div
                            class="absolute top-0 left-0 right-0 h-20 bg-linear-to-b from-black opacity-20 pointer-events-none">
                        </div>
                        <div
                            class="relative h-full w-full md:w-auto md:aspect-mobile flex justify-center pointer-events-none">
                            <div class="absolute left-4 top-4 w-6 h-auto text-white select-none">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 7.6 12" height="100%" width="100%"
                                    fill="currentColor">
                                    <path
                                        d="M7.55,1.86L5.74,0.05c0,0-0.08-0.05-0.12-0.05H0.34C0.15,0,0,0.15,0,0.34v9.7c0,0,0.02,0.09,0.05,0.12  l1.79,1.79c0,0,0.08,0.05,0.12,0.05h1.71c0.19,0,0.34-0.15,0.34-0.34V7.84h2.32c0.19,0,0.34-0.15,0.34-0.34V5.89  c0,0-0.02-0.09-0.05-0.12L4.8,3.95h2.46c0.19,0,0.34-0.15,0.34-0.34V1.98C7.6,1.98,7.58,1.89,7.55,1.86z M5.56,1.88  c0,0,0,0.01-0.01,0.01H2c0,0-0.01,0-0.01,0.01v2.32v0.01h2.62c0,0,0.01,0.01,0.01,0.02v1.53c0,0,0,0.01-0.01,0.01H1.99  c0,0-0.01,0.01-0.01,0.02v4.13c0,0,0,0.01-0.01,0.01H0.35c0,0-0.01,0-0.01-0.01V0.36c0,0,0-0.01,0.01-0.01h5.2c0,0,0.01,0,0.01,0.01  C5.56,0.36,5.56,1.88,5.56,1.88z">
                                    </path>
                                </svg>
                            </div>
                            <div
                                class="absolute top-1 left-10 right-10 flex text-white text-nowrap pointer-events-auto touch-auto justify-center">
                                <div class="flex items-center py-1 px-2 cursor-pointer">
                                    <h1 class="text-base leading-none p-2 pr-0 font-bold">For You</h1>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                                        aria-hidden="true" data-slot="icon" class="size-6 mr-0.5">
                                        <path fill-rule="evenodd"
                                            d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-11 rounded-md bg-white overflow-hidden pointer-events-auto text-sm min-w-32 shadow-lg transition-[opacity,margin,visibility] -mt-2 opacity-0 invisible"
                                style="font-size: 0.9375rem; line-height: 0.9375rem;">
                                <a
                                    class="flex gap-3 px-3 py-2 first:pt-4 last:pb-4 text-black select-none"
                                    href="https://fikfap.com/new">
                                    <div class="size-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"
                                            fill="currentColor" aria-hidden="true" data-slot="icon">
                                            <path fill-rule="evenodd"
                                                d="M1 8a7 7 0 1 1 14 0A7 7 0 0 1 1 8Zm7.75-4.25a.75.75 0 0 0-1.5 0V8c0 .414.336.75.75.75h3.25a.75.75 0 0 0 0-1.5h-2.5v-3.5Z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div>New</div>
                                </a><a class="flex gap-3 px-3 py-2 first:pt-4 last:pb-4 text-black select-none"
                                    href="https://fikfap.com/following">
                                    <div class="size-4"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"
                                            fill="currentColor" aria-hidden="true" data-slot="icon">
                                            <path
                                                d="M8.5 4.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM10.9 12.006c.11.542-.348.994-.9.994H2c-.553 0-1.01-.452-.902-.994a5.002 5.002 0 0 1 9.803 0ZM14.002 12h-1.59a2.556 2.556 0 0 0-.04-.29 6.476 6.476 0 0 0-1.167-2.603 3.002 3.002 0 0 1 3.633 1.911c.18.522-.283.982-.836.982ZM12 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z">
                                            </path>
                                        </svg></div>
                                    <div>Following</div>
                                </a>
                            </div>
                            <div
                                class="absolute top-4 w-16 size-7 pointer-events-auto select-none sidebar-position drop-shadow-sm flex justify-center">
                                <div class="w-8">
                                    <svg height="100%" width="100%" viewBox="0 0 30 29"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M12.2569 3.23719C12.5253 2.89679 12.6854 2.4671 12.6854 2C12.6854 0.89543 11.79 0 10.6854 0C9.58083 0 8.6854 0.89543 8.6854 2C8.6854 3.10457 9.58083 4 10.6854 4C10.7312 4 10.7766 3.99846 10.8216 3.99544L13.489 7.86682H4.44698C2.81465 7.86682 1.49138 9.19009 1.49138 10.8224C1.49138 11.2676 1.85227 11.6285 2.29745 11.6285C2.74264 11.6285 3.10353 11.2676 3.10353 10.8224C3.10353 10.0805 3.70501 9.47897 4.44698 9.47897H25.9423C26.6843 9.47897 27.2858 10.0805 27.2858 10.8224C27.2858 11.2676 27.6467 11.6285 28.0918 11.6285C28.537 11.6285 28.8979 11.2676 28.8979 10.8224C28.8979 9.19009 27.5747 7.86682 25.9423 7.86682H15.4465C15.4424 7.86057 15.4382 7.85435 15.434 7.84817L12.2569 3.23719ZM27.2858 25.8692C27.2858 26.6111 26.6843 27.2126 25.9423 27.2126L4.44698 27.2126C3.70501 27.2126 3.10353 26.6111 3.10353 25.8692C3.10353 25.424 2.74264 25.0631 2.29745 25.0631C1.85227 25.0631 1.49138 25.424 1.49138 25.8692C1.49138 27.5015 2.81465 28.8248 4.44698 28.8248L25.9423 28.8248C27.5747 28.8248 28.8979 27.5015 28.8979 25.8692C28.8979 25.424 28.537 25.0631 28.0918 25.0631C27.6467 25.0631 27.2858 25.424 27.2858 25.8692ZM29.9054 14.0467H23.5922V22.4879H29.9999V20.9274H25.4483V18.8585H29.5389V17.4161H25.4483V15.6073H29.9054V14.0467ZM18.4153 22.4879H16.3228L13.5918 14.0467H15.4952L17.375 19.9816H17.3986L19.302 14.0467H21.2173L18.4153 22.4879ZM11.2046 14.0467H9.34846V22.4879H11.2046V14.0467ZM0.685303 14.0467H2.54142V20.9274H6.65563V22.4879H0.685303V14.0467Z"
                                            fill="currentColor"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="fixed bottom-0 left-0 right-0 bg-accent-900 border-accent-950 border-t border-solid"
            style="height: calc(56px + env(safe-area-inset-bottom)); padding-bottom: env(safe-area-inset-bottom);">
            <nav class="h-full w-full mx-auto flex-row flex justify-around items-center mobile-container">
                <div class="no-link-highlight select-none basis-0 grow cursor-pointer">
                    <div
                        class="select-none flex flex-col items-center justify-center flex-1 transition duration-100 ease-out transform false animate-activate-shrink">
                        <div class="h-[28px] w-[28px]"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="currentColor" aria-hidden="true" data-slot="icon">
                                <path
                                    d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z">
                                </path>
                                <path
                                    d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z">
                                </path>
                            </svg></div>
                    </div>
                </div>
                <div class="no-link-highlight select-none basis-0 grow cursor-pointer">
                    <div
                        class="select-none flex flex-col items-center justify-center flex-1 transition duration-100 ease-out transform text-accent-300 false">
                        <div class="h-[28px] w-[28px]"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                </path>
                            </svg></div>
                    </div>
                </div>
                <div class="no-link-highlight select-none basis-0 grow cursor-pointer">
                    <div
                        class="select-none flex flex-col items-center justify-center flex-1 transition duration-100 ease-out transform text-accent-300 false">
                        <div class="h-[28px] w-[28px]"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3">
                                </path>
                            </svg></div>
                    </div>
                </div>
                <div class="no-link-highlight select-none basis-0 grow cursor-pointer">
                    <div
                        class="select-none flex flex-col items-center justify-center flex-1 transition duration-100 ease-out transform text-accent-300 false">
                        <div class="h-[28px] w-[28px]"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z">
                                </path>
                            </svg></div>
                    </div>
                </div>
                <div class="no-link-highlight select-none basis-0 grow cursor-pointer">
                    <div
                        class="select-none flex flex-col items-center justify-center flex-1 transition duration-100 ease-out transform text-accent-300 false">
                        <div class="h-[28px] w-[28px]"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z">
                                </path>
                            </svg></div>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <?php
    $video_assets = $this->mergeAndShuffleImages();

    foreach ($video_assets as &$asset) {
        $asset['video_url'] = $this->getRandomVideoUrl();
    }
    ?>
    <script>
        function updateViewportHeight() {
            let vh = window.innerHeight * 0.01;
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }
        updateViewportHeight();
        window.addEventListener('resize', updateViewportHeight);

        const videos = <?= json_encode($video_assets, JSON_PRETTY_PRINT) ?>;
        let currentIndex = 0;
        const videoPlayer = document.getElementById("videoplayer");
        const overlay = document.querySelector(".video-loader");
        const progressBar = document.getElementById("video-progress");

        let isChanging = false; // Untuk debounce scroll/swipe

        videoPlayer.addEventListener("timeupdate", () => {
            const progress = (videoPlayer.currentTime / videoPlayer.duration) * 100;
            progressBar.style.width = `${progress}%`;
        });

        function hideOverlay() {
            overlay.style.display = "none";
        }

        function showOverlay() {
            overlay.style.display = "flex";
        }

        function setVideo(index, delay = 1000) {

            document.getElementById("profile-picture").src = videos[index]['url'];
            document.getElementById("image-eager").src = videos[index]['url'];
            document.getElementById("video-username").innerText = videos[index]['fake_user_name'];
            document.getElementById("video-description").innerText = videos[index]['caption'];
            document.getElementById("video-likes").innerText = Math.floor(100 * Math.random()) + 'M';
            document.getElementById("hastag").innerText = videos[index]['caption'].split(" ")[Math.floor(Math.random() * videos[index]['caption'].split(" ").length)];
            if (isChanging) return; // Mencegah spam scroll

            isChanging = true;
            videoPlayer.style.opacity = "0";
            videoPlayer.style.transform = "translate3d(0px, 788px, 0px)";
            showOverlay();


            setTimeout(() => {
                videoPlayer.src = videos[index]['video_url'];
                videoPlayer.load();
                videoPlayer.play().catch(() => {});

                setTimeout(() => {
                    videoPlayer.style.opacity = "1";
                    videoPlayer.style.transform = "none";
                    hideOverlay();
                    isChanging = false;
                }, delay);
            }, delay);
        }
        setVideo(currentIndex, 0);

        function changeVideo(direction) {
            if (isChanging) return; // Hindari spam scroll
            currentIndex = (currentIndex + direction + videos.length) % videos.length;
            setVideo(currentIndex);
        }

        let scrollTimeout;
        window.addEventListener("wheel", (event) => {
            if (scrollTimeout) return;
            changeVideo(event.deltaY > 0 ? 1 : -1);
            scrollTimeout = setTimeout(() => (scrollTimeout = null), 600); // Delay antar scroll
        });

        let touchStartY = 0;
        window.addEventListener("touchstart", (event) => {
            touchStartY = event.touches[0].clientY;
        });

        window.addEventListener("touchend", (event) => {
            let touchEndY = event.changedTouches[0].clientY;
            let diff = touchStartY - touchEndY;
            if (Math.abs(diff) > 50 && !isChanging) {
                changeVideo(diff > 0 ? 1 : -1);
            }
        });



        videoPlayer.addEventListener("play", hideOverlay);
        videoPlayer.addEventListener("canplay", hideOverlay);
        videoPlayer.addEventListener("waiting", showOverlay);
        videoPlayer.addEventListener("ended", showOverlay);
    </script>

    <?php include_once TIGERROI_PLUGIN_DIR . '/templates/includes/footer-script.php'; ?>
</body>

</html>
