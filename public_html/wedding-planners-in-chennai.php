<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
<title>Best Wedding Planners in Chennai</title>
<meta name="description" content="Looking for the best wedding planners in Chennai? Get complete wedding planning, venue selection, decor, catering, photography and entertainment tailored to your celebration.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://www.aahadecorevents.com/wedding-planners-in-chennai.php">

 <!-- CSS-->
    <link rel="stylesheet" href="assets/css/wedding-planner.css">


</head>

<body>

<!-- ══════════════════════════════════════════════
     01 · HERO BANNER + ENQUIRY FORM
     ══════════════════════════════════════════════ -->
<section class="hero" id="home">
  <div class="hero__inner">

    <div class="hero-copy">
      <span class="hero-badge">
        <span class="stars">★★★★★</span> Rated 4.9/5 by 500+ Happy Couples
      </span>

      <h1>Best <span class="grad">Wedding Planners</span> in Chennai for Your Dream Celebration</h1>

      <p class="lead">
        Complete wedding planning services — venue selection, decor, catering,
        photography, entertainment and guest management. Memorable celebrations
        tailored to your style, traditions and budget.
      </p>

      <div class="usp">
        <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> Free Consultation</span>
        <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> Customized Packages</span>
        <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> End-to-End Planning</span>
      </div>

      <div class="hero-btns">
        <a href="tel:+917897444744" class="btn btn-call">
          <svg viewBox="0 0 24 24">
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>
          </svg>
          Call Us Today
        </a>

        <a href="https://wa.me/917897444744?text=Hi,%20I%20need%20a%20wedding%20planner%20in%20Chennai"
           class="btn btn-wa"
           target="_blank"
           rel="noopener">
          <svg viewBox="0 0 24 24">
            <path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.3A8.4 8.4 0 1 1 21 11.5Z"/>
          </svg>
          WhatsApp Now
        </a>
      </div>

      <div class="stats">
        <div><strong>500+</strong><span>Events Delivered</span></div>
        <div><strong>12+</strong><span>Years Experience</span></div>
        <div><strong>200+</strong><span>Venue Partners</span></div>
        <div><strong>4.9★</strong><span>Client Rating</span></div>
      </div>
    </div>


    <!-- ========================= FORM ========================= -->

    <div class="lead-form">
      <span class="form-ribbon">Free Consultation</span>

      <form action="mail.php" method="post" id="enqForm">

        <h3>Plan Your <em>Dream Wedding</em></h3>

        <p class="sub">
          Fill the form and our wedding planner will call you back within 30 minutes.
        </p>


        <!-- NAME -->
        <div class="fld">
          <label for="name">Your Name <i>*</i></label>

          <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your full name"
            required>
        </div>


        <!-- PHONE -->
        <div class="fld">
          <label for="phone">Mobile Number <i>*</i></label>

          <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="+91 98765 43210"
            pattern="[0-9+\s]{10,15}"
            required>
        </div>


        <!-- EVENT -->
        <div class="fld">
          <label for="event">Event Type <i>*</i></label>

          <select
            id="event"
            name="event"
            required>

            <option value="">Select event type</option>

            <option>Wedding (Full Planning)</option>
            <option>Wedding Decoration</option>
            <option>Engagement Ceremony</option>
            <option>Reception</option>
            <option>Mehendi / Haldi / Sangeet</option>
            <option>Destination / Beach Wedding</option>
            <option>Birthday / Other Event</option>

          </select>
        </div>


        <!-- DATE + BUDGET -->
        <div class="fld-row">

          <div class="fld">
            <label for="date">Event Date</label>

            <input
              type="date"
              id="date"
              name="date">
          </div>


          <div class="fld">
            <label for="budget">Budget Range</label>

            <select
              id="budget"
              name="budget">

              <option value="">Select</option>
              <option>Below ₹2 Lakhs</option>
              <option>₹2 – 5 Lakhs</option>
              <option>₹5 – 10 Lakhs</option>
              <option>₹10 – 25 Lakhs</option>
              <option>₹25 Lakhs +</option>

            </select>
          </div>

        </div>


        <!-- REQUIREMENT -->
        <div class="fld">

          <label for="msg">Requirement (Optional)</label>

          <textarea
            id="msg"
            name="message"
            placeholder="Guest count, preferred location in Chennai, theme…"></textarea>

        </div>


        <!-- PAGE NAME -->
        <input
          type="hidden"
          name="page"
          value="Wedding Planners in Chennai">


        <!-- RECAPTCHA -->
        <input
          type="hidden"
          name="recaptcha_token"
          id="recaptcha_token_contact">


        <!-- SUBMIT -->
        <button type="submit" class="btn-submit">

          Get Free Quote

          <svg viewBox="0 0 24 24">
            <path d="M5 12h14M13 6l6 6-6 6"/>
          </svg>

        </button>


        <div class="form-note">

          <svg viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="10" rx="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>

          Your details are 100% safe &amp; confidential

        </div>

      </form>


      <!-- SUCCESS MESSAGE -->
      <div class="form-ok" id="formOk">

        <div class="tick">
          <svg viewBox="0 0 24 24">
            <path d="M20 6 9 17l-5-5"/>
          </svg>
        </div>

        <h4>Thank You! 🎉</h4>

        <p>
          Your enquiry has been received. Our wedding planner will contact you shortly.
        </p>

      </div>

    </div>

  </div>
