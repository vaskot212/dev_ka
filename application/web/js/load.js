// SAFETY: ensure gz$ exists
if (typeof window.gz$ === 'undefined') {
  window.gz$ = window.jQuery;
  }

// ===============================
// Pickup Location Type-Search (AJAX)
// NO select2 – keeps hidden <select> for backend + existing change handlers
// ===============================
window.gzInitPickupTypeSearch = function () {
  var $ = window.gz$ || jQuery;

  function getLocationIcon(type) {
    switch (type) {
      case 'airport': return 'bi-airplane';
      case 'port':    return 'bi-water';
      case 'hotel':   return 'bi-building';
      default:        return 'bi-geo-alt';
    }
  }

  var $wrap     = $('#pickup-type-search');
  var $input    = $('#pickup_location_search');
  var $menu     = $('#pickup_suggestions');
  var $select   = $('#pickup_location');
  var $pickupId = $('#pickup_id');
  var $regionId = $('#region_id');

  if (!$wrap.length || !$input.length || !$menu.length || !$select.length) return;

  // prevent double bind (AJAX safety)
  if ($wrap.data('pickupBound')) return;
  $wrap.data('pickupBound', true);

  // endpoint
  var serverBase = ($('#server-id').text() || '').trim();
  var endpoint   = (serverBase || '') + 'load.php?controller=GzFront&action=getPickupLocations';

  // --- local (SAFE) ---
  var local = '';
  try {
    var u = new URL(window.location.href);
    local = (u.searchParams.get('local') || '').trim();
  } catch (e) {}
  if (!local) local = ($('#server-id').attr('data-local') || '').trim();
  if (!local) {
    var $lf = $('[name="local"]').first();
    if ($lf.length) local = String($lf.val() || '').trim();
  }
  // --------------------

  var debounceT = null;
  var activeXhr = null;
  var lastQ = '';

  // keyboard state
  var activeIndex = -1;

  function hideMenu() {
    $menu.removeClass('show').hide().empty();
    activeIndex = -1;
  }

  function positionMenu() {
    if (!$input.length || !$menu.length) return;

    var rect = $input[0].getBoundingClientRect();

    $menu.css({
  position: 'absolute',
  top: 'calc(100% + 6px)',
  left: 0,
  right: 0,
  width: 'auto',
  zIndex: 999999
});

  }

  function showMenu() {
    positionMenu();
    $menu.addClass('show').show();
  }

  function esc(s) {
    return String(s)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function renderNoResults() {
    // κρατάμε layout, αλλά no results (δεν είναι επιλογή)
    $menu.html(
      '<div class="p-2 border border-slate-200 bg-white rounded-2xl shadow-[0_16px_40px_-12px_rgba(0,0,0,0.25)]">' +
        '<div class="px-4 py-3 text-sm text-slate-500">No results</div>' +
      '</div>'
    );
    showMenu();
    activeIndex = -1;
  }

  // ✅ FIX: τα items σου είναι buttons με data-id
  function getItems() {
    return $menu.find('button[type="button"][data-id]');
  }

  function setActive(index) {
  var $items = getItems();
  if (!$items.length) return;

  if (index < 0) index = $items.length - 1;
  if (index >= $items.length) index = 0;

  activeIndex = index;

  // remove previous highlight
  $items
    $items
  .removeClass('gz-active')
  .attr('aria-selected', 'false')
  .css({ background: '', outline: '', outlineOffset: '' });


  // apply highlight on active
  var $active = $items.eq(activeIndex);
  $active
  .addClass('gz-active')
  .attr('aria-selected', 'true')
  .css({ background: '#F1F5F9', outline: '2px solid rgba(0,122,255,.15)', outlineOffset: '0' });


  // ensure visible in scroll container
  var menuTop = $menu.scrollTop();
  var menuBottom = menuTop + $menu.outerHeight();
  var itemTop = $active.position().top + menuTop;
  var itemBottom = itemTop + $active.outerHeight();

  if (itemBottom > menuBottom) {
    $menu.scrollTop(itemBottom - $menu.outerHeight());
  } else if (itemTop < menuTop) {
    $menu.scrollTop(itemTop);
  }
}


  function escRe(s) {
    return String(s).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }

  function boldMatch(text, q) {
    text = String(text || '');
    q = String(q || '').trim();
    if (!q) return esc(text);

    var safe = esc(text);
    var re = new RegExp('(' + escRe(q) + ')', 'ig');

    return safe.replace(re, '<strong class="fw-bold">$1</strong>');
  }

  var LOCATION_ICONS = {
    airport: `
      <svg width="20" height="20" viewBox="0 0 490 490" fill="currentColor" aria-hidden="true">
        <path d="M405.709,91.159c-27.928,7.882-84.922,32.9-138.313,55.853L157.153,51.899c-2.061-1.777-4.874-2.405-7.494-1.672
          l-43.865,12.268c-2.407,0.673-4.371,2.418-5.322,4.729c-0.953,2.312-0.787,4.932,0.449,7.106l66.225,116.528
          c-38.508,17.076-73.339,32.747-97.836,43.826l-29.869-38.497c-0.944-1.216-2.532-1.741-4.015-1.327L2.77,203.996
          c-1.076,0.3-1.964,1.06-2.428,2.076c-0.464,1.016-0.456,2.185,0.021,3.195l56.828,120.171c0.79,1.669,2.669,2.527,4.448,2.03
          c0,0,283.285-79.235,377.712-105.646c36.806-10.294,58.373-48.611,48.079-85.416
          C477.293,104.157,439.846,81.525,405.709,91.159z"/>
        <path d="M370.603,440.074H119.397c-8.971,0-16.244-7.272-16.244-16.244c0-8.971,7.273-16.244,16.244-16.244h251.206
          c8.972,0,16.244,7.273,16.244,16.244C386.847,432.802,379.575,440.074,370.603,440.074z"/>
      </svg>
    `,
    port: `
      <svg width="20" height="20" viewBox="0 0 204.851 204.851" fill="currentColor" aria-hidden="true">
        <path d="M139.518 128.595l16.834 16.336s-20.644 29.877-42.725 30.473V70.932c14.694-4.797 25.402-18.182 25.402-34.117 0-20.009-16.697-36.218-37.273-36.218-20.615 0-37.312 16.209-37.312 36.208 0 15.671 10.376 28.929 24.748 33.961v104.277c-26.643-1.837-42.061-27.474-42.061-27.474l17.997-17.41L0 120.505l9.887 63.301 17.362-16.795c15.036 12.105 32.017 37.244 72.876 37.244 51.332-1.309 63.184-28.939 76.344-39.804l18.993 18.514 9.389-63.907-65.333 9.537z"/>
      </svg>
    `,
    hotel: `
      <svg width="16" height="16" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
        <path d="M393.892 120.137V0H118.109v120.136H0V512h118.109h30.417h35.994h142.961h35.994h30.417H512V120.137H393.892zM118.109 481.583H30.417V150.555h87.692v331.028zm122.683 0h-25.855v-70.117h25.855v70.117zm56.272 0h-25.855v-70.117h25.855v70.117zM363.475 120.136v361.447h-35.994V381.049H184.52v100.534h-35.994V120.137V30.417h214.948v89.719zm118.108 361.447h-87.691V150.555h87.691v331.028z"/>
        <path d="M269.745 62.345v31.6h-27.49v-31.6h-30.417v93.617h30.417v-31.6h27.49v31.6h30.417V62.345z"/>
        <rect x="184.521" y="187.766" width="30.417" height="35.821"/>
        <rect x="240.793" y="187.766" width="30.417" height="35.821"/>
        <rect x="297.065" y="187.766" width="30.417" height="35.821"/>
        <rect x="184.521" y="251.308" width="30.417" height="35.821"/>
        <rect x="240.793" y="251.308" width="30.417" height="35.821"/>
        <rect x="297.065" y="251.308" width="30.417" height="35.821"/>
        <rect x="184.521" y="314.849" width="30.417" height="35.821"/>
        <rect x="240.793" y="314.849" width="30.417" height="35.821"/>
        <rect x="297.065" y="314.849" width="30.417" height="35.821"/>
      </svg>
    `,
    default: `
      <svg width="20" height="20" viewBox="0 0 17 17" fill="currentColor" aria-hidden="true">
        <g transform="translate(3,0)">
          <path d="M5.469 0.021C2.453 0.021 0.009 2.317 0.009 5.151c0 .732.166 1.428.458 2.057l5.002 8.668 5-8.668c.294-.629.459-1.324.459-2.057 0-2.835-2.444-5.13-5.459-5.13z"/>
          <path d="M7.979 5.504c0 1.376-1.108 2.492-2.479 2.492-1.367 0-2.477-1.116-2.477-2.492 0-1.373 1.109-2.49 2.477-2.49 1.37 0 2.479 1.117 2.479 2.49z"/>
        </g>
      </svg>
    `
  };

  function getLocationIconSvg(type) {
    return LOCATION_ICONS[type] || LOCATION_ICONS.default;
  }

  function renderItems(items) {
    if (!items || !items.length) {
      renderNoResults();
      return;
    }

    activeIndex = -1;

    var html = '';
    var lim = Math.min(items.length, 25);

    for (var i = 0; i < lim; i++) {
      var it = items[i];
      var region = (it.region_name || '').trim();
      var iconSvg = getLocationIconSvg(it.location_type);

      html +=
        '<button type="button" ' +
          'class="w-full cursor-pointer text-left px-4 py-3 flex items-start gap-3 hover:bg-slate-50 active:bg-slate-100 transition rounded-xl" ' +
          'role="option" aria-selected="false" ' +
          'data-id="' + esc(it.id) + '" ' +
          'data-region="' + esc(it.region_id) + '">' +

            '<span class="mt-0.5 text-slate-500 shrink-0 w-5 h-5 flex items-center justify-center">' +
              iconSvg +
            '</span>' +

            '<span class="min-w-0 flex-1">' +
              '<span class="block font-bold text-[#142A41] text-sm leading-5 truncate">' + boldMatch(it.name, lastQ) + '</span>' +
              (region ? '<span class="block text-xs text-slate-500 leading-4 truncate mt-0.5">' + esc(region) + '</span>' : '') +
            '</span>' +

        '</button>';
    }

    $menu
      .removeClass('hidden')
      .addClass('block')
      .html(
        '<div class="p-2 border border-slate-200 bg-white rounded-2xl shadow-[0_16px_40px_-12px_rgba(0,0,0,0.25)]">' +
          html +
        '</div>'
      );

    showMenu();
	activeIndex = -1;
  }

  function doSearch(q) {
    q = (q || '').trim();
    if (q.length < 1) { hideMenu(); return; }

    if (q === lastQ) return;
    lastQ = q;

    if (activeXhr && activeXhr.readyState !== 4) {
      try { activeXhr.abort(); } catch (e) {}
    }

    var data = local ? { q: q, local: local } : { q: q };

    activeXhr = $.ajax({
      url: endpoint,
      type: 'GET',
      dataType: 'json',
      cache: false,
      data: data,
      headers: { "X-Requested-With": "XMLHttpRequest" },
      success: function (rows) {
        renderItems(rows);
      },
      error: function (xhr, status) {
        if (status === 'abort') return;
        renderNoResults();
      }
    });
  }

  // typing -> debounce -> ajax
  $input.off('input.pickupTS').on('input.pickupTS', function () {
    var q = $input.val();
    clearTimeout(debounceT);
    debounceT = setTimeout(function () {
      doSearch(q);
    }, 200);
  });

  // ✅ FIX: click select (works with our <button ... data-id data-region>)
  $menu.off('click.pickupTS').on('click.pickupTS', 'button[type="button"][data-id]', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var $btn  = $(this);
var id    = String($btn.attr('data-id') || '');
var rId   = String($btn.attr('data-region') || '');

var title  = ($btn.find('span.block.font-bold').first().text() || '').trim();
var region = ($btn.find('span.block.text-xs').first().text() || '').trim();
var name   = title + (region ? ', ' + region : '');


    // visible input
    $input.val(name);

    // hidden fields
    if ($pickupId.length) $pickupId.val(id).trigger('change');
    if ($regionId.length) $regionId.val(rId);

    // ensure option exists in hidden select
    if (!$select.find('option[value="' + id.replace(/"/g, '\\"') + '"]').length) {
      $select.append('<option value="' + esc(id) + '">' + esc(name) + '</option>');
    }

    // IMPORTANT: keep existing flow
    $select.val(id).trigger('change');

    console.log('[PICKUP SELECTED]', { id: id, region_id: rId, name: name });
	
	// 🔄 RESET return location when pickup changes (NO mode)
try {
  // clear hidden return id
  const returnId = document.getElementById('return_id');
  if (returnId) returnId.value = '';

  // clear hidden return_location input
  const hiddenReturn = document.querySelector('input#return_location[type="hidden"]');
  if (hiddenReturn) hiddenReturn.value = '';

  // reset Tailwind UI label (translated)
const returnLabel = document.getElementById('return_location_label');
if (returnLabel) {
  // αν έχεις βάλει data-default στο HTML, παίρνει πάντα τη σωστή μετάφραση
  returnLabel.textContent = returnLabel.getAttribute('data-default') || returnLabel.textContent;
}


  // optional: close dropdown if open
  if (typeof window.closeReturnDropdown === 'function') {
    window.closeReturnDropdown();
  }
} catch (e) {}

	
	
	
	
	// ✅ If user is on "NO" (different return), refresh return locations after pickup is selected
try {
  if (document.getElementById('return_to_pickup_location')?.value === '0') {
    const btnNo = document.getElementById('btn-diff-no');
    if (btnNo) btnNo.click();
  }
} catch (e) {}

	
	
    hideMenu();
  });

  // keyboard (↑ ↓ Enter Esc) — works with the SAME buttons
  $input.off('keydown.pickupTS').on('keydown.pickupTS', function (e) {
    if (!$menu.hasClass('show')) {
      if (e.key === 'Escape') hideMenu();
      return;
    }

    var $items = getItems();
    if (!$items.length) {
      if (e.key === 'Escape') hideMenu();
      return;
    }

    switch (e.key) {
      case 'ArrowDown':
        e.preventDefault();
        setActive(activeIndex + 1);
        break;

      case 'ArrowUp':
        e.preventDefault();
        setActive(activeIndex - 1);
        break;

      case 'Enter':
        if (activeIndex >= 0) {
          e.preventDefault();
          $items.eq(activeIndex).trigger('click');
        }
        break;

      case 'Escape':
        hideMenu();
        break;
    }
  });

  // outside click closes
  $(document).off('mousedown.pickupTS').on('mousedown.pickupTS', function (e) {
    if (!$wrap[0].contains(e.target)) hideMenu();
  });

  hideMenu();
};


window.gzInitReturnDropdownClickOnly = function () {
  var $ = window.gz$ || jQuery;

  var $wrap    = $('#dropoff-location-wrapper');
  var $trigger = $('#return_location_trigger');
  var $menu    = $('#return_suggestions');

  if (!$wrap.length || !$trigger.length || !$menu.length) return;

  // prevent double binding
  if ($wrap.data('returnBound')) return;
  $wrap.data('returnBound', true);

  // rows come from: window.__GZ_RETURN_ROWS__ (set in search_form.php)
  function getRows() {
    var rows = window.__GZ_RETURN_ROWS__;
    return Array.isArray(rows) ? rows : [];
  }

  // Ensure hidden field exists for backend submit (replaces legacy injected <select>)
  function ensureHiddenReturnField() {
    var $frm = $('#gz-offer-request-form');
    if (!$frm.length) return null;

    var $hid = $frm.find('#return_location');
    if (!$hid.length) {
      $hid = $('<input/>', {
        type: 'hidden',
        id: 'return_location',
        name: 'return_location',
        value: ''
      });
      $frm.append($hid);
    } else {
      // if something exists with same id but not input, fallback
      if (!$hid.is('input')) {
        $hid = $('<input/>', {
          type: 'hidden',
          id: 'return_location',
          name: 'return_location',
          value: ''
        });
        $frm.append($hid);
      }
    }
    return $hid;
  }

  var $hiddenReturn = ensureHiddenReturnField();

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  // same icon set idea as pickup
  var ICONS = {
    airport: `
      <svg width="20" height="20" viewBox="0 0 490 490" fill="currentColor" aria-hidden="true">
        <path d="M405.709,91.159c-27.928,7.882-84.922,32.9-138.313,55.853L157.153,51.899c-2.061-1.777-4.874-2.405-7.494-1.672
          l-43.865,12.268c-2.407,0.673-4.371,2.418-5.322,4.729c-0.953,2.312-0.787,4.932,0.449,7.106l66.225,116.528
          c-38.508,17.076-73.339,32.747-97.836,43.826l-29.869-38.497c-0.944-1.216-2.532-1.741-4.015-1.327L2.77,203.996
          c-1.076,0.3-1.964,1.06-2.428,2.076c-0.464,1.016-0.456,2.185,0.021, 3.195l56.828,120.171c0.79,1.669,2.669,2.527,4.448,2.03
          c0,0,283.285-79.235,377.712-105.646c36.806-10.294,58.373-48.611,48.079-85.416
          C477.293,104.157,439.846,81.525,405.709,91.159z"/>
        <path d="M370.603,440.074H119.397c-8.971,0-16.244-7.272-16.244-16.244c0-8.971,7.273-16.244,16.244-16.244h251.206
          c8.972,0,16.244,7.273,16.244,16.244C386.847,432.802,379.575,440.074,370.603,440.074z"/>
      </svg>
    `,
    port: `
      <svg width="20" height="20" viewBox="0 0 204.851 204.851" fill="currentColor" aria-hidden="true">
        <path d="M139.518 128.595l16.834 16.336s-20.644 29.877-42.725 30.473V70.932c14.694-4.797 25.402-18.182 25.402-34.117 0-20.009-16.697-36.218-37.273-36.218-20.615 0-37.312 16.209-37.312 36.208 0 15.671 10.376 28.929 24.748 33.961v104.277c-26.643-1.837-42.061-27.474-42.061-27.474l17.997-17.41L0 120.505l9.887 63.301 17.362-16.795c15.036 12.105 32.017 37.244 72.876 37.244 51.332-1.309 63.184-28.939 76.344-39.804l18.993 18.514 9.389-63.907-65.333 9.537z"/>
      </svg>
    `,
    hotel: `
      <svg width="16" height="16" viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
        <path d="M393.892 120.137V0H118.109v120.136H0V512h118.109h30.417h35.994h142.961h35.994h30.417H512V120.137H393.892zM118.109 481.583H30.417V150.555h87.692v331.028zm122.683 0h-25.855v-70.117h25.855v70.117zm56.272 0h-25.855v-70.117h25.855v70.117zM363.475 120.136v361.447h-35.994V381.049H184.52v100.534h-35.994V120.137V30.417h214.948v89.719zm118.108 361.447h-87.691V150.555h87.691v331.028z"/>
        <path d="M269.745 62.345v31.6h-27.49v-31.6h-30.417v93.617h30.417v-31.6h27.49v31.6h30.417V62.345z"/>
        <rect x="184.521" y="187.766" width="30.417" height="35.821"/>
        <rect x="240.793" y="187.766" width="30.417" height="35.821"/>
        <rect x="297.065" y="187.766" width="30.417" height="35.821"/>
        <rect x="184.521" y="251.308" width="30.417" height="35.821"/>
        <rect x="240.793" y="251.308" width="30.417" height="35.821"/>
        <rect x="297.065" y="251.308" width="30.417" height="35.821"/>
        <rect x="184.521" y="314.849" width="30.417" height="35.821"/>
        <rect x="240.793" y="314.849" width="30.417" height="35.821"/>
        <rect x="297.065" y="314.849" width="30.417" height="35.821"/>
      </svg>
    `,
    default: `
      <svg width="20" height="20" viewBox="0 0 17 17" fill="currentColor" aria-hidden="true">
        <g transform="translate(3,0)">
          <path d="M5.469 0.021C2.453 0.021 0.009 2.317 0.009 5.151c0 .732.166 1.428.458 2.057l5.002 8.668 5-8.668c.294-.629.459-1.324.459-2.057 0-2.835-2.444-5.13-5.459-5.13z"/>
          <path d="M7.979 5.504c0 1.376-1.108 2.492-2.479 2.492-1.367 0-2.477-1.116-2.477-2.492 0-1.373 1.109-2.49 2.477-2.49 1.37 0 2.479 1.117 2.479 2.49z"/>
        </g>
      </svg>
    `
  };

function iconSvg(type) {
    type = String(type || '').toLowerCase();
    return ICONS[type] || ICONS.default;
  }

  function closeMenu() {
    $menu.addClass('hidden').removeClass('block').empty();
    activeIndex = -1;
  }

  function isOpen() {
    return !$menu.hasClass('hidden');
  }

  // keyboard navigation state
  var activeIndex = -1;

  function getItems() {
    return $menu.find('button[data-value]');
  }

  function setActive(idx) {
    var $items = getItems();
    if (!$items.length) return;

    if (idx < 0) idx = $items.length - 1;
    if (idx >= $items.length) idx = 0;

    activeIndex = idx;

    $items
      .removeClass('gz-active')
      .attr('aria-selected', 'false')
      .css({ background: '', outline: '' });

    var $a = $items.eq(activeIndex);
    $a
      .addClass('gz-active')
      .attr('aria-selected', 'true')
      .css({ background: '#F1F5F9', outline: '2px solid rgba(0,122,255,.15)' });

    // keep visible
    var wrap = $menu[0];
    if (!wrap) return;

    var item = $a[0];
    var wrapRect = wrap.getBoundingClientRect();
    var itemRect = item.getBoundingClientRect();

    if (itemRect.bottom > wrapRect.bottom) {
      wrap.scrollTop += (itemRect.bottom - wrapRect.bottom);
    } else if (itemRect.top < wrapRect.top) {
      wrap.scrollTop -= (wrapRect.top - itemRect.top);
    }
  }
  
  function positionMenuFixed() {
  if (!$trigger.length || !$menu.length) return;

  var r = $trigger[0].getBoundingClientRect();
  var top = Math.round(r.bottom + 8);
  var left = Math.round(r.left);
  var width = Math.round(r.width);

  $menu.css({
    position: 'fixed',
    top: top + 'px',
    left: left + 'px',
    width: width + 'px',
    right: 'auto',
    zIndex: 2147483647,
    maxHeight: '260px',
    overflow: 'auto'
  });
}


  function openMenu() {
    var rows = getRows();
    if (!rows.length) return;

    var html = '';
    for (var i = 0; i < rows.length; i++) {
      var it = rows[i] || {};
      var id = String(it.id || '').trim();
      if (!id) continue;

      var name = String(it.name || '').trim();
      var region = String(it.region_name || '').trim();
      var type = String(it.location_type || '').trim();

      html +=
        '<button type="button" data-value="' + escapeHtml(id) + '" ' +
          'class="w-full cursor-pointer text-left px-4 py-3 flex items-start gap-3 hover:bg-slate-50 active:bg-slate-100 transition rounded-xl" ' +
          'role="option" aria-selected="false">' +

          '<span class="mt-0.5 text-slate-500 shrink-0 w-5 h-5 flex items-center justify-center">' +
            iconSvg(type) +
          '</span>' +

          '<span class="min-w-0 flex-1">' +
            '<span class="block font-bold text-[#142A41] text-sm leading-5 truncate">' + escapeHtml(name) + '</span>' +
            (region ? '<span class="block text-xs text-slate-500 leading-4 truncate mt-0.5">' + escapeHtml(region) + '</span>' : '') +
          '</span>' +

        '</button>';
    }

    if (!html) return;

    $menu
      .removeClass('hidden')
      .addClass('block')
      .html(
        '<div class="p-2 border border-slate-200 bg-white rounded-2xl shadow-[0_16px_40px_-12px_rgba(0,0,0,0.25)]">' +
          html +
        '</div>'
      );
	  
	  positionMenuFixed();

    // make it scrollable like pickup
    $menu.css({ maxHeight: '260px', overflow: 'auto' });

    activeIndex = -1;
    setActive(0);
  }

  function setTriggerLabel(text) {
    text = String(text || '').trim() || 'Select Return Location';
    var $label = $('#return_location_label');
    if ($label.length) {
      $label.text(text).removeClass('text-slate-500').addClass('text-[#142A41]');
    } else {
      $trigger.text(text);
    }
  }

  // TOGGLE ON CLICK
  $trigger.off('click.returnDD').on('click.returnDD', function (e) {
    e.preventDefault();
    e.stopPropagation();

    if (!isOpen()) {
  openMenu();
  setTimeout(positionMenuFixed, 0);
} else {
  closeMenu();
}

  });

  // Mouse hover should highlight (like pickup)
  $menu.off('mousemove.returnDD').on('mousemove.returnDD', 'button[data-value]', function () {
    var $items = getItems();
    if (!$items.length) return;
    var idx = $items.index(this);
    if (idx >= 0) setActive(idx);
  });

  // SELECT ITEM (click)
  $menu.off('click.returnDD').on('click.returnDD', 'button[data-value]', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var val = String(this.getAttribute('data-value') || '').trim();
    if (!val) return;

    var title = ($(this).find('span.block.font-bold').first().text() || '').trim();
    var region = ($(this).find('span.block.text-xs').first().text() || '').trim();
    var label = title + (region ? ', ' + region : '');

    // set hidden field for backend
    if ($hiddenReturn && $hiddenReturn.length) {
      $hiddenReturn.val(val).trigger('change'); // keep any legacy listeners alive
    } else {
      // fallback
      $('#return_location').val(val).trigger('change');
    }

    // set return_id too (if exists)
    var $rid = $('#return_id');
    if ($rid.length) $rid.val(val);

    setTriggerLabel(label);
    closeMenu();
  });

  // KEYBOARD NAV (when menu open)
  $(document).off('keydown.returnDD').on('keydown.returnDD', function (e) {
    if (!isOpen()) return;

    var $items = getItems();
    if (!$items.length) return;

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      setActive(activeIndex + 1);
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      setActive(activeIndex - 1);
    } else if (e.key === 'Enter') {
      if (activeIndex >= 0) {
        e.preventDefault();
        $items.eq(activeIndex).trigger('click');
      }
    } else if (e.key === 'Escape') {
      e.preventDefault();
      closeMenu();
    }
  });

  // CLICK OUTSIDE CLOSES
  $(document).off('mousedown.returnDD').on('mousedown.returnDD', function (e) {
    if ($wrap[0] && $wrap[0].contains(e.target)) return;
    closeMenu();
  });

  closeMenu();
};




