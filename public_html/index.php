<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
<title>Event Management Company in Chennai | Aaha Decor Events</title>

<meta name="description" content="Aaha Decor Events is a leading event management company in Chennai offering professional event planning, wedding planning, corporate events, birthday parties, event decoration, entertainment and complete event management services.">

<meta name="robots" content="index, follow">

<link rel="canonical" href="https://www.aahadecorevents.com/index.php">

<!-- Open Graph -->
<meta property="og:title" content="Event Management Company in Chennai | Aaha Decor Events">
<meta property="og:description" content="Professional event planners and organisers in Chennai for weddings, corporate events, birthdays, engagements and special celebrations.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.aahadecorevents.com/index.php">

<link rel="stylesheet" href="assets/css/home.css">

<style>

/* =========================
   ROOT
========================= */

:root{
  --accent:#c59b62;
  --accent-dark:#9b713d;
  --dark:#171717;
  --text:#3d3d3d;
  --muted:#707070;
  --soft:#f8f6f2;
  --white:#fff;
  --border:#e9e4dc;
  --radius:16px;
  --shadow:0 10px 30px rgba(0,0,0,.07);
}

/* =========================
   GLOBAL
========================= */

*{
  box-sizing:border-box;
}

html{
  scroll-behavior:smooth;
}

body{
  margin:0;
  font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
  color:var(--text);
  font-size:15px;
  line-height:1.65;
  background:#fff;
}

.container{
  width:min(1120px,92%);
  margin:auto;
}

.section{
  padding:72px 0;
}

.section.soft{
  background:var(--soft);
}

.section-title{
  max-width:760px;
  margin:0 auto 38px;
  text-align:center;
}

.eyebrow{
  display:inline-block;
  margin-bottom:8px;
  font-size:11px;
  line-height:1.2;
  letter-spacing:.14em;
  text-transform:uppercase;
  font-weight:700;
  color:var(--accent);
}

h1,
h2,
h3,
p{
  margin-top:0;
}

h1{
  font-size:clamp(34px,5vw,58px);
  line-height:1.08;
  margin-bottom:16px;
}

h2{
  font-size:clamp(27px,3vw,38px);
  line-height:1.18;
  margin-bottom:12px;
  color:var(--dark);
}

h3{
  font-size:18px;
  line-height:1.3;
  margin-bottom:7px;
  color:var(--dark);
}

p{
  font-size:14px;
  color:var(--muted);
  margin-bottom:14px;
}

/* =========================
   BUTTONS
========================= */

.btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-height:44px;
  padding:10px 18px;
  border-radius:8px;
  font-size:13px;
  font-weight:700;
  text-decoration:none;
  margin:4px 6px 4px 0;
  transition:.2s ease;
}

.btn-primary{
  background:var(--accent);
  color:#fff;
}

.btn-primary:hover{
  background:var(--accent-dark);
  transform:translateY(-2px);
}

.btn-outline{
  border:1px solid rgba(255,255,255,.65);
  color:#fff;
}

.btn-outline:hover{
  background:#fff;
  color:var(--dark);
}

/* =========================
   HERO
========================= */

.hero{
  min-height:680px;
  position:relative;
  display:flex;
  align-items:center;
  overflow:hidden;
  color:#fff;
}

.hero-slides,
.hero-slide{
  position:absolute;
  inset:0;
}

.hero-slide{
  background-size:cover;
  background-position:center;
  opacity:0;
  transition:opacity .6s ease;
}

.hero-slide.active{
  opacity:1;
}

.hero:after{
  content:"";
  position:absolute;
  inset:0;
  background:
  linear-gradient(
    90deg,
    rgba(0,0,0,.76),
    rgba(0,0,0,.40),
    rgba(0,0,0,.15)
  );
}

.hero-content{
  position:relative;
  z-index:2;
  width:min(900px,92%);
  margin:auto;
  padding:80px 0;
}

.hero h1,
.hero h2,
.hero p{
  color:#fff;
}

.hero h2{
  font-size:18px;
  font-weight:500;
  max-width:760px;
}

.hero-copy{
  font-size:15px;
  max-width:730px;
}

.hero-checks{
  display:flex;
  flex-wrap:wrap;
  gap:8px;
  margin:22px 0;
}

.hero-checks span{
  padding:7px 11px;
  border:1px solid rgba(255,255,255,.28);
  border-radius:50px;
  font-size:12px;
  background:rgba(255,255,255,.08);
  backdrop-filter:blur(5px);
}

.hero-dots{
  position:absolute;
  z-index:3;
  bottom:25px;
  left:50%;
  transform:translateX(-50%);
  display:flex;
  gap:7px;
}

