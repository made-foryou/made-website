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
        'bot_field' => 'Laat dit veld leeg',
        'almost' => 'Bijna klaar.',
        'missing' => 'Nog :count ding om in te vullen.|Nog :count dingen om in te vullen.',
        'failed' => 'Versturen lukte niet. Probeer het zo nog eens.',
        'not_verified' => 'We konden niet nagaan of je bericht van een mens komt. Probeer het nog eens.',
        'too_many' => 'Even wachten. Er kwamen net veel berichten binnen. Probeer het over een paar minuten opnieuw.',
        'mail_directly' => 'Of mail ons direct op',
        'errors' => [
            'recipient' => 'Kies naar wie je bericht gaat.',
            'name' => 'Vul je naam in.',
            'name_max' => 'Hou je naam onder de :max tekens.',
            'email' => 'Vul je e-mailadres in.',
            'email_invalid' => 'Vul een geldig e-mailadres in, zoals naam@bedrijf.nl.',
            'message' => 'Schrijf kort waar we je mee kunnen helpen.',
            'message_max' => 'Hou je bericht onder de :max tekens, of mail ons direct.',
        ],
        'sent' => [
            'label' => 'Verstuurd',
            'heading' => 'Je bericht is bij :name.',
            'heading_general' => 'Je bericht is binnen.',
            'text' => 'Je krijgt zo snel mogelijk antwoord op :email.',
        ],
    ],

    'contact_mail' => [
        'subject' => 'Nieuw bericht van :name via de site',
        'label' => 'Nieuw bericht via de site',
        'heading' => ':name stuurde je een bericht',
        'from' => 'Van',
        'email' => 'E-mail',
        'to' => 'Aan',
        'received' => 'Ontvangen',
        'received_format' => 'j F Y \o\m H:i',
        'page' => 'Pagina',
        'message' => 'Bericht',
        'answer' => 'Beantwoord :name',
        'footer' => 'Verstuurd via het contactformulier op :site. Beantwoord je deze mail, dan gaat je antwoord rechtstreeks naar :name.',
    ],

    'read_more_about' => 'Lees meer over :name',

    // A photo that does not load (artboard Elementen / Foto's laden).
    'photo' => [
        'failed' => 'Foto niet geladen',
    ],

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

    // The page for an address without a page (artboard 404 / Pagina niet gevonden).
    'not_found' => [
        'title' => 'Pagina niet gevonden | MADE',
        'label' => 'Foutcode 404 / niet gevonden',
        'heading' => 'Deze pagina is niet *gevonden*.',
        'intro' => 'Ironisch, voor een SEO-specialist. Muriël zoekt al uit waar het misging en Menno zet een doorverwijzing klaar.',
        'text' => 'Ondertussen hebben we wel een paar resultaten voor je. Die werken gewoon.',
        'home' => 'Terug naar home',
        'services' => 'Alle diensten',
        'search' => 'waar was ik naar op zoek',
        'count' => 'Ongeveer 8 resultaten (0,404 seconden)',
        'results_label' => 'Misschien zocht je dit',
        'more' => 'Meer resultaten',
        'further' => 'Of zoek zelf even *verder*',

        // What the person behind a group of services (config site.services) says about the missing page.
        'notes' => [
            'marketing' => 'Deze zet ik in het rapport.',
            'development' => 'Doorverwijzing staat al klaar.',
        ],

        // The search results on the screen, per path. Only a page that is in the menu of a group of services shows.
        'results' => [
            '/diensten/seo-en-geo' => [
                'title' => 'SEO en GEO: gevonden worden',
                'text' => 'In Google én in AI-tools. Deze pagina wordt in elk geval wél gevonden.',
            ],
            '/diensten/maatwerk-website' => [
                'title' => 'Maatwerk website laten maken',
                'text' => 'Een website om jouw bedrijf heen gebouwd. Met links die nergens doodlopen.',
            ],
            '/diensten/websitebeheer' => [
                'title' => 'Websitebeheer voor een vast bedrag',
                'text' => 'Updates, back-ups en kapotte links repareren. Zoals deze dus.',
            ],
            '/diensten/copywriter' => [
                'title' => 'Copywriter en tekstschrijver',
                'text' => 'Teksten die op de juiste plek staan, en daar ook blijven staan.',
            ],
        ],
    ],

];
