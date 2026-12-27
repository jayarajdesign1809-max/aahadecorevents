

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
<title>Corporate Event Planner Chennai | Best Corporate Event Management Companies in Chennai</title>
<meta name="description" content="Leading Corporate Event Planner in Chennai. Conferences, product launches, annual day, dealer meets, exhibitions &amp; team building. End-to-end corporate event management. Free consultation.">
<link rel="canonical" href="https://aahadecorevents.com/corporate-event-management-in-chennai.php">
<meta name="robots" content="index, follow">

<style>
/* ═══════════ TOKENS ═══════════ */
:root{f
  --blue:#2563EB; --blue-dk:#1D4ED8; --navy:#0B1220;
  --cyan:#0891B2; --purple:#7C3AED; --orange:#F97316; --green:#16A34A;
  --gold:#F59E0B; --wa:#25D366;
  --ink:#0F172A; --muted:#64748B; --line:#E2E8F0; --soft:#F8FAFC;
  --sh-sm:0 1px 3px rgba(15,23,42,.06);
  --sh-lg:0 20px 45px rgba(15,23,42,.10);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Inter','Poppins','Segoe UI',system-ui,sans-serif;background:#fff;color:var(--muted);
  -webkit-font-smoothing:antialiased}
img{max-width:100%;display:block}

/* ═══════════ SHARED ═══════════ */
.sec{padding:96px 24px}
.sec--soft{background:var(--soft)}
.sec--white{background:#fff}
.wrap{max-width:1220px;margin:0 auto}
.shead{text-align:center;max-width:800px;margin:0 auto 56px}
.shead.left{text-align:left;margin-inline:0}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12.5px;font-weight:600;
  letter-spacing:.14em;text-transform:uppercase;color:var(--blue);
  background:rgba(37,99,235,.09);padding:8px 18px;border-radius:8px;margin-bottom:18px}
.eyebrow::before{content:"";width:6px;height:6px;border-radius:2px;background:var(--blue)}
.shead h2{font-size:clamp(27px,3.6vw,40px);line-height:1.22;font-weight:700;color:var(--ink);
  margin-bottom:16px;letter-spacing:-.5px}
.shead h2 span{color:var(--blue)}
.shead p{font-size:16px;line-height:1.85}
.divider{width:64px;height:4px;border-radius:4px;margin:18px auto 0;
  background:linear-gradient(90deg,var(--blue),var(--cyan))}
.shead.left .divider{margin-inline:0}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:15px 30px;
  border-radius:10px;border:0;cursor:pointer;font-family:inherit;font-size:15px;font-weight:600;
  text-decoration:none;transition:transform .25s,box-shadow .25s,background .25s}