.hero-dot{
  width:7px;
  height:7px;
  border:0;
  border-radius:50%;
  background:rgba(255,255,255,.5);
  padding:0;
}

.hero-dot.active{
  background:#fff;
}

/* =========================
   ABOUT
========================= */

.about-grid{
  display:grid;
  grid-template-columns:.85fr 1.15fr;
  gap:55px;
  align-items:start;
}

.about-copy strong{
  color:var(--dark);
}

.keyword-line,
.locations,
.service-list{
  display:flex;
  flex-wrap:wrap;
  gap:8px;
}

.keyword-line span,
.location,
.service-item{
  padding:7px 10px;
  border:1px solid var(--border);
  border-radius:50px;
  font-size:12px;
  color:#555;
  background:#fff;
}

/* =========================
   CARDS
========================= */

.card-grid,
.process-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:16px;
}

.info-card,
.process,
.testimonial,
.stat{
  background:#fff;
  border:1px solid var(--border);
  border-radius:var(--radius);
  padding:22px;
  box-shadow:var(--shadow);
}

.info-number,
.process-no{
  font-size:12px;
  font-weight:800;
  color:var(--accent);
  margin-bottom:15px;
}

/* =========================
   VISUAL CARDS
========================= */

.visual-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.visual-card{
  overflow:hidden;
  background:#fff;
  border:1px solid var(--border);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  transition:.25s ease;
}

.visual-card:hover{
  transform:translateY(-4px);
}

.visual-card img{
  width:100%;
  height:210px;
  object-fit:cover;
  display:block;
}

.visual-card-body{
  padding:18px;
}

.text-link{
  display:inline-block;
  margin-top:5px;
  color:var(--accent-dark);
  font-size:12px;
  font-weight:700;
  text-decoration:none;
}

/* =========================
   SERVICES
========================= */

.service-list{
  margin-top:28px;
  justify-content:center;
}

/* =========================
   STATS
========================= */

.stats{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:16px;
}

.stat{
  text-align:center;
}

.stat strong{
  display:block;
  font-size:30px;
  line-height:1;
  color:var(--dark);
  margin-bottom:8px;
}

.stat span{
  font-size:12px;
  color:var(--muted);
}

/* =========================
   GALLERY
========================= */

.gallery{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:10px;
}

.gallery img{
  width:100%;
  height:220px;
  object-fit:cover;
  border-radius:12px;
}

/* =========================
   TESTIMONIALS
========================= */

.testimonials{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:16px;
}

.stars{
  font-size:13px;
  letter-spacing:2px;
  margin-bottom:10px;
  color:var(--accent);
}

.testimonial strong{
  font-size:12px;
  color:var(--dark);
}

/* =========================
   LOCATIONS
========================= */

.locations{
  justify-content:center;
}

/* =========================
   FAQ
========================= */

.faq-section{
  background:#fff;
}

.faq-intro{
  max-width:760px;
  margin:0 auto 42px;
  text-align:center;
}

.faq-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:24px;
  align-items:start;
}

.faq-column{
  display:flex;
  flex-direction:column;
  gap:12px;
}

.faq-item{
  background:#fff;
  border:1px solid var(--border);
  border-radius:12px;
  overflow:hidden;
  transition:.25s ease;
}

.faq-item:hover{
  border-color:#d8c4a7;
}

.faq-item details{
  width:100%;
}

.faq-item summary{
  position:relative;
  display:flex;
  align-items:center;
  gap:14px;
  padding:18px 20px;
  cursor:pointer;
  list-style:none;
  font-size:14px;
  font-weight:700;
  color:var(--dark);
}

.faq-item summary::-webkit-details-marker{
  display:none;
}

.faq-number{
  flex:0 0 auto;
  min-width:30px;
  font-size:11px;
  font-weight:800;
  color:var(--accent);
  letter-spacing:.05em;
}

.faq-question{
  flex:1;
  padding-right:25px;
}

.faq-icon{
  position:absolute;
  right:20px;
  top:50%;
  transform:translateY(-50%);
  width:20px;
  height:20px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  font-weight:400;
  color:var(--accent-dark);
}

.faq-icon:before{
  content:"+";
}

.faq-item details[open] .faq-icon:before{
  content:"−";
}

.faq-item details[open] summary{
  background:#fcfaf7;
}

.faq-answer{
  padding:0 20px 18px 64px;
}

.faq-answer p{
  margin:0;
  font-size:13px;
  line-height:1.7;
}

/* =========================
   FINAL CTA
========================= */

.final-cta{
  padding:80px 0;
  text-align:center;
  background:#504747;
  color:#fff;
}

.final-cta h2,
.final-cta p{
  color:#fff;
}

