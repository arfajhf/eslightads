<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Optimization {
    public function __construct() {
        $this->register_hooks();
    }

    private function register_hooks() {
        // Optimasi <head>
        add_action('init', [$this, 'remove_head_meta_tags'], 11);
        add_action('init', [$this, 'remove_emoji_scripts']);
        add_action('wp_head', [$this, 'add_meta_description']);

        // Optimasi Aset (CSS/JS)
        add_filter('script_loader_src', [$this, 'remove_asset_version_query'], 15);
        add_filter('style_loader_src', [$this, 'remove_asset_version_query'], 15);

        // Optimasi Konten & Database
        add_action('init', [$this, 'disable_comments_sitewide']);
        add_filter('option_blogname', [$this, 'filter_site_title_dynamically']);

        // Optimasi Lainnya
        add_action('template_redirect', [$this, 'redirect_404_to_home'], 1);

        // Injeksi Kode
        add_action('wp_head', [$this, 'inject_header_code']);
        add_action('wp_footer', [$this, 'inject_footer_code']);

        // Inject cmp imobi
        add_action('wp_head', [$this, 'inject_cmp_code'], -999);

        // Ahead of inject_cmp_code so nothing this plugin prints can outrun the policy.
        add_action('wp_head', [$this, 'inject_referrer_policy'], -1000);
    }

    public function remove_head_meta_tags() {
        if (!TigerROI_Helpers::is_public_view() || !TigerROI_Helpers::get_option('hapus_tag_meta')) return;

        remove_action("wp_head", "rest_output_link_wp_head", 10);
        remove_action("wp_head", "rsd_link");
        remove_action("wp_head", "wlwmanifest_link");
        remove_action("wp_head", "wp_generator");
        remove_action("wp_head", "wp_shortlink_wp_head");
        remove_action("wp_head", "feed_links", 2);
        remove_action("wp_head", "feed_links_extra", 3);
        remove_action("wp_head", "adjacent_posts_rel_link_wp_head");
        remove_action("wp_head", "wp_oembed_add_discovery_links");

    }

    public function remove_emoji_scripts() {
        if (!TigerROI_Helpers::is_public_view() || !TigerROI_Helpers::get_option('hapus_script_emoji')) return;

        remove_action("wp_head", "print_emoji_detection_script", 7);
        remove_action("wp_print_styles", "print_emoji_styles");
        remove_action("admin_print_scripts", "print_emoji_detection_script");
        remove_action("admin_print_styles", "print_emoji_styles");
        remove_filter("the_content_feed", "wp_staticize_emoji");
        remove_filter("comment_text_rss", "wp_staticize_emoji");
        remove_filter("wp_mail", "wp_staticize_emoji_for_email");
    }

    public function remove_asset_version_query($src) {
        if (!TigerROI_Helpers::is_public_view() || !TigerROI_Helpers::get_option('hapus_versi_query')) return $src;
        if(!is_admin()) {
            $src = remove_query_arg("ver", $src);
        }
        return $src;
        /* if (strpos($src, 'admin-ajax.php') !== false) return $src; */
        /* $parts = explode('?', $src); */
        /* return $parts[0]; */
    }

    public function disable_comments_sitewide() {
        if (!TigerROI_Helpers::get_option('nonaktifkan_komentar')) return;

        // Tutup comment & ping di semua post
        add_filter('comments_open', '__return_false', 99, 2);
        add_filter('pings_open', '__return_false', 99, 2);
        add_filter('comments_array', '__return_empty_array', 99);

        // Hilangkan support comments dari semua post type
        foreach (get_post_types(['public' => true], 'names') as $pt) {
            remove_post_type_support($pt, 'comments');
            remove_post_type_support($pt, 'trackbacks');
        }

        // Blokir submit langsung ke wp-comments-post.php
        if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'wp-comments-post.php') {
            wp_die('Comments are disabled.', 'Forbidden', ['response' => 403]);
        }
    }

    public function filter_site_title_dynamically($value) {
        if (!TigerROI_Helpers::get_option('judul_situs_otomatis')) return $value;

        $host = wp_parse_url(home_url(), PHP_URL_HOST);
        return $host ? $this->hostname_to_title($host) : $value;
    }

    public function redirect_404_to_home() {
        if (!TigerROI_Helpers::is_public_view() || !TigerROI_Helpers::get_option('pengalihan_404')) return;

        if (is_404()) {
            wp_safe_redirect(home_url('/'), 302);
            exit;
        }
    }

    /**
     * Article pages run the same ad stack as the LP and are broken in the same way. Measured
     * 09-07 from an EEA exit on vet.petcins.com: an article serves 5 GAM slots, gpt.js asks
     * Funding Choices once, gets the 10 KB stub back, and __tcfapi never exists -- identical to
     * the LP. With the policy armed the same article resolves the loader (73,243 B), __tcfapi
     * becomes a function and the dialog renders; reproduced on two different articles.
     *
     * Covering them is not tidiness. A reviewer or crawler that lands on an article would
     * otherwise find a GAM page with no consent layer, which is the state we are fixing.
     */
    public function inject_referrer_policy() {
        if (!TigerROI_Helpers::is_public_view()) return;

        echo TigerROI_Helpers::referrer_policy_meta();
    }

    public function inject_header_code() {
        $header_code = TigerROI_Helpers::get_option('header_code');
        if (!TigerROI_Helpers::is_public_view() || empty($header_code)) return;

        echo "\n\n" . $header_code . "\n\n";
    }

    public function inject_cmp_code() {
        $cmp_code = TigerROI_Helpers::get_option('cmp_code');
        if (!TigerROI_Helpers::is_public_view() || empty($cmp_code)) return;

        echo "\n\n" . $cmp_code . "\n\n";
    }

    public function inject_footer_code() {
        $footer_code = TigerROI_Helpers::get_option('footer_code');
        if (!TigerROI_Helpers::is_public_view() || empty($footer_code)) return;

        echo "\n\n" . $footer_code . "\n\n";
    }

    public function add_meta_description() {
        $description = '';
        if (is_singular()) {
            $post = get_queried_object();
            $description = !empty($post->post_excerpt) ? $post->post_excerpt : wp_trim_words(strip_tags($post->post_content), 25);
        } elseif (is_front_page() || is_home()) {
            $description = get_bloginfo('description');
        } elseif (is_archive()) {
            $description = get_the_archive_description();
        }

        if (!empty($description)) {
            echo '<meta name="description" content="' . esc_attr(strip_tags($description)) . '" />' . "\n";
        }
    }

    private function hostname_to_title($host) {
        $host = preg_replace('~^www\.~i', '', (string)$host);
        $parts = explode('.', $host);

        // Get the leftmost part of the domain
        $leftmost = reset($parts); // This retrieves the first element from the array

        return ucwords(str_replace(['-', '_'], ' ', $leftmost));
    }
}