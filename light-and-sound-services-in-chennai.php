<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" type="image/png" href="images/favicon.jpg">
  <title>Event Lighting & Sound Services in Chennai</title>
  <meta name="description" content="Professional event lighting and sound services in Chennai for weddings, receptions, parties, corporate events and outdoor celebrations. Get a customized quote.">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      color: #1b1b1b;
      background: #fff;
      line-height: 1.7;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    img {
      width: 100%;
      display: block;
    }

    .container {
      width: min(1180px, 92%);
      margin: auto;
    }

    /* =========================
       HEADER
    ========================== */

    .header {
      position: sticky;
      top: 0;
      z-index: 999;
      background: rgba(255,255,255,.96);
      border-bottom: 1px solid #eee;
      backdrop-filter: blur(10px);
    }

    .nav {
      min-height: 74px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
    }

    .logo {
      font-size: 22px;
      font-weight: 800;
      color: #111;
    }

    .logo span {
      color: #c49a45;
    }

    .nav-links {
      display: flex;
      gap: 28px;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
    }

    .nav-links a:hover {
      color: #b48732;
    }

    .nav-btn {
      padding: 11px 20px;
      background: #111;
      color: #fff;
      border-radius: 5px;
    }

    .menu-btn {
      display: none;
      border: 0;
      background: transparent;
      font-size: 25px;
      cursor: pointer;
    }

    /* =========================
       HERO
    ========================== */

    .hero {
      min-height: 680px;
      display: flex;
      align-items: center;
      background:
        linear-gradient(90deg, rgba(0,0,0,.86), rgba(0,0,0,.48), rgba(0,0,0,.15)),
        url("images/event-lighting-hero.jpg") center/cover no-repeat;
      color: #fff;
    }

    .hero-content {
      max-width: 760px;
      padding: 90px 0;
    }

    .eyebrow {
      display: inline-block;
      margin-bottom: 18px;
      padding: 7px 14px;
      border: 1px solid rgba(255,255,255,.35);
      border-radius: 30px;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .hero h1 {
      font-size: clamp(42px, 6vw, 72px);
      line-height: 1.05;
      margin-bottom: 25px;
      letter-spacing: -2px;
    }

    .hero p {
      max-width: 690px;
      color: #e7e7e7;
      font-size: 18px;
      line-height: 1.8;
      margin-bottom: 32px;
    }

    .hero-buttons {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 14px 25px;
      border-radius: 5px;
      font-weight: 700;
      transition: .25s ease;
    }

    .btn-primary {
      background: #c49a45;
      color: #fff;
    }

    .btn-primary:hover {
      background: #a77d2f;
      transform: translateY(-2px);
    }

    .btn-outline {
      border: 1px solid #fff;
      color: #fff;
    }

    .btn-outline:hover {
      background: #fff;
      color: #111;
    }

    /* =========================
       GENERAL SECTIONS
    ========================== */

    section {
      padding: 90px 0;
    }

    .section-heading {
      max-width: 760px;
      margin-bottom: 50px;
    }

    .section-heading.center {
      margin-left: auto;
      margin-right: auto;
      text-align: center;
    }

    .section-label {
      color: #b48732;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }

    .section-heading h2 {
      font-size: clamp(30px, 4vw, 48px);
      line-height: 1.15;
      margin-bottom: 18px;
      color: #111;
    }

    .section-heading p {
      color: #666;
      font-size: 16px;
    }

    /* =========================
       INTRO
    ========================== */

    .intro {
      background: #fff;
    }

    .intro-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 70px;
      align-items: center;
    }

    .intro-image {
      height: 500px;
      overflow: hidden;
      border-radius: 10px;
    }

    .intro-image img {
      height: 100%;
      object-fit: cover;
    }

    .intro-text h2 {
      font-size: 42px;
      line-height: 1.15;
      margin-bottom: 20px;
    }

    .intro-text p {
      color: #666;
      margin-bottom: 18px;
    }

    .check-list {
      list-style: none;
      margin-top: 25px;
    }

    .check-list li {
      margin-bottom: 12px;
      font-weight: 600;
    }

    .check-list li::before {
      content: "✓";
      color: #b48732;
      font-weight: bold;
      margin-right: 10px;
    }

    /* =========================
       SERVICES
    ========================== */

    .services {
      background: #f7f6f3;
    }

    .service-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .service-card {
      background: #fff;
      border: 1px solid #e9e7e2;
      padding: 32px;
      border-radius: 8px;
      transition: .3s ease;
    }

    .service-card:hover {
      transform: translateY(-7px);
      box-shadow: 0 18px 45px rgba(0,0,0,.08);
    }

    .service-number {
      color: #c49a45;
      font-weight: 800;
      font-size: 13px;
      margin-bottom: 25px;
    }

    .service-card h3 {
      font-size: 21px;
      margin-bottom: 12px;
    }

    .service-card p {
      color: #666;
      font-size: 14px;
    }

    /* =========================
       FEATURED SERVICES
    ========================== */

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
    }

    .feature-card {
      min-height: 300px;
      padding: 35px;
      border-radius: 9px;
      display: flex;
      align-items: flex-end;
      color: #fff;
      position: relative;
      overflow: hidden;
      background-size: cover;
      background-position: center;
    }

    .feature-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(transparent 20%, rgba(0,0,0,.85));
    }

    .feature-content {
      position: relative;
      z-index: 2;
    }

    .feature-content h3 {
      font-size: 27px;
      margin-bottom: 8px;
    }

    .feature-content p {
      color: #ddd;
      max-width: 500px;
    }

    .wedding-lighting {
      background-image: url("images/wedding-lighting.jpg");
    }

    .stage-lighting {
      background-image: url("images/stage-lighting.jpg");
    }

    .outdoor-lighting {
      background-image: url("images/outdoor-lighting.jpg");
    }

    .event-sound {
      background-image: url("images/event-sound.jpg");
    }

    /* =========================
       EVENT TYPES
    ========================== */

    .event-types {
      background: #111;
      color: #fff;
    }

    .event-types .section-heading h2 {
      color: #fff;
    }

    .event-types .section-heading p {
      color: #aaa;
    }

    .event-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2px;
      background: #333;
    }

    .event-box {
      min-height: 180px;
      padding: 32px;
      background: #111;
      transition: .3s ease;
    }

    .event-box:hover {
      background: #1d1d1d;
    }

    .event-box span {
      color: #c49a45;
      font-size: 13px;
      font-weight: bold;
    }

    .event-box h3 {
      margin: 12px 0 8px;
      font-size: 21px;
    }

    .event-box p {
      color: #aaa;
      font-size: 14px;
    }

    /* =========================
       EQUIPMENT
    ========================== */

    .equipment {
      background: #f7f6f3;
    }

    .equipment-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }

    .equipment-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 13px;
      margin-top: 25px;
    }

    .equipment-item {
      background: #fff;
      padding: 16px;
      border: 1px solid #e7e4de;
      border-radius: 5px;
      font-weight: 600;
      font-size: 14px;
    }

    .equipment-image {
      height: 500px;
      border-radius: 10px;
      overflow: hidden;
    }

    .equipment-image img {
      height: 100%;
      object-fit: cover;
    }

    /* =========================
       WHY CHOOSE
    ========================== */

    .why-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 25px;
    }

    .why-card {
      padding: 30px;
      border: 1px solid #e7e7e7;
      border-radius: 8px;
    }

    .why-card strong {
      display: block;
      font-size: 19px;
      margin-bottom: 10px;
    }

    .why-card p {
      color: #666;
      font-size: 14px;
    }

    /* =========================
       PROCESS
    ========================== */

    .process {
      background: #f7f6f3;
    }

    .process-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 15px;
    }

    .process-card {
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      border: 1px solid #e7e4de;
    }

    .process-no {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #111;
      color: #fff;
      font-weight: 800;
      margin-bottom: 20px;
    }

    .process-card h3 {
      font-size: 17px;
      margin-bottom: 10px;
    }

    .process-card p {
      color: #666;
      font-size: 13px;
    }

    /* =========================
       GALLERY
    ========================== */

    .gallery-grid {
      columns: 3 250px;
      column-gap: 15px;
    }

    .gallery-item {
      break-inside: avoid;
      margin-bottom: 15px;
      overflow: hidden;
      border-radius: 7px;
    }

    .gallery-item img {
      transition: .4s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.04);
    }

    /* =========================
       SERVICE AREAS
    ========================== */

    .areas {
      background: #f7f6f3;
      text-align: center;
    }

    .area-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 30px;
    }

    .area-list span {
      padding: 10px 18px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 30px;
      font-size: 14px;
      font-weight: 600;
    }

    /* =========================
       FAQ
    ========================== */

    .faq-wrapper {
      max-width: 850px;
      margin: auto;
    }

    .faq-item {
      border-bottom: 1px solid #ddd;
    }

    .faq-question {
      width: 100%;
      background: transparent;
      border: 0;
      padding: 21px 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      text-align: left;
      cursor: pointer;
      font-size: 16px;
      font-weight: 700;
      color: #111;
    }

    .faq-question span {
      font-size: 22px;
      transition: .25s ease;
    }

    .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height .35s ease;
    }

    .faq-answer p {
      color: #666;
      padding: 0 0 20px;
      font-size: 14px;
    }

    .faq-item.active .faq-question span {
      transform: rotate(45deg);
    }

    /* =========================
       CTA
    ========================== */

    .cta {
      background:
        linear-gradient(rgba(0,0,0,.78), rgba(0,0,0,.78)),
        url("images/event-cta.jpg") center/cover no-repeat;
      color: #fff;
      text-align: center;
    }

    .cta-content {
      max-width: 800px;
      margin: auto;
    }

    .cta h2 {
      font-size: clamp(34px, 5vw, 56px);
      line-height: 1.1;
      margin-bottom: 20px;
    }

    .cta p {
      color: #ddd;
      font-size: 17px;
      margin-bottom: 30px;
    }

    /* =========================
       FOOTER
    ========================== */

    footer {
      background: #0d0d0d;
      color: #fff;
      padding: 45px 0;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }

    .footer-brand h3 {
      font-size: 22px;
      margin-bottom: 10px;
    }

    .footer-brand p {
      color: #999;
      max-width: 500px;
    }

    .footer-links {
      display: flex;
      justify-content: flex-end;
      gap: 25px;
      align-items: center;
      color: #bbb;
      font-size: 14px;
    }

    /* =========================
       FLOATING BUTTONS
    ========================== */

    .floating-buttons {
      position: fixed;
      right: 20px;
      bottom: 20px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      z-index: 999;
    }

    .floating-buttons a {
      width: 52px;
      height: 52px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: #111;
      color: #fff;
      font-size: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,.2);
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media (max-width: 900px) {

      .nav-links {
        display: none;
        position: absolute;
        top: 74px;
        left: 0;
        right: 0;
        background: #fff;
        padding: 25px;
        flex-direction: column;
        align-items: flex-start;
        border-bottom: 1px solid #ddd;
      }

      .nav-links.active {
        display: flex;
      }

      .menu-btn {
        display: block;
      }

      .intro-grid,
      .equipment-grid {
        grid-template-columns: 1fr;
      }

      .service-grid,
      .why-grid {
        grid-template-columns: 1fr 1fr;
      }

      .process-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .event-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 600px) {

      section {
        padding: 65px 0;
      }

      .hero {
        min-height: 620px;
      }

      .hero-content {
        padding: 70px 0;
      }

      .hero h1 {
        font-size: 42px;
      }

      .hero p {
        font-size: 16px;
      }

      .intro-text h2 {
        font-size: 32px;
      }

      .intro-image,
      .equipment-image {
        height: 350px;
      }

      .service-grid,
      .feature-grid,
      .why-grid,
      .event-grid,
      .process-grid {
        grid-template-columns: 1fr;
      }

      .equipment-list {
        grid-template-columns: 1fr;
      }

      .footer-grid {
        grid-template-columns: 1fr;
      }

      .footer-links {
        justify-content: flex-start;
        flex-wrap: wrap;
      }

      .btn {
        width: 100%;
      }
    }
  </style>
