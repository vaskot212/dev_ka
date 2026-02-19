<?php
/**
 * Saferento - New Optimized Header
 * includes: PHP Logic, Mega Menu Fix, Language Switcher
 */

// --- 1. PHP LOGIC & CONFIGURATION ---
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestPath = trim($requestPath, '/');
$urlSegments = $requestPath !== '' ? explode('/', $requestPath) : array();

// Λήψη διαθέσιμων γλωσσών
$langCodes = array();
if (!empty($tpl['languages'])) {
    foreach ($tpl['languages'] as $lng) {
        if (!empty($lng['short_lang'])) { $langCodes[] = trim($lng['short_lang']); }
    }
}

// Τρέχουσα γλώσσα
$currentLang   = isset($tpl['select_language']) ? $tpl['select_language'] : array();
$currentCode   = !empty($currentLang['short_lang']) ? $currentLang['short_lang'] : 'en';
$currentLangId = !empty($currentLang['id']) ? (int)$currentLang['id'] : 3; // Default English ID

// Προετοιμασία τοποθεσιών για το Menu
$allLocations = isset($tpl['location']) && is_array($tpl['location']) ? $tpl['location'] : array();
$locationsById = array();
foreach ($allLocations as $loc) {
    if (isset($loc['id'])) { $locationsById[(int)$loc['id']] = $loc; }
}

// IDs τοποθεσιών που θέλουμε στο Mega Menu (Airports & Cities)
$megaMenuIds = array(1, 2, 7, 8, 3, 9, 10, 29);

// --- 2. HELPER FUNCTIONS (Αν δεν υπάρχουν ήδη) ---
if (!function_exists('gz_location_data_by_id')) {
    function gz_location_data_by_id($id, $currentLangId, $currentCode, $locationsById) {
        $id = (int)$id;
        if (!isset($locationsById[$id])) return array('url' => '#', 'name' => '');

        $loc = $locationsById[$id];
        // Slug fallback: αν δεν υπάρχει στη γλώσσα μας, πάμε στα Αγγλικά (ID 3)
        $slugField = 'slug_url_' . (int)$currentLangId;
        $slug = !empty($loc[$slugField]) ? $loc[$slugField] : (!empty($loc['slug_url_3']) ? $loc['slug_url_3'] : '');
        $slug = Util::friendlyURL($slug);

        $prefix = (!empty($currentCode) && $currentCode !== 'el') ? $currentCode . '/' : '';
        $name = !empty($loc['i18n'][$currentLangId]['location']) ? $loc['i18n'][$currentLangId]['location'] : $loc['location'];

        return array(
            'url' => INSTALL_URL . $prefix . $slug . '.html',
            'name' => $name
        );
    }
}

if (!function_exists('gz_home_url')) {
    function gz_home_url($currentCode) {
        return (!empty($currentCode) && $currentCode !== 'el') ? INSTALL_URL . $currentCode . '/' : INSTALL_URL;
    }
}

if (!function_exists('gz_page_url')) {
    function gz_page_url($slug, $currentCode) {
        return (!empty($currentCode) && $currentCode !== 'el') ? INSTALL_URL . $currentCode . '/' . $slug : INSTALL_URL . $slug;
    }
}

// Υπολογισμός path χωρίς το language prefix για τον language switcher
$pathWithoutLang = '';
if (!empty($urlSegments)) {
    $first = $urlSegments[0] ?? '';
    $pathWithoutLang = in_array($first, $langCodes, true) ? implode('/', array_slice($urlSegments, 1)) : implode('/', $urlSegments);
}
?>

