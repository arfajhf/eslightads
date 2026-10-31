<?php
if (!defined('ABSPATH')) {
    exit;
}
class TigerROI_Plugin {
    public function __construct() {
        add_action('admin_menu', [$this, 'rename_plugin_menus'], 99);
    }
    public function rename_plugin_menus() {
        $OElSS = TigerROI_Helpers::get_settings();
        global $menu;
        if (!empty($menu)) {
            goto BFaVE;
        }
        return ;
        BFaVE: $sWNPC = 'tigerroi';
        foreach ($menu as $B0dxt  => $jmb8j) {
            if (!(!empty($jmb8j[2])  && $jmb8j[2]  === $sWNPC)) {
                goto D_bV2;
            }
            $menu[$B0dxt][0] = esc_html($OElSS['plugin_name']);
            D_bV2: lOI75:
        }
        BAOsy:
    }
}