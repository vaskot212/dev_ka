<!-- <link href="<?php //echo INSTALL_URL; ?>application/web/admin/css/icons.min.css" rel="stylesheet" type="text/css">
 <link href="<?php //echo INSTALL_URL; ?>application/web/bootstrap/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet" type="text/css"> -->
<!--<link href="<?php //echo INSTALL_URL; ?>application/web/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"> -->

    <!-- NEW CSS Files -->
     <!-- <link href="<?php //echo INSTALL_URL; ?>application/web/css/new/bootstrap.min.css" rel="stylesheet" type="text/css" id="bootstrap"> -->
    <!-- <link href="<?php //echo INSTALL_URL; ?>application/web/css/new/mdb.min.css" rel="stylesheet" type="text/css" id="mdb">
    <link href="<?php// echo INSTALL_URL; ?>application/web/css/new/plugins.css" rel="stylesheet" type="text/css">
    <link href="<?php// echo INSTALL_URL; ?>application/web/css/new/style.css" rel="stylesheet" type="text/css">
    <link href="<?php// echo INSTALL_URL; ?>application/web/css/new/coloring.css" rel="stylesheet" type="text/css"> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <!-- color scheme -->
    <!-- <link id="colors" href="<?php // echo INSTALL_URL; ?>application/web/css/new/colors/scheme-01.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script> -->
    <!-- custom CSS File -->
        <!-- <link href="<?php //echo INSTALL_URL; ?>application/web/css/new/new-custom.css" rel="stylesheet" type="text/css"> -->
<?php
$cssPath = INSTALL_PATH . 'application/web/css/style.css';
$cssVer  = file_exists($cssPath) ? filemtime($cssPath) : '1.0.0';
?>
<link rel="stylesheet"
      href="<?= INSTALL_URL ?>application/web/css/style.css?v=<?= $cssVer ?>">
    <!-- end NEW CSS Files -->

