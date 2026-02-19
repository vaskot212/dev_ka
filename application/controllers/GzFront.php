<?php

error_reporting(E_ERROR | E_PARSE);

require_once CONTROLLERS_PATH . 'App.php';

class GzFront extends App 
{

    var $layout = 'front';

    // var $default_captcha = 'GzCaptcha';
    public function __construct() {
        GzObject::loadFiles('Model', array('Region'));
        $RegionModel = new RegionModel();

        $opts = array();

       $this->tpl['regions'] = $RegionModel->getI18nAll($opts);
       
    }

    function beforeFilter() {

	if (isset($_GET['action']) && in_array($_GET['action'], array('carmodelpage','regionlocationpage'), true)) {
    return;
}


	GzObject::loadFiles('Model', array('Location', 'Option', 'Languages'));
	$LanguagesModel = new LanguagesModel();
	$OptionModel    = new OptionModel();
	$LocationModel  = new LocationModel();

	$this->option_arr               = $OptionModel->getAllPairValues();
	$this->tpl['option_arr']        = $OptionModel->getAllPairs();
	$this->tpl['option_arr_values'] = $this->option_arr;

	date_default_timezone_set($this->tpl['option_arr_values']['timezone']);

	$this->tpl['js_format']  = Util::getJsDateFormta($this->tpl['option_arr_values']['date_format']);
	$this->tpl['iso_format'] = Util::getISODateFormta($this->tpl['option_arr_values']['date_format']);

	$default_language = $LanguagesModel->getAll(array('isdefault' => 1), 'order');
	$select_language  = $this->getLanguage();
		
	// Header/Nav basics (single source of truth)
	$this->tpl['nav_lang_code']   = (string)($this->tpl['select_language']['short_lang'] ?? 'en');
	$this->tpl['nav_lang_prefix'] = (!empty($this->tpl['nav_lang_code']) && $this->tpl['nav_lang_code'] !== 'en')
    ? $this->tpl['nav_lang_code'] . '/'
    : '';
	$this->tpl['nav_base_url']    = INSTALL_URL . $this->tpl['nav_lang_prefix'];

	

	$language = $LanguagesModel->getAll(array('id' => $select_language['id']), 'order');

	$this->tpl['languages'] = $LanguagesModel->getAll(array(), 'order');

	if (empty($language)) {
		$this->setLanguage($default_language[0]);
	}

	$this->tpl['default_language'] = $default_language[0];

	$uri     = $_SERVER["REQUEST_URI"];
	$uri_arr = explode('/', $uri);
	$short   = $uri_arr[1];

	// -------- ΝΕΟ BLOCK: local μπορεί να είναι id (π.χ. 6) ή short_lang (π.χ. fr) --------
	$localParam = null;

	if (!empty($_POST['local'])) {
		$localParam = $_POST['local'];
	} elseif (!empty($_GET['local'])) {
		$localParam = $_GET['local'];
	}

	if ($localParam !== null) {

		$crit = array();

		// αν είναι αριθμητικό => το θεωρούμε id
		if (ctype_digit((string) $localParam)) {
			$crit['id'] = (int) $localParam;
		} else {
			// αλλιώς το θεωρούμε short_lang (fr, de, it κτλ.)
			$crit['short_lang'] = $localParam;
		}

		$langRows = $LanguagesModel->getAll($crit, 'order');

		if (!empty($langRows[0])) {
			$this->setLanguage($langRows[0]);
			$this->tpl['select_language'] = $this->getLanguage();
		} else {
			$this->setLanguage($this->tpl['default_language']);
			$this->tpl['select_language'] = $this->getLanguage();
		}

	} elseif (!empty($short)) {

		$default_language = $LanguagesModel->getAll(array('short_lang' => $short), 'order');

		if (!empty($default_language[0])) {
			$this->setLanguage($default_language[0]);
			$this->tpl['select_language'] = $this->getLanguage();
		} else {
			$this->setLanguage($this->tpl['default_language']);
			$this->tpl['select_language'] = $this->getLanguage();
		}

	} else {

		if (!$this->getLanguage() || !is_array($this->getLanguage())) {
			$this->setLanguage($this->tpl['default_language']);
		}
		$this->tpl['select_language'] = $this->getLanguage();
	}
	// -------- ΤΕΛΟΣ ΝΕΟΥ BLOCK --------

        $regionId = $this->resolveRegionId();

        $this->tpl['region_id'] = $regionId;

        $this->tpl['location'] = $LocationModel->getI18nAll(
            ['region_id' => $regionId],
            'sort_by'
        );


	$this->tpl['option_arr_values']['car_search_url']   = $this->tpl['select_language']['car_search_url'];
	$this->tpl['option_arr_values']['car_listing_url']  = $this->tpl['select_language']['car_listing_url'];
	$this->tpl['option_arr_values']['car_booking_url']  = $this->tpl['select_language']['car_booking_url'];

	if (empty($this->tpl['select_language']['car_checkout_url'])) {
		$default_language = $LanguagesModel->getAll(array('isdefault' => 1), 'order');
		$this->tpl['select_language']['car_checkout_url'] = $default_language[0]['car_checkout_url'];
	}

	$this->tpl['option_arr_values']['car_checkout_url'] = $this->tpl['select_language']['car_checkout_url'];
}


    /**
     * (non-PHPdoc)
     * @see core/framework/Controller::beforeRender()
     */
    function beforeRender() {
        // $this->css[] = array('file' => 'admin/gzstyling/font-awesome.min.css', 'path' => CSS_PATH);

        if ($_REQUEST['action'] == 'index_booking') {
            // $this->css[] = array('file' => 'front/jquery-ui.css', 'path' => CSS_PATH);
        } else {
           // $this->css[] = array('file' => 'front/jquery-ui.css', 'path' => CSS_PATH);
           // $this->css[] = array('file' => 'front/style.css', 'path' => CSS_PATH);
        }

        // $this->css[] = array('file' => 'front/custom.css', 'path' => CSS_PATH);

        $this->js[] = array('file' => 'application/web/plugins/jquery-3.7.0.min.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/bootstrap/dist/js/popper.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/bootstrap/dist/js/bootstrap.bundle.min.js', 'path' => '');

        $this->js[] = array('file' => 'main.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'load.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'jquery-ui.js', 'path' => LIBS_PATH);
        $this->js[] = array('file' => 'jquery/jquery-validation-1.13.0/dist/jquery.validate.min.js', 'path' => LIBS_PATH);
    }

    /**
 * Single source of truth for region
 * Priority:
 * 1. POST region_id (tabs / ajax)
 * 2. Session remembered
 * 3. Page locked region (location page)
 * 4. Explicit fallback (Crete)
 */
protected function resolveRegionId(array $opts = [])
{
    // 1️⃣ POST (tabs / ajax / submit)
    if (!empty($_POST['region_id'])) {
        return (int) $_POST['region_id'];
    }

    // 2️⃣ remembered search
    if (!empty($_SESSION['front_remember']['region_id'])) {
        return (int) $_SESSION['front_remember']['region_id'];
    }

    // 3️⃣ locked from page (location.php / region page)
    if (!empty($this->tpl['region_locked'])) {
        return (int) $this->tpl['region_locked'];
    }

    if (!empty($this->tpl['region_id'])) {
        return (int) $this->tpl['region_id'];
    }

    // 4️⃣ explicit default
    return $opts['default'] ?? 2; // 🔥 Crete
}

private function mapGroupToTypeIds($gid) {
    static $MAP = [
        '0' => [],
        '1' => [2,3,4,5,6,18,62,82,23,52,115,116,117,118,119,120,121,122,123,124,125,126],
        '2' => [7,8,9,10,106,111,110,60,11,12,13,51,19,20,57,79,127,128,129,130,131,132,133,134,135,136,137,207],
        '3' => [14,15,53,80,54,55,72,73,16,17,56,61,49,21,83,81,74,75,76,22,91,77,96,99,139,141,142,143,144,145,146,147,148,149,150,151,153,154,155,156],
        '4' => [54,73,24,58,84,26,27,28,59,29,30,85,63,92,70,71,81,86,93,94,87,95,113,114,140,152,157,158,159,160,161,162,163,179,180,181,182,183,184,185,186,187,188,189,190],
        '5' => [88,33,34,64,89,97,100,194,195,196,197,198,199],
        '6' => [65,66,107,36,37,38,39,40,42,44,45,46,67,47,68,69,48,90,98,164,165,166,167,168,169,170,171,172,173,174,175,176,177,178,191,192,193],
        '7' => [77,70,103,96,101,109,108,104,102,71,200,201,202,203,204,205,206],
    ];
    $gid = (string)$gid;
    return $MAP[$gid] ?? [];
}

    function log($content, $filename = null) {
        if (TEST_MODE) {
            $filename = is_null($filename) ? 'payment.log' : $filename;
            @file_put_contents($filename, $content . "\n", FILE_APPEND | FILE_TEXT);
        }
    }

    function load() {
        $this->layout = 'empty';
    }

    function load_search() {
        $this->layout = 'empty';
    }

    function load_booking() {
        $this->layout = 'empty';
    }

    function load_checkout() {
        $this->layout = 'empty';
    }

    function index_search() {
        header("content-type: application/javascript");

        GzObject::loadFiles('Model', array('Location'));
        $LocationModel = new LocationModel();
        $opts = array();


        $this->home();

        $this->isAjax = false;
    }

    function index_booking() {
        header("content-type: application/javascript");

        $_POST = $_GET;

        $this->booking_form();

        $_SESSION['create_booking'] = 1;

        $this->isAjax = false;
    }