</head>

<body>

<!-- =========================
     HEADER
========================== -->

<header class="header">
  <div class="container nav">

    <a href="#" class="logo">
      Event<span>Lights</span>
    </a>

    <button class="menu-btn" onclick="toggleMenu()">☰</button>

    <nav class="nav-links" id="navLinks">
      <a href="#services">Services</a>
      <a href="#events">Events</a>
      <a href="#process">Process</a>
      <a href="#gallery">Gallery</a>
      <a href="#faq">FAQ</a>
      <a href="#contact" class="nav-btn">Get a Quote</a>
    </nav>

  </div>
</header>


<!-- =========================
     HERO
========================== -->

<section class="hero">

  <div class="container">

    <div class="hero-content">

      <span class="eyebrow">
        Lighting • Sound • Events
      </span>

      <h1>
        Event Lighting & Sound Services in Chennai
      </h1>

      <p>
        Create the perfect atmosphere for your celebration with
        professional event lighting and sound services in Chennai.
        From wedding lighting and stage lighting to event audio,
        party sound systems and outdoor lighting, we provide solutions
        planned around your venue, event type and requirements.
      </p>

      <div class="hero-buttons">
        <a href="#contact" class="btn btn-primary">
          Get a Quote
        </a>

        <a href="tel:+917897444744" class="btn btn-outline">
          Call Now
        </a>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     INTRO
