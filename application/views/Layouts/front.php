<!DOCTYPE HTML>
<html class="no-js" lang="<?php echo (!empty($tpl['select_language']['short_lang'])) ? $tpl['select_language']['short_lang'] : 'en'; ?>">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <?php require INSTALL_PATH . 'application/views/GzFront/component/meta.php'; ?>
    <!-- <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0"> -->
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <link rel="icon" sizes="32x32" type="image/x-icon" href="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/'; ?>favicon-32x32.png">
    <link rel="icon" sizes="32x32" type="image/x-icon" href="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/'; ?>favicon-16x16.png">
    <?php require INSTALL_PATH . 'application/views/GzFront/component/head.php'; ?>
    <?php
    foreach ($this->controller->js as $js) {
        echo '<script type="text/javascript" src="' . (isset($js['remote']) && $js['remote'] ? NULL : INSTALL_URL) . $js['path'] . $js['file'] . '"></script>';
    }
    ?>
     <script src="https://develop.carhire-rhodes.com/application/web/js/cookieconsent.js"></script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-PB9NQ7Q');</script>
    <!-- End Google Tag Manager -->

  </head>

  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PB9NQ7Q"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

  <body class="<?php echo !empty($tpl['arr']['id']) ? 'is-location-page' : ''; ?>">


    <div id="container-url-id" style="display: none;"><?php echo INSTALL_URL; ?></div>
    <div id="local-id" style="display:none;"><?php echo !empty($tpl['select_language']['short_lang']) ? $tpl['select_language']['short_lang'] : ''; ?></div>

    <div id="wrapper">
      <?php require (!empty($tpl['_content_tpl']) ? $tpl['_content_tpl'] : $content_tpl); ?>
    </div>
    <?php require INSTALL_PATH . 'application/views/GzFront/component/footer.php'; ?>

     <div class="cookie-consent-banner-open fixed bottom-4 left-4 w-12 h-12 bg-white border border-gray-200 rounded-full shadow-lg flex items-center justify-center cursor-pointer z-[99999] hover:scale-110 transition-transform duration-200">
      <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#002a53" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120.23 122.88" style="enable-background:new 0 0 120.23 122.88" xml:space="preserve"><style type="text/css">.st0{fill-rule:evenodd;clip-rule:evenodd;}</style><g><path class="st0" d="M98.18,0c3.3,0,5.98,2.68,5.98,5.98c0,3.3-2.68,5.98-5.98,5.98c-3.3,0-5.98-2.68-5.98-5.98 C92.21,2.68,94.88,0,98.18,0L98.18,0z M99.78,52.08c5.16,7.7,11.69,10.06,20.17,4.85c0.28,2.9,0.35,5.86,0.2,8.86 c-1.67,33.16-29.9,58.69-63.06,57.02C23.94,121.13-1.59,92.9,0.08,59.75C1.74,26.59,30.95,0.78,64.1,2.45 c-2.94,9.2-0.45,17.37,7.03,20.15C64.35,44.38,79.49,58.63,99.78,52.08L99.78,52.08z M30.03,47.79c4.97,0,8.99,4.03,8.99,8.99 s-4.03,8.99-8.99,8.99c-4.97,0-8.99-4.03-8.99-8.99S25.07,47.79,30.03,47.79L30.03,47.79z M58.35,59.25c2.86,0,5.18,2.32,5.18,5.18 c0,2.86-2.32,5.18-5.18,5.18c-2.86,0-5.18-2.32-5.18-5.18C53.16,61.57,55.48,59.25,58.35,59.25L58.35,59.25z M35.87,80.59 c3.49,0,6.32,2.83,6.32,6.32c0,3.49-2.83,6.32-6.32,6.32c-3.49,0-6.32-2.83-6.32-6.32C29.55,83.41,32.38,80.59,35.87,80.59 L35.87,80.59z M49.49,32.23c2.74,0,4.95,2.22,4.95,4.95c0,2.74-2.22,4.95-4.95,4.95c-2.74,0-4.95-2.22-4.95-4.95 C44.54,34.45,46.76,32.23,49.49,32.23L49.49,32.23z M76.39,82.8c4.59,0,8.3,3.72,8.3,8.3c0,4.59-3.72,8.3-8.3,8.3 c-4.59,0-8.3-3.72-8.3-8.3C68.09,86.52,71.81,82.8,76.39,82.8L76.39,82.8z M93.87,23.1c3.08,0,5.58,2.5,5.58,5.58 c0,3.08-2.5,5.58-5.58,5.58s-5.58-2.5-5.58-5.58C88.29,25.6,90.79,23.1,93.87,23.1z"></path></g></svg>
    </div>

    <!-- new js -->
    <!-- <script src="<?php // echo INSTALL_URL; ?>application/web/js/new/plugins.js"></script>
    <script src="<?php // echo INSTALL_URL; ?>application/web/js/new/designesia.js"></script> -->
    <!-- // new js -->



