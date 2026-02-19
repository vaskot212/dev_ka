<?php require 'component/header.php'; ?>

<?php
  $homeUrl = INSTALL_URL . (!empty($tpl['nav_lang_prefix']) ? $tpl['nav_lang_prefix'] : '');
?>

<main
  class="flex items-center justify-center px-4 py-24 text-center"
  style="min-height: calc(100vh - 360px);"
>
  <div class="max-w-2xl mx-auto">
    <p class="text-sm font-semibold text-slate-500 tracking-wide">404</p>

    <h1 class="mt-2 text-3xl sm:text-4xl font-bold text-slate-900">
      Page not found
    </h1>

    <p class="mt-4 text-slate-600 leading-relaxed">
      Η σελίδα δεν βρέθηκε ή δεν είναι διαθέσιμη.
    </p>

    <div class="mt-8">
      <a
        href="<?php echo INSTALL_URL; ?>"
        class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white bg-[#148A96] hover:opacity-90 transition"
      >
        Επιστροφή στην αρχική
      </a>
    </div>
  </div>
</main>