    function index_checkout() {
        header("content-type: application/javascript");

$_POST = $_GET;

        $this->checkout();

        $this->isAjax = false;
    }

function index()
{
    GzObject::loadFiles(
        'Model',
        array('Location', 'HomePage', 'Reviews', 'Car', 'CarGallery', 'Type', 'CarPrice', 'CarLocation')
    );

    $LocationModel    = new LocationModel();
    $HomePageModel    = new HomePageModel();
    $ReviewsModel     = new ReviewsModel();
    $CarModel         = new CarModel();
    $CarGalleryModel  = new CarGalleryModel();
    $TypeModel        = new TypeModel();
    $CarPriceModel    = new CarPriceModel();
    $CarLocationModel = new CarLocationModel();

    // ✅ ΟΛΑ τα locations (όλα τα regions) για type-search
    $this->tpl['location'] = $LocationModel->getI18nAll([], 'sort_by');

    // ❌ ΜΗΝ υπάρχει region_id στην αρχική
    unset($this->tpl['region_id'], $this->tpl['region_locked']);

    // Homepage content
    $this->tpl['page']    = $HomePageModel->getI18n(1);
    $this->tpl['reviews'] = $ReviewsModel->getI18n(1);
	
	
	// Top destinations: μόνο airports, με σειρά sort_by
	$this->tpl['top_destinations'] = $LocationModel->getI18nAll(
    array('location_type' => 'airport'),
    'sort_by'
	);


    // ❌ ΠΑΛΙΟ slider offers: δεν χρειάζεται
    $this->tpl['random_offers'] = array();

    // ==========================
    // Popular Cars (HOME)
    // ==========================
    require_once APP_PATH . 'helpers/GzFileCache.php';

    $langId = (int)($this->tpl['select_language']['id'] ?? 1);

    // allowed TYPES (categories)
    $allowedTypeIds = array(
        44,45,46,47,48,49,50,51,53,54,55,56,57,58,60,61,63,65,66,67,68,69,70,71,73,74,76
    );

    $typesHash = md5(implode(',', $allowedTypeIds));
    $cacheKey  = 'popular_cars_v7_' . date('Ymd') . '_lang' . $langId . '_t' . $typesHash;

    $self = $this;

    $this->tpl['popular_cars'] = GzFileCache::remember($cacheKey, 86400, function () use (
        $self,
        $LocationModel,
        $CarModel,
        $CarGalleryModel,
        $TypeModel,
        $CarPriceModel,
        $CarLocationModel,
        $allowedTypeIds,
        $langId
    ) {

        // ✅ ONLY airport/port locations for this section
        $allLocsAll = $LocationModel->getI18nAll([], 'sort_by');
        if (!is_array($allLocsAll) || empty($allLocsAll)) return array();

        $allLocs = array();
        foreach ($allLocsAll as $l) {
            $t = (string)($l['location_type'] ?? '');
            if ($t === 'airport' || $t === 'port') $allLocs[] = $l;
        }
        if (empty($allLocs)) return array();

        // ✅ preload ALL cars once
        $allCarsRows = $CarModel->getAll(array());
        if (!is_array($allCarsRows) || empty($allCarsRows)) return array();

        // index cars by id
        $carsById = array();
        foreach ($allCarsRows as $c) {
            $cid = (int)($c['id'] ?? 0);
            if ($cid > 0) $carsById[$cid] = $c;
        }
        if (empty($carsById)) return array();

        // allowed types set
        $allowedTypesSet = array();
        foreach ($allowedTypeIds as $tid) $allowedTypesSet[(int)$tid] = 1;

        // group locations by region_id (still keeps diversity, but ONLY airport/port)
        $byRegion = array();
        foreach ($allLocs as $l) {
            $rid = (int)($l['region_id'] ?? 0);
            if ($rid <= 0) continue;
            if (!isset($byRegion[$rid])) $byRegion[$rid] = array();
            $byRegion[$rid][] = $l;
        }

        $selected = array();
        $usedLoc  = array();

        // 1) 1 per region: prefer airport else port
        foreach ($byRegion as $rid => $list) {
            $airports = array();
            $ports    = array();

            foreach ($list as $l) {
                $t = (string)($l['location_type'] ?? '');
                if ($t === 'airport') $airports[] = $l;
                elseif ($t === 'port') $ports[] = $l;
            }

            $pick = null;
            if (!empty($airports)) {
                shuffle($airports);
                $pick = $airports[0];
            } elseif (!empty($ports)) {
                shuffle($ports);
                $pick = $ports[0];
            }

            if (!$pick) continue;

            $pid = (int)($pick['id'] ?? 0);
            if ($pid > 0 && empty($usedLoc[$pid])) {
                $selected[]    = $pick;
                $usedLoc[$pid] = 1;
            }
        }

        // helper add more by type
        $addMore = function ($type) use ($allLocs, &$selected, &$usedLoc) {
            $pool = array();
            foreach ($allLocs as $l) {
                if ((string)($l['location_type'] ?? '') !== $type) continue;
                $id = (int)($l['id'] ?? 0);
                if ($id <= 0 || !empty($usedLoc[$id])) continue;
                $pool[] = $l;
            }
            shuffle($pool);
            foreach ($pool as $l) {
                if (count($selected) >= 8) break;
                $id = (int)$l['id'];
                $selected[]    = $l;
                $usedLoc[$id]  = 1;
            }
        };

        // 2) fill to 8 (airport then port)
        if (count($selected) < 8) $addMore('airport');
        if (count($selected) < 8) $addMore('port');

        if (empty($selected)) return array();

        // ==========================
        // helpers
        // ==========================

        // NEXT PERIOD per scope: location > region > global
        // IMPORTANT: prices table car_id == type_id (defacto)
        $getNextStartForScope = function ($locationId, $regionId) use ($CarPriceModel, $allowedTypeIds) {
            $now = time();
            $typeList = implode('","', array_map('intval', $allowedTypeIds));

            $scopes = array(
                array('location_id' => (int)$locationId, 'region_id' => null),
                array('location_id' => null,             'region_id' => (int)$regionId),
                array('location_id' => null,             'region_id' => null),
            );

            foreach ($scopes as $s) {
                $opts = array();

                $opts['car_id IN ("' . $typeList . '")'] = array();
                $opts['from_date > ' . (int)$now]        = array();

                if ($s['location_id'] !== null) $opts['location_id = ' . (int)$s['location_id']] = array();
                else $opts['location_id IS NULL'] = array();

                if ($s['region_id'] !== null) $opts['region_id = ' . (int)$s['region_id']] = array();
                else $opts['region_id IS NULL'] = array();

                $rows = $CarPriceModel->getAll($opts);
                if (empty($rows) || !is_array($rows)) continue;

                $min = 0;
                foreach ($rows as $r) {
                    $fd = (int)($r['from_date'] ?? 0);
                    if ($fd > 0 && ($min === 0 || $fd < $min)) $min = $fd;
                }

                if ($min > 0) return $min;
            }

            return (int)strtotime('+7 days', time());
        };

        // image
        $getCarImageUrl = function ($carId) use ($CarGalleryModel) {
            $images = $CarGalleryModel->getAll(array('car_id' => (int)$carId));

            $imageUrl = '';
            if (!empty($images[0])) {
                $imgRow = $images[0];
                $file = '';
                $sub  = '';

                if (!empty($imgRow['medium'])) {
                    $file = $imgRow['medium'];
                    $sub  = 'medium/';
                } elseif (!empty($imgRow['thumb'])) {
                    $file = $imgRow['thumb'];
                    $sub  = 'thumb/';
                } elseif (!empty($imgRow['preview'])) {
                    $file = $imgRow['preview'];
                    $sub  = 'preview/';
                }

                if (!empty($file)) {
                    $imageUrl = INSTALL_URL . UPLOAD_PATH . 'cars/' . $sub . $file;
                }
            }

            if (empty($imageUrl)) {
                $imageUrl = INSTALL_URL . 'application/web/img/no-image.png';
            }

            return $imageUrl;
        };

        // type label
        $getTypeLabel = function ($typeId) use ($TypeModel, $langId) {
            $types = $TypeModel->getI18nAll(array('id = :id' => array(':id' => (int)$typeId)));
            if (empty($types[0])) return '';
            $t = $types[0];
            return $t['i18n'][$langId]['type'] ?? ($t['type'] ?? '');
        };

        // assigned-only + unique-type picker
        $pickAssignedCarUniqueType = function ($locationId, &$usedType) use ($CarLocationModel, $carsById, $allowedTypesSet) {

            $locationId = (int)$locationId;

            $mapRows = $CarLocationModel->getAll(array(
                'location_id = :lid' => array(':lid' => $locationId)
            ));

            if (!is_array($mapRows) || empty($mapRows)) return array(null, 0);

            $candidateCars = array();

            foreach ($mapRows as $r) {
                $cid = (int)($r['car_id'] ?? 0);
                if ($cid <= 0) continue;
                if (empty($carsById[$cid])) continue;

                $c = $carsById[$cid];
                $tid = (int)($c['type_id'] ?? 0);
                if ($tid <= 0) continue;
                if (empty($allowedTypesSet[$tid])) continue;
                if (!empty($usedType[$tid])) continue;

                $candidateCars[] = $c;
            }

            if (empty($candidateCars)) return array(null, 0);

            shuffle($candidateCars);
            $picked = $candidateCars[0];
            $pickedTypeId = (int)($picked['type_id'] ?? 0);

            if ($pickedTypeId <= 0) return array(null, 0);

            return array($picked, $pickedTypeId);
        };

        // ==========================
        // build cards
        // ==========================
        $cards      = array();
        $usedType   = array();
        $cardLocIds = array();

        // helper: compute 7d price using TYPE pricing (type_id is mandatory)
        $calc7d = function ($locationId, $regionId, $carRow, $typeId) use ($self, $getNextStartForScope) {

            $locationId = (int)$locationId;
            $regionId   = (int)$regionId;
            $carId      = (int)($carRow['id'] ?? 0);
            $typeId     = (int)$typeId;

            if ($locationId <= 0 || $regionId <= 0 || $carId <= 0 || $typeId <= 0) {
                return array(0, 0, 0);
            }

            // ✅ FIXED dates (UTC): 01/04/2026 10:00 -> 08/04/2026 10:00
$start_date = gmmktime(10, 0, 0, 4, 1, 2026);
$end_date   = gmmktime(10, 0, 0, 4, 8, 2026);

// Keep same loop structure (single try)
$tries = array(array($start_date, $end_date));

foreach ($tries as $pair) {
    $start_date = (int)$pair[0];
    $end_date   = (int)$pair[1];


                // Skip hidden cars
                if (!empty($carRow['date_hide_car']) && !empty($carRow['date_hide_car_to'])) {
                    if ((int)$start_date <= (int)$carRow['date_hide_car_to'] && (int)$end_date >= (int)$carRow['date_hide_car']) {
                        continue;
                    }
                }

                $params = array(
                    // keep car_id (model) for downstream logic if used
                    'car_id'                    => $carId,
                    // ✅ THIS is what pricing table uses
                    'type_id'                   => $typeId,

                    'start_date'                => (int)$start_date,
                    'end_date'                  => (int)$end_date,
                    'pickup_time'               => '10:00',
                    'return_time'               => '10:00',
                    'pickup_location'           => $locationId,
                    'return_location'           => $locationId,
                    'return_to_pickup_location' => 1,
                    'promo_code'                => '',
                    'age'                       => 30,
                );

                $priceData = $self->calclateBookingPrice($params);

                // support both ['total'] and ['price'] shapes
                $totalRaw = 0;
                if (is_array($priceData)) {
                    if (isset($priceData['total'])) $totalRaw = $priceData['total'];
                    elseif (isset($priceData['price'])) $totalRaw = $priceData['price'];
                }

                $total7d = (int)round((float)$totalRaw);
                if ($total7d > 0) {
                    $priceDay = (int)round($total7d / 7);
                    return array((int)$start_date, $priceDay, $total7d);
                }
            }

            return array(0, 0, 0);
        };

        foreach ($selected as $loc) {
            if (count($cards) >= 8) break;

            $locationId   = (int)($loc['id'] ?? 0);
            $regionId     = (int)($loc['region_id'] ?? 0);
            $locationName = (string)($loc['location'] ?? $loc['description'] ?? '');

            if ($locationId <= 0 || $regionId <= 0) continue;

            list($carRow, $pickedTypeId) = $pickAssignedCarUniqueType($locationId, $usedType);
            if (empty($carRow['id']) || $pickedTypeId <= 0) continue;

            list($start_date, $priceDay, $total7d) = $calc7d($locationId, $regionId, $carRow, $pickedTypeId);
            if ($total7d <= 0) continue;

            $carId = (int)$carRow['id'];

            $cards[] = array(
                'location_id'   => $locationId,
                'location_name' => $locationName,
                'region_id'     => $regionId,

                'type_id'       => $pickedTypeId,
                'type_label'    => $getTypeLabel($pickedTypeId),

                'car_model_id'  => $carId,
                'image'         => $getCarImageUrl($carId),

                'passengers'    => (int)($carRow['passengers'] ?? 0),
                'bags_small'    => (int)($carRow['bags'] ?? 0),
                'bags_large'    => (int)($carRow['bags_large'] ?? 0),
                'doors'         => (int)($carRow['doors'] ?? 0),

                'days'          => 7,
                'price_day'     => $priceDay,
                'total_7d'      => $total7d,

                // optional if you want to show the start date later
                // 'start_date' => (int)$start_date,
            );

            $usedType[$pickedTypeId] = 1;
            $cardLocIds[$locationId] = 1;
        }

        // PASS #2 fill to reach 8 (airport/port only; skip only locations that already became cards)
        if (count($cards) < 8) {

            $extraLocs = array();
            foreach ($allLocs as $l) {
                $lid = (int)($l['id'] ?? 0);
                $rid = (int)($l['region_id'] ?? 0);
                if ($lid <= 0 || $rid <= 0) continue;

                if (!empty($cardLocIds[$lid])) continue;

                $extraLocs[] = $l;
            }

            shuffle($extraLocs);

            foreach ($extraLocs as $loc) {
                if (count($cards) >= 8) break;

                $locationId   = (int)($loc['id'] ?? 0);
                $regionId     = (int)($loc['region_id'] ?? 0);
                $locationName = (string)($loc['location'] ?? $loc['description'] ?? '');

                if ($locationId <= 0 || $regionId <= 0) continue;

                list($carRow, $pickedTypeId) = $pickAssignedCarUniqueType($locationId, $usedType);
                if (empty($carRow['id']) || $pickedTypeId <= 0) continue;

                list($start_date, $priceDay, $total7d) = $calc7d($locationId, $regionId, $carRow, $pickedTypeId);
                if ($total7d <= 0) continue;

                $carId = (int)$carRow['id'];

                $cards[] = array(
                    'location_id'   => $locationId,
                    'location_name' => $locationName,
                    'region_id'     => $regionId,

                    'type_id'       => $pickedTypeId,
                    'type_label'    => $getTypeLabel($pickedTypeId),

                    'car_model_id'  => $carId,
                    'image'         => $getCarImageUrl($carId),

                    'passengers'    => (int)($carRow['passengers'] ?? 0),
                    'bags_small'    => (int)($carRow['bags'] ?? 0),
                    'bags_large'    => (int)($carRow['bags_large'] ?? 0),
                    'doors'         => (int)($carRow['doors'] ?? 0),

                    'days'          => 7,
                    'price_day'     => $priceDay,
                    'total_7d'      => $total7d,
                    // 'start_date' => (int)$start_date,
                );

                $usedType[$pickedTypeId] = 1;
                $cardLocIds[$locationId] = 1;
            }
        }

        return $cards;
    });
}









function home()
{
    $this->isAjax = true;

    GzObject::loadFiles('Model', array('Location'));
    $LocationModel = new LocationModel();

    /**
     * ❌ ΚΑΝΕΝΑ region εδώ
     * ❌ ΚΑΝΕΝΑ resolveRegionId
     * ❌ ΚΑΝΕΝΑ filter
     *
     * Η home() στην αρχική είναι region-agnostic
     */

    unset($this->tpl['region_id'], $this->tpl['region_locked']);

    // ✅ ΟΛΑ τα locations (όλα τα regions)
    $this->tpl['location'] = $LocationModel->getI18nAll([], 'sort_by');
}


public function getPickupLocations()
{
    // q
    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    if ($q === '') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([]);
        exit;
    }

    // local/lang (όπως το χειρίζεσαι ήδη)
    $local = isset($_GET['local']) ? $_GET['local'] : '';
    $langId = !empty($this->tpl['select_language']['id']) ? (int)$this->tpl['select_language']['id'] : 1;

    GzObject::loadFiles('Model', array('Location'));
    $LocationModel = new LocationModel();