.final-cta p{
  max-width:700px;
  margin:0 auto 10px;
  color:rgba(255,255,255,.75);
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:900px){

  .about-grid,
  .card-grid,
  .process-grid,
  .visual-grid,
  .stats,
  .testimonials{
    grid-template-columns:repeat(2,1fr);
  }

  .gallery{
    grid-template-columns:repeat(3,1fr);
  }

}

@media(max-width:700px){

  .faq-grid{
    grid-template-columns:1fr;
    gap:12px;
  }

}

@media(max-width:600px){

  body{
    font-size:14px;
  }

  .section{
    padding:52px 0;
  }

  .hero{
    min-height:650px;
  }

  .hero-content{
    padding:60px 0;
  }

  .hero h1{
    font-size:34px;
  }

  .hero h2{
    font-size:16px;
  }

  .hero-copy{
    font-size:14px;
  }

  .hero-checks{
    gap:6px;
  }

  .hero-checks span{
    font-size:10px;
    padding:6px 9px;
  }

  .btn{
    font-size:12px;
    padding:9px 14px;
  }

  .about-grid,
  .card-grid,
  .process-grid,
  .visual-grid,
  .stats,
  .testimonials{
    grid-template-columns:1fr;
  }

  .gallery{
    grid-template-columns:repeat(2,1fr);
  }

  .gallery img{
    height:170px;
  }

  .visual-card img{
    height:190px;
  }

  h2{
    font-size:28px;
  }

  h3{
    font-size:17px;
  }

  p{
    font-size:13px;
  }

  .faq-item summary{
    padding:16px;
    font-size:13px;
  }

  .faq-number{
    min-width:27px;
  }

  .faq-answer{
    padding:0 16px 16px 57px;
  }

}

/* =========================
   ACCESSIBILITY
========================= */

button:focus-visible,
a:focus-visible,
summary:focus-visible{
  outline:2px solid var(--accent);
  outline-offset:3px;
}

</style>


<!-- =========================
     EVENT PLANNER SCHEMA
========================= -->

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"EventPlanner",
  "name":"Aaha Decor Events",
  "url":"https://aahadecorevents.com/",
  "description":"Aaha Decor Events provides event management, event planning, decoration and celebration services in Chennai.",
  "areaServed":{
    "@type":"City",
    "name":"Chennai"
  },
  "sameAs":[]
}
</script>

</head>


<body>


<!-- =========================================================
     HERO
========================================================= -->

<section class="hero" id="top">

  <div class="hero-slides">

    <div
      class="hero-slide active"
      style="background-image:url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1900&q=90')">
    </div>

    <div
      class="hero-slide"
      style="background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1900&q=90')">
    </div>

    <div
      class="hero-slide"
      style="background-image:url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1900&q=90')">
    </div>

    <div
      class="hero-slide"
      style="background-image:url('https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1900&q=90')">
    </div>

  </div>


  <div class="hero-content">

    <span class="eyebrow">
      Aaha Decor Events
    </span>

    <h1>
      Event Management Company in Chennai for Celebrations That Matter
    </h1>

    <h2>
      Creative event planning, elegant decor and professional coordination for weddings, corporate events, birthdays and special occasions.
    </h2>

    <p class="hero-copy">

      Aaha Decor Events is a trusted name for
      <strong>Event Management in Chennai</strong>,
      helping families and businesses plan memorable celebrations with creativity,
      attention to detail and dependable coordination.

      From intimate family functions to large celebrations,
      our team provides personalized planning and complete
      <strong>Event Management Services in Chennai</strong>
      based on your requirements, venue and budget.

    </p>


    <div class="hero-checks">

      <span>Customized Event Planning</span>

      <span>Creative Event Decoration</span>

      <span>Wedding & Corporate Events</span>

      <span>Complete Event Coordination</span>

      <span>Professional Event Organisers</span>

    </div>


    <a class="btn btn-primary" href="#contact">
      Get a Free Quote
    </a>

    <a class="btn btn-outline" href="#events">
      Explore Our Events
    </a>

  </div>


  <div class="hero-dots">

    <button class="hero-dot active" aria-label="Slide 1"></button>

    <button class="hero-dot" aria-label="Slide 2"></button>

    <button class="hero-dot" aria-label="Slide 3"></button>

    <button class="hero-dot" aria-label="Slide 4"></button>

  </div>

</section>



<!-- =========================================================
     ABOUT
========================================================= -->

