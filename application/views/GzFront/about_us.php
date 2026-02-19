<?php
require 'component/header.php';
?>
<body class="bg-[#F9FAFB]">

<section class="bg-gradient-to-b from-[#142A41] to-[#0F7682] py-24 px-6 text-center text-white">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['main_title']; ?></h1>
        <p class="text-teal-50/90 text-xl md:text-2xl font-light"><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['sub_title']; ?></p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-6 py-16">
    <div class="prose prose-lg max-w-none text-gray-600">

        <?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['text_1']; ?>
		
<div class="w-full max-w-4xl mx-auto my-12 overflow-hidden rounded-3xl shadow-xl border border-gray-100">
    <img 
        src="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/saferento_team.webp'; ?>" 
        alt="Saferento Team" 
        class="w-full h-auto object-cover transition-transform duration-700 hover:scale-105"
        loading="lazy"
    >
</div>

        <div class="mb-16 bg-cyan-50/50 p-8 md:p-12 rounded-3xl border border-cyan-100">
            <h3 class="text-2xl font-bold text-[#142A41] mb-6 text-center">The Saferento Difference</h3>
            <p class="mb-8 text-center text-gray-700">
                Our professional background allows us to offer terms that are actually aligned with the reality at the rental desk.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex flex-col space-y-2">
                    <h4 class="font-bold text-[#0F8B99] flex items-center gap-2">
                        <span class="w-2 h-2 bg-[#0F8B99] rounded-full"></span> Zero Deposit
                    </h4>
                    <p class="text-sm">Say goodbye to large deposits and blocked funds. Drive with total confidence from day one.</p>
                </div>
                <div class="flex flex-col space-y-2">
                    <h4 class="font-bold text-[#0F8B99] flex items-center gap-2">
                        <span class="w-2 h-2 bg-[#0F8B99] rounded-full"></span> No Surprises
                    </h4>
                    <p class="text-sm">Forget aggressive upselling at the counter. With us, you simply collect your keys and go.</p>
                </div>
                <div class="flex flex-col space-y-2">
                    <h4 class="font-bold text-[#0F8B99] flex items-center gap-2">
                        <span class="w-2 h-2 bg-[#0F8B99] rounded-full"></span> Transparent Pricing
                    </h4>
                    <p class="text-sm">What you see is what you pay. No hidden fees or sudden "extra" costs upon arrival.</p>
                </div>
                <div class="flex flex-col space-y-2">
                    <h4 class="font-bold text-[#0F8B99] flex items-center gap-2">
                        <span class="w-2 h-2 bg-[#0F8B99] rounded-full"></span> Curated Fleet
                    </h4>
                    <p class="text-sm">We partner only with providers who meet our strict safety and service standards.</p>
                </div>
            </div>
        </div>

        <div class="p-6 border-l-4 border-[#0F8B99] bg-gray-50 rounded-r-xl text-center italic">
            <p class="font-medium text-[#142A41] text-lg">
                "We believe your vacation starts the moment you hold the keys. We are here to ensure that happens in the safest, fairest, and most modern way possible."
            </p>
        </div>

    </div>
</section>
</body>