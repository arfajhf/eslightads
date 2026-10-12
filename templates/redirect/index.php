<?php if (!defined('ABSPATH')) exit(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="referrer" content="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting To... <?= esc_html($this->destination) ?></title>
    <noscript>
        <meta http-equiv="refresh" content="0;url=<?= esc_url($this->destination) ?>">
    </noscript>

    <?= $this->global_settings['header_code'] ?? '' ?>

    <script>
        window.addEventListener("load", function() {
            setTimeout(() => {
                window.location.href = "<?= esc_url($this->destination) ?>";
            }, 100);

        });
    </script>


</head>

<body>

    <p>If the page does not redirect automatically, <a href="<?= esc_url($this->destination) ?>">click here</a>.</p>

</body>

</html>
