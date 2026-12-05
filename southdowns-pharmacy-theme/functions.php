<?php
/**
 * Southdowns Pharmacy — functions.php
 * Core theme setup, ACF options page, helper functions, asset enqueuing.
 */

// ============================================================
// THEME SETUP
// ============================================================

add_action( 'after_setup_theme', function() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo' );

    register_nav_menus( [
        'primary'        => __( 'Primary Navigation', 'southdowns-pharmacy' ),
        'footer-services' => __( 'Footer Services', 'southdowns-pharmacy' ),
        'footer-info'    => __( 'Footer Information', 'southdowns-pharmacy' ),
    ] );
} );


// ============================================================
// ACF OPTIONS PAGE (Pharmacy Settings)
// ============================================================

add_action( 'acf/init', function() {
    if ( function_exists( 'acf_add_options_page' ) ) {

        acf_add_options_page( [
            'page_title'  => 'Pharmacy Settings',
            'menu_title'  => 'Pharmacy Settings',
            'menu_slug'   => 'pharmacy-settings',
            'capability'  => 'manage_options',
            'icon_url'    => 'dashicons-heart',
            'position'    => 2,
            'redirect'    => false,
        ] );

        acf_add_options_sub_page( [
            'page_title'  => 'Branch Locations',
            'menu_title'  => 'Branch Locations',
            'parent_slug' => 'pharmacy-settings',
        ] );

        acf_add_options_sub_page( [
            'page_title'  => 'Contact & Social',
            'menu_title'  => 'Contact & Social',
            'parent_slug' => 'pharmacy-settings',
        ] );
    }
} );


// ============================================================
// HELPER FUNCTIONS
// ============================================================

/**
 * Get a global pharmacy options field (ACF options page).
 * Usage: sp_option( 'sp_pharmacy_name' )
 *
 * @param string $field_name  ACF field name.
 * @param mixed  $fallback    Default value if field is empty.
 * @return mixed
 */
function sp_option( string $field_name, $fallback = '' ) {
    if ( ! function_exists( 'get_field' ) ) {
        return $fallback;
    }
    $value = get_field( $field_name, 'option' );
    if ( $value === null || $value === '' || $value === false ) {
        return $fallback;
    }
    return $value;
}

/**
 * Get a page-level ACF field, falling back to options then hardcoded default.
 * Usage: sp_field( 'yf_hero_headline', 'Yellow Fever Vaccination' )
 *
 * @param string $field_name  ACF field name.
 * @param mixed  $fallback    Default value if field is empty on both page and options.
 * @return mixed
 */
function sp_field( string $field_name, $fallback = '' ) {
    if ( ! function_exists( 'get_field' ) ) {
        return $fallback;
    }
    $value = get_field( $field_name );
    if ( $value === null || $value === '' || $value === false ) {
        return $fallback;
    }
    return $value;
}

/**
 * Overlay an ACF repeater of associative rows onto a hardcoded $defaults array.
 *
 * Each default row is an array (e.g. with 'title', 'desc', 'icon', 'colour').
 * If the repeater has rows, its sub-field values overwrite the matching keys on
 * the default at the same index (icons/colours/etc. left in code are preserved);
 * extra rows reuse the last default's non-mapped keys. If the repeater is empty
 * the untouched $defaults are returned, so the page renders identically.
 *
 * @param string $field_name  ACF repeater field name.
 * @param array  $defaults    Array of associative default rows.
 * @param array  $map         [ default_key => acf_sub_field_name ].
 * @return array
 */
/**
 * Is an ACF value empty for overlay purposes?
 *
 * ACF returns different "nothing here" values by field type — notably an image
 * field with return_format 'url' returns boolean false, not null or ''. Treating
 * false as a real value lets it overwrite a hardcoded default, which renders as
 * src="" (this is what blanked the home-page product images).
 *
 * Note: ACF true_false fields return 1/0 as integers, so a genuine unchecked
 * boolean is 0 and is NOT caught here — only literal false is.
 *
 * @param mixed $val Value returned by get_sub_field().
 * @return bool
 */
function sp_is_empty_acf_value( $val ): bool {
    return $val === null || $val === '' || $val === false || ( is_array( $val ) && empty( $val ) );
}

