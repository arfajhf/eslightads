<?php
/**
 * View: Pixel Cat - Facebook Conversions API & Event Manager
 */

if (!defined('ABSPATH')) exit;
if (!current_user_can('manage_options')) wp_die('Access Denied');

$allowed_events = [
    'PageView', 'ViewContent', 'Lead', 'Purchase',
    'AddToCart', 'CompleteRegistration', 'Contact', 'Search',
    'InitiateCheckout', 'AddPaymentInfo', 'Subscribe',
];

$trigger_options = [
    'page_visit'    => 'Page Visit (Page Load)',
    'click_element' => 'Click on Element (CSS Class/ID)',
    'hover_element' => 'Hover over Element',
    'url_click'     => 'URL Click (Link contains...)',
    'exact_url'     => 'Exact URL Visit',
    'delay_3s'      => 'Delay 3 Seconds',
    'delay_10s'     => 'Delay 10 Seconds',
    'scroll_50'     => 'Scroll Depth (50%)',
];

/** Renders the trigger-value input for a rule row (shown only for triggers that need it). */
$render_trigger_value = function ($index, $trigger, $value) {
    $needs = in_array($trigger, ['click_element', 'hover_element', 'url_click', 'exact_url'], true);
    ?>
    <div class="ntb-rule-triggerval" style="margin-top:8px; <?php echo $needs ? '' : 'display:none;'; ?>">
        <input type="text"
               name="tigerroi_rules[<?php echo $index; ?>][trigger_value]"
               value="<?php echo esc_attr($value); ?>"
               class="regular-text ntb-rule-triggerval-input"
               placeholder=".my-button  |  https://example.com  |  /checkout/">
        <p class="description" style="margin:4px 0 0;">CSS selector, URL, or link fragment — depends on the trigger.</p>
    </div>
    <?php
};

// --- 1. HANDLE SAVING DATA ---
if (isset($_POST['tigerroi_save_pixel_cat']) && check_admin_referer('tigerroi_pixel_cat_action', 'tigerroi_pixel_cat_nonce')) {

    $pixels = [];
    if (!empty($_POST['tigerroi_pixels']) && is_array($_POST['tigerroi_pixels'])) {
        foreach ($_POST['tigerroi_pixels'] as $p) {
            $pixel_id = sanitize_text_field($p['pixel_id'] ?? '');
            if (empty($pixel_id)) continue;
            $pixels[] = [
                'pixel_id'  => $pixel_id,
                'api_token' => sanitize_textarea_field($p['api_token'] ?? ''),
                'test_code' => sanitize_text_field($p['test_code'] ?? ''),
            ];
        }
    }

    $rules = [];
    if (!empty($_POST['tigerroi_rules']) && is_array($_POST['tigerroi_rules'])) {
        foreach ($_POST['tigerroi_rules'] as $r) {
            $event = sanitize_text_field($r['event'] ?? '');
            if (!in_array($event, $allowed_events, true)) continue;
            $rules[] = [
                'event'         => $event,
                'trigger'       => sanitize_text_field($r['trigger'] ?? 'page_visit'),
                'trigger_value' => sanitize_text_field($r['trigger_value'] ?? ''),
            ];
        }
    }

    $pixel_data = [
        'is_active'  => isset($_POST['tigerroi_pixel_active']) ? 1 : 0,
        'pixels'     => $pixels,

        // Targeting Logic (global to all rules)
        'pages'      => sanitize_text_field($_POST['tigerroi_pages'] ?? 'all'),
        'target_ids' => sanitize_text_field($_POST['tigerroi_target_ids'] ?? ''),

        // Event Rules (each = event + trigger + trigger_value)
        'rules'      => $rules,

        // Landing-view gate. ⛔ This one is NOT a rule: it holds the base PageView itself, which
        // is what Meta derives "Landing Page View" from. Whitelisted here, never trusted raw.
        'pv_gate'          => in_array($_POST['tigerroi_pv_gate'] ?? 'off', TigerROI_Pixel_Cat::pv_gate_modes(), true)
            ? sanitize_text_field($_POST['tigerroi_pv_gate'])
            : 'off',
        'pv_gate_fallback' => max(3, min(120, (int) ($_POST['tigerroi_pv_gate_fallback'] ?? 15))),
    ];

    update_option('tigerroi_pixel_cat_settings', $pixel_data);
    echo '<div class="notice notice-success is-dismissible"><p><strong>Success!</strong> Pixel Cat settings saved.</p></div>';
}