========================== -->

<section class="intro">

  <div class="container intro-grid">

    <div class="intro-image">
      <img
        src="images/event-setup.jpg"
        alt="Professional event lighting and sound setup in Chennai"
      >
    </div>

    <div class="intro-text">

      <div class="section-label">
        Professional Event Services
      </div>

      <h2>
        Professional Event Lighting and Sound Services in Chennai
      </h2>

      <p>
        Every event needs the right combination of lighting and sound
        to create a memorable experience. We provide professional
        event lighting services in Chennai and sound solutions for
        weddings, receptions, engagements, parties, corporate events
        and outdoor celebrations.
      </p>

      <p>
        Our team plans the setup according to the venue, stage,
        audience size and event schedule. From decorative wedding
        lights and stage illumination to speakers, microphones and
        complete event audio, we help create a comfortable and
        engaging environment for your guests.
      </p>

      <ul class="check-list">
        <li>Venue-based lighting planning</li>
        <li>Professional event sound setup</li>
        <li>Wedding and reception solutions</li>
        <li>Indoor and outdoor event support</li>
      </ul>

    </div>

  </div>

</section>


<!-- =========================
     SERVICES
========================== -->

<section class="services" id="services">

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        Our Services
      </div>

      <h2>
        Event Lighting Services in Chennai
      </h2>

      <p>
        Lighting can transform the appearance and atmosphere of an
        event venue. Our lighting services are planned according to
        the event type, venue layout and desired ambience.
      </p>

    </div>


    <div class="service-grid">

      <div class="service-card">
        <div class="service-number">01</div>
        <h3>Wedding Lighting Services</h3>
        <p>
          Beautiful and practical lighting for wedding ceremonies,
          receptions, stages, entrances, dining areas and guest spaces.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">02</div>
        <h3>Stage Lighting Services</h3>
        <p>
          Stage lighting for weddings, receptions, cultural programs,
          performances, corporate events and celebrations.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">03</div>
        <h3>Wedding Lighting Decorators</h3>
        <p>
          Decorative and functional lighting planned around your
          wedding venue, stage design and overall decoration.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">04</div>
        <h3>Wedding Lighting Decoration</h3>
        <p>
          Customized lighting arrangements for stages, entrances,
          backdrops, dining areas and other wedding spaces.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">05</div>
        <h3>Decorative Lights for Weddings</h3>
        <p>
          Decorative lighting for pathways, stages, entrances,
          backdrops, dining areas and outdoor spaces.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">06</div>
        <h3>Outdoor Event Lighting</h3>
        <p>
          Lighting solutions for outdoor weddings, receptions,
          parties and other celebrations.
        </p>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     FEATURED SERVICES