function sp_rows( string $field_name, array $defaults, array $map ): array {
    if ( ! function_exists( 'have_rows' ) || ! have_rows( $field_name ) ) {
        return $defaults;
    }
    $rows = [];
    $i = 0;
    while ( have_rows( $field_name ) ) {
        the_row();
        $has_default = isset( $defaults[ $i ] );
        $base        = $defaults[ $i ] ?? ( ! empty( $defaults ) ? end( $defaults ) : [] );
        $filled      = false;
        foreach ( $map as $key => $sub ) {
            $val = get_sub_field( $sub );
            if ( ! sp_is_empty_acf_value( $val ) ) {
                $base[ $key ] = $val;
                $filled       = true;
            }
        }
        // A saved row with nothing in it, beyond the end of the defaults, has
        // nothing to show. Without this it renders as a copy of the last default,
        // so trimming a default (e.g. removing a testimonial) would duplicate
        // whichever one is now last.
        if ( ! $has_default && ! $filled ) {
            $i++;
            continue;
        }
        $rows[] = $base;
        $i++;
    }
    return $rows ?: $defaults;
}

/**
 * Overlay a simple ACF repeater (one text sub-field) onto a list of string $defaults.
 * Returns the client's items if any exist, otherwise the hardcoded defaults.
 *
 * @param string $field_name  ACF repeater field name.
 * @param array  $defaults    Array of default strings.
 * @param string $sub         Sub-field name holding the string (default 'text').
 * @return array
 */
function sp_list( string $field_name, array $defaults, string $sub = 'text' ): array {
    if ( ! function_exists( 'have_rows' ) || ! have_rows( $field_name ) ) {
        return $defaults;
    }
    $items = [];
    while ( have_rows( $field_name ) ) {
        the_row();
        $val = get_sub_field( $sub );
        if ( ! sp_is_empty_acf_value( $val ) ) {
            $items[] = $val;
        }
    }
    return $items ?: $defaults;
}

/**
 * Pharmacy name.
 */
function sp_pharmacy_name(): string {
    return sp_option( 'sp_pharmacy_name', 'Southdowns Pharmacy' );
}

/**
 * Primary phone number (raw, for tel: links).
 */
function sp_phone_raw(): string {
    return sp_option( 'sp_phone_raw', '02392123456' );
}

/**
 * Primary phone number (formatted, for display).
 */
function sp_phone(): string {
    return sp_option( 'sp_phone_display', '023 9212 3456' );
}

/**
 * Primary booking URL.
 *
 * Hardlinked to the internal Book Appointment page (page-book-appointment.php),
 * which embeds the Amelia booking form. Every "Book Appointment" / "Contact Us"
 * CTA across the theme routes through this helper.
 */
function sp_booking_url(): string {
    return home_url( '/book-appointment/' );
}

/**
 * Logo URL (falls back to Customizer logo, then theme asset).
 */
function sp_logo_url(): string {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    if ( $custom_logo_id ) {
        $logo = wp_get_attachment_image_url( $custom_logo_id, 'full' );
        if ( $logo ) return $logo;
    }
    return sp_option( 'sp_logo_url', wp_upload_dir()['baseurl'] . '/2026/06/Untitled-design-79.png' );
}

/**
 * Primary contact email.
 */
function sp_email(): string {
    return sp_option( 'sp_email', 'bookings@southdownspharmacygroup.co.uk' );
}

/**
 * Get a specific branch's data by number (1–4).
 * Returns array: card_image, name, address_line1, address_line2, city, postcode, phone, hours_weekday, hours_saturday, hours_sunday, maps_url
 *
 * Override any value via Pharmacy Settings → Branch Locations
 * (ACF field name: sp_branch_<n>_<key>).
 *
 * @param int $branch  Branch number 1–4.
 * @return array
 */
