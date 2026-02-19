(function ($) {
  $(function () {

    if ($(".progress-bar").length > 0) {
      $(".progress-bar").animate({ width: "100%" }, 200);
    }

    $('.wcc-show-desc-btn').click(function () {
      var buttonText = $(this).text();
      var contentWrapper = $(this).closest('.wcc-preference-content-wrapper');
      var paragraphs = contentWrapper.find('p');

      if (buttonText === 'Show less') {
        paragraphs.not(':lt(2)').hide();
        $(this).text('Show more');
      } else {
        paragraphs.show();
        $(this).text('Show less');
      }
    });

    $('#wccSwitchanalyticsCheckbox').change(function () {
      var isChecked = $(this).is(':checked');
      $('#wccSwitchanalytics').val(isChecked ? 1 : 0);
    });

    $('#wcc-modal-id').on('hidden.bs.modal', function () {
      $('.cc_content').show();
      $('.wcc-btn-revisit-wrapper').show();
    });

    $(document)
      .delegate('.wcc-btn-revisit-wrapper', 'click', function (e) {
        e.preventDefault();
        $('.wcc-btn-revisit-wrapper').hide();
        $('#wcc-modal-id').modal('show');
      })
      .delegate('#showSettings', 'click', function (e) {
        e.preventDefault();
        $('.cc_content').hide();
        $('#wcc-modal-id').modal('show');
      })
      .delegate('#gz-car-fleet-filter-form .filter-class', 'change', function (e) {
        e.preventDefault();
        var frm = $("#gz-car-fleet-filter-form");
        var $server = $("#container-url-id").text();
        var $local = $("#local-id").text();
        $.ajax({
          type: "POST",
          data: frm.serialize(),
          url: $server + "load.php?controller=GzFront&action=filterCarFleet&local=" + $local,
          success: function (res) {
            $('#gz-booking-item-car').html(res);
          }
        });
      })
      .delegate('#region_id', 'change', function () {

        var frm = $("#gz-offer-request-form");
        var $server = $("#container-url-id").text();
        var $local = $("#local-id").text();

        // 1) pickup by region
        $.ajax({
          type: "POST",
          data: frm.serialize(),
          url: $server + "load.php?controller=GzFront&action=getPickupByRegion&local=" + $local,
          success: function (res) {

            // Replace pickup HTML
            $('#gz-js-pickup-location-pu').html(res);

            // IMPORTANT:
            // - Do NOT init select2 on pickup.
            // - Re-init our type-search (if present)
            if (typeof window.gzInitPickupTypeSearch === 'function') {
              window.gzInitPickupTypeSearch();
            }

            // 2) return by region
            $.ajax({
              type: "POST",
              data: frm.serialize(),
              url: $server + "load.php?controller=GzFront&action=getReturnByRegion&local=" + $local,
              success: function (res2) {

                // Replace return HTML
                $('#gz-js-return-location-pu').html(res2);

                // Re-init select2 ONLY for return
                if ($.fn.select2) {
                  var $ret = $('#gz-js-return-location-pu select');
                  if ($ret.length) {
                    try {
                      if ($ret.hasClass('select2-hidden-accessible')) {
                        $ret.select2('destroy');
                      }
                    } catch (e) {}
                    $ret.select2({ width: 'resolve' });
                  }
                }

                // Apply return switch if you have it
                if (typeof gzApplyReturnSwitchState === 'function') {
                  gzApplyReturnSwitchState();
                }
              }
            });
          }
        });
      });

    // -------------------------------
    // Init pickup/return on first load
    // (if pickup select has only placeholder)
    // -------------------------------
    var $pickupSel = $('#pickup_location');
    if ($pickupSel.length && $pickupSel.find('option').length <= 1) {
      setTimeout(function () {
        $('#region_id').trigger('change');
      }, 0);
    }

  });
})(jQuery);