========================== -->

<section>

  <div class="container">

    <div class="section-heading">

      <div class="section-label">
        Lighting & Sound
      </div>

      <h2>
        Create the Right Atmosphere for Your Event
      </h2>

      <p>
        From elegant wedding lighting to powerful event audio,
        every element can be planned around your venue and celebration.
      </p>

    </div>


    <div class="feature-grid">

      <div class="feature-card wedding-lighting">
        <div class="feature-content">
          <h3>Wedding Lighting</h3>
          <p>
            Stage, entrance, decorative and ambient lighting for weddings.
          </p>
        </div>
      </div>

      <div class="feature-card stage-lighting">
        <div class="feature-content">
          <h3>Stage Lighting</h3>
          <p>
            Focused lighting for stages, performances and important moments.
          </p>
        </div>
      </div>

      <div class="feature-card outdoor-lighting">
        <div class="feature-content">
          <h3>Outdoor Event Lighting</h3>
          <p>
            Lighting planned for outdoor venues and celebrations.
          </p>
        </div>
      </div>

      <div class="feature-card event-sound">
        <div class="feature-content">
          <h3>Event Sound Services</h3>
          <p>
            Speakers, microphones and audio equipment for events.
          </p>
        </div>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     SOUND SERVICES
========================== -->

<section class="services">

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        Event Audio
      </div>

      <h2>
        Sound Services in Chennai for Weddings & Events
      </h2>

      <p>
        Good sound is essential for announcements, music, performances
        and entertainment. We plan the audio setup according to venue
        size, guest capacity and event requirements.
      </p>

    </div>


    <div class="service-grid">

      <div class="service-card">
        <div class="service-number">01</div>
        <h3>Event Sound Services</h3>
        <p>
          Audio support for announcements, speeches, performances,
          background music and entertainment.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">02</div>
        <h3>Sound Services for Weddings</h3>
        <p>
          Sound solutions for ceremonies, receptions, couple entries,
          speeches, performances and celebrations.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">03</div>
        <h3>Party Sound System</h3>
        <p>
          Suitable audio systems for birthdays, private parties and
          entertainment events.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">04</div>
        <h3>Event Audio Services</h3>
        <p>
          Speakers, microphones, mixers and other audio equipment
          required for reliable event sound.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">05</div>
        <h3>Wedding Event Sound Services</h3>
        <p>
          Audio support for guest announcements, couple entries,
          performances and wedding music.
        </p>
      </div>

      <div class="service-card">
        <div class="service-number">06</div>
        <h3>Outdoor Event Sound</h3>
        <p>
          Sound systems planned according to outdoor venue size,
          audience capacity and event requirements.
        </p>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     EVENT TYPES