    $allRegions = !empty($_GET['all_regions']) && $_GET['all_regions'] == '1';
	$rows = $LocationModel->searchPickupLocations($q, $langId, $allRegions);


    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows);
    exit;
}





    function getReturnLocationsCarListing() {
        $this->isAjax = true;

        $this->getReturnLocations();
    }

    function getReturnLocations() {
    $this->isAjax = true;

    GzObject::loadFiles('Model', array('OneWay', 'Location'));
    $OneWayModel  = new OneWayModel();
    $LocationModel = new LocationModel();

    $pickupId = (int)$_POST['pickup_location'];

    // 1️⃣ Παίρνουμε ΜΟΝΟ τα dropoff IDs
    $dropoffIds = $OneWayModel->getDropoffIdsByPickup($pickupId);

    // 2️⃣ Αν δεν υπάρχουν dropoff → τέλος
    if (empty($dropoffIds)) {
        $this->tpl['location'] = array();
        return;
    }

    // 3️⃣ Φτιάχνουμε ασφαλές IN
    $lid = array_map('intval', $dropoffIds);

    $opts = array();
    $opts["id IN ('" . implode("','", $lid) . "') AND 1 > :int"] = array(':int' => 0);

    // 4️⃣ Φέρνουμε locations με i18n ΜΙΑ ΦΟΡΑ
    $this->tpl['location'] = $LocationModel->getI18nAll($opts, 'sort_by');
}

	public function getReturnLocationsJson()
{
    $this->isAjax = true;

    GzObject::loadFiles('Model', array('OneWay'));
    $OneWayModel = new OneWayModel();

    $pickupId = isset($_POST['pickup_location']) ? (int)$_POST['pickup_location'] : 0;

    // 1) ids από one_way
    $dropoffIds = ($pickupId > 0) ? $OneWayModel->getDropoffIdsByPickup($pickupId) : array();
    $dropoffIds = array_values(array_unique(array_map('intval', (array)$dropoffIds)));

    // 2) Αν δεν υπάρχουν -> άδειο json
    if (empty($dropoffIds)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array());
        exit;
    }

    // 3) lang
    $langId = !empty($this->tpl['select_language']['id']) ? (int)$this->tpl['select_language']['id'] : 3;

    // 4) ασφαλές IN
    $placeholders = implode(',', array_fill(0, count($dropoffIds), '?'));

    // 5) query: name + region_name + location_type
    $sql = "
        SELECT
            l.id,
            out_i18n.value AS name,
            l.region_id,
            l.location_type,
            reg_i18n.value AS region_name
        FROM sm_gz_rental_car_locations l
        JOIN sm_gz_rental_car_i18n_field out_i18n
          ON out_i18n.in_id = l.id
         AND out_i18n.table_name = 'sm_gz_rental_car_locations'
         AND out_i18n.field_name = 'location'
         AND out_i18n.language_id = ?
        LEFT JOIN sm_gz_rental_car_i18n_field reg_i18n
          ON reg_i18n.in_id = l.region_id
         AND reg_i18n.table_name = 'sm_gz_rental_car_cars_region'
         AND reg_i18n.field_name = 'title'
         AND reg_i18n.language_id = ?
        WHERE l.id IN ($placeholders)
        ORDER BY
          CASE l.location_type
            WHEN 'airport' THEN 1
            WHEN 'port'    THEN 2
            WHEN 'hotel'   THEN 3
            ELSE 9
          END,
          out_i18n.value ASC
    ";

    $pdo = $OneWayModel->getPdo();
    $stmt = $pdo->prepare($sql);

    // params: langId, langId, ...ids
    $params = array_merge(array($langId, $langId), $dropoffIds);
    $stmt->execute($params);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($rows);
    exit;
}



  function getCars() {

   $this->isAjax = true;

    // ✅ STEP 1: ALWAYS derive region_id from pickup_location (override anything)
if (!empty($_POST['pickup_location'])) {
    $pickupLocationId = (int) $_POST['pickup_location'];

    // Προσοχή: το LocationModel θα φορτωθεί ξανά πιο κάτω έτσι κι αλλιώς, αλλά εδώ το θέλουμε νωρίς
    GzObject::loadFiles('Model', array('Location'));
    $LocationModel = new LocationModel();

    $baseRow = $LocationModel->get($pickupLocationId); // base row (has region_id)
    if (!empty($baseRow['region_id'])) {
        $_POST['region_id'] = (int) $baseRow['region_id'];
        error_log('Derived region_id from pickup_location=' . $pickupLocationId . ' => region_id=' . $_POST['region_id']);
    } else {
        error_log('WARN could not derive region_id from pickup_location=' . $pickupLocationId);
        unset($_POST['region_id']); // για να μη μείνει “λάθος” τιμή
    }
}

if (!empty($_POST['subimt_search'])) {
    $_SESSION['front_remember'] = $_POST;
    error_log('Remember saved: region_id=' . ($_SESSION['front_remember']['region_id'] ?? 'NULL'));
}

if (!empty($_POST['return_to_pickup_location']) && $_POST['return_to_pickup_location'] == 1) {
    $_POST['return_location'] = $_POST['pickup_location'];
    error_log('Return forced to pickup: return_location=' . ($_POST['return_location'] ?? 'NULL'));
}


    GzObject::loadFiles('Model', array('Attribute', 'OneWay', 'Type', 'Car', 'Location', 'CarGallery', 'CarPrice', 'Field', 'Option', 'CarLocation'));
    $LocationModel    = new LocationModel();
    $AttributeModel   = new AttributeModel();
    $TypeModel        = new TypeModel();
    $CarModel         = new CarModel();
    $CarGalleryModel  = new CarGalleryModel();
    $CarPriceModel    = new CarPriceModel();
    $OneWayModel      = new OneWayModel();
    $CarLocationModel = new CarLocationModel();
    $FieldModel       = new FieldModel();
    $OptionModel      = new OptionModel();

    $this->tpl['option_i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());

    $column = 'sort_by';

// pickup / return location rows
    $this->tpl['pickup_location'] = $LocationModel->getI18n($_POST['pickup_location'], $column);
    $this->tpl['return_location'] = $LocationModel->getI18n($_POST['return_location'], $column);

    error_log('Pickup location row exists=' . (!empty($this->tpl['pickup_location']) ? '1' : '0'));
    error_log('Return location row exists=' . (!empty($this->tpl['return_location']) ? '1' : '0'));

    // types allowed by age
    $opts = array();
    $opts['age_limit <= :age_limit'] = array(':age_limit' => $_POST['age']);
    $this->tpl['type'] = $TypeModel->getI18nAll($opts);
    error_log('TypeModel by age count=' . (is_array($this->tpl['type']) ? count($this->tpl['type']) : 0));

    // routes (oneway)
    $opts = array();
    $opts['pickup_id = :pickup_id'] = array(':pickup_id' => $_POST['pickup_location']);

    if ($_POST['return_to_pickup_location'] == 1) {
        $opts['dropoff_id = :dropoff_id'] = array(':dropoff_id' => $_POST['pickup_location']);
    } else {
        $opts['dropoff_id = :dropoff_id'] = array(':dropoff_id' => $_POST['return_location']);
    }

    $rutes = $OneWayModel->getAll($opts);

    error_log('Routes count=' . (is_array($rutes) ? count($rutes) : 'not_array'));
    error_log('Routes opts=' . json_encode($opts, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));

    $this->tpl['cars'] = array();
    $params = $_POST;

    // =========================
    // SAFE TIME PARSE (prevents mktime fatal)
    // =========================
    $pickup_time = explode(':', $_POST['pickup_time']);
    $return_time = explode(':', $_POST['return_time']);

    $ph = (int)($pickup_time[0] ?? 0);
    $pm = (int)($pickup_time[1] ?? 0);
    $rh = (int)($return_time[0] ?? 0);
    $rm = (int)($return_time[1] ?? 0);

    error_log('Parsed times: pickup=' . $ph . ':' . $pm . ' return=' . $rh . ':' . $rm);

    $sd = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
    $ed = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

    error_log('Dates sd=' . $sd . ' ed=' . $ed);

    $start_date = mktime($ph, $pm, 0, (int)date('n', $sd), (int)date('j', $sd), (int)date('Y', $sd));
    $end_date   = mktime($rh, $rm, 0, (int)date('n', $ed), (int)date('j', $ed), (int)date('Y', $ed));

    error_log('Dates start=' . $start_date . ' (' . date('c', $start_date) . ')');
    error_log('Dates end=' . $end_date . ' (' . date('c', $end_date) . ')');
    // =========================

    $res = Util::getHD($start_date, $end_date, $this->tpl['option_arr_values']);
    $hours = $res['h'];
    $days  = $res['d'];

    error_log('HD result: days=' . $days . ' hours=' . $hours);

    $this->tpl['days'] = $days;

    if ($start_date > $end_date) {
        error_log('SWAP dates triggered');

        $c = $start_date;
        $start_date = $end_date;
        $end_date = $c;

        $c = $_POST['pickup_time'];
        $_POST['pickup_time'] = $_POST['return_time'];
        $_POST['return_time'] = $c;

        $c = $_POST['pickup'];
        $_POST['pickup'] = $_POST['return'];
        $_POST['return'] = $c;

        error_log('After swap: pickup=' . $_POST['pickup'] . ' ' . $_POST['pickup_time'] . ' return=' . $_POST['return'] . ' ' . $_POST['return_time']);
    }

    $params['start_date'] = $start_date;
    $params['end_date']   = $end_date;

    $this->tpl['pickup_date_time'] = $start_date;
    $this->tpl['return_date_time'] = $end_date;

    if (!empty($rutes)) {

        $opts = array();

        // availability exclusion
        if ($this->tpl['option_arr_values']['available_cars'] == 2) {
            $ids = $this->getNotAvailabilityCarsIDs($params);
            error_log('NotAvailabilityCarsIDs count=' . (is_array($ids) ? count($ids) : 0));

            if (!empty($ids)) {
                $opts["id NOT IN ('" . implode("','", $ids) . "') AND 1>:int"] = array(':int' => 0);
            }
        } else {
            error_log('available_cars option != 2 (skip not-availability filter)');
        }

        // filter group/type mapping
        if (!empty($_POST['filter_arr'])) {

            $selected = is_array($_POST['filter_arr']) ? $_POST['filter_arr'] : [$_POST['filter_arr']];
            error_log('filter_arr selected=' . json_encode($selected));

            if (!in_array('0', array_map('strval', $selected), true)) {

                $type = [];
                foreach ($selected as $gid) {
                    $mapped = $this->mapGroupToTypeIds($gid);
                    error_log('mapGroupToTypeIds gid=' . $gid . ' => ' . count($mapped));
                    $type = array_merge($type, $mapped);
                }
                $type = array_values(array_unique($type));

                error_log('Mapped type ids count=' . count($type));

                if (!empty($type)) {
                    $opts["id IN ('" . implode("','", $type) . "') AND 1>:int1"] = array(':int1' => 0);
                }
            } else {
                error_log('filter_arr contains 0 => no type restriction');
            }
        }

        // filters
        if (!empty($_POST['filter_fuel'])) {
            $opts["fuel = :fuel"] = array(':fuel' => $_POST['filter_fuel']);
        }
        if (!empty($_POST['filter_transmission'])) {
            $opts["transmission = :transmission"] = array(':transmission' => $_POST['filter_transmission']);
        }
        if (!empty($_POST['filter_type_id'])) {
            $opts["type_id = :type_id"] = array(':type_id' => $_POST['filter_type_id']);
        }
        if (!empty($_POST['fileter_type_id'])) {
            $opts["fileter_type_id = :fileter_type_id"] = array(':fileter_type_id' => $_POST['fileter_type_id']);
        }

        if (!empty($_POST['filter_year'])) {
            if ($_POST['filter_year'] != 21) {
                $filter_year = date('Y') - $_POST['filter_year'];
                $opts["year = :filter_year"] = array(':filter_year' => $filter_year);
            } else {
                $filter_year = date('Y') - $_POST['filter_year'];
                $opts["year <= :filter_year"] = array(':filter_year' => $filter_year);
            }
        }

        // hidden cars exclusion
        $date_hide = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
        $hids = $this->getHidgenCarsIDs($date_hide);

        error_log('HiddenCarsIDs count=' . (is_array($hids) ? count($hids) : 0));

        if (!empty($hids)) {
            $opts["id NOT IN ('" . implode("','", $hids) . "') AND 1>:int1"] = array(':int1' => 0);
        }

        error_log('CarModel opts=' . json_encode($opts, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));

        $cars = $CarModel->getI18nAll($opts, $column);
        error_log('CarModel getI18nAll count=' . (is_array($cars) ? count($cars) : 'not_array'));

        $kept = 0;
        $drop_type = 0;
        $drop_location = 0;
        $drop_price_empty = 0;

        foreach ($cars as $key => $value) {

            // type by age + id
            $tOpts = array();
            if ($_POST['age'] == '30+') {
                $tOpts['age_limit <= :age_limit'] = array(':age_limit' => 30);
            } else {
                $tOpts['age_limit <= :age_limit'] = array(':age_limit' => $_POST['age']);
            }
            $tOpts['id = :id'] = array(':id' => $value['type_id']);
            $types = $TypeModel->getI18nAll($tOpts);

            if (empty($types[0]['id'])) {
                $drop_type++;
                continue;
            }

            // location restriction per car
            $in_location = 0;

            $clOpts = array();
            $clOpts['car_id'] = $value['id'];
            $car_location = $CarLocationModel->getAll($clOpts);

            if (empty($car_location)) {
                $in_location = 1; // no restriction => allowed
            } else {
                $cl2 = array();
                $cl2['car_id'] = $value['id'];
                $cl2['location_id'] = $_POST['pickup_location'];
                $locations = $CarLocationModel->getAll($cl2);

                if (!empty($locations)) {
                    $in_location = 1;
                }
            }

            if ($in_location != 1) {
                $drop_location++;
                continue;
            }

            // build car entry
            $this->tpl['cars'][$key] = $value;

            $gOpts = array();
            $gOpts['car_id'] = $value['id'];

            $this->tpl['cargallery'] = $CarGalleryModel->getAll($gOpts);
            $this->tpl['cars'][$key]['type'] = $types[0];
            $this->tpl['cars'][$key]['location'] = $this->tpl['location'];
            $this->tpl['cars'][$key]['cargallery'] = $this->tpl['cargallery'];

            $params['type_id'] = $value['type_id'];

            $prices = $CarPriceModel->getCarsPrices($gOpts, $params, $this->tpl['option_arr_values']);

            if (empty($prices) || !isset($prices['price'])) {
                $drop_price_empty++;
                // κράτα το αυτοκίνητο ή όχι; εδώ ΔΕΝ το κόβουμε για να μην αλλάξουμε λογική,
                // απλά το log-άρουμε.
                error_log('WARN price missing for car_id=' . $value['id'] . ' type_id=' . $value['type_id']);
            }

            $this->tpl['cars'][$key]['prices'] = $prices['price'] ?? null;
            $this->tpl['cars'][$key]['special_offer'] = $prices['special_offer'] ?? null;

            if (!empty($prices['discount']) && !empty($prices['price'])) {
                $this->tpl['cars'][$key]['discount'] = $prices['discount'];
                $this->tpl['cars'][$key]['discount_percent'] = round(($prices['discount'] * 100) / ($prices['price'] + $prices['discount']));
            }

            $attributes = unserialize($value['attributes']);
            if (!empty($attributes) && is_array($attributes)) {
                $aOpts = array();
                $aOpts['id'] = $attributes;
                $this->tpl['cars'][$key]['attributes'] = $AttributeModel->getI18nAll($aOpts);
            }

            $kept++;
        }

        error_log('Keep/drop stats: cars_from_model=' . (is_array($cars) ? count($cars) : 0)
            . ' kept=' . $kept
            . ' drop_type=' . $drop_type
            . ' drop_location=' . $drop_location
            . ' drop_price_missing=' . $drop_price_empty
        );

        error_log('tpl cars final count=' . (is_array($this->tpl['cars']) ? count($this->tpl['cars']) : 0));

        if (!empty($_POST['sort_by'])) {
            if ($_POST['sort_by'] == 'asc') {
                array_multisort(array_column($this->tpl['cars'], "prices"), SORT_ASC, $this->tpl['cars']);
            } else {
                array_multisort(array_column($this->tpl['cars'], "prices"), SORT_DESC, $this->tpl['cars']);
            }
            error_log('Sort applied: ' . $_POST['sort_by']);
        }

        // ✅ Keep region-filtered locations for normal page logic
$opts = array();
$REGION_ID = $this->tpl['region_locked'] ?? ($_POST['region_id'] ?? 2);
$opts['region_id'] = $REGION_ID;

error_log('END location filter by region_id=' . $REGION_ID);

$this->tpl['location'] = $LocationModel->getI18nAll($opts, $column);
error_log('END locations count=' . (is_array($this->tpl['location']) ? count($this->tpl['location']) : 0));

// ✅ ALSO load ALL locations for modal "Modify Search"
$optsAll = array();
$optsAll["1 > :int"] = array(':int' => 0);
$this->tpl['location_all'] = $LocationModel->getI18nAll($optsAll, $column);

error_log('END locations_all count=' . (is_array($this->tpl['location_all']) ? count($this->tpl['location_all']) : 0));

    } else {
        error_log('NO ROUTES => rutes empty (no cars will be shown)');
    }

    error_log('--- getCars END ---');
}


                function filterCars() {
                    $this->isAjax = true;

                    $this->getCars();
    }

    function filterCarFleet() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('OneWay', 'Type', 'Car', 'Location', 'CarGallery', 'CarPrice', 'Field', 'Option', 'CarLocation', 'CarFleetPage'));
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $CarGalleryModel = new CarGalleryModel();
        $CarPriceModel = new CarPriceModel();
        $OneWayModel = new OneWayModel();
        $CarLocationModel = new CarLocationModel();
        $FieldModel = new FieldModel();
        $CarFleetPageModel = new CarFleetPageModel();
        $OptionModel = new OptionModel();

        $opts = array();
        $this->tpl['types'] = $TypeModel->getI18nAll($opts);

        $this->tpl['page'] = $CarFleetPageModel->getI18n(1);

        $this->tpl['option_i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());

        $this->tpl['cars'] = array();

        $opts = array();

        $column = 'sort_by';

        if (!empty($_POST['filter_arr'])) {
            $type = array();

if (!empty($_POST['filter_arr'])) {
    $selected = is_array($_POST['filter_arr']) ? $_POST['filter_arr'] : [$_POST['filter_arr']];
    if (!in_array('0', array_map('strval', $selected), true)) {
        $type = [];
        foreach ($selected as $gid) {
            $type = array_merge($type, $this->mapGroupToTypeIds($gid));
        }
        $type = array_values(array_unique($type));
        if (!empty($type)) {
            $opts["id IN ('" . implode("','", $type) . "') AND 1>:int1"] = [':int1' => 0];
        }
    }
}


            if (!empty($type)) {

                $opts["id IN ('" . implode("','", $type) . "') AND 1>:int1"] = array(':int1' => 0);
            }
        }

        if (!empty($_POST['filter_fuel'])) {
            $opts["fuel = :fuel"] = array(':fuel' => $_POST['filter_fuel']);
        }

        if (!empty($_POST['filter_transmission'])) {
            $opts["transmission = :transmission"] = array(':transmission' => $_POST['filter_transmission']);
        }

        if (!empty($_POST['filter_type_id'])) {
            $opts["type_id = :fileter_type_id"] = array(':fileter_type_id' => $_POST['filter_type_id']);
        }

        if (!empty($_POST['type_id'])) {
            $opts["type_id = :type_id"] = array(':type_id' => $_POST['type_id']);
        }

        $cars = $CarModel->getI18nAll($opts, $column);

        foreach ($cars as $key => $value) {

            $this->tpl['cars'][$key] = $value;

            $opts = array();

            $opts['car_id'] = $value['id'];

            $type = $TypeModel->getI18n($value['type_id']);

            $this->tpl['cargallery'] = $CarGalleryModel->getAll($opts);
            $this->tpl['cars'][$key]['type'] = $type;
            $this->tpl['cars'][$key]['location'] = $this->tpl['location'];
            $this->tpl['cars'][$key]['cargallery'] = $this->tpl['cargallery'];
        }
    }

    function booking_details() {
        $this->isAjax = true;
        unset($_SESSION['err']);

        GzObject::loadFiles('Model', array('Car', 'Extra', 'CarGallery', 'Location'));
        $ExtraModel = new ExtraModel();
        $CarModel = new CarModel();
        $CarGalleryModel = new CarGalleryModel();
        $LocationModel = new LocationModel();

        $column = 'sort_by';
        $this->tpl['pickup_location'] = $LocationModel->getI18n($_POST['pickup_location'], $column);
        $this->tpl['return_location'] = $LocationModel->getI18n($_POST['return_location'], $column);

        $extra_id = array();

        if (!empty($_POST['extra_id'])) {
            foreach ($_POST['extra_id'] as $id) {
                $extra_id[] = $id;
            }
        }

        $opts = array();
        $opts['id'] = $extra_id;

        $this->tpl['extras'] = $ExtraModel->getI18nAll($opts);
        $column = 'sort_by';
        $this->tpl['car'] = $CarModel->getI18n($_POST['car_id'], $column);

        $opts = array();

        $opts['car_id'] = $_POST['car_id'];
        $this->tpl['images'] = $CarGalleryModel->getAll($opts);

        $params = array();

        $params['start_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
        $params['end_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

        $this->tpl['prices'] = $this->calclateBookingPrice(array_merge($params, $_POST));

        $this->tpl['extra_prices'] = $extra_prices = $this->calclateExtraPrices(array_merge($params, $_POST), $this->tpl['prices']['car_price'], $this->tpl['option_arr_values']);

        $pickup_time = explode(':', $_POST['pickup_time']);
        $return_time = explode(':', $_POST['return_time']);

        $start_date = mktime($pickup_time[0], $pickup_time[1], 0, date('n', $params['start_date']), date('j', $params['start_date']), date('Y', $params['start_date']));
        $end_date = mktime($return_time[0], $return_time[1], 0, date('n', $params['end_date']), date('j', $params['end_date']), date('Y', $params['end_date']));

        $this->tpl['pickup_date_time'] = mktime($pickup_time[0], $pickup_time[1], 0, date('n', $params['start_date']), date('j', $params['start_date']), date('Y', $params['start_date']));
        $this->tpl['return_date_time'] = mktime($return_time[0], $return_time[1], 0, date('n', $params['end_date']), date('j', $params['end_date']), date('Y', $params['end_date']));

        $hours = ($end_date - $start_date) / (60 * 60);
        $hours = ceil($hours);

        $hours = ($end_date - $start_date) / (60 * 60);
        $hours = ceil($hours);

        $days = 0;

        if ($hours >= 24) {
            $days = floor($hours / 24);
        }
        $hours = $hours - $days * 24;

        $this->tpl['days'] = $days;
        $this->tpl['hours'] = $hours;
    }

    function getInsurance() {
        $this->isAjax = true;

        $text = __('cdw_insurance');

        foreach ($_POST['extra_id'] as $id) {
            if ($id == 14) {
                $text = __('fdw_insurance');
            } elseif ($id == 15) {
                $text = __('fdw_insurance');
            } elseif ($id == 16) {
                $text = __('fdw_insurance');
            } elseif ($id == 17) {
                $text = __('fdw_insurance');
            } elseif ($id == 18) {
                $text = __('fdw_insurance');
            } elseif ($id == 19) {
                $text = __('fdw_insurance');
            } elseif ($id == 20) {
                $text = __('fdw_insurance');
            } elseif ($id == 21) {
                $text = __('fdw_insurance');
            } elseif ($id == 22) {
                $text = __('fdw_insurance');
            }
        }

        echo $text;
    }

    function getExtras() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Car', 'Extra', 'CarGallery', 'Location'));
        $ExtraModel = new ExtraModel();
        $CarModel = new CarModel();
        $CarGalleryModel = new CarGalleryModel();
        $LocationModel = new LocationModel();

        $column = 'sort_by';
        $this->tpl['pickup_location'] = $LocationModel->getI18n($_POST['pickup_location'], $column);
        $this->tpl['return_location'] = $LocationModel->getI18n($_POST['return_location'], $column);

        $extra_id = array();

        if (!empty($_POST['extra_id'])) {
            foreach ($_POST['extra_id'] as $id) {
                $extra_id[] = $id;
            }
        }

        $opts = array();
        $opts['id'] = $extra_id;

        $this->tpl['extras'] = $ExtraModel->getI18nAll($opts);
    }
	
	
	public function paymentReturn()
{
    // απλά view, καμία λογική πληρωμής εδώ
}

public function paymentSuccess()
{
    $attemptRef = isset($_GET['attempt_ref']) ? trim((string)$_GET['attempt_ref']) : '';

    if ($attemptRef === '') {
        Util::redirect(INSTALL_URL);
    }

    GzObject::loadFiles('Model', 'PaymentAttempt');
    $PaymentAttemptModel = new PaymentAttemptModel();

    $attempt = $PaymentAttemptModel->findByAttemptRef($attemptRef);

    if (!$attempt || $attempt['status'] !== 'paid' || empty($attempt['booking_id'])) {
        Util::redirect(INSTALL_URL . '?controller=GzFront&action=paymentReturn&attempt_ref=' . urlencode($attemptRef));
    }

    $this->tpl['attempt'] = $attempt;
}

public function paymentFailed()
{
    $attemptRef = isset($_GET['attempt_ref']) ? trim((string)$_GET['attempt_ref']) : '';

    if ($attemptRef === '') {
        Util::redirect(INSTALL_URL);
    }

    GzObject::loadFiles('Model', 'PaymentAttempt');
    $PaymentAttemptModel = new PaymentAttemptModel();

    $attempt = $PaymentAttemptModel->findByAttemptRef($attemptRef);

    if (!$attempt) {
        Util::redirect(INSTALL_URL);
    }

    // Αν τελικά πληρώθηκε, μην μείνει σε failed page
    if ($attempt['status'] === 'paid' && !empty($attempt['booking_id'])) {
        Util::redirect(INSTALL_URL . '?controller=GzFront&action=paymentSuccess&attempt_ref=' . urlencode($attemptRef));
    }

    $this->tpl['attempt'] = $attempt;
}




   function checkout()
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // =========================================================
    // GET: VIEW MODE (confirmation page)
    // - supports legacy bid
    // - supports viva return via attempt_ref
    // =========================================================
    if ($method === 'GET') {

        GzObject::loadFiles('Model', array('Booking', 'PaymentAttempt'));

        $BookingModel = new BookingModel();
        $AttemptModel = new PaymentAttemptModel();

        // CASE 1: direct booking id (legacy) — PROTECTED (bid + ref must match)
if (!empty($_GET['bid'])) {

    $ref = isset($_GET['ref']) ? trim((string)$_GET['ref']) : '';
    if ($ref === '') {
        $this->tpl['error'] = true;
        return;
    }

    $booking = $BookingModel->getBookingDetails((int)$_GET['bid']);
    if (!empty($booking)) {

        $bookingRef = (string)($booking['booking_ref'] ?? '');
        if (!hash_equals($bookingRef, $ref)) {
            $this->tpl['error'] = true;
            return;
        }

        $this->tpl['booking_details'] = $booking;
        return;
    }
}


// CASE 2: viva return (Success/Failure redirect)
// Real params on your site:
//   s = OrderCode (provider_ref)
//   t = attempt_ref (UUID)
$orderCode  = isset($_GET['s']) ? trim((string)$_GET['s']) : '';
$attemptRef = isset($_GET['t']) ? trim((string)$_GET['t']) : '';

if ($orderCode !== '' || $attemptRef !== '') {

    $attempt = null;

    // Prefer lookup by provider_ref (orderCode)
    if ($orderCode !== '') {
        $attempt = $AttemptModel->findByProviderRef($orderCode);
    }

    if (!empty($attempt)) {

        $st = (string)($attempt['status'] ?? '');

        // ✅ paid -> show booking
        if ($st === 'paid' && !empty($attempt['booking_id'])) {
            $booking = $BookingModel->getBookingDetails((int)$attempt['booking_id']);
            if (!empty($booking)) {
                $this->tpl['booking_details'] = $booking;
                return;
            }
        }

        // ✅ failed -> show failed
        if ($st === 'failed') {
            $this->tpl['attempt_failed'] = true;
            $this->tpl['attempt_ref'] = (string)($attempt['attempt_ref'] ?? $attemptRef);
            $this->tpl['attempt_order_code'] = $orderCode;
            return;
        }

        // ✅ ANY OTHER STATUS -> treat as pending (fixes "Unable to retrieve..." until refresh)
        $this->tpl['attempt_pending'] = true;
        $this->tpl['attempt_ref'] = (string)($attempt['attempt_ref'] ?? $attemptRef);
        $this->tpl['attempt_order_code'] = $orderCode;
        return;
    }

    // If attempt not found yet BUT we have attempt_ref from URL, still show processing + polling
    if ($attemptRef !== '') {
        $this->tpl['attempt_pending'] = true;
        $this->tpl['attempt_ref'] = $attemptRef;
        $this->tpl['attempt_order_code'] = $orderCode;
        return;
    }
}

// fallback (no booking + no valid attempt)
$this->tpl['error'] = true;
return;
	}

    // =========================================================
    // POST: CREATE MODE (pay_on_pickup only)
    // =========================================================

    // ✅ Basic guards (avoid notices + trivial bypass)
    $createBooking = isset($_POST['create_booking']) ? (int)$_POST['create_booking'] : 0;
    $timesend      = isset($_POST['timesend']) ? (int)$_POST['timesend'] : 0;

    if ($createBooking !== 1) return;
    if (empty($_SESSION['create_booking']) || (int)$_SESSION['create_booking'] !== 1) return;

    // timesend sanity (anti-replay / anti-bot minimal)
    // - must be a plausible unix timestamp (within last 2 hours)
    $now = time();
    if ($timesend <= 0 || $timesend < ($now - 7200) || $timesend > ($now + 10)) return;

    // keep your old "older than 10 sec" behavior but make it explicit
    if ($timesend > ($now - 10)) return;

    // ✅ Payment method routing
    // Expected values from booking.php:
    // - viva  (online)
    // - pay_on_pickup
    $paymentMethod = $_POST['payment_method'] ?? 'viva';

    // IMPORTANT:
    // Online payments (Viva) must NOT create booking here.
    // Booking will be created ONLY by webhook "paid" (authoritative).
    if ($paymentMethod === 'viva') {
        return;
    }

    // From here: PAY ON PICKUP flow only
    GzObject::loadFiles('Model', array('Booking', 'BookingExtra', 'CarDiscount', 'Car', 'Type', 'Location', 'CarGallery'));

    $BookingModel      = new BookingModel();
    $CarDiscountModel  = new CarDiscountModel();
    $BookingExtraModel = new BookingExtraModel();
    $CarModel          = new CarModel();
    $TypeModel         = new TypeModel();
    $LocationModel     = new LocationModel();
    $CarGalleryModel   = new CarGalleryModel();

    // ✅ Required core inputs (avoid fatals / bad data)
    $carId = isset($_POST['car_id']) ? (int)$_POST['car_id'] : 0;
    if ($carId <= 0) return;

    $pickupStr = $_POST['pickup'] ?? '';
    $returnStr = $_POST['return'] ?? '';
    $pickupTimeStr = $_POST['pickup_time'] ?? '';
    $returnTimeStr = $_POST['return_time'] ?? '';

    if ($pickupStr === '' || $returnStr === '' || $pickupTimeStr === '' || $returnTimeStr === '') return;

    $column = 'sort_by';
    $this->tpl['car'] = $CarModel->getI18n($carId, $column);
    if (empty($this->tpl['car'])) return;

    $pickup_time = explode(':', $pickupTimeStr);
    $return_time = explode(':', $returnTimeStr);

    if (count($pickup_time) < 2 || count($return_time) < 2) return;

    $sd = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $pickupStr);
    $ed = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $returnStr);

    if (empty($sd) || empty($ed)) return;

    $start_date = mktime((int)$pickup_time[0], (int)$pickup_time[1], 0, (int)date('n', $sd), (int)date('j', $sd), (int)date('Y', $sd));
    $end_date   = mktime((int)$return_time[0], (int)$return_time[1], 0, (int)date('n', $ed), (int)date('j', $ed), (int)date('Y', $ed));

    if ($end_date <= $start_date) return;

    $hours = ($end_date - $start_date) / 3600;
    $hours = (int)ceil($hours);

    $days = 0;
    if ($hours >= 24) $days = (int)floor($hours / 24);
    $hours = $hours - $days * 24;

    $this->tpl['days']  = $days;
    $this->tpl['hours'] = $hours;

    // ✅ pricing source of truth
    $params = $_POST;
    $params['start_date'] = $start_date;
    $params['end_date']   = $end_date;

    // Pay on pickup wants BASE totals (no online-only discount logic)
    $params['payment_plan'] = 'deposit';

    $prices = $this->calclateBookingPrice($params);
    $this->tpl['prices'] = $prices;

    // ✅ Locations
    $pickupLocId = isset($_POST['pickup_location']) ? (int)$_POST['pickup_location'] : 0;
    $returnToPickup = isset($_POST['return_to_pickup_location']) ? (int)$_POST['return_to_pickup_location'] : 0;

    $returnLocId = $returnToPickup === 1
        ? $pickupLocId
        : (isset($_POST['return_location']) ? (int)$_POST['return_location'] : 0);

    if ($pickupLocId <= 0 || $returnLocId <= 0) return;

    // ✅ price_id
    $priceId = 0;
    if (!empty($_POST['carResult']) && is_array($_POST['carResult'])) {
        $first = reset($_POST['carResult']);
        $priceId = (int)$first;
    }

    // ✅ build booking data
    $data = array();
    $data['status'] = "pending";
    $data['payment_method'] = "pay_on_pickup";

    $data['car_price']     = $prices['car_price'] ?? 0;
    $data['package_price'] = $prices['package_price'] ?? 0;

    // PAY ON PICKUP: no online deposit is charged
    $data['deposit'] = 0;
    $data['amount']  = number_format((float)($prices['total'] ?? 0), 2, '.', '');

    $data['total']       = $prices['total'] ?? 0;
    $data['tax']         = $prices['tax'] ?? 0;
    $data['age_tax']     = $prices['age_tax'] ?? 0;
    $data['discount']    = $prices['discount'] ?? 0;
    $data['extra_price'] = $prices['extra_price'] ?? 0;

    $data['booking_number'] = time();
    $data['start_time']     = $start_date;
    $data['end_time']       = $end_date;
    $data['pickup_date']    = $start_date;

    // ✅ FIX: hour/minutes
    $data['pickup_hour']    = (int)$pickup_time[0];
    $data['pickup_minutes'] = (int)$pickup_time[1];

    $data['return_date']    = $end_date;
    $data['return_hour']    = (int)$return_time[0];
    $data['return_minutes'] = (int)$return_time[1];

    $data['date'] = strtotime(date("Y-m-d"));

    $data['pickup_location_id'] = $pickupLocId;
    $data['return_location_id'] = $returnLocId;

    $data['pickup_mileage'] = (int)($this->tpl['car']['mileage'] ?? 0);
    $data['price_id']       = $priceId;
    $data['car_id']         = $carId;

    $data['language'] = (int)($this->tpl['select_language']['id'] ?? 0);

    // ✅ Whitelist customer fields
    $allowed = array(
        'title','first_name','second_name','phone','email','company',
        'address_1','address_2','city','state','zip','country',
        'age','male','additional',
        'flight_number','vessel_name','hotel_name','meeting_place_name',
        'promo_code','payment_plan','package_id'
    );

    $customer = array();
    foreach ($allowed as $k) {
        if (isset($_POST[$k])) $customer[$k] = $_POST[$k];
    }

    $id = $BookingModel->save(array_merge($customer, $data));

    if (!empty($id)) {

        // promo limit decrement
        if (!empty($_POST['promo_code'])) {
            $opts = array();
            $opts['t1.promo_code = :promo_code AND :pickup BETWEEN t1.from_date AND t1.to_date AND t1.limit >= 1'] =
                array(':pickup' => $start_date, ':promo_code' => $_POST['promo_code']);

            $discount_arr = $CarDiscountModel->getAll($opts);
            if (!empty($discount_arr)) {
                $upd = array();
                $upd['id'] = $discount_arr[0]['id'];
                $upd['limit'] = $discount_arr[0]['limit'] - 1;
                $CarDiscountModel->update($upd);
            }
        }

        // extras
        $BookingExtraModel->deleteFrom($BookingExtraModel->getTable())
            ->where('booking_id', $id)->execute();

        if (!empty($_POST['extra_id']) && is_array($_POST['extra_id'])) {
            $extra_prices = $this->calclateExtraPrices(array_merge($_POST, $params), $prices['car_price'], $this->tpl['option_arr_values']);

            foreach ($_POST['extra_id'] as $extra_id) {
                $extra_id = (int)$extra_id;
                if ($extra_id <= 0) continue;

                $row = array();
                $row['extra_id']   = $extra_id;
                $row['booking_id'] = $id;
                $row['price']      = $extra_prices[$extra_id] ?? 0;

                if (!empty($_POST['extra_value'][$extra_id])) {
                    $row['count'] = $_POST['extra_value'][$extra_id];
                }

                $BookingExtraModel->save($row);
            }
        }

        // emails
        $langId = (int)($this->tpl['select_language']['id'] ?? 0);
        $this->sendBookingEmails($id, 'create', 'client', $langId);
        $this->sendBookingEmails($id, 'create', 'admin', $langId);

        // view data for confirmation page
        $this->tpl['booking_details'] = $BookingModel->getBookingDetails($id);

        $column = 'sort_by';
        $this->tpl['car']  = $CarModel->getI18n($carId, $column);
        $this->tpl['type'] = $TypeModel->getI18n($this->tpl['car']['type_id'], $column);

        $this->tpl['pickup_location'] = $LocationModel->getI18n($pickupLocId, $column);
        $this->tpl['return_location'] = $LocationModel->getI18n($returnLocId, $column);

        $opts = array('car_id' => $carId);
        $this->tpl['images'] = $CarGalleryModel->getAll($opts);

        unset($_SESSION['create_booking']);
        $_SESSION['booking_saved'] = 1;
    }
}




    function paypal_confirm() {

        define("DEBUG", 1);
        define("USE_SANDBOX", 0);
        define("LOG_FILE", "./ipn.log");

        $raw_post_data = file_get_contents('php://input');
        $raw_post_array = explode('&', $raw_post_data);
        $myPost = array();
        foreach ($raw_post_array as $keyval) {
            $keyval = explode('=', $keyval);
            if (count($keyval) == 2)
                $myPost[$keyval[0]] = urldecode($keyval[1]);
        }

        $req = 'cmd=_notify-validate';
        if (function_exists('get_magic_quotes_gpc')) {
            $get_magic_quotes_exists = true;
        }
        foreach ($myPost as $key => $value) {
            if ($get_magic_quotes_exists == true && get_magic_quotes_gpc() == 1) {
                $value = urlencode(stripslashes($value));
            } else {
                $value = urlencode($value);
            }
            $req .= "&$key = $value";
        }

        if (USE_SANDBOX == true) {
            $paypal_url = "https://www.sandbox.paypal.com/cgi-bin/webscr";
        } else {
            $paypal_url = "https://www.paypal.com/cgi-bin/webscr";
        }

        $ch = curl_init($paypal_url);
        if ($ch == FALSE) {
            return FALSE;
        }

        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
        if (DEBUG == true) {
            curl_setopt($ch, CURLOPT_HEADER, 1);
            curl_setopt($ch, CURLINFO_HEADER_OUT, 1);
        }
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Connection: Close'));
        $res = curl_exec($ch);

        if (curl_errno($ch) != 0) { // cURL error
            if (DEBUG == true) {
                error_log(date('[Y-m-d H:i e] ') . "Can't connect to PayPal to validate IPN message: " . curl_error($ch) . PHP_EOL, 3, LOG_FILE);
            }
            curl_close($ch);
            exit;
        } else {
            if (DEBUG == true) {
                error_log(date('[Y-m-d H:i e] ') . "HTTP request of validation request:" . curl_getinfo($ch, CURLINFO_HEADER_OUT) . " for IPN payload: $req" . PHP_EOL, 3, LOG_FILE);
                error_log(date('[Y-m-d H:i e] ') . "HTTP response of validation request: $res" . PHP_EOL, 3, LOG_FILE);
                list($headers, $res) = explode("\r\n\r\n", $res, 2);
            }
            curl_close($ch);
        }

        $item_name = $_POST['item_name'];
        $item_number = $_POST['item_number'];
        $payment_status = $_POST['payment_status'];
        $payment_amount = $_POST['mc_gross'];
        $payment_currency = $_POST['mc_currency'];
        $txn_id = $_POST['txn_id'];
        $receiver_email = $_POST['receiver_email'];
        $payer_email = $_POST['payer_email'];
        $payer_custom = $_POST['custom'];

        GzObject::loadFiles('Model', array('Booking'));
        $BookingModel = new BookingModel();

        $opts = array();
        $opts['id'] = $payer_custom;
        $opts['status'] = 'confirmed';

        $booking = $BookingModel->get($payer_custom);
        if (strpos($res, 'VERIFIED') !== false) {

            if ($booking) {

                $BookingModel->update($opts);
                $this->sendBookingEmails($payer_custom, 'confirmation', 'client');
                $this->sendBookingEmails($payer_custom, 'confirmation', 'admin');
            }
            if (DEBUG == true) {
                error_log(date('[Y-m-d H:i e] ') . "Verified IPN: $req " . PHP_EOL, 3, LOG_FILE);
            }
        }
        Util::redirect($this->tpl['option_arr_values']['payment_redirect']);
    }

    function confirm_2checkout() {
        GzObject::loadFiles('Model', array('Booking'));
        $BookingModel = new BookingModel();

        $booking = $BookingModel->get($_REQUEST['merchant_order_id']);

        $hashSecretWord = $this->tpl['option_arr_values']['checkout_SecretWord']; //2Checkout Secret Word
        $hashSid = $this->tpl['option_arr_values']['checkout_acc']; //2Checkout account number
        $hashTotal = $booking['amount']; //Sale total to validate against
        $hashOrder = $_REQUEST['order_number']; //2Checkout Order Number
        $StringToHash = strtoupper(md5($hashSecretWord . $hashSid . $hashOrder . $hashTotal));

        if ($StringToHash != $_REQUEST['key']) {
            $result = 'Fail - Hash Mismatch';
        } else {

            $opts = array();
            $opts['id'] = $_REQUEST['merchant_order_id'];
            $opts['status'] = 'confirmed';

            if ($booking) {

                $BookingModel->update($opts);
                $this->sendBookingEmails($payer_custom, 'confirmation', 'client');
                $this->sendBookingEmails($payer_custom, 'confirmation', 'admin');
            }
        }
        Util::redirect($this->tpl['option_arr_values']['payment_redirect']);
    }

    function authorize_confirm() {
        $ResponseCode = trim($_POST["x_response_code"]);
        $ResponseReasonText = trim($_POST["x_response_reason_text"]);
        $ResponseReasonCode = trim($_POST["x_response_reason_code"]);
        $AVS = trim($_POST["x_avs_code"]);
        $TransID = trim($_POST["x_trans_id"]);
        $AuthCode = trim($_POST["x_auth_code"]);
        $Amount = trim($_POST["x_amount"]);
        $sequence = trim($_POST["x_fp_sequence"]);

// Test to see if this is a test transaction.
        if ($TransID === 0 && $ResponseCode === 1) {
// If so, print it to the screen, so we know that the transaction will not be processed because your account is in Test Mode.
        }
// Test to see if the transaction resulted in Approvavl, Decline or Error
        if ($ResponseCode === 1) {
            GzObject::loadFiles('Model', array('Booking'));
            $BookingModel = new BookingModel();

            $opts = array();
            $opts['id'] = $sequence;
            $opts['status'] = 'confirmed';

            $booking = $BookingModel->get($sequence);

            if ($booking) {

                $BookingModel->update($opts);
                $this->sendBookingEmails($sequence, 'confirmation', 'client');
                $this->sendBookingEmails($sequence, 'confirmation', 'admin');
            }
        } else if ($ResponseCode === 2) {
//This transaction has been declined.
        } else if ($ResponseCode === 3) {
//There was an error processing this transaction.
        }

        Util::redirect($this->tpl['option_arr_values']['payment_redirect']);

        if ($TransID === 0) {
            echo 'Not Applicable.';
        } else {
            echo $TransID;
        }

        if ($AuthCode === "000000") {
            echo 'Not Applicable.';
        } else {
            echo $AuthCode;
        }

// Turn the AVS code into the corresponding text string.
        switch ($AVS) {
            case "A":
                echo "Address (Street) matches, ZIP does not.";
                break;
            case "B":
                echo "Address Information Not Provided for AVS Check.";
                break;
            case "C":
                echo "Street address and Postal Code not verified for international transaction due to incompatible formats. (Acquirer sent both street address and Postal Code.)";
                break;
            case "D":
                echo "International Transaction:  Street address and Postal Code match.";
                break;
            case "E":
                echo "AVS Error.";
                break;
            case "G":
                echo "Non U.S. Card Issuing Bank.";
                break;
            case "N":
                echo "No Match on Address (Street) or ZIP.";
                break;
            case "P":
                echo "AVS not applicable for this transaction.";
                break;
            case "R":
                echo "Retry. System unavailable or timed out.";
                break;
            case "S":
                echo "Service not supported by issuer.";
                break;
            case "U":
                echo "Address information is unavailable.";
                break;
            case "W":
                echo "9 digit ZIP matches, Address (Street) does not.";
                break;
            case "X":
                echo "Address (Street) and 9 digit ZIP match.";
                break;
            case "Y":
                echo "Address (Street) and 5 digit ZIP match.";
                break;
            case "Z":
                echo "5 digit ZIP matches, Address (Street) does not.";
                break;
            default:
                echo "The address verification system returned an unknown value.";
                break;
        }
    }

    function confirm_mail() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Booking'));
        $BookingModel = new BookingModel();

        $id = $_GET['id'];

        $booking = $BookingModel->get($id);

        if (!empty($booking)) {

            $data = array();
            $data['id'] = $id;
            $data['is_read'] = '1';

            $BookingModel->update($data);
        }
    }

    function calculatePrice() {
    $this->isAjax = true;

    $params = array();

    $params['start_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
    $params['end_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

    $price = $this->calclateBookingPrice(array_merge($params, $_POST));

    // Promo session persistence (SafeRento) + scope hash
    if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }

    $promo = trim((string)($_POST['promo_code'] ?? ''));

    // Scope that affects promo eligibility
    $scope = array(
        'car_id' => (string)($_POST['car_id'] ?? ''),
        'pickup_location' => (string)($_POST['pickup_location'] ?? ($_POST['pickup_id'] ?? '')),
        'return_location' => (string)($_POST['return_location'] ?? ($_POST['return_id'] ?? '')),
        'pickup' => (string)($_POST['pickup'] ?? ''),
        'pickup_time' => (string)($_POST['pickup_time'] ?? ''),
        'return' => (string)($_POST['return'] ?? ''),
        'return_time' => (string)($_POST['return_time'] ?? ''),
    );

    $scopeKey = md5(json_encode($scope));

    // If scope changed since last saved promo, clear promo
    if (!empty($_SESSION['sr_promo_scope']) && $_SESSION['sr_promo_scope'] !== $scopeKey) {
        unset($_SESSION['sr_promo_code']);
    }

    // Clear
    if ($promo === '') {
        unset($_SESSION['sr_promo_code']);
        unset($_SESSION['sr_promo_scope']);
    } else {
        // Store only if promo is valid for this scope
        if (!empty($price['promo_valid'])) {
            $_SESSION['sr_promo_code'] = $promo;
            $_SESSION['sr_promo_scope'] = $scopeKey;
        } else {
            unset($_SESSION['sr_promo_code']);
            unset($_SESSION['sr_promo_scope']);
        }
    }

    header("Content-Type: application/json", true);
    echo json_encode($price);
}


function createPaymentAttempt() {
    $this->isAjax = true;

    // Always return JSON (even on errors)
    header("Content-Type: application/json; charset=utf-8", true);
    ini_set('display_errors', '0');

    // POST only
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        echo json_encode(array('ok' => 0, 'error' => 'Method not allowed'), JSON_UNESCAPED_UNICODE);
        return;
    }

    // minimal required
    $carId = (int)($_POST['car_id'] ?? 0);
    if ($carId <= 0) {
        http_response_code(400);
        echo json_encode(array('ok' => 0, 'error' => 'Missing car_id'), JSON_UNESCAPED_UNICODE);
        return;
    }

    // compute timestamps like calculatePrice()
    $params = array();
    $params['start_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], (string)($_POST['pickup'] ?? ''));
    $params['end_date']   = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], (string)($_POST['return'] ?? ''));

    // Server-side price snapshot (source of truth)
    $price = $this->calclateBookingPrice(array_merge($params, $_POST));

    // hard checks (defensive)
    $plan = (string)($price['payment_plan'] ?? ($_POST['payment_plan'] ?? 'deposit'));
    if ($plan !== 'deposit' && $plan !== 'full') $plan = 'deposit';

    $amountToCharge = (float)($price['pay_today'] ?? 0);
    $totalFinal     = (float)($price['total'] ?? 0);

    if ($amountToCharge <= 0 || $totalFinal < 0) {
        http_response_code(400);
        echo json_encode(array(
            'ok' => 0,
            'error' => 'Invalid amounts',
            'debug' => array(
                'pay_today' => $amountToCharge,
                'total' => $totalFinal
            )
        ), JSON_UNESCAPED_UNICODE);
        return;
    }