// -----------------------------
// FORCE: pickup must NEVER be Select2
// (because some scripts re-init it after ajax)
// -----------------------------
window.gzForceNoPickupSelect2 = function () {
  try {
    var $ = window.gz$ || window.jQuery;
    if (!$ || !$.fn || !$.fn.select2) return;

    var $p = $('#pickup_location');
    if (!$p.length) return;

    if ($p.hasClass('select2-hidden-accessible')) {
      try { $p.select2('destroy'); } catch(e) {}
    }

    // kill leftovers
    $p.removeClass('select2-hidden-accessible');
    $p.removeAttr('data-select2-id');
    $p.find('option').removeAttr('data-select2-id');

    // remove rendered container if exists
    $p.next('.select2').remove();
  } catch(e) {}
};


(function (window, undefined) {
    "use strict";

   // var restored = typeof restored !== 'undefined' ? restored : false;
    var restored = !!window.__GZ_RESTORED__;


    // ------------------ Firefox refresh fix helpers ------------------
    var GZ_SEARCH_KEY = 'gz_search_payload_v1';

    function gzSaveSearchContext($frm){
        try{
            if(!$frm || !$frm.length) return;
            var data = $frm.serializeArray(), obj = {};
            for (var i=0;i<data.length;i++){ obj[data[i].name] = data[i].value; }
            sessionStorage.setItem(GZ_SEARCH_KEY, JSON.stringify(obj));
        }catch(e){}
    }

    function gzRestoreSearchContext($frm){
        try{
            var raw = sessionStorage.getItem(GZ_SEARCH_KEY);
            if(!raw || !$frm || !$frm.length) return false;
            var obj = JSON.parse(raw), filled=false;
            Object.keys(obj).forEach(function(name){
                var $el = $frm.find('[name="'+name+'"]');
                if($el.length){ $el.val(obj[name]); filled = true; }
            });
            return filled;
        }catch(e){ return false; }
    }

    // copy hidden context from the main form to the sidebar filters
    function gzSyncContextToFilters(){
        var $src = gz$('#gz-offer-request-form'), $dst = gz$('#filter-search-frm-id');
        if(!$src.length || !$dst.length) return;
        [
            'region_id','pickup_location','return_to_pickup_location','return_location',
            'pickup','pickup_time','return','return_time','promo_code',
            'pickup_id','return_id','age'
        ].forEach(function(n){
            $dst.find('[name="'+n+'"]').val( $src.find('[name="'+n+'"]').val() );
        });
    }

    // update the edit bar (pickup/return summary) from the form values
    function gzUpdateEditBarFromForm($frm){
        try{
            var pDate = ($frm.find('[name=pickup]').val()||''),
                pTime = ($frm.find('[name=pickup_time]').val()||''),
                rDate = ($frm.find('[name=return]').val()||''),
                rTime = ($frm.find('[name=return_time]').val()||''),
                pLoc  = ($frm.find('[name=pickup_location]').val()||''),
                rLoc  = ($frm.find('[name=return_location]').val()||'');

            var el;

            el = document.querySelector('.editsearch .pickup span:first-child');
            if(el && pLoc) el.textContent = pLoc;

            el = document.querySelector('.editsearch .pickup span:nth-child(2)');
            if(el) el.textContent = [pDate,pTime].filter(Boolean).join(' • ');

            el = document.querySelector('.editsearch .dropoff span:first-child');
            if(el && rLoc) el.textContent = rLoc;

            el = document.querySelector('.editsearch .dropoff span:nth-child(2)');
            if(el) el.textContent = [rDate,rTime].filter(Boolean).join(' • ');
        }catch(e){}
    }
    // -----------------------------------------------------------------

    // --- Loader helper for #cars-list-id ---
    function setListLoading(isLoading) {
        var $wrap = gz$("#cars-list-id");
        if (!$wrap.length) return;
        if (isLoading) {
            if (!$wrap.find(".gz-loading-spin").length) {
                $wrap.css("position","relative")
                     .append(
                    '<div class="gz-loading-spin" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.6);z-index:10">' +
                      '<div style="width:28px;height:28px;border-radius:50%;border:3px solid #ddd;border-top-color:#2196f3;animation:gzspin .8s linear infinite"></div>' +
                    '</div>'
                );
                if (!document.getElementById("gzspin-style")) {
                    var s = document.createElement("style");
                    s.id = "gzspin-style";
                    s.textContent = "@keyframes gzspin{to{transform:rotate(360deg)}}";
                    document.head.appendChild(s);
                }
            }
        } else {
            $wrap.find(".gz-loading-spin").remove();
        }
    }

    window.GzCarRentalScript = GzCarRentalScript;

    // Fallback server base from #server-id if not passed in options
    var serverTextNode = gz$("#server-id").text() || "";

    gz$("#gz-booking-item-car").delegate(".gz-current", "click", function (e) {
        e.preventDefault();
        gz$("#first-languages").slideToggle();
    });

    function GzCarRentalScript(options) {
        if (!(this instanceof GzCarRentalScript)) {
            return new GzCarRentalScript(options);
        }
        this.reset.call(this);
        this.init.call(this, options);
        return this;
    }

    GzCarRentalScript.inObject = function (val, obj) {
        var key;
        for (key in obj) if (obj.hasOwnProperty(key) && obj[key] == val) return true;
        return false;
    };
    GzCarRentalScript.size = function (obj) {
        var key, size = 0;
        for (key in obj) if (obj.hasOwnProperty(key)) size += 1;
        return size;
    };
    GzCarRentalScript.compare = function (obj1, obj2) {
        var p;
        for (p in obj1) if (obj2[p] === undefined) return false;
        for (p in obj1) {
            if (!obj1[p]) { if (obj2[p]) return false; continue; }
            switch (typeof obj1[p]) {
                case 'object': if (!obj1[p].equals(obj2[p])) return false; break;
                case 'function': if (obj2[p] === undefined || (p != 'equals' && obj1[p].toString() != obj2[p].toString())) return false; break;
                default: if (obj1[p] != obj2[p]) return false;
            }
        }
        for (p in obj2) if (obj1[p] === undefined) return false;
        return true;
    };

    GzCarRentalScript.prototype = {
        reset: function () {
            this.lang = null;
            this.$container = null;
            this.container = null;
            this.location = null;
            this.lat = null;
            this.lng = null;
            this.selector = ".gzABCalCellAvil, .gzABCalCellPending";
            this.selectorClick = ".gzABCalCellAvil, .gzABCalCellPending";
            this.selectedClassArr = [];
            this.selectedTimeArr = [];
            this.start_date = null;
            this.end_date = null;
            this.pickup_map = null;
            this.return_map = null;
            this.page = 1;
            this.pickupHovered = null;
            this.recaptcha1 = null;
            this.car_id = null;
            this.options = {};
            // for race-condition handling in filtering
            this._filterXhr = null; // current AJAX request
            this._filterSeq = 0;    // increasing call number
            return this;
        },

        // Re-init small UI behaviors after dynamic HTML replace
        initDynamicUI: function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
                gz$('[data-bs-toggle="popover"]').each(function () {
                    try {
                        var existing = bootstrap.Popover.getInstance(this);
                        if (existing) existing.dispose();
                        new bootstrap.Popover(this, {
                            container: 'body',
                            trigger: 'hover',
                            html: true,
                            placement: 'top'
                        });
                    } catch (e) {}
                });
            }
        },

        init: function (opts) {
            var self = this;
            this.options = opts || {};
            this.$gzCalContainer = gz$("#gz-booking-item-car");

            gz$("html, body").animate({scrollTop: 0}, "slow");

            if (gz$("#gz-hotel-booking-pay-frm-id").length > 0) {
                gz$("#gz-hotel-booking-pay-frm-id").submit();
            }

            // Bootstrap tooltips (optional)
            try {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });
            } catch (e) {}

            // Submit initial search form
            gz$(document).delegate("#subimt-search-btn-id", "click", function (e) {
                e.preventDefault();

                var frm = gz$("#gz-offer-request-form");
                frm.validate();

                if (frm.valid()) {
                    // --- Save the context before leaving the initial page ---
                    gzSaveSearchContext(frm);

                    gz$.ajax({
  type: "POST",
  data: frm.serialize() + "&format=json",
  dataType: "json",
  url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getReturnLocations&local=" + (self.options.local || ""),
  success: function (rows) {
    // 1) ενημέρωσε το “source of truth” για το dropdown
    window.__GZ_RETURN_ROWS__ = Array.isArray(rows) ? rows : [];

    // 2) αν είναι ανοιχτό το dropdown, κλείστο για να μην μένει με παλιό menu
    //    και άσε να ξαναχτιστεί στο επόμενο click
    if (typeof window.gzReturnDropdownRefresh === "function") {
      window.gzReturnDropdownRefresh(); // θα το φτιάξουμε στο βήμα 3
    }

    // 3) αν έχει ήδη επιλεγμένο return που δεν υπάρχει πλέον, καθάρισέ το
    //    (ελάχιστο safety)
    var $hid = gz$("#return_location");
    var current = String($hid.val() || "");
    if (current) {
      var ok = window.__GZ_RETURN_ROWS__.some(function (r) { return String(r.id) === current; });
      if (!ok) {
        $hid.val("").trigger("change");
        gz$("#return_id").val("");
        gz$("#return_location_label").text("Select Return Location").addClass("text-slate-500").removeClass("text-[#142A41]");
      }
    }
  },
  error: function () {
    console.error("getReturnLocations JSON failed");
  }
});

                }
            });

            // Event delegation in container for various buttons
            this.$gzCalContainer
            .delegate("#back_search_results", "click", function (e) {
                e.preventDefault();
                window.location.href = self.options.server || serverTextNode;
            })

            .delegate("#return_to_pickup_location", "change", function () {
                if (this.checked) gz$("#return_location").attr("disabled", "disabled");
                else gz$("#return_location").removeAttr("disabled");
            })
            .delegate("#back_to_items_id", "click", function (e) {
                e.preventDefault();
                self.getBackCars.call(self);
            })
            .delegate("#back_to_search_id", "click", function (e) {
                e.preventDefault();
                self.backToHome.call(self, this);
            })
            .delegate(".get_cars_btn", "click", function (e) {
                e.preventDefault();
                self.getCars.call(self);
            })
            .delegate(".select_cars_btn", "click", function (e) {
                // intentionally left
            })
            .delegate("#details_frm_btn_id", "click", function (e) {
                e.preventDefault();
                self.ABCCheckoutForm.call(self, this);
            })
            .delegate("#back_booking_frm_btn_id", "click", function (e) {
                e.preventDefault();
                self.ABCBackToBookingForm.call(self, this);
            })
            .delegate("#checkout_frm_btn_id", "click", function (e) {
                e.preventDefault();
                self.ABCCheckoutForm.call(self, this);
            })
            .delegate("#terms_link, .terms_link", 'click', function (e) {
                e.preventDefault();
                gz$("#dialogTerms").dialog({
                    autoOpen: true,
                    resizable: false,
                    draggable: false,
                    modal: true,
                    width: 'auto',
                    maxWidth: 600,
                    height: 'auto',
                    fluid: true
                });
            })
            .delegate("#privacy_policy_link, .privacy_policy_link", 'click', function (e) {
                e.preventDefault();
                gz$("#dialogPrivacyPolicy").dialog({
                    autoOpen: true,
                    resizable: false,
                    draggable: false,
                    modal: true,
                    width: 'auto',
                    maxWidth: 600,
                    height: 'auto',
                    fluid: true
                });
            })
            .delegate("#payment_method", "change", function () {
                if (gz$(this).val() == 'credit_card') {
                    gz$("#bank_acount_details").hide();
                    gz$("#credit_card_details").show();
                } else if (gz$(this).val() == 'bank_acount') {
                    gz$("#bank_acount_details").show();
                    gz$("#credit_card_details").hide();
                } else {
                    gz$("#bank_acount_details, #credit_card_details").hide();
                }
            })
            .delegate(".calculate-item", "click", function (e) {
                e.preventDefault();
                self.calculatePrice.call(self, this);
            })
            .delegate("input[name^=extra]", "click", function () {
                self.calculatePrice.call(self, this);
                self.getExtras.call(self, this);
                self.getInsurance.call(self, this);
            })
            .delegate("select[name^=extra]", "change", function () {
                self.calculatePrice.call(self, this);
                self.getExtras.call(self, this);
            })
            .delegate(".addExtra", "click", function (e) {
                e.preventDefault();
                var $id = gz$(this).attr('data-id');
                gz$(this).removeClass('addExtra').addClass('removeExtra');
                gz$('#extra-id-' + $id).prop('checked', true);
                gz$(this).html('<i class="bi bi-dash-circle-fill"></i> ' + self.options.labelRemove);
                self.calculatePrice.call(self, this);
            })
            .delegate(".removeExtra", "click", function (e) {
                e.preventDefault();
                var $id = gz$(this).attr('data-id');
                gz$(this).addClass('addExtra').removeClass('removeExtra');
                gz$('#extra-id-' + $id).prop('checked', false);
                gz$(this).html('<i class="bi bi-plus-circle-fill"></i> ' + self.options.labelAdd);
                self.calculatePrice.call(self, this);
            })
            .delegate("#apply-promo-code-id", "click", function (e) {
                e.preventDefault();
                var $val = gz$('#promo-code-val-id').val();
                gz$('#promo-code-id').val($val);
                self.calculatePrice.call(self, this);
            })
            .delegate(".toggle-features-btn", "click", function (e) { // for it to work after AJAX
                e.preventDefault();
                var $card = gz$(this).closest('.car-container');
                var $ul = $card.find('.features-list');
                if ($ul.length) {
                    $ul.toggleClass('collapsed');
                    gz$(this).text($ul.hasClass('collapsed') ? 'More Features' : 'Less Features');
                }
            });

            // --- new:  Multi-select only for the group filters (filter_arr[]) ---
            gz$(document).on(
            'change',
            '#filter-search-frm-id input[type=checkbox][name="filter_arr[]"]',
            function () {
                self.FilterCars.call(self);
            }
            );

            // --- stays inclusive (one-per-group) for transmission/fuel ---
            gz$(document).on(
            'change',
            '#filter-search-frm-id input[type=checkbox][name=filter_transmission],' +
            '#filter-search-frm-id input[type=checkbox][name=filter_fuel]',
            function () {
                var group = this.name;
                var $group = gz$('#filter-search-frm-id input[type=checkbox][name="'+group+'"]');
                var $this = gz$(this);
                if ($this.is(':checked')) {
                $group.not(this).prop('checked', false);
                } else if ($group.filter(':checked').length === 0) {
                $group.first().prop('checked', true);
                }
                self.FilterCars.call(self);
            }
            );


            gz$(document).on("change", "#filter-search-frm-id select", function () {
                self.FilterCars.call(self);
            });

            // Modals body class
            document.addEventListener('shown.bs.modal', function (e) {
                if (e.target.classList && e.target.classList.contains('modal-slide-down')) {
                    document.body.classList.add('info-modal-open');
                }
            });
            document.addEventListener('hidden.bs.modal', function (e) {
                if (e.target.classList && e.target.classList.contains('modal-slide-down')) {
                    document.body.classList.remove('info-modal-open');
                }
            });

            // Initial binding of inputs & datepickers or immediate results loading
            if (this.options.is_subimt_search === '1') {
                // Results page: restore context in Firefox refresh
                var $frm = gz$("#gz-offer-request-form");
                var needsRestore = !$frm.find('[name=pickup]').val()
                                  || !$frm.find('[name=return]').val()
                                  || !$frm.find('[name=return_location]').val();

                if (needsRestore) {
                    if (!document.body.classList.contains('is-location-page')) {
                        gzRestoreSearchContext($frm);
                    }
                    if (restored) {
                        gzUpdateEditBarFromForm($frm);
                        gzSyncContextToFilters();
                    }
                } else {
                    gzSyncContextToFilters();
                }

                self.getCars.call(self);
            } else {
                self.bindLocationInputs.call(self, this);
                self.bindDatePicker.call(self, this);

                // Preload return locations
                var frm = gz$("#gz-offer-request-form");
                if (frm.length) {
                    frm.validate({});
                    gz$.ajax({
                        type: "POST",
                        data: frm.serialize(),
                        url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getReturnLocations&local=" + (self.options.local || ""),
                        success: function (res) { gz$('#gz-js-return-location-pu').html(res); }
                    });
                }
            }
        },

        bindLocationInputs: function () {
            var self = this;
            gz$("#gz-pickup-location-list").on("mouseover", function () { self.pickupHovered = true; })
                                           .on("mouseout", function () { self.pickupHovered = false; });
            gz$("#gz-return-location-list").on("mouseover", function () { self.returnHovered = true; })
                                           .on("mouseout", function () { self.returnHovered = false; });

            this.$gzCalContainer
            .delegate("#cars_list_pickup_location", "change", function (e) {
                e.preventDefault();
                var frm = gz$("#gz-offer-request-form");
                gz$.ajax({
                    type: "POST",
                    data: frm.serialize(),
                    url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getReturnLocationsCarListing&local=" + (self.options.local || ""),
                    success: function (res) { gz$('#gz-js-return-location-pu').html(res); }
                });
            })
            .delegate("#pickup_location", "change", function (e) {
  e.preventDefault();

  var frm = gz$("#gz-offer-request-form");

  gz$.ajax({
    type: "POST",
    dataType: "json",
    data: frm.serialize(),
    url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getReturnLocationsJson&local=" + (self.options.local || ""),
    success: function (rows) {

      // 1) Update the rows that your Tailwind return dropdown reads from
      window.__GZ_RETURN_ROWS__ = Array.isArray(rows) ? rows : [];

      // 2) If current return is no longer valid, reset it
      var $return = gz$("#return_location");
      var $returnId = gz$("#return_id");
      var current = String($return.val() || "");

      if (current) {
        var ok = window.__GZ_RETURN_ROWS__.some(function (r) {
          return String(r.id) === current;
        });
        if (!ok) {
          $return.val("").trigger("change");
          if ($returnId.length) $returnId.val("");
          var $lbl = gz$("#return_location_label");
          if ($lbl.length) {
            $lbl.text("Select Return Location")
                .addClass("text-slate-500")
                .removeClass("text-[#142A41]");
          }
        }
      }

      // 3) Refresh dropdown UI if you expose a refresh hook (next step)
      if (typeof window.gzReturnDropdownRefresh === "function") {
        window.gzReturnDropdownRefresh();
      }
    },
    error: function (xhr, status) {
      console.error("getReturnLocationsJson failed:", status, xhr && xhr.responseText);
    }
  });
})

            .delegate(".return-location-selected", "click", function (e) {
                e.preventDefault();
                var val = gz$(this).text();
                var return_id = gz$(this).val();
                gz$("#return_location").val(gz$.trim(val));
                gz$("#return_id").val(return_id);
                gz$("#gz-return-location-list").hide();
            });

            gz$("#return_location").val('');
            gz$("#return_id").val('');
        },

        bindDatePicker: function () {
            gz$("#pickup-date-id").datepicker({
                firstDay: gz$('#pickup-date-id').attr('first-day'),
                dateFormat: gz$('#pickup-date-id').attr('date-format'),
                changeMonth: true,
                numberOfMonths: 1,
                changeYear: false,
                minDate: '0',
                onSelect: function () {
                    var date2 = gz$('#pickup-date-id').datepicker('getDate');
                    date2.setDate(date2.getDate() + 1);
                    gz$('#return-date-id').datepicker('setDate', date2);
                    gz$('#return-date-id').datepicker('option', 'minDate', date2);
                }
            });
            gz$("#return-date-id").datepicker({
                firstDay: gz$('#return-date-id').attr('first-day'),
                dateFormat: gz$('#return-date-id').attr('date-format'),
                numberOfMonths: 1,
                changeMonth: true,
                changeYear: false,
                minDate: '0',
                onSelect: function (date) {
                    gz$("#pickup-date-id").datepicker('option', 'maxDate', date);
                }
            });
        },

        // Load full car listing
        getCars: function () {
            var self = this;
            var frm = gz$("#gz-offer-request-form");
            gz$.ajax({
                type: "POST",
                data: frm.serialize(),
                url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getCars&local=" + (self.options.local || ""),
                beforeSend: function(){ setListLoading(true); },
                success: function (res) {
                    self.$gzCalContainer.html(res);
                    self.initDynamicUI();

                    // refresh return locations
                    var frm2 = gz$("#gz-offer-request-form");
                    gz$.ajax({
                        type: "POST",
                        data: frm2.serialize(),
                        url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getReturnLocationsCarListing&local=" + (self.options.local || ""),
                        success: function (res2) { gz$('#gz-js-return-location-pu').html(res2); }
                    });
                },
                complete: function(){ setListLoading(false); }
            });
        },

        getBackCars: function () {
            var self = this;
            var frm = gz$("#gz-rental-booking-form-id");
            gz$.ajax({
                type: "POST",
                data: frm.serialize(),
                url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getCars&local=" + (self.options.local || ""),
                beforeSend: function(){ setListLoading(true); },
                success: function (res) {
                    self.$gzCalContainer.html(res);
                    self.initDynamicUI();
                },
                complete: function(){ setListLoading(false); }
            });
        },

        // ---- filters abort + sequencing + loader ----
        FilterCars: function () {
            var self = this;

            // 1) Payload = context (offer form) + filters (sidebar form)
            var base = gz$("#gz-offer-request-form").length ? gz$("#gz-offer-request-form").serialize() + "&" : "";
            var payload = base + gz$("#filter-search-frm-id").serialize();

            // 2) Dismiss previous AJAX if it's still running
            if (self._filterXhr && self._filterXhr.readyState !== 4) {
                try { self._filterXhr.abort(); } catch(e) {}
            }

            // 3) Sequencing id for accepting DOM updates only from the latest request
            var reqId = ++self._filterSeq;

            self._filterXhr = gz$.ajax({
                type: "POST",
                url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=filterCars&local=" + (self.options.local || ""),
                data: payload,
                dataType: "html",
                cache: false,
                headers: { "X-Requested-With": "XMLHttpRequest" },
                beforeSend: function(){ setListLoading(true); },
                success: function (html) {
                    if (reqId !== self._filterSeq) return; // old response, ignore it
                    gz$("#cars-list-id").html(html);
                    self.initDynamicUI();
                },
                error: function (xhr, status) {
                    if (status !== "abort") {
                        console.error("FilterCars AJAX error:", status, xhr && xhr.responseText);
                    }
                },
                complete: function(){
                    if (reqId === self._filterSeq) setListLoading(false);
                }
            });
        },

        CheckAvailability: function () {
            var self = this;
            var frm = gz$("#item-frm-id");
            gz$.ajax({
                type: "POST",
                data: frm.serialize(),
                url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=CheckAvailability&local=" + (self.options.local || ""),
                success: function (res) {
                    gz$("#items-container-id").html(res);
                    gz$(".select-price").selectmenu({
                        change: function () {
                            self.item_id = gz$(this).attr('rev');
                            self.count = gz$(this).val();
                            self.start_date = gz$("#start_date").val();
                            self.start_hours = gz$("#start-hours-id").val();
                            self.start_minutes = gz$("#start-minutes-id").val();
                            self.end_date = gz$("#end_date").val();
                            self.end_hours = gz$("#end-hours-id").val();
                            self.end_minutes = gz$("#end-minutes-id").val();
                            self.getItemPrice.call(self);
                        }
                    });
                }
            });
        },

        ABCBookingForm: function () { /* intentionally left */ },

        backToHome: function () {
  var self = this;

  if (document.body.classList.contains('is-location-page')) {
    sessionStorage.removeItem(GZ_SEARCH_KEY);
    sessionStorage.removeItem('gz_last_region');
  }

  var frm = gz$("#gz-offer-request-form");

  // get region
  var regionId =
    frm.find('[name=region_id]').val() ||
    sessionStorage.getItem('gz_last_region') ||
    2;

  // stable payload
  var payload = frm.serialize()
    + '&region_id=' + regionId
    + '&from_back=1';

  gz$.ajax({
    url: (self.options.server || serverTextNode)
      + "load.php?controller=GzFront&action=home&local="
      + (self.options.local || ""),
    type: "POST",
    data: payload,
    success: function (res) {

      self.isPickupMap = 0;
      self.isReturnMap = 0;

      // 1) replace HTML
      gz$(self.$gzCalContainer).html(res);

      // 2) optional project reinit
      if (window.gzReinitSelect2) {
        window.gzReinitSelect2(self.$gzCalContainer);
      }
	  
	  // FORCE: pickup must NEVER be select2 (immediate + delayed)
if (typeof window.gzForceNoPickupSelect2 === 'function') {
  window.gzForceNoPickupSelect2();
  setTimeout(window.gzForceNoPickupSelect2, 0);
  setTimeout(window.gzForceNoPickupSelect2, 50);
  setTimeout(window.gzForceNoPickupSelect2, 200);
}



      // 3) rebind handlers first
      self.bindLocationInputs.call(self, this);
      self.bindDatePicker.call(self, this);

      // 4) select2 ONLY for return (never for pickup)
      if (gz$.fn.select2) {
        var $ret = gz$('#return_location');
        if ($ret.length) {
          try {
            if ($ret.hasClass('select2-hidden-accessible')) {
              $ret.select2('destroy');
            }
          } catch (e) {}
          $ret.select2({ width: 'resolve' });
        }
      }

      // 5) init pickup type-search
      if (typeof window.gzInitPickupTypeSearch === 'function') {
        window.gzInitPickupTypeSearch();
		window.gzInitReturnDropdownClickOnly();

      }

      // 6) validation
      if (gz$("#gz-offer-request-form").length) {
        var frm2 = gz$("#gz-offer-request-form");
        frm2.validate({
          errorPlacement: function (error, element) {
            element.attr("placeholder", error[0].outerText);
          }
        });
      }
    }
  });
},


