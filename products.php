<?php
$title = 'Skywave — Products';
$description = 'Business communication products from Skywave Technologies: VoIP PBX, call center systems, gateways, conferencing systems and IP phones from trusted brands.';
$canonical = '/products';
$css = [
    '/public/css/fishafrica.css',
    '/public/css/offerings.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Products – Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/products',
    ],
];
$bodyClass = 'sw-page';
$headerClass = 'transparent';
$js = [
    '/public/js/fishafrica.js',
];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>


    <!-- Hero -->
    <section class="hero fa-hero sw-hero--split">
      <div class="hero-content">
        <div>
          <div class="fa-badge">Products</div>
          <h1>Quality products to power your business.</h1>
          <p class="fa-subheadline">IP PBX systems, call center platforms, gateways, conferencing and IP phones from the brands we partner with, supplied and set up by our team.</p>
          <div class="hero-ctas">
            <a href="https://www.skywavetech.cloud/shop" class="btn primary fa-cta-primary" target="_blank" rel="noopener">Visit Our Shop</a>
            <a href="https://www.skywavetech.cloud/appointment" class="btn alt fa-cta-secondary" target="_blank" rel="noopener">Talk to Sales</a>
          </div>
        </div>
        <div class="sw-hero-media">
          <img src="/public/images/heroslide/hero2.png" alt="IP desk phone, headset, mobile softphone and laptop running a Yeastar phone system" width="500" height="500">
        </div>
      </div>
    </section>

    <main>
      <!-- Product range -->
      <section id="products" class="section fa-products">
        <div class="section-head">
          <h2>Our Product Range</h2>
          <p>Everything your business needs to make, route and manage calls, in the office or on the move.</p>
        </div>

        <div class="fa-grid sw-grid-3">
          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path stroke-linecap="round" d="M7 7.5h.01M7 16.5h.01"/></svg>
            </div>
            <h3>VoIP PBX</h3>
            <p>A modern, internet-based phone system that cuts costs and reduces your reliance on traditional phone lines.</p>
            <ul class="fa-features">
              <li>Call routing &amp; IVR menus</li>
              <li>Voicemail-to-email</li>
              <li>Remote and mobile extensions</li>
              <li>Scales as your team grows</li>
            </ul>
            <a href="https://www.skywavetech.cloud/shop" class="fa-card-link" target="_blank" rel="noopener">See products</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 14v-2a8 8 0 0116 0v2"/><rect x="2" y="14" width="5" height="6" rx="2"/><rect x="17" y="14" width="5" height="6" rx="2"/><path stroke-linecap="round" d="M20 20a3 3 0 01-3 3h-3"/></svg>
            </div>
            <h3>Call Center Systems</h3>
            <p>Call center platforms that streamline customer interactions and help your agents handle high call volumes with ease.</p>
            <ul class="fa-features">
              <li>Automatic call distribution</li>
              <li>Real-time reporting</li>
              <li>Call monitoring</li>
              <li>CRM integration</li>
            </ul>
            <a href="https://www.skywavetech.cloud/shop" class="fa-card-link" target="_blank" rel="noopener">See products</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/></svg>
            </div>
            <h3>Analog / GSM / ISDN Gateways</h3>
            <p>Bridge traditional telephony and modern IP communication by connecting legacy lines and mobile networks to your VoIP system.</p>
            <ul class="fa-features">
              <li>Analog, GSM &amp; ISDN options</li>
              <li>Cost-effective call routing</li>
              <li>Backup routes for reliability</li>
              <li>Works with your existing lines</li>
            </ul>
            <a href="https://www.skywavetech.cloud/shop" class="fa-card-link" target="_blank" rel="noopener">See products</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.55-2.28A1 1 0 0121 8.62v6.76a1 1 0 01-1.45.9L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </div>
            <h3>Video &amp; Audio Conferencing</h3>
            <p>Conferencing systems for clear, secure virtual meetings, presentations and training sessions from any location.</p>
            <ul class="fa-features">
              <li>Clear audio and video</li>
              <li>Secure connectivity</li>
              <li>Easy-to-use meeting tools</li>
              <li>Meeting rooms to remote teams</li>
            </ul>
            <a href="https://www.skywavetech.cloud/appointment" class="fa-card-link" target="_blank" rel="noopener">Schedule a call</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <h3>IP Phones</h3>
            <p>Professional desk phones with high-definition voice that work seamlessly with your VoIP PBX.</p>
            <ul class="fa-features">
              <li>HD voice quality</li>
              <li>Programmable keys</li>
              <li>Multi-line support</li>
              <li>Integrates with your PBX</li>
            </ul>
            <a href="https://www.skywavetech.cloud/shop" class="fa-card-link" target="_blank" rel="noopener">See products</a>
          </article>
        </div>
      </section>

      <!-- Brands -->
      <section id="brands" class="section sw-brands">
        <div class="section-head">
          <h2>Brands We Supply</h2>
          <p>We work with leading manufacturers, so you get dependable hardware backed by local support.</p>
        </div>
        <ul class="sw-brand-grid">
          <li><img src="/public/images/brands/yeast.png" alt="Yeastar" loading="lazy"></li>
          <li><img src="/public/images/brands/yealink.png" alt="Yealink" loading="lazy"></li>
          <li><img src="/public/images/brands/grand.png" alt="Grandstream" loading="lazy"></li>
          <li><img src="/public/images/brands/sang.png" alt="Sangoma" loading="lazy"></li>
          <li><img src="/public/images/brands/Fanvil.jpeg" alt="Fanvil" loading="lazy"></li>
          <li><img src="/public/images/brands/dell-logo.jpg" alt="Dell" loading="lazy"></li>
          <li><img src="/public/images/brands/hp-logo.png" alt="HP" loading="lazy"></li>
        </ul>
      </section>

      <!-- CTA -->
      <section id="cta" class="section fa-cta">
        <div class="fa-cta-content">
          <h2>Not sure which product fits?</h2>
          <p>Tell us how your team works and we'll recommend the right setup, then supply, install and support it.</p>
          <div class="fa-cta-buttons">
            <a href="https://www.skywavetech.cloud/appointment" class="btn primary fa-cta-btn" target="_blank" rel="noopener">Book a Consultation</a>
            <a href="https://wa.me/260765651728" class="btn alt fa-cta-btn" target="_blank" rel="noopener">WhatsApp Us</a>
            <a href="tel:+260971260061" class="btn alt fa-cta-btn">Call +260 971 260 061</a>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