========================== -->

<section class="event-types" id="events">

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        Suitable For
      </div>

      <h2>
        Lighting & Sound Solutions for Every Event
      </h2>

      <p>
        Flexible setups for different event formats and venue requirements.
      </p>

    </div>


    <div class="event-grid">

      <div class="event-box">
        <span>01</span>
        <h3>Weddings & Receptions</h3>
        <p>
          Lighting and sound for ceremonies, entries, performances and receptions.
        </p>
      </div>

      <div class="event-box">
        <span>02</span>
        <h3>Engagement Functions</h3>
        <p>
          Stage lighting, decorative lights and suitable audio.
        </p>
      </div>

      <div class="event-box">
        <span>03</span>
        <h3>Birthday & Private Parties</h3>
        <p>
          Decorative lighting and suitable party sound systems.
        </p>
      </div>

      <div class="event-box">
        <span>04</span>
        <h3>Corporate Events</h3>
        <p>
          Stage lighting, presentations, speeches and professional audio.
        </p>
      </div>

      <div class="event-box">
        <span>05</span>
        <h3>Outdoor Events</h3>
        <p>
          Lighting and sound planned around outdoor venues and guest capacity.
        </p>
      </div>

      <div class="event-box">
        <span>06</span>
        <h3>Stage Performances</h3>
        <p>
          Focused lighting and clear sound for performances and programs.
        </p>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     EQUIPMENT
