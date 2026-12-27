<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Aaha Decor Events offers premium event planning and decoration services in Chennai for weddings, engagements, corporate events, birthdays and special celebrations.">
<title>Aaha Decor Events | Event Planners & Decorators in Chennai</title>
<style>
:root{
  --blue:#079BE5; --purple:#C34BE8; --orange:#F0441D;
  --yellow:#FFD21F; --green:#00A875; --dark:#292929;
  --muted:#68707a; --light:#F7FAFC; --white:#fff;
  --shadow:0 15px 45px rgba(41,41,41,.10);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:Arial,Helvetica,sans-serif;color:var(--dark);line-height:1.6;background:#fff}
a{text-decoration:none;color:inherit}
.container{width:min(1180px,92%);margin:auto}
.brand-line{height:4px;background:linear-gradient(90deg,var(--purple),var(--blue),var(--green),var(--yellow),var(--orange))}
.topbar{background:var(--dark);color:#fff;font-size:13px}
.topbar .container{display:flex;justify-content:space-between;padding:8px 0}
.nav{min-height:84px;display:flex;align-items:center;justify-content:space-between;gap:25px}

/* HERO SLIDER */
.hero-slider{position:relative;min-height:440px;border-radius:28px;overflow:hidden;box-shadow:var(--shadow)}
.slide{position:absolute;inset:0;opacity:0;transition:opacity .8s ease;background-size:cover;background-position:center}
.slide.active{opacity:1}
.slide:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(36,27,58,.20),rgba(0,0,0,.48))}
.slide-content{position:absolute;z-index:2;left:35px;right:35px;bottom:35px;color:#fff}
.slide-content .slide-tag{display:inline-block;background:rgba(255,255,255,.18);backdrop-filter:blur(8px);padding:7px 12px;border-radius:20px;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px}
.slide-content h3{font-size:30px;line-height:1.1;margin-bottom:6px}
.slide-content p{font-size:14px;opacity:.92}
.slider-dots{position:absolute;z-index:4;left:35px;bottom:18px;display:flex;gap:7px}
.slider-dot{width:8px;height:8px;border:0;border-radius:50%;background:rgba(255,255,255,.55);cursor:pointer;padding:0}
.slider-dot.active{background:#fff;width:25px;border-radius:10px}
.slider-arrow{position:absolute;z-index:4;top:50%;transform:translateY(-50%);width:40px;height:40px;border:1px solid rgba(255,255,255,.4);border-radius:50%;background:rgba(0,0,0,.22);color:#fff;cursor:pointer;font-size:20px}
.slider-prev{left:18px}.slider-next{right:18px}

.hero{position:relative;overflow:hidden;padding:95px 0 90px;background:linear-gradient(135deg,#fff 55%,#f8f4ff)}
.hero:before,.hero:after{content:"";position:absolute;border-radius:50%;filter:blur(1px);opacity:.18}
.hero:before{width:320px;height:320px;background:var(--purple);right:-100px;top:-120px}
.hero:after{width:220px;height:220px;background:var(--blue);left:-100px;bottom:-90px}
.hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:55px;align-items:center;position:relative;z-index:1}
.eyebrow{display:inline-block;color:var(--purple);font-weight:800;text-transform:uppercase;letter-spacing:2px;font-size:12px;margin-bottom:15px}
h1{font-size:clamp(42px,5vw,68px);line-height:1.06;letter-spacing:-2px;margin-bottom:22px}
h1 .blue{color:var(--blue)} h1 .orange{color:var(--orange)}
.hero p{font-size:18px;color:var(--muted);max-width:650px;margin-bottom:30px}
.actions{display:flex;gap:14px;flex-wrap:wrap}
.btn{display:inline-block;padding:14px 23px;border-radius:30px;font-weight:800}
.btn-primary{background:var(--orange);color:#fff}
.btn-secondary{border:1.5px solid var(--blue);color:var(--blue)}
.hero-card{min-height:440px;border-radius:28px;background:linear-gradient(145deg,var(--purple),var(--blue));padding:16px;box-shadow:var(--shadow);position:relative}
.hero-photo{height:100%;min-height:408px;border-radius:20px;background:linear-gradient(rgba(0,0,0,.12),rgba(0,0,0,.38)),url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1100&q=80') center/cover;display:flex;align-items:flex-end;padding:28px;color:#fff}
.hero-photo h3{font-size:28px;line-height:1.15}
.section{padding:85px 0}
.light{background:var(--light)}
.section-head{text-align:center;max-width:720px;margin:0 auto 45px}
.section-head .eyebrow{margin-bottom:8px}
.section-head h2{font-size:38px;line-height:1.15;margin-bottom:12px}
.section-head p{color:var(--muted)}
.about-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:60px;align-items:center}
.about-art{min-height:420px;border-radius:26px;background:linear-gradient(135deg,var(--yellow),var(--orange));padding:14px}
.about-art-inner{height:100%;border-radius:18px;background:linear-gradient(rgba(0,0,0,.1),rgba(0,0,0,.35)),url('https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=1000&q=80') center/cover}
.about-copy h2{font-size:40px;line-height:1.15;margin-bottom:18px}
.about-copy p{color:var(--muted);margin-bottom:18px}
.checks{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:22px}
.check{font-weight:700}.check::before{content:"✓";color:var(--green);font-weight:900;margin-right:9px}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.card{background:#fff;border-radius:18px;padding:28px;box-shadow:0 8px 30px rgba(41,41,41,.07);border:1px solid #edf0f4;transition:.25s}
.card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}
.icon{width:50px;height:50px;border-radius:14px;display:grid;place-items:center;font-size:23px;margin-bottom:18px}
.i-blue{background:#e9f7fe;color:var(--blue)} .i-purple{background:#f8eefe;color:var(--purple)}
.i-orange{background:#fff0ec;color:var(--orange)} .i-green{background:#e8faf4;color:var(--green)}
.i-yellow{background:#fff9df;color:#d39f00}
.card h3{font-size:19px;margin-bottom:8px}.card p{color:var(--muted);font-size:14px}
.event-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.event{min-height:210px;border-radius:20px;padding:25px;color:#fff;display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden;position:relative;background-size:cover;background-position:center}
.event:before{content:"";position:absolute;inset:0;background:linear-gradient(transparent,rgba(0,0,0,.72))}
.event>*{position:relative}
.event h3{font-size:22px}.event p{font-size:13px;opacity:.9}.event .card-link{color:#fff;border-bottom:1px solid rgba(255,255,255,.65);padding-bottom:2px}.event .card-link:hover{color:var(--yellow)}
.e1{background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80')}
.e2{background-image:url('https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80')}
.e3{background-image:url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80')}
.e4{background-image:url('https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=900&q=80')}
.e5{background-image:url('https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=900&q=80')}
.e6{background-image:url('https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=900&q=80')}
.process{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.step{text-align:center;padding:15px}
.number{width:62px;height:62px;border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:900;font-size:20px;margin:0 auto 15px}
.n1{background:var(--blue)}.n2{background:var(--purple)}.n3{background:var(--orange)}.n4{background:var(--green)}
.step h3{margin-bottom:6px}.step p{color:var(--muted);font-size:14px}
.cta-section{padding:70px 0;background:linear-gradient(135deg,#241B3A,#3A2360);color:#fff;text-align:center;position:relative;overflow:hidden}
.cta-section h2{font-size:42px;line-height:1.15;margin-bottom:12px}
.cta-section p{color:#ddd;max-width:650px;margin:0 auto 25px}
.footer{background:#171321;color:#ddd;padding:55px 0 25px}
.footer-grid{display:grid;grid-template-columns:1.3fr 1fr 1fr 1fr;gap:35px}
.footer h3{color:#fff;margin-bottom:15px}.footer p{color:#aaa;font-size:14px}.footer a{display:block;color:#bbb;font-size:14px;margin:8px 0}.footer a:hover{color:var(--yellow)}
.footer-brand{font-size:24px;font-weight:900;color:var(--purple);margin-bottom:12px}.footer-brand span{color:var(--blue)}
.copyright{border-top:1px solid #302b38;margin-top:35px;padding-top:20px;text-align:center;color:#888;font-size:12px}

/* =========================
   WHY CHOOSE / FEATURES
========================= */
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.feature{padding:25px;border-radius:18px;background:#fff;border:1px solid #edf0f4}
.feature strong{display:block;font-size:18px;margin-bottom:7px}
.feature p{color:var(--muted);font-size:14px}
.feature .mini{font-size:25px;margin-bottom:12px}

/* =========================
   FULL SERVICES
========================= */

.card-link,.service-card>a{display:inline-block;margin-top:12px;color:var(--blue);font-size:13px;font-weight:800}
.card-link:hover,.service-card>a:hover{color:var(--orange)}
.service-image{height:190px;border-radius:14px;background-size:cover;background-position:center;margin:-8px -8px 18px}
.s1{background-image:url('https://images.unsplash.com/photo-1523438885200-e635ba2c371e?auto=format&fit=crop&w=800&q=80')}
.s2{background-image:url('https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=800&q=80')}
.s3{background-image:url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80')}
.s4{background-image:url('https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=800&q=80')}
.s5{background-image:url('https://images.unsplash.com/photo-1531058020387-3be344556be6?auto=format&fit=crop&w=800&q=80')}
.s6{background-image:url('https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=800&q=80')}
.s7{background-image:url('https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=800&q=80')}
.s8{background-image:url('https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80')}
.s9{background-image:url('https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80')}

.services-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.service-card{background:#fff;padding:26px;border-radius:18px;border:1px solid #edf0f4;transition:.25s}
.service-card:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.service-card h3{margin:10px 0 6px;font-size:19px}
.service-card p{font-size:14px;color:var(--muted)}

/* =========================
   GALLERY
========================= */
.gallery-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.gallery-item{height:220px;border-radius:16px;overflow:hidden;background-size:cover;background-position:center}
.g1{background-image:url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=800&q=80')}
.g2{background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80')}
.g3{background-image:url('https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80')}
.g4{background-image:url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80')}
.g5{background-image:url('https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=800&q=80')}
.g6{background-image:url('https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=800&q=80')}
.g7{background-image:url('https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=800&q=80')}
.g8{background-image:url('https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=800&q=80')}

/* =========================
   TESTIMONIALS
========================= */
.testimonials{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.testimonial{background:#fff;padding:28px;border-radius:18px;border:1px solid #edf0f4;box-shadow:0 8px 30px rgba(41,41,41,.06)}
.stars{color:#e0ad00;letter-spacing:3px;margin-bottom:12px}
.testimonial p{color:var(--muted);font-size:14px;margin-bottom:16px}
.testimonial strong{font-size:14px}

/* =========================
   FAQ
========================= */
.faq{max-width:900px;margin:auto}
.faq details{background:#fff;border:1px solid #e7ebef;border-radius:12px;margin-bottom:12px;padding:0 20px}
.faq summary{cursor:pointer;font-weight:700;padding:18px 0;list-style:none}
.faq summary::-webkit-details-marker{display:none}
.faq summary:after{content:"+";float:right;color:var(--blue);font-size:20px}
.faq details[open] summary:after{content:"−"}
.faq details p{color:var(--muted);font-size:14px;padding:0 0 18px}

/* =========================
   CTA TAGS
========================= */
.event-tags{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-top:25px}
.event-tags span{background:#fff;border:1px solid #e7ebef;padding:8px 13px;border-radius:30px;font-size:12px;font-weight:700}

@media(max-width:950px){
 .hero-grid,.about-grid{grid-template-columns:1fr}.cards,.event-grid{grid-template-columns:repeat(2,1fr)}
 .process{grid-template-columns:repeat(2,1fr)}
 .hero-card{min-height:350px}.hero-photo{min-height:318px}
 .footer-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:600px){
 .hero{padding:65px 0}.section{padding:65px 0}
 .cards,.event-grid,.process,.footer-grid,.features,.services-grid,.testimonials{grid-template-columns:1fr}
 .gallery-grid{grid-template-columns:1fr}
 h1{font-size:43px}.section-head h2,.about-copy h2,.cta-section h2{font-size:32px}
 .checks{grid-template-columns:1fr}
 .hero-card{min-height:300px}.hero-photo{min-height:268px}
}
</style>
</head>
<body>

<main>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Event Planning • Decoration • Experiences</span>
      <h1>Creating <span class="blue">Unforgettable</span> Celebrations, <span class="orange">Beautifully.</span></h1>
      <p>Premium event planning and decoration services in Chennai for weddings, engagements, corporate events, birthdays and every special occasion.</p>
      <div class="actions">
        <a class="btn btn-primary" href="#contact">Plan Your Event →</a>
        <a class="btn btn-secondary" href="#services">Explore Services</a>
      </div>
    </div>
    <div class="hero-slider" aria-label="Aaha Decor Events highlights">
      <div class="slide active" style="background-image:url('https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1200&q=85')">
        <div class="slide-content"><span class="slide-tag">Wedding & Reception</span><h3>Elegant Celebrations</h3><p>Beautiful décor crafted for your most special moments.</p></div>
      </div>
      <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=85')">
        <div class="slide-content"><span class="slide-tag">Engagement</span><h3>Celebrate Your Story</h3><p>Creative setups designed around your unique celebration.</p></div>
      </div>
      <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=85')">
        <div class="slide-content"><span class="slide-tag">Corporate Events</span><h3>Professional Experiences</h3><p>Well-planned events that leave a lasting impression.</p></div>
      </div>
      <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=85')">
        <div class="slide-content"><span class="slide-tag">Birthday Celebrations</span><h3>Make Every Moment Special</h3><p>Fun, vibrant and memorable celebrations for every age.</p></div>
      </div>
      <button class="slider-arrow slider-prev" aria-label="Previous slide">‹</button>
      <button class="slider-arrow slider-next" aria-label="Next slide">›</button>
      <div class="slider-dots">
        <button class="slider-dot active" aria-label="Slide 1"></button>
        <button class="slider-dot" aria-label="Slide 2"></button>
        <button class="slider-dot" aria-label="Slide 3"></button>
        <button class="slider-dot" aria-label="Slide 4"></button>
      </div>
    </div>
  </div>
</section>

<section class="section" id="about">
  <div class="container about-grid">
    <div class="about-art"><div class="about-art-inner"></div></div>
    <div class="about-copy">
      <span class="eyebrow">About Aaha Decor Events</span>
      <h2>Where Your Celebration Meets Our Creativity</h2>
      <p>Every celebration has a story. Aaha Decor Events transforms your ideas into beautifully planned and thoughtfully designed experiences.</p>
      <p>From stunning décor and stage setups to entertainment, photography, catering and event infrastructure, our team takes care of every detail so you can focus on enjoying your special day.</p>
      <div class="checks">
        <div class="check">Creative Concepts</div><div class="check">Professional Planning</div>
        <div class="check">Beautiful Decorations</div><div class="check">Complete Solutions</div>
      </div>
    </div>
  </div>
</section>

<section class="section light">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Why Choose Aaha</span>
      <h2>More Than an Event. We Create an Experience.</h2>
      <p>Thoughtful planning, creative design and professional execution for celebrations that feel uniquely yours.</p>
    </div>
    <div class="features">
      <div class="feature"><div class="mini">✨</div><strong>Creative Concepts</strong><p>Unique and personalized event themes designed around your vision.</p></div>
      <div class="feature"><div class="mini">🎯</div><strong>Professional Planning</strong><p>Careful planning and coordination to bring every detail together.</p></div>
      <div class="feature"><div class="mini">🌸</div><strong>Beautiful Decorations</strong><p>Elegant floral arrangements, stages, lighting and customized setups.</p></div>
      <div class="feature"><div class="mini">🤝</div><strong>Complete Event Solutions</strong><p>Décor, entertainment, photography, furniture and catering under one roof.</p></div>
      <div class="feature"><div class="mini">⏱️</div><strong>Seamless Execution</strong><p>Our team manages setup, coordination and execution for a smooth celebration.</p></div>
      <div class="feature"><div class="mini">💫</div><strong>Memorable Experiences</strong><p>We create celebrations that look beautiful, feel special and stay memorable.</p></div>
    </div>
  </div>
</section>

<section class="section" id="services">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Our Services</span>
      <h2>Everything You Need for a Perfect Celebration</h2>
      <p>Creative, coordinated and complete event solutions under one roof.</p>
    </div>
    <div class="services-grid">
      <article class="service-card"><div class="service-image s1"></div><h3>Flower Decoration</h3><p>Fresh and creative floral arrangements.</p><a href="/flower-decoration-services-in-chennai.php">Explore Flower Decoration →</a></article>
      <article class="service-card"><div class="service-image s2"></div><h3>Stage Decoration</h3><p>Beautiful stages customized to your theme.</p><a href="/stage-decoration-services-in-chennai.php">Explore Stage Decoration →</a></article>
      <article class="service-card"><div class="service-image s3"></div><h3>DJ Parties</h3><p>Energetic music for memorable celebrations.</p><a href="/dj-services-in-chennai.php">Explore DJ Services →</a></article>
      <article class="service-card"><div class="service-image s4"></div><h3>Light & Sounds</h3><p>Professional lighting and sound solutions.</p><a href="/light-and-sound-services-in-chennai.php">Explore Light & Sound →</a></article>
      <article class="service-card"><div class="service-image s5"></div><h3>Entertainment</h3><p>Fun and engaging entertainment options.</p><a href="/event-entertainment-services-in-chennai.php">Explore Entertainment →</a></article>
      <article class="service-card"><div class="service-image s6"></div><h3>Hair Style & Makeup</h3><p>Professional styling and makeup services.</p><a href="/bridal-makeup-artist-in-chennai.php">Explore Makeup Services →</a></article>
      <article class="service-card"><div class="service-image s7"></div><h3>Photography & Videography</h3><p>Capture every memorable moment.</p><a href="/best-wedding-photographers-in-chennai.php">Explore Photography →</a></article>
      <article class="service-card"><div class="service-image s8"></div><h3>Infrastructure & Furniture</h3><p>Stylish furniture and event infrastructure.</p><a href="/event-furniture-services-in-chennai.php">Explore Event Furniture →</a></article>
      <article class="service-card"><div class="service-image s9"></div><h3>Catering</h3><p>Delicious catering solutions for celebrations.</p><a href="/best-catering-services-in-chennai.php">Explore Catering →</a></article>
    </div>
  </div>
</section>

<section class="section" id="events">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Events We Organize</span>
      <h2>Celebrate Every Occasion With Aaha</h2>
      <p>From intimate family gatherings to grand celebrations, we create experiences tailored to your occasion.</p>
    </div>
    <div class="event-grid">
      <article class="event e1"><div><h3>Wedding & Reception</h3><p>Elegant décor and seamless planning.</p><a class="card-link" href="/wedding-planners-in-chennai.php">View Wedding Events →</a></div></article>
      <article class="event e2"><div><h3>Engagement</h3><p>Beautiful celebrations that reflect your story.</p><a class="card-link" href="/engagement-planners-in-chennai.php">View Engagement Events →</a></div></article>
      <article class="event e3"><div><h3>Corporate Events</h3><p>Professional and engaging event solutions.</p><a class="card-link" href="/corporate-event-management-in-chennai.php">View Corporate Events →</a></div></article>
      <article class="event e4"><div><h3>Birthday Party</h3><p>Creative themes and unforgettable experiences.</p><a class="card-link" href="/birthday-event-planners-in-chennai.php">View Birthday Events →</a></div></article>
      <article class="event e5"><div><h3>Anniversary / Private Parties</h3><p>Personalized celebrations for special milestones.</p><a class="card-link" href="/anniversary-event-planners-in-chennai.php">View Private Events →</a></div></article>
      <article class="event e6"><div><h3>House Warming Ceremony</h3><p>Beautiful décor for a memorable new beginning.</p><a class="card-link" href="/house-warming-decoration-in-chennai.php">View House Warming →</a></div></article>
      <article class="event e2"><div><h3>Temple / Social Event</h3><p>Thoughtful arrangements for meaningful occasions.</p><a class="card-link" href="/temple-and-social-event-planners-in-chennai.php">View Social Events →</a></div></article>
      <article class="event e3"><div><h3>Annual / School Day Function</h3><p>Complete solutions for school celebrations.</p><a class="card-link" href="/school-event-organizer-in-chennai.php">View School Events →</a></div></article>
      <article class="event e4"><div><h3>Puberty Ceremony</h3><p>Beautiful décor for traditional family celebrations.</p><a class="card-link" href="/puberty-function-stage-decoration-in-chennai.php">View Puberty Ceremony →</a></div></article>
    </div>
  </div>
</section>

<section class="section light" id="gallery">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Our Process</span>
      <h2>From Your Idea to a Beautiful Celebration</h2>
    </div>
    <div class="process">
      <div class="step"><div class="number n1">01</div><h3>Tell Us Your Vision</h3><p>Share your occasion, theme and requirements.</p></div>
      <div class="step"><div class="number n2">02</div><h3>We Plan & Design</h3><p>We create a customized concept around your vision.</p></div>
      <div class="step"><div class="number n3">03</div><h3>We Bring It to Life</h3><p>Our team handles décor, coordination and execution.</p></div>
      <div class="step"><div class="number n4">04</div><h3>You Celebrate</h3><p>Relax, enjoy your occasion and make memories.</p></div>
    </div>
  </div>
</section>

<section class="section" id="gallery-showcase">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Our Gallery</span>
      <h2>Moments We've Made Beautiful</h2>
      <p>Explore our event décor, stage setups and celebration experiences.</p>
    </div>
    <div class="gallery-grid">
      <div class="gallery-item g1"></div><div class="gallery-item g2"></div>
      <div class="gallery-item g3"></div><div class="gallery-item g4"></div>
      <div class="gallery-item g5"></div><div class="gallery-item g6"></div>
      <div class="gallery-item g7"></div><div class="gallery-item g8"></div>
    </div>
  </div>
</section>

<section class="section light">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Client Experiences</span>
      <h2>What Our Clients Say</h2>
      <p>Replace these sample reviews with genuine client testimonials or Google reviews.</p>
    </div>
    <div class="testimonials">
      <article class="testimonial"><div class="stars">★★★★★</div><p>“Beautifully planned and perfectly executed. The décor was exactly what we had imagined, and the entire experience was wonderful.”</p><strong>— Happy Client</strong></article>
      <article class="testimonial"><div class="stars">★★★★★</div><p>“From the initial planning to the final setup, the team was professional, creative and very supportive.”</p><strong>— Happy Client</strong></article>
      <article class="testimonial"><div class="stars">★★★★★</div><p>“Aaha Decor Events made our celebration truly special. The stage and flower decorations looked amazing.”</p><strong>— Happy Client</strong></article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Frequently Asked Questions</span>
      <h2>Everything You Need to Know</h2>
    </div>
    <div class="faq">
      <details><summary>What events does Aaha Decor Events organize?</summary><p>We organize weddings, receptions, engagements, corporate events, birthday parties, anniversaries, private parties, housewarming ceremonies, temple and social events, school functions and puberty ceremonies.</p></details>
      <details><summary>Do you provide complete event planning services?</summary><p>Yes. We offer decoration, stage setup, lighting, sound, DJ, entertainment, photography, makeup, furniture and catering services.</p></details>
      <details><summary>Can the event decoration be customized?</summary><p>Yes. Decoration concepts can be customized according to your theme, preferences, venue and event requirements.</p></details>
      <details><summary>Do you provide wedding decoration services in Chennai?</summary><p>Yes. We provide wedding and reception decoration and event planning solutions across Chennai.</p></details>
      <details><summary>How can I plan an event with Aaha Decor Events?</summary><p>Contact our team and share your event date, venue, occasion and requirements. We will help you plan a suitable solution for your celebration.</p></details>
    </div>
  </div>
</section>

<section class="cta-section" id="contact">
  <div class="container">
    <h2>Let's Make Your Celebration Unforgettable</h2>
    <p>Planning a wedding, birthday, corporate event or special celebration in Chennai? Let Aaha Decor Events turn your ideas into an experience you'll remember forever.</p>
    <a class="btn btn-primary" href="tel:+919999999999">Talk to Our Event Experts →</a>
  </div>
</section>
</main>


<script>
(function(){
  const slider = document.querySelector('.hero-slider');
  if(!slider) return;
  const slides = [...slider.querySelectorAll('.slide')];
  const dots = [...slider.querySelectorAll('.slider-dot')];
  const prev = slider.querySelector('.slider-prev');
  const next = slider.querySelector('.slider-next');
  let current = 0, timer;

  function show(index){
    current = (index + slides.length) % slides.length;
    slides.forEach((s,i)=>s.classList.toggle('active',i===current));
    dots.forEach((d,i)=>d.classList.toggle('active',i===current));
  }
  function restart(){
    clearInterval(timer);
    timer = setInterval(()=>show(current+1),5000);
  }
  next.addEventListener('click',()=>{show(current+1);restart()});
  prev.addEventListener('click',()=>{show(current-1);restart()});
  dots.forEach((d,i)=>d.addEventListener('click',()=>{show(i);restart()}));
  slider.addEventListener('mouseenter',()=>clearInterval(timer));
  slider.addEventListener('mouseleave',restart);
  restart();
})();
</script>

</body>
</html>