<section class="section" id="about">

  <div class="container about-grid">

    <div>

      <span class="eyebrow">
        About Aaha Decor Events
      </span>

      <h2>
        Experienced Event Planners in Chennai, Creating Celebrations Around You
      </h2>

    </div>


    <div class="about-copy">

      <p>

        Welcome to <strong>Aaha Decor Events</strong>, a professional team offering
        <strong>Event Management in Chennai</strong> for weddings, engagements,
        birthdays, corporate functions, receptions and private celebrations.

        We understand that every event is different. Our
        <strong>Event Planners in Chennai</strong>
        work closely with clients to understand their vision, preferred style,
        venue, guest requirements and budget before creating an event plan.

      </p>


      <p>

        As experienced
        <strong>Event Organisers in Chennai</strong>,
        we can coordinate essential event requirements such as stage decoration,
        floral decor, lighting, sound, entertainment, catering,
        photography and venue styling.

        Our objective is simple:
        make your event enjoyable for you while our team takes care of the details.

      </p>


      <p>

        Whether you are searching for
        <strong>Best Event Planners in Chennai</strong>
        for a wedding or looking for dependable support for a corporate function,
        Aaha Decor Events offers flexible event solutions planned around your celebration.

      </p>


      <div class="keyword-line">

        <span>Event Companies in Chennai</span>

        <span>Event Management in Chennai</span>

        <span>Event Organisers in Chennai</span>

        <span>Event Planners in Chennai</span>

        <span>Event Management Services</span>

      </div>

    </div>

  </div>

</section>



<!-- =========================================================
     WHY CHOOSE US
========================================================= -->

<section class="section soft" id="why-us">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Why Choose Aaha Decor Events?
      </span>

      <h2>
        A Reliable Choice for Event Management in Chennai
      </h2>

      <p>

        Choosing the right event company can make a major difference to your
        celebration. We combine planning, creativity, coordination and
        personalized service to create events that feel organized and memorable.

      </p>

    </div>


    <div class="card-grid">


      <article class="info-card">

        <div class="info-number">01</div>

        <h3>
          Personalized Event Planning
        </h3>

        <p>
          Every event begins with understanding your requirements, style,
          venue and budget. Our planners create a concept around your needs.
        </p>

      </article>


      <article class="info-card">

        <div class="info-number">02</div>

        <h3>
          Creative Event Decoration
        </h3>

        <p>
          From stage and floral decor to themes and venue styling,
          we create visually appealing spaces suited to the occasion.
        </p>

      </article>


      <article class="info-card">

        <div class="info-number">03</div>

        <h3>
          Complete Event Management
        </h3>

        <p>
          We coordinate multiple event requirements under one plan,
          helping you avoid the stress of managing different arrangements separately.
        </p>

      </article>


      <article class="info-card">

        <div class="info-number">04</div>

        <h3>
          Professional Coordination
        </h3>

        <p>
          From initial planning to event-day execution,
          our team keeps the important details organized.
        </p>

      </article>


      <article class="info-card">

        <div class="info-number">05</div>

        <h3>
          Flexible Event Solutions
        </h3>

        <p>
          We plan event requirements according to the scale,
          venue and budget of your celebration.
        </p>

      </article>


      <article class="info-card">

        <div class="info-number">06</div>

        <h3>
          Experienced Event Team
        </h3>

        <p>
          Our event professionals focus on creative execution,
          practical planning and a smooth experience for every client.
        </p>

      </article>


    </div>

  </div>

</section>



<!-- =========================================================
     EVENTS
========================================================= -->