========================== -->

<section class="equipment">

  <div class="container equipment-grid">

    <div>

      <div class="section-label">
        Professional Equipment
      </div>

      <h2 class="section-heading">
        Professional Sound Equipment for Events
      </h2>

      <p>
        The right equipment depends on your venue and event requirements.
        We can plan an appropriate sound setup based on audience capacity,
        venue size and event type.
      </p>

      <div class="equipment-list">

        <div class="equipment-item">Professional Speakers</div>
        <div class="equipment-item">Subwoofers</div>
        <div class="equipment-item">Wireless Microphones</div>
        <div class="equipment-item">Wired Microphones</div>
        <div class="equipment-item">Audio Mixers</div>
        <div class="equipment-item">Amplifiers</div>
        <div class="equipment-item">DJ Controllers</div>
        <div class="equipment-item">Stage Monitors</div>
        <div class="equipment-item">Audio Cables</div>
        <div class="equipment-item">Accessories</div>

      </div>

    </div>


    <div class="equipment-image">

      <img
        src="images/professional-sound-equipment.jpg"
        alt="Professional sound equipment setup for events in Chennai"
      >

    </div>

  </div>

</section>


<!-- =========================
     WHY CHOOSE
========================== -->

<section>

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        Why Choose Us
      </div>

      <h2>
        Planned Around Your Event
      </h2>

      <p>
        We focus on creating a practical lighting and sound setup
        that works with your venue and event schedule.
      </p>

    </div>


    <div class="why-grid">

      <div class="why-card">
        <strong>Customized Event Planning</strong>
        <p>
          Every venue and event is different. We plan the setup
          according to your requirements.
        </p>
      </div>

      <div class="why-card">
        <strong>Venue-Based Setup</strong>
        <p>
          Equipment and lighting placement are planned according
          to the size and layout of the venue.
        </p>
      </div>

      <div class="why-card">
        <strong>Professional Equipment</strong>
        <p>
          Suitable lighting and audio equipment can be selected
          according to the event.
        </p>
      </div>

      <div class="why-card">
        <strong>Lighting & Sound Coordination</strong>
        <p>
          Lighting and sound can be planned together for a
          consistent event experience.
        </p>
      </div>

      <div class="why-card">
        <strong>Different Event Formats</strong>
        <p>
          Suitable for weddings, parties, receptions, corporate
          events and outdoor celebrations.
        </p>
      </div>

      <div class="why-card">
        <strong>Event-Focused Approach</strong>
        <p>
          We consider your schedule, venue and entertainment
          requirements before planning.
        </p>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     PROCESS
========================== -->

<section class="process" id="process">

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        Our Process
      </div>

      <h2>
        How Our Event Lighting & Sound Service Works
      </h2>

    </div>


    <div class="process-grid">

      <div class="process-card">
        <div class="process-no">01</div>
        <h3>Share Your Event Details</h3>
        <p>
          Tell us your event date, venue, event type and expected guest count.
        </p>
      </div>

      <div class="process-card">
        <div class="process-no">02</div>
        <h3>Discuss Your Requirements</h3>
        <p>
          We understand your lighting, sound, stage and entertainment requirements.
        </p>
      </div>

      <div class="process-card">
        <div class="process-no">03</div>
        <h3>Plan the Setup</h3>
        <p>
          Equipment and lighting arrangements are planned according to the venue.
        </p>
      </div>

      <div class="process-card">
        <div class="process-no">04</div>
        <h3>Setup & Testing</h3>
        <p>
          Equipment is installed and tested before the event begins.
        </p>
      </div>

      <div class="process-card">
        <div class="process-no">05</div>
        <h3>Event Support</h3>
        <p>
          Lighting and audio are managed according to the event schedule.
        </p>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     SERVICE AREAS
