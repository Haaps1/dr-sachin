<?php
/* Renders consultation locations and social icons from includes/config.php. */

function loc_list() {
    global $LOCATIONS;
    return array_values(array_filter($LOCATIONS ?? [], fn($l) => !empty($l['show'])));
}

function loc_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

/* Image path if the file exists in assets/img/, else ''. */
function loc_img($file) {
    if (!$file) return '';
    if (is_file(SITE_ROOT . '/assets/img/' . $file)) return $file;
    /* Same name with another image type also works (e.g. .jpg instead of .webp). */
    $stem = pathinfo($file, PATHINFO_FILENAME);
    foreach (['webp', 'jpg', 'jpeg', 'png', 'svg'] as $ext) {
        if (is_file(SITE_ROOT . '/assets/img/' . $stem . '.' . $ext)) return $stem . '.' . $ext;
    }
    return '';
}

const SOCIAL_LABELS = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn'];

function social_links($base, $class = 'social') {
    global $SOCIAL;
    $out = '';
    foreach (SOCIAL_LABELS as $key => $label) {
        $url = trim($SOCIAL[$key] ?? '');
        $icon = '<svg class="ico" aria-hidden="true"><use href="' . $base . 'assets/img/icons.svg#i-' . $key . '"/></svg>';
        /* No link yet: show the icon, not clickable, until the link is added in config.php. */
        $out .= $url === ''
            ? '<span class="soon" title="' . $label . ' coming soon" aria-hidden="true">' . $icon . '</span>'
            : '<a href="' . loc_e($url) . '" target="_blank" rel="noopener" aria-label="Dr Sachin G R on ' . $label . '">' . $icon . '</a>';
    }
    return '<div class="' . $class . '">' . $out . '</div>';
}

/* Home page cards. */
function location_cards($base) {
    $html = '';
    foreach (loc_list() as $l) {
        $photo = loc_img($l['photo'] ?? '');
        $logo = loc_img($l['logo'] ?? '');
        $media = $photo
            ? '<img src="' . $base . 'assets/img/' . loc_e($photo) . '" alt="' . loc_e($l['name'] . ', ' . $l['area']) . '" width="480" height="320" loading="lazy" style="object-position:' . loc_e($l['photo_pos'] ?? '50% 50%') . '">'
            : '<span class="loc-ph"><svg class="ico" aria-hidden="true"><use href="' . $base . 'assets/img/icons.svg#i-building"/></svg><b>' . loc_e($l['name']) . '</b><small>' . loc_e($l['area']) . '</small></span>';
        $brand = $logo
            ? '<img class="loc-logo" src="' . $base . 'assets/img/' . loc_e($logo) . '" alt="' . loc_e($l['name']) . '" height="34" loading="lazy">'
            : '<span class="loc-brand">' . loc_e($l['name']) . '</span>';
        $rows = '';
        foreach ($l['days'] as $d => $t) $rows .= '<li><span>' . loc_e($d) . '</span><b>' . loc_e($t) . '</b></li>';
        $btns = '';
        if (!empty($l['book'])) $btns .= '<a class="btn btn--primary" href="' . loc_e($l['book']) . '" target="_blank" rel="noopener">' . loc_e($l['book_text'] ?: 'Book an appointment') . '<svg class="ico" aria-hidden="true"><use href="' . $base . 'assets/img/icons.svg#i-arrow-ur"/></svg></a>';
        if (!empty($l['book2'])) $btns .= '<a class="btn btn--line" href="' . loc_e($l['book2']) . '" target="_blank" rel="noopener">' . loc_e($l['book2_text']) . '<svg class="ico" aria-hidden="true"><use href="' . $base . 'assets/img/icons.svg#i-arrow-ur"/></svg></a>';
        $map = !empty($l['map']) ? ' · <a href="' . loc_e($l['map']) . '" target="_blank" rel="noopener">Directions</a>' : '';
        $html .= '<article class="loc-card" data-reveal="flip">'
            . '<div class="loc-media">' . $media . '</div>'
            . '<div class="loc-body"><div class="loc-head">' . $brand . '</div>'
            . '<h3>' . loc_e($l['name']) . ', <span>' . loc_e($l['area']) . '</span></h3>'
            . '<p class="loc-addr"><svg class="ico" aria-hidden="true"><use href="' . $base . 'assets/img/icons.svg#i-home"/></svg><span>' . loc_e($l['address']) . $map . '</span></p>'
            . '<ul class="loc-hours">' . $rows . '</ul>'
            . '<div class="loc-btns">' . $btns . '</div></div></article>';
    }
    return $html;
}

/* Compact list for the contact page hours box. */
function location_hours_list() {
    $html = '';
    foreach (loc_list() as $l) {
        foreach ($l['days'] as $d => $t) $html .= '<li><span>' . loc_e($l['area']) . ' · ' . loc_e($d) . '</span><b>' . loc_e($t) . '</b></li>';
    }
    return $html;
}

/* One line per location for the footer. */
function location_footer_items() {
    $html = '';
    foreach (loc_list() as $l) {
        $d = array_key_first($l['days']); $t = $l['days'][$d];
        $html .= '<li>' . loc_e($l['name'] . ', ' . $l['area']) . '<br><small>' . loc_e($d . ' · ' . $t) . '</small></li>';
    }
    return $html;
}