</section>


<!-- ========================= MOBILE STICKY BAR ========================= -->

<div class="mobile-bar">

  <a href="tel:+917897444744" class="mb-call">

    <svg viewBox="0 0 24 24">
      <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>
    </svg>

    Call Now

  </a>


  <a href="#home" class="mb-quote">

    <svg viewBox="0 0 24 24">
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
      <path d="M14 2v6h6M9 15h6M9 11h3"/>
    </svg>

    Free Quote

  </a>

</div>


<!-- ========================= GOOGLE reCAPTCHA ========================= -->

<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>

<script>

document.getElementById('enqForm').addEventListener('submit', function(e) {

    e.preventDefault();

    var form = this;

    /* Check required fields */
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    /* Generate Google reCAPTCHA token */
    grecaptcha.ready(function() {

        grecaptcha.execute(
            '6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st',
            { action: 'submit' }
        ).then(function(token) {

            /* Put token into hidden field */
            document.getElementById('recaptcha_token_contact').value = token;

            /* Send form to mail.php */
            form.submit();

        });

    });

});

</script>

<!-- ══════════════════════════════════════════════
     02 · TRUSTED WEDDING PLANNERS (About / Intro)
     ══════════════════════════════════════════════ -->
<section class="sec sec--white" id="about">
 <div class="wrap about">

  <div class="about-media">
    <img class="am-1" src="https://aahadecorevents.com/events/wedding-and-reception/marriage-planners-in-chennai.jpg" alt="Trusted wedding planners in Chennai decorating a traditional mandap">
    <img class="am-2" src="https://aahadecorevents.com/events/wedding-and-reception/wedding-event-planners-in-chennai.jpg" alt="Luxury reception stage decoration in Chennai">
    <div class="am-badge">
      <div class="ic"><svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.7-9.3-9.1A5.2 5.2 0 0 1 12 6.6a5.2 5.2 0 0 1 9.3 5.3C19.5 16.3 12 21 12 21Z"/></svg></div>
      <div><strong>500+</strong><span>Weddings Planned</span></div>
    </div>
  </div>

  <div class="about-copy">
    <div class="shead left" style="margin-bottom:24px">
      <span class="eyebrow">About Us</span>
      <h2>Trusted <span>Wedding Planners in Chennai</span> for Every Celebration</h2>
      <div class="divider"></div>
    </div>

    <p>Planning a wedding involves <strong>hundreds of decisions</strong>, and our professional wedding planners in Chennai make the entire journey effortless. With years of experience in organizing traditional, luxury, destination, and themed weddings, we ensure every detail is handled with perfection.</p>

    <p>Whether you need complete wedding planning or specific services such as wedding decoration, venue booking, photography, catering, or entertainment, our dedicated team works closely with you to create a <strong>personalized wedding experience</strong>.</p>

    <p>We have built strong relationships with Chennai's leading venues and trusted vendors, allowing us to deliver <strong>premium services at competitive prices</strong> while maintaining the highest quality standards.</p>

    <div class="about-mini">
      <div class="mini"><strong>12+</strong><span>Years of Experience</span></div>
      <div class="mini"><strong>200+</strong><span>Venue &amp; Vendor Partners</span></div>
      <div class="mini"><strong>100%</strong><span>On-Time Execution</span></div>
    </div>

    <div class="hero-btns" style="margin-bottom:0">
      <a href="#contact" class="btn btn-call">Book Free Consultation</a>
      <a href="#services" class="btn" style="background:rgba(124,58,237,.09);color:var(--purple)">View Our Services</a>
    </div>
  </div>

 </div>