loadHome: function () {
  var self = this;

  gz$.ajax({
    url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=home&local=" + (self.options.local || ""),
    type: "POST",
    success: function (res) {

      self.isPickupMap = 0;
      self.isReturnMap = 0;

      // 1) replace HTML
      gz$(self.$gzCalContainer).html(res);

      // 2) optional: project reinit (if you use it)
      if (window.gzReinitSelect2) {
        window.gzReinitSelect2(self.$gzCalContainer);
      }
	  
	  // FORCE: pickup must NEVER be select2 (immediate + delayed)
if (typeof window.gzForceNoPickupSelect2 === 'function') {
  window.gzForceNoPickupSelect2();
  setTimeout(window.gzForceNoPickupSelect2, 0);
  setTimeout(window.gzForceNoPickupSelect2, 50);
  setTimeout(window.gzForceNoPickupSelect2, 200);
}



      // 3) rebind handlers (IMPORTANT: bind first)
      self.bindLocationInputs.call(self, this);
      self.bindDatePicker.call(self, this);

      // 4) select2 ONLY for return (never for pickup)
      if (gz$.fn.select2) {
        var $ret = gz$('#return_location');
        if ($ret.length) {
          try {
            if ($ret.hasClass('select2-hidden-accessible')) {
              $ret.select2('destroy');
            }
          } catch (e) {}

          $ret.select2({ width: 'resolve' });
        }
      }

      // 5) init pickup type-search (after DOM + handlers exist)
      if (typeof window.gzInitPickupTypeSearch === 'function') {
        window.gzInitPickupTypeSearch();
      }

      // 6) validation
      if (gz$("#gz-offer-request-form").length) {
        var frm = gz$("#gz-offer-request-form");
        frm.validate({
          errorPlacement: function (error, element) {
            element.attr("placeholder", error[0].outerText);
          }
        });
      }
    }
  });
},

        ABCBackToBookingForm: function () {
    var self = this;
    var frm = gz$("#gz-rental-booking-form-id");
    gz$.ajax({
        type: "POST",
        data: frm.serialize(),
        url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=booking_form&local=" + (self.options.local || ""),
        success: function (res) {
            gz$(self.$gzCalContainer).html(res);

            if (window.gzReinitSelect2) {
                window.gzReinitSelect2(self.$gzCalContainer);
            }

            // FORCE: pickup must NEVER be select2 (immediate + delayed)
            if (typeof window.gzForceNoPickupSelect2 === 'function') {
                window.gzForceNoPickupSelect2();
                setTimeout(window.gzForceNoPickupSelect2, 0);
                setTimeout(window.gzForceNoPickupSelect2, 50);
                setTimeout(window.gzForceNoPickupSelect2, 200);
            }

            // re-init pickup type-search (to sync visible input with selected option if any)
            if (typeof window.gzInitPickupTypeSearch === 'function') {
                window.gzInitPickupTypeSearch();
            }
        }
    });
},