.btn svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2}
.btn-blue{background:var(--blue);color:#fff;box-shadow:0 10px 26px rgba(37,99,235,.34)}
.btn-blue:hover{background:var(--blue-dk);transform:translateY(-3px)}
.btn-ghost{background:rgba(37,99,235,.09);color:var(--blue)}
.btn-ghost:hover{background:var(--blue);color:#fff;transform:translateY(-3px)}
.a-blue{--accent:var(--blue)} .a-cyan{--accent:var(--cyan)} .a-purple{--accent:var(--purple)}
.a-orange{--accent:var(--orange)} .a-green{--accent:var(--green)}

/* ═══════════ 01 · HERO ═══════════ */
.hero{position:relative;min-height:94vh;display:flex;align-items:center;padding:110px 24px 80px;
  background:url('images/corporate-banner.jpg') center/cover no-repeat;overflow:hidden}
.hero::before{content:"";position:absolute;inset:0;
  background:linear-gradient(105deg,rgba(11,18,32,.96) 0%,rgba(11,18,32,.82) 48%,rgba(37,99,235,.55) 100%)}
/* subtle tech grid */
.hero .grid-fx{position:absolute;inset:0;opacity:.16;
  background-image:linear-gradient(rgba(255,255,255,.14) 1px,transparent 1px),
                   linear-gradient(90deg,rgba(255,255,255,.14) 1px,transparent 1px);
  background-size:64px 64px;
  -webkit-mask-image:radial-gradient(ellipse at 30% 40%,#000 20%,transparent 75%);
          mask-image:radial-gradient(ellipse at 30% 40%,#000 20%,transparent 75%)}
.hero__inner{position:relative;z-index:2;max-width:1220px;margin:0 auto;width:100%;
  display:grid;grid-template-columns:1.08fr .92fr;gap:58px;align-items:center}
.hero-badge{display:inline-flex;align-items:center;gap:9px;background:rgba(255,255,255,.11);
  border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(8px);color:#fff;font-size:13px;
  font-weight:500;padding:9px 18px;border-radius:8px;margin-bottom:22px}
.hero-badge .stars{color:var(--gold);letter-spacing:1px}
.hero h1{font-size:clamp(30px,4.1vw,50px);line-height:1.18;font-weight:700;color:#fff;
  margin-bottom:18px;letter-spacing:-.6px}
.hero h1 .grad{background:linear-gradient(90deg,#93C5FD,#67E8F9);-webkit-background-clip:text;
  background-clip:text;color:transparent}
.hero p.lead{font-size:16px;line-height:1.85;color:rgba(255,255,255,.84);max-width:600px;margin-bottom:16px}
.hero p.lead2{font-size:15px;line-height:1.85;color:rgba(255,255,255,.68);max-width:600px;margin-bottom:26px}
.usp{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:32px}
.usp span{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.09);
  border:1px solid rgba(255,255,255,.18);color:#fff;font-size:13.5px;font-weight:500;
  padding:10px 16px;border-radius:9px}
.usp svg{width:16px;height:16px;stroke:#67E8F9;stroke-width:2.6;fill:none}
.hero-btns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:36px}
.btn-glass{background:rgba(255,255,255,.11);border:1px solid rgba(255,255,255,.30);color:#fff;backdrop-filter:blur(8px)}
.btn-glass:hover{background:var(--wa);border-color:var(--wa);transform:translateY(-3px)}
.stats{display:flex;gap:34px;flex-wrap:wrap;padding-top:26px;border-top:1px solid rgba(255,255,255,.16)}
.stats div strong{display:block;font-size:26px;font-weight:700;color:#fff;line-height:1.2}
.stats div span{font-size:12.5px;color:rgba(255,255,255,.62)}

/* --- B2B form --- */
.lead-form{background:#fff;border-radius:18px;padding:32px 30px 28px;
  box-shadow:0 30px 70px rgba(0,0,0,.36);position:relative;
  animation:floatIn .7s cubic-bezier(.2,.8,.2,1) both}
@keyframes floatIn{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}
.form-ribbon{position:absolute;top:-13px;right:24px;background:var(--cyan);color:#fff;font-size:11.5px;
  font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:7px 15px;border-radius:7px;
  box-shadow:0 8px 18px rgba(8,145,178,.36)}
.lead-form h3{font-size:21px;font-weight:700;color:var(--ink);margin-bottom:6px}
.lead-form h3 em{font-style:normal;color:var(--blue)}
.lead-form .sub{font-size:13.5px;line-height:1.6;margin-bottom:20px}
.fld{margin-bottom:13px}
.fld label{display:block;font-size:12.5px;font-weight:600;color:#475569;margin-bottom:6px}
.fld label i{color:#EF4444;font-style:normal}
.fld input,.fld select,.fld textarea{width:100%;height:48px;padding:0 14px;border:1px solid var(--line);
  border-radius:10px;background:var(--soft);font-family:inherit;font-size:14.5px;color:var(--ink);
  transition:border-color .25s,box-shadow .25s,background .25s}
.fld textarea{height:78px;padding:12px 14px;resize:vertical}
.fld select{appearance:none;cursor:pointer;padding-right:38px;background-repeat:no-repeat;
  background-position:right 14px center;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.4' stroke-linecap='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E")}
.fld input:focus,.fld select:focus,.fld textarea:focus{outline:0;background:#fff;border-color:var(--blue);
  box-shadow:0 0 0 4px rgba(37,99,235,.12)}
.fld-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.btn-submit{width:100%;height:52px;margin-top:6px;border:0;border-radius:10px;cursor:pointer;
  background:linear-gradient(90deg,var(--blue),#3B82F6);color:#fff;font-family:inherit;
  font-size:15.5px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:10px;
  box-shadow:0 12px 26px rgba(37,99,235,.32);transition:transform .25s,filter .25s}
.btn-submit:hover{transform:translateY(-2px);filter:brightness(1.06)}
.btn-submit svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:2}
.form-note{display:flex;align-items:center;justify-content:center;gap:7px;margin-top:13px;
  font-size:12.5px;color:#94A3B8}
.form-note svg{width:14px;height:14px;stroke:var(--green);fill:none;stroke-width:2}
.form-ok{display:none;text-align:center;padding:26px 8px}
.form-ok.show{display:block}
.form-ok .tick{width:64px;height:64px;margin:0 auto 16px;border-radius:50%;
  background:rgba(22,163,74,.12);display:grid;place-items:center}
.form-ok .tick svg{width:30px;height:30px;stroke:var(--green);fill:none;stroke-width:2.6}
.form-ok h4{font-size:19px;color:var(--ink);margin-bottom:8px}
.form-ok p{font-size:14px;line-height:1.65}
@media(max-width:992px){.hero__inner{grid-template-columns:1fr;gap:44px}.hero{min-height:auto;padding:100px 22px 70px}
  .lead-form{max-width:530px;margin:0 auto}}
@media(max-width:640px){.hero{padding:88px 16px 60px}
  .hero-btns .btn{flex:1 1 100%}.stats{gap:20px}.stats div strong{font-size:21px}
  .lead-form{padding:26px 20px 24px}.fld-row{grid-template-columns:1fr}}

/* ═══════════ 02 · ABOUT ═══════════ */
.about{display:grid;grid-template-columns:1.05fr .95fr;gap:60px;align-items:center}
.about-copy p{font-size:15.5px;line-height:1.95;margin-bottom:18px}
.about-copy p strong{color:var(--ink);font-weight:600}
.kpi{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin:28px 0 30px}
.kpi div{background:var(--soft);border:1px solid var(--line);border-radius:12px;padding:18px 18px;
  border-left:4px solid var(--accent)}
.kpi div strong{display:block;font-size:24px;font-weight:700;color:var(--ink);line-height:1.2}
.kpi div span{font-size:12.8px}
.kpi div:nth-child(1){--accent:var(--blue)}.kpi div:nth-child(2){--accent:var(--cyan)}
.kpi div:nth-child(3){--accent:var(--purple)}.kpi div:nth-child(4){--accent:var(--green)}
.about-media{position:relative}
.am-1{width:100%;height:440px;object-fit:cover;border-radius:18px;box-shadow:var(--sh-lg)}
.am-2{position:absolute;left:-28px;bottom:-30px;width:210px;height:200px;object-fit:cover;
  border:7px solid #fff;border-radius:16px;box-shadow:0 18px 40px rgba(15,23,42,.20)}
.am-badge{position:absolute;right:-20px;top:28px;background:#fff;border-radius:14px;padding:16px 20px;
  box-shadow:0 14px 34px rgba(15,23,42,.14);display:flex;gap:12px;align-items:center}
.am-badge .ic{width:44px;height:44px;border-radius:11px;background:rgba(37,99,235,.11);
  display:grid;place-items:center;color:var(--blue)}
.am-badge .ic svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8}
.am-badge strong{display:block;font-size:19px;color:var(--ink);line-height:1.2}
.am-badge span{font-size:12px}
@media(max-width:992px){.about{grid-template-columns:1fr;gap:60px}.am-2{width:150px;height:145px;left:-8px}}
@media(max-width:640px){.am-1{height:300px}.am-2{display:none}.kpi{grid-template-columns:1fr}}

/* ═══════════ 03 · SERVICES ═══════════ */
.svc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px}
.svc-card{position:relative;background:#fff;border:1px solid var(--line);border-radius:16px;
  padding:32px 28px 28px;overflow:hidden;box-shadow:var(--sh-sm);
  transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s,border-color .35s}
.svc-card::before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:var(--accent);
  transform:scaleX(0);transform-origin:left;transition:transform .4s cubic-bezier(.2,.8,.2,1)}
.svc-card:hover{transform:translateY(-6px);box-shadow:var(--sh-lg);border-color:transparent}
.svc-card:hover::before{transform:scaleX(1)}
.svc-icon{width:58px;height:58px;border-radius:13px;display:grid;place-items:center;margin-bottom:20px;
  background:color-mix(in srgb,var(--accent) 11%,#fff);color:var(--accent);transition:.35s}
.svc-card:hover .svc-icon{background:var(--accent);color:#fff;transform:rotate(-5deg) scale(1.05)}
.svc-icon svg{width:27px;height:27px;stroke:currentColor;fill:none;stroke-width:1.7;
  stroke-linecap:round;stroke-linejoin:round}
.svc-card h3{font-size:19px;font-weight:650;color:var(--ink);margin-bottom:9px;line-height:1.35}
.svc-desc{font-size:14.4px;line-height:1.7;margin-bottom:18px}
.svc-list{list-style:none;display:grid;gap:9px}
.svc-list li{position:relative;padding-left:25px;font-size:14.3px;line-height:1.5;color:#475569}
.svc-list li::before{content:"";position:absolute;left:0;top:3px;width:17px;height:17px;border-radius:5px;
  background:color-mix(in srgb,var(--accent) 14%,#fff)}
.svc-list li::after{content:"";position:absolute;left:5px;top:8px;width:6px;height:3.5px;
  border-left:2px solid var(--accent);border-bottom:2px solid var(--accent);transform:rotate(-45deg)}
.svc-link{display:inline-flex;align-items:center;gap:8px;margin-top:20px;font-size:14px;
  font-weight:600;color:var(--accent);text-decoration:none}
.svc-link svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;transition:transform .3s}
.svc-link:hover svg{transform:translateX(4px)}
@media(max-width:1024px){.svc-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.svc-grid{grid-template-columns:1fr;gap:18px}.svc-card{padding:28px 22px}}

/* ═══════════ 04 · COMPLETE SOLUTIONS (navy band) ═══════════ */
.solutions{position:relative;overflow:hidden;padding:92px 24px;background:var(--navy)}
.solutions::before{content:"";position:absolute;inset:0;opacity:.5;
  background:radial-gradient(700px 340px at 15% 0%,rgba(37,99,235,.35),transparent 65%),
             radial-gradient(600px 320px at 90% 100%,rgba(8,145,178,.30),transparent 65%)}
.solutions .wrap{position:relative;z-index:2}
.solutions .eyebrow{background:rgba(255,255,255,.10);color:#93C5FD}
.solutions .eyebrow::before{background:var(--cyan)}
.solutions h2{color:#fff}.solutions h2 span{color:#67E8F9}
.solutions p{color:rgba(255,255,255,.74)}
.sol-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px 22px}
.sol{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.055);
  border:1px solid rgba(255,255,255,.11);border-radius:11px;padding:14px 16px;
  color:#E2E8F0;font-size:14.3px;font-weight:500;transition:.3s}
.sol:hover{background:rgba(37,99,235,.22);border-color:rgba(147,197,253,.45);transform:translateX(4px)}
.sol .tk{flex:none;width:22px;height:22px;border-radius:6px;background:rgba(103,232,249,.16);
  display:grid;place-items:center}
.sol .tk svg{width:12px;height:12px;stroke:#67E8F9;fill:none;stroke-width:3.2}
.sol-cta{margin-top:44px;text-align:center}
@media(max-width:900px){.sol-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.sol-grid{grid-template-columns:1fr}.solutions{padding:70px 16px}}

/* ═══════════ 05 · WHY US ═══════════ */
.why-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:18px}
.why-tile{background:#fff;border:1px solid var(--line);border-radius:14px;padding:24px 16px;
  text-align:center;box-shadow:var(--sh-sm);transition:transform .3s,box-shadow .3s}
.why-tile:hover{transform:translateY(-5px);box-shadow:var(--sh-lg)}
.why-tile .wic{width:50px;height:50px;margin:0 auto 13px;border-radius:13px;display:grid;place-items:center;
  background:color-mix(in srgb,var(--accent) 12%,#fff);color:var(--accent);transition:.3s}
.why-tile:hover .wic{background:var(--accent);color:#fff}
.why-tile .wic svg{width:23px;height:23px;stroke:currentColor;fill:none;stroke-width:1.8;
  stroke-linecap:round;stroke-linejoin:round}
.why-tile h4{font-size:13.8px;font-weight:600;color:var(--ink);line-height:1.45}
@media(max-width:1150px){.why-grid{grid-template-columns:repeat(4,1fr)}}
@media(max-width:820px){.why-grid{grid-template-columns:repeat(3,1fr);gap:15px}}
@media(max-width:560px){.why-grid{grid-template-columns:repeat(2,1fr);gap:13px}
  .why-tile{padding:20px 12px}.why-tile h4{font-size:13px}}

/* ═══════════ 06 · INDUSTRIES ═══════════ */
.ind-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:16px}
.ind{background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px 12px;
  text-align:center;text-decoration:none;box-shadow:var(--sh-sm);transition:.3s;display:block}
.ind:hover{transform:translateY(-5px);box-shadow:var(--sh-lg);border-color:var(--accent)}
.ind .iic{width:46px;height:46px;margin:0 auto 11px;border-radius:12px;display:grid;place-items:center;
  background:color-mix(in srgb,var(--accent) 12%,#fff);color:var(--accent);transition:.3s}
.ind:hover .iic{background:var(--accent);color:#fff}
.ind .iic svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8;
  stroke-linecap:round;stroke-linejoin:round}
.ind span{font-size:12.8px;font-weight:600;color:var(--ink);line-height:1.4;display:block}
@media(max-width:1150px){.ind-grid{grid-template-columns:repeat(5,1fr)}}
@media(max-width:820px){.ind-grid{grid-template-columns:repeat(4,1fr);gap:13px}}
@media(max-width:560px){.ind-grid{grid-template-columns:repeat(2,1fr);gap:12px}}

/* ═══════════ 07 · EVENTS WE ORGANIZE (blue band) ═══════════ */
.spec{position:relative;overflow:hidden;padding:92px 24px;
  background:linear-gradient(120deg,#0B1220 0%,#1E3A8A 52%,#2563EB 100%)}
.spec::before{content:"";position:absolute;top:-120px;right:-100px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(103,232,249,.30),transparent 70%);filter:blur(10px)}
.spec::after{content:"";position:absolute;bottom:-140px;left:-90px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,255,255,.16),transparent 70%);filter:blur(10px)}
.spec .wrap{position:relative;z-index:2}
.spec .eyebrow{background:rgba(255,255,255,.13);color:#BFDBFE}
.spec .eyebrow::before{background:#67E8F9}
.spec h2{color:#fff}.spec h2 span{color:#67E8F9}
.spec p{color:rgba(255,255,255,.78)}
.chip-cloud{display:flex;flex-wrap:wrap;justify-content:center;gap:12px}
.chip{display:inline-flex;align-items:center;gap:9px;background:rgba(255,255,255,.10);
  border:1px solid rgba(255,255,255,.20);color:#fff;font-size:14.2px;font-weight:500;
  padding:12px 20px;border-radius:10px;backdrop-filter:blur(8px);text-decoration:none;transition:.3s}
.chip::before{content:"";width:6px;height:6px;border-radius:2px;background:#67E8F9;flex:none}
.chip:hover{background:#fff;color:#1E3A8A;border-color:#fff;transform:translateY(-3px)}
.chip:hover::before{background:var(--blue)}
@media(max-width:640px){.spec{padding:70px 16px}.chip{font-size:13px;padding:10px 15px}.chip-cloud{gap:9px}}

/* ═══════════ 08 · PROCESS (7 steps) ═══════════ */
.steps{display:flex;flex-wrap:wrap;justify-content:center;gap:46px 26px;margin-top:60px}
.step{position:relative;flex:0 1 calc(25% - 20px);min-width:230px;
  background:#fff;border:1px solid var(--line);border-radius:16px;padding:42px 22px 24px;
  text-align:center;box-shadow:var(--sh-sm);transition:transform .3s,box-shadow .3s}
.step:hover{transform:translateY(-6px);box-shadow:var(--sh-lg)}
.step .num{position:absolute;top:-24px;left:50%;transform:translateX(-50%);width:52px;height:52px;
  border-radius:14px;display:grid;place-items:center;font-size:18px;font-weight:700;color:#fff;
  border:5px solid #fff;background:var(--accent);
  box-shadow:0 8px 20px color-mix(in srgb,var(--accent) 40%,transparent)}
.step h4{font-size:16.5px;font-weight:650;color:var(--ink);margin-bottom:8px}
.step p{font-size:14px;line-height:1.7}
.p1{--accent:#2563EB}.p2{--accent:#3B82F6}.p3{--accent:#0891B2}.p4{--accent:#7C3AED}
.p5{--accent:#F97316}.p6{--accent:#16A34A}.p7{--accent:#0F172A}
@media(max-width:1000px){.step{flex:0 1 calc(50% - 16px)}}
@media(max-width:560px){.step{flex:0 1 100%}.steps{gap:44px 0}}

/* ═══════════ 09 · AREAS ═══════════ */
.areas{display:grid;grid-template-columns:1.25fr .75fr;gap:46px;align-items:start}
.loc-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.loc{display:flex;align-items:center;gap:9px;background:#fff;border:1px solid var(--line);
  border-radius:10px;padding:13px 14px;font-size:14px;font-weight:500;color:#334155;
  text-decoration:none;transition:.28s}
.loc svg{width:15px;height:15px;stroke:var(--blue);fill:none;stroke-width:2;flex:none;transition:.28s}
.loc:hover{background:var(--blue);border-color:var(--blue);color:#fff;transform:translateY(-3px)}
.loc:hover svg{stroke:#fff}
.loc.all{background:rgba(37,99,235,.09);border-color:rgba(37,99,235,.25);color:var(--blue);font-weight:600}
.map-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:26px;
  box-shadow:var(--sh-sm);position:sticky;top:24px}
.map-card h4{font-size:18px;color:var(--ink);margin-bottom:8px;font-weight:650}
.map-card p{font-size:14px;line-height:1.7;margin-bottom:18px}
.map-frame{border-radius:12px;overflow:hidden;height:210px;background:#E2E8F0;margin-bottom:18px}
.map-frame iframe{width:100%;height:100%;border:0;display:block}
.map-card .btn{width:100%;padding:14px}
.map-note{margin-top:14px;font-size:13px;line-height:1.65;color:var(--muted);
  background:var(--soft);border:1px dashed var(--line);border-radius:10px;padding:12px 14px}
@media(max-width:992px){.areas{grid-template-columns:1fr;gap:36px}.map-card{position:static}
  .loc-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px){.loc-grid{grid-template-columns:repeat(2,1fr);gap:10px}
  .loc{font-size:13px;padding:11px 12px}}

/* ═══════════ 10 · GALLERY ═══════════ */
.gal-filter{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-bottom:32px}
.gal-filter button{border:1px solid var(--line);background:#fff;color:#475569;font-family:inherit;
  font-size:13.6px;font-weight:600;cursor:pointer;padding:11px 19px;border-radius:9px;transition:.28s}
.gal-filter button:hover{border-color:var(--blue);color:var(--blue)}
.gal-filter button.on{background:var(--blue);border-color:var(--blue);color:#fff;
  box-shadow:0 8px 18px rgba(37,99,235,.26)}
.gal-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.gal-item{position:relative;border-radius:14px;overflow:hidden;cursor:pointer;aspect-ratio:4/3;background:#E2E8F0}
.gal-item:nth-child(1),.gal-item:nth-child(8){grid-column:span 2;aspect-ratio:8/3}
.gal-item img{width:100%;height:100%;object-fit:cover;transition:transform .6s cubic-bezier(.2,.8,.2,1)}
.gal-item:hover img{transform:scale(1.08)}
.gal-item .ov{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;
  padding:18px;color:#fff;opacity:0;transition:opacity .35s;
  background:linear-gradient(to top,rgba(11,18,32,.90),rgba(11,18,32,.10) 62%,transparent)}
.gal-item:hover .ov{opacity:1}
.ov strong{font-size:15px;font-weight:600;display:block}
.ov span{font-size:12.5px;color:rgba(255,255,255,.76)}
.ov .zoom{position:absolute;top:15px;right:15px;width:34px;height:34px;border-radius:9px;
  background:rgba(255,255,255,.20);backdrop-filter:blur(6px);display:grid;place-items:center}
.ov .zoom svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2}
.gal-item.hide{display:none}
.lb{position:fixed;inset:0;z-index:1200;background:rgba(2,6,23,.93);display:none;
  align-items:center;justify-content:center;padding:24px}
.lb.open{display:flex}
.lb img{max-width:92vw;max-height:86vh;border-radius:12px;box-shadow:0 30px 70px rgba(0,0,0,.6)}
.lb .x{position:absolute;top:22px;right:26px;width:44px;height:44px;border-radius:12px;
  background:rgba(255,255,255,.14);border:0;cursor:pointer;display:grid;place-items:center}
.lb .x svg{width:22px;height:22px;stroke:#fff;stroke-width:2.2;fill:none}
@media(max-width:900px){.gal-grid{grid-template-columns:repeat(2,1fr)}
  .gal-item:nth-child(1),.gal-item:nth-child(8){grid-column:span 2;aspect-ratio:16/7}}
@media(max-width:560px){.gal-grid{grid-template-columns:1fr;gap:12px}
  .gal-item,.gal-item:nth-child(1),.gal-item:nth-child(8){grid-column:span 1;aspect-ratio:4/3}}

/* ═══════════ 11 · FAQ ═══════════ */
.faq-cols{display:grid;grid-template-columns:1fr 1fr;gap:18px 26px;align-items:start}
.faq-col{display:grid;gap:16px;align-content:start}
.faq{background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden;transition:.3s}
.faq.open{border-color:rgba(37,99,235,.38);box-shadow:0 12px 30px rgba(37,99,235,.10)}
.faq-q{width:100%;display:flex;align-items:flex-start;gap:13px;text-align:left;background:none;border:0;
  cursor:pointer;font-family:inherit;padding:18px 19px;font-size:14.8px;font-weight:600;
  color:var(--ink);line-height:1.5}
.faq-q .n{flex:none;width:26px;height:26px;border-radius:7px;display:grid;place-items:center;
  font-size:11.5px;font-weight:700;color:var(--blue);background:rgba(37,99,235,.10);margin-top:1px}
.faq-q .pm{margin-left:auto;flex:none;width:22px;height:22px;position:relative;margin-top:2px}
.faq-q .pm::before,.faq-q .pm::after{content:"";position:absolute;left:50%;top:50%;background:var(--blue);
  border-radius:2px;transform:translate(-50%,-50%);transition:.3s}
.faq-q .pm::before{width:13px;height:2px}
.faq-q .pm::after{width:2px;height:13px}
.faq.open .faq-q .pm::after{transform:translate(-50%,-50%) rotate(90deg);opacity:0}
.faq-a{max-height:0;overflow:hidden;transition:max-height .38s cubic-bezier(.2,.8,.2,1)}
.faq-a p{padding:0 19px 19px 58px;font-size:14.2px;line-height:1.8}
@media(max-width:900px){.faq-cols{grid-template-columns:1fr}}
@media(max-width:560px){.faq-q{font-size:14px;padding:15px 14px}.faq-a p{padding:0 14px 16px 14px}}

/* ═══════════ 12 · CTA ═══════════ */
.cta{position:relative;overflow:hidden;padding:96px 24px;
  background:linear-gradient(120deg,#0B1220 0%,#1D4ED8 55%,#2563EB 100%)}
.cta::before{content:"";position:absolute;top:-130px;right:-110px;width:420px;height:420px;border-radius:50%;
  background:radial-gradient(circle,rgba(103,232,249,.34),transparent 70%);filter:blur(12px)}
.cta::after{content:"";position:absolute;bottom:-150px;left:-120px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,255,255,.16),transparent 70%);filter:blur(12px)}
.cta .wrap{position:relative;z-index:2;text-align:center}
.cta .eyebrow{background:rgba(255,255,255,.15);color:#fff}
.cta .eyebrow::before{background:#67E8F9}
.cta h2{font-size:clamp(26px,3.7vw,41px);font-weight:700;color:#fff;line-height:1.2;margin-bottom:16px}
.cta h2 span{color:#67E8F9}
.cta .lead{font-size:16.3px;line-height:1.85;color:rgba(255,255,255,.88);max-width:820px;margin:0 auto 44px}
.act-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:980px;margin:0 auto}
.act{background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.22);border-radius:16px;
  padding:30px 22px;text-decoration:none;display:block;backdrop-filter:blur(10px);transition:.3s}
.act:hover{background:#fff;transform:translateY(-6px);border-color:#fff}
.act .ai{width:54px;height:54px;margin:0 auto 16px;border-radius:14px;display:grid;place-items:center;
  background:rgba(255,255,255,.18);color:#fff;transition:.3s}
.act:hover .ai{background:var(--accent);color:#fff}
.act .ai svg{width:25px;height:25px;stroke:currentColor;fill:none;stroke-width:1.9;
  stroke-linecap:round;stroke-linejoin:round}
.act strong{display:block;font-size:16.5px;color:#fff;margin-bottom:6px;transition:.3s}
.act span{font-size:13.4px;color:rgba(255,255,255,.78);transition:.3s}
.act:hover strong{color:var(--ink)}.act:hover span{color:var(--muted)}
.cta-foot{margin-top:38px;font-size:14px;color:rgba(255,255,255,.75)}
.cta-foot a{color:#67E8F9;text-decoration:none;font-weight:600}
@media(max-width:760px){.act-grid{grid-template-columns:1fr;gap:14px}.cta{padding:72px 18px}}

</style>
</head>
<body>


<!-- ═══════════════════════════════════════════════
     01 · HERO + B2B ENQUIRY FORM
     ═══════════════════════════════════════════════ -->

<section class="hero" id="home">

 <div class="grid-fx"></div>

 <div class="hero__inner">


  <!-- ═════════════════ HERO CONTENT ═════════════════ -->

  <div class="hero-copy">

    <span class="hero-badge">
      <span class="stars">★★★★★</span>
      Trusted by 300+ Companies Across Chennai
    </span>


    <h1>
      Corporate Event Planner Chennai —
      <span class="grad">
        Best Corporate Event Management Companies in Chennai
      </span>
    </h1>


    <p class="lead">
      Looking for a trusted Corporate Event Planner in Chennai to organize
      impactful business events? We are one of the leading Corporate Event
      Management Companies in Chennai, delivering end-to-end event planning
      and execution for businesses across all industries — from conferences
      and product launches to annual day celebrations, dealer meets,
      exhibitions, team-building activities, and corporate parties.
    </p>


    <p class="lead2">
      As a reliable Corporate Event Management Company in Chennai, we combine
      creativity, strategic planning, innovative technology, and flawless
      coordination to create memorable corporate experiences that strengthen
      your brand and engage your audience.
    </p>


    <div class="usp">

      <span>
        <svg viewBox="0 0 24 24">
          <path d="M20 6 9 17l-5-5"/>
        </svg>
        Free Consultation
      </span>

      <span>
        <svg viewBox="0 0 24 24">
          <path d="M20 6 9 17l-5-5"/>
        </svg>
        Customized Event Solutions
      </span>

      <span>
        <svg viewBox="0 0 24 24">
          <path d="M20 6 9 17l-5-5"/>
        </svg>
        Complete Corporate Event Management
      </span>

    </div>


    <div class="hero-btns">

      <a href="tel:+917897444744" class="btn btn-blue">

        <svg viewBox="0 0 24 24">
          <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>
        </svg>

        Call Us Today

      </a>


      <a
        href="https://wa.me/917897444744?text=Hi%2C%20I%20need%20a%20corporate%20event%20planner%20in%20Chennai"
        target="_blank"
        rel="noopener"
        class="btn btn-glass">

        <svg viewBox="0 0 24 24">
          <path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.3A8.4 8.4 0 1 1 21 11.5Z"/>
        </svg>

        WhatsApp Us

      </a>

    </div>


    <div class="stats">

      <div>
        <strong>1200+</strong>
        <span>Corporate Events</span>
      </div>

      <div>
        <strong>300+</strong>
        <span>Corporate Clients</span>
      </div>

      <div>
        <strong>14</strong>
        <span>Industries Served</span>
      </div>

      <div>
        <strong>12+</strong>
        <span>Years Experience</span>
      </div>

    </div>

  </div>


  <!-- ═════════════════ FORM ═════════════════ -->

  <div class="lead-form">

    <span class="form-ribbon">
      Free Consultation
    </span>


    <form
      action="mail.php"
      method="post"
      id="corporateForm"
      novalidate>


      <h3>
        Request a <em>Corporate Event Quote</em>
      </h3>


      <p class="sub">
        Share your requirement — a dedicated project manager will call you
        back within 30 minutes.
      </p>


      <!-- NAME + COMPANY -->

      <div class="fld-row">

        <div class="fld">

          <label for="corporate_name">
            Your Name <i>*</i>
          </label>

          <input
            type="text"
            id="corporate_name"
            name="name"
            placeholder="Full name"
            required>

        </div>


        <div class="fld">

          <label for="corporate_company">
            Company Name <i>*</i>
          </label>

          <input
            type="text"
            id="corporate_company"
            name="company"
            placeholder="Organization"
            required>

        </div>

      </div>


      <!-- PHONE + EMAIL -->

      <div class="fld-row">

        <div class="fld">

          <label for="corporate_phone">
            Mobile Number <i>*</i>
          </label>

          <input
            type="tel"
            id="corporate_phone"
            name="phone"
            placeholder="+91 98765 43210"
            pattern="[0-9+\s-]{10,15}"
            required>

        </div>


        <div class="fld">

          <label for="corporate_email">
            Work Email
          </label>

          <input
            type="email"
            id="corporate_email"
            name="email"
            placeholder="name@company.com">

        </div>

      </div>


      <!-- EVENT TYPE -->

      <div class="fld">

        <label for="corporate_event">
          Event Type <i>*</i>
        </label>


        <select
          id="corporate_event"
          name="event"
          required>

          <option value="">
            Select event type
          </option>

          <option>
            Conference / Business Meeting
          </option>

          <option>
            Product Launch Event
          </option>

          <option>
            Annual Day Celebration
          </option>

          <option>
            Employee Engagement / Team Building
          </option>

          <option>
            Seminar / Workshop / Training
          </option>

          <option>
            Exhibition / Trade Show
          </option>

          <option>
            Dealer Meet / Distributor Meet
          </option>

          <option>
            Award Function / Gala Dinner
          </option>

          <option>
            Office Inauguration / Anniversary
          </option>

          <option>
            Corporate Party / Networking Event
          </option>

        </select>

      </div>


      <!-- DATE + ATTENDEES -->

      <div class="fld-row">

        <div class="fld">

          <label for="corporate_date">
            Event Date
          </label>

          <input
            type="date"
            id="corporate_date"
            name="date">

        </div>


        <div class="fld">

          <label for="corporate_pax">
            No. of Attendees
          </label>


          <select
            id="corporate_pax"
            name="pax">

            <option value="">
              Select
            </option>

            <option>
              Below 50
            </option>

            <option>
              50 – 200
            </option>

            <option>
              200 – 500
            </option>

            <option>
              500 – 1000
            </option>

            <option>
              1000 +
            </option>

          </select>

        </div>

      </div>


      <!-- REQUIREMENT -->

      <div class="fld">

        <label for="corporate_message">
          Requirement (Optional)
        </label>


        <textarea
          id="corporate_message"
          name="message"
          placeholder="Preferred venue/area in Chennai, branding, AV & LED needs, catering…"></textarea>

      </div>


      <!-- PAGE -->

      <input
        type="hidden"
        name="page"
        value="Corporate Event Planner in Chennai">


      <!-- RECAPTCHA TOKEN -->

      <input
        type="hidden"
        name="recaptcha_token"
        id="corporate_recaptcha_token">


      <!-- SUBMIT -->

      <button
        type="submit"
        class="btn-submit">

        Get Free Proposal

        <svg viewBox="0 0 24 24">
          <path d="M5 12h14M13 6l6 6-6 6"/>
        </svg>

      </button>


      <div class="form-note">

        <svg viewBox="0 0 24 24">
          <rect x="3" y="11" width="18" height="10" rx="2"/>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>

        Your business details are 100% confidential

      </div>

    </form>


    <!-- ═════════════════ SUCCESS MESSAGE ═════════════════ -->

    <div
      class="form-ok"
      id="corporateFormOk"
      style="display:none;">

      <div class="tick">

        <svg viewBox="0 0 24 24">
          <path d="M20 6 9 17l-5-5"/>
        </svg>

      </div>


      <h4>
        Thank You! ✅
      </h4>


      <p>
        Your enquiry has been received. Our corporate event manager will
        contact you shortly with a customized proposal.
      </p>

    </div>

  </div>

 </div>

</section>


<!-- ═══════════════════════════════════════════════
     GOOGLE reCAPTCHA v3
     ═══════════════════════════════════════════════ -->

<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("corporateForm");

    if (!form) {
        return;
    }


    form.addEventListener("submit", function (e) {

        e.preventDefault();


        /* Browser validation */

        if (!form.checkValidity()) {

            form.reportValidity();

            return;

        }


        const submitButton =
            form.querySelector(".btn-submit");


        const tokenField =
            document.getElementById("corporate_recaptcha_token");


        submitButton.disabled = true;

        submitButton.innerHTML = "Submitting...";


        grecaptcha.ready(function () {


            grecaptcha.execute(
                "6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st",
                {
                    action: "submit"
                }
            )


            .then(function (token) {


                tokenField.value = token;


                /*
                 * Submit the form to mail.php
                 */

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
                    Get Free Proposal
                    <svg viewBox="0 0 24 24">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                `;

            });

        });

    });

});

</script>



<!-- ═══════════════════════════════════════════════
     02 · LEADING CORPORATE EVENT MANAGEMENT COMPANY
     ═══════════════════════════════════════════════ -->
<section class="sec sec--white" id="about">
 <div class="wrap about">

  <div class="about-copy">
    <div class="shead left" style="margin-bottom:24px">
      <span class="eyebrow">About Us</span>
      <h2>Leading <span>Corporate Event Management Company</span> in Chennai</h2>
      <div class="divider"></div>
    </div>

    <p>Corporate events play a vital role in strengthening business relationships, motivating employees, promoting products, and enhancing brand visibility. A professionally managed event creates <strong>lasting impressions</strong> while helping organizations achieve their business objectives.</p>

    <p>As one of the <strong>Top Corporate Event Management Companies in Chennai</strong>, we specialize in organizing corporate events of every scale, from intimate executive meetings to large-scale conferences and exhibitions. Our dedicated planners work closely with your team to understand your goals, company culture, audience, and budget before creating a customized event strategy.</p>

    <p>Whether you're planning a business conference, employee engagement program, product launch, networking event, award ceremony, or corporate celebration, we manage every stage of the event with precision, ensuring a <strong>seamless and stress-free experience</strong>.</p>

    <div class="kpi">
      <div><strong>1200+</strong><span>Corporate Events Delivered</span></div>
      <div><strong>300+</strong><span>Repeat Business Clients</span></div>
      <div><strong>14</strong><span>Industries Served</span></div>
      <div><strong>100%</strong><span>On-Time Execution</span></div>
    </div>

    <div class="hero-btns" style="margin-bottom:0">
      <a href="#contact" class="btn btn-blue">Schedule Free Consultation</a>
      <a href="#services" class="btn btn-ghost">View Our Services</a>
    </div>
  </div>

  <div class="about-media">
    <img class="am-1" src="events/corporate-event-planners-in-chennai.jpg" alt="Corporate event management company in Chennai managing a business conference">
    <img class="am-2" src="images/corporate-about-2.jpg" alt="Product launch stage production Chennai">
    <div class="am-badge">
      <div class="ic"><svg viewBox="0 0 24 24"><path d="M3 21h18M6 21V10M18 21V10M4 10l8-6 8 6M10 21v-5h4v5"/></svg></div>
      <div><strong>1200+</strong><span>Events Executed</span></div>
    </div>
  </div>

 </div>
</section>


<!-- ═══════════════════════════════════════════════
     03 · OUR CORPORATE EVENT MANAGEMENT SERVICES
     ═══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="services">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">What We Do</span>
    <h2>Our <span>Corporate Event Management Services</span></h2>
    <p>We provide comprehensive corporate event planning services tailored to organizations of all sizes.</p>
    <div class="divider"></div>
  </div>

  <div class="svc-grid">

   <!-- 1 · Conferences → BLUE -->
   <article class="svc-card a-blue">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
     <h3>Conferences &amp; Business Meetings</h3>
     <p class="svc-desc">Host professional conferences and meetings with complete planning and technical support.</p>
     <ul class="svc-list">
       <li>Business Conferences</li>
       <li>Annual General Meetings</li>
       <li>Leadership Summits</li>
       <li>Investor Meetings</li>
       <li>Board Meetings</li>
       <li>Corporate Presentations</li>
     </ul>
     <a href="#contact" class="svc-link">Enquire Now <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- 2 · Product Launch → PURPLE -->
   <article class="svc-card a-purple">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.9.7-2.2-.1-3a2.1 2.1 0 0 0-2.9 0Z"/><path d="M12 15 9 12a13 13 0 0 1 2-5.4C13.2 3.1 16.4 2 20 2c0 3.6-1.1 6.8-4.6 9A13 13 0 0 1 12 15Z"/><path d="M9 12H5s.4-2.5 1.6-3.3C7.9 7.8 9 8 9 8M12 15v4s2.5-.4 3.3-1.6c.9-1.3.7-2.4.7-2.4"/></svg></div>
     <h3>Product Launch Events</h3>
     <p class="svc-desc">Create excitement around your latest products and services with professionally managed launch events.</p>
     <ul class="svc-list">
       <li>Product Launch Planning</li>
       <li>Brand Launch Events</li>
       <li>Media Events</li>
       <li>Press Conferences</li>
       <li>Product Demonstrations</li>
       <li>Customer Launch Events</li>
     </ul>
     <a href="#contact" class="svc-link">Plan a Launch <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- 3 · Annual Day → ORANGE -->
   <article class="svc-card a-orange">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0Z"/><path d="M17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg></div>
     <h3>Annual Day Celebrations</h3>
     <p class="svc-desc">Celebrate your organization's achievements with engaging and memorable annual events.</p>
     <ul class="svc-list">
       <li>Company Annual Day</li>
       <li>Employee Recognition Programs</li>
       <li>Award Ceremonies</li>
       <li>Gala Dinner Events</li>
       <li>Entertainment Shows</li>
       <li>Stage Management</li>
     </ul>
     <a href="#contact" class="svc-link">Get a Quote <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- 4 · Employee Engagement → GREEN -->
   <article class="svc-card a-green">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.7-9.3-9.1A5.2 5.2 0 0 1 12 6.6a5.2 5.2 0 0 1 9.3 5.3C19.5 16.3 12 21 12 21Z"/></svg></div>
     <h3>Employee Engagement Programs</h3>
     <p class="svc-desc">Boost team morale with creative engagement activities.</p>
     <ul class="svc-list">
       <li>Team Building Events</li>
       <li>Corporate Outings</li>
       <li>Family Day Celebrations</li>
       <li>Employee Appreciation Events</li>
       <li>Sports Events</li>
       <li>Fun Activities</li>
     </ul>
     <a href="#contact" class="svc-link">Engage My Team <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- 5 · Seminars / Training → CYAN -->
   <article class="svc-card a-cyan">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5M22 10v6"/></svg></div>
     <h3>Seminars, Workshops &amp; Training Programs</h3>
     <p class="svc-desc">Deliver professional learning experiences with complete event coordination.</p>
     <ul class="svc-list">
       <li>Business Seminars</li>
       <li>Corporate Workshops</li>
       <li>Training Sessions</li>
       <li>Motivational Programs</li>
       <li>Leadership Development Events</li>
     </ul>
     <a href="#contact" class="svc-link">Book Coordination <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- 6 · Exhibitions → BLUE -->
   <article class="svc-card a-blue">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M2 7h20l-2 4H4L2 7Z"/><path d="M4 11v9h16v-9M9 20v-5h6v5"/></svg></div>
     <h3>Exhibitions &amp; Trade Shows</h3>
     <p class="svc-desc">Promote your business through professionally managed exhibitions.</p>
     <ul class="svc-list">
       <li>Exhibition Stall Design</li>
       <li>Trade Show Management</li>
       <li>Expo Coordination</li>
       <li>Brand Promotion Events</li>
       <li>Business Networking Programs</li>
     </ul>
     <a href="#contact" class="svc-link">Design My Stall <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     04 · COMPLETE CORPORATE EVENT SOLUTIONS (18 items)
     ═══════════════════════════════════════════════ -->
<section class="solutions" id="solutions">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">All-In-One</span>
    <h2>Complete <span>Corporate Event Solutions</span></h2>
    <p>Our end-to-end event management services include every element required for a successful corporate event.</p>
  </div>

  <div class="sol-grid">
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Venue Selection &amp; Booking</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Event Theme Development</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Corporate Branding</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Stage Design &amp; Fabrication</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>LED Wall Installation</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Professional Sound &amp; Lighting</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Audio Visual Solutions</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Registration Management</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Photography &amp; Videography</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Live Streaming Services</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Corporate Catering</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Guest Hospitality</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>VIP Management</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Security &amp; Crowd Control</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Transportation &amp; Logistics</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Event Staffing</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Entertainment Programs</div>
    <div class="sol"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Corporate Gift Management</div>
  </div>

  <div class="sol-cta">
    <a href="#contact" class="btn btn-blue">Request a Complete Event Proposal</a>
  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     05 · WHY CHOOSE OUR CORPORATE EVENT ORGANISERS (12)
     ═══════════════════════════════════════════════ -->
<section class="sec sec--white" id="why-us">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Why Us</span>
    <h2>Why Choose Our <span>Corporate Event Organisers</span> in Chennai?</h2>
    <p>Choosing the right event partner ensures a successful and memorable event. Our experienced team focuses on quality, creativity, and flawless execution.</p>
    <div class="divider"></div>
  </div>

  <div class="why-grid">
    <div class="why-tile a-blue"><div class="wic"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/></svg></div><h4>Experienced Corporate Event Professionals</h4></div>
    <div class="why-tile a-cyan"><div class="wic"><svg viewBox="0 0 24 24"><path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg></div><h4>End-to-End Event Planning</h4></div>
    <div class="why-tile a-purple"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div><h4>Customized Event Solutions</h4></div>
    <div class="why-tile a-orange"><div class="wic"><svg viewBox="0 0 24 24"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2Z"/></svg></div><h4>Creative Event Concepts</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><h4>Transparent Pricing</h4></div>
    <div class="why-tile a-blue"><div class="wic"><svg viewBox="0 0 24 24"><path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1ZM9 7V5h6v2"/></svg></div><h4>Dedicated Project Managers</h4></div>
    <div class="why-tile a-cyan"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/></svg></div><h4>Trusted Vendor Network</h4></div>
    <div class="why-tile a-purple"><div class="wic"><svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4M7 8l3 2-3 2M13 12h4"/></svg></div><h4>Latest Event Technology</h4></div>
    <div class="why-tile a-orange"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 12h4l2 6 4-14 2 8h6"/></svg></div><h4>Professional Event Coordination</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><h4>On-Time Event Execution</h4></div>
    <div class="why-tile a-blue"><div class="wic"><svg viewBox="0 0 24 24"><path d="m12 3 2.4 5.3 5.6.6-4.2 3.9 1.2 5.7L12 15.8 6.9 18.5l1.2-5.7L4 8.9l5.6-.6Z"/></svg></div><h4>High Client Satisfaction</h4></div>
    <div class="why-tile a-cyan"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 11a9 9 0 0 1 18 0v5a3 3 0 0 1-3 3h-2v-7h5M3 12h5v7H6a3 3 0 0 1-3-3Z"/></svg></div><h4>Complete Post-Event Support</h4></div>
  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     06 · INDUSTRIES WE SERVE (14)
     ═══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="industries">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Clients</span>
    <h2>Industries <span>We Serve</span></h2>
    <p>As a trusted Chennai Event Management Company, we proudly serve businesses across multiple industries.</p>
    <div class="divider"></div>
  </div>

  <div class="ind-grid">
    <a href="#contact" class="ind a-blue"><div class="iic"><svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><span>Information Technology (IT)</span></a>
    <a href="#contact" class="ind a-cyan"><div class="iic"><svg viewBox="0 0 24 24"><path d="m8 9-4 3 4 3M16 9l4 3-4 3M14 5l-4 14"/></svg></div><span>Software Companies</span></a>
    <a href="#contact" class="ind a-orange"><div class="iic"><svg viewBox="0 0 24 24"><path d="M3 21V9l6 4V9l6 4V4l6 4v13H3Z"/></svg></div><span>Manufacturing Industries</span></a>
    <a href="#contact" class="ind a-green"><div class="iic"><svg viewBox="0 0 24 24"><path d="M12 3v18M3 12h18"/><rect x="3" y="3" width="18" height="18" rx="3"/></svg></div><span>Healthcare Organizations</span></a>
    <a href="#contact" class="ind a-purple"><div class="iic"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></div><span>Educational Institutions</span></a>
    <a href="#contact" class="ind a-blue"><div class="iic"><svg viewBox="0 0 24 24"><path d="M3 21h18M4 21V10l8-6 8 6v11M9 21v-6h6v6"/></svg></div><span>Banking &amp; Financial Services</span></a>
    <a href="#contact" class="ind a-cyan"><div class="iic"><svg viewBox="0 0 24 24"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-8h6v8M7 11h.01M17 11h.01"/></svg></div><span>Real Estate Companies</span></a>
    <a href="#contact" class="ind a-orange"><div class="iic"><svg viewBox="0 0 24 24"><path d="M5 17h14l1-6-3-4H7L4 11l1 6Z"/><circle cx="7.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/></svg></div><span>Automobile Industry</span></a>
    <a href="#contact" class="ind a-green"><div class="iic"><svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6ZM3 6h18M16 10a4 4 0 0 1-8 0"/></svg></div><span>Retail Businesses</span></a>
    <a href="#contact" class="ind a-purple"><div class="iic"><svg viewBox="0 0 24 24"><path d="M3 20h18M4 20V8h16v12M8 8V5h8v3M9 12h6M9 16h6"/></svg></div><span>Hospitality Industry</span></a>
    <a href="#contact" class="ind a-blue"><div class="iic"><svg viewBox="0 0 24 24"><path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.9.7-2.2-.1-3a2.1 2.1 0 0 0-2.9 0Z"/><path d="M12 15 9 12a13 13 0 0 1 2-5.4C13.2 3.1 16.4 2 20 2c0 3.6-1.1 6.8-4.6 9A13 13 0 0 1 12 15Z"/></svg></div><span>Startups</span></a>
    <a href="#contact" class="ind a-cyan"><div class="iic"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V9l7-5 7 5v12M10 21v-6h4v6M8 12h.01M16 12h.01"/></svg></div><span>Government Organizations</span></a>
    <a href="#contact" class="ind a-orange"><div class="iic"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h4M7 12h4M7 16h4M15 8h2M15 12h2M15 16h2"/></svg></div><span>Corporate Offices</span></a>
    <a href="#contact" class="ind a-green"><div class="iic"><svg viewBox="0 0 24 24"><path d="M3 20h18M6 20V12M12 20V6M18 20v-5"/></svg></div><span>Small &amp; Medium Enterprises</span></a>
  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     07 · CORPORATE EVENTS WE ORGANIZE (18 chips)
     ═══════════════════════════════════════════════ -->
<section class="spec" id="event-types">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Our Expertise</span>
    <h2>Corporate Events <span>We Organize</span></h2>
    <p>Our experienced planners successfully organize a wide range of corporate events.</p>
  </div>

  <div class="chip-cloud">
    <a href="#contact" class="chip">Corporate Conferences</a>
    <a href="#contact" class="chip">Product Launch Events</a>
    <a href="#contact" class="chip">Annual Day Celebrations</a>
    <a href="#contact" class="chip">Business Meetings</a>
    <a href="#contact" class="chip">Dealer Meets</a>
    <a href="#contact" class="chip">Distributor Meets</a>
    <a href="#contact" class="chip">Award Functions</a>
    <a href="#contact" class="chip">Employee Engagement Events</a>
    <a href="#contact" class="chip">Team Building Programs</a>
    <a href="#contact" class="chip">Office Inaugurations</a>
    <a href="#contact" class="chip">Company Anniversary Celebrations</a>
    <a href="#contact" class="chip">Trade Shows</a>
    <a href="#contact" class="chip">Business Exhibitions</a>
    <a href="#contact" class="chip">Networking Events</a>
    <a href="#contact" class="chip">Corporate Parties</a>
    <a href="#contact" class="chip">Client Appreciation Events</a>
    <a href="#contact" class="chip">Sales Meets</a>
    <a href="#contact" class="chip">Leadership Summits</a>
  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     08 · OUR CORPORATE EVENT PLANNING PROCESS (7)
     ═══════════════════════════════════════════════ -->
<section class="sec sec--white" id="process">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">How It Works</span>
    <h2>Our <span>Corporate Event Planning Process</span></h2>
    <p>A structured seven-stage workflow from brief to post-event reporting.</p>
    <div class="divider"></div>
  </div>

  <div class="steps">
    <div class="step p1"><div class="num">1</div><h4>Initial Consultation</h4><p>We understand your business objectives, audience, and event expectations.</p></div>
    <div class="step p2"><div class="num">2</div><h4>Event Planning &amp; Strategy</h4><p>Our experts create a customized event plan, timeline, and budget.</p></div>
    <div class="step p3"><div class="num">3</div><h4>Venue &amp; Vendor Coordination</h4><p>We finalize the venue and coordinate trusted vendors for every service.</p></div>
    <div class="step p4"><div class="num">4</div><h4>Creative Design &amp; Branding</h4><p>Our team develops event themes, branding materials, stage concepts, and visual elements.</p></div>
    <div class="step p5"><div class="num">5</div><h4>Event Production</h4><p>We install lighting, sound systems, LED walls, stage setups, and technical equipment.</p></div>
    <div class="step p6"><div class="num">6</div><h4>Event Execution</h4><p>Our experienced coordinators manage every aspect of the event for smooth execution.</p></div>
    <div class="step p7"><div class="num">7</div><h4>Post-Event Support</h4><p>We complete event wrap-up, vendor coordination, and collect valuable feedback for future improvements.</p></div>
  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     09 · AREAS WE SERVE IN CHENNAI (20)
     ═══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="areas">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Service Coverage</span>
    <h2>Areas We <span>Serve in Chennai</span></h2>
    <p>Our corporate event management services are available across Chennai, including:</p>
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
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Guindy</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Ambattur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Chromepet</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Medavakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Pallikaranai</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Perungudi</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Nungambakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Mylapore</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Egmore</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Sholinganallur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Avadi</a>
     <a href="#contact" class="loc all"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/></svg>All Nearby Locations</a>
   </div>

   <aside class="map-card">
     <h4>Chennai &amp; Beyond</h4>
     <p>We cover every business district in Chennai — IT corridors, SIPCOT parks, convention centres and hotel ballrooms.</p>
     <div class="map-frame">
       <iframe src="https://www.google.com/maps?q=Chennai&output=embed" loading="lazy" title="Corporate event management service area Chennai"></iframe>
     </div>
     <a href="tel:+917897444744" class="btn btn-blue">Check My Location</a>
     <p class="map-note">✈️ We also organize corporate events across <strong>Tamil Nadu and other major cities in India</strong> based on client requirements.</p>
   </aside>
  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     10 · CORPORATE EVENT GALLERY
     ═══════════════════════════════════════════════ -->
<section class="sec sec--white" id="gallery">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Portfolio</span>
    <h2>Corporate <span>Event Gallery</span></h2>
    <p>Explore our portfolio of professionally organized corporate events, including conferences, product launches, exhibitions, annual day celebrations, team-building programs, award ceremonies, networking events, and business meetings conducted across Chennai.</p>
    <div class="divider"></div>
  </div>

  <div class="gal-filter">
    <button class="on" data-f="all">All</button>
    <button data-f="conference">Conferences</button>
    <button data-f="launch">Product Launches</button>
    <button data-f="exhibition">Exhibitions</button>
    <button data-f="annual">Annual Day</button>
    <button data-f="team">Team Building</button>
    <button data-f="award">Award Ceremonies</button>
    <button data-f="network">Networking &amp; Meetings</button>
  </div>

  <div class="gal-grid" id="galGrid">
    <figure class="gal-item" data-c="conference"><img src="events/corporate-events/best-corporate-event-organisers-in-chennai.jpg" alt="Corporate business conference management in Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Business Conference</strong><span>1,200 Delegates · Chennai</span></figcaption></figure>
    <figure class="gal-item" data-c="launch"><img src="events/corporate-events/corporate-event-management-companies-in-chennai.jpg" alt="Product launch event stage production Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Product Launch</strong><span>LED Wall &amp; Stage Production</span></figcaption></figure>
    <figure class="gal-item" data-c="exhibition"><img src="corporate-event-organisers-in-chennai.jpg" alt="Exhibition stall design Chennai trade show" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Exhibition Stall</strong><span>Trade Show Design</span></figcaption></figure>
    <figure class="gal-item" data-c="annual"><img src="events/corporate-events/corporate-event-planner-chennai.jpg" alt="Company annual day celebration Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Annual Day</strong><span>Entertainment &amp; Gala Dinner</span></figcaption></figure>
    <figure class="gal-item" data-c="team"><img src="events/corporate-events/corporate-event-management-company-in-chennai.jpg" alt="Corporate team building program Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Team Building</strong><span>Outbound Program · ECR</span></figcaption></figure>
    <figure class="gal-item" data-c="award"><img src="images/c6.jpg" alt="Corporate award ceremony Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Award Ceremony</strong><span>Employee Recognition</span></figcaption></figure>
    <figure class="gal-item" data-c="conference"><img src="images/c7.jpg" alt="Leadership summit registration desk Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Leadership Summit</strong><span>Registration Management</span></figcaption></figure>
    <figure class="gal-item" data-c="network"><img src="images/c8.jpg" alt="Corporate networking event Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Networking Event</strong><span>Client Appreciation Evening</span></figcaption></figure>
    <figure class="gal-item" data-c="launch"><img src="images/c9.jpg" alt="Press conference media event Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Press Conference</strong><span>Media Event Coordination</span></figcaption></figure>
    <figure class="gal-item" data-c="network"><img src="images/c10.jpg" alt="Dealer meet corporate event Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Dealer Meet</strong><span>Sales &amp; Distributor Program</span></figcaption></figure>
    <figure class="gal-item" data-c="team"><img src="images/c11.jpg" alt="Corporate family day celebration Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Family Day</strong><span>Employee Engagement</span></figcaption></figure>
    <figure class="gal-item" data-c="annual"><img src="images/c12.jpg" alt="Office inauguration event Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Office Inauguration</strong><span>Branding &amp; Ribbon Ceremony</span></figcaption></figure>
  </div>

  <div style="text-align:center;margin-top:40px">
    <a href="#contact" class="btn btn-blue">Request Full Corporate Portfolio</a>
  </div>
 </div>
</section>

<div class="lb" id="lightbox"><button class="x" id="lbX" aria-label="Close"><svg viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg></button><img id="lbImg" src="" alt=""></div>


<!-- ═══════════════════════════════════════════════
     11 · FAQs (all 20)
     ═══════════════════════════════════════════════ -->
<section class="sec sec--soft" id="faq">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Support</span>
    <h2>Frequently Asked <span>Questions (FAQs)</span></h2>
    <p>Everything you need to know before hiring a corporate event management company in Chennai.</p>
    <div class="divider"></div>
  </div>

  <div class="faq-cols">

   <!-- COLUMN 1 · Q1–Q10 -->
   <div class="faq-col">
    <div class="faq"><button class="faq-q"><span class="n">1</span>Why should I hire a Corporate Event Planner in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Hiring a professional Corporate Event Planner in Chennai ensures your event is planned and executed seamlessly. From venue selection and event branding to logistics and on-site management, every aspect is handled professionally.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">2</span>What services do your Corporate Event Management Companies in Chennai provide?<span class="pm"></span></button><div class="faq-a"><p>Our corporate event management services include conferences, seminars, product launches, annual day celebrations, award ceremonies, exhibitions, dealer meets, team-building activities, corporate parties, and complete event execution.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">3</span>Do you provide end-to-end Corporate Event Management in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. We offer complete corporate event management, including planning, venue booking, branding, stage setup, audiovisual solutions, catering, guest management, and post-event support.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">4</span>Can you organize corporate events for companies of all sizes?<span class="pm"></span></button><div class="faq-a"><p>Absolutely. We organize corporate events for startups, SMEs, multinational companies, educational institutions, government organizations, and large enterprises.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">5</span>What types of corporate events do you organize?<span class="pm"></span></button><div class="faq-a"><p>We organize conferences, business meetings, product launches, annual day celebrations, exhibitions, workshops, seminars, networking events, dealer meets, employee engagement programs, and corporate parties.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">6</span>Why choose your Corporate Event Management Company in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Our experienced planners, creative concepts, dedicated event coordinators, reliable vendor network, transparent pricing, and flawless execution make us one of the preferred corporate event management companies in Chennai.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">7</span>Do you customize corporate events based on business requirements?<span class="pm"></span></button><div class="faq-a"><p>Yes. Every event is customized according to your company objectives, audience, branding guidelines, budget, and preferred event format.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">8</span>Can you manage conferences and seminars?<span class="pm"></span></button><div class="faq-a"><p>Yes. We provide complete conference and seminar management, including venue selection, registration, stage setup, sound systems, LED screens, presentation support, and guest coordination.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">9</span>Do you organize product launch events?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our team plans and executes professional product launch events with branding, media coordination, stage production, promotional activities, and technical support.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">10</span>Do you provide employee engagement and team-building events?<span class="pm"></span></button><div class="faq-a"><p>Yes. We organize employee engagement programs, team-building activities, corporate outings, family day celebrations, sports events, and appreciation programs to improve workplace culture.</p></div></div>
   </div>

   <!-- COLUMN 2 · Q11–Q20 -->
   <div class="faq-col">
    <div class="faq"><button class="faq-q"><span class="n">11</span>Can you arrange corporate annual day celebrations?<span class="pm"></span></button><div class="faq-a"><p>Yes. We organize annual day celebrations, award ceremonies, entertainment programs, gala dinners, and employee recognition events for businesses across Chennai.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">12</span>Do you provide event branding and promotional materials?<span class="pm"></span></button><div class="faq-a"><p>Yes. We design and produce event branding materials, including stage backdrops, standees, banners, LED visuals, welcome displays, and corporate signage.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">13</span>Do you provide photography and videography services?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our corporate event packages include professional photography, videography, drone coverage, live streaming, and event highlight videos.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">14</span>Can your Corporate Event Organisers Chennai manage large-scale events?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our experienced event team can successfully manage corporate events ranging from small executive meetings to large conferences with thousands of attendees.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">15</span>How much does Corporate Event Management in Chennai cost?<span class="pm"></span></button><div class="faq-a"><p>The cost depends on the event type, venue, number of guests, event duration, branding requirements, audiovisual setup, catering, and additional services. We provide customized quotations based on your requirements.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">16</span>How early should I book your Corporate Event Planner in Chennai?<span class="pm"></span></button><div class="faq-a"><p>We recommend booking your event at least 4–8 weeks in advance to secure your preferred venue, vendors, and event schedule.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">17</span>Which industries do you serve?<span class="pm"></span></button><div class="faq-a"><p>We provide corporate event management services for IT companies, manufacturing industries, healthcare organizations, educational institutions, banking, retail, hospitality, real estate, startups, and many other sectors.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">18</span>Do you provide event management services outside Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. In addition to Chennai, we also organize corporate events across Tamil Nadu and other major cities in India based on client requirements.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">19</span>What makes you one of the Best Corporate Event Organisers in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Our commitment to creative planning, professional execution, customized event solutions, experienced coordinators, premium event production, and customer satisfaction makes us one of the best corporate event organisers in Chennai.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">20</span>How can I book your Corporate Event Management Company in Chennai?<span class="pm"></span></button><div class="faq-a"><p>You can contact us by phone, WhatsApp, email, or through our online enquiry form to schedule a free consultation. Our team will understand your requirements and provide a customized event plan and quotation.</p></div></div>
   </div>

  </div>
 </div>
</section>


<!-- ═══════════════════════════════════════════════
     12 · CONTACT CTA
     ═══════════════════════════════════════════════ -->
<section class="cta" id="contact">
 <div class="wrap">
  <span class="eyebrow">Get In Touch</span>
  <h2>Contact the Best <span>Corporate Event Management Company</span> in Chennai</h2>
  <p class="lead">Whether you're planning a business conference, product launch, employee engagement program, annual day celebration, seminar, exhibition, networking event, or corporate party, our experienced team is ready to deliver a professionally managed event from concept to completion.</p>

  <div class="act-grid">
    <a href="tel:+917897444744" class="act a-blue">
      <div class="ai"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg></div>
      <strong>📞 Call Us Today</strong><span>+91 7897444744</span>
    </a>
    <a href="https://wa.me/917897444744?text=Hi%2C%20I%20want%20a%20corporate%20event%20proposal%20for%20Chennai" target="_blank" rel="noopener" class="act a-green">
      <div class="ai"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.3A8.4 8.4 0 1 1 21 11.5Z"/></svg></div>
      <strong>💬 WhatsApp Us</strong><span>Instant reply within minutes</span>
    </a>
    <a href="#home" class="act a-cyan">
      <div class="ai"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></div>
      <strong>📅 Schedule Your Free Consultation</strong><span>Fill the enquiry form</span>
    </a>
  </div>

  <p class="cta-foot">Prefer email? Write to us at <a href="mailto:info@aahadecorevents.com">info@aahadecorevents.com</a> — we respond within 2 business hours.</p>
 </div>
</section>





<script>

/* ---------- Gallery filter ---------- */
document.querySelectorAll('.gal-filter button').forEach(function(b){
  b.addEventListener('click',function(){
    document.querySelectorAll('.gal-filter button').forEach(function(x){x.classList.remove('on')});
    b.classList.add('on');
    var f=b.dataset.f;
    document.querySelectorAll('.gal-item').forEach(function(it){
      it.classList.toggle('hide', f!=='all' && it.dataset.c!==f);
    });
  });
});

/* ---------- Lightbox ---------- */
(function(){
  var lb=document.getElementById('lightbox'), img=document.getElementById('lbImg'), x=document.getElementById('lbX');
  if(!lb) return;
  document.querySelectorAll('.gal-item img').forEach(function(i){
    i.addEventListener('click',function(){img.src=i.src;img.alt=i.alt;lb.classList.add('open');
      document.body.style.overflow='hidden';});
  });
  function close(){lb.classList.remove('open');document.body.style.overflow='';}
  if(x) x.addEventListener('click',close);
  lb.addEventListener('click',function(e){if(e.target===lb)close()});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});
})();

/* ---------- FAQ accordion ---------- */
document.querySelectorAll('.faq-q').forEach(function(q){
  q.addEventListener('click',function(){
    var item=q.parentElement, panel=q.nextElementSibling, open=item.classList.contains('open');
    document.querySelectorAll('.faq').forEach(function(x){
      x.classList.remove('open'); x.querySelector('.faq-a').style.maxHeight=null;
    });
    if(!open){item.classList.add('open');panel.style.maxHeight=panel.scrollHeight+'px';}
  });
});



/* ---------- Scroll reveal ---------- */
(function(){
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){if(e.isIntersecting){e.target.style.opacity=1;e.target.style.transform='none';io.unobserve(e.target)}});
  },{threshold:.12});
  document.querySelectorAll('.svc-card,.why-tile,.step,.act,.loc,.chip,.gal-item,.sol,.ind,.faq,.kpi div')
    .forEach(function(el,i){
      el.style.opacity=0;el.style.transform='translateY(20px)';
      el.style.transition='opacity .55s '+((i%8)*55)+'ms ease, transform .55s '+((i%8)*55)+'ms cubic-bezier(.2,.8,.2,1)';
      io.observe(el);
    });
})();
</script>



<script>
document.addEventListener("click", function (e) {
    const button = e.target.closest('a[href="#contact"]');

    if (button) {
        e.preventDefault();

        const message = "Hi, I’m interested in your corporate event planning services. I’d like to discuss my requirements.";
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