function sp_branch( int $branch ): array {
    $defaults = [
        1 => [
            'card_image'      => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&q=80&auto=format&fit=crop',
            'name'            => 'Emsworth',
            'address_line1'   => '2-4 Central Buildings',
            'address_line2'   => 'Emsworth',
            'city'            => 'Hampshire',
            'postcode'        => 'PO10 7DU',
            'phone'           => '023 9212 3456',
            'hours_weekday'   => 'Mon–Fri: 9:00am – 6:00pm',
            'hours_saturday'  => 'Saturday: 9:00am – 1:00pm',
            'hours_sunday'    => '',
            'maps_url'        => '#',
        ],
        2 => [
            'card_image'      => 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=600&q=80&auto=format&fit=crop',
            'name'            => 'Havant',
            'address_line1'   => 'Bosmere Medical Centre, Solent Road',
            'address_line2'   => 'Havant',
            'city'            => 'Hampshire',
            'postcode'        => 'PO9 1DQ',
            'phone'           => '023 9212 3456',
            'hours_weekday'   => 'Mon–Fri: 9:00am – 6:00pm',
            'hours_saturday'  => 'Saturday: 9:00am – 1:00pm',
            'hours_sunday'    => '',
            'maps_url'        => '#',
        ],
        3 => [
            'card_image'      => 'https://images.unsplash.com/photo-1576602976047-174e57a47881?w=600&q=80&auto=format&fit=crop',
            'name'            => 'Davies Pharmacy',
            'address_line1'   => '12 West Street',
            'address_line2'   => 'Havant',
            'city'            => 'Hampshire',
            'postcode'        => 'PO9 1PF',
            'phone'           => '023 9212 3456',
            'hours_weekday'   => 'Mon–Fri: 9:00am – 6:00pm',
            'hours_saturday'  => 'Saturday: 9:00am – 1:00pm',
            'hours_sunday'    => '',
            'maps_url'        => '#',
        ],
        4 => [
            'card_image'      => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=600&q=80&auto=format&fit=crop',
            'name'            => 'Rowlands Castle',
            'address_line1'   => '14 The Green',
            'address_line2'   => 'Rowlands Castle',
            'city'            => 'Hampshire',
            'postcode'        => 'PO9 6BN',
            'phone'           => '023 9212 3456',
            'hours_weekday'   => 'Mon–Fri: 9:00am – 6:00pm',
            'hours_saturday'  => 'Saturday: 9:00am – 1:00pm',
            'hours_sunday'    => '',
            'maps_url'        => '#',
        ],
    ];

    $b = $defaults[ $branch ] ?? $defaults[1];

    // Override with ACF options if set
    $prefix = 'sp_branch_' . $branch . '_';
    foreach ( array_keys( $b ) as $key ) {
        $acf_value = sp_option( $prefix . $key );
        if ( $acf_value !== '' ) {
            $b[ $key ] = $acf_value;
        }
    }

    return $b;
}

/**
 * Render a branch's opening hours as escaped HTML, one line per day group
 * (weekday / saturday / sunday). Empty values are skipped.
 *
 * Output is `esc_html`-applied per line and joined with `<br>`, so the
 * caller can echo directly (HTML-safe by construction).
 *
 * @param array $b  Branch data array as returned by sp_branch().
 * @return string
 */
/**
 * Public URL of a branch page by branch number (1–4).
 *
 * @param int $branch Branch number 1–4.
 * @return string
 */
function sp_branch_url( int $branch ): string {
    $map = [
        1 => '/emsworth/',
        2 => '/bosmere/',
        3 => '/davies/',
        4 => '/rowlands-pharmacy/',
    ];
    return home_url( $map[ $branch ] ?? '/' );
}

/**
 * Full one-line address for a branch (line 1, line 2, postcode).
 *
 * @param array $b Branch data from sp_branch().
 * @return string
 */
function sp_branch_address( array $b ): string {
    return implode( ', ', array_filter( [
        $b['address_line1'] ?? '',
        $b['address_line2'] ?? '',
        $b['postcode']      ?? '',
    ] ) );
}

function sp_branch_hours_html( array $b ): string {
    $lines = array_filter( [
        $b['hours_weekday']  ?? '',
        $b['hours_saturday'] ?? '',
        $b['hours_sunday']   ?? '',
    ] );
    return implode( '<br>', array_map( 'esc_html', $lines ) );
}

/**
 * Branch display order — branch numbers ordered alphabetically by branch name
 * (Bosmere/Havant, Davies, Emsworth, Rowlands Castle).
 *
 * Loop with `foreach ( sp_branch_order() as $i )` then `sp_branch( $i )` so
 * every branch list across the site renders in the same consistent order.
 *
 * @return int[]
 */