// ==========================================================
// ✅ BUILD SNAPSHOT (FLAT) that webhook booking creator needs
// ==========================================================
$snapshotPost = $_POST;

// Normalize location keys so webhook ALWAYS finds them
if (empty($snapshotPost['pickup_location']) && !empty($snapshotPost['pickup_id'])) {
    $snapshotPost['pickup_location'] = $snapshotPost['pickup_id'];
}
if (empty($snapshotPost['return_location']) && !empty($snapshotPost['return_id'])) {
    $snapshotPost['return_location'] = $snapshotPost['return_id'];
}

// Ensure return_to_pickup_location is present (0/1)
if (!isset($snapshotPost['return_to_pickup_location'])) {
    $snapshotPost['return_to_pickup_location'] = '0';
}
$snapshotPost['return_to_pickup_location'] = (string)((int)$snapshotPost['return_to_pickup_location']);

// Force payment_plan into snapshot (so webhook uses same plan)
$snapshotPost['payment_plan'] = $plan;

// ✅ Ensure extras exist (webhook needs these for sm_gz_rental_car_booking_extras)
if (!isset($snapshotPost['extra_id']) || !is_array($snapshotPost['extra_id'])) {
    $snapshotPost['extra_id'] = [];
}
if (!isset($snapshotPost['extra_value']) || !is_array($snapshotPost['extra_value'])) {
    $snapshotPost['extra_value'] = [];
}