<script>
/* Calendar overlay functionality  */
(function() {
  document.addEventListener("DOMContentLoaded", function() {

    // --- 1. Language Logic ---
    const GZ_SUPPORTED_LANGS = ['el','es','fr','it','de','nl','pl'];

    function gzDetectLang() {
      const path = window.location.pathname.replace(/^\/+|\/+$/g, '');
      const first = path.split('/')[0];
      if (GZ_SUPPORTED_LANGS.indexOf(first) !== -1) return first;
      return 'en';
    }

    const GZ_CURRENT_LANG = gzDetectLang();

    const GZ_MONTHS = {
      en: ["January","February","March","April","May","June","July","August","September","October","November","December"],
      el: ["Ιανουάριος","Φεβρουάριος","Μάρτιος","Απρίλιος","Μάιος","Ιούνιος","Ιούλιος","Αύγουστος","Σεπτέμβριος","Οκτώβριος","Νοέμβριος","Δεκέμβριος"],
      es: ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"],
      fr: ["Janvier","Février","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","Décembre"],
      it: ["Gennaio","Febbraio","Marzo","Aprile","Maggio","Giugno","Luglio","Agosto","Settembre","Ottobre","Novembre","Dicembre"],
      de: ["Januar","Februar","März","April","Mai","Juni","Juli","August","September","Oktober","November","Dezember"],
      nl: ["januari","februari","maart","april","mei","juni","juli","augustus","september","oktober","november","december"],
      pl: ["styczeń","luty","marzec","kwiecień","maj","czerwiec","lipiec","sierpień","wrzesień","październik","listopad","grudzień"]
    };

    // --- 2. Variables & DOM ---
    const today = new Date();
    const tomorrow = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 1);
    const dayAfter = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 2);

    let pickupInput = document.getElementById("pickup-date");
    let dropoffInput = document.getElementById("dropoff-date");
	
	// ✅ Calendar scope (safe)
let __gzCalendarScope = document;

window.gzCalendarSetScope = function(scopeEl){
  __gzCalendarScope = (scopeEl && scopeEl.querySelector) ? scopeEl : document;

  // always keep valid refs (fallback to document)
  pickupInput  = __gzCalendarScope.querySelector('#pickup-date')  || document.getElementById('pickup-date');
  dropoffInput = __gzCalendarScope.querySelector('#dropoff-date') || document.getElementById('dropoff-date');
};

// default = page
window.gzCalendarSetScope(document);

	
	
    const overlay = document.getElementById("calendar-overlay");
    const btnClose = document.getElementById("close-calendar");
    const monthsCont = document.getElementById("months-container");
    const prevBtn = document.getElementById("prev-month");
    const nextBtn = document.getElementById("next-month");
    const startCell = overlay?.querySelector('.date-cell[data-type="start"]');
    const endCell = overlay?.querySelector('.date-cell[data-type="end"]');

    if (!overlay || !monthsCont) return;

    let backdrop = document.getElementById("calendar-backdrop") || document.createElement("div");
    if (!backdrop.id) { backdrop.id = "calendar-backdrop"; document.body.appendChild(backdrop); }

    let startDate = parseDDMMYYYYSafe(pickupInput?.value) || tomorrow;
    let endDate = parseDDMMYYYYSafe(dropoffInput?.value) || dayAfter;
    let selectingEnd = false;
    let baseMonth = 0;
    const MAX_MONTHS = 16;
    let pointerEl = null;
	let lockXNextOpen = false;


    // --- 3. Helper Functions ---
    function parseDDMMYYYYSafe(v) {
      if (!v) return null;
      const m = v.match(/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/);
      if (!m) return null;
      const d = parseInt(m[1], 10), mo = parseInt(m[2], 10), y = parseInt(m[3], 10);
      const dt = new Date(y, mo - 1, d);
      return (dt && dt.getMonth() === mo - 1) ? dt : null;
    }

    function fmt(d) {
      return String(d.getDate()).padStart(2, "0") + "." +
             String(d.getMonth() + 1).padStart(2, "0") + "." +
             d.getFullYear();
    }
    function parseYMD(s) { const [y, m, d] = s.split("-").map(Number); return new Date(y, m - 1, d); }
    function toYMD(d) { return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`; }

    function clearAllFocus() {
      document.querySelectorAll('.focused-field').forEach(el => el.classList.remove('focused-field', 'spotlight'));
    }

    // ✅ Scroll-lock WITHOUT layout shift (prevents "page jump")
    let __gzScrollLocked = false;
    let __gzPrevPaddingRight = '';
    let __gzPrevOverflow = '';

    function lockBodyScroll() {
      if (__gzScrollLocked) return;
      __gzScrollLocked = true;

      const docEl = document.documentElement;
      const scrollbarW = window.innerWidth - docEl.clientWidth;

      __gzPrevOverflow = document.body.style.overflow || '';
      __gzPrevPaddingRight = document.body.style.paddingRight || '';

      if (scrollbarW > 0) document.body.style.paddingRight = scrollbarW + 'px';
      document.body.style.overflow = 'hidden';
    }

    function unlockBodyScroll() {
      if (!__gzScrollLocked) return;
      __gzScrollLocked = false;

      document.body.style.overflow = __gzPrevOverflow;
      document.body.style.paddingRight = __gzPrevPaddingRight;
    }

    function closeCalendar() {
      overlay.classList.remove("active");
      backdrop.classList.remove("active");
      overlay.style.pointerEvents = "none"; // disable instant click

      if (pointerEl) pointerEl.style.display = 'none';
      clearAllFocus();

      // ✅ restore body scroll without jump
      unlockBodyScroll();

      setTimeout(() => {
        if (!overlay.classList.contains("active")) {
          overlay.style.display = "none";
          backdrop.style.display = "none";
        }
      }, 300);

      selectingEnd = false;
    }
	
	// Close calendar when clicking OUTSIDE the calendar
document.addEventListener('click', function(e) {
  if (!overlay || !overlay.classList.contains('active')) return;

  // Αν το click ΔΕΝ είναι μέσα στο calendar overlay -> κλείσε
  if (!overlay.contains(e.target)) {
    closeCalendar();
  }
}, true);


    function positionOverlay(anchor) {
      overlay.style.display = "block";
      overlay.style.visibility = "hidden";

      requestAnimationFrame(() => {
        if (window.innerWidth >= 768) {
          const rect = anchor.getBoundingClientRect();
          const overlayHeight = overlay.offsetHeight;
          const overlayWidth = overlay.offsetWidth;
          overlay.style.position = "fixed";

          const spaceBelow = window.innerHeight - rect.bottom;
          const spaceAbove = rect.top;
          let isAbove = (spaceBelow < overlayHeight && spaceAbove > overlayHeight);

          let top = isAbove ? rect.top - overlayHeight - 10 : rect.bottom + 10;
          let left = Math.max(10, Math.min((rect.left + rect.width / 2) - (overlayWidth / 2), window.innerWidth - overlayWidth - 10));

if (lockXNextOpen && overlay.style.left) {
  const prevLeft = parseFloat(overlay.style.left);
  if (!Number.isNaN(prevLeft)) left = prevLeft;
}


          overlay.style.top = top + "px";
          overlay.style.left = left + "px";
          showPointerAdjusted(anchor, isAbove);
        } else {
          overlay.style.top = "0";
          overlay.style.left = "0";
          overlay.style.position = "fixed";
          if (pointerEl) pointerEl.style.display = 'none';
        }

        overlay.style.visibility = "visible";
        overlay.classList.add("active");
      });
    }

    function showPointerAdjusted(anchor, isAbove) {
      if (window.innerWidth < 768) return;
      if (!pointerEl) {
        pointerEl = document.createElement('div');
        pointerEl.className = 'input-pointer';
        document.body.appendChild(pointerEl);
      }
      const r = anchor.getBoundingClientRect();
      pointerEl.style.position = 'fixed';
      pointerEl.style.left = (r.left + r.width / 2 - 8) + 'px';
      pointerEl.style.top = isAbove ? (r.top - 12) + 'px' : (r.bottom + 2) + 'px';
      pointerEl.style.transform = isAbove ? 'rotate(180deg)' : 'none';
      pointerEl.style.display = 'block';
      pointerEl.style.zIndex = "10001";
    }

    function openOverlay(anchor) {
      if (!anchor) return;

      const isMobile = window.innerWidth < 768;
      const isAlreadyActive = overlay.classList.contains("active");

      // ✅ lock body scroll without layout shift
      lockBodyScroll();

      clearAllFocus();

      const wrapper = anchor.parentElement;
      if (wrapper) wrapper.classList.add('focused-field', 'spotlight');

      if (!isMobile) {
        backdrop.style.display = "block";
        requestAnimationFrame(() => backdrop.classList.add("active"));
      } else {
        backdrop.style.display = "none";
      }

      // Critical point: If it is already open on mobile, DO NOT rebuild/reinstall
      if (!(isMobile && isAlreadyActive)) {
        buildCalendar();
        positionOverlay(anchor);
      }

      selectingEnd = (anchor.id === 'dropoff-date');
      if (selectingEnd) disableBeforeStart();

      // Update the UI so the user knows they are now selecting Drop-off
      highlightRange();
    }

    function buildCalendar() {
      monthsCont.innerHTML = "";
      const isMobile = window.innerWidth < 768;
      const count = isMobile ? MAX_MONTHS : 2;

      // Selecting month names based on language
      const langMonths = GZ_MONTHS[GZ_CURRENT_LANG] || GZ_MONTHS['en'];

      for (let i = 0; i < count; i++) {
        const idx = today.getMonth() + baseMonth + i;
        const m = new Date(today.getFullYear(), idx, 1);
        const yr = m.getFullYear(), mo = m.getMonth();

        const divM = document.createElement("div");
        divM.className = "month";
        divM.innerHTML = `<div class="month-name">${langMonths[mo]} ${yr}</div><div class="days-grid"></div>`;
        const grid = divM.querySelector(".days-grid");

        const shift = (new Date(yr, mo, 1).getDay() + 6) % 7;
        for (let b = 0; b < shift; b++) {
          const pad = document.createElement("div");
          pad.className = "day-cell disabled";
          grid.appendChild(pad);
        }

        const daysCount = new Date(yr, mo + 1, 0).getDate();
        for (let d = 1; d <= daysCount; d++) {
          const cell = document.createElement("div");
          cell.className = "day-cell";
          cell.textContent = d;
          const ds = toYMD(new Date(yr, mo, d));
          cell.dataset.date = ds;
          if (parseYMD(ds) < tomorrow) cell.classList.add("disabled");
          cell.addEventListener("click", onDayClick);
          grid.appendChild(cell);
        }

        monthsCont.appendChild(divM);
      }

      highlightRange();
    }

    function onDayClick(e) {
      const d = parseYMD(e.currentTarget.dataset.date);
      if (d < tomorrow) return;

      if (!selectingEnd) {
        startDate = d; endDate = d; selectingEnd = true;
        updateInputs(); highlightRange();
        setTimeout(() => {
  lockXNextOpen = true;   // κράτα το ίδιο X στο επόμενο άνοιγμα
  openOverlay(dropoffInput);
}, 50);

      } else {
        if (d <= startDate) {
          startDate = d; endDate = d; updateInputs(); highlightRange();
        } else {
          endDate = d; updateInputs(); highlightRange(); closeCalendar();
        }
      }
    }
	
	
	// ---- Hover preview for dropoff (desktop only) ----
monthsCont.addEventListener("mouseover", (e) => {
  if (!selectingEnd || window.innerWidth < 768) return;

  // καθάρισε προηγούμενο preview
  overlay.querySelectorAll(".day-cell.preview").forEach(c => {
    c.classList.remove("preview", "in-range", "end");
  });

  const cell = e.target.closest(".day-cell[data-date]:not(.disabled)");
  if (!cell) return;

  const hoverDate = parseYMD(cell.dataset.date);
  if (hoverDate <= startDate) return;

  overlay.querySelectorAll(".day-cell[data-date]").forEach(c => {
    const d = parseYMD(c.dataset.date);
    if (d > startDate && d <= hoverDate) {
      c.classList.add("in-range", "preview");
    }
  });

  cell.classList.add("end", "preview");
});

monthsCont.addEventListener("mouseleave", () => {
  if (window.innerWidth < 768) return;

  // γύρνα στο “κανονικό” highlight (start/end + πραγματικό range)
  overlay.querySelectorAll(".day-cell.preview").forEach(c => {
    c.classList.remove("preview", "in-range", "end");
  });
  highlightRange();
});
	

    function highlightRange() {
      overlay.querySelectorAll(".day-cell").forEach(c => c.classList.remove("start", "end", "in-range"));
      overlay.querySelectorAll(".day-cell[data-date]").forEach(c => {
        const d = parseYMD(c.dataset.date);
        if (d.getTime() === startDate.getTime()) c.classList.add("start");
        if (d.getTime() === endDate.getTime()) c.classList.add("end");
        if (d > startDate && d < endDate) c.classList.add("in-range");
      });

      if (startCell?.querySelector(".date-value")) startCell.querySelector(".date-value").textContent = fmt(startDate);
      if (endCell?.querySelector(".date-value")) endCell.querySelector(".date-value").textContent = fmt(endDate);
    }

    function updateInputs() {
      if (pickupInput) pickupInput.value = fmt(startDate);
      if (dropoffInput) dropoffInput.value = fmt(endDate);
    }

    function disableBeforeStart() {
      overlay.querySelectorAll(".day-cell[data-date]").forEach(c => {
        if (parseYMD(c.dataset.date) < tomorrow) c.classList.add("disabled");
      });
    }

    // --- 4. Event Listeners ---
    if (btnClose) btnClose.addEventListener("click", (e) => { e.preventDefault(); closeCalendar(); });
    backdrop.addEventListener("click", closeCalendar);

    if (prevBtn) prevBtn.addEventListener("click", () => { baseMonth = Math.max(0, baseMonth - 1); buildCalendar(); });
    if (nextBtn) nextBtn.addEventListener("click", () => { baseMonth = Math.min(MAX_MONTHS - 2, baseMonth + 1); buildCalendar(); });

    document.addEventListener("click", function (e) {
  const target = e.target.closest('#pickup-date, #dropoff-date, #pickup-trigger, #dropoff-trigger');
  if (!target) return;

  // ✅ respect current scope (modal vs page)
  const scope = (typeof __gzCalendarScope !== 'undefined' && __gzCalendarScope) ? __gzCalendarScope : document;

  // αν είμαστε σε modal scope, αγνόησε clicks εκτός modal
  if (scope !== document && scope !== document.documentElement && !scope.contains(target)) return;

  openOverlay(target.id.includes('pickup') ? pickupInput : dropoffInput);
}, true);


    document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeCalendar(); });
    overlay.addEventListener("click", (e) => e.stopPropagation());

    updateInputs();
  });
})();
</script>


<script>
  const toggleButtons = document.querySelectorAll('.flex.bg-\\[\\#F1F5F9\\] button');

  toggleButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      // Remove active style from all
      toggleButtons.forEach(b => {
        b.classList.remove('bg-[#148A96]', 'text-white', 'shadow-sm');
        b.classList.add('text-[#142A41]');
      });
      // Add active style to the clicked button
      btn.classList.add('bg-[#148A96]', 'text-white', 'shadow-sm');
      btn.classList.remove('text-[#142A41]');
    });
  });


  // destination slider
    document.addEventListener('DOMContentLoaded', function () {
      const destinationSwiper = new Swiper(".destination-swiper", {
        slidesPerView: 1.2,      // Shows a bit of the next slide so users know it's scrollable
        spaceBetween: 20,
        centeredSlides: false,
        navigation: {
          nextEl: ".dest-next",
          prevEl: ".dest-prev",
        },
        breakpoints: {
          640: { slidesPerView: 2, spaceBetween: 24 },
          1024: { slidesPerView: 4, spaceBetween: 24 } // 4 cards in desktop
        },
      });
    });


  document.querySelectorAll('.faq-item').forEach(item => {
    item.addEventListener('click', () => {
      const answer = item.querySelector('.faq-answer');
      const icon = item.querySelector('.faq-icon');

      // close everything else (Accordion effect)
      document.querySelectorAll('.faq-item').forEach(otherItem => {
        if (otherItem !== item) {
          otherItem.querySelector('.faq-answer').style.maxHeight = null;
          otherItem.querySelector('.faq-icon').style.transform = 'rotate(0deg)';
        }
      });

      // Open / Close the current item
      if (answer.style.maxHeight) {
        answer.style.maxHeight = null;
        icon.style.transform = 'rotate(0deg)';
      } else {
        answer.style.maxHeight = answer.scrollHeight + "px";
        icon.style.transform = 'rotate(180deg)';
      }
    });
  });

  const testimonialSwiper = new Swiper(".testimonial-swiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    centeredSlides: true,
    loop: true,
    pagination: {
      el: ".testimonial-pagination",
      clickable: true,
    },
    breakpoints: {
      768: { slidesPerView: 2, centeredSlides: false },
      1024: { slidesPerView: 3, centeredSlides: false }
    }
  });
</script>

<script>
     function isSame($form){ return $form.find('#return-switch').prop('checked'); }
  function setSameHidden($form){
    let $h = $form.find('input[name="return_to_pickup_location"]');
    if (!$h.length){ $h = $('<input type="hidden" name="return_to_pickup_location" value="1">').appendTo($form); }
    $h.val(isSame($form) ? '1' : '0');
  }
  function syncHiddenIds($form){
    $form.find('#pickup_id').val($form.find('#pickup_location').val() || '');
    $form.find('#return_id').val($form.find('#return_location').val() || '');
  }
  function applyReturnUI($form){
    const $retCol = $form.find('#return-location-col');
    const $puCol  = $form.find('#pickup-location-col');
    if (isSame($form)){
      $retCol.addClass('d-none');
      $puCol.removeClass('col-md-6').addClass('col-md-12');
      const v = $form.find('#pickup_location').val();
      $form.find('#return_location').prop('disabled', true).val(v).trigger('change.select2');
      $form.find('#return_id').val(v || '');
    } else {
      $retCol.removeClass('d-none');
      $puCol.removeClass('col-md-12').addClass('col-md-6');
      $form.find('#return_location').prop('disabled', false).prop('required', true);
    }
  }
  function normalizeAndSelectFirstValid($ret){
    const isPlaceholder = function(){
      const $o = $(this);
      const v  = $o.attr('value');
      const t  = ($o.text()||'').toLowerCase().trim();
      if ($o.is(':disabled') || $o.attr('disabled')) return true;
      if ($o.data('placeholder')) return true;
      if (!v || v === '' || v === '-1' || v === '0') return true;
      if (/^select/.test(t) || t.includes('select location')) return true;
      if (/^-+$/.test(t)) return true;
      return false;
    };
    $ret.find('option').filter(isPlaceholder).prop('selected', false);
    const firstValid = $ret.find('option').filter(function(){ return !isPlaceholder.call(this); }).first().val();
    if (!$ret.val() && firstValid) $ret.val(firstValid);
  }
  function reinitSelect2($ret){
    if (!$.fn.select2) return;
    const $modal = $ret.closest('.modal');
    const parent = $modal.length ? $modal : $(document.body);
    if ($ret.data('select2')) $ret.select2('destroy');
    $ret.select2({ minimumResultsForSearch: 0, width: '100%', dropdownParent: parent })
        .on('select2:open', function(){
          setTimeout(() => {
            const dd = document.querySelector('.select2-container--open .select2-dropdown');
            if (dd && !dd.querySelector('.dropdown-label')) {
              const el = document.createElement('div');
              el.className = 'dropdown-label';
              el.innerText = 'Return Location';
              dd.insertBefore(el, dd.firstChild);
            }
          }, 0);
        });
  }
  function reloadReturnOptionsAndSelectFirst($form, cb){
    const server = $("#container-url-id").text() || '';
    const local  = $("#local-id").text() || '';
    setSameHidden($form);
    syncHiddenIds($form);

    $.ajax({
      type: "POST",
      data: $form.serialize(),
      url:  server + "load.php?controller=GzFront&action=getReturnByRegion&local=" + local,
      success: function(res){
        const $wrap = $form.find('#gz-js-return-location-pu');
        $wrap.html(res);

        let $ret = $wrap.find('select').first();
        if (!$ret.length){ if (typeof cb === 'function') cb(); return; }

        $ret.attr('id','return_location').attr('name','return_location');

        normalizeAndSelectFirstValid($ret);
        reinitSelect2($ret);

        $ret.prop('disabled', false).trigger('change');

        $form.find('#return_id').val($ret.val() || '');

        if (typeof cb === 'function') cb();
      }
    });
  }
    </script>

      <!-- Calendar Overlay -->
    <div id="calendar-overlay">
      <div class="calendar-header">
        <a href="#" id="close-calendar">&#8592; Choose dates</a>
      </div>
      <div class="custom-date-row">
        <div class="date-cell active" data-type="start">
          <div class="date-label">Παραλαβή</div>
          <div class="date-value">– –</div>
        </div>
        <div class="date-cell" data-type="end">
          <div class="date-label">Επιστροφή</div>
          <div class="date-value">– –</div>
        </div>
      </div>
      <div class="weekdays-row hidden">
        <div>Δε</div><div>Τρ</div><div>Τε</div><div>Πέ</div>
        <div>Πα</div><div>Σά</div><div>Κυ</div>
      </div>
      <div class="desktop-nav p-1">
        <button id="prev-month">&#8249;</button>
        <div>Choose dates</div>
        <button id="next-month">&#8250;</button>
      </div>
      <div class="months-container p-1" id="months-container"></div>
    </div>
    <!-- Calendar Overlay -->
  </body>
</html>