function sp_branch_order(): array {
    return [ 2, 3, 1, 4 ];
}

/**
 * Award-winning credentials, shown on the Home and About Us pages.
 *
 * Editable globally via Pharmacy Settings → Awards (ACF options repeater
 * "sp_awards"). Falls back to the hardcoded list below, so both pages render
 * identically until edited. Logos live in the media library.
 *
 * @return array[] each: [ year, title, org, logo ] (logo = full URL)
 */
/**
 * Which badge an awards repeater row should show: 'finalist' or 'winner'.
 *
 * Must be called inside an sp_awards the_row() loop.
 *
 * Deliberately derived from the one "Shortlisted only" flag rather than a
 * separate winner toggle. An entry in an awards list is either won or
 * shortlisted, so a second flag could only ever disagree with this one, and a
 * winner toggle would read as empty on rows saved before it existed, silently
 * dropping the badge from every award already in the list.
 */
function sp_award_badge(): string {
    return get_sub_field( 'finalist' ) ? 'finalist' : 'winner';
}

function sp_awards(): array {
    $logo_base = wp_upload_dir()['baseurl'] . '/2026/05/';
    $defaults = [
        // Newest first. 'link' (optional) makes the whole card a link; 'alt' (optional) is the logo's alt text.
        // IPA logo: a trimmed, transparent copy shipped with the theme (assets/img/awards/).
        [ 'year' => '2026', 'title' => 'Excellence in Public Trust Award',       'org' => 'Independent Pharmacies Association', 'logo' => get_template_directory_uri() . '/assets/img/awards/ipa-awards-2026.png', 'badge' => 'winner', 'link' => '/excellence-in-public-trust-award/', 'alt' => 'Independent Pharmacies Association Awards 2026 logo' ],
        // 'badge' drives the label on the card: 'winner' (blue) or 'finalist' (amber, shown as "Runner Up").
        // 2026 was runner up, not a win. 2017 kept at the client's request: all awards stay on the wall.
        // Logo: reuses the existing Pharmacy Business Awards file. Upload the 2026-branded
        // version under Pharmacy Settings → Awards → Logo to show the correct year artwork.
        [ 'year' => '2026', 'title' => 'UK Pharmacy Group of the Year',          'org' => 'Pharmacy Business Awards',    'logo' => $logo_base . '1.png', 'badge' => 'finalist' ],
        [ 'year' => '2024', 'title' => 'Pharmacy Services Provider of the Year', 'org' => 'Independent Pharmacy Awards', 'logo' => $logo_base . '3.png', 'badge' => 'winner' ],
        [ 'year' => '2023', 'title' => 'UK Community Pharmacist of the Year',     'org' => 'Pharmacy Business Awards',    'logo' => $logo_base . '1.png', 'badge' => 'winner' ],
        [ 'year' => '2022', 'title' => 'UK Pharmacy Team of the Year',            'org' => 'Chemist and Druggist Awards', 'logo' => $logo_base . '4.png', 'badge' => 'winner' ],
        [ 'year' => '2017', 'title' => 'UK Community Pharmacist of the Year',     'org' => 'Pharmacy Business Awards',    'logo' => $logo_base . '2.png', 'badge' => 'winner' ],
    ];

    if ( ! function_exists( 'have_rows' ) || ! have_rows( 'sp_awards', 'option' ) ) {
        return sp_awards_linked( $defaults );
    }

    $rows = [];
    $i = 0;
    while ( have_rows( 'sp_awards', 'option' ) ) {
        the_row();
        $year  = get_sub_field( 'year' );
        $title = get_sub_field( 'title' );
        $org   = get_sub_field( 'organisation' );
        $logo  = get_sub_field( 'logo' ); // image field, return_format = url
        $link  = trim( (string) get_sub_field( 'link' ) );
        $alt   = trim( (string) get_sub_field( 'alt' ) );

        // Fall back to the default row for the SAME AWARD rather than the same
        // position: the defaults get reordered when awards are added, and a
        // positional match would hand a saved row another award's logo. Year and
        // title first (2026 has two awards); the year alone only when it is unique.
        $base = null;
        if ( $year !== '' && $year !== null ) {
            $same_year = array_values( array_filter( $defaults, function ( $d ) use ( $year ) {
                return (string) $d['year'] === (string) $year;
            } ) );
            foreach ( $same_year as $d ) {
                if ( $title !== '' && $title !== null && strcasecmp( trim( (string) $d['title'] ), trim( (string) $title ) ) === 0 ) {
                    $base = $d;
                    break;
                }
            }
            if ( $base === null && count( $same_year ) === 1 ) {
                $base = $same_year[0];
            }
        }
        if ( $base === null ) {
            $base = $defaults[ $i ] ?? ( ! empty( $defaults ) ? end( $defaults ) : [] );
        }

        $rows[] = [
            'year'  => ( $year !== '' && $year !== null )   ? $year  : ( $base['year']  ?? '' ),
            'title' => ( $title !== '' && $title !== null ) ? $title : ( $base['title'] ?? '' ),
            'org'   => ( $org !== '' && $org !== null )     ? $org   : ( $base['org']   ?? '' ),
            'logo'  => $logo ?: ( $base['logo'] ?? '' ),
            'badge' => sp_award_badge(),
            'link'  => sp_award_link( $link !== '' ? $link : ( $base['link'] ?? '' ) ),
            'alt'   => $alt !== '' ? $alt : ( $base['alt'] ?? '' ),
        ];
        $i++;
    }
    return $rows ?: sp_awards_linked( $defaults );
}