// If extra_id missing but extra_value exists, derive selected extra_ids
if (empty($snapshotPost['extra_id']) && !empty($snapshotPost['extra_value'])) {
    $derived = [];
    foreach ($snapshotPost['extra_value'] as $eid => $val) {
        $eid = (int)$eid;
        if ($eid <= 0) continue;

        // treat non-zero / non-empty as selected
        if ($val === '0' || $val === 0 || $val === '' || $val === null) continue;
        $derived[] = $eid;
    }
    $snapshotPost['extra_id'] = $derived;
}

// payload wrapper (webhook expects payload['snapshot'] OR fallback)
$payload = array(
    'snapshot'    => $snapshotPost,
    'price'       => $price,
    'promo_code'  => (string)($_POST['promo_code'] ?? ''),
    'promo_valid' => (int)($price['promo_valid'] ?? 0),
    'created_ts'  => time(),
);

// Save attempt
GzObject::loadFiles('Model', array('PaymentAttempt'));
$PaymentAttemptModel = new PaymentAttemptModel();

$now = time();
$expiresAt = $now + 30 * 60; // 30 minutes

$data = array(
    'provider'      => 'viva',
    'status'        => 'pending',
    'booking_id'    => null,
    'created_at'    => $now,
    'expires_at'    => $expiresAt,
    'paid_at'       => null,
    'currency'      => 'EUR',
    'payment_plan'  => $plan,

    'amount_to_charge'       => number_format($amountToCharge, 2, '.', ''),
    'rental_subtotal'        => number_format((float)($price['rental_subtotal'] ?? 0), 2, '.', ''),
    'extras_subtotal'        => number_format((float)($price['extra_price'] ?? 0), 2, '.', ''),
    'promo_discount'         => number_format((float)($price['discount'] ?? 0), 2, '.', ''),
    'payment_plan_discount'  => number_format((float)($price['payment_plan_discount'] ?? 0), 2, '.', ''),
    'total_final'            => number_format($totalFinal, 2, '.', ''),

    'provider_ref'  => null,
    'error_message' => null,

    // ✅ IMPORTANT: store wrapper with snapshot
    'payload_json'  => json_encode($payload, JSON_UNESCAPED_UNICODE),
);


    try {
        // 1) Create attempt first
        $row = $PaymentAttemptModel->createAttempt($data);

        $attemptRef = (string)($row['attempt_ref'] ?? '');
        error_log('[VIVA] created attempt_ref=' . ($attemptRef !== '' ? $attemptRef : 'EMPTY'));

        // 2) Viva credentials/options
        $opt = $this->tpl['option_arr_values'] ?? array();

        $vivaEnv      = strtolower(trim((string)($opt['viva_env'] ?? 'demo')));
        $clientId     = (string)($opt['viva_client_id'] ?? '');
        $clientSecret = (string)($opt['viva_client_secret'] ?? '');

        if ($clientId === '' || $clientSecret === '') {
            $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
                'status' => 'failed',
                'error_message' => 'Missing Viva credentials'
            ));
            http_response_code(200);
            echo json_encode(array('ok' => 0, 'error' => 'Viva credentials not configured'), JSON_UNESCAPED_UNICODE);
            return;
        }

        $tokenUrl  = ($vivaEnv === 'live')
            ? 'https://accounts.vivapayments.com/connect/token'
            : 'https://demo-accounts.vivapayments.com/connect/token';

        $orderUrl  = ($vivaEnv === 'live')
            ? 'https://api.vivapayments.com/checkout/v2/orders'
            : 'https://demo-api.vivapayments.com/checkout/v2/orders';

        $checkoutBase = ($vivaEnv === 'live')
            ? 'https://www.vivapayments.com/web/checkout?ref='
            : 'https://demo.vivapayments.com/web/checkout?ref=';

        // 3) amount in cents
        $amountCents = (int)round(((float)$amountToCharge) * 100);
        if ($amountCents <= 0) {
            $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
                'status' => 'failed',
                'error_message' => 'Invalid amount'
            ));
            http_response_code(200);
            echo json_encode(array('ok' => 0, 'error' => 'Invalid amount'), JSON_UNESCAPED_UNICODE);
            return;
        }

        // -------------------------
        // 4) OAuth token (client_credentials)
        // -------------------------
        $basic = base64_encode($clientId . ':' . $clientSecret);

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $tokenUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
                'Authorization: Basic ' . $basic
            ),
        ));
        $tokenResp = curl_exec($ch);
        $tokenHttp = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $tokenErr  = curl_error($ch);
        curl_close($ch);

        if ($tokenResp === false || $tokenHttp < 200 || $tokenHttp >= 300) {
            $payload['viva_debug'] = array(
                'step' => 'token',
                'token_url' => $tokenUrl,
                'http_code' => $tokenHttp,
                'curl_error' => $tokenErr,
                'resp_head' => substr((string)$tokenResp, 0, 500),
            );

            $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
                'status' => 'failed',
                'error_message' => 'Token failed' . ($tokenErr ? (': ' . $tokenErr) : ''),
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ));

            http_response_code(200);
            echo json_encode(array(
                'ok' => 0,
                'error' => 'Viva token failed',
                'debug' => $payload['viva_debug']
            ), JSON_UNESCAPED_UNICODE);
            return;
        }

        $tokenJson = json_decode($tokenResp, true);
        $accessToken = (string)($tokenJson['access_token'] ?? '');
        if ($accessToken === '') {
            $payload['viva_debug'] = array(
                'step' => 'token',
                'token_url' => $tokenUrl,
                'http_code' => $tokenHttp,
                'resp_head' => substr((string)$tokenResp, 0, 500),
            );

            $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
                'status' => 'failed',
                'error_message' => 'Empty access_token',
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ));

            http_response_code(200);
            echo json_encode(array(
                'ok' => 0,
                'error' => 'Viva token invalid',
                'debug' => $payload['viva_debug']
            ), JSON_UNESCAPED_UNICODE);
            return;
        }

        // -------------------------
        // 5) Create Order
        // -------------------------
        $customerEmail = (string)($_POST['email'] ?? $_POST['customer_email'] ?? '');
        $customerName = trim((string)($_POST['first_name'] ?? '') . ' ' . (string)($_POST['second_name'] ?? ($_POST['last_name'] ?? '')));

        $orderPayload = array(
            'amount' => $amountCents,
            'customerTrns' => 'SafeRento #' . (string)$attemptRef,
        );

        if ($customerEmail !== '' || $customerName !== '') {
            $orderPayload['customer'] = array(
                'email' => $customerEmail,
                'fullName' => $customerName,
            );
        }

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $orderUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($orderPayload),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ),
        ));
        $orderResp = curl_exec($ch);
        $orderHttp = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $orderErr  = curl_error($ch);
        curl_close($ch);

        if ($orderResp === false || $orderHttp < 200 || $orderHttp >= 300) {
            $payload['viva_debug'] = array(
                'step' => 'create_order',
                'order_url' => $orderUrl,
                'http_code' => $orderHttp,
                'curl_error' => $orderErr,
                'resp_head' => substr((string)$orderResp, 0, 500),
                'payload' => $orderPayload
            );

            $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
                'status' => 'failed',
                'error_message' => 'Create order failed' . ($orderErr ? (': ' . $orderErr) : ''),
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ));

            http_response_code(200);
            echo json_encode(array(
                'ok' => 0,
                'error' => 'Viva create order failed',
                'debug' => $payload['viva_debug']
            ), JSON_UNESCAPED_UNICODE);
            return;
        }

        error_log('[VIVA] orderResp raw=' . substr((string)$orderResp, 0, 500));

        $orderJson = json_decode($orderResp, true);
        $orderCode = (string)($orderJson['orderCode'] ?? $orderJson['OrderCode'] ?? '');

        if ($orderCode === '') {
            $payload['viva_debug'] = array(
                'step' => 'create_order',
                'order_url' => $orderUrl,
                'http_code' => $orderHttp,
                'resp_head' => substr((string)$orderResp, 0, 500),
            );

            $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
                'status' => 'failed',
                'error_message' => 'Missing orderCode',
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ));

            http_response_code(200);
            echo json_encode(array(
                'ok' => 0,
                'error' => 'Viva order invalid',
                'debug' => $payload['viva_debug']
            ), JSON_UNESCAPED_UNICODE);
            return;
        }

        // 6) Update attempt with provider_ref + keep SAME payload wrapper
        $payload['viva'] = array(
            'env' => $vivaEnv,
            'orderCode' => $orderCode,
            'amount_cents' => $amountCents,
        );

        $PaymentAttemptModel->updateByAttemptRef($attemptRef, array(
            'provider_ref' => $orderCode,
            'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ));

        error_log('[VIVA] update provider_ref attempt_ref=' . ($attemptRef ?: 'EMPTY') . ' orderCode=' . ($orderCode ?: 'EMPTY'));

        // 7) Return redirect URL
        echo json_encode(array(
            'ok' => 1,
            'attempt_ref' => $attemptRef,
            'expires_at' => (int)($row['expires_at'] ?? $expiresAt),
            'redirect_url' => $checkoutBase . rawurlencode($orderCode),
        ), JSON_UNESCAPED_UNICODE);
        return;

    } catch (Exception $e) {
        http_response_code(200);
        echo json_encode(array(
            'ok' => 0,
            'error' => 'Could not create attempt',
            'debug' => array('exception' => $e->getMessage())
        ), JSON_UNESCAPED_UNICODE);
        return;
    }
}