verifyCallback: function () {},

ABCDetailForm: function () {
    var self = this;
    var frm = gz$("#gz-rental-booking-form-id");
    frm.validate({
        errorPlacement: function ($error) {
            gz$("#error-container").append($error);
            gz$("#error-header-id").css("display", "block");
        }
    });

    if (frm.valid()) {
        gz$.ajax({
            type: "POST",
            data: frm.serialize(),
            url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=booking_details&local=" + (self.options.local || ""),
            success: function (res) {
                gz$(self.$gzCalContainer).html(res);

                if (window.gzReinitSelect2) {
                    window.gzReinitSelect2(self.$gzCalContainer);
                }

                // FORCE: pickup must NEVER be select2 (immediate + delayed)
                if (typeof window.gzForceNoPickupSelect2 === 'function') {
                    window.gzForceNoPickupSelect2();
                    setTimeout(window.gzForceNoPickupSelect2, 0);
                    setTimeout(window.gzForceNoPickupSelect2, 50);
                    setTimeout(window.gzForceNoPickupSelect2, 200);
                }

                // re-init pickup type-search
                if (typeof window.gzInitPickupTypeSearch === 'function') {
                    window.gzInitPickupTypeSearch();
                }
            }
        });
    }
},


        getExtras: function () {
            var self = this;
            var frm = gz$("#gz-rental-booking-form-id");
            gz$.ajax({
                type: "POST",
                data: frm.serialize(),
                url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getExtras&local=" + (self.options.local || ""),
                success: function (res) { gz$("#featureListExtrasId").html(res); }
            });
        },

        getInsurance: function () {
            var self = this;
            var frm = gz$("#gz-rental-booking-form-id");
            gz$.ajax({
                type: "POST",
                data: frm.serialize(),
                url: (self.options.server || serverTextNode) + "load.php?controller=GzFront&action=getInsurance&local=" + (self.options.local || ""),
                success: function (res) { gz$("#insurance_id").html(res); }
            });
        },

        ABCCheckoutForm: function () {
            var self = this;
            var frm = gz$("#gz-rental-booking-form-id");
            frm.validate({
                errorPlacement: function ($error) {
                    gz$("#error-container").append($error);
                    gz$("#error-header-id").css("display", "block");
                }
            });
            if (frm.valid()) frm.submit();
        },

        calculatePrice: function () {
            var self = this;
            var frm = gz$('#gz-rental-booking-form-id');
            gz$.ajax({
                type: "POST",
                dataType: 'json',
                data: frm.serialize(),
                url: (self.options.server || serverTextNode) + "index.php?controller=GzFront&action=calculatePrice&local=" + (self.options.local || ""),
                success: function (json) {
                    if (gz$("#car_price").length) gz$("#car_price").html(json.formated_car_price);
                    if (gz$("#tax").length) gz$("#tax").html(json.formated_tax);
                    if (gz$("#age_tax").length) gz$("#age_tax").html(json.formated_age_tax);
                    if (gz$("#security").length) gz$("#security").html(json.formated_security);
                    if (gz$("#extra_price").length) gz$("#extra_price").html(json.formated_extra_price);
                    if (gz$("#package_price").length) gz$("#package_price").html(json.formated_package_price);
                    if (gz$("#deposit").length) gz$("#deposit").html(json.formated_deposit);
                    if (gz$("#total").length) gz$("#total").html(json.formated_total);
                    if (gz$("#total-price-heading").length) gz$("#total-price-heading").html(json.formated_total);
                    if (gz$("#discount").length) gz$("#discount").html(json.formated_discount);
                }
            });
        }
        // galleryBind: function () { gz$(".gz-gallery").fancybox(); }
    };

      window.GzCarRentalScript = GzCarRentalScript;
})(window);

