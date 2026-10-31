jQuery(document).ready(function($) {
    const $deactivateLink = $('tr[data-slug="tigerroi"] .deactivate a');

    $deactivateLink.on('click', function(event) {
        event.preventDefault();

        let deactivationUrl = $(this).attr('href');

        let $modalOverlay = $('<div class="tigerroi-deactivation-overlay"></div>');
        let $modalContent = $(`
            <div class="tigerroi-deactivation-modal">
                <h3>Anda Yakin?</h3>
                <p>Menonaktifkan plugin eslightads.id juga akan menonaktifkan lisensi Anda di situs ini.</p>
                <p><strong>Jangan khawatir,</strong> Anda dapat menggunakan kembali kunci lisensi Anda di situs ini atau situs lain kapan saja.</p>
                <div class="tigerroi-deactivation-buttons">
                    <button id="tigerroi-cancel" class="button">Batal</button>
                    <a id="tigerroi-deactivate" href="#" class="button button-primary">Ya, Lanjutkan Deaktivasi</a>
                </div>
            </div>
        `);

        $('body').append($modalOverlay).append($modalContent);

         $('#tigerroi-cancel').on('click', function() {
            $modalOverlay.remove();
            $modalContent.remove();
        });

        $('#tigerroi-deactivate').on('click', function(e) {
            e.preventDefault();
            window.location.href = deactivationUrl;
        });
    });
});
