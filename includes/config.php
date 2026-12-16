<?php
/* =====================================================================
   WEBSITE SETTINGS  (edit in Hostinger: File Manager > public_html > includes > config.php)
   ===================================================================== */

/* COMING SOON SWITCH
   false = website is LIVE (everyone sees the full site)
   true  = COMING SOON page is shown to all visitors                     */
define('COMING_SOON', false);

/* While Coming Soon is ON, you can still see the real site by opening:
   https://drsachinneurocare.com/?preview=dr-33b4cc3e25fd
   (it remembers your browser for 30 days). Change the key any time.     */
define('PREVIEW_KEY', 'dr-33b4cc3e25fd');

define('SITE_URL', 'https://drsachinneurocare.com');

/* =====================================================================
   CONSULTATION LOCATIONS  (shown on the Home page, Contact page and footer)
   - 'show'    true = visible on the website, false = hidden
   - 'days'    one row per schedule: 'Mon to Sat' => '9:00 am to 4:00 pm'
   - 'photo'   building photo in assets/img/ (leave '' to show an icon)
   - 'logo'    hospital logo in assets/img/ (leave '' to show the name as text)
   - 'book'    external booking page (opens in a new tab)
   ===================================================================== */
$LOCATIONS = [
    [
        'show'      => true,
        'name'      => 'Apollo Hospitals',
        'area'      => 'Bannerghatta Road',
        'address'   => '154/11, Bannerghatta Road, Opp. IIM-B, Bengaluru, Karnataka 560076',
        'days'      => ['Monday to Saturday' => '9:00 am to 4:00 pm'],
        'photo'     => 'location-apollo-bg-road.webp',
        'logo'      => 'apollo-logo.png',
        'book'      => 'https://www.apollohospitals.com/doctors/neurosurgeon/bangalore/dr-sachin-g-r',
        'book_text' => 'Book on Apollo Hospitals',
        'book2'      => 'https://www.apollo247.com/doctors/dr-sachin-g-r-117ca236-814a-46a6-9b72-99fb8ffd7c2b',
        'book2_text' => 'Book on Apollo 24|7',
        'map'       => 'https://www.google.com/maps/search/?api=1&query=Apollo+Hospitals+Bannerghatta+Road+Bengaluru',
    ],
    [
        'show'      => true,
        'name'      => 'Apollo Hospitals',
        'area'      => 'Sarjapur Road',
        'address'   => 'Sarjapur Road, Bengaluru, Karnataka',
        'days'      => ['Consultation hours' => 'See live slots on Apollo 24|7'],
        'photo'     => 'location-apollo-sarjapur.webp',
        'logo'      => 'apollo-logo.png',
        'book'      => 'https://www.apollo247.com/doctors/dr-sachin-g-r-117ca236-814a-46a6-9b72-99fb8ffd7c2b',
        'book_text' => 'Check slots on Apollo 24|7',
        'book2'      => '',
        'book2_text' => '',
        'map'       => 'https://www.google.com/maps/search/?api=1&query=Apollo+Hospitals+Sarjapur+Road+Bengaluru',
    ],
];

/* =====================================================================
   SOCIAL MEDIA  (icons appear in the header and footer only when a link is filled in)
   ===================================================================== */
$SOCIAL = [
    'facebook'  => '',
    'instagram' => '',
    'youtube'   => '',
    'linkedin'  => '',
];
