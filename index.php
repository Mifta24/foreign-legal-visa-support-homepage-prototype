<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php bloginfo('name'); ?></title>
  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/css/style.css" />
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">LAW OFFICE • SYARIF &amp; PARTNERS</div>
      <button
        class="menu-toggle"
        type="button"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="site-nav">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <nav class="nav" id="site-nav">
        <a href="#home">Home</a>
        <a href="#lawyer">Lawyer</a>
        <a href="#services">Legal Services</a>
        <a href="#visa">Visa &amp; Immigration</a>
        <a href="#company">Company Setup</a>
        <a href="#guide">Foreign Investor Guide</a>
        <a href="#consultation">Consultation</a>
        <a href="#blog">Blog</a>
        <a href="#contact">Contact</a>
        <a class="btn btn-gold" href="#consultation">Book Consultation</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero" id="home">
      <div class="container hero-grid">
        <div>
          <span class="eyebrow">Foreign Legal &amp; Visa Support</span>
          <h1>Legal Support for Foreigners in Indonesia</h1>
          <p>Professional legal services for foreign investors, companies, and residents.</p>
          <div class="hero-actions">
            <a class="btn btn-gold" href="#consultation">Book Consultation</a>
            <a class="btn btn-green" href="#contact">WhatsApp Chat</a>
          </div>
          <div class="hero-note">
            Lawyer-supervised legal services for visas, company setup, foreign investment, contract review, and business advisory in Indonesia.
          </div>
        </div>
        <div class="hero-card">
          <img src="https://law.fts.biz.id/wp-content/uploads/2026/03/WhatsApp-Image-2026-03-16-at-11.45.24.jpeg" alt="Lawyer Syarif" style="width:260px;border-radius:12px">
          <div class="photo-caption">
            <strong>Syarif</strong>
            <span>Licensed Indonesian Lawyer</span>
          </div>
        </div>
      </div>
    </section>

    <section class="trust-bar">
      <div class="container trust-grid">
        <div class="trust-item"><span class="trust-icon">🛡</span><span>Licensed Indonesian Lawyer</span></div>
        <div class="trust-item"><span class="trust-icon">🌍</span><span>Foreign Investor Legal Support</span></div>
        <div class="trust-item"><span class="trust-icon">📄</span><span>Visa &amp; Immigration Legal Services</span></div>
        <div class="trust-item"><span class="trust-icon">💼</span><span>Corporate Law &amp; Business Setup</span></div>
      </div>
    </section>

    <section id="lawyer">
      <div class="container two-col">
        <div class="profile-photo">
          <img src="https://law.fts.biz.id/wp-content/uploads/2026/03/WhatsApp-Image-2026-03-16-at-11.45.24.jpeg" alt="Lawyer Syarif" style="width:260px;border-radius:12px">
        </div>
        <div>
          <h2 class="section-title">Meet Your Lawyer</h2>
          <p class="section-subtitle">Build trust with a clear profile for foreign clients looking for reliable legal support in Indonesia.</p>
          <h3 style="margin-bottom:6px;color:var(--navy);">Syarif</h3>
          <p style="margin-top:0;"><strong>Licensed Indonesian Lawyer</strong></p>
          <p>Experienced in immigration law, corporate law, and foreign investment matters. This section is designed for biography, education, licensing, professional background, and specialization.</p>
          <p><strong>Yoshi Nakagawa</strong><br />International Legal Consultant</p>
          <p>Supporting international clients with legal coordination and business advisory.</p>
          <div class="pills">
            <span class="pill">Immigration Law</span>
            <span class="pill">Corporate Law</span>
            <span class="pill">Foreign Investment Law</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section-soft">
      <div class="container">
        <h2 class="section-title">Why Foreign Clients Choose Us</h2>
        <p class="section-subtitle">This section differentiates the site from generic visa agents by showing lawyer supervision, investor experience, and international support.</p>
        <div class="grid-4">
          <article class="card">
            <h3>Lawyer Supervised Services</h3>
            <p>All legal services are handled by licensed Indonesian lawyers.</p>
          </article>
          <article class="card">
            <h3>Foreign Investor Experience</h3>
            <p>Extensive experience supporting international investors and foreign-owned businesses.</p>
          </article>
          <article class="card">
            <h3>Transparent Legal Process</h3>
            <p>Clear explanation of Indonesian law before starting a company or visa process.</p>
          </article>
          <article class="card">
            <h3>International Client Support</h3>
            <p>Practical support for foreign clients across legal and business matters.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="services">
      <div class="container">
        <h2 class="section-title">Our Legal Services</h2>
        <p class="section-subtitle">Homepage overview linking visitors to service pages and consultation requests.</p>
        <div class="grid-4">
          <article class="card" id="visa">
            <span class="mini-label">Visa</span>
            <h3>Visa &amp; Immigration</h3>
            <ul>
              <li>Investor KITAS</li>
              <li>Working KITAS</li>
              <li>Visa Extension</li>
            </ul>
            <a class="btn btn-gold" href="#consultation">Learn More</a>
          </article>
          <article class="card" id="company">
            <span class="mini-label">Business Setup</span>
            <h3>Company Setup</h3>
            <ul>
              <li>PT PMA Registration</li>
              <li>Business Licensing</li>
              <li>OSS Registration</li>
            </ul>
            <a class="btn btn-gold" href="#consultation">Learn More</a>
          </article>
          <article class="card">
            <span class="mini-label">Corporate Legal</span>
            <h3>Corporate Legal Services</h3>
            <ul>
              <li>Shareholder Agreements</li>
              <li>Contract Review</li>
              <li>Legal Advisory</li>
            </ul>
            <a class="btn btn-gold" href="#consultation">Learn More</a>
          </article>
          <article class="card">
            <span class="mini-label">Consulting</span>
            <h3>Business Legal Consulting</h3>
            <ul>
              <li>Risk Analysis</li>
              <li>Market Entry Support</li>
              <li>Legal Coordination</li>
            </ul>
            <a class="btn btn-gold" href="#consultation">Learn More</a>
          </article>
        </div>
      </div>
    </section>

    <section class="guide-area" id="guide">
      <div class="container">
        <h2 class="section-title">Foreign Investor Guide</h2>
        <p class="section-subtitle">Educational content designed to support SEO and consultation leads for foreign investors in Indonesia.</p>
        <div class="grid-3">
          <article class="card">
            <span class="mini-label">Guide</span>
            <h3>Can Foreigners Own a Company in Indonesia?</h3>
            <p>Explain foreign ownership rules, PT PMA basics, and legal structure options.</p>
          </article>
          <article class="card">
            <span class="mini-label">Guide</span>
            <h3>PT PMA Company Structure Explained</h3>
            <p>Introduce shareholders, directors, commissioners, and capital requirements.</p>
          </article>
          <article class="card">
            <span class="mini-label">Guide</span>
            <h3>How Foreigners Lose Their Company in Indonesia</h3>
            <p>Highlight nominee risk, director removal, share dilution, and shareholder disputes.</p>
          </article>
        </div>
      </div>
    </section>

    <section>
      <div class="container download-band">
        <div>
          <h2 class="section-title">Free Legal Guide for Foreign Investors</h2>
          <p>Download a free guide explaining Indonesian company law, foreign ownership risks, shareholder protection, and common legal mistakes made by foreign investors.</p>
          <div class="pills">
            <span class="pill">Foreign Ownership Rules</span>
            <span class="pill">PT PMA Structure</span>
            <span class="pill">Nominee Shareholder Risks</span>
            <span class="pill">Director Removal Risks</span>
          </div>
        </div>
        <div class="form-box">
          <h3 style="margin-top:0;color:var(--navy);">Download Free Guide</h3>
          <form>
            <input type="text" placeholder="Name" />
            <input type="email" placeholder="Email" />
            <select>
              <option>Country</option>
              <option>Japan</option>
              <option>Indonesia</option>
              <option>Singapore</option>
              <option>Australia</option>
              <option>Other</option>
            </select>
            <button class="btn btn-gold" type="button">Send Download Link</button>
          </form>
        </div>
      </div>
    </section>

    <section id="consultation">
      <div class="container">
        <div class="cta">
          <h2 class="section-title" style="margin-top:0;">Need Legal Advice in Indonesia?</h2>
          <p>Contact our legal team for professional assistance with company setup, visas, foreign investment, and business legal matters.</p>
          <div class="hero-actions" style="justify-content:center;margin-bottom:0;">
            <a class="btn btn-white" href="#contact">Book Consultation</a>
            <a class="btn btn-green" href="#contact">WhatsApp</a>
          </div>
        </div>
      </div>
    </section>

    <section id="blog">
      <div class="container">
        <h2 class="section-title">Latest Legal Insights</h2>
        <p class="section-subtitle">Sample blog cards for SEO-driven legal content.</p>
        <div class="grid-3">
          <article class="card">
            <span class="mini-label">Visa &amp; Immigration</span>
            <h3>How to Get Investor KITAS in Indonesia</h3>
            <p>Example article card for immigration-related SEO content.</p>
          </article>
          <article class="card">
            <span class="mini-label">Company Setup</span>
            <h3>How to Start a Company in Indonesia</h3>
            <p>Example article card for business setup and foreign investor questions.</p>
          </article>
          <article class="card">
            <span class="mini-label">Business Law</span>
            <h3>Foreign Ownership Rules in Indonesia</h3>
            <p>Example article card for consultation-oriented legal education.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="contact" class="section-soft">
      <div class="container">
        <div class="contact-head">
          <h2 class="section-title">Contact Our Office</h2>
          <p class="section-subtitle contact-subtitle-center">Clear contact channels for foreign clients who need quick legal support.</p>
        </div>

        <div class="contact-panel-grid">
          <div class="card-gradient contact-form-card">
            <h3 class="contact-form-title">Send us a Message</h3>
            <form class="contact-form">
              <div class="contact-form-grid">
                <input type="text" name="first_name" placeholder="First Name" required />
                <input type="text" name="last_name" placeholder="Last Name" />
              </div>
              <div class="contact-form-grid">
                <input type="email" name="email_address" placeholder="Email Address" required />
                <input type="tel" name="phone_number" placeholder="Phone Number" required />
              </div>
              <input type="text" name="company_name" placeholder="Company Name" />
              <textarea name="message" rows="4" required placeholder="Please enter your message"></textarea>
              <button type="button" class="btn btn-gold contact-submit">Send Message</button>
            </form>
          </div>

          <div class="card-gradient contact-info-card">
            <h3 class="contact-form-title">Contact Information</h3>

            <div class="info-item">
              <span class="info-icon">⌖</span>
              <div>
                <h4>Head Office</h4>
                <p>Neo Soho, Jalan Let. Jend. S. Parman Kav. 28 Unit 2011, West Jakarta, Indonesia</p>
              </div>
            </div>

            <div class="info-item">
              <span class="info-icon">☎</span>
              <div>
                <h4>Phone Number</h4>
                <p><a href="tel:+6285124790253">+62 8xxxxxxx</a></p>
              </div>
            </div>

            <div class="info-item">
              <span class="info-icon">✉</span>
              <div>
                <h4>Email Address</h4>
                <p><a href="mailto:info@fbe.co.id">info@law.co.id</a></p>
              </div>
            </div>

            <div class="info-item">
              <span class="info-icon">◷</span>
              <div>
                <h4>Business Hours</h4>
                <p>Monday - Friday: 08:00 - 17:00 WIB</p>
              </div>
            </div>
          </div>
        </div>

        <div class="contact-media-bottom">
          <div class="office-photo-card">
            <img src="https://law.fts.biz.id/wp-content/uploads/2026/03/WhatsApp-Image-2026-03-16-at-15.54.46.jpeg" alt="Neo Soho Office Building" />
          </div>

          <div class="map-box">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.671136651886!2d106.78509397610306!3d-6.174763644527437!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f7002212556b%3A0xd553386b470af88!2sNEO%20SOHO%20APARTEMENT!5e0!3m2!1sid!2sid!4v1753431520442!5m2!1sid!2sid"
              loading="lazy"
              allowfullscreen
              referrerpolicy="no-referrer-when-downgrade"
              title="Office Location Map"></iframe>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3 class="footer-title">LAW OFFICE • SYARIF &amp; PARTNERS</h3>
        <p>Foreign legal, visa, and business support demo site for design confirmation and WordPress development planning.</p>
      </div>
      <div>
        <h4 class="footer-title">Quick Links</h4>
        <div class="footer-links">
          <a href="#home">Home</a>
          <a href="#services">Services</a>
          <a href="#guide">Guide</a>
          <a href="#blog">Blog</a>
          <a href="#contact">Contact</a>
        </div>
      </div>
      <div>
        <h4 class="footer-title">Contact</h4>
        <div class="footer-links">
          <span>Email: info@law.co.id</span>
          <span>WhatsApp: +62 xx xxxx xxxx</span>
          <span>Office: Jakarta, Indonesia</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- <a class="wa-float" href="#contact">WhatsApp</a> -->
  <script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/script.js"></script>
  <?php wp_footer(); ?>
</body>

</html>