/**
 * Whether private flu jabs are out of stock: the "Private flu out of stock"
 * switch on the Flu Vaccinations page (Private Flu Jab tab). Used by that
 * page and the Services menu; switch it off when stock arrives.
 */
function sp_private_flu_out_of_stock(): bool {
    static $out = null;
    if ( null === $out ) {
        $page = get_page_by_path( 'flu-vaccinations' );
        $out  = $page ? (bool) get_post_meta( $page->ID, 'fv_priv_out_of_stock', true ) : false;
    }
    return $out;
}

/**
 * Whether NHS flu jabs are unavailable: the "NHS flu unavailable" switch on the
 * Flu Vaccinations page (Private Flu Jab tab). Turn off when they return.
 */
function sp_nhs_flu_unavailable(): bool {
    static $out = null;
    if ( null === $out ) {
        $page = get_page_by_path( 'flu-vaccinations' );
        $out  = $page ? (bool) get_post_meta( $page->ID, 'fv_nhs_unavailable', true ) : false;
    }
    return $out;
}

/** The defaults with each link made a full address. */
function sp_awards_linked( array $awards ): array {
    return array_map( function ( $d ) {
        $d['link'] = sp_award_link( $d['link'] ?? '' );
        return $d;
    }, $awards );
}

/** An award card's link: a path on this site ("/excellence-in-public-trust-award/") or an https address, else ''. */
function sp_award_link( $link ): string {
    $link = trim( (string) $link );
    if ( preg_match( '~^/(?!/)~', $link ) ) {
        return home_url( $link );
    }
    return preg_match( '~^https://~i', $link ) ? $link : '';
}


/**
 * /weight-loss/ has moved to /weight-management/.
 *
 * Without this, WordPress's own 404 guessing sends /weight-loss/ to the first
 * post whose slug starts with "weight-loss" — an old 2024 blog post. Runs
 * before redirect_canonical (priority 10) so it wins over that guess.
 *
 * Only fires once the Weight Management page is actually published, so the
 * order in which the code is deployed and the page is published can't send
 * visitors to an empty or unpublished page.
 */
add_action( 'template_redirect', function () {
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( 'weight-loss' !== $path ) {
        return;
    }
    $target = get_page_by_path( 'weight-management' );
    if ( ! $target || 'publish' !== get_post_status( $target ) ) {
        return;
    }
    wp_safe_redirect( get_permalink( $target ), 301, 'Southdowns theme' );
    exit;
}, 1 );


// ============================================================
// ASSET ENQUEUING
// ============================================================

