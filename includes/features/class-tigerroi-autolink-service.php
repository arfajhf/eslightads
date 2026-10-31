<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TigerROI_AutoLinkService
{
    /**
     * Inject internal and external links contextually into a post content safely (no nested <a>).
     *
     * @param int $post_id
     * @param string $keyword_search
     * @param array $args Optional args: 'internal_limit' => int, 'external_count' => int, 'debug' => bool
     * @return void
     */
    public static function inject( int $post_id, string $keyword_search = '', array $args = [] )
    {
        $debug = $args['debug'] ?? true;
        if ( $debug ) error_log("🚀 [AutoLinkService] Starting inject for post_id={$post_id}, keyword='{$keyword_search}'");

        $post = get_post( $post_id );
        if ( ! $post ) {
            if ( $debug ) error_log("❌ [AutoLinkService] Invalid post ID: {$post_id}");
            return;
        }
        /* if ( $post->post_status !== 'publish' ) { */
        /*     if ( $debug ) error_log("⚠️ [AutoLinkService] Post {$post_id} status is '{$post->post_status}', skipping..."); */
        /*     return; */
        /* } */

        $content = $post->post_content;
        $original_length = strlen( $content );
        if ( $debug ) error_log("ℹ️ [AutoLinkService] Original content length: {$original_length}");

        // get internal posts (search by keyword, fallback to random)
        $internal_posts = [];
        if ( ! empty( $keyword_search ) ) {
            $internal_posts = get_posts([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => $args['internal_limit'] ?? 3,
                'post__not_in'   => [ $post_id ],
                's'              => $keyword_search,
            ]);
            if ( $debug ) error_log("🔍 [AutoLinkService] Found " . count($internal_posts) . " relevant internal posts for '{$keyword_search}'");
        }

        if ( empty( $internal_posts ) ) {
            $internal_posts = get_posts([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => $args['internal_limit'] ?? 3,
                'post__not_in'   => [ $post_id ],
                'orderby'        => 'rand',
            ]);
            if ( $debug ) error_log("🌀 [AutoLinkService] Using random internal posts (fallback)");
        }

        // Prepare external links (these will be randomized later)
        $external_links = [
            'https://wikipedia.org/wiki/' . urlencode( $keyword_search ),
            'https://medium.com/search?q=' . urlencode( $keyword_search ),
            'https://www.forbes.com/search/?q=' . urlencode( $keyword_search ),
        ];
        if ( $debug ) error_log("🌐 [AutoLinkService] Prepared external links: " . implode(', ', $external_links));

        // --- SAFELY inject internal links using DOM (avoid nested anchors)
        $injected_count = 0;
        $dom_content = self::inject_links_dom( $content, $internal_posts, $keyword_search, $debug, $args['internal_limit'] ?? 3 );
        $content = $dom_content;

        // --- Randomize & append external links
        shuffle( $external_links );
        $chosen_links = array_slice( $external_links, 0, $args['external_count'] ?? 2 );

        $content .= '<hr><p>Further Reading:</p><ul>';
        foreach ( $chosen_links as $ext ) {
            $host = parse_url( $ext, PHP_URL_HOST );
            $content .= '<li><a href="' . esc_url( $ext ) . '" rel="dofollow noopener" target="_blank">' . esc_html( ucfirst( $host ) ) . '</a></li>';
        }
        $content .= '</ul>';
        if ( $debug ) error_log("🌎 [AutoLinkService] Added random external links: " . implode(', ', $chosen_links));

        // update post
        $update = wp_update_post([
            'ID'           => $post_id,
            'post_content' => $content,
        ]);

        if ( is_wp_error( $update ) ) {
            if ( $debug ) error_log("❌ [AutoLinkService] Failed to update post {$post_id}: " . $update->get_error_message());
        } else {
            $new_length = strlen( $content );
            if ( $debug ) error_log("🎯 [AutoLinkService] Successfully updated post {$post_id} (new length: {$new_length})");
        }
    }

    /**
     * Use DOMDocument to inject internal links safely.
     * Replace the first occurrence of the keyword found in text nodes that are not inside anchors.
     *
     * @param string $html
     * @param array $internal_posts WP_Post objects
     * @param string $keyword
     * @param bool $debug
     * @param int $limit
     * @return string
     */
    private static function inject_links_dom( $html, $internal_posts, $keyword, $debug = false, $limit = 3 )
    {
        if ( empty( $internal_posts ) ) {
            if ( $debug ) error_log("⚠️ [AutoLinkService] No internal posts to inject.");
            return $html;
        }

        // Wrap fragment in container to keep valid HTML
        $wrapper_open  = '<div class="autolink-wrapper">';
        $wrapper_close = '</div>';
        $doc = new \DOMDocument();

        // Suppress warnings for malformed HTML, set encoding
        libxml_use_internal_errors(true);
        $doc->loadHTML(mb_convert_encoding($wrapper_open . $html . $wrapper_close, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);

        // Find all text nodes that are not descendants of <a>
        $textNodes = $xpath->query('//text()[normalize-space(.) != "" and not(ancestor::a)]');

        $injected = 0;
        $used_posts = [];

        foreach ($textNodes as $textNode) {
            if ($injected >= $limit) break;

            $parent = $textNode->parentNode;
            $text = $textNode->nodeValue;

            if (empty($keyword)) continue;

            // Case-insensitive search for keyword in this text node
            $pos = mb_stripos($text, $keyword);
            if ($pos === false) continue;

            // We found the keyword in a safe text node. Build anchor for next unused internal post.
            // pick next internal post not used
            $targetPost = null;
            foreach ($internal_posts as $p) {
                if (!in_array($p->ID, $used_posts, true)) {
                    $targetPost = $p;
                    $used_posts[] = $p->ID;
                    break;
                }
            }
            if (!$targetPost) break;

            $link = get_permalink($targetPost->ID);
            $title = esc_html($targetPost->post_title);

            // Split text node into three parts: before, match, after
            $before = mb_substr($text, 0, $pos);
            $match  = mb_substr($text, $pos, mb_strlen($keyword));
            $after  = mb_substr($text, $pos + mb_strlen($keyword));

            // Create new nodes
            $docFragment = $doc->createDocumentFragment();

            if (strlen(trim($before)) > 0) {
                $docFragment->appendChild($doc->createTextNode($before));
            }

            $a = $doc->createElement('a', htmlspecialchars($match, ENT_XML1 | ENT_COMPAT, 'UTF-8'));
            $a->setAttribute('href', $link);
            $a->setAttribute('rel', 'dofollow noopener');
            $a->setAttribute('target', '_blank');

            $docFragment->appendChild($a);

            if (strlen(trim($after)) > 0) {
                $docFragment->appendChild($doc->createTextNode($after));
            }

            // Replace original text node with fragment
            $parent->replaceChild($docFragment, $textNode);

            $injected++;
            if ( $debug ) error_log("✅ [AutoLinkService] Injected contextual link to '{$title}' at keyword '{$keyword}'");
        }

        // If we haven't injected anything, append fallback related links block at the end using first posts
        if ($injected === 0) {
            $fallback_html = '<div class="recommended-box" style="border:1px solid #e5e7eb;border-radius:12px;padding:16px;margin:24px 0;background:#f9fafb;">';
            $fallback_html .= '<p class="recommended-title" style="font-size:14px;font-weight:600;color:#6b7280;margin-bottom:8px;">Recommended for you 👇</p>';
            foreach (array_slice($internal_posts, 0, 2) as $internal) {
                $link = get_permalink($internal->ID);
                $title = esc_html($internal->post_title);
                $fallback_html .= '<div class="recommended-item" style="margin-bottom:8px;"><a href="' . esc_url($link) . '" target="_blank" rel="dofollow noopener" style="font-size:16px;font-weight:500;color:#1d4ed8;text-decoration:none;">📎 ' . $title . '</a></div>';
                if ($debug) error_log("➕ [AutoLinkService] Appended fallback related link for '{$title}'");
            }
            $fallback_html .= '</div>';

            // find wrapper div and append fallback before closing
            $bodyDiv = $doc->getElementsByTagName('div')->item(0);
            if ($bodyDiv) {
                $fragment2 = $doc->createDocumentFragment();
                $fragment2->appendXML($fallback_html);
                $bodyDiv->appendChild($fragment2);
            }
        }

        // Extract innerHTML of wrapper div
        $wrapper = $doc->getElementsByTagName('div')->item(0);
        $innerHTML = '';
        if ($wrapper) {
            foreach ($wrapper->childNodes as $child) {
                $innerHTML .= $doc->saveHTML($child);
            }
        }

        return $innerHTML;
    }
}