// --- 2. RETRIEVE SAVED DATA ---
// Migration: move old ntb_pixel_cat_settings to new option key if needed
$settings = get_option('tigerroi_pixel_cat_settings', null);
if ($settings === null) {
    $old_settings = get_option('ntb_pixel_cat_settings', []);
    if (!empty($old_settings)) {
        update_option('tigerroi_pixel_cat_settings', $old_settings);
        delete_option('ntb_pixel_cat_settings');
        echo '<div class="notice notice-info is-dismissible"><p>Pixel Cat settings migrated to new format.</p></div>';
    }
    $settings = $old_settings;
}
$is_active  = $settings['is_active'] ?? 0;
$pixels     = $settings['pixels'] ?? [];
$pages      = $settings['pages'] ?? 'all';
$target_ids = $settings['target_ids'] ?? '';

// Rules: prefer new rules[]; fall back to synthesising one from legacy single event/trigger.
$rules = $settings['rules'] ?? [];
if (empty($rules) && !empty($settings['event'])) {
    $rules = [[
        'event'         => $settings['event'],
        'trigger'       => $settings['trigger'] ?? 'page_visit',
        'trigger_value' => $settings['trigger_value'] ?? '',
    ]];
}

// Ensure at least one empty row for new installs
if (empty($pixels)) {
    $pixels = [['pixel_id' => '', 'api_token' => '', 'test_code' => '']];
}
if (empty($rules)) {
    $rules = [['event' => 'PageView', 'trigger' => 'page_visit', 'trigger_value' => '']];
}

?>

