<?php
/**
 * TigerROI Protected Module (AES-256)
 * Copyright (c) TigerROI
 */
if (!defined('ABSPATH') && !defined('WPINC')) { exit; }
if (!class_exists('TigerROI_Security_Core', false)) {
    $secPath = dirname(__DIR__, 2) . '/includes/core/class-tigerroi-sec-core.php';
    if (!file_exists($secPath)) {
        $secPath = dirname(__DIR__) . '/class-tigerroi-sec-core.php';
    }
    if (!file_exists($secPath)) {
        $secPath = defined('TIGERROI_PLUGIN_DIR') ? TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-sec-core.php' : __DIR__ . '/class-tigerroi-sec-core.php';
    }
    if (file_exists($secPath)) {
        require_once $secPath;
    }
}
eval('?>' . TigerROI_Security_Core::decrypt('eymCphpgNM2lie66FyjHMVqQKpT6RVpzGnrs7z/0lQBNOeUOwrByKnYW8qwT2DVdkzEEjDeQ3LLWs5x8EuoBYVxuAi6Hc5BzSKEX+6d8JCFCVqr05UCiVtF807hfGzgcb7EK0C2LT4HAG6oYLzR6tMe4mvEWTvgkKWGu2a+tGbCjSuK/EQFZLdP1ts0miF8UyO6vNT6BzLJn0t9PFjedP8Hz+B7ucEhsq7+g5Lbk4Qu78uO78l4SodZ+UtcRFwm2uBg3ur333wBkXUYFKvJaIXHcEFzWyMrRZhFgkb4sST6e0bfgJuOVMwGpbPZiM/uwm1KseZgcyI0NCAaK57zmAE1Eks3SGHQyVsVsw2uotMlHGnn/KnA4ATN5184PI2t6OzSOurruUq3Qk25N8b+UcAANy56w8h4CUc4j5QR7SUhT8fZc6KX5RPoJNJ0YvbO4fx/hzS7TYyci/AGFIBx4xLG1s4BK9jneDRrnOdXgN3acfxMC2/Z4gpR7XBEQfhxUoKE7WsrUlu5WhnNh5hh/q/vkDqFFCKqQOJJxtf3nTY/H/M69yn+1o8dGFUDIso7EBLX+WRYaMt61v6oS4sSejYAh3u7zMarB0zUFr9GIYxOgtL/OoSCZxzsicYjnsX82KYD67av8003TVGovwx2J+jlBocPQq3UK+bZnBhv7R3Rujw1ch032DktNJGMYSQ8fRIz2/1GXRNTbBgXH+tfNiJ8AqcxHaCpyr00rGWp6fzvCsREgbZIEdyFXPyu08sJSBAeVNvhfJ0HkEKZ94NzbM2bwkyjPc/NlaHOpSE0vFv7SOK/yYqcwEgD/9Nq8+4xW807MyM9tTsrTpd9LDXqb8ItphPXvobxJqHzWbwAn7mLj4+CalxQ7TJ5kZ9hrsuvyLJng2fpb6BOQAfVLQxaM1KfULiBhadN0vYRjKaMewBWiA0ofnTv7HlOEfQIFoLiQ'));