add_action( 'wp_enqueue_scripts', function() {
    $ver = wp_get_theme()->get( 'Version' );

    // Compiled Tailwind CSS — purged + minified, pre-generated from the theme
    // templates (assets/css/tailwind.css). Replaces the runtime Tailwind Play
    // CDN, which shipped ~380KB of JS that compiled CSS in the browser on every
    // page load and blocked rendering (the main cause of poor PageSpeed scores).
    // To rebuild after adding new utility classes, see assets/css/README-tailwind.md.
    wp_enqueue_style(
        'southdowns-tailwind',
        get_template_directory_uri() . '/assets/css/tailwind.css',
        [],
        $ver
    );

    // Global theme stylesheet (Jost @font-face + shared custom CSS). Loaded
    // after Tailwind so the theme's own rules win.
    wp_enqueue_style(
        'southdowns-global',
        get_template_directory_uri() . '/assets/css/global.css',
        [ 'southdowns-tailwind' ],
        $ver
    );

    // Serif accent for headline emphasis (Playfair Display italic)
    wp_enqueue_style(
        'southdowns-serif',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,400&display=swap',
        [],
        null
    );

    // Page-specific scripts
    $template = get_page_template_slug();

    if ( $template === 'page-templates/page-weight-loss.php' ) {
        wp_enqueue_script(
            'southdowns-weight-loss',
            get_template_directory_uri() . '/assets/js/weight-loss.js',
            [],
            $ver,
            true
        );
    }

    if ( $template === 'page-templates/page-travel-health.php' ) {
        wp_enqueue_script(
            'southdowns-travel-health',
            get_template_directory_uri() . '/assets/js/travel-health.js',
            [],
            $ver,
            true
        );
    }

    if ( $template === 'page-templates/page-yellow-fever.php' ) {
        wp_enqueue_script(
            'southdowns-yellow-fever',
            get_template_directory_uri() . '/assets/js/yellow-fever.js',
            [],
            $ver,
            true
        );
    }
} );

// Resource hints — warm up connections to the origins that serve the webfonts
// and hero imagery, so the browser doesn't pay DNS/TLS setup cost mid-render.
add_action( 'wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="dns-prefetch" href="https://images.unsplash.com">' . "\n";
    echo '<link rel="dns-prefetch" href="https://c.animaapp.com">' . "\n";
}, 1 );

// Preload the homepage hero image (LCP). It is painted as a CSS background,
// which browsers only discover after CSS parses — preloading fetches it up front.
add_action( 'wp_head', function () {
    if ( ! is_front_page() || ! function_exists( 'sp_field' ) ) {
        return;
    }
    $img = sp_field( 'home_s1_image', get_template_directory_uri() . '/assets/img/hero-travel.webp' );
    if ( $img ) {
        echo '<link rel="preload" as="image" href="' . esc_url( $img ) . '" fetchpriority="high">' . "\n";
    }
}, 2 );

// ============================================================
// IMAGE PERFORMANCE — async decode + lazy-load (front-end only)
// ============================================================
// Post-processes the rendered HTML: adds decoding="async" to every <img>, and
// loading="lazy" to images past the first few (the logo + above-the-fold hero
// stay eager to protect LCP). Any <img> that already sets these keeps its value.
add_action( 'template_redirect', function () {
    if ( is_admin() || is_feed() || is_embed()
        || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
        || ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
        return;
    }
    ob_start( 'sp_optimize_img_tags' );
} );

function sp_optimize_img_tags( $html ) {
    if ( false === stripos( (string) $html, '<img' ) ) {
        return $html;
    }
    $n = 0;
    return preg_replace_callback( '/<img\b[^>]*>/i', function ( $m ) use ( &$n ) {
        $tag = $m[0];
        $n++;
        if ( false === stripos( $tag, 'decoding=' ) ) {
            $tag = preg_replace( '/<img\b/i', '<img decoding="async"', $tag, 1 );
        }
        // Keep the first 3 images eager (logo + hero) so lazy-loading never delays LCP.
        if ( $n > 3 && false === stripos( $tag, 'loading=' ) ) {
            $tag = preg_replace( '/<img\b/i', '<img loading="lazy"', $tag, 1 );
        }
        return $tag;
    }, $html );
}


// ============================================================
// INCLUDE ACF FIELD GROUP REGISTRATIONS
// ============================================================