<div class="wrap">
    <h1><span class="dashicons dashicons-facebook-alt" style="font-size:30px; width:30px; height:30px; vertical-align:middle; color:#1877F2;"></span> Pixel Cat: Event Manager</h1>

    <div class="card" style="max-width: 860px; margin-top: 20px; padding: 0;">
        <div style="background: #f0f0f1; padding: 15px 20px; border-bottom: 1px solid #ddd;">
            <h2 style="margin:0; font-size: 18px;">Pixel Configuration</h2>
        </div>

        <form method="post" action="" style="padding: 20px;">
            <?php wp_nonce_field('tigerroi_pixel_cat_action', 'tigerroi_pixel_cat_nonce'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">Enable Pixel Cat</th>
                    <td>
                        <label class="ntb-switch">
                            <input type="checkbox" name="tigerroi_pixel_active" value="1" <?php checked(1, $is_active); ?>>
                            <span class="ntb-slider round"></span>
                        </label>
                    </td>
                </tr>
            </table>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">
            <h3 style="margin: 0 0 5px 0;">Pixel List</h3>
            <p class="description" style="margin-bottom: 15px;">Each row is one pixel configuration. Pixel ID, API Token, and Test Code are treated as a single unit. With a Test Code set, CAPI responses are logged to the PHP error log for debugging.</p>

            <div id="tigerroi-pixels-container">
                <?php foreach ($pixels as $index => $pixel): ?>
                <div class="ntb-pixel-row" data-index="<?php echo $index; ?>">
                    <div class="ntb-pixel-row-header">
                        <strong>Pixel #<span class="ntb-row-number"><?php echo $index + 1; ?></span></strong>
                        <button type="button" class="button ntb-remove-pixel" <?php echo count($pixels) <= 1 ? 'style="display:none"' : ''; ?>>&#10005; Remove</button>
                    </div>
                    <div class="ntb-pixel-row-body">
                        <div class="ntb-pixel-field">
                            <label>Pixel ID <span style="color:red">*</span></label>
                            <input type="text"
                                   name="tigerroi_pixels[<?php echo $index; ?>][pixel_id]"
                                   value="<?php echo esc_attr($pixel['pixel_id']); ?>"
                                   class="regular-text"
                                   placeholder="1234567890123456"
                                   required>
                        </div>
                        <div class="ntb-pixel-field">
                            <label>Conversions API Token</label>
                            <textarea name="tigerroi_pixels[<?php echo $index; ?>][api_token]"
                                      rows="2"
                                      class="large-text code"
                                      placeholder="EAAB..."><?php echo esc_textarea($pixel['api_token']); ?></textarea>
                        </div>
                        <div class="ntb-pixel-field">
                            <label>Test Code <span style="color:#888; font-weight:400;">(Optional)</span></label>
                            <input type="text"
                                   name="tigerroi_pixels[<?php echo $index; ?>][test_code]"
                                   value="<?php echo esc_attr($pixel['test_code']); ?>"
                                   class="regular-text"
                                   placeholder="TEST12345">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top: 12px;">
                <button type="button" id="tigerroi-add-pixel" class="button">
                    + Add Another Pixel
                </button>
            </div>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #ddd;">
            <h3 style="padding-left:0; margin-bottom: 5px;">Event Rules</h3>
            <h2 style="margin-top:0;">Landing View Gate</h2>
            <p class="description" style="margin-bottom:10px;">
                Holds the base <code>PageView</code> until the visitor engages. Meta derives
                <strong>Landing Page View</strong> from PageView, so this is the only way to change what
                <code>LANDING_PAGE_VIEWS</code> optimisation buys. <strong>While a gate is on, PageView is
                browser-only</strong> — the Conversions API copy is suppressed, or the gate would do nothing.
                Measured on 539,928 ad visits: ad-rendered captures 94.8% of all value on 64% of visits
                (avg 58.4 vs 39.4 ungated); <em>30s dwell is worse than 10s on both axes</em>.
            </p>
            <table class="form-table" role="presentation"><tbody>
                <tr>
                    <th scope="row"><label for="tigerroi_pv_gate">Gate</label></th>
                    <td>
                        <?php $pv_gate = $settings['pv_gate'] ?? 'off'; ?>
                        <select name="tigerroi_pv_gate" id="tigerroi_pv_gate">
                            <option value="off"     <?php selected($pv_gate, 'off'); ?>>Off — PageView fires immediately (default)</option>
                            <option value="render"  <?php selected($pv_gate, 'render'); ?>>First non-empty ad render (recommended)</option>
                            <option value="dwell3"  <?php selected($pv_gate, 'dwell3'); ?>>3 seconds of visible dwell</option>
                            <option value="dwell10" <?php selected($pv_gate, 'dwell10'); ?>>10 seconds of visible dwell</option>
                            <option value="render_dwell3" <?php selected($pv_gate, 'render_dwell3'); ?>>Ad render AND 3s dwell (strictest)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="tigerroi_pv_gate_fallback">Render fallback (seconds)</label></th>
                    <td>
                        <input type="number" min="3" max="120" name="tigerroi_pv_gate_fallback" id="tigerroi_pv_gate_fallback"
                               value="<?php echo esc_attr($settings['pv_gate_fallback'] ?? 15); ?>" class="small-text">
                        <p class="description">Used by any gate that REQUIRES an ad render. About one load in six carries no
                        gpt.js at all; without this those visitors could never produce a PageView and the arm would read
                        as broken rather than as unreported.</p>
                    </td>
                </tr>
            </tbody></table>

            <p class="description" style="margin-bottom: 15px;">Each rule fires one event on its own trigger. PageView is always tracked automatically (browser + CAPI) as the deduplication anchor — add rules here for additional events. Every event is sent on both the browser and the Conversions API with a shared event ID for deduplication.</p>

            <div id="tigerroi-rules-container">
                <?php foreach ($rules as $index => $rule):
                    $r_event   = $rule['event'] ?? 'PageView';
                    $r_trigger = $rule['trigger'] ?? 'page_visit';
                    $r_value   = $rule['trigger_value'] ?? '';
                ?>
                <div class="ntb-rule-row" data-index="<?php echo $index; ?>">
                    <div class="ntb-rule-row-header">
                        <strong>Rule #<span class="ntb-rule-number"><?php echo $index + 1; ?></span></strong>
                        <button type="button" class="button ntb-remove-rule" <?php echo count($rules) <= 1 ? 'style="display:none"' : ''; ?>>&#10005; Remove</button>
                    </div>
                    <div class="ntb-rule-row-body">
                        <div class="ntb-rule-field">
                            <label>Event</label>
                            <select name="tigerroi_rules[<?php echo $index; ?>][event]">
                                <?php foreach ($allowed_events as $ev): ?>
                                    <option value="<?php echo esc_attr($ev); ?>" <?php selected($r_event, $ev); ?>><?php echo esc_html($ev); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="ntb-rule-field">
                            <label>Trigger</label>
                            <select name="tigerroi_rules[<?php echo $index; ?>][trigger]" class="ntb-rule-trigger">
                                <?php foreach ($trigger_options as $tval => $tlabel): ?>
                                    <option value="<?php echo esc_attr($tval); ?>" <?php selected($r_trigger, $tval); ?>><?php echo esc_html($tlabel); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php $render_trigger_value($index, $r_trigger, $r_value); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top: 12px;">
                <button type="button" id="tigerroi-add-rule" class="button">
                    + Add Another Event Rule
                </button>
            </div>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #ddd;">
            <h3 style="padding-left:0; margin-bottom: 15px;">Target Pages</h3>

            <table class="form-table">
                <tr>
                    <th scope="row"><label for="tigerroi_pages">Target Pages</label></th>
                    <td>
                        <select name="tigerroi_pages" id="tigerroi_pages" class="regular-text">
                            <option value="all"               <?php selected($pages, 'all'); ?>>All Pages (Global)</option>
                            <option value="front_page"        <?php selected($pages, 'front_page'); ?>>Front Page / Homepage</option>
                            <option value="blog_page"         <?php selected($pages, 'blog_page'); ?>>Blog Page (Article List)</option>
                            <option value="specific_posts"    <?php selected($pages, 'specific_posts'); ?>>Specific Posts (by ID)</option>
                            <option value="specific_pages"    <?php selected($pages, 'specific_pages'); ?>>Specific Pages (by ID)</option>
                            <option value="specific_category" <?php selected($pages, 'specific_category'); ?>>Specific Categories (by ID)</option>
                            <option value="specific_tag"      <?php selected($pages, 'specific_tag'); ?>>Specific Tags (by ID)</option>
                        </select>

                        <div id="target_ids_wrapper" style="margin-top: 10px; display: none;">
                            <label for="tigerroi_target_ids" style="font-weight:bold; display:block; margin-bottom:5px;">Enter IDs (Comma Separated):</label>
                            <input name="tigerroi_target_ids" id="tigerroi_target_ids" type="text" value="<?php echo esc_attr($target_ids); ?>" class="large-text" placeholder="e.g. 10, 25, 104">
                            <p class="description">Enter the IDs of the posts/pages/categories you want to target.</p>
                        </div>
                    </td>
                </tr>
            </table>

            <div style="margin-top: 30px;">
                <input type="submit" name="tigerroi_save_pixel_cat" class="button button-primary button-hero" value="Save Settings">
            </div>
        </form>
    </div>
</div>

<style>
/* Toggle Switch */
.ntb-switch { position: relative; display: inline-block; width: 50px; height: 24px; }
.ntb-switch input { opacity: 0; width: 0; height: 0; }
.ntb-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px; }
.ntb-slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
input:checked + .ntb-slider { background-color: #2271b1; }
input:checked + .ntb-slider:before { transform: translateX(26px); }

/* Repeater rows (pixels + rules share styling) */
.ntb-pixel-row, .ntb-rule-row {
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 12px;
    background: #fff;
    overflow: hidden;
}
.ntb-pixel-row-header, .ntb-rule-row-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f6f7f7;
    padding: 8px 14px;
    border-bottom: 1px solid #e2e4e7;
}
.ntb-pixel-row-body {
    padding: 14px;
    display: grid;
    grid-template-columns: 1fr 2fr 1fr;
    gap: 14px;
    align-items: start;
}
.ntb-rule-row-body {
    padding: 14px;
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 14px;
    align-items: start;
}
.ntb-pixel-field label, .ntb-rule-field label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
    font-size: 13px;
}
.ntb-pixel-field input,
.ntb-pixel-field textarea,
.ntb-rule-field select {
    width: 100%;
    box-sizing: border-box;
}
.ntb-remove-pixel, .ntb-remove-rule {
    color: #d63638 !important;
    border-color: #d63638 !important;
}
.ntb-remove-pixel:hover, .ntb-remove-rule:hover {
    background: #d63638 !important;
    color: #fff !important;
}