</section>

<!-- ══════════════════════════════════════════════
     03 · OUR WEDDING PLANNING SERVICES (6 cards)
     ══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="services">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">What We Do</span>
    <h2>Our <span>Wedding Planning Services</span> in Chennai</h2>
    <p>Complete wedding solutions under one roof — planning, decor, venue, catering, photography and entertainment.</p>
    <div class="divider"></div>
  </div>

  <div class="svc-grid">

   <article class="svc-card a-purple">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.7-9.3-9.1A5.2 5.2 0 0 1 12 6.6a5.2 5.2 0 0 1 9.3 5.3C19.5 16.3 12 21 12 21Z"/></svg></div>
     <h3>Complete Wedding Planning</h3>
     <p class="svc-desc">Our end-to-end wedding planning service covers every aspect of your celebration.</p>
     <ul class="svc-list">
       <li>Wedding Budget Planning</li>
       <li>Venue Selection &amp; Booking</li>
       <li>Vendor Management</li>
       <li>Timeline Planning</li>
       <li>Guest Coordination</li>
       <li>Wedding Day Execution</li>
     </ul>
     <a href="#contact" class="svc-link">Enquire Now <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <article class="svc-card a-green">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.6"/><path d="M12 9.4c0-2.4 1-4.4 2.6-4.4S17 6.4 17 8c0 1.4-1.1 2.4-2.6 2.9M12 14.6c0 2.4-1 4.4-2.6 4.4S7 17.6 7 16c0-1.4 1.1-2.4 2.6-2.9M9.4 12c-2.4 0-4.4-1-4.4-2.6S6.4 7 8 7c1.4 0 2.4 1.1 2.9 2.6M14.6 12c2.4 0 4.4 1 4.4 2.6S17.6 17 16 17c-1.4 0-2.4-1.1-2.9-2.6"/></svg></div>
     <h3>Wedding Decoration Services</h3>
     <p class="svc-desc">Create beautiful and memorable wedding spaces with customized decorations.</p>
     <ul class="svc-list">
       <li>Floral Decoration</li>
       <li>Mandap Decoration</li>
       <li>Stage Decoration</li>
       <li>Reception Decoration</li>
       <li>Entrance Decoration</li>
       <li>Theme-Based Wedding Decor</li>
       <li>Table &amp; Seating Decoration</li>
     </ul>
     <a href="#contact" class="svc-link">View Decor Ideas <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <article class="svc-card a-blue">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V8l7-4 7 4v13M9.5 21v-5h5v5M8.5 11h.01M15.5 11h.01"/></svg></div>
     <h3>Wedding Venue Selection</h3>
     <p class="svc-desc">We help you find the perfect venue that matches your budget, guest count, and wedding style.</p>
     <ul class="svc-list">
       <li>Banquet Halls</li>
       <li>Luxury Hotels</li>
       <li>Resorts</li>
       <li>Outdoor Venues</li>
       <li>Farmhouses</li>
       <li>Convention Centres</li>
       <li>Beach Wedding Venues</li>
     </ul>
     <a href="#contact" class="svc-link">Check Availability <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <article class="svc-card a-orange">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M4 4v7a3 3 0 0 0 6 0V4M7 4v7M7 14v6M17 4c-1.6 1.4-2.4 3.4-2.4 5.6 0 1.6.8 2.4 2.4 2.4V20"/></svg></div>
     <h3>Catering Services</h3>
     <p class="svc-desc">Offer your guests an exceptional dining experience.</p>
     <ul class="svc-list">
       <li>South Indian Cuisine</li>
       <li>North Indian Cuisine</li>
       <li>Multi-Cuisine Buffet</li>
       <li>Live Food Counters</li>
       <li>Traditional Wedding Menu</li>
       <li>Customized Catering Packages</li>
     </ul>
     <a href="#contact" class="svc-link">Request Menu <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <article class="svc-card a-purple">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M3 8.5A2.5 2.5 0 0 1 5.5 6h1.9l1.3-2h6.6l1.3 2h1.9A2.5 2.5 0 0 1 21 8.5v8A2.5 2.5 0 0 1 18.5 19h-13A2.5 2.5 0 0 1 3 16.5Z"/><circle cx="12" cy="12.5" r="3.4"/></svg></div>
     <h3>Wedding Photography &amp; Videography</h3>
     <p class="svc-desc">Capture every special moment with professional photographers.</p>
     <ul class="svc-list">
       <li>Candid Photography</li>
       <li>Traditional Photography</li>
       <li>Cinematic Wedding Films</li>
       <li>Drone Videography</li>
       <li>Live Streaming</li>
       <li>Pre-Wedding Shoots</li>
     </ul>
     <a href="#gallery" class="svc-link">See Portfolio <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <article class="svc-card a-orange">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M9 18V6l10-2v12"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg></div>
     <h3>Entertainment &amp; Guest Experience</h3>
     <p class="svc-desc">Keep your guests entertained throughout the celebration.</p>
     <ul class="svc-list">
       <li>Live Bands</li>
       <li>DJs</li>
       <li>Celebrity Performances</li>
       <li>Traditional Dance Shows</li>
       <li>Anchors &amp; Emcees</li>
       <li>Wedding Games &amp; Activities</li>
     </ul>
     <a href="#contact" class="svc-link">Book Entertainment <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     04 · WHY CHOOSE OUR WEDDING PLANNING COMPANY
     ══════════════════════════════════════════════ -->
