<?php

return [

    'skip_to_content' => 'Naar de inhoud',
    'home' => 'MADE, naar de homepage',
    'tagline' => 'for you',
    'pay_off' => 'Marketing en development door de twee mensen die het ook maken.',

    'main_menu' => 'Hoofdmenu',
    'mobile_menu' => 'Mobiel menu',
    'menu' => 'Menu',
    'close' => 'Sluit',
    'open_menu' => 'Menu openen',
    'close_menu' => 'Menu sluiten',
    'all_services' => 'Bekijk alle diensten',
    'breadcrumb' => 'Kruimelpad',

    'contact' => 'Contact',
    'contact_us' => 'Neem contact op',
    'meet' => 'Even <em>kennismaken</em>?',

    // The labels of the menus of config/site.php.
    'menus' => [
        'marketing' => 'Marketing',
        'development' => 'Development',
        'samen' => 'Samen',
        'werkgebied' => 'Werkgebied',
        'paginas' => "Pagina's",
    ],

    // A page in a submenu by another name than its own, by its address.
    'menu_titles' => [
        '/over-ons' => 'Over MADE',
    ],

    // The line under a page in a submenu, by its address. " / " becomes the amber slash.
    'menu_descriptions' => [
        '/over-ons' => 'Wie wij zijn / hoe wij werken',
        '/over-ons/muriel' => 'MA / SEO-specialist',
        '/over-ons/menno' => 'DE / Developer',
    ],

    // The people of the contact strip (App\Contact\Actions\ListContactPeople), by the key of their group.
    'contact_people' => [
        'general' => 'Algemeen',
        'roles' => [
            'algemeen' => 'Nog niet zeker wie je nodig hebt?',
            'marketing' => 'SEO-specialist en online marketeer',
            'development' => 'Full-stack webdeveloper',
        ],
    ],

    'contact_form' => [
        'recipient' => 'Naar wie gaat je bericht?',
        'name' => 'Naam',
        'name_placeholder' => 'Je naam',
        'email' => 'E-mailadres',
        'email_placeholder' => 'naam@bedrijf.nl',
        'message' => 'Waar kunnen we mee helpen?',
        'privacy' => 'We gebruiken je gegevens alleen om je te antwoorden.',
        'send' => 'Stuur je bericht',
    ],

    'read_more_about' => 'Lees meer over :name',

    'cookies' => [
        'label' => 'Cookies',
        'heading' => 'Mag Google Analytics meekijken?',
        'text' => 'We willen graag zien hoe bezoekers onze site gebruiken. Daarvoor zetten we Google Analytics in, dat cookies plaatst en gegevens met Google deelt. Dat doen we alleen als jij akkoord gaat. Je keuze pas je onderaan elke pagina aan.',
        'accept' => 'Akkoord',
        'refuse' => 'Weigeren',
        'settings' => 'Cookie-instellingen',
        'privacy' => 'Lees onze privacyverklaring',
    ],

    'footer' => [
        'general' => 'Algemeen',
        'address' => 'Adres',
        'kvk' => 'KvK :number',
        'btw' => 'BTW :number',
        'company' => 'Made',
        'slogan' => 'Marketing / Development',
        'privacy' => 'Privacyverklaring',
    ],

];