<?php
foreach ($this->controller->css as $css) {
    echo '<link type="text/css" rel="stylesheet" href="' . (isset($css['remote']) && $css['remote'] ? NULL : INSTALL_URL) . $css['path'] . $css['file'] . '" />';
}
$lang = (!empty($tpl['select_language']['short_lang'])) ? $tpl['select_language']['short_lang'] : 'en';
switch ($_REQUEST['action']) {

    case 'reservation':
	    $url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'reservation.html';
        ?>
     <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
	    <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/reservation.html' : INSTALL_URL . 'reservation.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
		<meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        if (!empty($_REQUEST['subimt_search'])) {
            ?>
            <meta name="robots" content="noindex">
            <?php
        }
        break;
    case 'about_us':
		$url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'about-us.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/about-us.html' : INSTALL_URL . 'about-us.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    case 'car_fleet':
    	$url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'car-fleet.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/car-fleet.html' : INSTALL_URL . 'car-fleet.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    case 'rental_policy':
	    $url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'rental-policy.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/rental-policy.html' : INSTALL_URL . 'rental-policy.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    case 'privacy_policy':
	    $url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'privacy-policy.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/privacy-policy.html' : INSTALL_URL . 'privacy-policy.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    case 'faqs':
	    $url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'faqs.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/faqs.html' : INSTALL_URL . 'faqs.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    case 'site_map':
	    $url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'site-map.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/site-map.html' : INSTALL_URL . 'site-map.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    case 'contact_us':
	    $url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url . 'contact-us.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/contact-us.html' : INSTALL_URL . 'contact-us.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;

		        case 'carmodelpage':

        // SLUG του μοντέλου από το URL: /en/car/kia-picanto.html → kia-picanto
        $slug = isset($_GET['slug']) ? $_GET['slug'] : '';
        $full_url = '';

        if (!empty($slug)) {

            // Canonical για την τρέχουσα γλώσσα
            if (!empty($tpl['select_language']['short_lang'])) {
                $full_url = INSTALL_URL . $tpl['select_language']['short_lang'] . '/car/' . $slug . '.html';
            } else {
                $full_url = INSTALL_URL . 'car/' . $slug . '.html';
            }
            ?>
            <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
            <?php

            // Alternate URLs για τις υπόλοιπες γλώσσες
            foreach ($tpl['languages'] as $key => $value) {
                if ($value['id'] != $tpl['select_language']['id']) {

                    if (!empty($value['short_lang'])) {
                        $alt_url = INSTALL_URL . $value['short_lang'] . '/car/' . $slug . '.html';
                    } else {
                        $alt_url = INSTALL_URL . 'car/' . $slug . '.html';
                    }
                    ?>
                    <link rel="alternate"
                          href="<?php echo $alt_url; ?>"
                          hreflang="<?php echo (!empty($value['short_lang']) ? $value['short_lang'] : 'en'); ?>" />
                    <?php
                }
            }
        }

        // ===== META TITLE / DESCRIPTION από i18n του car =====
        $pageTitle = 'Car model';
        $pageDesc  = '';

        if (!empty($tpl['car'])) {
            $langId = $tpl['select_language']['id'];
            $car    = $tpl['car'];

            // Fallback make / model (πρώτα i18n, μετά base)
            $makeBase  = isset($car['make'])  ? $car['make']  : '';
            $modelBase = isset($car['model']) ? $car['model'] : '';

            $makeI18n  = !empty($car['i18n'][$langId]['make'])
                ? $car['i18n'][$langId]['make']
                : $makeBase;

            $modelI18n = !empty($car['i18n'][$langId]['model'])
                ? $car['i18n'][$langId]['model']
                : $modelBase;

            $fallbackTitle = trim($makeI18n . ' ' . $modelI18n);

            // META TITLE:
            // 1) meta_title (i18n)
            // 2) αλλιώς make + model
            if (!empty($car['i18n'][$langId]['meta_title'])) {
                $pageTitle = $car['i18n'][$langId]['meta_title'];
            } else {
                $pageTitle = $fallbackTitle;
            }

            // META DESCRIPTION:
            // 1) meta_description (i18n)
            // 2) modelpage_desc (i18n)
            // 3) description (i18n)
            if (!empty($car['i18n'][$langId]['meta_description'])) {
                $pageDesc = $car['i18n'][$langId]['meta_description'];
            } elseif (!empty($car['i18n'][$langId]['modelpage_desc'])) {
                $pageDesc = $car['i18n'][$langId]['modelpage_desc'];
            } elseif (!empty($car['i18n'][$langId]['description'])) {
                $pageDesc = $car['i18n'][$langId]['description'];
            }
        }
        ?>
        <meta name="description" content="<?php echo htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8'); ?>">
        <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>" />
        <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php if (!empty($full_url)) : ?>
            <meta property="og:url" content="<?php echo htmlspecialchars($full_url, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php endif; ?>
        <meta property="og:type" content="website" />
        <?php
        break;


	    case 'regionlocationpage':

        // slug από URL: /el/region/enoikiash-aytokinhtoy-athina.html → enoikiash-aytokinhtoy-athina
        $slug = isset($_GET['slug']) ? $_GET['slug'] : '';
        $full_url = '';

        // region object από controller: $tpl['region']
        $region = isset($tpl['region']) ? $tpl['region'] : array();
        $langId = isset($tpl['select_language']['id']) ? (int)$tpl['select_language']['id'] : 0;

        // ==== CANONICAL + ALTERNATES ====
        if (!empty($slug)) {

            // canonical τρέχουσας γλώσσας
            if (!empty($tpl['select_language']['short_lang'])) {
                $full_url = INSTALL_URL . $tpl['select_language']['short_lang'] . '/region/' . $slug . '.html';
            } else {
                $full_url = INSTALL_URL . 'region/' . $slug . '.html';
            }
            ?>
            <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
            <?php

            // alternates για τις άλλες γλώσσες (ΠΡΟΣΟΧΗ: κάθε γλώσσα έχει δικό της slug_url_{id})
            foreach ($tpl['languages'] as $key => $value) {
                if ($value['id'] != $tpl['select_language']['id']) {

                    $altLangId = (int)$value['id'];
                    $altSlugCol = 'slug_url_' . $altLangId;
                    $altSlug = !empty($region[$altSlugCol]) ? $region[$altSlugCol] : '';

                    // αν δεν υπάρχει slug στη γλώσσα, το αφήνουμε να μην βγει alternate (σωστότερο από λάθος link)
                    if (empty($altSlug)) {
                        continue;
                    }

                    if (!empty($value['short_lang'])) {
                        $alt_url = INSTALL_URL . $value['short_lang'] . '/region/' . $altSlug . '.html';
                    } else {
                        $alt_url = INSTALL_URL . 'region/' . $altSlug . '.html';
                    }
                    ?>
                    <link rel="alternate"
                          href="<?php echo $alt_url; ?>"
                          hreflang="<?php echo (!empty($value['short_lang']) ? $value['short_lang'] : 'en'); ?>" />
                    <?php
                }
            }
        }

        // ==== META TITLE / DESCRIPTION (από i18n + fallback στα base columns) ====
        $pageTitle = 'Region';
        $pageDesc  = '';

        if (!empty($region)) {

            $titleBase = $region['title'] ?? '';
            $metaTitleBase = $region['meta_title'] ?? '';
            $metaDescBase  = $region['meta_description'] ?? '';

            $titleI18n = $region['i18n'][$langId]['title'] ?? $titleBase;
            $metaTitleI18n = $region['i18n'][$langId]['meta_title'] ?? $metaTitleBase;
            $metaDescI18n  = $region['i18n'][$langId]['meta_description'] ?? $metaDescBase;

            $pageTitle = !empty($metaTitleI18n) ? $metaTitleI18n : $titleI18n;
            $pageDesc  = $metaDescI18n;
        }
        ?>
        <meta name="description" content="<?php echo htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8'); ?>">
        <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>" />
        <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php if (!empty($full_url)) : ?>
            <meta property="og:url" content="<?php echo htmlspecialchars($full_url, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php endif; ?>
        <meta property="og:type" content="website" />
        <?php
        break;





    case 'location':
        $url = Util::friendlyURL($tpl['arr']['slug_url_' . $this->controller->tpl['select_language']['id']]);

        $full_url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' . $url . '.html' : INSTALL_URL . $url . '.html';
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $this->controller->tpl['select_language']['id']) {
                $url = Util::friendlyURL($tpl['arr']['slug_url_' . $value['id']]);

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/' . $url . '.html' : INSTALL_URL . $url . '.html';
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['arr']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['arr']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <meta property="og:title" content="<?php echo $tpl['arr']['i18n'][$tpl['select_language']['id']]['meta_title']; ?>" />
		<meta property="og:description" content="<?php echo $tpl['arr']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>" />
		<meta property="og:url" content="<?php echo INSTALL_URL . $url . '.html' ?>" />
		<meta property="og:type" content="website" />
		<meta property="og:image" content="" />
		<meta property="og:image:alt" content="Smart-carrental.com" />

		<?php
$faqJson = $tpl['arr']['i18n'][$tpl['select_language']['id']]['faq_jsonld'] ?? '';

if (!empty($faqJson)) {
    echo '<script type="application/ld+json">' . "\n";
    echo trim($faqJson);
    echo "\n</script>";
}
?>


		<?php
        if ($tpl['arr']['noindex'] == 'yes' && $tpl['arr']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['arr']['noindex'] == 'yes' && $tpl['arr']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['arr']['noindex'] == 'no' && $tpl['arr']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        }
        break;
    default :
	$url = (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
        $full_url = $url;
        ?>
        <link rel="canonical" href="<?php echo $full_url; ?>" hreflang="<?php echo $lang; ?>" />
        <?php
        foreach ($tpl['languages'] as $key => $value) {
            if ($value['id'] != $tpl['select_language']['id']) {

                $full_url = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/' : INSTALL_URL;
                ?>
                <link rel="alternate" href="<?php echo $full_url; ?>" hreflang="<?php echo (!empty($value['short_lang'])) ? $value['short_lang'] : 'en'; ?>"/>
                <?php
            }
        }
        ?>
        <meta name="description" content="<?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_description']; ?>">
        <title><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['meta_title']; ?></title>
        <?php
        if ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="noindex, nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'yes' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="noindex, follow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'yes') {
            ?>
            <meta name="robots" content="nofollow">
            <?php
        } elseif ($tpl['page']['noindex'] == 'no' && $tpl['page']['nofollow'] == 'no') {
            ?>
            <meta name="robots" content="index,follow">
            <?php
        }
        break;
}
?>
