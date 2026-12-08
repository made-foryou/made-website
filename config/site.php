<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Menus
    |--------------------------------------------------------------------------
    |
    | The page of the main menu that opens the groups of services instead of
    | the pages under it, and the groups themselves: each is a menu of the CMS
    | (made-cms-package.menus), with the codes of its pill (MA, DE) and the
    | person behind it, with their address and page. The site menus are the
    | other columns of the footer. Their labels are in lang/nl/site.php.
    |
    */

    'services_path' => '/diensten',

    'services' => [
        'marketing' => ['codes' => ['MA'], 'person' => 'Muriël', 'email' => 'muriel@made-foryou.nl', 'page' => '/over-ons/muriel'],
        'development' => ['codes' => ['DE'], 'person' => 'Menno', 'email' => 'menno@made-foryou.nl', 'page' => '/over-ons/menno'],
        'samen' => ['codes' => ['MA', 'DE']],
    ],

    'site_menus' => ['paginas', 'werkgebied'],

    /*
    |--------------------------------------------------------------------------
    | Contact
    |--------------------------------------------------------------------------
    |
    | The page every "Contact" and "Neem contact op" goes to, and the details
    | of MADE in the footer.
    |
    */

    'contact_path' => '/contact',

    // The privacy statement, which the cookie notice and the bottom line of the footer link to.
    'privacy_path' => '/privacyverklaring',

    'email' => 'info@made-foryou.nl',

    'address' => ['van der Merckstraat 5', "3295 XW, 's Gravendeel"],

    'kvk' => '89071484',

    'btw' => 'NL864870449B01',

];