<section class="section" id="events">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Events We Organise
      </span>

      <h2>
        Event Planning for Every Occasion in Chennai
      </h2>

      <p>

        From traditional ceremonies and family celebrations to business events,
        our team provides event planning solutions for different occasions.

      </p>

    </div>


    <div class="visual-grid">


      <!-- Wedding -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=900&q=85"
          alt="Wedding event management and decoration in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Wedding & Reception
          </h3>

          <p>
            Complete wedding planning with stage decoration,
            floral arrangements, reception styling and event coordination.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/wedding-planners-in-chennai.php">
            View Wedding Planning →
          </a>

        </div>

      </article>


      <!-- Engagement -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=85"
          alt="Engagement event planners in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Engagement Events
          </h3>

          <p>
            Personalized engagement planning with elegant decor,
            venue styling and arrangements for a beautiful celebration.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/engagement-planners-in-chennai.php">
            View Engagement Planning →
          </a>

        </div>

      </article>


      <!-- Corporate -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85"
          alt="Corporate event management company in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Corporate Events
          </h3>

          <p>
            Professional planning for annual days, conferences,
            product launches, business celebrations and company events.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/corporate-event-management-in-chennai.php">
            View Corporate Events →
          </a>

        </div>

      </article>


      <!-- Birthday -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=900&q=85"
          alt="Birthday event planners in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Birthday Parties
          </h3>

          <p>
            Theme-based birthday celebrations for children,
            milestone birthdays and family parties.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/birthday-event-planners-in-chennai.php">
            View Birthday Planning →
          </a>

        </div>

      </article>


      <!-- Anniversary -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=900&q=85"
          alt="Anniversary event planners and private party organisers in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Anniversary & Private Parties
          </h3>

          <p>
            Thoughtfully planned private celebrations with customized decor,
            entertainment, catering and venue arrangements.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/anniversary-event-planners-in-chennai.php">
            View Private Events →
          </a>

        </div>

      </article>


      <!-- Housewarming -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=900&q=85"
          alt="Housewarming decoration and event management in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Housewarming Ceremony
          </h3>

          <p>
            Traditional and contemporary decoration ideas for
            welcoming your family and guests into your new home.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/house-warming-decoration-in-chennai.php">
            View Housewarming Decor →
          </a>

        </div>

      </article>


      <!-- Temple -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=85"
          alt="Temple and social event organisers in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Temple & Social Events
          </h3>

          <p>
            Event planning for temple functions, cultural celebrations,
            community gatherings and traditional occasions.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/temple-and-social-event-planners-in-chennai.php">
            View Temple & Social Events →
          </a>

        </div>

      </article>


      <!-- School -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85"
          alt="School event organisers and annual day planners in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            School & Annual Day Events
          </h3>

          <p>
            Stage planning, sound, lighting, decoration and coordination
            for school functions and institutional celebrations.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/school-event-organizer-in-chennai.php">
            View School Events →
          </a>

        </div>

      </article>


      <!-- Puberty -->

      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=900&q=85"
          alt="Puberty ceremony event planners in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>
            Puberty Ceremony
          </h3>

          <p>
            Traditional decor, floral arrangements and personalized
            planning for meaningful family ceremonies.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/puberty-function-stage-decoration-in-chennai.php">
            View Ceremony Decor →
          </a>

        </div>

      </article>


    </div>

  </div>

</section>



<!-- =========================================================
     SERVICES
========================================================= -->

<section class="section soft" id="services">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Event Management Services in Chennai
      </span>

      <h2>
        Complete Event Services Under One Roof
      </h2>

      <p>

        Aaha Decor Events provides a range of event management services,
        allowing clients to coordinate decoration, entertainment,
        hospitality and event requirements through one experienced team.

      </p>

    </div>


    <div class="visual-grid">


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=900&q=85"
          alt="Stage decoration services in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Stage Decoration</h3>

          <p>
            Customized stage designs for weddings,
            receptions, engagements and special celebrations.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/stage-decoration-services-in-chennai.php">
            View Stage Decoration →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1523438885200-e635ba2c371e?auto=format&fit=crop&w=900&q=85"
          alt="Flower decoration services in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Flower Decoration</h3>

          <p>
            Floral arrangements and decorative concepts planned
            around your event theme and venue.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/flower-decoration-services-in-chennai.php">
            View Flower Decoration →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85"
          alt="DJ services and entertainment in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>DJ Parties</h3>

          <p>
            Music and DJ entertainment to create an energetic
            atmosphere for weddings, birthdays and celebrations.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/dj-services-in-chennai.php">
            View DJ Services →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=900&q=85"
          alt="Light and sound services for events in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Light & Sound</h3>

          <p>
            Event lighting and sound arrangements designed
            to enhance the atmosphere and guest experience.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/light-and-sound-services-in-chennai.php">
            View Light & Sound →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=900&q=85"
          alt="Event entertainment services in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Entertainment</h3>

          <p>
            Live entertainment and engaging experiences
            planned to keep guests involved throughout the event.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/event-entertainment-services-in-chennai.php">
            View Entertainment →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=900&q=85"
          alt="Bridal makeup artist services in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Hair Style & Makeup</h3>

          <p>
            Professional makeup and hairstyling arrangements
            for brides and special occasions.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/bridal-makeup-artist-in-chennai.php">
            View Makeup Services →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=85"
          alt="Wedding photography and videography in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Photography & Videography</h3>

          <p>
            Professional event coverage to capture important
            moments, emotions and details.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/best-wedding-photographers-in-chennai.php">
            View Photography →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=85"
          alt="Event furniture services in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Event Furniture & Infrastructure</h3>

          <p>
            Practical and stylish furniture and infrastructure
            arrangements for comfortable event spaces.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/event-furniture-services-in-chennai.php">
            View Event Furniture →
          </a>

        </div>

      </article>


      <article class="visual-card">

        <img
          src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=900&q=85"
          alt="Catering services for events in Chennai"
          loading="lazy">

        <div class="visual-card-body">

          <h3>Catering</h3>

          <p>
            Catering arrangements planned around your event,
            guest preferences and celebration requirements.
          </p>

          <a
            class="text-link"
            href="https://aahadecorevents.com/best-catering-services-in-chennai.php">
            View Catering Services →
          </a>

        </div>

      </article>


    </div>


    <div class="service-list">

      <div class="service-item">Balloon Decoration</div>

      <div class="service-item">Theme Decoration</div>

      <div class="service-item">Wedding Decoration</div>

      <div class="service-item">Lighting & Sound Systems</div>

      <div class="service-item">DJ & Entertainment</div>

      <div class="service-item">Photography & Videography</div>

      <div class="service-item">Bridal Makeup & Hairstyling</div>

      <div class="service-item">Catering Services</div>

      <div class="service-item">Furniture & Infrastructure</div>

      <div class="service-item">Live Entertainment</div>

      <div class="service-item">Traditional Performances</div>

      <div class="service-item">LED Walls & Visual Effects</div>

      <div class="service-item">Event Coordination</div>

      <div class="service-item">Venue Styling</div>

    </div>

  </div>