gz$(function () {
  if (typeof window.gzInitPickupTypeSearch === 'function') {
    window.gzInitPickupTypeSearch();
  }
  if (typeof window.gzInitReturnDropdownClickOnly === 'function') {
    window.gzInitReturnDropdownClickOnly();
  }
});


// ===============================
// Mobile bottom sheet (pickup)
// ===============================
gz$(function () {
  var isMobile = window.matchMedia('(max-width: 768px)').matches;
  if (!isMobile) return;

  var inputDesktop = document.getElementById('pickup_location_search');
  var sheet        = document.getElementById('gzPickupSheet');
  var backdrop     = document.getElementById('gzPickupSheetBackdrop');
  var closeBtn     = document.getElementById('gzPickupSheetClose');
  var inputSheet   = document.getElementById('pickup_location_search_sheet');

  if (!inputDesktop || !sheet || !backdrop) return;

  var suppressOpen = false;
  var isOpen = false;

  // αρχική κατάσταση
  sheet.hidden = true;
  backdrop.hidden = true;
  backdrop.style.display = 'none';
  sheet.classList.remove('open');
  sheet.setAttribute('aria-hidden', 'true');
  backdrop.setAttribute('aria-hidden', 'true');

  function lockBody(lock) {
    // προαιρετικό, αλλά βοηθάει UX
    document.documentElement.style.overflow = lock ? 'hidden' : '';
    document.body.style.overflow = lock ? 'hidden' : '';
  }

  function openSheet() {
    if (suppressOpen || isOpen) return;

    isOpen = true;

    backdrop.hidden = false;
    sheet.hidden = false;

    backdrop.style.display = 'block';
    sheet.classList.add('open');

    backdrop.setAttribute('aria-hidden', 'false');
    sheet.setAttribute('aria-hidden', 'false');

    lockBody(true);

    setTimeout(function () {
      if (inputSheet) inputSheet.focus();
    }, 120);
  }

  function closeSheet() {
    if (!isOpen) return;

    suppressOpen = true;

    // βγάζουμε focus από ΟΠΟΥΔΗΠΟΤΕ μέσα στο sheet πριν το κρύψουμε
    try { document.activeElement && document.activeElement.blur && document.activeElement.blur(); } catch (e) {}

    sheet.classList.remove('open');

    setTimeout(function () {
      backdrop.style.display = 'none';

      sheet.setAttribute('aria-hidden', 'true');
      backdrop.setAttribute('aria-hidden', 'true');

      sheet.hidden = true;
      backdrop.hidden = true;

      lockBody(false);

      isOpen = false;

      // αφήνουμε να ξανανοίξει μετά το κλείσιμο
      setTimeout(function () { suppressOpen = false; }, 50);
    }, 220);
  }

  // Άνοιγμα με click/focus (αλλά όχι όταν κλείνουμε)
  inputDesktop.addEventListener('focus', function () {
    if (!suppressOpen) openSheet();
  });
  inputDesktop.addEventListener('click', function () {
    if (!suppressOpen) openSheet();
  });

  // Κλείσιμο
  if (closeBtn) closeBtn.addEventListener('click', closeSheet);
  backdrop.addEventListener('click', closeSheet);

  // Esc
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeSheet();
  });
});