require_once get_template_directory() . '/inc/acf-pharmacy-settings-fields.php';
require_once get_template_directory() . '/inc/acf-location-fields.php';
require_once get_template_directory() . '/inc/acf-weight-loss-fields.php';
require_once get_template_directory() . '/inc/acf-covid-vaccine-fields.php';
require_once get_template_directory() . '/inc/acf-travel-health-fields.php';
require_once get_template_directory() . '/inc/acf-ear-wax-fields.php';
require_once get_template_directory() . '/inc/acf-blood-pressure-fields.php';
require_once get_template_directory() . '/inc/acf-services-fields.php';
require_once get_template_directory() . '/inc/acf-awards-fields.php';
require_once get_template_directory() . '/inc/acf-home-fields.php';
require_once get_template_directory() . '/inc/acf-about-fields.php';
require_once get_template_directory() . '/inc/acf-pharmacy-first-fields.php';
require_once get_template_directory() . '/inc/acf-nhs-prescriptions-fields.php';
require_once get_template_directory() . '/inc/acf-flu-fields.php';
require_once get_template_directory() . '/inc/acf-b12-fields.php';
require_once get_template_directory() . '/inc/acf-contraception-fields.php';
require_once get_template_directory() . '/inc/acf-book-appointment-fields.php';
require_once get_template_directory() . '/inc/acf-faq-fields.php';
require_once get_template_directory() . '/inc/acf-health-hub-fields.php';
require_once get_template_directory() . '/inc/acf-yellow-fever-fields.php';
require_once get_template_directory() . '/inc/acf-travel-vaccines-fields.php';
require_once get_template_directory() . '/inc/acf-legal-fields.php';
require_once get_template_directory() . '/inc/acf-pricing-fields.php';
require_once get_template_directory() . '/inc/acf-blood-testing-fields.php';
require_once get_template_directory() . '/inc/acf-menb-fields.php';
require_once get_template_directory() . '/inc/acf-wegovy-pill-fields.php';


// ============================================================
// DISABLE GUTENBERG FOR CUSTOM PAGE TEMPLATES
// ============================================================

add_filter( 'use_block_editor_for_post', function( bool $use_block_editor, \WP_Post $post ): bool {
    $custom_templates = [
        'page-templates/page-home.php',
        'page-templates/page-weight-loss.php',
        'page-templates/page-travel-health.php',
        'page-templates/page-yellow-fever.php',
        // Location pages — acf_after_title requires classic editor
        'page-templates/page-location.php',
        'page-templates/page-emsworth.php',
        'page-templates/page-bosmere.php',
        'page-templates/page-rowlands-pharmacy.php',
        'page-templates/page-davies-pharmacy.php',
        // COVID-19 vaccine pages — acf_after_title requires classic editor
        'page-templates/page-covid-vaccine.php',
        'page-templates/page-covid-vaccine-private.php',
        // Ear wax removal — acf_after_title requires classic editor
        'page-templates/page-ear-wax.php',
        // NHS Prescriptions service page
        'page-templates/page-nhs-prescriptions.php',
        // Blood Pressure Checks service page
        'page-templates/page-blood-pressure.php',
        // Services hub landing page
        'page-templates/page-services.php',
        // Blood Testing hub
        'page-templates/page-blood-testing.php',
        // Meningitis B (NHS) page
        'page-templates/page-menb-vaccine.php',
        // About Us
        'page-templates/page-about-us.php',
        // Pharmacy First
        'page-templates/page-pharmacy-first.php',
        // Service pages (Flu, B12, Contraception)
        'page-templates/page-flu-vaccinations.php',
        'page-templates/page-b12-injections.php',
        'page-templates/page-contraception.php',
        // Book Appointment, FAQ, Health Hub
        'page-templates/page-book-appointment.php',
        'page-templates/page-faq.php',
        'page-templates/page-health-hub.php',
        // Pricing
        'page-templates/page-pricing.php',
        'page-templates/page-wegovy-pill.php',
        // Travel vaccine destination pages
        'page-templates/page-africa-travel-vaccines.php',
        'page-templates/page-australasia-pacific-travel-vaccines.php',
        'page-templates/page-caribbean-travel-vaccines.php',
        'page-templates/page-cape-verde-travel-vaccines.php',
        'page-templates/page-india-travel-vaccines.php',
        'page-templates/page-kenya-travel-vaccines.php',
        'page-templates/page-thailand-travel-vaccines.php',
        // Legal pages
        'page-templates/page-privacy-policy.php',
        'page-templates/page-cookie-policy.php',
        'page-templates/page-terms-conditions.php',
    ];
    $template = get_page_template_slug( $post->ID );
    if ( in_array( $template, $custom_templates, true ) ) {
        return false;
    }
    // Home page (front-page.php) when set as the static front page
    if ( (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
        return false;
    }
    return $use_block_editor;
}, 10, 2 );


// ============================================================
// JSON-LD SCHEMA (FAQPage — output per page template)
// ============================================================

add_action( 'wp_head', function() {
    // Individual page templates handle their own JSON-LD via wp_head hooks
    // or inline script blocks. This is a placeholder for global schema.
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'Pharmacy',
        'name'     => sp_pharmacy_name(),
        'url'      => home_url(),
        'telephone' => sp_phone(),
        'email'    => sp_email(),
        'address'  => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => '2-4 Central Buildings',
            'addressLocality' => 'Emsworth',
            'addressRegion'   => 'Hampshire',
            'postalCode'      => 'PO10 7DU',
            'addressCountry'  => 'GB',
        ],
        'openingHours' => [ 'Mo-Fr 09:00-18:00', 'Sa 09:00-13:00' ],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
} );