@media (max-width: 700px) {
    .ntb-pixel-row-body, .ntb-rule-row-body {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
jQuery(document).ready(function($) {

    var TRIGGER_OPTIONS = <?php echo wp_json_encode($trigger_options); ?>;
    var EVENT_OPTIONS    = <?php echo wp_json_encode($allowed_events); ?>;
    var TRIGGERS_WITH_VALUE = ['click_element', 'hover_element', 'url_click', 'exact_url'];

    /* ================= Pixels repeater ================= */
    var pixelRowCount = <?php echo count($pixels); ?>;

    $('#tigerroi-add-pixel').on('click', function() {
        var idx = pixelRowCount++;
        var html = '<div class="ntb-pixel-row" data-index="' + idx + '">' +
            '<div class="ntb-pixel-row-header">' +
                '<strong>Pixel #<span class="ntb-row-number">' + ($('#tigerroi-pixels-container .ntb-pixel-row').length + 1) + '</span></strong>' +
                '<button type="button" class="button ntb-remove-pixel">&#10005; Remove</button>' +
            '</div>' +
            '<div class="ntb-pixel-row-body">' +
                '<div class="ntb-pixel-field">' +
                    '<label>Pixel ID <span style="color:red">*</span></label>' +
                    '<input type="text" name="tigerroi_pixels[' + idx + '][pixel_id]" class="regular-text" placeholder="1234567890123456" required>' +
                '</div>' +
                '<div class="ntb-pixel-field">' +
                    '<label>Conversions API Token</label>' +
                    '<textarea name="tigerroi_pixels[' + idx + '][api_token]" rows="2" class="large-text code" placeholder="EAAB..."></textarea>' +
                '</div>' +
                '<div class="ntb-pixel-field">' +
                    '<label>Test Code <span style="color:#888; font-weight:400;">(Optional)</span></label>' +
                    '<input type="text" name="tigerroi_pixels[' + idx + '][test_code]" class="regular-text" placeholder="TEST12345">' +
                '</div>' +
            '</div>' +
        '</div>';
        $('#tigerroi-pixels-container').append(html);
        updatePixelButtons();
        updatePixelNumbers();
    });

    $(document).on('click', '.ntb-remove-pixel', function() {
        $(this).closest('.ntb-pixel-row').remove();
        updatePixelButtons();
        updatePixelNumbers();
    });

    function updatePixelButtons() {
        var rows = $('#tigerroi-pixels-container .ntb-pixel-row');
        rows.find('.ntb-remove-pixel').toggle(rows.length > 1);
    }
    function updatePixelNumbers() {
        $('#tigerroi-pixels-container .ntb-pixel-row').each(function(i) {
            $(this).find('.ntb-row-number').text(i + 1);
        });
    }

    /* ================= Rules repeater ================= */
    var ruleRowCount = <?php echo count($rules); ?>;

    function buildEventOptions() {
        return EVENT_OPTIONS.map(function(ev) {
            return '<option value="' + ev + '">' + ev + '</option>';
        }).join('');
    }
    function buildTriggerOptions() {
        var html = '';
        $.each(TRIGGER_OPTIONS, function(val, label) {
            html += '<option value="' + val + '">' + label + '</option>';
        });
        return html;
    }

    $('#tigerroi-add-rule').on('click', function() {
        var idx = ruleRowCount++;
        var html = '<div class="ntb-rule-row" data-index="' + idx + '">' +
            '<div class="ntb-rule-row-header">' +
                '<strong>Rule #<span class="ntb-rule-number">' + ($('#tigerroi-rules-container .ntb-rule-row').length + 1) + '</span></strong>' +
                '<button type="button" class="button ntb-remove-rule">&#10005; Remove</button>' +
            '</div>' +
            '<div class="ntb-rule-row-body">' +
                '<div class="ntb-rule-field">' +
                    '<label>Event</label>' +
                    '<select name="tigerroi_rules[' + idx + '][event]">' + buildEventOptions() + '</select>' +
                '</div>' +
                '<div class="ntb-rule-field">' +
                    '<label>Trigger</label>' +
                    '<select name="tigerroi_rules[' + idx + '][trigger]" class="ntb-rule-trigger">' + buildTriggerOptions() + '</select>' +
                    '<div class="ntb-rule-triggerval" style="margin-top:8px; display:none;">' +
                        '<input type="text" name="tigerroi_rules[' + idx + '][trigger_value]" class="regular-text ntb-rule-triggerval-input" placeholder=".my-button  |  https://example.com  |  /checkout/">' +
                        '<p class="description" style="margin:4px 0 0;">CSS selector, URL, or link fragment — depends on the trigger.</p>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';
        $('#tigerroi-rules-container').append(html);
        updateRuleButtons();
        updateRuleNumbers();
    });

    $(document).on('click', '.ntb-remove-rule', function() {
        $(this).closest('.ntb-rule-row').remove();
        updateRuleButtons();
        updateRuleNumbers();
    });

    // Show/hide the trigger-value input based on the selected trigger.
    $(document).on('change', '.ntb-rule-trigger', function() {
        var needsVal = TRIGGERS_WITH_VALUE.indexOf($(this).val()) !== -1;
        $(this).closest('.ntb-rule-field').find('.ntb-rule-triggerval').toggle(needsVal);
    });

    function updateRuleButtons() {
        var rows = $('#tigerroi-rules-container .ntb-rule-row');
        rows.find('.ntb-remove-rule').toggle(rows.length > 1);
    }
    function updateRuleNumbers() {
        $('#tigerroi-rules-container .ntb-rule-row').each(function(i) {
            $(this).find('.ntb-rule-number').text(i + 1);
        });
    }

    /* ================= Page targeting ================= */
    function toggleTargetInputs() {
        var val = $('#tigerroi_pages').val();
        if (['specific_posts', 'specific_pages', 'specific_category', 'specific_tag'].includes(val)) {
            $('#target_ids_wrapper').show();
        } else {
            $('#target_ids_wrapper').hide();
        }
    }
    $('#tigerroi_pages').change(toggleTargetInputs);

    toggleTargetInputs();
    updatePixelButtons();
    updateRuleButtons();
});
</script>