<?php
/* Google Tag Manager snippets. The container ID is set in includes/config.php (GTM_ID). */

function gtm_id() {
    $id = defined('GTM_ID') ? strtoupper(trim(GTM_ID)) : '';
    return preg_match('/^GTM-[A-Z0-9]{4,12}$/', $id) ? $id : '';
}

/* Goes in <head>, as high as possible. */
function gtm_head() {
    $id = gtm_id();
    if ($id === '') return '';
    return "<!-- Google Tag Manager -->\n<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':\nnew Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],\nj=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=\n'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);\n})(window,document,'script','dataLayer','" . $id . "');</script>\n<!-- End Google Tag Manager -->\n";
}

/* Goes immediately after the opening <body> tag. */
function gtm_body() {
    $id = gtm_id();
    if ($id === '') return '';
    return '<!-- Google Tag Manager (noscript) -->' . "\n"
        . '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . $id . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n"
        . '<!-- End Google Tag Manager (noscript) -->' . "\n";
}
