<?php
/**
 * Polylang: use the English version of a page as its hreflang x-default.
 *
 * Polylang prints one <link rel="alternate" hreflang="..."> per translation.
 * With this enabled, it also prints hreflang="x-default" pointing at the
 * English URL, so search engines send visitors whose language the site does
 * not offer to the English page. Pages without an English translation are
 * left as Polylang outputs them.
 *
 * Off by default (MetaHotels Settings › Other Settings › Multilingual).
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add x-default = English to Polylang's hreflang list.
 *
 * @param array $hreflangs hreflang code => URL.
 * @return array
 */
function metahotels_hreflang_x_default($hreflangs) {
    if (!is_array($hreflangs)) {
        return $hreflangs;
    }
    if (isset($hreflangs['en'])) {
        $hreflangs['x-default'] = $hreflangs['en'];
    }
    return $hreflangs;
}

if (get_option('metahotels_enable_hreflang_x_default', false)) {
    add_filter('pll_rel_hreflang_attributes', 'metahotels_hreflang_x_default');
}
