<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Ads {
    private static $ad_codes_cache = null;
    private static $ad_index = 0;
    private $post_counter = 0; // To track loop iterations on Home

    // NEW: Flag to prevent double printing of the Top Ad
    private $top_ad_rendered = false;

    public function __construct() {
        // Do not run in admin
        if (is_admin()) {
            return;
        }

        $this->register_hooks();
    }

    private function register_hooks() {
        // --- 1. HOME PAGE HOOKS ---
        add_action('loop_start', [$this, 'render_home_top']);
        add_action('the_post',   [$this, 'render_home_middle']);
        add_action('loop_end',   [$this, 'render_home_bottom']);

        // --- 2. SINGLE POST HOOKS ---
        // Hooked to loop_start to appear BEFORE the Title
        add_action('loop_start', [$this, 'render_single_top']);

        // Middle & Bottom Ads (Inside Content)
        add_filter('the_content', [$this, 'inject_single_content_ads']);
    }

    /**
     * HOME: Display Ad Above Article List
     */
    public function render_home_top($query) {
        if ($this->is_target_home($query)) {
            $this->post_counter = 0; // Reset counter
            echo $this->get_ready_ad('home_top', 'Home: Atas List Artikel');
        }
    }

    /**
     * HOME: Display Ad in Middle of Article List
     */
    public function render_home_middle($post_object) {
        global $wp_query;

        if ($this->is_target_home($wp_query)) {
            $this->post_counter++;
            $total_posts = $wp_query->post_count;
            $middle_index = ceil($total_posts / 2);

            if ($this->post_counter == $middle_index) {
                echo $this->get_ready_ad('home_middle', 'Home: Tengah List Artikel');
            }
        }
    }

    /**
     * HOME: Display Ad Below Article List
     */
    public function render_home_bottom($query) {
        if ($this->is_target_home($query)) {
            echo $this->get_ready_ad('home_bottom', 'Home: Bawah List Artikel');
        }
    }

    /**
     * SINGLE: Display Ad ABOVE Title
     * (Fixed to run only ONCE)
     */
    public function render_single_top($query) {
        // 1. Safety: If we already printed it, stop immediately.
        if ($this->top_ad_rendered) {
            return;
        }

        // 2. Ensure strictly main query and single post
        if ($query->is_main_query() && $query->is_singular('post')) {
            echo $this->get_ready_ad('single_top', 'Artikel: Atas Judul (Sebelum Judul)');

            // 3. Set flag to TRUE so it never runs again on this page load
            $this->top_ad_rendered = true;
        }
    }

    /**
     * SINGLE: Inject Ads (Middle, Bottom)
     */
    public function inject_single_content_ads($content) {
        if (is_singular('post') && in_the_loop() && is_main_query()) {

            $ad_middle = $this->get_ready_ad('single_middle', 'Artikel: Tengah Artikel');
            $ad_bottom = $this->get_ready_ad('single_bottom', 'Artikel: Akhir Artikel');

            // Insert Middle
            if (!empty($ad_middle)) {
                $content = $this->insert_after_middle_paragraph($content, $ad_middle);
            }

            // Append Bottom
            if (!empty($ad_bottom)) {
                $content = $content . $ad_bottom;
            }
        }
        return $content;
    }

    /**
     * Helper: Insert content after the middle paragraph
     */
    private function insert_after_middle_paragraph($content, $ad_code) {
        $paragraphs = explode('</p>', $content);
        $total_p = count($paragraphs);

        if ($total_p >= 3) {
            $middle_index = floor($total_p / 2);
            $new_content = '';

            foreach ($paragraphs as $index => $paragraph) {
                if (trim($paragraph)) {
                    $new_content .= $paragraph . '</p>';
                }
                if ($index == $middle_index - 1) {
                    $new_content .= $ad_code;
                }
            }
            return $new_content;
        }
        return $content;
    }

    /**
     * Helper: Check if we are on Home/Front Page Main Query
     */
    private function is_target_home($query) {
        return $query->is_main_query() && ($query->is_home() || $query->is_front_page());
    }

    /**
     * Helper: Get Ad Code (or Demo Wrapper)
     */
    private function get_ready_ad($position_key, $demo_title) {
        if (isset($_GET['demo'])) {
            return $this->get_demo_html($demo_title);
        }
        return $this->get_random_ad_code();
    }

    /**
     * Helper: Fetch Random Ad from DB
     */
    private function get_random_ad_code() {
        if (self::$ad_codes_cache === null) {
            global $wpdb;
            $settings_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings';
            self::$ad_codes_cache = [];

            if ($wpdb->get_var("SHOW TABLES LIKE '$settings_table'") != $settings_table) {
                return '';
            }

            $settings = $wpdb->get_row("SELECT * FROM {$settings_table} LIMIT 1", ARRAY_A);
            if (!empty($settings)) {
                for ($i = 1; $i <= 5; $i++) {
                    $ad = TigerROI_Helpers::maybe_b64_decode($settings["kode_iklan_$i"] ?? '');
                    if (!empty($ad)) {
                        self::$ad_codes_cache[] = $ad;
                    }
                }
            }
        }

        if (empty(self::$ad_codes_cache)) {
            return '';
        }

        $ad = self::$ad_codes_cache[self::$ad_index % count(self::$ad_codes_cache)];
        self::$ad_index++;
        return $ad;
    }

    /**
     * Helper: Demo HTML Structure
     */
    private function get_demo_html($title) {
        return '
           <div class="demo-ad-placeholder" style="margin: 20px auto; padding: 20px; text-align: center; border: 2px dashed #3498db; background-color: #f0f8ff; max-width: 100%; clear:both;">
                <p style="margin:0; font-weight: bold; color: #2980b9; font-family: sans-serif;">[DEMO MODE] ' . esc_html($title) . '</p>
                <small style="color: #555;">Iklan asli akan muncul di sini tanpa border.</small>
            </div>
        ';
    }
}