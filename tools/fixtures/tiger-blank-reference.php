    // ── Hide blank slots & refresh-on-blank (uses ins[data-ad-status], tetap dipertahankan) ──
    function checkUnfilledAdsense() {
        const adSlots = document.querySelectorAll('.display-ads-container ins.adsbygoogle');
        let unfilledCount = 0;
        adSlots.forEach((slot, index) => {
            const status = slot.getAttribute('data-ad-status');
            if (status === 'unfilled') {
                unfilledCount++;
                const wrapperDiv = slot.closest('.display-ads');
                <?php if (!empty($this->global_settings['hide_element_blank_ads']) && (int) $this->global_settings['hide_element_blank_ads'] === 1) : ?>
                    if (wrapperDiv) wrapperDiv.remove();
                <?php endif; ?>
            }
        });
        <?php if (isset($this->global_settings['refresh_blank']) && intval($this->global_settings['refresh_blank']) > 0) : ?>
            if (adSlots.length > 0 && unfilledCount === adSlots.length) {
                if (canRefresh()) {
                    refreshCount++;
                    setTimeout(function() {
                        window.location.href = "<?= $refresh_url; ?>" + TGR_REFRESH_MARK;
                    }, <?= intval($this->global_settings['refresh_blank']) * 1000 ?>);
                }
            }
        <?php endif; ?>
    }

