
<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
  <title> Puberty Function Decoration in Chennai | Simple, Floral &amp; Stage Decoration</title>
  <meta name="description" content="Planning a puberty function in Chennai? Get beautiful, customized stage, entrance, floral and backdrop decorations for homes and function halls, tailored to your style and budget.">
 
 <link rel="canonical" href="https://www.aahadecorevents.com/puberty-function-stage-decoration-in-chennai.php">
 <meta name="robots" content="index, follow">
 
 
  <style>
   /* ═══════════════════════════════════════
   ROOT VARIABLES (merged — single source of truth)
   ═══════════════════════════════════════ */
:root{
  --bg-section:#F8FAFC;
  --card:#FFFFFF;
  --purple:#7C3AED;
  --purple-dk:#6D28D9;
  --orange:#F97316;
  --blue:#2563EB;
  --green:#16A34A;
  --whatsapp:#25D366;
  --heading:#0F172A;
  --body:#64748B;
  --border:#E2E8F0;
  --gold:#F59E0B;
  --ink:#0F172A;
  --muted:#64748B;
  --line:#E2E8F0;
  --soft:#F8FAFC;
  --shadow-sm:0 1px 3px rgba(15,23,42,.06);
  --shadow-lg:0 20px 45px rgba(15,23,42,.10);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  font-family:'Poppins','Segoe UI',system-ui,sans-serif;
  background:var(--bg-section);color:var(--body);
  -webkit-font-smoothing:antialiased;
}

/* ═══════════════════════════════════════
   1 ·  HERO BANNER
   ═══════════════════════════════════════ */
.hero{
  position:relative;
  min-height:92vh;
  display:flex;align-items:center;
  padding:110px 24px 80px;
  background:url('images/wedding-banner.jpg') center/cover no-repeat;
  overflow:hidden;
}
.hero::before{
  content:"";position:absolute;inset:0;
  background:linear-gradient(105deg,
      rgba(15,23,42,.93) 0%,
      rgba(15,23,42,.74) 45%,
      rgba(124,58,237,.48) 100%);
}
.hero::after{
  content:"";position:absolute;right:-140px;top:-120px;
  width:420px;height:420px;border-radius:50%;
  background:radial-gradient(circle,rgba(249,115,22,.28),transparent 70%);
  filter:blur(20px);
}
.hero__inner{
  position:relative;z-index:2;
  max-width:1200px;margin:0 auto;width:100%;
  display:grid;grid-template-columns:1.1fr .9fr;
  gap:60px;align-items:center;
}