function vivaWebhook() {
    $this->isAjax = true;
    header('Content-Type: application/json; charset=utf-8', true);

    $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';

    // ✅ Viva verification (GET)
    if ($method === 'GET') {
        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();
        $option_arr_values = $OptionModel->getAllPairValues();

        $key = (string)($option_arr_values['viva_webhook_key'] ?? '');

        http_response_code(200);
        echo json_encode(['Key' => $key], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ✅ POST: receive webhook event
    $raw = file_get_contents('php://input');
    $ip  = $_SERVER['REMOTE_ADDR'] ?? '';

    error_log('[VIVA_WEBHOOK] HIT method=' . $method . ' ip=' . $ip);
    error_log('[VIVA_WEBHOOK] RAW_LEN=' . strlen((string)$raw));

    // Parse JSON
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        http_response_code(200);
        echo json_encode([
            'ok' => true,
            'note' => 'non-json-or-empty',
            'raw_len' => strlen((string)$raw)
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Extract + log
    $eventTypeId = (int)($data['EventTypeId'] ?? 0);
    $eventData   = $data['EventData'] ?? [];
    $orderCode   = $eventData['OrderCode'] ?? null;
    $transactionId = $eventData['TransactionId'] ?? null;
    $statusId    = (string)($eventData['StatusId'] ?? '');

    error_log('[VIVA_WEBHOOK] eventTypeId=' . $eventTypeId . ' orderCode=' . (string)$orderCode . ' statusId=' . $statusId);

    // Models
    GzObject::loadFiles('Model', 'PaymentAttempt');
    $PaymentAttemptModel = new PaymentAttemptModel();

    // Lookup attempt by provider_ref (OrderCode)
    $attempt = $orderCode ? $PaymentAttemptModel->findByProviderRef($orderCode) : null;

    // Always 2xx for Viva (avoid retries storms)
    if (!$attempt) {
        error_log('[VIVA_WEBHOOK] attempt_lookup provider_ref=' . (string)$orderCode . ' found=0');
        http_response_code(200);
        echo json_encode([
            'ok' => true,
            'attempt_found' => false,
            'eventTypeId' => $eventTypeId,
            'orderCode' => $orderCode,
            'transactionId' => $transactionId,
            'statusId' => $statusId
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    error_log('[VIVA_WEBHOOK] attempt_lookup provider_ref=' . (string)$orderCode . ' found=1 attempt_ref=' . (string)($attempt['attempt_ref'] ?? ''));

    // ✅ Always defined
    $createdBookingId = 0;

    // ===============================
    // Helper: create booking from attempt snapshot (idempotent)
    // ===============================
    $self = $this;

    $createBookingFromAttempt = function(array $attemptRow) use ($self, &$PaymentAttemptModel, &$data) {

    // idempotency
    if (!empty($attemptRow['booking_id'])) {
        return (int)$attemptRow['booking_id'];
    }

    // decode payload_json snapshot
    $payload = [];
    $pj = $attemptRow['payload_json'] ?? '';
    if (is_string($pj) && $pj !== '') {
        $tmp = json_decode($pj, true);
        if (is_array($tmp)) $payload = $tmp;
    }

    // Snapshot POST (try common keys, fallback to payload itself)
    $post = $payload['snapshot'] ?? $payload['post'] ?? $payload['payload'] ?? $payload;

    if (!is_array($post)) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: payload_json has no snapshot array attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? ''));
        return 0;
    }

    // -------------------------
    // ✅ ENSURE EXTRAS ARRAYS + FALLBACK
    // -------------------------
    if (!isset($post['extra_id']) || !is_array($post['extra_id'])) {
        $post['extra_id'] = [];
    }
    if (!isset($post['extra_value']) || !is_array($post['extra_value'])) {
        $post['extra_value'] = [];
    }

    // Normalize extra_id values to ints (in case they are strings)
    if (!empty($post['extra_id'])) {
        $normalized = [];
        foreach ($post['extra_id'] as $eid) {
            $eid = (int)$eid;
            if ($eid > 0) $normalized[] = $eid;
        }
        $post['extra_id'] = $normalized;
    }

    // Fallback: if extra_id missing but extra_value exists, infer selected extras
    if (empty($post['extra_id']) && !empty($post['extra_value'])) {
        $derived = [];
        foreach ($post['extra_value'] as $eid => $val) {
            $eid = (int)$eid;
            if ($eid <= 0) continue;

            // treat non-zero / non-empty as selected
            if ($val === '0' || $val === 0 || $val === '' || $val === null) continue;
            $derived[] = $eid;
        }
        $post['extra_id'] = $derived;
    }

    // -------------------------
    // ✅ BASIC VALIDATION
    // -------------------------
    $carId = (int)($post['car_id'] ?? 0);
    if ($carId <= 0) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: missing car_id in snapshot attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? '') . ' snapshot_keys=' . implode(',', array_keys($post)));
        return 0;
    }

    $pickupStr     = (string)($post['pickup'] ?? '');
    $returnStr     = (string)($post['return'] ?? '');
    $pickupTimeStr = (string)($post['pickup_time'] ?? '');
    $returnTimeStr = (string)($post['return_time'] ?? '');

    if ($pickupStr === '' || $returnStr === '' || $pickupTimeStr === '' || $returnTimeStr === '') {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: missing pickup/return/time attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? ''));
        return 0;
    }

    $pickup_time = explode(':', $pickupTimeStr);
    $return_time = explode(':', $returnTimeStr);
    if (count($pickup_time) < 2 || count($return_time) < 2) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: bad time format attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? ''));
        return 0;
    }

    // Load models needed for booking creation
    GzObject::loadFiles('Model', array('Booking', 'BookingExtra', 'CarDiscount', 'Car', 'Type', 'Location', 'CarGallery'));
    $BookingModel      = new BookingModel();
    $CarDiscountModel  = new CarDiscountModel();
    $BookingExtraModel = new BookingExtraModel();
    $CarModel          = new CarModel();

    // Car
    $car = $CarModel->getI18n($carId, 'sort_by');
    if (empty($car)) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: car not found car_id=' . $carId);
        return 0;
    }

    // Dates
    $sd = Util::dateToTimestamp($self->tpl['option_arr_values']['date_format'], $pickupStr);
    $ed = Util::dateToTimestamp($self->tpl['option_arr_values']['date_format'], $returnStr);
    if (empty($sd) || empty($ed)) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: date parse failed attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? ''));
        return 0;
    }

    $start_date = mktime((int)$pickup_time[0], (int)$pickup_time[1], 0, (int)date('n', $sd), (int)date('j', $sd), (int)date('Y', $sd));
    $end_date   = mktime((int)$return_time[0], (int)$return_time[1], 0, (int)date('n', $ed), (int)date('j', $ed), (int)date('Y', $ed));
    if ($end_date <= $start_date) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: end<=start attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? ''));
        return 0;
    }

    // Server-side pricing (authoritative)
    $params = $post;
    $params['start_date'] = $start_date;
    $params['end_date']   = $end_date;
    $params['payment_plan'] = $attemptRow['payment_plan'] ?? ($post['payment_plan'] ?? 'deposit');

    $prices = $self->calclateBookingPrice($params);

    // Locations
    $pickupLocId    = (int)($post['pickup_location'] ?? 0);
    $returnToPickup = (int)($post['return_to_pickup_location'] ?? 0);
    $returnLocId    = $returnToPickup === 1 ? $pickupLocId : (int)($post['return_location'] ?? 0);

    if ($pickupLocId <= 0 || $returnLocId <= 0) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: missing locations attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? '') .
            ' pickup_location=' . (string)($post['pickup_location'] ?? '') .
            ' return_location=' . (string)($post['return_location'] ?? '') .
            ' return_to_pickup_location=' . (string)($post['return_to_pickup_location'] ?? '')
        );
        return 0;
    }

    // price_id (legacy carResult)
    $priceId = 0;
    if (!empty($post['carResult']) && is_array($post['carResult'])) {
        $first = reset($post['carResult']);
        $priceId = (int)$first;
    }

    // Build booking data
    $b = [];
    $b['status']         = 'confirmed';
    $b['payment_method'] = 'viva';
    $b['booking_ref']    = (string)($attemptRow['attempt_ref'] ?? '');
    $b['booking_number'] = time();

    $b['car_id']   = $carId;
    $b['price_id'] = $priceId;

    $b['start_time']  = $start_date;
    $b['end_time']    = $end_date;
    $b['pickup_date'] = $start_date;
    $b['return_date'] = $end_date;

    $b['pickup_hour']    = (int)$pickup_time[0];
    $b['pickup_minutes'] = (int)$pickup_time[1];
    $b['return_hour']    = (int)$return_time[0];
    $b['return_minutes'] = (int)$return_time[1];

    $b['pickup_location_id'] = $pickupLocId;
    $b['return_location_id'] = $returnLocId;
    $b['pickup_mileage']     = (int)($car['mileage'] ?? 0);

    $b['car_price']     = (float)($prices['car_price'] ?? 0);
    $b['package_price'] = (float)($prices['package_price'] ?? 0);
    $b['tax']           = (float)($prices['tax'] ?? 0);
    $b['age_tax']       = (float)($prices['age_tax'] ?? 0);
    $b['discount']      = (float)($prices['discount'] ?? 0);
    $b['deposit'] = (float)($attemptRow['amount_to_charge'] ?? 0);
	$plan = (string)($attemptRow['payment_plan'] ?? 'deposit');
		if ($plan === 'full') {
    $b['deposit'] = (float)($attemptRow['total_final'] ?? ($prices['total'] ?? 0));
							  }
	$b['extra_price']   = (float)($prices['extra_price'] ?? 0);
    $b['total']         = (float)($prices['total'] ?? 0);

    $amountToCharge = $attemptRow['amount_to_charge'] ?? null;
    if ($amountToCharge === null || $amountToCharge === '') {
        $amountToCharge = ((float)($prices['deposit'] ?? 0) > 0) ? (float)$prices['deposit'] : (float)$prices['total'];
    }
    $b['amount'] = number_format((float)$amountToCharge, 2, '.', '');

    $b['language'] = (int)($self->tpl['select_language']['id'] ?? 0);
    $b['date']     = strtotime(date("Y-m-d"));

    // Whitelist customer fields
    $allowed = [
        'title','first_name','second_name','phone','email','company',
        'address_1','address_2','city','state','zip','country',
        'age','male','additional',
        'flight_number','vessel_name','hotel_name','meeting_place_name',
        'promo_code','payment_plan','package_id'
    ];

    $cust = [];
    foreach ($allowed as $k) {
        if (isset($post[$k])) $cust[$k] = $post[$k];
    }
    $cust['payment_plan'] = $params['payment_plan'];

    $bookingId = $BookingModel->save(array_merge($cust, $b));
    if (empty($bookingId)) {
        error_log('[VIVA_WEBHOOK] createBookingFromAttempt abort: BookingModel->save failed attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? ''));
        return 0;
    }

    // -------------------------
    // ✅ EXTRAS cleanup + insert
    // -------------------------
    $BookingExtraModel->deleteFrom($BookingExtraModel->getTable())
        ->where('booking_id', $bookingId)->execute();

    if (!empty($post['extra_id']) && is_array($post['extra_id'])) {
        $extra_prices = $self->calclateExtraPrices(array_merge($post, $params), (float)($prices['car_price'] ?? 0), $self->tpl['option_arr_values']);

        foreach ($post['extra_id'] as $extra_id) {
            $extra_id = (int)$extra_id;
            if ($extra_id <= 0) continue;

            $row = [];
            $row['extra_id']   = $extra_id;
            $row['booking_id'] = $bookingId;
            $row['price']      = (float)($extra_prices[$extra_id] ?? 0);

            // count: accept even "1", "2", etc.
            if (isset($post['extra_value'][$extra_id]) && $post['extra_value'][$extra_id] !== '' && $post['extra_value'][$extra_id] !== null) {
                $row['count'] = $post['extra_value'][$extra_id];
            }

            $BookingExtraModel->save($row);
        }
    }

    // emails
    $langId = (int)($self->tpl['select_language']['id'] ?? 0);
    $self->sendBookingEmails($bookingId, 'create', 'client', $langId);
    $self->sendBookingEmails($bookingId, 'create', 'admin', $langId);

    // store booking_id into attempt (idempotent)
    $PaymentAttemptModel->updateByAttemptRef($attemptRow['attempt_ref'], [
        'booking_id' => (int)$bookingId
    ]);

    error_log('[VIVA_WEBHOOK] createBookingFromAttempt OK booking_id=' . (int)$bookingId . ' attempt_ref=' . (string)($attemptRow['attempt_ref'] ?? '') .
        ' extras_count=' . (int)count($post['extra_id'])
    );

    return (int)$bookingId;
};


    // If already paid (idempotent)
    if (($attempt['status'] ?? '') === 'paid') {
        // If paid but booking not created yet, create it now
        if (empty($attempt['booking_id'])) {
            $createdBookingId = $createBookingFromAttempt($attempt);
            $attempt = $PaymentAttemptModel->findByAttemptRef($attempt['attempt_ref']) ?: $attempt;
        }

        http_response_code(200);
        echo json_encode([
            'ok' => true,
            'attempt_found' => true,
            'attempt_ref' => $attempt['attempt_ref'] ?? null,
            'orderCode' => $orderCode,
            'note' => 'already-paid',
            'eventTypeId' => $eventTypeId,
            'transactionId' => $transactionId,
            'statusId' => $statusId,
            'booking_id' => (int)($attempt['booking_id'] ?? $createdBookingId ?? 0),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Map webhook -> new status
    $newStatus = null;
    if ($eventTypeId === 1796 && $statusId === 'F') {
        $newStatus = 'paid';
    } elseif ($eventTypeId === 1798) {
        $newStatus = 'failed';
    }

    if ($newStatus !== null) {
        error_log('[VIVA_WEBHOOK] mapping newStatus=' . $newStatus . ' attempt_ref=' . (string)($attempt['attempt_ref'] ?? ''));

        $update = ['status' => $newStatus];
        if ($newStatus === 'paid') {
            $update['paid_at'] = time();
        }

        $PaymentAttemptModel->updateByAttemptRef($attempt['attempt_ref'], $update);

        $chk = $PaymentAttemptModel->findByAttemptRef($attempt['attempt_ref']);
        error_log('[VIVA_WEBHOOK] after_update status=' . (string)($chk['status'] ?? '') . ' paid_at=' . (string)($chk['paid_at'] ?? '') . ' booking_id=' . (string)($chk['booking_id'] ?? ''));

        if ($newStatus === 'paid') {
            $attemptLatest = $PaymentAttemptModel->findByAttemptRef($attempt['attempt_ref']);
            if ($attemptLatest) {
                $createdBookingId = $createBookingFromAttempt($attemptLatest);
                $attempt = $PaymentAttemptModel->findByAttemptRef($attempt['attempt_ref']) ?: $attemptLatest;
            }
        }
    }

    http_response_code(200);
    echo json_encode([
        'ok' => true,
        'attempt_found' => true,
        'attempt_ref' => $attempt['attempt_ref'] ?? null,
        'attempt_status_now' => $attempt['status'] ?? null,
        'eventTypeId' => $eventTypeId,
        'orderCode' => $orderCode,
        'transactionId' => $transactionId,
        'statusId' => $statusId,
        'newStatus' => $newStatus,
        'booking_id' => (int)($attempt['booking_id'] ?? $createdBookingId ?? 0),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}



public function paymentStatus()
{
    $this->isAjax = true;
    header('Content-Type: application/json; charset=utf-8', true);

    $attemptRef = isset($_GET['attempt_ref']) ? trim((string)$_GET['attempt_ref']) : '';

    if ($attemptRef === '') {
        http_response_code(400);
        echo json_encode([
            'ok' => false,
            'error' => 'missing attempt_ref'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    GzObject::loadFiles('Model', 'PaymentAttempt');
    $PaymentAttemptModel = new PaymentAttemptModel();

    $attempt = $PaymentAttemptModel->findByAttemptRef($attemptRef);

    if (!$attempt) {
        http_response_code(404);
        echo json_encode([
            'ok' => false,
            'error' => 'attempt not found'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ✅ Read-only status (no booking creation here)
    http_response_code(200);
    echo json_encode([
        'ok' => true,
        'attempt_ref' => (string)($attempt['attempt_ref'] ?? ''),
        'status' => (string)($attempt['status'] ?? 'pending'),
        'booking_id' => (int)($attempt['booking_id'] ?? 0),
        'paid_at' => (int)($attempt['paid_at'] ?? 0),
        'amount_to_charge' => (float)($attempt['amount_to_charge'] ?? 0),
        'payment_plan' => (string)($attempt['payment_plan'] ?? ''),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}




function booking_form() {
	
	if (session_status() != PHP_SESSION_ACTIVE) { @session_start(); }

		if (!isset($_POST['promo_code']) && !empty($_SESSION['sr_promo_code'])) {
		$_POST['promo_code'] = $_SESSION['sr_promo_code'];
			}

	
	
    GzObject::loadFiles('Model', array('Car', 'CarGallery', 'Extra', 'Location', 'Type', 'Field', 'Option'));
    $CarModel = new CarModel();
    $ExtraModel = new ExtraModel();
    $CarGalleryModel = new CarGalleryModel();
    $LocationModel = new LocationModel();
    $FieldModel = new FieldModel();
    $OptionModel = new OptionModel();
    $TypeModel = new TypeModel();

    $this->tpl['option_i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());

    $column = 'sort_by';
    $this->tpl['car'] = $CarModel->getI18n($_POST['car_id'], $column);

    $this->tpl['type'] = $TypeModel->getI18n($this->tpl['car']['type_id'], $column);

    $this->tpl['pickup_location'] = $LocationModel->getI18n($_POST['pickup_location'], $column);
    $this->tpl['return_location'] = $LocationModel->getI18n($_POST['return_location'], $column);

    $opts = array();
    $opts['car_id'] = $_POST['car_id'];
    $this->tpl['images'] = $CarGalleryModel->getAll($opts);

    $params = array();
    $params['start_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
    $params['end_date']   = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

    // -------- SAFE TIME PARSE (PHP 8 mktime wants int) --------
    $pickup_time = explode(':', (string)($_POST['pickup_time'] ?? '00:00'));
    $return_time = explode(':', (string)($_POST['return_time'] ?? '00:00'));

    $ph = (int)($pickup_time[0] ?? 0);
    $pm = (int)($pickup_time[1] ?? 0);
    $rh = (int)($return_time[0] ?? 0);
    $rm = (int)($return_time[1] ?? 0);

    if ($ph < 0 || $ph > 23) $ph = 0;
    if ($pm < 0 || $pm > 59) $pm = 0;
    if ($rh < 0 || $rh > 23) $rh = 0;
    if ($rm < 0 || $rm > 59) $rm = 0;
    // ---------------------------------------------------------

    $start_date = mktime($ph, $pm, 0, (int)date('n', $params['start_date']), (int)date('j', $params['start_date']), (int)date('Y', $params['start_date']));
    $end_date   = mktime($rh, $rm, 0, (int)date('n', $params['end_date']),   (int)date('j', $params['end_date']),   (int)date('Y', $params['end_date']));

    $this->tpl['pickup_date_time'] = $start_date;
    $this->tpl['return_date_time'] = $end_date;

    $this->tpl['prices'] = $this->calclateBookingPrice(array_merge($params, $_POST));
    $this->tpl['extras'] = $ExtraModel->getExtrasByCar($_POST['car_id'], $params);

    // days / hours
    $hours = ($end_date - $start_date) / 3600;
    $hours = (int)ceil($hours);

    $days = 0;
    if ($hours >= 24) {
        $days = (int)floor($hours / 24);
    }
    $hours = $hours - ($days * 24);

    $this->tpl['days']  = $days;
    $this->tpl['hours'] = $hours;
}


    function extra()
{
    // Load base models always needed
    GzObject::loadFiles('Model', array(
        'Car', 'CarGallery', 'Extra', 'Location', 'Type', 'Field', 'Option'
    ));

    $CarModel        = new CarModel();
    $ExtraModel      = new ExtraModel();
    $CarGalleryModel = new CarGalleryModel();
    $LocationModel   = new LocationModel();
    $FieldModel      = new FieldModel();
    $OptionModel     = new OptionModel();
    $TypeModel       = new TypeModel();

    // -------------------------------------------
    // FEATURE FLAG: packages ON/OFF (hardcoded)
    // -------------------------------------------
    $PACKAGES_ENABLED = false; // <-- κάνε το true όταν θες να ενεργοποιηθούν
    $this->tpl['packages_enabled'] = $PACKAGES_ENABLED ? 1 : 0;

    // --- SAFE TIME PARSER (PHP 8+ mktime requires int) ---
    $parseTime = function ($timeStr) {
        $timeStr = (string)$timeStr;

        $h = 0;
        $m = 0;

        if (strpos($timeStr, ':') !== false) {
            $parts = explode(':', $timeStr);
            $h = isset($parts[0]) ? (int)$parts[0] : 0;
            $m = isset($parts[1]) ? (int)$parts[1] : 0;
        } else {
            $h = (int)$timeStr;
        }

        // clamp
        if ($h < 0 || $h > 23) $h = 0;
        if ($m < 0 || $m > 59) $m = 0;

        return array($h, $m);
    };

    // Dates (timestamps at day level from dateToTimestamp)
    $start_date_timestamp = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
    $end_date_timestamp   = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

    list($ph, $pm) = $parseTime($_POST['pickup_time'] ?? '00:00');
    list($rh, $rm) = $parseTime($_POST['return_time'] ?? '00:00');

    $start_date = mktime(
        $ph, $pm, 0,
        (int)date('n', $start_date_timestamp),
        (int)date('j', $start_date_timestamp),
        (int)date('Y', $start_date_timestamp)
    );

    $end_date = mktime(
        $rh, $rm, 0,
        (int)date('n', $end_date_timestamp),
        (int)date('j', $end_date_timestamp),
        (int)date('Y', $end_date_timestamp)
    );

    // ---------------------------------------------------
    // Packages (feature-flagged) — NO region hardcode
    // ---------------------------------------------------
    $this->tpl['packages'] = array();

    if ($PACKAGES_ENABLED) {

        // Load packages models only when enabled
        GzObject::loadFiles('Model', array('Package', 'PackageCar', 'PackageRegion'));
        $PackageModel       = new PackageModel();
        $PackageCarModel    = new PackageCarModel();
        $PackageRegionModel = new PackageRegionModel();

        // resolve region_id (no hardcode)
        $REGION_ID = 0;

        if (!empty($_POST['region_id'])) {
            $REGION_ID = (int)$_POST['region_id'];
        } elseif (!empty($_POST['pickup_location'])) {
            $pickupBase = $LocationModel->get((int)$_POST['pickup_location']); // base row has region_id
            if (!empty($pickupBase['region_id'])) {
                $REGION_ID = (int)$pickupBase['region_id'];
            }
        }

        // keep for compatibility downstream (NOT enforce)
        if ($REGION_ID > 0) {
            $_POST['region_id'] = $REGION_ID;
        }

        if ($REGION_ID > 0) {

            $opts = array();
            $opts['region_id'] = $REGION_ID;
            $package_region_arr = $PackageRegionModel->getAll($opts);

            $rpackage_id = array();
            foreach ($package_region_arr as $k => $v) {
                $rpackage_id[$v['package_id']] = $v['package_id'];
            }

            if (!empty($rpackage_id)) {

                $opts = array();
                $opts['car_id = :car_id'] = array(':car_id' => $_POST['car_id']);
                $opts["package_id IN ('" . implode("','", $rpackage_id) . "') AND 1>:int"] = array(':int' => 0);
                $package_car_arr = $PackageCarModel->getAll($opts);

                $package_id = array();
                foreach ($package_car_arr as $k => $v) {
                    $package_id[$v['package_id']] = $v['package_id'];
                }

                if (!empty($package_id)) {

                    $opts = array();
                    $opts["id IN ('" . implode("','", $package_id) . "') AND 1>:int"] = array(':int' => 0);
                    $opts["(:start_date BETWEEN from_date AND to_date)"] = array(':start_date' => $start_date);

                    $this->tpl['packages'] = $PackageModel->getI18nAll($opts);

                    // fixed display order (optional)
                    usort($this->tpl['packages'], function ($a, $b) {
                        $order = array(
                            'Basic'        => 0,
                            'Medium'       => 1,
                            'Plus Premium' => 2
                        );
                        $aOrder = $order[$a['description']] ?? 99;
                        $bOrder = $order[$b['description']] ?? 99;
                        return $aOrder <=> $bOrder;
                    });

                    // ensure chronological order
                    $s = $start_date;
                    $e = $end_date;
                    if ($s > $e) {
                        $c = $e; $e = $s; $s = $c;
                    }

                    $res   = Util::getHD($s, $e, $this->tpl['option_arr_values']);
                    $hours = $res['h'];
                    $days  = $res['d'];

                    foreach ($this->tpl['packages'] as $key => $package) {

                        $package_price_arr = array();

                        $startDayMidnight = mktime(0, 0, 0, (int)date('n', $s), (int)date('j', $s), (int)date('Y', $s));
                        $endDayMidnight   = $startDayMidnight + ($days * 86400);

                        for ($i = $startDayMidnight; $i <= $endDayMidnight; $i += 86400) {
                            switch (date('N', $i)) {
                                case 1: $package_price_arr[$i]['dprice'] = $package['monday_dprice'];    $package_price_arr[$i]['hprice'] = $package['monday_hprice'];    break;
                                case 2: $package_price_arr[$i]['dprice'] = $package['tuesday_dprice'];   $package_price_arr[$i]['hprice'] = $package['tuesday_hprice'];   break;
                                case 3: $package_price_arr[$i]['dprice'] = $package['wednesday_dprice']; $package_price_arr[$i]['hprice'] = $package['wednesday_hprice']; break;
                                case 4: $package_price_arr[$i]['dprice'] = $package['thursday_dprice'];  $package_price_arr[$i]['hprice'] = $package['thursday_hprice'];  break;
                                case 5: $package_price_arr[$i]['dprice'] = $package['friday_dprice'];    $package_price_arr[$i]['hprice'] = $package['friday_hprice'];    break;
                                case 6: $package_price_arr[$i]['dprice'] = $package['saturday_dprice'];  $package_price_arr[$i]['hprice'] = $package['saturday_hprice'];  break;
                                case 7: $package_price_arr[$i]['dprice'] = $package['sunday_dprice'];    $package_price_arr[$i]['hprice'] = $package['sunday_hprice'];    break;
                            }
                        }

                        ksort($package_price_arr);

                        $package_price  = 0;
                        $package_hprice = 0;

                        $d = 1;
                        foreach ($package_price_arr as $k => $v) {
                            if ($d <= $days) {
                                $package_price += (float)$v['dprice'];
                                $package_hprice = (float)$v['hprice'];
                            }
                            $d++;
                        }

                        $package_price += $package_hprice * $hours;

                        $this->tpl['packages'][$key]['total']   = $package_price;
                        $this->tpl['packages'][$key]['per_day'] = ($days > 0) ? round($package_price / $days) : 0;
                    }
                }
            }
        }
    }

    // -------------------------------------------
    // Car / Type / Locations / Images
    // -------------------------------------------
    $this->tpl['option_i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());

    $column = 'sort_by';

    $this->tpl['car']  = $CarModel->getI18n($_POST['car_id'], $column);
    $this->tpl['type'] = $TypeModel->getI18n($this->tpl['car']['type_id'], $column);

    $this->tpl['pickup_location'] = $LocationModel->getI18n($_POST['pickup_location'], $column);
    $this->tpl['return_location'] = $LocationModel->getI18n($_POST['return_location'], $column);

    $opts = array();
    $opts['car_id'] = $_POST['car_id'];
    $this->tpl['images'] = $CarGalleryModel->getAll($opts);

    // -------------------------------------------
    // Prices / Extras by Car
    // -------------------------------------------
    $params = array();
    $params['start_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
    $params['end_date']   = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

    $this->tpl['pickup_date_time'] = mktime(
        $ph, $pm, 0,
        (int)date('n', $params['start_date']),
        (int)date('j', $params['start_date']),
        (int)date('Y', $params['start_date'])
    );

    $this->tpl['return_date_time'] = mktime(
        $rh, $rm, 0,
        (int)date('n', $params['end_date']),
        (int)date('j', $params['end_date']),
        (int)date('Y', $params['end_date'])
    );

    $this->tpl['prices'] = $this->calclateBookingPrice(array_merge($params, $_POST));
    $this->tpl['extras'] = $ExtraModel->getExtrasByCar($_POST['car_id'], $params);

    // -------------------------------------------
    // Days / Hours
    // -------------------------------------------
    $s2 = mktime($ph, $pm, 0, (int)date('n', $params['start_date']), (int)date('j', $params['start_date']), (int)date('Y', $params['start_date']));
    $e2 = mktime($rh, $rm, 0, (int)date('n', $params['end_date']),   (int)date('j', $params['end_date']),   (int)date('Y', $params['end_date']));

    $hours = ($e2 - $s2) / 3600;
    $hours = (int)ceil($hours);

    $days = 0;
    if ($hours >= 24) {
        $days = (int)floor($hours / 24);
    }
    $hours = $hours - ($days * 24);

    $this->tpl['days']  = $days;
    $this->tpl['hours'] = $hours;

    // allow submit in checkout()
    $_SESSION['create_booking'] = 1;
}


	/**
     * Εμφάνιση της σελίδας Login για το Manage Booking
     */
    function manage_booking() {
        
    }

   
    function auth_booking() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Booking'));
        $BookingModel = new BookingModel();

        $ref   = isset($_POST['booking_ref']) ? $_POST['booking_ref'] : '';
        $email = isset($_POST['email']) ? $_POST['email'] : '';

        $booking = $BookingModel->authenticate($ref, $email);

        $response = array('status' => 0);

        if ($booking) {
            $_SESSION['customer_booking_id'] = $booking['id'];
            $response['status'] = 1;
            
            // ✅ Εδώ προσθέτουμε το .html στο URL ανακατεύθυνσης
            $response['redirect'] = $this->tpl['nav_base_url'] . 'view-booking.html'; 
        } else {
            $response['message'] = 'Invalid booking details or email.';
        }

        header("Content-Type: application/json");
        echo json_encode($response);
        exit;
    }

    
    function view_booking() {
    // 1. Έλεγχος Session
    if (empty($_SESSION['customer_booking_id'])) {
        Util::redirect($this->tpl['nav_base_url'] . 'manage-booking.html');
    }

    // 2. Φόρτωση Models
    GzObject::loadFiles('Model', array('Booking', 'Option', 'CarGallery'));
    $BookingModel = new BookingModel();
    $OptionModel = new OptionModel();
    $CarGalleryModel = new CarGalleryModel();

    // 3. Λήψη δεδομένων
    $currentLangId = $this->tpl['select_language']['id'];
    $bookingData = $BookingModel->getBookingDetails($_SESSION['customer_booking_id'], $currentLangId);

    if (empty($bookingData)) {
        unset($_SESSION['customer_booking_id']);
        Util::redirect($this->tpl['nav_base_url'] . 'manage-booking.html');
    }

    // 4. Πέρασμα στο View (MANDATORY για να τα δει η PHP στο view file)
    $this->tpl['booking'] = $bookingData;
    $this->tpl['option_arr_values'] = $OptionModel->getAllPairValues();
    $this->tpl['images'] = $CarGalleryModel->getAll(array('car_id' => $bookingData['car_id']));
}


	function carmodelpage()
{

    // 1. Φόρτωση Models
    GzObject::loadFiles('Model', array('Languages', 'Car', 'CarGallery'));

    $LanguagesModel = new LanguagesModel();
    $CarModel       = new CarModel();
    $CarGalleryModel = new CarGalleryModel();

    // 2. Ρύθμιση γλώσσας (mini beforeFilter ΜΟΝΟ για αυτή τη σελίδα)

    // Όλες οι γλώσσες (χρειάζονται στο header για alternate links)
    $this->tpl['languages'] = $LanguagesModel->getAll(array(), 'order');

    // Default γλώσσα
    $default_language = $LanguagesModel->getAll(array('isdefault' => 1), 'order');
    $default_lang_row = !empty($default_language[0]) ? $default_language[0] : null;

    // short_lang από το URL (/de/car/...)
    $uri     = $_SERVER["REQUEST_URI"] ?? '/';
    $uri_arr = explode('/', $uri);
    $short   = isset($uri_arr[1]) ? $uri_arr[1] : null;  // π.χ. 'de', 'fr', κ.λπ.

    // Βρες τη γλώσσα βάσει ?local ή short_lang
    $langRow = null;

    if (!empty($_GET['local'])) {
        $tmp = $LanguagesModel->getAll(array('id' => (int) $_GET['local']), 'order');
        if (!empty($tmp[0])) {
            $langRow = $tmp[0];
        }
    } elseif (!empty($short)) {
        $tmp = $LanguagesModel->getAll(array('short_lang' => $short), 'order');
        if (!empty($tmp[0])) {
            $langRow = $tmp[0];
        }
    }

    if (empty($langRow) && $default_lang_row) {
        $langRow = $default_lang_row;
    }

    if ($langRow) {
        $this->setLanguage($langRow);
    }

    $this->tpl['select_language']  = $this->getLanguage();
    $this->tpl['default_language'] = $default_lang_row;

    $slug = isset($_GET['slug']) ? $_GET['slug'] : null;

    if (empty($slug)) {
        echo "<h1>No car found</h1>";
        return;
    }

    $arr = $CarModel->getAll(array('slug_url' => $slug));
    if (empty($arr[0])) {
        echo "<h1>No car found</h1>";
        return;
    }

    $carBase = $arr[0];

    $car = $CarModel->getI18n($carBase['id']);
    $this->tpl['car'] = $car;

    // 5. Gallery
    $this->tpl['images'] = $CarGalleryModel->getAll(array('car_id' => $car['id']));

    // Debug για i18n
    $langId = (int) ($this->tpl['select_language']['id'] ?? 0);

}


	function regionlocationpage()
{
    // 1) Models
    GzObject::loadFiles('Model', array('Languages', 'Region'));
    $LanguagesModel = new LanguagesModel();
    $RegionModel    = new RegionModel();

    // 2) Languages (mini beforeFilter)
    $this->tpl['languages'] = $LanguagesModel->getAll(array(), 'order');

    $default_language = $LanguagesModel->getAll(array('isdefault' => 1), 'order');
    $default_lang_row = !empty($default_language[0]) ? $default_language[0] : null;

    $uri     = $_SERVER["REQUEST_URI"] ?? '/';
    $uri_arr = explode('/', $uri);
    $short   = isset($uri_arr[1]) ? $uri_arr[1] : null;

    $langRow = null;

    if (!empty($_GET['local'])) {
        $tmp = $LanguagesModel->getAll(array('id' => (int)$_GET['local']), 'order');
        if (!empty($tmp[0])) $langRow = $tmp[0];
    } elseif (!empty($_GET['lang'])) {
        $tmp = $LanguagesModel->getAll(array('short_lang' => $_GET['lang']), 'order');
        if (!empty($tmp[0])) $langRow = $tmp[0];
    } elseif (!empty($short)) {
        $tmp = $LanguagesModel->getAll(array('short_lang' => $short), 'order');
        if (!empty($tmp[0])) $langRow = $tmp[0];
    }

    if (empty($langRow) && $default_lang_row) {
        $langRow = $default_lang_row;
    }

    if ($langRow) $this->setLanguage($langRow);

    $this->tpl['select_language']  = $this->getLanguage();
    $this->tpl['default_language'] = $default_lang_row;

    // 3) slug
    $slug = $_GET['slug'] ?? null;
    if (empty($slug)) {
        echo "<h1>No region found</h1>";
        return;
    }

    // 4) Find region by slug_url_{langId}
    $langId = (int)($this->tpl['select_language']['id'] ?? 0);
    if ($langId <= 0) {
        echo "<h1>No region found</h1>";
        return;
    }

    $slugCol = 'slug_url_' . $langId;

    $arr = $RegionModel->getAll(array($slugCol => $slug));
    if (empty($arr[0])) {
        echo "<h1>No region found</h1>";
        return;
    }

    $regionBase = $arr[0];

    // 5) get i18n full
    $region = $RegionModel->getI18n($regionBase['id']);
    $this->tpl['region'] = $region;

    // 6) ΜΗΝ ΚΑΝΕΙΣ set() - το view θα φορτωθεί “by convention”
    return;
}




    function about_us() {
        GzObject::loadFiles('Model', array('AboutUsPage'));
        $AboutUsPageModel = new AboutUsPageModel();

        $this->tpl['page'] = $AboutUsPageModel->getI18n(1);
    }

    function car_fleet() {
        GzObject::loadFiles('Model', array('OneWay', 'Type', 'Car', 'Location', 'CarGallery', 'CarPrice', 'Field', 'Option', 'CarLocation', 'CarFleetPage'));
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $CarGalleryModel = new CarGalleryModel();
        $CarPriceModel = new CarPriceModel();
        $OneWayModel = new OneWayModel();
        $CarLocationModel = new CarLocationModel();
        $FieldModel = new FieldModel();
        $CarFleetPageModel = new CarFleetPageModel();
        $OptionModel = new OptionModel();

        $opts = array();
        $this->tpl['types'] = $TypeModel->getI18nAll($opts);

        $this->tpl['page'] = $CarFleetPageModel->getI18n(1);

        $this->tpl['option_i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());

        $this->tpl['cars'] = array();

        $opts = array();

        $column = 'sort_by';

        $cars = $CarModel->getI18nAll($opts, $column);

        foreach ($cars as $key => $value) {

            $this->tpl['cars'][$key] = $value;

            $opts = array();

            $opts['car_id'] = $value['id'];

            $type = $TypeModel->getI18n($value['type_id']);

            $this->tpl['cargallery'] = $CarGalleryModel->getAll($opts);
            $this->tpl['cars'][$key]['type'] = $type;
            $this->tpl['cars'][$key]['location'] = $this->tpl['location'];
            $this->tpl['cars'][$key]['cargallery'] = $this->tpl['cargallery'];
        }
    }

    function reservation() {
        
        GzObject::loadFiles('Model', array('Location', 'BookNowPage', 'Type'));
        $LocationModel = new LocationModel();
        $BookNowPageModel = new BookNowPageModel();
        $TypeModel = new TypeModel();

        $this->tpl['page'] = $BookNowPageModel->getI18n(1);

        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);

$column = 'sort_by';

$regionId = null;

if (!empty($_POST['region_id'])) {
    $regionId = (int) $_POST['region_id'];
} elseif (!empty($_SESSION['front_remember']['region_id'])) {
    $regionId = (int) $_SESSION['front_remember']['region_id'];
} elseif (!empty($this->tpl['region_locked'])) {
    $regionId = (int) $this->tpl['region_locked'];
}

$opts = [];
if ($regionId) {
    $opts['region_id'] = $regionId;
}

$this->tpl['location'] = $LocationModel->getI18nAll($opts, $column);

    }




    function rental_policy() {
        GzObject::loadFiles('Model', array('RentalPolicyPage'));
        $RentalPolicyPageModel = new RentalPolicyPageModel();

        $this->tpl['page'] = $RentalPolicyPageModel->getI18n(1);
    }

    function privacy_policy() {
        GzObject::loadFiles('Model', array('PrivacyPolicyPage'));
        $PrivacyPolicyPageModel = new PrivacyPolicyPageModel();

        $this->tpl['page'] = $PrivacyPolicyPageModel->getI18n(1);
    }

    function faqs() {
        GzObject::loadFiles('Model', array('FaqsPage', 'Location'));
        $LocationModel = new LocationModel();
        $FaqsPageModel = new FaqsPageModel();

        $opts = array();
        $column = 'sort_by';
        $this->tpl['location'] = $LocationModel->getI18nAll($opts, $column);

        $this->tpl['page'] = $FaqsPageModel->getI18n(1);
    }


	function support_center() {

	}


	function demo_locpage() {

	 }


		function car_rental_locations()
	{

	}


    function contact_us() {
        GzObject::loadFiles('Model', array('ContactUsPage'));
        $ContactUsPageModel = new ContactUsPageModel();

        $this->tpl['page'] = $ContactUsPageModel->getI18n(1);

        if (!empty($_POST['send_message']) && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['subject']) && !empty($_POST['captcha_question']) && !empty($_POST['message'])) {



            if ($_SESSION['csum'] == $_POST['captcha_question']) {

                GzObject::loadFiles('Model', array('Option'));
                $OptionModel = new OptionModel();
                $option_arr = $OptionModel->getAllPairValues();

                require_once APP_PATH . '/helpers/PHPMailer_5.2.4/class.phpmailer.php';

                $to = $option_arr['notify_email'];
                $subjetc = $_POST['name'] . ' ';

                if (!empty($_POST['phone'])) {
                    $subjetc .= ' ' . $_POST['phone'];
                }

                $message = $_POST['message'];

                try {
                    $mail = new PHPMailer(true); //New instance, with exceptions enabled
                    $mail->CharSet = "UTF-8";
                    //$mail->IsSendmail();  // tell the class to use Sendmail
                    if ($option_arr['send_email'] == 'smtp') {
                        $mail->IsSMTP();
                        //$mail->SMTPDebug = 2;
                        $mail->SMTPAuth = true;                  // enable SMTP authentication
                        $mail->SMTPSecure = 'tls';
                        $mail->Host = $option_arr['smtp_host']; // sets the SMTP server
                        $mail->Port = $option_arr['smtp_port'];                    // set the SMTP port for the GMAIL server
                        $mail->Username = $option_arr['smtp_user']; // SMTP account username
                        $mail->Password = $option_arr['smtp_pass'];
                    }

                    $mail->AddReplyTo($option_arr['notify_email'], "Admin");
                    $mail->From = $_POST['email'];
                    $mail->FromName = $_POST['name'];

                    $mail->AddAddress($to);
                    $mail->AddAddress($_POST['email']);
                    $mail->Subject = $subjetc;
                    $mail->AltBody = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test
                    $mail->WordWrap = 80; // set word wrap
                    $mail->MsgHTML($message);

                    $mail->IsHTML(true); // send as HTML
                    $mail->Send();
                } catch (phpmailerException $e) {
                    echo $e->errorMessage();
                }
            } else {
                $_SESSION['err'] = __('vertification_code_not_correct');
            }
        }
    }

    function site_map() {
        GzObject::loadFiles('Model', array('SiteMapPage'));
        $SiteMapPageModel = new SiteMapPageModel();

        $this->tpl['page'] = $SiteMapPageModel->getI18n(1);
    }
	
	public function error404()
{
    $this->isAjax = false;
    $this->layout = 'front';

    if (!headers_sent()) {
        header("HTTP/1.0 404 Not Found");
    }

    // safety ώστε το view να μην σκάει αν περιμένει $tpl['arr']
    if (empty($this->tpl['arr']) || !is_array($this->tpl['arr'])) {
        $this->tpl['arr'] = array();
    }
    if (empty($this->tpl['arr']['i18n']) || !is_array($this->tpl['arr']['i18n'])) {
        $this->tpl['arr']['i18n'] = array();
    }

    return;
}

	
	

    function location()
{
    GzObject::loadFiles('Model', array('Location', 'Reviews', 'LocationHero', 'Region'));
    $LocationModel      = new LocationModel();
    $ReviewsModel       = new ReviewsModel();
    $LocationHeroModel  = new LocationHeroModel();
    $RegionModel        = new RegionModel();

    $id = 0;

    // ---- Find by slug for current language (ONLY show_to_menu=1) ----
    $slug   = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
    $langId = (int)($this->tpl['select_language']['id'] ?? 3);

    // ✅ FIX: αν το slug έρθει λάθος σαν "de/mietwagen-...." κράτα μόνο το τελευταίο κομμάτι
    $slug = trim($slug, "/");
    if ($slug !== '' && strpos($slug, "/") !== false) {
        $slug = substr($slug, strrpos($slug, "/") + 1);
    }
	
    if ($slug !== '' && $langId > 0) {
        $slugField = 'slug_url_' . $langId;

        $opts = array(
            'show_to_menu' => 1,
            $slugField     => $slug,
        );

        $arr = $LocationModel->getAll($opts);
        if (!empty($arr[0]['id'])) {
            $id = (int)$arr[0]['id'];
        }
    }

    // ---- 404: render error404 view inside front layout ----
    if ($id <= 0) {
        if (!headers_sent()) {
            header("HTTP/1.0 404 Not Found");
        }
        $this->tpl['_content_tpl'] = VIEWS_PATH . 'GzFront/error404.php';
        return;
    }

    // ---- Load full page data ----
    $this->tpl['pickup_location_id'] = $id;
    $this->tpl['arr'] = $LocationModel->getI18n($id);

    // Hero image per location (no default)
    $this->tpl['hero_image_url'] = null;
    $heroRow = $LocationHeroModel->getAll(array('location_id' => $id));
    if (!empty($heroRow[0]['hero_image'])) {
        $filename = basename($heroRow[0]['hero_image']);
        $this->tpl['hero_image_url'] = INSTALL_URL . 'application/web/upload/location_hero/' . $filename;
    }

    $this->tpl['region_locked'] = (int)($this->tpl['arr']['region_id'] ?? 0);
    $this->tpl['region_id']     = $this->tpl['region_locked'];
    $this->tpl['region']        = $RegionModel->getI18n($this->tpl['region_id']);

    $this->tpl['reviews'] = $ReviewsModel->getI18n(1);

    $opts = array();
    $opts['region_id'] = (int)($this->tpl['arr']['region_id'] ?? 0);
    $this->tpl['search_location'] = $LocationModel->getI18nAll($opts, 'sort_by');
}




    function booking() {
        $this->booking_form();

        $_SESSION['create_booking'] = 1;
    }

    function car_checkout() {
        $this->checkout();
    }

    function getPickupByRegion() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Location'));
        $LocationModel = new LocationModel();

        $opts = array();
        if (!empty($_POST['region_id'])) {
            $opts['region_id'] = $_POST['region_id'];
        }
        $column = 'sort_by';
        $this->tpl['location'] = $LocationModel->getI18nAll($opts, $column);
    }

    function getReturnByRegion() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('OneWay', 'Location'));
        $OneWayModel = new OneWayModel();
        $LocationModel = new LocationModel();

        $opts = array();
        $opts['pickup_id = :pickup_id'] = array(':pickup_id' => $_POST['pickup_location']);
        $rutes = $OneWayModel->getAll($opts);

        $lid = array();

        foreach ($rutes as $k => $v) {
            $lid[$v['dropoff_id']] = $v['dropoff_id'];
        }

        $opts = array();
        $opts["id IN ('" . implode("','", $lid) . "') AND 1 > :int"] = array(':int' => 0);
        if (!empty($_POST['region_id'])) {
            $opts['region_id = :region_id'] = array(':region_id' => $_POST['region_id']);
        }
        $column = 'sort_by';
        $this->tpl['location'] = $LocationModel->getI18nAll($opts, $column);
    }

    function checkMinDays() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Location'));
        $LocationModel = new LocationModel();

        $arr = $LocationModel->get($_POST['pickup_location']);

        $status = array();
        $status['status'] = 1;

        $params = array();

        $params['start_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['pickup']);
        $params['end_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['return']);

        $pickup_time = explode(':', $_POST['pickup_time']);
        $return_time = explode(':', $_POST['return_time']);

        $start_date = mktime($pickup_time[0], $pickup_time[1], 0, date('n', $params['start_date']), date('j', $params['start_date']), date('Y', $params['start_date']));
        $end_date = mktime($return_time[0], $return_time[1], 0, date('n', $params['end_date']), date('j', $params['end_date']), date('Y', $params['end_date']));

        $days = ($end_date - $start_date) / 86400;

        if ($days < $arr['minimum_days']) {
            $status['status'] = 0;
            $message = __('minimum_days_message');
            $status['err'] = str_replace("{min}", $arr['minimum_days'], $message);
        }

        header("Content-Type: application/json", true);
        echo json_encode($status);
    }
	
	
}
	