// ============================================================
// DUPLICATE PAGE — Admin row action
// ============================================================

/**
 * Add a "Duplicate" link to the Pages list row actions.
 * Only shown to users who can edit pages.
 */
add_filter( 'page_row_actions', function( array $actions, \WP_Post $post ): array {
    if ( ! current_user_can( 'edit_pages' ) ) {
        return $actions;
    }
    $url = wp_nonce_url(
        admin_url( 'admin.php?action=sp_duplicate_page&post_id=' . $post->ID ),
        'sp_duplicate_page_' . $post->ID
    );
    $actions['sp_duplicate'] = '<a href="' . esc_url( $url ) . '">Duplicate</a>';
    return $actions;
}, 10, 2 );

/**
 * Handle the duplication request.
 *
 * Copies the post record and ALL post meta (ACF fields, page template,
 * featured image, etc.) to a new draft, then redirects to the edit screen.
 */
add_action( 'admin_action_sp_duplicate_page', function(): void {

    // 1. Validate post ID
    $post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
    if ( ! $post_id ) {
        wp_die( 'No page specified.' );
    }

    // 2. Permission check
    if ( ! current_user_can( 'edit_pages' ) ) {
        wp_die( 'You do not have permission to duplicate pages.' );
    }

    // 3. Nonce / CSRF check
    check_admin_referer( 'sp_duplicate_page_' . $post_id );

    // 4. Fetch the original post
    $original = get_post( $post_id );
    if ( ! $original || $original->post_type !== 'page' ) {
        wp_die( 'Page not found.' );
    }

    // 5. Insert the new post as a draft
    $new_id = wp_insert_post( [
        'post_title'     => $original->post_title . ' (Copy)',
        'post_status'    => 'draft',
        'post_type'      => 'page',
        'post_author'    => get_current_user_id(),
        'post_content'   => $original->post_content,
        'post_excerpt'   => $original->post_excerpt,
        'menu_order'     => $original->menu_order,
        'post_parent'    => $original->post_parent,
        'comment_status' => $original->comment_status,
    ], true ); // true = return WP_Error on failure

    if ( is_wp_error( $new_id ) ) {
        wp_die( 'Could not duplicate the page: ' . esc_html( $new_id->get_error_message() ) );
    }

    // 6. Copy all post meta — this includes:
    //    · _wp_page_template  (page template assignment)
    //    · _thumbnail_id      (featured image)
    //    · All ACF field values (stored as standard post meta rows)
    $all_meta = get_post_meta( $post_id );
    foreach ( $all_meta as $meta_key => $meta_values ) {
        foreach ( $meta_values as $meta_value ) {
            // get_post_meta() returns unserialized values;
            // add_post_meta() will re-serialize arrays/objects automatically.
            add_post_meta( $new_id, $meta_key, $meta_value );
        }
    }

    // 7. Open the edit screen for the new draft
    wp_redirect( admin_url( 'post.php?action=edit&post=' . $new_id ) );
    exit;
} );