========================== -->

<section class="areas">

  <div class="container">

    <div class="section-label">
      Service Areas
    </div>

    <h2>
      Event Lighting & Sound Services Across Chennai
    </h2>

    <p>
      We provide event lighting and sound services across Chennai,
      subject to event date, venue and availability.
    </p>

    <div class="area-list">
      <span>Anna Nagar</span>
      <span>T. Nagar</span>
      <span>Adyar</span>
      <span>Velachery</span>
      <span>OMR</span>
      <span>ECR</span>
      <span>Tambaram</span>
      <span>Porur</span>
      <span>Guindy</span>
      <span>Nungambakkam</span>
      <span>Perungudi</span>
      <span>Sholinganallur</span>
    </div>

  </div>

</section>


<!-- =========================
     GALLERY
========================== -->

<section id="gallery">

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        Our Work
      </div>

      <h2>
        Our Event Lighting & Sound Setup
      </h2>

      <p>
        Explore photographs from previous event setups and installations.
      </p>

    </div>


    <div class="gallery-grid">

      <div class="gallery-item">
        <img
          src="images/gallery-1.jpg"
          alt="Wedding lighting decoration in Chennai"
          loading="lazy"
        >
      </div>

      <div class="gallery-item">
        <img
          src="images/gallery-2.jpg"
          alt="Wedding stage lighting services in Chennai"
          loading="lazy"
        >
      </div>

      <div class="gallery-item">
        <img
          src="images/gallery-3.jpg"
          alt="Event sound system setup in Chennai"
          loading="lazy"
        >
      </div>

      <div class="gallery-item">
        <img
          src="images/gallery-4.jpg"
          alt="Outdoor event lighting in Chennai"
          loading="lazy"
        >
      </div>

      <div class="gallery-item">
        <img
          src="images/gallery-5.jpg"
          alt="Wedding sound services in Chennai"
          loading="lazy"
        >
      </div>

      <div class="gallery-item">
        <img
          src="images/gallery-6.jpg"
          alt="Complete event lighting and audio setup in Chennai"
          loading="lazy"
        >
      </div>

    </div>

  </div>

</section>


<!-- =========================
     FAQ
========================== -->

<section id="faq">

  <div class="container">

    <div class="section-heading center">

      <div class="section-label">
        FAQ
      </div>

      <h2>
        Frequently Asked Questions
      </h2>

    </div>


    <div class="faq-wrapper">

      <div class="faq-item">
        <button class="faq-question">
          What are event lighting services in Chennai?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Event lighting services include stage lighting, decorative
            lighting, ambient lighting and other lighting arrangements
            planned for weddings, parties, corporate events and celebrations.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          How much does wedding lighting cost in Chennai?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            The cost depends on the venue, event size, lighting requirements,
            duration and type of setup. Contact us with your event details
            for a customized quotation.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          What types of wedding lighting do you provide?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Wedding lighting can include stage lighting, decorative lights,
            entrance lighting, ambient lighting, pathway lighting and
            outdoor lighting.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Do you provide wedding lighting decoration in Chennai?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Wedding lighting decoration can be planned according to
            the venue, stage design, wedding theme and event requirements.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          What decorative lights are suitable for weddings?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Decorative lighting can be selected based on the wedding venue
            and desired atmosphere. Options may include ambient, stage,
            entrance and decorative lighting.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Do you provide outdoor event lighting in Chennai?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Outdoor event lighting can be planned for weddings,
            receptions, parties and other outdoor celebrations.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          What is included in stage lighting services?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Stage lighting may include suitable lights and placement
            designed to highlight the stage, performances, couple entries,
            speeches and other important moments.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Do you provide sound services for weddings?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Wedding sound services can support ceremonies, receptions,
            announcements, performances, music and entertainment.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          What is included in an event sound system?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Depending on the event, the setup may include speakers,
            microphones, mixers, amplifiers, subwoofers and other required
            audio equipment.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Do you provide a party sound system in Chennai?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Party sound systems can be arranged for birthdays,
            private parties, celebrations and other entertainment events.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Can lighting and sound be booked together?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Lighting and sound can be planned together to create
            a coordinated setup for weddings and other events.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          How early should I book event lighting and sound?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Early booking is recommended for popular wedding dates,
            weekends and peak event seasons.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Do you provide setup and testing before the event?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Equipment can be installed and tested before the event
            to ensure the planned lighting and audio setup is ready.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Which areas in Chennai do you provide services?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            We provide event lighting and sound services across Chennai,
            subject to event date, venue and availability.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          Can wedding lighting be customized according to the theme?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes. Lighting can be planned according to the wedding theme,
            stage design, venue and preferred atmosphere.
          </p>
        </div>
      </div>


      <div class="faq-item">
        <button class="faq-question">
          How can I get a quote for event lighting and sound?
          <span>+</span>
        </button>
        <div class="faq-answer">
          <p>
            Share your event date, venue, event type and requirements
            with us. We can then discuss the suitable lighting and
            sound setup for your event.
          </p>
        </div>
      </div>

    </div>

  </div>

