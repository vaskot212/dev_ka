<?php
require 'component/header.php';
?>


<!-- Hero / Title -->
<style>
      /* HERO */
   .header-hero{
        background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
        color:#fff;
        text-align:center;
    }
   .header-hero-inner{
        max-width:780px;
        margin-left:auto;
        margin-right:auto;
    }
   .header-hero-title{
        font-weight:700;
    }
   .header-hero-desc{
        color:rgba(255,255,255,.7);
    }
   .header-chip{
        display:flex;
        align-items:center;
        gap:12px;
        background:rgba(255,255,255,.15);
        backdrop-filter:blur(6px);
        -webkit-backdrop-filter:blur(6px);
        border:1px solid rgba(255,255,255,.2);
        padding:12px 20px;
        border-radius:14px;
        min-width:260px;
        color:#fff;
        text-decoration:none;
        box-shadow:0 2px 6px rgba(0,0,0,.15);
        transition:all .25s ease-in-out;
    }
   .header-chip:hover{
        background:rgba(255,255,255,.25);
        transform:translateY(-1px);
    }
   .header-chip-icon{
        background:rgba(255,255,255,.15);
        border-radius:12px;
        width:40px;
        height:40px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#fff;
        font-size:1rem;
    }
    section#toptitle {
    padding: 0px;
  }
</style>

<section class="header-hero py-5">
    <div class="container py-lg-4">
        <div class="header-hero-inner">
            <h1 class="display-5 header-hero-title text-white mb-2">
                <?php  echo $tpl['page']['i18n'][$tpl['select_language']['id']]['main_title']; ?>
            </h1>
            <p class="header-hero-text text-white-75 mb-4">
                <?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['sub_title']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Filters + Results -->
<section class="py-3">
    <div class="container">

        <!-- Filters -->
        <form id="gz-car-fleet-filter-form" method="post" class="mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
<div class="row g-3 align-items-center">

    <!-- Filter by -->
    <div class="col-md-3 col-sm-6 col-12">
        <label for="filter_arr_select" class="form-label mb-1 small text-muted">
            <?php echo __('filter_by'); ?>
        </label>

        <!-- Native select (hidden visually) -->
        <select name="filter_arr" id="filter_arr_select"
                class="form-select filter-class monza-native-select">

            <?php
            $filter_arr = array_reverse(__('filter_arr'));
            foreach ($filter_arr as $k => $v): ?>
                <option value="<?php echo $k; ?>"
                    <?php echo (!empty($_POST['filter_arr']) && $_POST['filter_arr'] == $k) ? 'selected' : ''; ?>>
                    <?php echo $v; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Custom select -->
        <div class="monza-select" data-target="filter_arr_select">
            <div class="monza-select-trigger">
                <span class="monza-select-value"><?php echo __('view_all'); ?></span>
                <i class="bi bi-chevron-down"></i>
            </div>

            <div class="monza-select-options">
                <div class="monza-option" data-value=""></div>
                <?php foreach ($filter_arr as $k => $v): ?>
                    <div class="monza-option" data-value="<?php echo $k; ?>">
                        <?php echo $v; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>


    <!-- Transmission -->
    <div class="col-md-3 col-sm-6 col-12">
        <label for="transmission_select" class="form-label mb-1 small text-muted">
            <?php echo __('transmission'); ?>
        </label>

        <select name="filter_transmission" id="transmission_select"
                class="form-select filter-class monza-native-select">
            <option value=""><?php echo __('view_all'); ?></option>
            <?php
            $transmission = __('transmission_array');
            foreach ($transmission as $k => $v): ?>
                <option value="<?php echo $k; ?>"
                    <?php echo (!empty($_POST['filter_transmission']) && $_POST['filter_transmission'] == $k) ? 'selected' : ''; ?>>
                    <?php echo $v; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="monza-select" data-target="transmission_select">
            <div class="monza-select-trigger">
                <span class="monza-select-value"><?php echo __('view_all'); ?></span>
                <i class="bi bi-chevron-down"></i>
            </div>
            <div class="monza-select-options">
                <div class="monza-option" data-value=""><?php echo __('view_all'); ?></div>
                <?php foreach ($transmission as $k => $v): ?>
                    <div class="monza-option" data-value="<?php echo $k; ?>"><?php echo $v; ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>


    <!-- Fuel -->
    <div class="col-md-3 col-sm-6 col-12">
        <label for="fuel_select" class="form-label mb-1 small text-muted">
            <?php echo __('fuel'); ?>
        </label>

        <select name="filter_fuel" id="fuel_select"
                class="form-select filter-class monza-native-select">
            <option value=""><?php echo __('view_all'); ?></option>
            <?php
            $fuel = __('fuel_array');
            foreach ($fuel as $k => $v): ?>
                <option value="<?php echo $k; ?>"
                    <?php echo (!empty($_POST['filter_fuel']) && $_POST['filter_fuel'] == $k) ? 'selected' : ''; ?>>
                    <?php echo $v; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="monza-select" data-target="fuel_select">
            <div class="monza-select-trigger">
                <span class="monza-select-value"><?php echo __('view_all'); ?></span>
                <i class="bi bi-chevron-down"></i>
            </div>
            <div class="monza-select-options">
                <div class="monza-option" data-value=""><?php echo __('view_all'); ?></div>
                <?php foreach ($fuel as $k => $v): ?>
                    <div class="monza-option" data-value="<?php echo $k; ?>"><?php echo $v; ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
                    <!-- actions -->
                    <div class="col-md-3 d-flex gap-2 justify-content-end mb-2 align-self-sm-end">
                        <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-1 rounded-3">
                            <i class="bi bi-search"></i> <?php echo __('search'); ?>
                        </button>
                        <button type="reset" class="btn btn-light btn-sm d-flex align-items-center gap-1 rounded-3">
                            <i class="bi bi-x-circle"></i> <?php echo __('reset'); ?>
                        </button>
                    </div>