// ===============================
// Pickup Type-Search (GLOBAL INIT)
// (SINGLE SOURCE OF TRUTH)
// ===============================
window.gzInitPickupTypeSearch = function () {
  var $ = window.jQuery;

  var $wrap = $('#pickup-type-search');
  if (!$wrap.length) return;

  var $select = $('#pickup_location');         // hidden select
  var $input  = $('#pickup_location_search');  // visible input
  var $menu   = $('#pickup_suggestions');      // dropdown
  if (!$select.length || !$input.length || !$menu.length) return;

  // FORCE pickup UI: show input, hide legacy select, kill select2 if any
  try {
    if ($select.hasClass('select2-hidden-accessible') && $.fn.select2) {
      $select.select2('destroy');
    }
  } catch (e) {}

  $input.removeClass('d-none').css({ display: 'block' });
  $select.addClass('d-none').css({ display: 'none' });

  // prevent double binding after ajax replace
  if ($wrap.data('pickup_ts_init')) return;
  $wrap.data('pickup_ts_init', 1);

  function buildItems() {
    var items = [];
    $select.find('option').each(function () {
      var v = this.value;
      if (!v) return;
      items.push({
        id: v,
        label: (this.textContent || '').trim(),
        type: (this.getAttribute('data-type') || '').toLowerCase(),
        code: (this.getAttribute('data-code') || '').toUpperCase()
      });
    });
    return items;
  }

  function normalize(s) {
    return (s || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .trim();
  }

  function typeBoost(t) {
    if (t === 'airport') return 30;
    if (t === 'port') return 20;
    return 0;
  }

  function score(q, it) {
    var nq = normalize(q);
    if (!nq) return -1;

    var nl = normalize(it.label);
    var nc = normalize(it.code);

    if (it.code) {
      if (nc === nq) return 200 + typeBoost(it.type);
      if (nc.indexOf(nq) === 0) return 170 + typeBoost(it.type);
    }
    if (nl.indexOf(nq) === 0) return 150 + typeBoost(it.type);
    if (nl.indexOf(nq) !== -1) return 100 + typeBoost(it.type);

    return -1;
  }

  function closeMenu() {
    $menu.removeClass('show').hide().empty();
  }

  function openMenu() {
    $menu.addClass('show').show();
  }

  function render(list) {
    $menu.empty();

    if (!list.length) {
      closeMenu();
      return;
    }

    list.slice(0, 12).forEach(function (it) {
      var $btn = $('<button type="button" class="dropdown-item"></button>');
      var showCode = it.code && it.code !== '1' && it.code !== 'NULL';
      $btn.text(showCode ? (it.label + ' (' + it.code + ')') : it.label);

      // ✅ FIX: click (not mousedown), stopPropagation, and FULL close
      $btn.on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        $select.val(it.id).trigger('change'); // keep existing backend logic
        $input.val(it.label);

        closeMenu();
      });

      $menu.append($btn);
    });

    openMenu();
  }

  $input.off('input.gzts').on('input.gzts', function () {
    var q = $input.val();
    if (!q || q.trim().length < 1) {
      closeMenu();
      return;
    }

    var items = buildItems();

    var scored = [];
    for (var i = 0; i < items.length; i++) {
      var s = score(q, items[i]);
      if (s >= 0) scored.push({ it: items[i], s: s });
    }

    scored.sort(function (a, b) {
      return (b.s - a.s) || a.it.label.localeCompare(b.it.label);
    });

    render(scored.map(function (x) { return x.it; }));
  });

  // Open on focus if already has text
  $input.off('focus.gzts').on('focus.gzts', function () {
    var q = ($input.val() || '').trim();
    if (q.length) $input.trigger('input.gzts');
  });

  // Close on Esc
  $input.off('keydown.gzts').on('keydown.gzts', function (e) {
    if (e.key === 'Escape') closeMenu();
  });

  // ✅ FIX: click outside closes + hide/empty (prevents overlay blocking clicks)
  $(document).off('click.gzts').on('click.gzts', function (e) {
    if (!$wrap[0].contains(e.target)) closeMenu();
  });
};

// run on first page load too
jQuery(function () {
  if (typeof window.gzInitPickupTypeSearch === 'function') {
    window.gzInitPickupTypeSearch();
  }
});
