window.dataLayer = window.dataLayer || [];
function gtag() { dataLayer.push(arguments); }

const storedConsent = localStorage.getItem("consentMode");
const hasAskedConsent = localStorage.getItem("consentAsked");

// Default Consent State
if (!storedConsent) {
    gtag('consent', 'default', {
        ad_storage: 'denied',
        analytics_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        functionality_storage: 'granted',
        security_storage: 'granted',
        personalization_storage: 'denied',
        wait_for_update: 500
    });
} else {
    gtag('consent', 'default', JSON.parse(storedConsent));
}

window.addEventListener('load', () => {
    const html = `
    <div id="cookie-consent-banner" class="pointer-events-none fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 shadow-[0_-4px_18px_rgba(0,0,0,0.1)] z-[120000] p-5 md:px-8 md:py-5 hidden opacity-0 transition-opacity duration-500">
      <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex-1 max-w-[840px] text-[15px] text-gray-700 leading-relaxed text-center md:text-left">
          <p>We use cookies to enhance your browsing experience, serve personalized ads or content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies.
            <a href="/privacy-policy" class="text-blue-600 font-semibold hover:underline">Privacy Policy</a>.
          </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0 w-full md:w-auto">
          <button id="cookie-consent-btn-manage" class="flex-1 md:flex-none px-5 py-2.5 text-[13px] font-bold uppercase border-2 border-[#418fab] text-[#418fab] rounded-lg hover:bg-[#418fab] hover:text-white transition-all">Manage</button>
          <button id="cookie-consent-btn-accept-all" class="flex-1 md:flex-none px-5 py-2.5 text-[13px] font-bold uppercase bg-[#418fab] text-white rounded-lg hover:bg-[#35758c] transition-all shadow-md">Allow All</button>
        </div>
      </div>
    </div>

    <div id="cookie-consent-modal" class="fixed inset-0 z-[130000] bg-black/60 backdrop-blur-sm hidden opacity-0 items-center justify-center p-4 transition-opacity duration-300">
      <div class="bg-white w-full max-w-[620px] rounded-2xl shadow-2xl relative p-6 md:p-8 overflow-hidden max-h-[95vh] flex flex-col scale-95 transition-transform duration-300" id="modal-container">

        <span id="cookie-consent-modal-close" class="absolute top-4 right-5 text-3xl font-light text-gray-400 cursor-pointer hover:text-gray-800 z-10">&times;</span>

        <h4 class="text-2xl font-bold text-gray-900 mb-4">Cookie Preferences</h4>

        <div class="text-sm text-gray-600 leading-relaxed mb-6 overflow-y-auto pr-2 custom-scrollbar">
          <p class="mb-6 text-[15px]">This website uses cookies to personalize content and analyze our traffic. Choose which categories you allow.</p>

          <div class="flex flex-col space-y-2">
            <div class="border-b border-gray-100 pb-2">
                <div class="toggle-header flex justify-between items-center py-3 cursor-pointer group" tabindex="0">
                    <div class="flex items-center gap-2 font-bold text-[#002a53]">
                        <span>Essential</span>
                        <span class="toggle-arrow text-gray-400 transition-transform duration-200">▾</span>
                    </div>
                    <input id="consent-necessary" type="checkbox" checked disabled class="w-5 h-5 accent-[#418fab]">
                </div>
                <div class="cookie-description max-h-0 opacity-0 overflow-hidden transition-all duration-300 text-gray-500 text-[13.5px]">
                    These cookies are necessary for the website to function and cannot be switched off. They are usually set in response to actions made by you.
                </div>
            </div>

            <div class="border-b border-gray-100 pb-2">
                <div class="toggle-header flex justify-between items-center py-3 cursor-pointer group" tabindex="0">
                    <div class="flex items-center gap-2 font-bold text-[#002a53]">
                        <span>Analytics</span>
                        <span class="toggle-arrow text-gray-400 transition-transform duration-200">▾</span>
                    </div>
                    <input id="consent-analytics" type="checkbox" class="w-5 h-5 cursor-pointer accent-[#418fab]">
                </div>
                <div class="cookie-description max-h-0 opacity-0 overflow-hidden transition-all duration-300 text-gray-500 text-[13.5px]">
                    These cookies help us understand how visitors interact with our website, helping us measure performance and detect errors.
                </div>
            </div>

            <div class="border-b border-gray-100 pb-2">
                <div class="toggle-header flex justify-between items-center py-3 cursor-pointer group" tabindex="0">
                    <div class="flex items-center gap-2 font-bold text-[#002a53]">
                        <span>Marketing</span>
                        <span class="toggle-arrow text-gray-400 transition-transform duration-200">▾</span>
                    </div>
                    <input id="consent-marketing" type="checkbox" class="w-5 h-5 cursor-pointer accent-[#418fab]">
                </div>
                <div class="cookie-description max-h-0 opacity-0 overflow-hidden transition-all duration-300 text-gray-500 text-[13.5px]">
                    Used to deliver advertisements more relevant to you and your interests.
                </div>
            </div>
          </div>
        </div>

        <div class="mt-auto pt-6 border-t border-gray-100">
          <div class="flex flex-col md:flex-row gap-3">
            <button id="cookie-consent-btn-reject-all" class="order-2 md:order-1 flex-1 px-4 py-3 text-[12px] font-bold uppercase bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all">Reject All</button>
            <button id="cookie-consent-btn-accept-some" class="order-1 md:order-2 flex-1 px-4 py-3 text-[12px] font-bold uppercase border-2 border-[#418fab] text-[#418fab] rounded-lg transition-all hover:bg-gray-50">Save Selection</button>
          </div>
        </div>
      </div>
    </div>`;

    document.body.insertAdjacentHTML('beforeend', html);

    const banner = document.getElementById("cookie-consent-banner");
    const modal = document.getElementById("cookie-consent-modal");
    const modalContainer = document.getElementById("modal-container");

    // --- Helper Functions for Animations ---
function showElement(el) {
    el.classList.remove('hidden');
    el.classList.add('flex');
    // Επιτρέπουμε τα κλικ
    setTimeout(() => {
        el.classList.remove('opacity-0', 'pointer-events-none');
        el.classList.add('pointer-events-auto');
    }, 10);
}

function hideElement(el) {
    el.classList.add('opacity-0', 'pointer-events-none');
    el.classList.remove('pointer-events-auto');
    setTimeout(() => {
        el.classList.add('hidden');
        el.classList.remove('flex');
    }, 300);
}

    // --- Modal Logic ---
    document.getElementById("cookie-consent-btn-manage")?.addEventListener("click", () => {
        showElement(modal);
        modalContainer.classList.remove('scale-95');
        modalContainer.classList.add('scale-100');
        hideElement(banner);
    });

    const closeModal = () => {
        modalContainer.classList.replace('scale-100', 'scale-95');
        hideElement(modal);
    };

    document.getElementById("cookie-consent-modal-close")?.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => { if (e.target === modal) closeModal(); });

    // --- Icon Trigger ---
    document.querySelectorAll(".cookie-consent-banner-open").forEach(icon => {
        icon.addEventListener("click", () => showElement(modal));
    });

    // --- Consent Actions ---
    function setConsent(consent) {
        const consentMode = {
            ad_storage: consent.marketing ? 'granted' : 'denied',
            ad_user_data: consent.marketing ? 'granted' : 'denied',
            ad_personalization: consent.marketing ? 'granted' : 'denied',
            analytics_storage: consent.analytics ? 'granted' : 'denied',
            personalization_storage: 'granted', // essentials always granted
            functionality_storage: 'granted',
            security_storage: 'granted'
        };
        gtag('consent', 'update', consentMode);
        localStorage.setItem('consentMode', JSON.stringify(consentMode));
        localStorage.setItem('consentAsked', 'yes');

        hideElement(banner);
        closeModal();
    }

    document.getElementById("cookie-consent-btn-accept-all")?.addEventListener("click", () => {
        setConsent({ analytics: true, marketing: true });
    });

    document.getElementById("cookie-consent-btn-reject-all")?.addEventListener("click", () => {
        setConsent({ analytics: false, marketing: false });
    });

    document.getElementById("cookie-consent-btn-accept-some")?.addEventListener("click", () => {
        setConsent({
            analytics: document.getElementById("consent-analytics")?.checked,
            marketing: document.getElementById("consent-marketing")?.checked
        });
    });

    // --- Accordion Logic ---
    document.querySelectorAll('.toggle-header').forEach(header => {
        header.addEventListener('click', () => {
            const content = header.nextElementSibling;
            const arrow = header.querySelector('.toggle-arrow');

            if (content.classList.contains('max-h-0')) {
                content.classList.replace('max-h-0', 'max-h-40');
                content.classList.replace('opacity-0', 'opacity-100');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                content.classList.replace('max-h-40', 'max-h-0');
                content.classList.replace('opacity-100', 'opacity-0');
                arrow.style.transform = 'rotate(0deg)';
            }
        });
    });

    // Stop checkbox from triggering accordion
    document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('click', (e) => e.stopPropagation());
    });

    // --- Initial State Check ---
    if (!localStorage.getItem("consentAsked")) {
        setTimeout(() => showElement(banner), 1000);
    }

    // --- Dynamic Button Style ---
    function updateBtnStyle() {
        const btn = document.getElementById("cookie-consent-btn-accept-some");
        const anyChecked = ["consent-analytics", "consent-marketing"].some(id => document.getElementById(id)?.checked);

        if (anyChecked) {
            btn.classList.add('bg-green-600', 'text-white', 'border-green-600');
            btn.innerText = "Accept Selection";
        } else {
            btn.classList.remove('bg-green-600', 'text-white', 'border-green-600');
            btn.innerText = "Save Selection";
        }
    }

    ["consent-analytics", "consent-marketing"].forEach(id => {
        document.getElementById(id)?.addEventListener('change', updateBtnStyle);
    });
});