</section>



<!-- =========================================================
     PROCESS
========================================================= -->

<section class="section" id="process">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Our Event Planning Process
      </span>

      <h2>
        A Clear Process for Smooth Event Management
      </h2>

      <p>
        Our event planners work through a structured process,
        from understanding your requirements to coordinating the final event.
      </p>

    </div>


    <div class="process-grid">


      <article class="process">

        <div class="process-no">01</div>

        <h3>
          Free Consultation
        </h3>

        <p>
          We discuss your event type, venue,
          guest requirements, preferences and budget.
        </p>

      </article>


      <article class="process">

        <div class="process-no">02</div>

        <h3>
          Planning & Concept Design
        </h3>

        <p>
          Our team develops suitable concepts,
          themes, decoration ideas and execution plans.
        </p>

      </article>


      <article class="process">

        <div class="process-no">03</div>

        <h3>
          Budget & Coordination
        </h3>

        <p>
          Event requirements are organized according to
          the agreed scope and budget.
        </p>

      </article>


      <article class="process">

        <div class="process-no">04</div>

        <h3>
          Decoration & Setup
        </h3>

        <p>
          Our team manages venue styling,
          decoration, lighting and other setup requirements.
        </p>

      </article>


      <article class="process">

        <div class="process-no">05</div>

        <h3>
          Event Day Management
        </h3>

        <p>
          We coordinate the planned arrangements
          so the event runs smoothly.
        </p>

      </article>


      <article class="process">

        <div class="process-no">06</div>

        <h3>
          Enjoy Your Celebration
        </h3>

        <p>
          Relax with your guests while our team
          handles the important event-day details.
        </p>

      </article>


    </div>

  </div>

</section>



<!-- =========================================================
     ACHIEVEMENTS
========================================================= -->

<section class="section soft" id="achievements">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Our Experience
      </span>

      <h2>
        Building Memorable Events Through Professional Planning
      </h2>

      <p>
        Our experience across different types of celebrations allows us
        to approach each event with practical planning and creative execution.
      </p>

    </div>


    <div class="stats">

      <div class="stat">
        <strong>500+</strong>
        <span>Successfully Planned Events</span>
      </div>

      <div class="stat">
        <strong>300+</strong>
        <span>Happy Clients</span>
      </div>

      <div class="stat">
        <strong>100+</strong>
        <span>Wedding & Reception Events</span>
      </div>

      <div class="stat">
        <strong>75+</strong>
        <span>Corporate & Business Events</span>
      </div>

      <div class="stat">
        <strong>50+</strong>
        <span>Creative Event Themes</span>
      </div>

      <div class="stat">
        <strong>100%</strong>
        <span>Commitment to Client Experience</span>
      </div>

    </div>

  </div>

</section>



<!-- =========================================================
     GALLERY
========================================================= -->

<section class="section" id="gallery">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Event Gallery
      </span>

      <h2>
        A Glimpse of the Celebrations We Help Create
      </h2>

      <p>
        Explore a selection of wedding celebrations, engagements,
        birthdays, corporate events and traditional functions.
      </p>

    </div>


    <div class="gallery">

      <img
        src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1000&q=85"
        alt="Wedding event decoration in Chennai"
        loading="lazy">

      <img
        src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=85"
        alt="Engagement event celebration"
        loading="lazy">

      <img
        src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=800&q=85"
        alt="Birthday event decoration"
        loading="lazy">

      <img
        src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=85"
        alt="Corporate event celebration"
        loading="lazy">

      <img
        src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=85"
        alt="Traditional event decoration"
        loading="lazy">

    </div>

  </div>

</section>



<!-- =========================================================
     TESTIMONIALS
========================================================= -->