<section class="sec sec--white" id="why-us">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Why Us</span>
    <h2>Why Choose Our <span>Wedding Planning Company</span> in Chennai?</h2>
    <p>Choosing the right wedding planner can make all the difference. Our team is committed to delivering exceptional service with creativity, professionalism, and attention to detail.</p>
    <div class="divider"></div>
  </div>

  <div class="why-grid">
    <div class="why-tile a-purple"><div class="wic"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/></svg></div><h4>Experienced Wedding Planners</h4></div>
    <div class="why-tile a-orange"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div><h4>Customized Wedding Solutions</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><h4>Transparent Pricing</h4></div>
    <div class="why-tile a-blue"><div class="wic"><svg viewBox="0 0 24 24"><path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1ZM9 7V5h6v2"/></svg></div><h4>Reliable Vendor Network</h4></div>
    <div class="why-tile a-purple"><div class="wic"><svg viewBox="0 0 24 24"><path d="m12 3 2.4 5.3 5.6.6-4.2 3.9 1.2 5.7L12 15.8 6.9 18.5l1.2-5.7L4 8.9l5.6-.6Z"/></svg></div><h4>Creative Wedding Themes</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M5 5l3 3M16 16l3 3M19 5l-3 3M8 16l-3 3"/></svg></div><h4>Premium Decoration Concepts</h4></div>
    <div class="why-tile a-orange"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><h4>Timely Event Execution</h4></div>
    <div class="why-tile a-blue"><div class="wic"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div><h4>Personalized Planning</h4></div>
    <div class="why-tile a-purple"><div class="wic"><svg viewBox="0 0 24 24"><path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg></div><h4>Complete Wedding Management</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 11a9 9 0 0 1 18 0v5a3 3 0 0 1-3 3h-2v-7h5M3 12h5v7H6a3 3 0 0 1-3-3Z"/></svg></div><h4>Excellent Customer Support</h4></div>
  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     05 · WEDDINGS WE SPECIALIZE IN (chip cloud)
     ══════════════════════════════════════════════ -->
