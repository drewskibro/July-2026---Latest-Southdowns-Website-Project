<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'font-jost bg-white text-gray-900 overflow-x-hidden' ); ?>>
<?php wp_body_open(); ?>

<?php
$branch_emsworth        = sp_branch( 1 );
$branch_havant          = sp_branch( 2 );
$branch_davies          = sp_branch( 3 );
$branch_rowlands_castle = sp_branch( 4 );

// Branches in alphabetical order: Bosmere (Havant), Davies, Emsworth, Rowlands Castle.
$branches = [
    [ 'data' => $branch_havant,          'url' => home_url( '/bosmere/' ) ],
    [ 'data' => $branch_davies,          'url' => home_url( '/davies/' ) ],
    [ 'data' => $branch_emsworth,        'url' => home_url( '/emsworth/' ) ],
    [ 'data' => $branch_rowlands_castle, 'url' => home_url( '/rowlands-pharmacy/' ) ],
];

$destinations = [
    [ 'name' => 'Africa',      'flag' => 'za', 'desc' => 'Yellow Fever, malaria & more',   'url' => home_url( '/africa-travel-vaccinations/' ) ],
    [ 'name' => 'Caribbean',   'flag' => 'bb', 'desc' => 'Hep A, Typhoid, Dengue',         'url' => home_url( '/caribbean-travel-vaccinations/' ) ],
    [ 'name' => 'Australasia & Pacific', 'flag' => 'au', 'desc' => 'Low risk — honest advice', 'url' => home_url( '/australasia-and-pacific-travel-vaccinations/' ) ],
    [ 'name' => 'Thailand',    'flag' => 'th', 'desc' => 'Hep A, Typhoid, Rabies & more', 'url' => home_url( '/thailand-travel-vaccinations/' ) ],
    [ 'name' => 'India',       'flag' => 'in', 'desc' => 'Hep A, Typhoid, Japanese Enc.',  'url' => home_url( '/india-travel-vaccinations/' ) ],
    [ 'name' => 'Cape Verde',  'flag' => 'cv', 'desc' => 'Yellow Fever, Hep A, Typhoid',   'url' => home_url( '/cape-verde-travel-vaccinations/' ) ],
    [ 'name' => 'Kenya',       'flag' => 'ke', 'desc' => 'Yellow Fever, Hep A, Malaria',   'url' => home_url( '/kenya-travel-vaccinations/' ) ],
];
?>

<!-- ============================================================
     PRIMARY NAVIGATION (Desktop + Mobile)
     ============================================================ -->