/* ---------- LEFT COPY ---------- */
.hero-badge{
  display:inline-flex;align-items:center;gap:9px;
  background:rgba(255,255,255,.13);
  border:1px solid rgba(255,255,255,.22);
  backdrop-filter:blur(8px);
  color:#fff;font-size:13px;font-weight:500;
  padding:9px 18px;border-radius:999px;margin-bottom:22px;
}
.hero-badge .stars{color:#FBBF24;letter-spacing:1px}

.hero h1{
  font-size:clamp(32px,4.4vw,54px);
  line-height:1.16;font-weight:700;color:#fff;
  margin-bottom:18px;letter-spacing:-.5px;
}
.hero h1 .grad{
  background:linear-gradient(90deg,#C4B5FD,#F9A8D4);
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.hero p.lead{
  font-size:16.5px;line-height:1.8;
  color:rgba(255,255,255,.85);max-width:560px;margin-bottom:28px;
}

/* USP pills */
.usp{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:34px}
.usp span{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(255,255,255,.10);
  border:1px solid rgba(255,255,255,.18);
  color:#fff;font-size:13.5px;font-weight:500;
  padding:10px 16px;border-radius:10px;
}
.usp svg{width:16px;height:16px;stroke:#4ADE80;stroke-width:2.6;fill:none}

/* hero buttons */
.hero-btns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:36px}
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:9px;
  padding:15px 30px;border-radius:12px;border:0;cursor:pointer;
  font-family:inherit;font-size:15px;font-weight:600;text-decoration:none;
  transition:transform .25s, box-shadow .25s, background .25s;
}
.btn svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2}
.btn-call{background:var(--purple);color:#fff;box-shadow:0 10px 26px rgba(124,58,237,.42)}
.btn-call:hover{background:var(--purple-dk);transform:translateY(-3px)}
.btn-wa{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.3);color:#fff;backdrop-filter:blur(8px)}
.btn-wa:hover{background:var(--whatsapp);border-color:var(--whatsapp);transform:translateY(-3px)}

/* trust stats */
.stats{display:flex;gap:34px;flex-wrap:wrap;
  padding-top:26px;border-top:1px solid rgba(255,255,255,.16)}
.stats div strong{display:block;font-size:26px;font-weight:700;color:#fff;line-height:1.2}
.stats div span{font-size:12.5px;color:rgba(255,255,255,.65);letter-spacing:.03em}

/* ---------- RIGHT · ENQUIRY FORM ---------- */
.lead-form{
  background:var(--card);
  border-radius:22px;
  padding:32px 30px 28px;
  box-shadow:0 30px 70px rgba(0,0,0,.30);
  position:relative;
  animation:floatIn .7s cubic-bezier(.2,.8,.2,1) both;
}
@keyframes floatIn{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}

.form-ribbon{
  position:absolute;top:-14px;right:24px;
  background:var(--orange);color:#fff;
  font-size:11.5px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
  padding:7px 15px;border-radius:8px;
  box-shadow:0 8px 18px rgba(249,115,22,.38);
}
.lead-form h3{
  font-size:22px;font-weight:700;color:var(--heading);margin-bottom:6px;
}
.lead-form h3 em{font-style:normal;color:var(--purple)}
.lead-form .sub{font-size:13.5px;line-height:1.6;margin-bottom:22px}

.fld{margin-bottom:14px}
.fld label{
  display:block;font-size:12.5px;font-weight:600;
  color:#475569;margin-bottom:6px;
}
.fld label i{color:#EF4444;font-style:normal}
.fld input,.fld select,.fld textarea{
  width:100%;height:50px;
  padding:0 15px;
  border:1px solid var(--border);border-radius:11px;
  background:#F8FAFC;
  font-family:inherit;font-size:14.5px;color:var(--heading);
  transition:border-color .25s, box-shadow .25s, background .25s;
}
.fld textarea{height:84px;padding:13px 15px;resize:vertical}
.fld select{appearance:none;cursor:pointer;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.4' stroke-linecap='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 15px center;padding-right:40px}
.fld input::placeholder,.fld textarea::placeholder{color:#94A3B8}
.fld input:focus,.fld select:focus,.fld textarea:focus{
  outline:0;background:#fff;
  border-color:var(--purple);
  box-shadow:0 0 0 4px rgba(124,58,237,.12);
}
.fld-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}

.btn-submit{
  width:100%;height:54px;margin-top:8px;
  background:linear-gradient(90deg,var(--purple),#9333EA);
  color:#fff;border:0;border-radius:12px;cursor:pointer;
  font-family:inherit;font-size:15.5px;font-weight:600;
  display:flex;align-items:center;justify-content:center;gap:10px;
  box-shadow:0 12px 26px rgba(124,58,237,.34);
  transition:transform .25s, box-shadow .25s, filter .25s;
}
.btn-submit:hover{transform:translateY(-2px);filter:brightness(1.06);
  box-shadow:0 16px 32px rgba(124,58,237,.42)}
.btn-submit svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2}

.form-note{
  display:flex;align-items:center;justify-content:center;gap:7px;
  margin-top:14px;font-size:12.5px;color:#94A3B8;
}
.form-note svg{width:14px;height:14px;stroke:var(--green);fill:none;stroke-width:2}

.form-ok{
  display:none;text-align:center;padding:26px 8px;
}
.form-ok.show{display:block}
.form-ok .tick{
  width:64px;height:64px;margin:0 auto 16px;border-radius:50%;
  background:rgba(22,163,74,.12);display:grid;place-items:center;
}
.form-ok .tick svg{width:30px;height:30px;stroke:var(--green);fill:none;stroke-width:2.6}
.form-ok h4{font-size:19px;color:var(--heading);margin-bottom:8px}
.form-ok p{font-size:14px;line-height:1.65}

/* ═══════════════════════════════════════
   2 ·  MOBILE STICKY CALL BAR
   ═══════════════════════════════════════ */
.mobile-bar{display:none}

/* ═══════════════════════════════════════
   HERO RESPONSIVE
   ═══════════════════════════════════════ */
@media (max-width:992px){
  .hero__inner{grid-template-columns:1fr;gap:44px}
  .hero{min-height:auto;padding:100px 22px 70px}
  .lead-form{max-width:520px;margin:0 auto}
  .hero p.lead{margin-inline:auto}
}
@media (max-width:640px){
  .hero{padding:88px 16px 60px;text-align:center}
  .hero p.lead,.usp,.hero-btns,.stats{justify-content:center}
  .usp span{font-size:12.5px;padding:9px 13px}
  .stats{gap:22px;justify-content:space-around;width:100%}
  .stats div strong{font-size:21px}
  .hero-btns .btn{flex:1 1 100%}
  .lead-form{padding:26px 20px 24px}
  .fld-row{grid-template-columns:1fr}

  .mobile-bar{
    display:grid;grid-template-columns:1fr 1fr;
    position:fixed;left:0;right:0;bottom:0;z-index:998;
    background:#fff;border-top:1px solid var(--border);
    box-shadow:0 -6px 22px rgba(15,23,42,.10);
  }
  .mobile-bar a{
    display:flex;align-items:center;justify-content:center;gap:8px;
    padding:15px 8px;font-size:14.5px;font-weight:600;text-decoration:none;
  }
  .mobile-bar a svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:2}
  .mb-call{background:var(--purple);color:#fff}
  .mb-quote{background:#fff;color:var(--purple)}
  body{padding-bottom:54px}
}
@media (prefers-reduced-motion:reduce){
  *{animation:none!important;transition:none!important}
}

/* ═══════════════════════════════════════
   SHARED SECTION LAYOUT
   ═══════════════════════════════════════ */
.sec{padding:96px 24px}
.sec--soft{background:var(--soft)}
.sec--white{background:#fff}
.wrap{max-width:1200px;margin:0 auto}
.wrap-sm{max-width:960px;margin:0 auto}

.shead{text-align:center;max-width:760px;margin:0 auto 56px}
.shead.left{text-align:left;margin-inline:0}
.eyebrow{
  display:inline-flex;align-items:center;gap:8px;
  font-size:12.5px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;
  color:var(--purple);background:rgba(124,58,237,.09);
  padding:8px 18px;border-radius:999px;margin-bottom:18px;
}
.eyebrow::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--purple)}
.shead h2{font-size:clamp(27px,3.6vw,40px);line-height:1.22;font-weight:700;color:var(--ink);margin-bottom:16px;letter-spacing:-.4px}
.shead h2 span{color:var(--purple)}
.shead p{font-size:16px;line-height:1.8;color:var(--muted)}
.divider{width:64px;height:4px;border-radius:4px;margin:18px auto 0;
  background:linear-gradient(90deg,var(--purple),var(--orange))}
.shead.left .divider{margin-inline:0}

/* ═══════════════════════════════════════
   02 · TRUSTED WEDDING PLANNERS (About)
   ═══════════════════════════════════════ */
.about{display:grid;grid-template-columns:.95fr 1.05fr;gap:64px;align-items:center}
.about-media{position:relative}
.about-media img{width:100%;display:block;border-radius:20px;object-fit:cover}
.am-1{height:430px;box-shadow:var(--shadow-lg)}
.am-2{
  position:absolute;right:-26px;bottom:-32px;width:210px;height:210px;
  border:7px solid #fff;border-radius:18px;box-shadow:0 18px 40px rgba(15,23,42,.18);
}
.am-badge{
  position:absolute;left:-24px;top:32px;background:#fff;border-radius:16px;
  padding:16px 20px;box-shadow:0 14px 34px rgba(15,23,42,.14);display:flex;gap:12px;align-items:center;
}
.am-badge .ic{width:44px;height:44px;border-radius:12px;background:rgba(124,58,237,.11);
  display:grid;place-items:center;color:var(--purple)}
.am-badge .ic svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8}
.am-badge strong{display:block;font-size:19px;color:var(--ink);line-height:1.2}
.am-badge span{font-size:12px;color:var(--muted)}

.about-copy p{font-size:15.5px;line-height:1.95;color:var(--muted);margin-bottom:18px}
.about-copy p strong{color:var(--ink);font-weight:600}
.about-mini{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin:28px 0 30px}
.mini{background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:18px 16px;text-align:center}
.mini strong{display:block;font-size:24px;font-weight:700;color:var(--purple);line-height:1.2}
.mini span{font-size:12.5px;color:var(--muted)}
.mini:nth-child(2) strong{color:var(--orange)}
.mini:nth-child(3) strong{color:var(--green)}
@media(max-width:992px){.about{grid-template-columns:1fr;gap:70px}
  .am-2{width:150px;height:150px;right:-10px;bottom:-26px}.am-badge{left:-8px}}
@media(max-width:640px){.am-1{height:300px}.am-2{display:none}.about-mini{grid-template-columns:1fr;gap:12px}}

/* ═══════════════════════════════════════
   03 · SERVICES (6 cards)
   ═══════════════════════════════════════ */
.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.svc-card{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:34px 30px 30px;overflow:hidden;box-shadow:var(--shadow-sm);
  transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s,border-color .35s}
.svc-card::before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:var(--accent);
  transform:scaleX(0);transform-origin:left;transition:transform .4s cubic-bezier(.2,.8,.2,1)}
.svc-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-lg);border-color:transparent}
.svc-card:hover::before{transform:scaleX(1)}
.svc-icon{width:60px;height:60px;border-radius:14px;display:grid;place-items:center;margin-bottom:22px;
  background:color-mix(in srgb,var(--accent) 11%,#fff);color:var(--accent);
  transition:background .35s,color .35s,transform .35s}
.svc-card:hover .svc-icon{background:var(--accent);color:#fff;transform:rotate(-6deg) scale(1.05)}
.svc-icon svg{width:28px;height:28px;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.svc-card h3{font-size:19.5px;font-weight:650;color:var(--ink);margin-bottom:9px}
.svc-desc{font-size:14.5px;line-height:1.7;color:var(--muted);margin-bottom:20px}
.svc-list{list-style:none;display:grid;gap:10px}
.svc-list li{position:relative;padding-left:26px;font-size:14.4px;line-height:1.5;color:#475569}
.svc-list li::before{content:"";position:absolute;left:0;top:3px;width:17px;height:17px;border-radius:50%;
  background:color-mix(in srgb,var(--accent) 14%,#fff)}
.svc-list li::after{content:"";position:absolute;left:5px;top:8px;width:6px;height:3.5px;
  border-left:2px solid var(--accent);border-bottom:2px solid var(--accent);transform:rotate(-45deg)}
.svc-link{display:inline-flex;align-items:center;gap:8px;margin-top:22px;
  font-size:14px;font-weight:600;color:var(--accent);text-decoration:none}
.svc-link svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;transition:transform .3s}
.svc-link:hover svg{transform:translateX(4px)}
.a-purple{--accent:var(--purple)} .a-orange{--accent:var(--orange)}
.a-blue{--accent:var(--blue)}     .a-green{--accent:var(--green)}
@media(max-width:1024px){.svc-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.svc-grid{grid-template-columns:1fr;gap:20px}.svc-card{padding:28px 24px}}

/* ═══════════════════════════════════════
   04 · WHY CHOOSE US (10 tiles)
   ═══════════════════════════════════════ */
.why-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:20px}
.why-tile{
  background:#fff;border:1px solid var(--line);border-radius:16px;
  padding:26px 18px;text-align:center;box-shadow:var(--shadow-sm);
  transition:transform .3s,box-shadow .3s,background .3s}
.why-tile:hover{transform:translateY(-5px);box-shadow:var(--shadow-lg)}
.why-tile .wic{width:52px;height:52px;margin:0 auto 14px;border-radius:14px;display:grid;place-items:center;
  background:color-mix(in srgb,var(--accent) 12%,#fff);color:var(--accent);transition:.3s}
.why-tile:hover .wic{background:var(--accent);color:#fff}
.why-tile .wic svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.why-tile h4{font-size:14.5px;font-weight:600;color:var(--ink);line-height:1.45}
@media(max-width:1100px){.why-grid{grid-template-columns:repeat(4,1fr)}}
@media(max-width:820px){.why-grid{grid-template-columns:repeat(3,1fr);gap:16px}}
@media(max-width:560px){.why-grid{grid-template-columns:repeat(2,1fr);gap:14px}
  .why-tile{padding:22px 12px}.why-tile h4{font-size:13.5px}}

/* ═══════════════════════════════════════
   05 · WEDDINGS WE SPECIALIZE IN (chips)
   ═══════════════════════════════════════ */
.spec{position:relative;background:linear-gradient(120deg,#1E1035 0%,#2E1065 55%,#4C1D95 100%);
  padding:92px 24px;overflow:hidden}
.spec::before{content:"";position:absolute;top:-120px;left:-100px;width:380px;height:380px;border-radius:50%;
  background:radial-gradient(circle,rgba(249,115,22,.30),transparent 70%);filter:blur(10px)}
.spec::after{content:"";position:absolute;bottom:-140px;right:-90px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(124,58,237,.45),transparent 70%);filter:blur(10px)}
.spec .wrap{position:relative;z-index:2}
.spec .eyebrow{background:rgba(255,255,255,.12);color:#DDD6FE}
.spec .eyebrow::before{background:var(--gold)}
.spec h2{color:#fff}.spec h2 span{color:#FBBF24}
.spec p{color:rgba(255,255,255,.78)}
.chip-cloud{display:flex;flex-wrap:wrap;justify-content:center;gap:13px}
.chip{
  display:inline-flex;align-items:center;gap:9px;
  background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.18);
  color:#fff;font-size:14.5px;font-weight:500;padding:13px 22px;border-radius:999px;
  backdrop-filter:blur(8px);text-decoration:none;
  transition:background .3s,border-color .3s,transform .3s,color .3s}
.chip::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--gold);flex:none}
.chip:hover{background:#fff;color:#4C1D95;border-color:#fff;transform:translateY(-3px)}
.chip:hover::before{background:var(--purple)}
@media(max-width:640px){.spec{padding:70px 16px}.chip{font-size:13px;padding:11px 16px}.chip-cloud{gap:10px}}

/* ═══════════════════════════════════════
   06 · WEDDING PLANNING PROCESS (6-step)
   ═══════════════════════════════════════ */
.steps{position:relative;display:grid;grid-template-columns:repeat(3,1fr);gap:30px 34px}
.steps::before{content:"";position:absolute;left:8%;right:8%;top:46px;height:2px;
  background:repeating-linear-gradient(90deg,#CBD5E1 0 10px,transparent 10px 20px)}
.step{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:44px 24px 26px;text-align:center;box-shadow:var(--shadow-sm);
  transition:transform .3s,box-shadow .3s}
.step:hover{transform:translateY(-6px);box-shadow:var(--shadow-lg)}
.step .num{
  position:absolute;top:-26px;left:50%;transform:translateX(-50%);
  width:56px;height:56px;border-radius:50%;display:grid;place-items:center;
  font-size:19px;font-weight:700;color:#fff;border:5px solid var(--soft);
  background:var(--accent);box-shadow:0 8px 20px color-mix(in srgb,var(--accent) 40%,transparent)}
.step h4{font-size:17.5px;font-weight:650;color:var(--ink);margin-bottom:8px}
.step p{font-size:14.3px;line-height:1.7;color:var(--muted)}
.s1{--accent:#7C3AED}.s2{--accent:#8B5CF6}.s3{--accent:#2563EB}
.s4{--accent:#16A34A}.s5{--accent:#F97316}.s6{--accent:#DB2777}
@media(max-width:960px){.steps{grid-template-columns:repeat(2,1fr)}.steps::before{display:none}}
@media(max-width:560px){.steps{grid-template-columns:1fr;gap:44px}}

/* ═══════════════════════════════════════
   07 · AREAS WE SERVE (chips + map)
   ═══════════════════════════════════════ */
.areas{display:grid;grid-template-columns:1.25fr .75fr;gap:48px;align-items:start}
.loc-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.loc{
  display:flex;align-items:center;gap:9px;
  background:var(--soft);border:1px solid var(--line);border-radius:11px;
  padding:13px 14px;font-size:14px;font-weight:500;color:#334155;text-decoration:none;
  transition:background .28s,color .28s,border-color .28s,transform .28s}
.loc svg{width:15px;height:15px;stroke:var(--blue);fill:none;stroke-width:2;flex:none;transition:stroke .28s}
.loc:hover{background:var(--blue);border-color:var(--blue);color:#fff;transform:translateY(-3px)}
.loc:hover svg{stroke:#fff}
.loc.all{background:rgba(37,99,235,.09);border-color:rgba(37,99,235,.25);color:var(--blue);font-weight:600}
.map-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:26px;
  box-shadow:var(--shadow-sm);position:sticky;top:24px}
.map-card h4{font-size:18px;color:var(--ink);margin-bottom:8px;font-weight:650}
.map-card p{font-size:14px;line-height:1.7;color:var(--muted);margin-bottom:18px}
.map-frame{border-radius:14px;overflow:hidden;height:210px;background:#E2E8F0;margin-bottom:18px}
.map-frame iframe{width:100%;height:100%;border:0;display:block}
.map-card .btn{width:100%;padding:14px}
@media(max-width:992px){.areas{grid-template-columns:1fr;gap:36px}.map-card{position:static}
  .loc-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px){.loc-grid{grid-template-columns:repeat(2,1fr);gap:10px}.loc{font-size:13px;padding:11px 12px}}

/* ═══════════════════════════════════════
   08 · EVENT GALLERY (filter + lightbox)
   ═══════════════════════════════════════ */
.gal-filter{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-bottom:34px}
.gal-filter button{
  border:1px solid var(--line);background:#fff;color:#475569;
  font-family:inherit;font-size:13.8px;font-weight:600;cursor:pointer;
  padding:11px 20px;border-radius:999px;transition:.28s}
.gal-filter button:hover{border-color:var(--purple);color:var(--purple)}
.gal-filter button.on{background:var(--purple);border-color:var(--purple);color:#fff;
  box-shadow:0 8px 18px rgba(124,58,237,.28)}
.gal-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.gal-item{position:relative;border-radius:16px;overflow:hidden;cursor:pointer;
  aspect-ratio:1/1;background:#E2E8F0}
.gal-item:nth-child(1),.gal-item:nth-child(8){grid-row:span 2;aspect-ratio:1/2.06}
.gal-item img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .6s cubic-bezier(.2,.8,.2,1)}
.gal-item:hover img{transform:scale(1.09)}
.gal-item .ov{
  position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;
  padding:18px;color:#fff;opacity:0;transition:opacity .35s;
  background:linear-gradient(to top,rgba(15,23,42,.88),rgba(15,23,42,.12) 60%,transparent)}
.gal-item:hover .ov{opacity:1}
.ov strong{font-size:15px;font-weight:600;display:block}
.ov span{font-size:12.5px;color:rgba(255,255,255,.75)}
.ov .zoom{position:absolute;top:16px;right:16px;width:36px;height:36px;border-radius:50%;
  background:rgba(255,255,255,.2);backdrop-filter:blur(6px);display:grid;place-items:center}
.ov .zoom svg{width:17px;height:17px;stroke:#fff;fill:none;stroke-width:2}
.gal-item.hide{display:none}
.lb{position:fixed;inset:0;z-index:1200;background:rgba(2,6,23,.92);
  display:none;align-items:center;justify-content:center;padding:24px}
.lb.open{display:flex}
.lb img{max-width:92vw;max-height:86vh;border-radius:14px;box-shadow:0 30px 70px rgba(0,0,0,.6)}
.lb .x{position:absolute;top:22px;right:26px;width:44px;height:44px;border-radius:50%;
  background:rgba(255,255,255,.14);border:0;cursor:pointer;display:grid;place-items:center}
.lb .x svg{width:22px;height:22px;stroke:#fff;stroke-width:2.2;fill:none}
@media(max-width:900px){.gal-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:640px){.gal-grid{grid-template-columns:repeat(2,1fr);gap:12px}
  .gal-item:nth-child(1),.gal-item:nth-child(8){grid-row:span 1;aspect-ratio:1/1}}

/* ═══════════════════════════════════════
   09 · CLIENT TESTIMONIALS
   ═══════════════════════════════════════ */
.rev-top{display:flex;align-items:center;justify-content:center;gap:26px;flex-wrap:wrap;margin-bottom:44px}
.rev-score{display:flex;align-items:center;gap:14px;background:var(--soft);
  border:1px solid var(--line);border-radius:16px;padding:16px 24px}
.rev-score .big{font-size:34px;font-weight:700;color:var(--ink);line-height:1}
.rev-score .st{color:var(--gold);font-size:15px;letter-spacing:2px}
.rev-score small{display:block;font-size:12.5px;color:var(--muted);margin-top:3px}
.rev-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px}
.rev{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:30px 26px 26px;box-shadow:var(--shadow-sm);transition:transform .3s,box-shadow .3s}
.rev:hover{transform:translateY(-6px);box-shadow:var(--shadow-lg)}
.rev .quote{position:absolute;top:20px;right:24px;font-size:58px;line-height:1;
  color:rgba(124,58,237,.10);font-family:Georgia,serif}
.rev .stars{color:var(--gold);font-size:14.5px;letter-spacing:2px;margin-bottom:14px}
.rev h4{font-size:16.5px;font-weight:650;color:var(--ink);margin-bottom:11px;line-height:1.45}
.rev p{font-size:14.4px;line-height:1.82;color:var(--muted);margin-bottom:20px}
.rev .who{display:flex;align-items:center;gap:12px;padding-top:16px;border-top:1px solid var(--line)}
.rev .av{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;
  font-size:15px;font-weight:700;color:#fff;background:var(--accent);flex:none}
.rev .who strong{display:block;font-size:14.5px;color:var(--ink);font-weight:600}
.rev .who span{font-size:12.5px;color:var(--muted)}
.rev .verified{margin-left:auto;display:inline-flex;align-items:center;gap:5px;
  font-size:11.5px;font-weight:600;color:var(--green);background:rgba(22,163,74,.10);
  padding:5px 10px;border-radius:999px}
.rev .verified svg{width:12px;height:12px;stroke:var(--green);fill:none;stroke-width:3}
@media(max-width:1000px){.rev-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.rev-grid{grid-template-columns:1fr;gap:18px}}

/* ═══════════════════════════════════════
   10 · FAQ (2-col accordion)
   ═══════════════════════════════════════ */
.faq-cols{display:grid;grid-template-columns:1fr 1fr;gap:18px 26px;align-items:start}
.faq{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden;
  transition:box-shadow .3s,border-color .3s}
.faq.open{border-color:rgba(124,58,237,.35);box-shadow:0 12px 30px rgba(124,58,237,.10)}
.faq-q{width:100%;display:flex;align-items:flex-start;gap:14px;text-align:left;
  background:none;border:0;cursor:pointer;font-family:inherit;
  padding:19px 20px;font-size:15px;font-weight:600;color:var(--ink);line-height:1.5}
.faq-q .n{flex:none;width:26px;height:26px;border-radius:8px;display:grid;place-items:center;
  font-size:12px;font-weight:700;color:var(--purple);background:rgba(124,58,237,.10);margin-top:1px}
.faq-q .pm{margin-left:auto;flex:none;width:24px;height:24px;position:relative;margin-top:2px}
.faq-q .pm::before,.faq-q .pm::after{content:"";position:absolute;left:50%;top:50%;
  background:var(--purple);border-radius:2px;transform:translate(-50%,-50%);transition:.3s}
.faq-q .pm::before{width:13px;height:2px}
.faq-q .pm::after{width:2px;height:13px}
.faq.open .faq-q .pm::after{transform:translate(-50%,-50%) rotate(90deg);opacity:0}
.faq-a{max-height:0;overflow:hidden;transition:max-height .38s cubic-bezier(.2,.8,.2,1)}
.faq-a p{padding:0 20px 20px 60px;font-size:14.4px;line-height:1.8;color:var(--muted)}
@media(max-width:900px){.faq-cols{grid-template-columns:1fr}}
@media(max-width:560px){.faq-q{font-size:14.2px;padding:16px 15px}.faq-a p{padding:0 15px 17px 15px}}

/* ═══════════════════════════════════════
   11 · CONTACT CTA
   ═══════════════════════════════════════ */
.cta{position:relative;overflow:hidden;padding:96px 24px;
  background:linear-gradient(120deg,#4C1D95 0%,#7C3AED 55%,#9333EA 100%)}
.cta::before{content:"";position:absolute;top:-130px;right:-110px;width:420px;height:420px;border-radius:50%;
  background:radial-gradient(circle,rgba(249,115,22,.35),transparent 70%);filter:blur(12px)}
.cta::after{content:"";position:absolute;bottom:-150px;left:-120px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,255,255,.18),transparent 70%);filter:blur(12px)}
.cta .wrap{position:relative;z-index:2;text-align:center}
.cta .eyebrow{background:rgba(255,255,255,.15);color:#fff}
.cta .eyebrow::before{background:var(--gold)}
.cta h2{font-size:clamp(27px,3.8vw,42px);font-weight:700;color:#fff;line-height:1.2;margin-bottom:16px}
.cta h2 span{color:#FBBF24}
.cta .lead{font-size:16.5px;line-height:1.85;color:rgba(255,255,255,.86);max-width:760px;margin:0 auto 44px}
.act-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:960px;margin:0 auto}
.act{background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.22);
  border-radius:18px;padding:30px 22px;text-decoration:none;display:block;
  backdrop-filter:blur(10px);transition:background .3s,transform .3s,border-color .3s}
.act:hover{background:#fff;transform:translateY(-6px);border-color:#fff}
.act .ai{width:56px;height:56px;margin:0 auto 16px;border-radius:16px;display:grid;place-items:center;
  background:rgba(255,255,255,.18);color:#fff;transition:.3s}
.act:hover .ai{background:var(--accent);color:#fff}
.act .ai svg{width:26px;height:26px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.act strong{display:block;font-size:17px;color:#fff;margin-bottom:6px;transition:color .3s}
.act span{font-size:13.5px;color:rgba(255,255,255,.75);transition:color .3s}
.act:hover strong{color:var(--ink)}.act:hover span{color:var(--muted)}
.cta-foot{margin-top:38px;font-size:14px;color:rgba(255,255,255,.72)}
.cta-foot a{color:#FBBF24;text-decoration:none;font-weight:600}
@media(max-width:760px){.act-grid{grid-template-columns:1fr;gap:14px}.cta{padding:72px 18px}}


/* =========================
   FAQ ACCORDION
   ========================= */
.faq-a {
  max-height: 0;
  overflow: hidden;
  opacity: 0;
  transition: max-height .38s ease, opacity .25s ease;
}

.faq-q {
  width: 100%;
  cursor: pointer;
  text-align: left;
}

.faq-q:focus-visible {
  outline: 2px solid var(--purple);
  outline-offset: 3px;
}
  </style>
 </head>
 <body>
     
     
<!-- ========================= HERO SECTION ========================= -->

<section class="hero" id="home">

  <div class="hero__inner">

    <div class="hero-copy">

      <span class="hero-badge">
        <span class="stars">
          &starf;&starf;&starf;&starf;&starf;
        </span>
        Traditional Family Function Decoration Specialists
      </span>


      <h1>
        <span class="grad">
          Puberty Function Decoration
        </span>
        in Chennai for Beautiful Celebrations
      </h1>


      <p class="lead">
        Planning a puberty function in Chennai? Create a beautiful and memorable
        celebration with customized Puberty Function Decoration in Chennai.
        We provide elegant floral decoration, traditional decor, simple stage
        setups, entrance decoration, photo backdrops, and function hall styling
        for family ceremonies across Chennai.
      </p>


      <div class="usp">

        <span>
          CHECK1 Simple Decoration
        </span>

        <span>
          CHECK1 Flower Decoration
        </span>

        <span>
          CHECK1 Stage Decoration
        </span>

        <span>
          CHECK1 Traditional Decor
        </span>

        <span>
          CHECK1 Home &amp; Hall Decoration
        </span>

      </div>


      <div class="hero-btns">

        <a
          class="btn btn-call"
          href="tel:+917897444744">

          Call Us Today

        </a>


        <a
          class="btn btn-wa"
          href="https://wa.me/917897444744?text=Hi%2C%20I%20want%20to%20know%20about%20puberty%20function%20decoration%20in%20Chennai"
          rel="noopener"
          target="_blank">

          WhatsApp Now

        </a>

      </div>


      <div class="stats">

        <div>
          <strong>12+</strong>
          <span>Decoration Options</span>
        </div>

        <div>
          <strong>24+</strong>
          <span>Chennai Locations</span>
        </div>

        <div>
          <strong>Custom</strong>
          <span>Decoration Plans</span>
        </div>

        <div>
          <strong>Flexible</strong>
          <span>Packages</span>
        </div>

      </div>

    </div>


    <!-- ========================= FORM ========================= -->

    <div class="lead-form">

      <span class="form-ribbon">
        Get a Quote
      </span>


      <form
        action="mail.php"
        method="post"
        id="pubertyForm"
        novalidate>


        <h3>
          Plan Your
          <em>Puberty Function</em>
        </h3>


        <p class="sub">
          Share your event details and our team can discuss the decoration style,
          venue, decor and requirements with you.
        </p>


        <!-- NAME -->

        <div class="fld">

          <label for="puberty_name">
            Your Name
            <i>*</i>
          </label>

          <input
            id="puberty_name"
            name="name"
            placeholder="Enter your full name"
            required
            type="text">

        </div>


        <!-- EMAIL -->

        <div class="fld">

          <label for="puberty_email">
            Email Address
            <i>*</i>
          </label>

          <input
            id="puberty_email"
            name="email"
            placeholder="Enter your email address"
            required
            type="email">

        </div>


        <!-- PHONE -->

        <div class="fld">

          <label for="puberty_phone">
            Mobile Number
            <i>*</i>
          </label>

          <input
            id="puberty_phone"
            name="phone"
            pattern="[0-9+\s-]{10,15}"
            placeholder="+91 98765 43210"
            required
            type="tel">

        </div>


        <!-- EVENT TYPE -->

        <div class="fld">

          <label for="puberty_event">
            Event Type
            <i>*</i>
          </label>


          <select
            id="puberty_event"
            name="event"
            required>

            <option value="">
              Select event type
            </option>

            <option>
              Puberty Function
            </option>

            <option>
              Flower Decoration
            </option>

            <option>
              Stage Decoration
            </option>

            <option>
              Simple Decoration
            </option>

            <option>
              Traditional Decoration
            </option>

            <option>
              Entrance Decoration
            </option>

            <option>
              Complete Venue Styling
            </option>

          </select>

        </div>


        <!-- DATE + VENUE -->

        <div class="fld-row">

          <div class="fld">

            <label for="puberty_date">
              Event Date
            </label>

            <input
              id="puberty_date"
              name="date"
              type="date">

          </div>


          <div class="fld">

            <label for="puberty_venue">
              Venue Type
            </label>


            <select
              id="puberty_venue"
              name="location">

              <option value="">
                Select
              </option>

              <option>
                Home
              </option>

              <option>
                Apartment Hall
              </option>

              <option>
                Function Hall
              </option>

              <option>
                Community Hall
              </option>

              <option>
                Hotel
              </option>

              <option>
                Outdoor Venue
              </option>

            </select>

          </div>

        </div>


        <!-- REQUIREMENT -->

        <div class="fld">

          <label for="puberty_message">
            Requirement (Optional)
          </label>

          <textarea
            id="puberty_message"
            name="message"
            placeholder="Decoration style, venue location, preferred colours, budget..."></textarea>

        </div>


        <!-- PAGE NAME -->

        <input
          type="hidden"
          name="page"
          value="Puberty Function Decoration in Chennai">


        <!-- reCAPTCHA TOKEN -->

        <input
          type="hidden"
          name="recaptcha_token"
          id="puberty_recaptcha_token">


        <!-- SUBMIT -->

        <button
          class="btn-submit"
          type="submit">

          Get Free Decoration Quote

          <svg viewBox="0 0 24 24">
            <path d="M5 12h14M13 6l6 6-6 6">
            </path>
          </svg>

        </button>


        <div class="form-note">

          <svg viewBox="0 0 24 24">
            <path d="M20 6 9 17l-5-5">
            </path>
          </svg>

          Your details are 100% safe &amp; confidential

        </div>

      </form>


      <!-- ========================= SUCCESS MESSAGE ========================= -->

      <div
        class="form-ok"
        id="pubertyFormOk"
        style="display:none;">

        <div class="tick">

          <svg viewBox="0 0 24 24">
            <path d="M20 6 9 17l-5-5">
            </path>
          </svg>

        </div>


        <h4>
          Thank You! 🎉
        </h4>


        <p>
          Your enquiry has been received. Our team will contact you shortly.
        </p>

      </div>

    </div>

  </div>

</section>


<!-- ========================= MOBILE CTA BAR ========================= -->

<div class="mobile-bar">

  <a
    class="mb-call"
    href="tel:+917897444744">

    Call Now

  </a>


  <a
    class="mb-quote"
    href="#home">

    Get a Quote

  </a>

</div>


<!-- ========================= GOOGLE reCAPTCHA v3 ========================= -->

<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("pubertyForm");

    if (!form) {
        return;
    }


    form.addEventListener("submit", function (e) {

        e.preventDefault();


        /* Validate required fields */

        if (!form.checkValidity()) {

            form.reportValidity();

            return;

        }


        const submitButton =
            form.querySelector(".btn-submit");


        const tokenField =
            document.getElementById(
                "puberty_recaptcha_token"
            );


        submitButton.disabled = true;

        submitButton.innerHTML = "Submitting...";


        /* Run Google reCAPTCHA */

        grecaptcha.ready(function () {

            grecaptcha.execute(
                "6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st",
                {
                    action: "submit"
                }
            )

            .then(function (token) {

                tokenField.value = token;


                /* Submit to mail.php */

                form.submit();

            })


            .catch(function (error) {

                console.error(
                    "reCAPTCHA error:",
                    error
                );


                alert(
                    "Security verification failed. Please try again."
                );


                submitButton.disabled = false;


                submitButton.innerHTML = `
                    Get Free Decoration Quote
                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                `;

            });

        });

    });

});

</script>


  <!-- ========================= ABOUT / DECORATION GUIDANCE SECTION ========================= -->
  <section class="sec sec--white" id="about">
   <div class="wrap about">
    <div class="about-media">
     <img alt="Puberty function decoration in Chennai" class="am-1" src="images/about-baby-shower.jpg"/>
     <img alt="Traditional puberty ceremony decoration in Chennai" class="am-2" src="images/about-traditional ceremony.jpg"/>
     <div class="am-badge">
      <div class="ic">
       <svg viewbox="0 0 24 24">
        <path d="M20 6 9 17l-5-5">
        </path>
       </svg>
      </div>
      <div>
       <strong>
        Personalized
       </strong>
       <span>
        Event Planning
       </span>
      </div>
     </div>
    </div>
    <div class="about-copy">
     <div class="shead left" style="margin-bottom:24px">
      <span class="eyebrow">
       Planning Guidance
      </span>
      <h2>
       What Decoration Is Suitable for a
       <span>
        Puberty Function?
       </span>
      </h2>
      <div class="divider">
      </div>
     </div>
     <p>
      A puberty ceremony is an important family celebration, and the decoration can be planned around the family's traditions and preferences.
     </p>
     <p>
      For a simple and elegant function, a floral backdrop, traditional entrance d&eacute;cor, seating arrangement, and a small photo area can create a beautiful setting. For a larger celebration, the decoration can include a customized stage, fresh flowers, entrance arch, ceiling d&eacute;cor, lighting, photo backdrop, and coordinated hall decoration.
     </p>
     <p>
      The right decoration depends on:
     </p>
     <ul class="svc-list">
      <li>
       Venue size
      </li>
      <li>
       Number of guests
      </li>
      <li>
       Traditional or modern style
      </li>
      <li>
       Preferred flowers
      </li>
      <li>
       Stage requirements
      </li>
      <li>
       Available budget
      </li>
      <li>
       Family's cultural preferences
      </li>
     </ul>
     <p>
      Our team can help you choose a suitable decoration concept based on these requirements.
     </p>
     <div class="hero-btns" style="margin-bottom:0">
      <a class="btn btn-call" href="#contact">
       Get a Decoration Quote
      </a>
      <a class="btn" href="#services" style="background:rgba(124,58,237,.09);color:var(--purple)">
       View Decoration Services
      </a>
     </div>
    </div>
   </div>
  </section>
  <!-- ========================= SERVICES SECTION ========================= -->
  <section class="sec sec--soft" id="services">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      What We Do
     </span>
     <h2>
      Our
      <span>
       Puberty Function Services
      </span>
      in Chennai
     </h2>
     <p>
      From puberty function decoration and stage styling to traditional Traditional Ceremony, Traditional Ceremony and complete event coordination.
     </p>
     <div class="divider">
     </div>
    </div>
    <div class="svc-grid">
     <article class="svc-card a-purple">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M12 21s-7.5-4.7-9.3-9.1A5.2 5.2 0 0 1 12 6.6a5.2 5.2 0 0 1 9.3 5.3C19.5 16.3 12 21 12 21Z">
        </path>
       </svg>
      </div>
      <h3>
       Flower Decoration for Puberty Function in Chennai
      </h3>
      <p class="svc-desc">
       Flowers bring a traditional and elegant appearance to family ceremonies. Our floral decoration can be customized using fresh flowers, artificial flowers, garlands, floral backdrops, and decorative arrangements.
      </p>
      <ul class="svc-list">
       <li>
        Fresh Flower Stage Backdrop
       </li>
       <li>
        Floral Entrance Arch
       </li>
       <li>
        Flower Garlands
       </li>
       <li>
        Jasmine Decoration
       </li>
       <li>
        Marigold Decoration
       </li>
       <li>
        Rose Arrangements
       </li>
       <li>
        Floral Curtain
       </li>
       <li>
        Flower Wall
       </li>
       <li>
        Table Flower Arrangements
       </li>
       <li>
        Floral Rangoli
       </li>
       <li>
        Pooja Area Decoration
       </li>
       <li>
        Traditional Flower D&eacute;cor
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-green">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M3 21h18M5 21V8l7-4 7 4v13M9.5 21v-5h5v5M8.5 11h.01M15.5 11h.01">
        </path>
       </svg>
      </div>
      <h3>
       Puberty Ceremony Hall Decoration in Chennai
      </h3>
      <p class="svc-desc">
       Create a coordinated appearance throughout the venue with decoration planned around the hall's size, layout, and event requirements.
      </p>
      <ul class="svc-list">
       <li>
        Floral entrance arches and welcome boards
       </li>
       <li>
        Traditional thoranam
       </li>
       <li>
        Customized main stage
       </li>
       <li>
        Guest seating d&eacute;cor
       </li>
       <li>
        Photo area backdrop
       </li>
       <li>
        Pooja area decoration
       </li>
       <li>
        Table arrangements
       </li>
       <li>
        Decorative lighting
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-blue">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <circle cx="12" cy="12" r="9">
        </circle>
        <path d="M8 12h8M12 8v8">
        </path>
       </svg>
      </div>
      <h3>
       Simple Decoration for Puberty Function in Chennai
      </h3>
      <p class="svc-desc">
       An elegant celebration without excessive d&eacute;cor, designed around essential decorative elements for home ceremonies, small family gatherings, apartment functions, and intimate celebrations.
      </p>
      <ul class="svc-list">
       <li>
        Floral backdrop
       </li>
       <li>
        Minimal stage decoration
       </li>
       <li>
        Welcome board
       </li>
       <li>
        Small entrance arrangement
       </li>
       <li>
        Fresh flower garlands
       </li>
       <li>
        Simple seating d&eacute;cor
       </li>
       <li>
        Traditional decorative elements
       </li>
       <li>
        Photo backdrop
       </li>
       <li>
        Soft lighting
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-orange">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M3 21h18M5 21V9l7-5 7 5v12M8 12h8M9 21v-5h6v5">
        </path>
       </svg>
      </div>
      <h3>
       Simple Stage Decoration for Puberty Function in Chennai
      </h3>
      <p class="svc-desc">
       Create a clean stage backdrop using flowers, fabric, balloons, or traditional decorative elements and match it with the entrance and other venue d&eacute;cor.
      </p>
      <ul class="svc-list">
       <li>
        Minimal Floral Backdrop
       </li>
       <li>
        Fresh Flower Garland Arrangement
       </li>
       <li>
        Fabric Draping
       </li>
       <li>
        Artificial Flower Wall
       </li>
       <li>
        Simple Balloon Arrangement
       </li>
       <li>
        Traditional Floral Backdrop
       </li>
       <li>
        Decorative Brass Lamps
       </li>
       <li>
        Customized Name Board
       </li>
       <li>
        Simple Stage Seating
       </li>
       <li>
        Soft Decorative Lighting
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-purple">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M3 21h18M5 21V8l7-4 7 4v13M9 12h6M10 16h4">
        </path>
       </svg>
      </div>
      <h3>
       Stage Decoration for Puberty Function in Chennai
      </h3>
      <p class="svc-desc">
       Customized stage decoration around the ceremony's theme and venue, from traditional floral setups to contemporary and sophisticated designs.
      </p>
      <ul class="svc-list">
       <li>
        Traditional Floral Stage
       </li>
       <li>
        Elegant Floral Stage
       </li>
       <li>
        Balloon &amp; Flower Stage
       </li>
       <li>
        Fabric Draping Stage
       </li>
       <li>
        Customized Stage
       </li>
       <li>
        Coordinated Flowers
       </li>
       <li>
        Backdrop Panels
       </li>
       <li>
        Soft Lighting
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-orange">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M4 4v7a3 3 0 0 0 6 0V4M7 4v7M7 14v6M17 4c-1.6 1.4-2.4 3.4-2.4 5.6 0 1.6.8 2.4 2.4 2.4V20">
        </path>
       </svg>
      </div>
      <h3>
       Traditional Puberty Ceremony Decoration
      </h3>
      <p class="svc-desc">
       Traditional d&eacute;cor can create a warm and culturally appropriate atmosphere while maintaining an elegant visual style.
      </p>
      <ul class="svc-list">
       <li>
        Jasmine Flowers
       </li>
       <li>
        Marigold Flowers
       </li>
       <li>
        Traditional Flower Garlands
       </li>
       <li>
        Mango Leaf Thoranam
       </li>
       <li>
        Banana Leaves
       </li>
       <li>
        Brass Lamps
       </li>
       <li>
        Floral Rangoli
       </li>
       <li>
        Traditional Backdrop
       </li>
       <li>
        Pooja Area Decoration
       </li>
       <li>
        Decorative Kalash
       </li>
       <li>
        Traditional Entrance D&eacute;cor
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-blue">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M3 21h18M6 21V9h12v12M8 9V5h8v4M9 13h6M9 17h6">
        </path>
       </svg>
      </div>
      <h3>
       Home Puberty Function Decoration in Chennai
      </h3>
      <p class="svc-desc">
       Create home decoration according to the available space while leaving sufficient room for family members and guests.
      </p>
      <ul class="svc-list">
       <li>
        Main Entrance
       </li>
       <li>
        Living Room
       </li>
       <li>
        Stage or Seating Area
       </li>
       <li>
        Backdrop Wall
       </li>
       <li>
        Pooja Area
       </li>
       <li>
        Photo Area
       </li>
       <li>
        Cake or Gift Table
       </li>
       <li>
        Ceiling
       </li>
       <li>
        Balcony or Outdoor Space
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
     <article class="svc-card a-purple">
      <div class="svc-icon">
       <svg viewbox="0 0 24 24">
        <path d="M4 4h16v16H4z">
        </path>
        <path d="M8 8h8M8 12h8M8 16h5">
        </path>
       </svg>
      </div>
      <h3>
       Puberty Function Decoration for Small &amp; Large Venues
      </h3>
      <p class="svc-desc">
       Adapt the decoration according to the size and requirements of the venue instead of using the same setup for every event.
      </p>
      <ul class="svc-list">
       <li>
        Small Function: Simple backdrop and floral arrangement
       </li>
       <li>
        Small Function: Welcome board and photo backdrop
       </li>
       <li>
        Medium Function: Stage decoration and floral entrance
       </li>
       <li>
        Medium Function: Seating d&eacute;cor and lighting
       </li>
       <li>
        Large Celebration: Customized stage
       </li>
       <li>
        Large Celebration: Premium floral decoration
       </li>
       <li>
        Large Celebration: Entrance arch and hall d&eacute;cor
       </li>
       <li>
        Large Celebration: Photo booth, ceiling and guest area styling
       </li>
      </ul>
      <a class="svc-link" href="#contact">
       Get a Decoration Quote
       <svg viewbox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6">
        </path>
       </svg>
      </a>
     </article>
    </div>
   </div>
  </section>
  <!-- ========================= WHY CHOOSE US SECTION ========================= -->
  <section class="sec sec--white" id="why-us">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      Why Choose Us
     </span>
     <h2>
      Why Choose Our
      <span>
       Puberty Function Decoration Services?
      </span>
     </h2>
     <p>
      We create d&eacute;cor that fits your celebration instead of forcing your event into a fixed template.
     </p>
     <div class="divider">
     </div>
    </div>
    <div class="why-grid">
     <div class="why-tile a-purple">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Customized Decoration Concepts
      </h4>
     </div>
     <div class="why-tile a-orange">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Simple &amp; Elegant Designs
      </h4>
     </div>
     <div class="why-tile a-green">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Traditional Decoration Options
      </h4>
     </div>
     <div class="why-tile a-blue">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Floral Decoration
      </h4>
     </div>
     <div class="why-tile a-purple">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Stage Decoration
      </h4>
     </div>
     <div class="why-tile a-orange">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Home &amp; Hall Setup
      </h4>
     </div>
     <div class="why-tile a-green">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Flexible Decoration Styles
      </h4>
     </div>
     <div class="why-tile a-blue">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Venue-Specific Planning
      </h4>
     </div>
     <div class="why-tile a-purple">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Professional Setup Team
      </h4>
     </div>
     <div class="why-tile a-orange">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Timely Installation
      </h4>
     </div>
     <div class="why-tile a-green">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Attention to Detail
      </h4>
     </div>
     <div class="why-tile a-blue">
      <div class="wic">
       <svg viewbox="0 0 24 24">
        <path d="M9 11l3 3 8-8">
        </path>
       </svg>
      </div>
      <h4>
       Personalized Support
      </h4>
     </div>
    </div>
   </div>
  </section>
  <!-- ========================= DECORATION IDEAS SECTION ========================= -->
  <section class="spec" id="themes">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      Inspiration
     </span>
     <h2>
      Puberty Function
      <span>
       Decoration Ideas in Chennai
      </span>
     </h2>
     <p>
      Practical decoration concepts for traditional, elegant and contemporary family celebrations.
     </p>
    </div>
    <div class="steps" style="margin-top:40px">
     <div class="step s1">
      <div class="num">
       1
      </div>
      <h4>
       Traditional Floral Theme
      </h4>
      <p>
       Use jasmine, marigold, banana leaves, mango leaves, and brass lamps for a classic appearance.
      </p>
     </div>
     <div class="step s2">
      <div class="num">
       2
      </div>
      <h4>
       Simple White &amp; Green Theme
      </h4>
      <p>
       Combine white flowers with greenery for a clean and elegant stage.
      </p>
     </div>
     <div class="step s3">
      <div class="num">
       3
      </div>
      <h4>
       Yellow &amp; Orange Floral Theme
      </h4>
      <p>
       Use marigold-based d&eacute;cor for a vibrant and traditional celebration.
      </p>
     </div>
     <div class="step s4">
      <div class="num">
       4
      </div>
      <h4>
       Minimal Pastel Theme
      </h4>
      <p>
       Use soft-colored flowers, fabric, and minimal d&eacute;cor for a contemporary appearance.
      </p>
     </div>
     <div class="step s5">
      <div class="num">
       5
      </div>
      <h4>
       Floral Photo Wall
      </h4>
      <p>
       Create a dedicated flower backdrop where family members can capture photographs.
      </p>
     </div>
     <div class="step s6">
      <div class="num">
       6
      </div>
      <h4>
       Traditional Entrance
      </h4>
      <p>
       Decorate the entrance with flowers, thoranam, lamps, and a personalized welcome board.
      </p>
     </div>
    </div>
   </div>
  </section>
  <!-- ========================= PROCESS SECTION ========================= -->
  <section class="sec sec--soft" id="process">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      How We Plan
     </span>
     <h2>
      How We Plan Your
      <span>
       Puberty Function Decoration
      </span>
     </h2>
     <p>
      A simple process from requirement discussion to final inspection.
     </p>
     <div class="divider">
     </div>
    </div>
    <div class="steps" style="margin-top:56px">
     <div class="step s1">
      <div class="num">
       1
      </div>
      <h4>
       Understand Your Requirements
      </h4>
      <p>
       We discuss your event date, venue, guest count, decoration style, preferred colors, and budget.
      </p>
     </div>
     <div class="step s2">
      <div class="num">
       2
      </div>
      <h4>
       Select the Decoration Style
      </h4>
      <p>
       Choose from simple, floral, traditional, contemporary, or customized decoration concepts.
      </p>
     </div>
     <div class="step s3">
      <div class="num">
       3
      </div>
      <h4>
       Plan the Venue
      </h4>
      <p>
       We determine the suitable locations for the stage, entrance, seating, photo area, and other decorations.
      </p>
     </div>
     <div class="step s4">
      <div class="num">
       4
      </div>
      <h4>
       Prepare the Decoration
      </h4>
      <p>
       Our team arranges the required flowers, backdrops, props, fabrics, balloons, and other decorative materials.
      </p>
     </div>
     <div class="step s5">
      <div class="num">
       5
      </div>
      <h4>
       Set Up Before the Event
      </h4>
      <p>
       The decoration is installed before guests arrive, allowing time for final adjustments.
      </p>
     </div>
     <div class="step s6">
      <div class="num">
       6
      </div>
      <h4>
       Final Inspection
      </h4>
      <p>
       We check the stage, entrance, backdrop, floral arrangements, and other d&eacute;cor elements before the ceremony begins.
      </p>
     </div>
    </div>
   </div>
  </section>
  <!-- ========================= SERVICE AREAS SECTION ========================= -->
  <section class="sec sec--white" id="areas">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      Service Coverage
     </span>
     <h2>
      Puberty Function Decoration
      <span>
       Serving Chennai
      </span>
     </h2>
     <p>
      We provide decoration services across Chennai, including Anna Nagar, Adyar, T. Nagar, Velachery, OMR, ECR, Tambaram, Porur, Guindy, Ambattur, Sholinganallur, Medavakkam, Pallikaranai, Perungudi, Chromepet, Mylapore, Nungambakkam, Egmore, Avadi, Mogappair, and surrounding areas.
     </p>
     <div class="divider">
     </div>
    </div>
    <div class="areas">
     <div class="loc-grid">
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Anna Nagar
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Adyar
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       T. Nagar
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Velachery
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       OMR
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       ECR
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Tambaram
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Porur
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Guindy
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Ambattur
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Sholinganallur
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Medavakkam
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Pallikaranai
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Perungudi
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Chromepet
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Mylapore
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Nungambakkam
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Egmore
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Avadi
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Mogappair
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Ashok Nagar
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       KK Nagar
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Thoraipakkam
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Navalur
      </a>
      <a class="loc" href="#contact">
       <svg viewbox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z">
        </path>
        <circle cx="12" cy="10" r="3">
        </circle>
       </svg>
       Surrounding Areas
      </a>
     </div>
     <aside class="map-card">
      <h4>
       Serving Chennai
      </h4>
      <p>
       Share your venue location with us to confirm decoration service availability and plan a suitable setup.
      </p>
      <div class="map-frame">
       <iframe loading="lazy" src="https://www.google.com/maps?q=Chennai&amp;output=embed" title="Puberty function decoration service area Chennai">
       </iframe>
      </div>
      <a class="btn btn-call" href="tel:+917897444744">
       Check My Location
      </a>
     </aside>
    </div>
   </div>
  </section>
  <!-- ========================= GALLERY SECTION ========================= -->
  <section class="sec sec--soft" id="gallery">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      Portfolio
     </span>
     <h2>
      Puberty Function
      <span>
       Decoration Gallery
      </span>
     </h2>
     <p>
      Explore flower, stage, traditional, simple, entrance, home, hall and backdrop decoration categories.
     </p>
     <div class="divider">
     </div>
    </div>
    <div class="gal-filter">
     <button class="on" data-f="all">
      All
     </button>
     <button data-f="stage">
      Stage
     </button>
     <button data-f="flower">
      Flower
     </button>
     <button data-f="traditional">
      Traditional
     </button>
     <button data-f="simple">
      Simple
     </button>
     <button data-f="entrance">
      Entrance
     </button>
     <button data-f="home">
      Home
     </button>
     <button data-f="hall">
      Hall
     </button>
    </div>
    <div class="gal-grid" id="galGrid">
     <figure class="gal-item" data-c="stage">
      <img alt="Puberty Function Stage in Chennai" src="images/g1.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Puberty Function Stage
       </strong>
       <span>
        Customized stage decoration
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="flower">
      <img alt="Flower Decoration in Chennai" src="images/g2.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Flower Decoration
       </strong>
       <span>
        Fresh flower styling
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="traditional">
      <img alt="Traditional D&eacute;cor in Chennai" src="images/g3.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Traditional D&eacute;cor
       </strong>
       <span>
        Traditional ceremony decoration
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="simple">
      <img alt="Simple Decoration in Chennai" src="images/g4.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Simple Decoration
       </strong>
       <span>
        Simple and elegant setup
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="entrance">
      <img alt="Entrance Decoration in Chennai" src="images/g5.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Entrance Decoration
       </strong>
       <span>
        Welcome entrance styling
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="hall">
      <img alt="Function Hall Decoration in Chennai" src="images/g6.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Function Hall Decoration
       </strong>
       <span>
        Complete hall decoration
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="home">
      <img alt="Home Puberty Function in Chennai" src="images/g7.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Home Puberty Function
       </strong>
       <span>
        Home ceremony decoration
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="backdrop">
      <img alt="Photo Backdrop in Chennai" src="images/g8.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Photo Backdrop
       </strong>
       <span>
        Customized photo backdrop
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="balloon">
      <img alt="Balloon Decoration in Chennai" src="images/g9.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Balloon Decoration
       </strong>
       <span>
        Balloon arrangement
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="floral">
      <img alt="Floral Stage in Chennai" src="images/g10.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Floral Stage
       </strong>
       <span>
        Floral stage backdrop
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="pooja">
      <img alt="Pooja Area Decoration in Chennai" src="images/g11.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Pooja Area Decoration
       </strong>
       <span>
        Traditional pooja area styling
       </span>
      </figcaption>
     </figure>
     <figure class="gal-item" data-c="seating">
      <img alt="Seating Decoration in Chennai" src="images/g12.jpg"/>
      <figcaption class="ov">
       <span class="zoom">
        <svg viewbox="0 0 24 24">
         <circle cx="11" cy="11" r="7">
         </circle>
         <path d="m20 20-3.5-3.5M11 8v6M8 11h6">
         </path>
        </svg>
       </span>
       <strong>
        Seating Decoration
       </strong>
       <span>
        Simple seating backdrop
       </span>
      </figcaption>
     </figure>
    </div>
    <div style="text-align:center;margin-top:40px">
     <a class="btn btn-call" href="#contact">
      Discuss Your Decoration
     </a>
    </div>
   </div>
  </section>
  <div class="lb id=" lightbox"="">
   <button aria-label="Close" class="x" id="lbX">
    <svg viewbox="0 0 24 24">
     <path d="M18 6 6 18M6 6l12 12">
     </path>
    </svg>
   </button>
   <img alt="" id="lbImg" src=""/>
  </div>
  <!-- ========================= FAQ SECTION ========================= -->
  <section class="sec sec--white" id="faq">
   <div class="wrap">
    <div class="shead">
     <span class="eyebrow">
      Support
     </span>
     <h2>
      Frequently Asked
      <span>
       Questions
      </span>
     </h2>
     <p>
      Answers to common questions about puberty function decoration in Chennai.
     </p>
     <div class="divider">
     </div>
    </div>
    <div class="faq-cols" id="faqWrap">
     <div style="display:grid;gap:18px">
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         1
        </span>
        What is the best decoration for a puberty function?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         The best decoration depends on your venue, budget, and preferred style. Floral backdrops, traditional d&eacute;cor, and simple stage decoration are popular options for family ceremonies.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         2
        </span>
        How much does puberty function decoration cost in Chennai?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         The price depends on the venue size, stage design, flowers, decoration materials, setup requirements, and selected services. A customized quote can be prepared based on your event requirements.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         3
        </span>
        Do you provide Flower Decoration for Puberty Function in Chennai?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. We provide floral backdrops, flower arches, garlands, entrance decoration, floral walls, and other flower arrangements.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         4
        </span>
        Do you provide Puberty Ceremony Hall Decoration in Chennai?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. We can decorate the stage, entrance, seating area, photo area, and other selected sections of the function hall.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         5
        </span>
        Can I get simple decoration for a puberty function?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. Simple decoration can include a backdrop, flowers, entrance d&eacute;cor, welcome board, and minimal stage decoration.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         6
        </span>
        Do you provide Simple Stage Decoration for Puberty Function in Chennai?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. We offer simple stage designs using flowers, fabric, balloons, traditional elements, and customized backdrops.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         7
        </span>
        Can you provide stage decoration for a large function?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. Larger venues can accommodate customized stages, floral d&eacute;cor, entrance decoration, lighting, photo areas, and additional decorative elements.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         8
        </span>
        Do you provide home decoration?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. We can adapt the decoration to the available space in houses, apartments, villas, and other residential venues.
        </p>
       </div>
      </div>
     </div>
     <div style="display:grid;gap:18px">
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         9
        </span>
        Can the decoration be customized?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. Colors, flowers, backdrop design, stage style, entrance d&eacute;cor, and other elements can be customized.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         10
        </span>
        Do you provide traditional decoration?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. Traditional elements such as flowers, mango leaves, banana leaves, brass lamps, rangoli, and floral garlands can be incorporated.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         11
        </span>
        Do you provide balloon decoration?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Balloon d&eacute;cor can be added to the stage, entrance, photo backdrop, or other selected areas depending on the chosen design.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         12
        </span>
        How early should I book?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Advance booking is recommended so there is enough time to finalize the decoration concept, venue requirements, and setup arrangements.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         13
        </span>
        Do you decorate apartment community halls?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. We can create compact and venue-appropriate decoration setups for apartment clubhouses and community halls.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         14
        </span>
        Can I choose a budget-friendly setup?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. We can prioritize the most important decorative elements to create an attractive setup within your preferred budget.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         15
        </span>
        Do you provide photo backdrops?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         Yes. Floral, traditional, fabric, balloon, and customized photo backdrops can be arranged.
        </p>
       </div>
      </div>
      <div class="faq">
       <button aria-expanded="false" class="faq-q" type="button">
        <span class="n">
         16
        </span>
        Which areas in Chennai do you serve?
        <span class="pm">
        </span>
       </button>
       <div class="faq-a">
        <p>
         We provide decoration services across Chennai, including Anna Nagar, Adyar, T. Nagar, Velachery, OMR, ECR, Tambaram, Porur, Guindy, Ambattur, Sholinganallur, Medavakkam, Pallikaranai, Perungudi, Chromepet, Mylapore, Nungambakkam, Egmore, Avadi, Mogappair, and surrounding areas.
        </p>
       </div>
      </div>
     </div>
    </div>
   </div>
  </section>
  
  
  
  <!-- ========================= CONTACT / FINAL CTA SECTION ========================= -->
  <section class="cta" id="contact">
   <div class="wrap">
    <span class="eyebrow">
     Get In Touch
    </span>
    <h2>
     Plan Your
     <span>
      Puberty Function Decoration in Chennai
     </span>
    </h2>
    <p class="lead">
     Make this important family occasion beautiful with decoration that reflects your traditions and personal style. Whether you need Flower Decoration for Puberty Function in Chennai, Simple Decoration for Puberty Function in Chennai, Simple Stage Decoration for Puberty Function in Chennai, or complete Stage Decoration for Puberty Function in Chennai, our team can create a suitable setup for your venue.
    </p>
    <div class="act-grid">
     <a class="act a-purple" href="tel:+917897444744">
      <div class="ai">
       <svg viewbox="0 0 24 24">
        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z">
        </path>
       </svg>
      </div>
      <strong>
       Call Us
      </strong>
      <span>
       Discuss your decoration requirements
      </span>
     </a>
     <a class="act a-green" href="https://wa.me/917897444744?text=Hi%2C%20I%20want%20a%20decoration%20quote%20for%20a%20puberty%20function%20in%20Chennai" rel="noopener" target="_blank">
      <div class="ai">
       <svg viewbox="0 0 24 24">
        <path d="M21 11.5a8.4 8.4 0 1 1-12.6-7.3A8.4 8.4 0 0 1 21 11.5Z">
        </path>
       </svg>
      </div>
      <strong>
       WhatsApp Us
      </strong>
      <span>
       Share your event details
      </span>
     </a>
     <a class="act a-orange" href="#home">
      <div class="ai">
       <svg viewbox="0 0 24 24">
        <rect height="18" rx="2" width="18" x="3" y="4">
        </rect>
        <path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4">
        </path>
       </svg>
      </div>
      <strong>
       Get a Decoration Quote
      </strong>
      <span>
       Schedule a consultation
      </span>
     </a>
    </div>
    <p class="cta-foot">
     Share your event date, venue, and preferred decoration style with us to plan your celebration.
    </p>
   </div>
  </section>

  <script>


// =========================
// GALLERY FILTER
// =========================
document.querySelectorAll('.gal-filter button').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelectorAll('.gal-filter button').forEach(item => {
      item.classList.remove('on');
    });

    button.classList.add('on');

    const filter = button.dataset.f;

    document.querySelectorAll('.gal-item').forEach(item => {
      const showItem = filter === 'all' || item.dataset.c === filter;
      item.classList.toggle('hide', !showItem);
    });
  });
});

// =========================
// GALLERY LIGHTBOX
// =========================
const lightbox = document.getElementById('lightbox');
const lightboxImage = document.getElementById('lbImg');
const lightboxClose = document.getElementById('lbX');

function closeLightbox() {
  if (!lightbox) return;

  lightbox.classList.remove('open');
  document.body.style.overflow = '';
}

document.querySelectorAll('.gal-item img').forEach(image => {
  image.addEventListener('click', () => {
    if (!lightbox || !lightboxImage) return;

    lightboxImage.src = image.src;
    lightboxImage.alt = image.alt;
    lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
  });
});

if (lightboxClose) {
  lightboxClose.addEventListener('click', closeLightbox);
}

if (lightbox) {
  lightbox.addEventListener('click', event => {
    if (event.target === lightbox) closeLightbox();
  });
}

document.addEventListener('keydown', event => {
  if (event.key === 'Escape') closeLightbox();
});

// =========================
// FAQ ACCORDION
// =========================
const faqWrap = document.getElementById('faqWrap');

if (faqWrap) {
  faqWrap.querySelectorAll('.faq-q').forEach(button => {
    button.type = 'button';
    button.setAttribute('aria-expanded', 'false');
  });

  faqWrap.addEventListener('click', event => {
    const button = event.target.closest('.faq-q');
    if (!button) return;

    event.preventDefault();

    const item = button.closest('.faq');
    const answer = item?.querySelector('.faq-a');

    if (!item || !answer) return;

    const shouldOpen = !item.classList.contains('open');

    faqWrap.querySelectorAll('.faq').forEach(faq => {
      faq.classList.remove('open');

      const faqButton = faq.querySelector('.faq-q');
      const faqAnswer = faq.querySelector('.faq-a');

      if (faqButton) faqButton.setAttribute('aria-expanded', 'false');

      if (faqAnswer) {
        faqAnswer.style.maxHeight = '0px';
        faqAnswer.style.opacity = '0';
      }
    });

    if (shouldOpen) {
      item.classList.add('open');
      button.setAttribute('aria-expanded', 'true');
      answer.style.maxHeight = answer.scrollHeight + 'px';
      answer.style.opacity = '1';
    }
  });
}

// =========================
// SCROLL-IN ANIMATION
// =========================
const observer = new IntersectionObserver(
  entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'none';
        observer.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.12 }
);

document
  .querySelectorAll('.svc-card, .why-tile, .step, .faq, .act, .loc, .chip, .gal-item')
  .forEach((element, index) => {
    const delay = (index % 8) * 60;

    element.style.opacity = '0';
    element.style.transform = 'translateY(22px)';
    element.style.transition = `opacity .6s ${delay}ms ease, transform .6s ${delay}ms cubic-bezier(.2,.8,.2,1)`;

    observer.observe(element);
  });


  </script>
  
  
  <script type="application/ld+json">
   {
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the best decoration for a puberty function?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The best decoration depends on your venue, budget, and preferred style. Floral backdrops, traditional decor, and simple stage decoration are popular options for family ceremonies."
      }
    },
    {
      "@type": "Question",
      "name": "How much does puberty function decoration cost in Chennai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The price depends on the venue size, stage design, flowers, decoration materials, setup requirements, and selected services. A customized quote can be prepared based on your event requirements."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide Flower Decoration for Puberty Function in Chennai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We provide floral backdrops, flower arches, garlands, entrance decoration, floral walls, and other flower arrangements."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide Puberty Ceremony Hall Decoration in Chennai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We can decorate the stage, entrance, seating area, photo area, and other selected sections of the function hall."
      }
    },
    {
      "@type": "Question",
      "name": "Can I get simple decoration for a puberty function?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Simple decoration can include a backdrop, flowers, entrance decor, welcome board, and minimal stage decoration."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide Simple Stage Decoration for Puberty Function in Chennai?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We offer simple stage designs using flowers, fabric, balloons, traditional elements, and customized backdrops."
      }
    },
    {
      "@type": "Question",
      "name": "Can you provide stage decoration for a large function?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Larger venues can accommodate customized stages, floral decor, entrance decoration, lighting, photo areas, and additional decorative elements."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide home decoration?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We can adapt the decoration to the available space in houses, apartments, villas, and other residential venues."
      }
    },
    {
      "@type": "Question",
      "name": "Can the decoration be customized?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Colors, flowers, backdrop design, stage style, entrance decor, and other elements can be customized."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide traditional decoration?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Traditional elements such as flowers, mango leaves, banana leaves, brass lamps, rangoli, and floral garlands can be incorporated."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide balloon decoration?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Balloon decor can be added to the stage, entrance, photo backdrop, or other selected areas depending on the chosen design."
      }
    },
    {
      "@type": "Question",
      "name": "How early should I book?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Advance booking is recommended so there is enough time to finalize the decoration concept, venue requirements, and setup arrangements."
      }
    },
    {
      "@type": "Question",
      "name": "Do you decorate apartment community halls?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We can create compact and venue-appropriate decoration setups for apartment clubhouses and community halls."
      }
    },
    {
      "@type": "Question",
      "name": "Can I choose a budget-friendly setup?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We can prioritize the most important decorative elements to create an attractive setup within your preferred budget."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide photo backdrops?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Floral, traditional, fabric, balloon, and customized photo backdrops can be arranged."
      }
    },
    {
      "@type": "Question",
      "name": "Which areas in Chennai do you serve?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We provide decoration services across Chennai, including Anna Nagar, Adyar, T. Nagar, Velachery, OMR, ECR, Tambaram, Porur, Guindy, Ambattur, Sholinganallur, Medavakkam, Pallikaranai, Perungudi, Chromepet, Mylapore, Nungambakkam, Egmore, Avadi, Mogappair, and surrounding areas."
      }
    }
  ]
}
  </script>
  
     
     
 <script>
document.addEventListener("click", function (e) {
    const button = e.target.closest('a[href="#contact"]');

    if (button) {
        e.preventDefault();

        const message = "Hi, I’m interested in your puberty function decoration services. I’d like to discuss my requirements.";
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