<nav class="w-full bg-white px-4 lg:px-[50px] py-4 flex justify-center items-center border-b border-gray-100 sticky top-0 z-[2]" style="z-index: 2;">
    <div class="w-full max-w-[1280px] flex justify-between items-center h-11">

        <a href="<?php echo gz_home_url($currentCode); ?>" class="flex items-center">
            <img src="<?php echo INSTALL_URL; ?>application/web/assets/images/logo.svg" alt="Saferento" class="h-8 lg:h-9 w-auto">
        </a>

        <div class="hidden lg:flex items-center gap-8">
            <a href="<?php echo gz_home_url($currentCode); ?>" class="text-[#142A41] font-medium hover:text-[#0F8B99] transition-colors"><?php echo __('home'); ?></a>
            <a href="<?php echo gz_page_url('car-fleet.html', $currentCode); ?>" class="text-[#142A41] font-medium hover:text-[#0F8B99] transition-colors"><?php echo __('car_fleet'); ?></a>

            <div class="relative group py-4">
                <button class="flex items-center gap-1 text-[#142A41] font-medium group-hover:text-[#0F8B99]">
                    <?php echo __('rental_locations'); ?>
                    <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="absolute left-1/2 -translate-x-1/2 top-full w-[650px] bg-white rounded-2xl shadow-2xl border border-gray-100 p-8 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-300 z-[10000]">
                    <div class="grid grid-cols-2 gap-x-10 gap-y-4">
                        <?php foreach ($megaMenuIds as $lid) {
                            $locData = gz_location_data_by_id($lid, $currentLangId, $currentCode, $locationsById);
                            if (empty($locData['name'])) continue; ?>
                            <a href="<?php echo $locData['url']; ?>" class="flex items-center gap-4 group/item p-2 rounded-xl hover:bg-gray-50">
                                <div class="w-10 h-10 bg-cyan-50 rounded-full flex items-center justify-center text-[#0F8B99] shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-width="1.5"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="1.5"/></svg>
                                </div>
                                <div>
                                    <p class="text-[#142A41] text-[14px] font-semibold group-hover/item:text-[#0F8B99] truncate"><?php echo htmlspecialchars($locData['name']); ?></p>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-wider">Rent a car</p>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <a href="<?php echo gz_page_url('contact-us.html', $currentCode); ?>" class="text-[#142A41] font-medium hover:text-[#0F8B99] transition-colors"><?php echo __('contact_us'); ?></a>
        </div>

        <div class="flex items-center gap-2 lg:gap-4">

            <a href="<?php echo $myBookingUrl; ?>" class="flex items-center gap-2.5 p-2 lg:p-1.5 lg:pr-3 rounded-full hover:bg-gray-50 transition-all group">
                <div class="p-2 bg-gray-50 rounded-full group-hover:bg-cyan-50 transition-colors">
                    <svg class="w-5 h-5 text-[#142A41] group-hover:text-[#0F8B99]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/>
                    </svg>
                </div>
                <span class="hidden lg:inline text-sm font-semibold text-gray-600 group-hover:text-[#0F8B99]">
                    My Booking<?php
                        // $translatedBooking = __('my_booking');
                        // echo ($translatedBooking !== 'my_booking' && !empty($translatedBooking)) ? $translatedBooking : 'My Booking';
                    ?>
                </span>
            </a>

            <div class="relative group">
                <button class="flex items-center gap-2 px-3 py-2 rounded-full border border-gray-200 hover:border-[#0F8B99] transition-all bg-white">
                    <img src="<?php echo INSTALL_URL; ?>application/web/assets/icons/globe.svg" alt="Saferento" class="w-5 h-5">

                    <span class="text-[#142A41] font-bold text-xs uppercase"><?php echo $currentCode; ?></span>
                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="absolute right-0 top-full pt-3 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 z-[10000]">
                    <div class="w-44 bg-white rounded-xl shadow-2xl border border-gray-100 p-1.5">
                        <?php foreach ($tpl['languages'] as $lang):
                            $lCode = $lang['short_lang'];
                            $langUrl = !empty($pathWithoutLang) ? (($lCode !== 'el') ? INSTALL_URL . $lCode . '/' . $pathWithoutLang : INSTALL_URL . $pathWithoutLang) : gz_home_url($lCode); ?>
                            <a href="<?php echo $langUrl; ?>" class="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50 rounded-lg group/lang <?php echo ($currentCode == $lCode) ? 'bg-cyan-50/30' : ''; ?>">
                                <span class="text-[13px] font-semibold <?php echo ($currentCode == $lCode) ? 'text-[#0F8B99]' : 'text-[#142A41]'; ?>"><?php echo htmlspecialchars($lang['language']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- <button id="burger-btn" class="lg:hidden p-2 text-[#142A41]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round"/></svg>
            </button> -->
                <button id="burger-btn" class="lg:hidden flex items-center justify-center p-2 text-[#142A41]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
        </div>
    </div>
</nav>

<!-- mobile menu -->
<div id="mobile-menu" class="fixed inset-0 bg-[#142A41]/50 backdrop-blur-sm z-[10000] hidden" style="z-index: 3;">
    <div class="absolute right-0 top-0 h-full w-[85%] max-w-[400px] bg-white p-8 shadow-2xl overflow-y-auto flex flex-col">

        <div class="flex justify-between items-center mb-10">
            <img src="<?php echo INSTALL_URL; ?>application/web/assets/images/logo.svg" alt="Logo" class="h-8">
            <button id="close-menu" class="text-[#142A41] p-2">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav class="space-y-6 flex-grow">
            <a href="<?php echo gz_home_url($currentCode); ?>" class="block text-xl font-semibold text-[#142A41]"><?php echo __('home'); ?></a>
            <a href="<?php echo gz_page_url('car-fleet.html', $currentCode); ?>" class="block text-xl font-semibold text-[#142A41]"><?php echo __('car_fleet'); ?></a>

            <details class="group">
                <summary class="list-none flex justify-between items-center text-xl font-semibold text-[#142A41] cursor-pointer">
                    <?php echo __('rental_locations'); ?>
                    <svg class="w-5 h-5 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2"/></svg>
                </summary>
                <div class="grid grid-cols-1 gap-3 pt-4 pl-4">
                    <?php foreach ($megaMenuIds as $lid) {
                        $locData = gz_location_data_by_id($lid, $currentLangId, $currentCode, $locationsById);
                        if (empty($locData['name'])) continue; ?>
                        <a href="<?php echo $locData['url']; ?>" class="text-gray-600 font-medium italic underline decoration-gray-100 underline-offset-4"><?php echo htmlspecialchars($locData['name']); ?></a>
                    <?php } ?>
                </div>
            </details>

            <a href="<?php echo gz_page_url('contact-us.html', $currentCode); ?>" class="block text-xl font-semibold text-[#142A41]"><?php echo __('contact_us'); ?></a>
        </nav>

        <div class="mt-auto pt-8">
            <a href="<?php echo $myBookingUrl; ?>" class="flex items-center justify-center gap-2 bg-[#0F8B99] text-white py-4 rounded-xl font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/></svg>
                <?php echo (__('my_booking') !== 'my_booking') ? __('my_booking') : 'My Booking'; ?>
            </a>
        </div>
    </div>
</div>
<!-- // mobile menu -->

</nav>



<script>
document.addEventListener('DOMContentLoaded', function() {
    const burgerBtn = document.getElementById('burger-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeMenu = document.getElementById('close-menu');

    if(burgerBtn && mobileMenu && closeMenu) {
        // open
        burgerBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });

        // close
        closeMenu.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            document.body.style.overflow = '';
        });

        // Close on backdrop click
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu) {
                mobileMenu.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    }
});
</script>
<style>
/* Tailwind mega menu */
.group:hover .group-hover\:visible {
    visibility: visible !important;
}
.group:hover .group-hover\:opacity-100 {
    opacity: 1 !important;
}
</style>
<div id="local-id" style="display: none;"><?php echo $currentLangId; ?></div>