</div>





                </div>
            </div>
        </form>

        <!-- Results (cars) -->
        <div class="row">
            <div class="col-12">
                <div id="gz-booking-item-car">
                    <?php require 'filterCarFleet.php'; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<style>
/* --- Hide native select but keep it functional --- */
.monza-native-select {
    position: absolute;
    opacity: 0;
    pointer-events: none;
    width: 100%;
    height: 100%;
}

/* --- Custom select wrapper --- */
.monza-select {
    position: relative;
    width: 100%;
    user-select: none;
    cursor: pointer;
    font-size: .92rem;
}

/* --- Trigger --- */
.monza-select-trigger {
    background: #ffffff;
    border: 1px solid #e3e7ef;
    border-radius: 12px;
    padding: .65rem .95rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all .25s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}
.monza-select-trigger:hover {
    border-color: #0081bc;
}

.monza-select-trigger i {
    transition: transform .25s ease;
    font-size: 14px;
    color: #0f2146;
}

.monza-select.open .monza-select-trigger i {
    transform: rotate(180deg);
}

/* --- Dropdown --- */
.monza-select-options {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    right: 0;
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e1e6ee;
    box-shadow: 0 8px 18px rgba(0,0,0,.1);
    padding: .35rem 0;
    display: none;
    max-height: 240px;
    overflow-y: auto;
    z-index: 300;
}

/* --- Option --- */
.monza-option {
    padding: .55rem .9rem;
    transition: background .15s ease;
    cursor: pointer;
}
.monza-option:hover {
    background: rgba(0,129,188,.08);
}
.monza-option.active {
    background: rgba(0,129,188,.15);
    font-weight: 600;
    color: #002f7f;
}

</style>


<script>
document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("gz-car-fleet-filter-form");

    // ------------------------------------------------------------
    // INITIALIZE ALL CUSTOM SELECTS
    // ------------------------------------------------------------
    document.querySelectorAll(".monza-select").forEach(wrapper => {

        const targetId = wrapper.dataset.target;
        const nativeSel = document.getElementById(targetId);
        if (!nativeSel) return;

        const trigger   = wrapper.querySelector(".monza-select-trigger");
        const label     = wrapper.querySelector(".monza-select-value");
        const optionsEl = wrapper.querySelector(".monza-select-options");

        // --- 1) Load initial selected value from native select ---
        const initOption = nativeSel.options[nativeSel.selectedIndex];
        if (initOption && initOption.text) {
            label.textContent = initOption.text;

            const activeOpt = optionsEl.querySelector(
                `.monza-option[data-value="${initOption.value}"]`
            );
            if (activeOpt) {
                activeOpt.classList.add("active");
            }
        }


        // --- 2) Toggle dropdown ---
        trigger.addEventListener("click", () => {
            const isOpen = wrapper.classList.contains("open");

            // Close all
            document.querySelectorAll(".monza-select").forEach(w => {
                w.classList.remove("open");
                const opt = w.querySelector(".monza-select-options");
                if (opt) opt.style.display = "none";
            });

            if (!isOpen) {
                wrapper.classList.add("open");
                optionsEl.style.display = "block";
            }
        });


        // --- 3) Select value ---
        optionsEl.querySelectorAll(".monza-option").forEach(opt => {
            opt.addEventListener("click", () => {
                const value = opt.dataset.value;
                const text  = opt.textContent.trim();

                // Update native select (THIS is what PHP receives)
                nativeSel.value = value;
                nativeSel.selectedIndex = [...nativeSel.options].findIndex(o => o.value == value);
                nativeSel.dispatchEvent(new Event("change", { bubbles: true }));

                // Update UI
                label.textContent = text;

                optionsEl.querySelectorAll(".monza-option")
                    .forEach(o => o.classList.remove("active"));
                opt.classList.add("active");

                // Close
                wrapper.classList.remove("open");
                optionsEl.style.display = "none";
            });
        });


        // --- 4) Click outside closes dropdown ---
        document.addEventListener("click", e => {
            if (!wrapper.contains(e.target)) {
                wrapper.classList.remove("open");
                optionsEl.style.display = "none";
            }
        });
    });


    // ------------------------------------------------------------
    // RESET BUTTON SYNC
    // ------------------------------------------------------------
    form.addEventListener("reset", () => {

        setTimeout(() => {

            document.querySelectorAll(".monza-select").forEach(wrapper => {
                const target = wrapper.dataset.target;
                const nativeSel = document.getElementById(target);
                const label = wrapper.querySelector(".monza-select-value");
                const options = wrapper.querySelectorAll(".monza-option");

                // Native select automatically reset → value is ""
                label.textContent = "<?php echo __('view_all'); ?>";

                options.forEach(o => o.classList.remove("active"));

                const defaultOption = wrapper.querySelector('.monza-option[data-value=""]');
                if (defaultOption) defaultOption.classList.add("active");
            });

        }, 20);
    });

});

</script>