</section>


<!-- =========================
     CTA
========================== -->

<section class="cta" id="contact">

  <div class="container">

    <div class="cta-content">

      <div class="section-label">
        Plan Your Event
      </div>

      <h2>
        Let's Create the Right Lighting & Sound Setup
      </h2>

      <p>
        Whether you're planning a wedding, reception, party, corporate
        event or outdoor celebration, the right lighting and sound can
        make a significant difference to the event experience.
      </p>

      <p>
        Share your event date, venue and requirements with us and
        discuss a suitable lighting and audio setup.
      </p>

      <div class="hero-buttons" style="justify-content:center;">

        <a href="#" class="btn btn-primary">
          Get a Quote
        </a>

        <a href="tel:+917897444744" class="btn btn-outline">
          Call Now
        </a>

        <a href="https://wa.me/917897444744" class="btn btn-outline">
          WhatsApp Us
        </a>

      </div>

    </div>

  </div>

</section>


<!-- =========================
     FOOTER
========================== -->

<footer>

  <div class="container footer-grid">

    <div class="footer-brand">
      <h3>Event<span style="color:#c49a45;">Lights</span></h3>

      <p>
        Professional event lighting and sound services in Chennai
        for weddings, celebrations, parties, corporate events and
        outdoor functions.
      </p>
    </div>

    <div class="footer-links">
      <a href="#services">Services</a>
      <a href="#events">Events</a>
      <a href="#gallery">Gallery</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Contact</a>
    </div>

  </div>

</footer>





<script>

  /* Mobile Menu */

  function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
  }


  /* FAQ Accordion */

  const faqQuestions =
    document.querySelectorAll(".faq-question");

  faqQuestions.forEach(question => {

    question.addEventListener("click", () => {

      const currentItem =
        question.parentElement;

      const answer =
        currentItem.querySelector(".faq-answer");

      const isActive =
        currentItem.classList.contains("active");


      document.querySelectorAll(".faq-item")
        .forEach(item => {

          item.classList.remove("active");

          item.querySelector(".faq-answer")
            .style.maxHeight = null;

        });


      if (!isActive) {

        currentItem.classList.add("active");

        answer.style.maxHeight =
          answer.scrollHeight + "px";

      }

    });

  });


  /* Close mobile menu after clicking */

  document.querySelectorAll(".nav-links a")
    .forEach(link => {

      link.addEventListener("click", () => {

        document
          .getElementById("navLinks")
          .classList.remove("active");

      });

    });

</script>



<script>
document.addEventListener("click", function (e) {
    const button = e.target.closest('a[href="#contact"]');

    if (button) {
        e.preventDefault();

        const message = "Hi, I’m interested in your event lighting and sound services. I’d like to discuss my requirements.";
        const whatsappURL =
            "https://wa.me/917897444744?text=" +
            encodeURIComponent(message);

        window.open(whatsappURL, "_blank");
    }
});
</script>



</body>
</html>