<section class="spec" id="wedding-types">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Our Expertise</span>
    <h2>Weddings We <span>Specialize In</span></h2>
    <p>We organize weddings of every style and tradition.</p>
  </div>

  <div class="chip-cloud">
    <a href="#contact" class="chip">Traditional South Indian Weddings</a>
    <a href="#contact" class="chip">Hindu Weddings</a>
    <a href="#contact" class="chip">Christian Weddings</a>
    <a href="#contact" class="chip">Muslim Weddings</a>
    <a href="#contact" class="chip">Tamil Weddings</a>
    <a href="#contact" class="chip">Telugu Weddings</a>
    <a href="#contact" class="chip">Luxury Weddings</a>
    <a href="#contact" class="chip">Destination Weddings</a>
    <a href="#contact" class="chip">Beach Weddings</a>
    <a href="#contact" class="chip">Budget Weddings</a>
    <a href="#contact" class="chip">Engagement Ceremonies</a>
    <a href="#contact" class="chip">Reception Events</a>
    <a href="#contact" class="chip">Mehendi Functions</a>
    <a href="#contact" class="chip">Haldi Ceremonies</a>
    <a href="#contact" class="chip">Sangeet Nights</a>
  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     06 · OUR WEDDING PLANNING PROCESS (6-step)
     ══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="process">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">How It Works</span>
    <h2>Our <span>Wedding Planning Process</span></h2>
    <p>A clear, six-step journey from your first call to the final farewell.</p>
    <div class="divider"></div>
  </div>

  <div class="steps" style="margin-top:56px">
    <div class="step s1"><div class="num">1</div><h4>Initial Consultation</h4><p>Understand your wedding vision, budget, and expectations.</p></div>
    <div class="step s2"><div class="num">2</div><h4>Wedding Planning</h4><p>Develop a customized wedding plan and timeline.</p></div>
    <div class="step s3"><div class="num">3</div><h4>Vendor Coordination</h4><p>Select and manage trusted vendors for every service.</p></div>
    <div class="step s4"><div class="num">4</div><h4>Design &amp; Preparation</h4><p>Finalize decor themes, logistics, invitations, and schedules.</p></div>
    <div class="step s5"><div class="num">5</div><h4>Wedding Day Management</h4><p>Coordinate every activity to ensure a smooth and memorable celebration.</p></div>
    <div class="step s6"><div class="num">6</div><h4>Post-Wedding Support</h4><p>Complete event wrap-up and vendor coordination after the celebration.</p></div>
  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     07 · AREAS WE SERVE IN CHENNAI (chips + map)
     ══════════════════════════════════════════════ -->
<section class="sec sec--white" id="areas">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Service Coverage</span>
    <h2>Areas We <span>Serve in Chennai</span></h2>
    <p>Our wedding planning services are available across Chennai, including:</p>
    <div class="divider"></div>
  </div>

  <div class="areas">
   <div class="loc-grid">
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Anna Nagar</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Adyar</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>T. Nagar</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Velachery</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>OMR</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>ECR</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Tambaram</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Porur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Chromepet</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Medavakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Pallikaranai</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Perungudi</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Mylapore</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Nungambakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Egmore</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Ambattur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Avadi</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Sholinganallur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Guindy</a>
     <a href="#contact" class="loc all"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/></svg>All Nearby Locations</a>
   </div>

   <aside class="map-card">
     <h4>Serving All of Chennai</h4>
     <p>Can't find your locality? We cover every neighbourhood in and around Chennai — just call and confirm your date.</p>
     <div class="map-frame">
       <iframe src="https://www.google.com/maps?q=Chennai&output=embed" loading="lazy" title="Wedding planners service area Chennai"></iframe>
     </div>
     <a href="tel:+917897444744" class="btn btn-call">Check My Location</a>
   </aside>
  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     08 · EXPLORE OUR EVENT GALLERY (filter + lightbox)
     ══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="gallery">
 <div class="wrap">

  <div class="shead">
    <span class="eyebrow">Portfolio</span>
    <h2>Explore Our <span>Event Gallery</span></h2>
    <p>Our gallery showcases a wide range of successfully organized events across Chennai, including:</p>
    <div class="divider"></div>
  </div>

  <div class="gal-filter">
    <button class="on" data-f="all">All Events</button>
    <button data-f="wedding">Weddings</button>
    <button data-f="decor">Decoration</button>
    <button data-f="engagement">Engagement</button>
    <button data-f="reception">Reception</button>
    <button data-f="haldi">Mehendi &amp; Haldi</button>
    <button data-f="birthday">Birthday &amp; Others</button>
  </div>