<section class="section soft" id="reviews">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Client Experiences
      </span>

      <h2>
        What Our Clients Say About Our Event Planning
      </h2>

      <p>
        Client experiences reflect the importance we place on
        planning, communication and event-day coordination.
      </p>

    </div>


    <div class="testimonials">


      <article class="testimonial">

        <div class="stars">
          ★★★★★
        </div>

        <p>
          "Aaha Decor Events made our wedding absolutely beautiful.
          The decorations were elegant, the coordination was smooth,
          and the team handled everything professionally."
        </p>

        <strong>
          – Priya & Karthik
        </strong>

      </article>


      <article class="testimonial">

        <div class="stars">
          ★★★★★
        </div>

        <p>
          "We hired Aaha Decor Events for our corporate annual day.
          The arrangements were well organized and the team was
          professional, punctual and creative."
        </p>

        <strong>
          – Arun Kumar
        </strong>

      </article>


      <article class="testimonial">

        <div class="stars">
          ★★★★★
        </div>

        <p>
          "Our daughter's birthday celebration was beyond our expectations.
          The theme decoration looked amazing and our guests loved the arrangements."
        </p>

        <strong>
          – Divya Ramesh
        </strong>

      </article>


    </div>

  </div>

</section>



<!-- =========================================================
     LOCATIONS
========================================================= -->

<section class="section" id="locations">

  <div class="container">

    <div class="section-title">

      <span class="eyebrow">
        Chennai Event Services
      </span>

      <h2>
        Event Organisers Serving Locations Across Chennai
      </h2>

      <p>

        Aaha Decor Events provides event planning and management
        support across Chennai and surrounding areas, depending on
        the event requirements and venue.

      </p>

    </div>


    <div class="locations">

      <span class="location">Anna Nagar</span>

      <span class="location">Adyar</span>

      <span class="location">T. Nagar</span>

      <span class="location">Velachery</span>

      <span class="location">Tambaram</span>

      <span class="location">Medavakkam</span>

      <span class="location">Pallikaranai</span>

      <span class="location">Sholinganallur</span>

      <span class="location">OMR</span>

      <span class="location">ECR</span>

      <span class="location">Porur</span>

      <span class="location">Ambattur</span>

      <span class="location">Chromepet</span>

      <span class="location">Avadi</span>

      <span class="location">Guduvanchery</span>

      <span class="location">Perungalathur</span>

      <span class="location">Mylapore</span>

      <span class="location">Nungambakkam</span>

      <span class="location">Mogappair</span>

      <span class="location">Kelambakkam</span>

    </div>

  </div>

</section>



<!-- =========================================================
     FAQ
========================================================= -->

