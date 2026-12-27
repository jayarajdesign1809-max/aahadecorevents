
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />>
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet"
  />



  <link rel="stylesheet" href="assets/css/footer.css">
  
  
  <style>
    /* ==========================================
       RESET & VARIABLES
    ========================================== */
    *, *::before, *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --blue: #079BE5;
      --purple: #C34BE8;
      --orange-red: #F0441D;
      --golden-yellow: #FFD21F;
      --green: #00A875;
      --charcoal: #292929;
      --white: #FFFFFF;
      --light-bg: #F8F9FC;

      --footer-dark: #241B3A;
      --footer-mid: #3A2360;
      --footer-text: #E5E5E5;
      --footer-muted: #A8A0B8;

      --gradient-brand: linear-gradient(
        90deg,
        var(--purple),
        var(--blue),
        var(--green),
        var(--golden-yellow),
        var(--orange-red)
      );

      --gradient-footer: linear-gradient(
        170deg,
        var(--footer-dark) 0%,
        var(--footer-mid) 50%,
        var(--footer-dark) 100%
      );

      --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
      font-family: "Poppins", sans-serif;
      background: var(--light-bg);
      color: var(--charcoal);
      -webkit-font-smoothing: antialiased;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    ul { list-style: none; }

    /* ==========================================
       DEMO SPACER (remove in production)
    ========================================== */
    .demo-spacer {
      min-height: 40vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      color: #999;
    }

    /* ==========================================
       FOOTER — WRAPPER
    ========================================== */
    .site-footer {
      background: var(--gradient-footer);
      position: relative;
      overflow: hidden;
    }

    /* Subtle radial glow for depth */
    .site-footer::before {
      content: "";
      position: absolute;
      top: -120px;
      left: 50%;
      transform: translateX(-50%);
      width: 800px;
      height: 400px;
      background: radial-gradient(
        ellipse at center,
        rgba(195, 75, 232, 0.08) 0%,
        transparent 70%
      );
      pointer-events: none;
    }

    /* Second glow — bottom right */
    .site-footer::after {
      content: "";
      position: absolute;
      bottom: -80px;
      right: -100px;
      width: 500px;
      height: 500px;
      background: radial-gradient(
        circle,
        rgba(7, 155, 229, 0.05) 0%,
        transparent 70%
      );
      pointer-events: none;
    }

    .footer-container {
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;
      position: relative;
      z-index: 1;
    }

    /* ==========================================
       GRADIENT TOP LINE
    ========================================== */
    .footer-gradient-line {
      height: 4px;
      background: var(--gradient-brand);
    }

    /* ==========================================
       FOOTER HERO / INTRO
    ========================================== */
    .footer-hero {
      text-align: center;
      padding: 72px 0 56px;
      max-width: 780px;
      margin: 0 auto;
    }

    .footer-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 18px;
      border: 1px solid rgba(195, 75, 232, 0.25);
      border-radius: 50px;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--purple);
      margin-bottom: 24px;
      background: rgba(195, 75, 232, 0.06);
    }

    .footer-hero-badge .dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--purple);
      animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.4; transform: scale(0.7); }
    }

    .footer-hero h2 {
      font-size: 2.4rem;
      font-weight: 700;
      color: var(--white);
      line-height: 1.25;
      margin-bottom: 20px;
      letter-spacing: -0.5px;
    }

    .footer-hero h2 .highlight {
      background: linear-gradient(135deg, var(--golden-yellow), var(--orange-red));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .footer-hero p {
      font-size: 1rem;
      font-weight: 300;
      color: var(--footer-muted);
      line-height: 1.8;
    }

    /* ==========================================
       DIVIDER
    ========================================== */
    .footer-divider {
      height: 1px;
      background: linear-gradient(
        90deg,
        transparent,
        rgba(195, 75, 232, 0.2),
        rgba(7, 155, 229, 0.2),
        transparent
      );
      margin: 0;
    }

    /* ==========================================
       FOOTER COLUMNS
    ========================================== */
    .footer-columns {
      display: grid;
      grid-template-columns: 1fr 1.3fr 1.3fr 1.2fr;
      gap: 48px;
      padding: 56px 0;
    }

    .footer-col-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--white);
      margin-bottom: 24px;
      position: relative;
      padding-bottom: 12px;
      letter-spacing: 0.3px;
    }

    .footer-col-title::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 32px;
      height: 3px;
      border-radius: 3px;
      background: var(--gradient-brand);
    }

    /* --- Quick Links & Events & Services --- */
    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      font-size: 0.88rem;
      font-weight: 400;
      color: var(--footer-text);
      transition: var(--transition);
      display: inline-flex;
      align-items: center;
      gap: 0;
      position: relative;
    }

    .footer-links a::before {
      content: "";
      width: 0;
      height: 1px;
      background: var(--golden-yellow);
      transition: var(--transition);
      margin-right: 0;
    }

    .footer-links a:hover {
      color: var(--golden-yellow);
      transform: translateX(6px);
    }

    .footer-links a:hover::before {
      width: 14px;
      margin-right: 8px;
    }

    /* --- Contact Column --- */
    .footer-contact-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin-bottom: 20px;
    }

    .footer-contact-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
      background: rgba(7, 155, 229, 0.1);
      border: 1px solid rgba(7, 155, 229, 0.15);
      transition: var(--transition);
    }

    .footer-contact-item:hover .footer-contact-icon {
      background: rgba(7, 155, 229, 0.18);
      border-color: rgba(7, 155, 229, 0.3);
      transform: translateY(-2px);
    }

    .footer-contact-label {
      font-size: 0.72rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--footer-muted);
      margin-bottom: 2px;
    }

    .footer-contact-value {
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--white);
      transition: var(--transition);
    }

    .footer-contact-value:hover {
      color: var(--golden-yellow);
    }

    /* Social Icons */
    .footer-socials {
      display: flex;
      gap: 10px;
      margin-top: 8px;
    }

    .footer-socials a {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.08);
      color: var(--footer-text);
      font-size: 1rem;
      transition: var(--transition);
    }

    .footer-socials a:hover {
      transform: translateY(-3px);
      border-color: transparent;
    }

    .footer-socials a.fb:hover {
      background: #1877F2;
      color: #fff;
      box-shadow: 0 6px 20px rgba(24, 119, 242, 0.35);
    }
    .footer-socials a.ig:hover {
      background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
      color: #fff;
      box-shadow: 0 6px 20px rgba(225, 48, 108, 0.35);
    }
    .footer-socials a.yt:hover {
      background: #FF0000;
      color: #fff;
      box-shadow: 0 6px 20px rgba(255, 0, 0, 0.3);
    }
    .footer-socials a.wa:hover {
      background: #25D366;
      color: #fff;
      box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
    }
    .footer-socials a.pi:hover {
      background: #E60023;
      color: #fff;
      box-shadow: 0 6px 20px rgba(230, 0, 35, 0.3);
    }

    /* ==========================================
       FOOTER CTA BANNER
    ========================================== */
    .footer-cta-section {
      padding: 0 0 56px;
    }

    .footer-cta-card {
      background: linear-gradient(
        135deg,
        rgba(195, 75, 232, 0.1) 0%,
        rgba(7, 155, 229, 0.08) 100%
      );
      border: 1px solid rgba(195, 75, 232, 0.15);
      border-radius: 20px;
      padding: 48px 56px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 40px;
      position: relative;
      overflow: hidden;
    }

    .footer-cta-card::before {
      content: "";
      position: absolute;
      top: -50%;
      right: -10%;
      width: 300px;
      height: 300px;
      background: radial-gradient(
        circle,
        rgba(240, 68, 29, 0.06) 0%,
        transparent 70%
      );
      pointer-events: none;
    }

    .footer-cta-content {
      position: relative;
      z-index: 1;
    }

    .footer-cta-label {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--golden-yellow);
      margin-bottom: 10px;
    }

    .footer-cta-title {
      font-size: 1.65rem;
      font-weight: 700;
      color: var(--white);
      line-height: 1.3;
      margin-bottom: 8px;
    }

    .footer-cta-sub {
      font-size: 0.95rem;
      font-weight: 300;
      color: var(--footer-muted);
    }

    .footer-cta-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 36px;
      background: linear-gradient(135deg, var(--orange-red), #e83a15);
      color: var(--white);
      font-family: "Poppins", sans-serif;
      font-size: 0.95rem;
      font-weight: 600;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 6px 24px rgba(240, 68, 29, 0.35);
      white-space: nowrap;
      position: relative;
      z-index: 1;
      flex-shrink: 0;
    }

    .footer-cta-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 35px rgba(240, 68, 29, 0.5);
    }

    .footer-cta-btn .arrow {
      transition: transform 0.3s ease;
      font-size: 1.1rem;
    }

    .footer-cta-btn:hover .arrow {
      transform: translateX(4px);
    }

    /* ==========================================
       FOOTER BOTTOM BAR
    ========================================== */
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.06);
      padding: 24px 0;
    }

    .footer-bottom-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
    }

    .footer-copyright {
      font-size: 0.82rem;
      font-weight: 400;
      color: var(--footer-muted);
    }

    .footer-copyright span {
      color: var(--white);
      font-weight: 600;
    }

    .footer-copyright .heart {
      color: var(--orange-red);
      display: inline-block;
      animation: heartbeat 1.5s ease-in-out infinite;
    }

    @keyframes heartbeat {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.15); }
    }

    .footer-bottom-links {
      display: flex;
      gap: 24px;
    }

    .footer-bottom-links a {
      font-size: 0.8rem;
      color: var(--footer-muted);
      transition: var(--transition);
    }

    .footer-bottom-links a:hover {
      color: var(--golden-yellow);
    }

    /* ==========================================
       RESPONSIVE
    ========================================== */
    @media (max-width: 1024px) {
      .footer-columns {
        grid-template-columns: 1fr 1fr;
        gap: 40px;
      }

      .footer-cta-card {
        flex-direction: column;
        text-align: center;
        padding: 40px 32px;
      }

      .footer-hero h2 {
        font-size: 2rem;
      }
    }

    @media (max-width: 640px) {
      .footer-hero {
        padding: 48px 0 40px;
      }

      .footer-hero h2 {
        font-size: 1.55rem;
      }

      .footer-hero p {
        font-size: 0.9rem;
      }

      .footer-columns {
        grid-template-columns: 1fr;
        gap: 36px;
        padding: 40px 0;
      }

      .footer-cta-card {
        padding: 32px 24px;
      }

      .footer-cta-title {
        font-size: 1.3rem;
      }

      .footer-cta-btn {
        padding: 14px 28px;
        font-size: 0.88rem;
      }

      .footer-bottom-inner {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
</head>
<body>



  <!-- ==========================================
       FOOTER
  ========================================== -->
  <footer class="site-footer">

    <!-- Gradient Top Line -->
    <div class="footer-gradient-line"></div>

    <div class="footer-container">



      <div class="footer-divider"></div>

      <!-- COLUMNS -->
      <div class="footer-columns">

        <!-- Quick Links -->
        <div class="footer-col">
          <h4 class="footer-col-title">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Gallery</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Contact Us</a></li>
          </ul>
        </div>

        <!-- Events -->
        <div class="footer-col">
          <h4 class="footer-col-title">Events</h4>
          <ul class="footer-links">
            <li><a href="wedding-planners-in-chennai.php">Wedding &amp; Reception</a></li>
            <li><a href="engagement-planners-in-chennai.php">Engagement</a></li>
            <li><a href="corporate-event-management-in-chennai.php">Corporate Events</a></li>
            <li><a href="birthday-event-planners-in-chennai.php">Birthday Party</a></li>
            <li><a href="anniversary-event-planners-in-chennai.php">Anniversary / Private Parties</a></li>
            <li><a href="house-warming-decoration-in-chennai.php">House Warming Ceremony</a></li>
            <li><a href="temple-and-social-event-planners-in-chennai.php">Temple / Social Event</a></li>
            <li><a href="school-event-organizer-in-chennai.php">Annual/School Day Function</a></li>
            <li><a href="baby-shower-event-planners-in-chennai.php">Baby Shower (Seemantham)</a></li>
            <li><a href="puberty-function-stage-decoration-in-chennai.php">Puberty Ceremony</a></li>
          </ul>
        </div>


        <!-- Our Services -->
        <!--<div class="footer-col">-->
        <!--  <h4 class="footer-col-title">Our Services</h4>-->
        <!--  <ul class="footer-links">-->
        <!--    <li><a href="#">Flower Decoration</a></li>-->
        <!--    <li><a href="#">Stage Decoration</a></li>-->
        <!--    <li><a href="#">DJ Parties</a></li>-->
        <!--    <li><a href="#">Light &amp; Sounds</a></li>-->
        <!--    <li><a href="#">Entertainment</a></li>-->
        <!--    <li><a href="#">Photography &amp; Videography</a></li>-->
        <!--    <li><a href="#">Hair Style &amp; Makeup</a></li>-->
        <!--    <li><a href="#">Catering</a></li>-->
        <!--  </ul>-->
        <!--</div>-->

        <!-- Contact Us -->
        <div class="footer-col">
          <h4 class="footer-col-title">Contact Us</h4>

          <div class="footer-contact-item">
            <div class="footer-contact-icon">📍</div>
            <div>
              <div class="footer-contact-label">Location</div>
              <a href="#" class="footer-contact-value">Chennai, Tamil Nadu</a>
            </div>
          </div>

          <div class="footer-contact-item">
            <div class="footer-contact-icon">📞</div>
            <div>
              <div class="footer-contact-label">Phone</div>
              <a href="tel:+917897444744" class="footer-contact-value">+91 78974 44744</a>
            </div>
          </div>

          <div class="footer-contact-item">
            <div class="footer-contact-icon">✉️</div>
            <div>
              <div class="footer-contact-label">Email</div>
              <a href="mailto:info@aahadecorevents.com" class="footer-contact-value">info@aahadecorevents.com</a>
            </div>
          </div>

          <div class="footer-socials">
            <a href="https://www.facebook.com/people/Aaha-Decor-Events/61569338400510/" class="fb" aria-label="Facebook">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="https://www.instagram.com/aahadecorevents/" class="ig" aria-label="Instagram">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
            <a href="https://www.youtube.com/@aahadecorevents" class="yt" aria-label="YouTube">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
            <a href="https://wa.me/917897444744" class="wa" aria-label="WhatsApp">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </a>
            <a href="http://in.pinterest.com/aahadecorevents" class="pi" aria-label="Pinterest">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641 0 12.017 0z"/></svg>
            </a>
          </div>
        </div>

      </div>

      <!-- CTA BANNER -->
      <div class="footer-cta-section">
        <div class="footer-cta-card">
          <div class="footer-cta-content">
            <div class="footer-cta-label">✦ Start Planning Today</div>
            <h3 class="footer-cta-title">Let's Create Your Perfect Celebration</h3>
            <p class="footer-cta-sub">Your dream event starts with a conversation.</p>
          </div>
          <a href="https://wa.me/917897444744" class="footer-cta-btn">
            Get a Quote <span class="arrow">→</span>
          </a>
        </div>
      </div>

      <!-- BOTTOM BAR -->
      <div class="footer-bottom">
        <div class="footer-bottom-inner">
          <p class="footer-copyright">
            © 2025 <span>Aaha Decor Events</span>. Crafted with
            <span class="heart">♥</span> in Chennai.
          </p>
          <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Sitemap</a>
          </div>
        </div>
      </div>

    </div>
    
    
    
    
    <!-- ══════════════════════════════════════════════
    FLOATING ACTION BUTTONS (WhatsApp + Call + Back-to-Top)
     ══════════════════════════════════════════════ -->
<div class="fab-stack" id="fabStack">

  <a class="fab-btn fab-wa"
     href="https://wa.me/917897444744"
     target="_blank" rel="noopener noreferrer"
     aria-label="Chat with us on WhatsApp">
    <span class="tip">Chat on WhatsApp</span>
    <svg viewBox="0 0 32 32" aria-hidden="true">
      <path d="M16.04 3C9.4 3 4 8.4 4 15.04c0 2.13.56 4.2 1.62 6.03L4 29l8.13-1.58a12 12 0 0 0 3.9.65h.01C22.68 28.07 28 22.67 28 16.03 28 8.4 22.68 3 16.04 3Zm0 22.6h-.01a10 10 0 0 1-3.4-.6l-.24-.09-4.83.94.96-4.7-.16-.25a9.98 9.98 0 0 1-1.53-5.33c0-5.51 4.49-10 10.02-10 5.52 0 10 4.49 10 10.02 0 5.52-4.5 10.01-10.01 10.01Zm5.49-7.5c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.68.15-.2.3-.78.98-.96 1.18-.18.2-.35.22-.65.08-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.68-2.08-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.63-.93-2.23-.24-.58-.49-.5-.68-.51h-.58c-.2 0-.53.08-.8.38s-1.05 1.03-1.05 2.5 1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.14 4.54.72.31 1.28.5 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.78-.73 2.03-1.43.25-.7.25-1.3.18-1.43-.08-.13-.28-.2-.58-.35Z"/>
    </svg>
  </a>

  <a class="fab-btn fab-call" href="tel:+917897444744" aria-label="Call us now">
    <span class="tip">Call: +91 7897444744</span>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
  </a>

  <button class="fab-btn fab-top" id="fabTop" type="button" aria-label="Back to top">
    <span class="tip">Back to Top</span>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
  </button>

</div>
    
    
  </footer>




<!-- FLOATING BUTTON -->
<div id="enquireBtn">Enquire Now</div>

<!-- FLOATING FORM -->
<div id="floatingForm">
  <div class="form-header">
    Have an Event in Mind?
    <span onclick="toggleForm()" style="float:right;cursor:pointer;">✖</span>
  </div>

  <form id="floatingFormForm" action="mail.php" method="post">
    <input type="text" name="name" placeholder="Name*" required>
    <input type="tel" name="phone" placeholder="Mobile Number*" required>
    <input type="email" name="email" placeholder="Email*" required>
    <input type="text" name="event" placeholder="Event Type">
    <textarea name="message" placeholder="Tell us about your event..."></textarea>
  <input type="hidden" name="recaptcha_token" id="recaptcha_token_floating">
  <input type="hidden" name="page" value="Floating Button">
    <button type="submit">Send Now</button>
  </form>
</div>


<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>
<script>
document.getElementById('floatingFormForm').addEventListener('submit', function(e) {
    e.preventDefault();
    grecaptcha.ready(function() {
        grecaptcha.execute('6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st', {action: 'submit'}).then(function(token) {
            document.getElementById('recaptcha_token_floating').value = token;
            document.getElementById('floatingFormForm').submit();
        });
    });
});
</script>


<!-- STYLE -->
<style>
#enquireBtn {
    position: fixed;
    left: 20px;
    bottom: 55px;
    background: #f4b400;
    color: #000;
    padding: 12px 30px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: bold;
    z-index: 9999;
}

#floatingForm {
    position: fixed;
    left: 20px;
    bottom: 20px;
    width: 320px;
    background: #fff;
    box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    border-radius: 10px;
    z-index: 9999;
    display: none;
    overflow: hidden;
    font-family: Arial, sans-serif;
}

.form-header {
    background: #1f3c5c;
    color: #fff;
    padding: 12px;
    font-weight: bold;
}

#floatingForm form {
    padding: 15px;
}

#floatingForm input,
#floatingForm textarea {
    width: 100%;
    margin-bottom: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

#floatingForm textarea {
    height: 80px;
    resize: none;
}

#floatingForm button {
    width: 100%;
    background: #f4b400;
    color: #000;
    padding: 12px;
    border: none;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
}

/* Mobile */
@media (max-width: 768px) {
  #floatingForm {
    width: 90%;
    left: 5%;
  }
}
</style>

<!-- SCRIPT -->
<script>
function toggleForm() {
    var form = document.getElementById("floatingForm");
    if (form.style.display === "block") {
        form.style.display = "none";
    } else {
        form.style.display = "block";
    }
}

document.getElementById("enquireBtn").onclick = toggleForm;
</script>






 <!-- JavaScript -->
    <script src="assets/js/footer.js"></script>
</body>
</html>