<div class="gal-grid" id="galGrid">

  <figure class="gal-item" data-c="wedding">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/IMG-20250713-WA0012.jpg"
         alt="Traditional wedding decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Traditional Wedding</strong>
      <span>Wedding Decoration</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="decor">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/IMG-20250618-WA0010.jpg"
         alt="Wedding stage decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Stage Decoration</strong>
      <span>Premium Wedding Decor</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="engagement">
    <img src="https://aahadecorevents.com/events/best-wedding-planners-in-chennai.jpg"
         alt="Best wedding planners in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Wedding Celebration</strong>
      <span>Chennai</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="reception">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/IMG-20250629-WA0002.jpg"
         alt="Wedding reception decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Reception Event</strong>
      <span>Elegant Reception Setup</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="haldi">
    <img src="https://aahadecorevents.com/events/wedding-gallery/03.jpg"
         alt="Haldi and wedding function decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Haldi Ceremony</strong>
      <span>Wedding Celebration</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="wedding">
    <img src="https://aahadecorevents.com/events/wedding-gallery/05.jpg"
         alt="Wedding celebration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Wedding Celebration</strong>
      <span>Chennai</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="decor">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/04.jpg"
         alt="Wedding entrance and venue decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Wedding Decor</strong>
      <span>Theme-Based Setup</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="birthday">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/05.jpg"
         alt="Wedding event decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Event Celebration</strong>
      <span>Chennai</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="haldi">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/06.jpg"
         alt="Wedding function decoration in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Wedding Function</strong>
      <span>Elegant Decor</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="wedding">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/wedding-decor-in-chennai.jpg"
         alt="Wedding decor in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Wedding Decoration</strong>
      <span>Chennai</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="reception">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/marriage-event-planners-in-chennai.jpg"
         alt="Marriage event planners in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Marriage Event Planning</strong>
      <span>Chennai</span>
    </figcaption>
  </figure>

  <figure class="gal-item" data-c="birthday">
    <img src="https://aahadecorevents.com/events/wedding-and-reception/wedding-event-organisers-in-chennai.jpg"
         alt="Wedding event organisers in Chennai">
    <figcaption class="ov">
      <span class="zoom">
        <svg viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="7"/>
          <path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>
        </svg>
      </span>
      <strong>Wedding Event Organisers</strong>
      <span>Chennai</span>
    </figcaption>
  </figure>

</div>

  <div style="text-align:center;margin-top:40px">
    <a href="#contact" class="btn btn-call">Request Full Portfolio</a>
  </div>

 </div>
</section>

<div class="lb" id="lightbox"><button class="x" id="lbX" aria-label="Close"><svg viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg></button><img id="lbImg" src="" alt=""></div>

<!-- ══════════════════════════════════════════════
     09 · WHAT OUR CLIENTS SAY (5 testimonials)
     ══════════════════════════════════════════════ -->