<section class="section faq-section" id="faq">

  <div class="container">

    <div class="faq-intro">

      <span class="eyebrow">
        Frequently Asked Questions
      </span>

      <h2>
        Frequently Asked Questions About Event Management in Chennai
      </h2>

      <p>
        Find answers to common questions about our event planning,
        decoration and management services.
      </p>

    </div>


    <div class="faq-grid">


      <!-- =========================
           LEFT COLUMN 01 - 10
      ========================== -->

      <div class="faq-column">


        <!-- 01 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">01</span>

              <span class="faq-question">
                What types of events do you organise in Chennai?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                We organise weddings, receptions, engagements,
                birthday parties, corporate events, anniversaries,
                housewarming ceremonies, school functions,
                temple events and private celebrations.

              </p>

            </div>

          </details>

        </div>


        <!-- 02 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">02</span>

              <span class="faq-question">
                What event management services do you provide?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Our event management services include event planning,
                stage decoration, flower decoration, lighting,
                sound, DJ, entertainment, catering, photography,
                videography, makeup, furniture and event coordination.

              </p>

            </div>

          </details>

        </div>


        <!-- 03 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">03</span>

              <span class="faq-question">
                How do I choose the right event planner in Chennai?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Consider the planner's experience, services,
                communication, event approach, portfolio and ability
                to work within your requirements and budget.

              </p>

            </div>

          </details>

        </div>


        <!-- 04 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">04</span>

              <span class="faq-question">
                Do you provide complete event management?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. We can coordinate multiple event requirements,
                including planning, decoration, entertainment,
                catering, photography, lighting, sound and event-day coordination.

              </p>

            </div>

          </details>

        </div>


        <!-- 05 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">05</span>

              <span class="faq-question">
                Can you plan an event according to our budget?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Event requirements can be planned around the available
                budget, venue, event size and priorities discussed during consultation.

              </p>

            </div>

          </details>

        </div>


        <!-- 06 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">06</span>

              <span class="faq-question">
                Do you provide wedding event planning in Chennai?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. We provide wedding and reception planning,
                decoration, venue styling, entertainment and coordination
                based on the couple's requirements.

              </p>

            </div>

          </details>

        </div>


        <!-- 07 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">07</span>

              <span class="faq-question">
                Do you organise corporate events?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. We support corporate functions such as annual days,
                conferences, business celebrations, product launches
                and other company events.

              </p>

            </div>

          </details>

        </div>


        <!-- 08 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">08</span>

              <span class="faq-question">
                Can you create customised event themes?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. Themes and decorations can be customized according
                to your preferred style, event type, venue and overall concept.

              </p>

            </div>

          </details>

        </div>


        <!-- 09 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">09</span>

              <span class="faq-question">
                Do you provide decoration services along with planning?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. Our services include stage decoration,
                floral decoration, theme decoration, venue styling,
                lighting and other decorative arrangements.

              </p>

            </div>

          </details>

        </div>


        <!-- 10 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">10</span>

              <span class="faq-question">
                Do you provide flower decoration for events?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. Flower decoration can be planned for weddings,
                receptions, engagements, traditional functions
                and other special celebrations.

              </p>

            </div>

          </details>

        </div>


      </div>



      <!-- =========================
           RIGHT COLUMN 11 - 20
      ========================== -->

      <div class="faq-column">


        <!-- 11 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">11</span>

              <span class="faq-question">
                Do you provide lighting and sound for events?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. We can coordinate suitable lighting and sound
                arrangements according to the venue, event type and programme requirements.

              </p>

            </div>

          </details>

        </div>


        <!-- 12 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">12</span>

              <span class="faq-question">
                Do you provide DJ and entertainment services?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. DJ and entertainment options can be arranged
                for weddings, birthdays, private parties and other celebrations.

              </p>

            </div>

          </details>

        </div>


        <!-- 13 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">13</span>

              <span class="faq-question">
                Can you arrange photography and videography?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Photography and videography arrangements can be included
                to capture important moments and details throughout your event.

              </p>

            </div>

          </details>

        </div>


        <!-- 14 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">14</span>

              <span class="faq-question">
                Do you organise birthday parties in Chennai?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. We plan birthday celebrations with suitable themes,
                decorations, entertainment and event arrangements based on the occasion.

              </p>

            </div>

          </details>

        </div>


        <!-- 15 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">15</span>

              <span class="faq-question">
                Do you provide catering for events?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Catering arrangements can be coordinated according to
                the type of celebration, guest count and event requirements.

              </p>

            </div>

          </details>

        </div>


        <!-- 16 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">16</span>

              <span class="faq-question">
                Do you provide event furniture and infrastructure?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. Event furniture and infrastructure can be arranged
                to support comfortable and practical event spaces.

              </p>

            </div>

          </details>

        </div>


        <!-- 17 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">17</span>

              <span class="faq-question">
                Do you organise traditional and family functions?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Yes. Our event planning services can support traditional
                ceremonies, housewarming functions, temple events,
                family celebrations and social gatherings.

              </p>

            </div>

          </details>

        </div>


        <!-- 18 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">18</span>

              <span class="faq-question">
                How far in advance should I book an event planner?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Booking timelines depend on the event type, date,
                venue and scale. Earlier planning is generally useful
                for larger celebrations and popular dates.

              </p>

            </div>

          </details>

        </div>


        <!-- 19 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">19</span>

              <span class="faq-question">
                How can I get a quote for event management services?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Contact Aaha Decor Events with your event type,
                preferred date, venue and requirements.
                Our team can discuss the arrangements and quotation process.

              </p>

            </div>

          </details>

        </div>


        <!-- 20 -->

        <div class="faq-item">

          <details>

            <summary>

              <span class="faq-number">20</span>

              <span class="faq-question">
                Why choose Aaha Decor Events for event management in Chennai?
              </span>

              <span class="faq-icon"></span>

            </summary>

            <div class="faq-answer">

              <p>
                Aaha Decor Events focuses on personalized planning,
                creative decoration, professional coordination and
                flexible event solutions to help make your celebration
                organized and memorable.

              </p>

            </div>

          </details>

        </div>


      </div>

    </div>

  </div>

</section>



<!-- =========================================================
     FINAL CTA
========================================================= -->

<section class="final-cta" id="contact">

  <div class="container">

    <span class="eyebrow" style="color:#ffd52a">
      Plan Your Celebration With Us
    </span>

    <h2>
      Looking for Event Management in Chennai?
    </h2>

    <p>

      Whether you are planning a wedding, engagement,
      birthday party, corporate function or family celebration,
      our team can help organize the important details around your event.

    </p>

    <p>

      Speak with Aaha Decor Events to discuss your requirements
      and explore the right event planning solution for your celebration.

    </p>

    <a class="btn btn-primary" href="contact-us.php">
      Get Your Free Quote Today
    </a>

  </div>

</section>



<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script src="assets/js/home.js"></script>

    <?php include 'footer.php'; ?>


</body>
</html>