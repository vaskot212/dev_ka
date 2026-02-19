<?php
require 'component/header.php';
?>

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


<section id="policy-content">
  <div class="container mt-5">
    <div class="row g-4">

      <!-- ===== Left column: Table of Contents ===== -->
      <aside class="col-md-4 col-lg-3">
        <div class="sticky-top" style="top:100px;">
          <nav id="toc" class="policy-toc">
            <h5 class="fw-bold mb-3"><i class="bi bi-list-ul me-1"></i> <?php echo __('Contents') ?: 'Contents'; ?></h5>
            <ul class="list-unstyled small mb-0" id="tocList">
              <!-- dynamically filled by JS -->
            </ul>
          </nav>
        </div>
      </aside>

      <!-- ===== Right column: main policy text ===== -->
      <div class="col-md-8 col-lg-9">
        <div class="addon addon-text-block">
          <h2 class="h5 mb-4"><?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['title_1']; ?></h2>
          <div class="framecontent">
            <div class="framebg policy-body" id="policyBody">
              <?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['text_1']; ?>
            </div>
          </div>
        </div>

        <!-- Buttons row -->
        <!-- <div class="row mt-5 gy-3">
          <div class="col-md-4">
            <a href="<?php //echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . $tpl['select_language']['short_lang'].'/' : INSTALL_URL; ?>faqs.html"
               class="btn btn-blue w-100 btn-rounded d-flex align-items-center justify-content-center gap-2">
               <i class="bi bi-patch-question-fill"></i> <?php //echo __('faq_btn'); ?>
            </a>
          </div>
          <div class="col-md-4">
            <a href="<?php //echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . $tpl['select_language']['short_lang'].'/' : INSTALL_URL; ?>privacy-policy.html"
               class="btn btn-red w-100 btn-rounded d-flex align-items-center justify-content-center gap-2">
               <i class="bi bi-shield-lock-fill"></i> <?php //echo __('privacy_policy'); ?>
            </a>
          </div>
          <div class="col-md-4">
            <a href="<?php //echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . $tpl['select_language']['short_lang'].'/' : INSTALL_URL; ?>contact-us.html"
               class="btn btn-yellow w-100 btn-rounded d-flex align-items-center justify-content-center gap-2">
               <i class="bi bi-envelope"></i> <?php //echo __('contact_us_btn'); ?>
            </a>
          </div>
        </div> -->

      </div>
    </div>
  </div>
</section>

<!-- ===== CSS styling ===== -->
<style>
.policy-toc {
  background: #f8f9fa;
  border-radius: 12px;
  padding: 1rem 1.25rem;
  box-shadow: 0 4px 12px rgba(0,0,0,.05);
}
.policy-toc ul li {
  margin-bottom: .5rem;
}
.policy-toc a {
  color: #0f2146;
  text-decoration: none;
}
.policy-toc a:hover {
  text-decoration: underline;
  color: #228ef3;
}

/* highlight active section */
.policy-toc a.active {
  font-weight: 600;
  color: #228ef3;
}

.policy-body h2, .policy-body h3 {
  scroll-margin-top: 100px;
}
</style>

<!-- ===== JS: build table of contents automatically ===== -->
<script>
document.addEventListener('DOMContentLoaded', function(){
  const policyBody = document.getElementById('policyBody');
  const tocList = document.getElementById('tocList');
  if (!policyBody || !tocList) return;

  // βρες όλα τα h2 / h3 μέσα στο κείμενο admin
  const headings = policyBody.querySelectorAll('h2, h3');
  if (!headings.length) return;

  headings.forEach((el, i) => {
    const id = el.id || 'section-' + (i+1);
    el.id = id;
    const li = document.createElement('li');
    li.innerHTML = `<a href="#${id}" class="d-inline-block">${el.textContent.trim()}</a>`;
    tocList.appendChild(li);
  });

  // Active link highlight κατά το scroll
  const links = tocList.querySelectorAll('a');
  window.addEventListener('scroll', () => {
    let fromTop = window.scrollY + 110;
    links.forEach(link => {
      const section = document.querySelector(link.getAttribute('href'));
      if (!section) return;
      if (section.offsetTop <= fromTop && section.offsetTop + section.offsetHeight > fromTop){
        link.classList.add('active');
      } else {
        link.classList.remove('active');
      }
    });
  });
});
</script>