<section class="sec sec--white" id="reviews">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Testimonials</span>
    <h2>What Our <span>Clients Say</span></h2>
    <p>Real feedback from families who celebrated with Aaha Decor Events.</p>
    <div class="divider"></div>
  </div>

  <div class="rev-top">
    <div class="rev-score">
      <div><div class="big">4.9</div><div class="st">★★★★★</div></div>
      <div><strong style="color:var(--ink);font-size:15px">Excellent Rating</strong>
        <small>Based on 500+ happy clients in Chennai</small></div>
    </div>
  </div>

  <div class="rev-grid">

    <article class="rev a-purple">
      <span class="quote">”</span>
      <div class="stars">★★★★★</div>
      <h4>Beautifully Organized Engagement Ceremony</h4>
      <p>"Aaha Decor Events made our engagement ceremony truly unforgettable. The stage decoration, floral arrangements, and overall coordination were beyond our expectations. Everything was completed on time, and our guests couldn't stop praising the setup. Highly recommended!"</p>
      <div class="who"><div class="av">P</div>
        <div><strong>Priya &amp; Arjun</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-orange">
      <span class="quote">”</span>
      <div class="stars">★★★★★</div>
      <h4>Professional Team and Stunning Decorations</h4>
      <p>"From planning to execution, the team handled every detail with professionalism. They understood our vision perfectly and created a beautiful event within our budget. Thank you for making our special day memorable."</p>
      <div class="who"><div class="av">D</div>
        <div><strong>Divya R.</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-blue">
      <span class="quote">”</span>
      <div class="stars">★★★★★</div>
      <h4>Excellent Service from Start to Finish</h4>
      <p>"The entire process was stress-free because of Aaha Decor Events. Their creative ideas, attention to detail, and timely execution exceeded our expectations. We would definitely choose them again for future celebrations."</p>
      <div class="who"><div class="av">K</div>
        <div><strong>Karthik &amp; Family</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-green">
      <span class="quote">”</span>
      <div class="stars">★★★★★</div>
      <h4>Worth Every Penny</h4>
      <p>"We were looking for elegant decoration at a reasonable price, and Aaha Decor Events delivered exactly that. The quality of the decor and the team's dedication were outstanding. Everyone loved the event!"</p>
      <div class="who"><div class="av">S</div>
        <div><strong>Sneha M.</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-purple">
      <span class="quote">”</span>
      <div class="stars">★★★★★</div>
      <h4>Highly Recommended Event Planners</h4>
      <p>"Their creativity, professionalism, and commitment made our celebration truly special. From the first consultation to the final execution, everything was handled perfectly. Thank you for creating unforgettable memories for our family."</p>
      <div class="who"><div class="av">R</div>
        <div><strong>Rajesh Kumar</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev" style="background:linear-gradient(135deg,#7C3AED,#9333EA);border:0;display:flex;
      flex-direction:column;justify-content:center;text-align:center;color:#fff">
      <h4 style="color:#fff;font-size:20px">Ready to be our next happy couple?</h4>
      <p style="color:rgba(255,255,255,.85)">Get a free consultation and a customized wedding package today.</p>
      <a href="#contact" class="btn" style="background:#fff;color:var(--purple);justify-content:center">Book Free Consultation</a>
    </article>

  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     10 · FREQUENTLY ASKED QUESTIONS (20 · 2-col accordion)
     ══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="faq">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Support</span>
    <h2>Frequently Asked <span>Questions</span></h2>
    <p>Everything you need to know before hiring wedding planners in Chennai.</p>
    <div class="divider"></div>
  </div>

  <div class="faq-cols" id="faqWrap">

   <div style="display:grid;gap:18px">
    <div class="faq"><button class="faq-q"><span class="n">1</span>Why should I hire the best wedding planners in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Hiring the best wedding planners in Chennai ensures your wedding is professionally planned, stress-free, and perfectly executed from start to finish.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">2</span>What services do your wedding planners in Chennai offer?<span class="pm"></span></button><div class="faq-a"><p>Our wedding planners in Chennai provide venue booking, wedding decoration, catering, photography, entertainment, guest management, vendor coordination, and complete wedding planning services.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">3</span>How much do wedding planning services in Chennai cost?<span class="pm"></span></button><div class="faq-a"><p>The cost of wedding planning services in Chennai depends on your budget, guest count, venue, decorations, catering, and additional services. We offer customized packages for every requirement.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">4</span>Are you one of the best wedding planners in Chennai for luxury weddings?<span class="pm"></span></button><div class="faq-a"><p>Yes, we are recognized as one of the best wedding planners in Chennai, specializing in luxury weddings with premium venues, elegant decor, and personalized experiences.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">5</span>Can your wedding planners in Chennai help us choose the perfect venue?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our experienced wedding planners in Chennai help you select and book the ideal wedding venue based on your budget, location, and guest count.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">6</span>Do you provide destination wedding planner Chennai services?<span class="pm"></span></button><div class="faq-a"><p>Yes. As a trusted destination wedding planner in Chennai, we organize beautiful destination weddings across Tamil Nadu and India.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">7</span>Do you provide wedding decoration in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. We offer premium wedding decoration in Chennai, including floral decor, stage decoration, mandap decoration, reception decor, and customized wedding themes.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">8</span>Do your wedding organisers in Chennai arrange catering services?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding organisers in Chennai work with leading caterers to provide South Indian, North Indian, vegetarian, non-vegetarian, and multi-cuisine menus.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">9</span>Can your wedding event management company in Chennai manage only the wedding day?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding event management company in Chennai offers dedicated wedding day coordination to ensure your event runs smoothly.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">10</span>When should I book wedding planners in Chennai?<span class="pm"></span></button><div class="faq-a"><p>It is recommended to book wedding planners in Chennai at least 6–12 months before your wedding to secure the best venues and vendors.</p></div></div>
   </div>

   <div style="display:grid;gap:18px">
    <div class="faq"><button class="faq-q"><span class="n">11</span>Do you provide photography through your wedding planning services in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding planning services in Chennai include candid photography, traditional photography, cinematic videography, drone shoots, and live streaming.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">12</span>Can your wedding organisers in Chennai arrange guest accommodation?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding organisers in Chennai manage guest accommodation, transportation, airport pickups, and hospitality services.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">13</span>Do you organize engagement and reception events as part of your wedding planning services in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding planning services in Chennai include engagement ceremonies, mehendi, haldi, sangeet, reception events, and complete wedding celebrations.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">14</span>Can I hire your marriage planner in Chennai within my budget?<span class="pm"></span></button><div class="faq-a"><p>Absolutely. Our experienced marriage planner in Chennai creates customized wedding packages to suit every budget without compromising quality.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">15</span>Do your wedding planners in Chennai coordinate with all vendors?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding planners in Chennai coordinate decorators, photographers, caterers, makeup artists, entertainers, and every wedding vendor.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">16</span>Do you organize traditional South Indian weddings as wedding organisers in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our wedding organisers in Chennai specialize in traditional Tamil, Telugu, Kannada, Christian, Muslim, and multicultural weddings.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">17</span>Can your luxury wedding planner in Chennai create customized wedding themes?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our luxury wedding planner in Chennai designs unique wedding themes including royal, floral, beach, traditional, and modern concepts.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">18</span>Which areas do your best wedding planners in Chennai serve?<span class="pm"></span></button><div class="faq-a"><p>Our best wedding planners in Chennai provide services across Anna Nagar, Adyar, T. Nagar, Velachery, OMR, ECR, Tambaram, Guindy, Porur, Ambattur, and all surrounding locations.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">19</span>Why choose your wedding management company in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Our wedding management company in Chennai is known for experienced planners, creative concepts, transparent pricing, trusted vendors, and flawless wedding execution.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">20</span>How can I book your best wedding planners in Chennai?<span class="pm"></span></button><div class="faq-a"><p>You can contact our best wedding planners in Chennai via phone, WhatsApp, email, or our online enquiry form to schedule a free consultation and start planning your dream wedding.</p></div></div>
   </div>

  </div>
 </div>
</section>

<!-- ══════════════════════════════════════════════
     11 · CONTACT CTA (gradient band + 3 action cards)
     ══════════════════════════════════════════════ -->
<section class="cta" id="contact">
 <div class="wrap">
  <span class="eyebrow">Get In Touch</span>
  <h2>Contact the <span>Best Wedding Planners</span> in Chennai</h2>
  <p class="lead">Make your dream wedding a reality with our experienced wedding planning team. Whether you're planning a traditional wedding, luxury celebration, or destination wedding, we provide personalized planning, creative designs, and flawless execution.</p>

  <div class="act-grid">
    <a href="tel:+917897444744" class="act a-purple">
      <div class="ai"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg></div>
      <strong>Call Us Today</strong><span>+91 7897444744</span>
    </a>

    <a href="https://wa.me/917897444744?text=Hi,%20I%20want%20to%20plan%20my%20wedding%20in%20Chennai" target="_blank" rel="noopener" class="act a-green">
      <div class="ai"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.3A8.4 8.4 0 1 1 21 11.5Z"/></svg></div>
      <strong>WhatsApp Now</strong><span>Instant reply within minutes</span>
    </a>

    <a href="#home" class="act a-orange">
      <div class="ai"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></div>
      <strong>Book Your Free Consultation</strong><span>Fill the enquiry form</span>
    </a>
  </div>

   <p class="cta-foot">Prefer email? Write to us at <a href="mailto:info@aahadecorevents.com">info@aahadecorevents.com</a> — we reply within 2 hours.</p>
 </div>
</section>




<script type="application/ld+json">
{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
{"@type":"Question","name":"Why should I hire the best wedding planners in Chennai?","acceptedAnswer":{"@type":"Answer","text":"Hiring the best wedding planners in Chennai ensures your wedding is professionally planned, stress-free, and perfectly executed from start to finish."}},
{"@type":"Question","name":"How much do wedding planning services in Chennai cost?","acceptedAnswer":{"@type":"Answer","text":"The cost depends on your budget, guest count, venue, decorations, catering, and additional services. We offer customized packages for every requirement."}},
{"@type":"Question","name":"When should I book wedding planners in Chennai?","acceptedAnswer":{"@type":"Answer","text":"It is recommended to book wedding planners in Chennai at least 6–12 months before your wedding to secure the best venues and vendors."}}
]}
</script>

 <!-- JavaScript -->
    <script src="assets/js/wedding-planner.js"></script>
    
    
    
<script>
document.addEventListener("click", function (e) {
    const button = e.target.closest('a[href="#contact"]');

    if (button) {
        e.preventDefault();

        const message = "Hi, I’m interested in your wedding planning services. I’d like to discuss my requirements.";
        const whatsappURL =
            "https://wa.me/917897444744?text=" +
            encodeURIComponent(message);

        window.open(whatsappURL, "_blank");
    }
});
</script>


    
<?php include 'footer.php'; ?>

</body>
</html>