<header class="sticky top-0 z-[100] bg-white">

  <!-- Desktop header -->
  <div class="relative bg-white hidden md:flex justify-center z-[9] border-b border-[#e8e0d8] px-5">
    <div class="relative flex max-w-[1393.6px] w-full">

      <!-- Logo -->
      <div class="flex-shrink-0 flex items-center py-3 pr-8">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sp_pharmacy_name() ); ?>">
          <img src="<?php echo esc_url( sp_logo_url() ); ?>" alt="<?php echo esc_attr( sp_pharmacy_name() ); ?>" class="h-16 lg:h-20 w-auto" />
        </a>
      </div>

      <!-- Right column: Top Menu over Main Menu -->
      <div class="flex-1 flex flex-col justify-end pb-2">

        <!-- Top Menu -->
        <nav aria-label="Top Menu" class="text-[15px] font-medium text-zinc-700">
          <ul class="flex items-center justify-end gap-6 py-2">
            <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="hover:text-blue-600 transition-colors">FAQs</a></li>
            <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="hover:text-blue-600 transition-colors">Blog</a></li>
            <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="hover:text-blue-600 transition-colors">About Us</a></li>
            <li><a href="<?php echo esc_url( home_url( '/book-appointment/' ) ); ?>" class="hover:text-blue-600 transition-colors">Contact Us</a></li>
            <li>
              <button type="button" data-vf-open aria-label="Speak to our AI agent" class="inline-flex items-center gap-2 bg-purple-600 text-white text-[15px] font-medium px-5 py-2.5 rounded-full hover:bg-purple-700 transition-colors">
                <span class="relative flex items-center justify-center w-4 h-4 flex-shrink-0">
                  <span class="absolute inset-0 rounded-full bg-white/40 animate-ping"></span>
                  <svg xmlns="http://www.w3.org/2000/svg" class="relative w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </span>
                <span>Speak to our AI agent</span>
              </button>
            </li>
          </ul>
        </nav>

        <!-- Main Menu -->
        <nav aria-label="Main Menu" class="text-zinc-800 -mt-1">
          <ul class="flex items-center justify-end">

            <!-- HOME (flat) -->
            <li class="py-3"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-2 py-2 inline-block hover:text-blue-700 transition-colors">Home</a></li>

            <!-- SERVICES dropdown -->
            <li class="dd-parent py-3">
              <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="px-2 py-2 inline-flex items-center hover:text-blue-700 transition-colors">
                <span>Services</span>
                <svg class="dd-chevron" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              </a>
              <div class="mega-dd">
                <div class="mega-dd-content">
                  <div class="mega-dd-section">
                    <div class="mega-dd-title">Travel Health</div>
                    <a href="<?php echo esc_url( home_url( '/travel-vaccinations/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.125A59.769 59.769 0 0121.485 12 59.768 59.768 0 013.27 20.875L5.999 12zm0 0h7.5"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Travel Vaccinations</span><span class="mega-dd-link-desc">Destination-specific vaccine plans</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/yellow-fever/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.063 2.522-.187 3.756-.249 2.502-2.13 4.477-4.62 4.79a48.108 48.108 0 01-8.386 0c-2.49-.313-4.371-2.288-4.62-4.79A48.196 48.196 0 013 12c0-1.267.063-2.522.187-3.756.249-2.502 2.13-4.477 4.62-4.79a48.108 48.108 0 018.386 0c2.49.313 4.371 2.288 4.62 4.79.124 1.234.187 2.49.187 3.756z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Yellow Fever</span><span class="mega-dd-link-desc">NATHNAC certified centre</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/travel-vaccinations/#destinations' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Destination Guides</span><span class="mega-dd-link-desc">Africa, Asia, Caribbean &amp; more</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/pricing/#travel-vaccinations' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Travel Prices</span><span class="mega-dd-link-desc">Full travel vaccine price list</span></div>
                    </a>
                  </div>
                  <div class="mega-dd-section">
                    <div class="mega-dd-title">Private Clinics</div>
                    <a href="<?php echo esc_url( home_url( '/weight-management/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Weight Management</span><span class="mega-dd-link-desc">Clinically supervised programmes</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/ear-wax-removal/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396.234-.847 1.058-1.354 1.938-1.354H6.75z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Ear Wax Removal</span><span class="mega-dd-link-desc">Professional microsuction</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/b12-injections/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">B12 Injections</span><span class="mega-dd-link-desc">Energy-boosting vitamin B12 jabs</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/blood-tests/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25c-3.5 4.5-6 7.875-6 11.25a6 6 0 0012 0c0-3.375-2.5-6.75-6-11.25z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Blood Tests</span><span class="mega-dd-link-desc">Results within 48–72 hours</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/flu-vaccinations/#private-flu' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.249-8.25-3.286z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Private Flu Jab</span><span class="mega-dd-link-desc"><?php echo sp_private_flu_out_of_stock() ? 'Currently out of stock' : 'Quick seasonal jab, no NHS criteria'; ?></span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/private-covid/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Private COVID Vaccine</span><span class="mega-dd-link-desc">Seasonal protection, no eligibility criteria</span></div>
                    </a>
                  </div>
                  <div class="mega-dd-section">
                    <div class="mega-dd-title">NHS Services</div>
                    <a href="<?php echo esc_url( home_url( '/flu-vaccinations/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.249-8.25-3.286z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">NHS Flu Vaccination</span><span class="mega-dd-link-desc"><?php echo sp_nhs_flu_unavailable() ? 'Currently unavailable' : 'Free flu jabs for eligible patients'; ?></span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/blood-pressure-checks/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l2-6 4 12 2-6h6"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Blood Pressure Checks</span><span class="mega-dd-link-desc">Free NHS heart-health checks</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contraception-services/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Contraception Services</span><span class="mega-dd-link-desc">Pill, patch &amp; injection</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/nhs-covid/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">NHS COVID Vaccination</span><span class="mega-dd-link-desc">Seasonal booster appointments</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/nhs-prescriptions/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h3.75a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">NHS Prescriptions</span><span class="mega-dd-link-desc">Repeat &amp; nominated prescriptions</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/pharmacy-first/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Pharmacy First</span><span class="mega-dd-link-desc">7 common conditions treated</span></div>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/meningitis-b-vaccine-nhs/' ) ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon"><svg viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg></div>
                      <div class="mega-dd-link-content"><span class="mega-dd-link-name">Meningitis B Vaccine</span><span class="mega-dd-link-desc">Free NHS jab for young people</span></div>
                    </a>
                  </div>
                  <div class="mega-dd-featured">
                    <div class="mega-dd-featured-badge">Most Popular</div>
                    <h5>Weight Management</h5>
                    <p>Face-to-face support from pharmacist prescribers at our four Hampshire branches.</p>
                    <div class="mega-dd-featured-trust">
                      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1e3a8a" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> GPhC-registered pharmacists</span>
                      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1e3a8a" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> Monthly face-to-face reviews</span>
                      <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1e3a8a" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> No GP referral needed</span>
                    </div>
                    <a href="<?php echo esc_url( sp_booking_url() ); ?>" class="mega-dd-featured-btn">Book a Consultation
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                    </a>
                  </div>
                </div>
              </div>
            </li>

            <!-- LOCATIONS dropdown -->
            <li class="dd-parent py-3">
              <a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>" class="px-2 py-2 inline-flex items-center hover:text-blue-700 transition-colors">
                <span>Locations</span>
                <svg class="dd-chevron" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              </a>
              <div class="mega-dd mega-dd-locations">
                <div class="mega-dd-content">
                  <div class="mega-dd-section">
                    <div class="mega-dd-title">Our Branches</div>
                    <?php foreach ( $branches as $b ) :
                        $name     = $b['data']['name'] ?? '';
                        $line1    = $b['data']['address_line1'] ?? '';
                        $postcode = $b['data']['postcode'] ?? '';
                        $desc     = trim( $line1 . ( $postcode ? ', ' . $postcode : '' ) );
                    ?>
                    <a href="<?php echo esc_url( $b['url'] ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon">
                        <svg viewBox="0 0 24 24" stroke-width="1.8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                      </div>
                      <div class="mega-dd-link-content">
                        <span class="mega-dd-link-name"><?php echo esc_html( $name ); ?></span>
                        <span class="mega-dd-link-desc"><?php echo esc_html( $desc ); ?></span>
                      </div>
                    </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </li>

            <!-- DESTINATIONS dropdown -->
            <li class="dd-parent py-3">
              <a href="<?php echo esc_url( home_url( '/travel-vaccinations/' ) ); ?>" class="px-2 py-2 inline-flex items-center hover:text-blue-700 transition-colors">
                <span>Destinations</span>
                <svg class="dd-chevron" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              </a>
              <div class="mega-dd mega-dd-locations">
                <div class="mega-dd-content">
                  <div class="mega-dd-section">
                    <div class="mega-dd-title">Top Destinations</div>
                    <?php foreach ( $destinations as $d ) : ?>
                    <a href="<?php echo esc_url( $d['url'] ); ?>" class="mega-dd-link">
                      <div class="mega-dd-link-icon" style="padding:0;overflow:hidden;">
                        <img src="https://flagcdn.com/w40/<?php echo esc_attr( $d['flag'] ); ?>.png" alt="<?php echo esc_attr( $d['name'] ); ?> flag" style="width:100%;height:100%;object-fit:cover;border-radius:9px;" />
                      </div>
                      <div class="mega-dd-link-content">
                        <span class="mega-dd-link-name"><?php echo esc_html( $d['name'] ); ?></span>
                        <span class="mega-dd-link-desc"><?php echo esc_html( $d['desc'] ); ?></span>
                      </div>
                    </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </li>

            <!-- PRICING (flat) -->
            <li class="py-3"><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="px-2 py-2 inline-block hover:text-blue-700 transition-colors">Pricing</a></li>

            <!-- BOOK APPOINTMENT CTA -->
            <li class="py-3 ml-2">
              <a href="<?php echo esc_url( sp_booking_url() ); ?>" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-800 text-white text-[15px] font-medium px-8 py-3.5 rounded-full transition-colors">
                Book Appointment
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>

  <!-- Mobile header -->
  <div class="relative bg-white flex justify-center z-[99999] border-b border-[#e8e0d8] p-[5px] md:hidden">
    <div class="relative flex items-center w-full">

      <!-- Hamburger (left) -->
      <div class="w-3/12 flex items-center justify-start">
        <button type="button" id="mob-menu-btn" aria-label="Open menu" aria-expanded="false" aria-controls="mob-drawer" class="text-white text-2xl bg-blue-600 hover:bg-blue-700 transition-colors px-5 py-[15px] rounded-md">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </div>

      <!-- Logo (centre) -->
      <div class="w-6/12 flex items-center justify-center">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sp_pharmacy_name() ); ?>">
          <img alt="<?php echo esc_attr( sp_pharmacy_name() ); ?>" src="<?php echo esc_url( sp_logo_url() ); ?>" class="w-[105px] h-auto" />
        </a>
      </div>

      <!-- Book button (right) -->
      <div class="w-3/12 flex items-center justify-end">
        <a href="<?php echo esc_url( sp_booking_url() ); ?>" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-full transition-colors">Book</a>
      </div>
    </div>
  </div>

  <!-- Mobile drawer -->
  <div id="mob-drawer" class="mob-drawer md:hidden bg-gray-50 border-b border-stone-300">
    <ul class="font-jost">

      <!-- Home -->
      <li class="border-b border-stone-200"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block py-4 px-[22.5px] text-zinc-800 font-medium hover:text-blue-700">Home</a></li>

      <!-- Services accordion -->
      <li class="border-b border-stone-200">
        <div class="mob-dd-toggle flex justify-between items-center py-4 px-[22.5px] text-zinc-800 font-medium">
          <span>Services</span>
          <svg class="mob-dd-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
        </div>
        <div class="mob-dd-sub">
          <a href="<?php echo esc_url( home_url( '/travel-vaccinations/' ) ); ?>">Travel Vaccinations</a>
          <a href="<?php echo esc_url( home_url( '/yellow-fever/' ) ); ?>">Yellow Fever</a>
          <a href="<?php echo esc_url( home_url( '/travel-vaccinations/#destinations' ) ); ?>">Destination Guides</a>
          <a href="<?php echo esc_url( home_url( '/pricing/#travel-vaccinations' ) ); ?>">Travel Prices</a>
          <a href="<?php echo esc_url( home_url( '/weight-management/' ) ); ?>">Weight Management</a>
          <a href="<?php echo esc_url( home_url( '/ear-wax-removal/' ) ); ?>">Ear Wax Removal</a>
          <a href="<?php echo esc_url( home_url( '/b12-injections/' ) ); ?>">B12 Injections</a>
          <a href="<?php echo esc_url( home_url( '/blood-tests/' ) ); ?>">Blood Tests</a>
          <a href="<?php echo esc_url( home_url( '/flu-vaccinations/#private-flu' ) ); ?>">Private Flu Jab</a>
          <a href="<?php echo esc_url( home_url( '/private-covid/' ) ); ?>">Private COVID Vaccine</a>
          <a href="<?php echo esc_url( home_url( '/flu-vaccinations/' ) ); ?>">NHS Flu Vaccination</a>
          <a href="<?php echo esc_url( home_url( '/blood-pressure-checks/' ) ); ?>">Blood Pressure Checks</a>
          <a href="<?php echo esc_url( home_url( '/contraception-services/' ) ); ?>">Contraception Services</a>
          <a href="<?php echo esc_url( home_url( '/nhs-covid/' ) ); ?>">NHS COVID Vaccination</a>
          <a href="<?php echo esc_url( home_url( '/nhs-prescriptions/' ) ); ?>">NHS Prescriptions</a>
          <a href="<?php echo esc_url( home_url( '/pharmacy-first/' ) ); ?>">Pharmacy First</a>
          <a href="<?php echo esc_url( home_url( '/meningitis-b-vaccine-nhs/' ) ); ?>">Meningitis B Vaccine</a>
        </div>
      </li>

      <!-- Locations accordion -->
      <li class="border-b border-stone-200">
        <div class="mob-dd-toggle flex justify-between items-center py-4 px-[22.5px] text-zinc-800 font-medium">
          <span>Locations</span>
          <svg class="mob-dd-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
        </div>
        <div class="mob-dd-sub">
          <?php foreach ( $branches as $b ) : ?>
          <a href="<?php echo esc_url( $b['url'] ); ?>"><?php echo esc_html( $b['data']['name'] ?? '' ); ?></a>
          <?php endforeach; ?>
        </div>
      </li>

      <!-- Destinations accordion -->
      <li class="border-b border-stone-200">
        <div class="mob-dd-toggle flex justify-between items-center py-4 px-[22.5px] text-zinc-800 font-medium">
          <span>Destinations</span>
          <svg class="mob-dd-arrow" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
        </div>
        <div class="mob-dd-sub">
          <?php foreach ( $destinations as $d ) : ?>
          <a href="<?php echo esc_url( $d['url'] ); ?>" style="display:flex;align-items:center;gap:8px;">
            <img src="https://flagcdn.com/w20/<?php echo esc_attr( $d['flag'] ); ?>.png" alt="<?php echo esc_attr( $d['name'] ); ?>" style="width:20px;height:14px;border-radius:2px;" />
            <?php echo esc_html( $d['name'] ); ?>
          </a>
          <?php endforeach; ?>
        </div>
      </li>

      <!-- Flat links -->
      <li class="border-b border-stone-200"><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="block py-4 px-[22.5px] text-zinc-800 font-medium hover:text-blue-700">Pricing</a></li>
      <li class="border-b border-stone-200"><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>" class="block py-4 px-[22.5px] text-zinc-800 font-medium hover:text-blue-700">FAQs</a></li>
      <li class="border-b border-stone-200"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="block py-4 px-[22.5px] text-zinc-800 font-medium hover:text-blue-700">Blog</a></li>
      <li class="border-b border-stone-200"><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="block py-4 px-[22.5px] text-zinc-800 font-medium hover:text-blue-700">About Us</a></li>
      <li class="border-b border-stone-200"><a href="<?php echo esc_url( home_url( '/book-appointment/' ) ); ?>" class="block py-4 px-[22.5px] text-zinc-800 font-medium hover:text-blue-700">Contact Us</a></li>

      <!-- CTAs -->
      <li class="px-[22.5px] py-4 flex flex-col gap-3">
        <button type="button" data-vf-open aria-label="Speak to our AI agent" class="inline-flex items-center justify-center gap-2 bg-purple-600 hover:bg-purple-700 text-white text-[15px] font-medium px-5 py-3.5 rounded-full transition-colors">
          <span class="relative flex items-center justify-center w-4 h-4 flex-shrink-0">
            <span class="absolute inset-0 rounded-full bg-white/40 animate-ping"></span>
            <svg xmlns="http://www.w3.org/2000/svg" class="relative w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
          </span>
          Speak to our AI agent
        </button>
        <a href="<?php echo esc_url( sp_booking_url() ); ?>" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-3 rounded-full transition-colors">Book Appointment</a>
      </li>
    </ul>
  </div>
</header>

<script>
(function() {
  // Mobile drawer
  var btn    = document.getElementById('mob-menu-btn');
  var drawer = document.getElementById('mob-drawer');
  if ( btn && drawer ) {
    btn.addEventListener('click', function() {
      var isOpen = drawer.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  // Mobile accordion toggles
  document.querySelectorAll('.mob-dd-toggle').forEach(function(t) {
    t.addEventListener('click', function() {
      this.classList.toggle('active');
      var sub = this.nextElementSibling;
      if ( sub ) sub.classList.toggle('open');
    });
  });
})();
</script>
