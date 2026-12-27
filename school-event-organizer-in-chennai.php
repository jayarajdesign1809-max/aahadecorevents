
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
<title>Best Annual Day Stage Decoration & Event Organizers in Chennai</title>
<meta name="description" content="Professional annual day stage decoration and event management in Chennai for schools and colleges. Theme backdrops, LED walls, sound, lighting and cultural coordination.">

<link rel="canonical" href="https://www.aahadecorevents.com/school-event-organizer-in-chennai.php">
<meta name="robots" content="index, follow">
<style>
/* ═══════════ TOKENS ═══════════ */
:root{
  --indigo:#4338CA; --indigo-dk:#3730A3; --navy:#0B1020;
  --gold:#D97706; --stage:#7C3AED; --teal:#0D9488; --rose:#E11D48; --green:#16A34A;
  --amber:#F59E0B; --wa:#25D366;
  --ink:#0F172A; --muted:#64748B; --line:#E4E6F0; --soft:#F6F7FB;
  --sh-sm:0 2px 6px rgba(15,23,42,.05);
  --sh-lg:0 20px 45px rgba(15,23,42,.10);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Poppins','Segoe UI',system-ui,sans-serif;background:#fff;color:var(--muted);
  -webkit-font-smoothing:antialiased}
img{max-width:100%;display:block}

/* ═══════════ SHARED ═══════════ */
.sec{padding:94px 24px}
.sec--soft{background:var(--soft)}
.sec--white{background:#fff}
.wrap{max-width:1220px;margin:0 auto}
.shead{text-align:center;max-width:830px;margin:0 auto 54px}
.shead.left{text-align:left;margin-inline:0}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:12.5px;font-weight:600;
  letter-spacing:.13em;text-transform:uppercase;color:var(--indigo);
  background:rgba(67,56,202,.09);padding:8px 18px;border-radius:8px;margin-bottom:18px}
.eyebrow::before{content:"";width:6px;height:6px;border-radius:2px;background:var(--indigo)}
.shead h2{font-size:clamp(27px,3.6vw,40px);line-height:1.22;font-weight:700;color:var(--ink);
  margin-bottom:16px;letter-spacing:-.45px}
.shead h2 span{color:var(--indigo)}
.shead p{font-size:15.8px;line-height:1.86}
.divider{width:70px;height:4px;border-radius:4px;margin:18px auto 0;
  background:linear-gradient(90deg,var(--indigo),var(--gold))}
.shead.left .divider{margin-inline:0}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:15px 30px;
  border-radius:11px;border:0;cursor:pointer;font-family:inherit;font-size:15px;font-weight:600;
  text-decoration:none;transition:transform .25s,box-shadow .25s,background .25s}
.btn svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2}
.btn-in{background:var(--indigo);color:#fff;box-shadow:0 10px 26px rgba(67,56,202,.34)}
.btn-in:hover{background:var(--indigo-dk);transform:translateY(-3px)}
.btn-ghost{background:rgba(67,56,202,.09);color:var(--indigo)}
.btn-ghost:hover{background:var(--indigo);color:#fff;transform:translateY(-3px)}
.a-in{--accent:var(--indigo)} .a-gold{--accent:var(--gold)} .a-stage{--accent:var(--stage)}
.a-teal{--accent:var(--teal)} .a-rose{--accent:var(--rose)} .a-green{--accent:var(--green)}

/* ═══════════ 01 · HERO ═══════════ */
.hero{position:relative;min-height:94vh;display:flex;align-items:center;padding:110px 24px 80px;
  background:url('images/annualday-banner.jpg') center/cover no-repeat;overflow:hidden}
.hero::before{content:"";position:absolute;inset:0;
  background:linear-gradient(105deg,rgba(11,16,32,.96) 0%,rgba(20,14,48,.82) 47%,rgba(67,56,202,.56) 100%)}
/* stage light rays */
.hero .rays{position:absolute;inset:0;opacity:.30;
  background:
    conic-gradient(from 200deg at 18% -10%, transparent 0deg, rgba(217,119,6,.42) 12deg, transparent 24deg),
    conic-gradient(from 165deg at 42% -12%, transparent 0deg, rgba(124,58,237,.40) 10deg, transparent 22deg),
    conic-gradient(from 140deg at 66% -10%, transparent 0deg, rgba(13,148,136,.34) 11deg, transparent 23deg);
  filter:blur(3px)}
.hero__inner{position:relative;z-index:2;max-width:1220px;margin:0 auto;width:100%;
  display:grid;grid-template-columns:1.08fr .92fr;gap:58px;align-items:center}
.hero-badge{display:inline-flex;align-items:center;gap:9px;background:rgba(255,255,255,.12);
  border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(8px);color:#fff;font-size:13px;
  font-weight:500;padding:9px 18px;border-radius:8px;margin-bottom:20px}
.hero-badge .stars{color:var(--amber);letter-spacing:1px}
.hero h1{font-size:clamp(30px,4vw,49px);line-height:1.18;font-weight:700;color:#fff;
  margin-bottom:18px;letter-spacing:-.55px}
.hero h1 .grad{background:linear-gradient(90deg,#A5B4FC,#FCD34D);
  -webkit-background-clip:text;background-clip:text;color:transparent}
.hero p.lead{font-size:15.8px;line-height:1.86;color:rgba(255,255,255,.86);max-width:605px;margin-bottom:14px}
.hero p.lead2{font-size:15px;line-height:1.86;color:rgba(255,255,255,.69);max-width:605px;margin-bottom:26px}
.usp{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:32px}
.usp span{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.09);
  border:1px solid rgba(255,255,255,.18);color:#fff;font-size:13.5px;font-weight:500;
  padding:10px 16px;border-radius:9px}
.usp svg{width:16px;height:16px;stroke:#FCD34D;stroke-width:2.6;fill:none}
.hero-btns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:34px}
.btn-glass{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.30);color:#fff;backdrop-filter:blur(8px)}
.btn-glass:hover{background:var(--wa);border-color:var(--wa);transform:translateY(-3px)}
.stats{display:flex;gap:32px;flex-wrap:wrap;padding-top:24px;border-top:1px solid rgba(255,255,255,.16)}
.stats div strong{display:block;font-size:26px;font-weight:700;color:#fff;line-height:1.2}
.stats div span{font-size:12.5px;color:rgba(255,255,255,.63)}

/* form */
.lead-form{background:#fff;border-radius:18px;padding:32px 30px 28px;
  box-shadow:0 30px 70px rgba(0,0,0,.36);position:relative;
  animation:floatIn .7s cubic-bezier(.2,.8,.2,1) both}
@keyframes floatIn{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}
.form-ribbon{position:absolute;top:-13px;right:24px;background:var(--gold);color:#fff;font-size:11.5px;
  font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:7px 15px;border-radius:7px;
  box-shadow:0 8px 18px rgba(217,119,6,.36)}
.lead-form h3{font-size:21px;font-weight:700;color:var(--ink);margin-bottom:6px}
.lead-form h3 em{font-style:normal;color:var(--indigo)}
.lead-form .sub{font-size:13.5px;line-height:1.6;margin-bottom:20px}
.fld{margin-bottom:13px}
.fld label{display:block;font-size:12.5px;font-weight:600;color:#475569;margin-bottom:6px}
.fld label i{color:#DC2626;font-style:normal}
.fld input,.fld select,.fld textarea{width:100%;height:48px;padding:0 14px;border:1px solid var(--line);
  border-radius:10px;background:var(--soft);font-family:inherit;font-size:14.5px;color:var(--ink);
  transition:border-color .25s,box-shadow .25s,background .25s}
.fld textarea{height:76px;padding:12px 14px;resize:vertical}
.fld select{appearance:none;cursor:pointer;padding-right:38px;background-repeat:no-repeat;
  background-position:right 14px center;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.4' stroke-linecap='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E")}
.fld input:focus,.fld select:focus,.fld textarea:focus{outline:0;background:#fff;border-color:var(--indigo);
  box-shadow:0 0 0 4px rgba(67,56,202,.12)}
.fld-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.btn-submit{width:100%;height:52px;margin-top:6px;border:0;border-radius:11px;cursor:pointer;
  background:linear-gradient(90deg,var(--indigo),#6366F1);color:#fff;font-family:inherit;
  font-size:15.5px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:10px;
  box-shadow:0 12px 26px rgba(67,56,202,.32);transition:transform .25s,filter .25s}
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
  .lead-form{max-width:540px;margin:0 auto}}
@media(max-width:640px){.hero{padding:88px 16px 60px}.hero-btns .btn{flex:1 1 100%}
  .stats{gap:18px}.stats div strong{font-size:21px}
  .lead-form{padding:26px 20px 24px}.fld-row{grid-template-columns:1fr}}

/* ═══════════ ABOUT ═══════════ */
.about{display:grid;grid-template-columns:1.04fr .96fr;gap:60px;align-items:center}
.about-copy p{font-size:15.4px;line-height:1.95;margin-bottom:18px}
.about-copy p strong{color:var(--ink);font-weight:600}
.kpi{display:grid;grid-template-columns:repeat(2,1fr);gap:15px;margin:26px 0 28px}
.kpi div{background:var(--soft);border:1px solid var(--line);border-radius:12px;padding:17px 18px;
  border-left:4px solid var(--accent)}
.kpi div strong{display:block;font-size:24px;font-weight:700;color:var(--ink);line-height:1.2}
.kpi div span{font-size:12.6px}
.kpi div:nth-child(1){--accent:var(--indigo)}.kpi div:nth-child(2){--accent:var(--gold)}
.kpi div:nth-child(3){--accent:var(--stage)}.kpi div:nth-child(4){--accent:var(--teal)}
.about-media{position:relative}
.am-1{width:100%;height:440px;object-fit:cover;border-radius:18px;box-shadow:var(--sh-lg)}
.am-2{position:absolute;left:-26px;bottom:-30px;width:205px;height:195px;object-fit:cover;
  border:7px solid #fff;border-radius:16px;box-shadow:0 18px 40px rgba(15,23,42,.20)}
.am-badge{position:absolute;right:-20px;top:28px;background:#fff;border-radius:14px;padding:16px 20px;
  box-shadow:0 14px 34px rgba(15,23,42,.14);display:flex;gap:12px;align-items:center}
.am-badge .ic{width:44px;height:44px;border-radius:12px;background:rgba(67,56,202,.11);
  display:grid;place-items:center;color:var(--indigo)}
.am-badge .ic svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8}
.am-badge strong{display:block;font-size:19px;color:var(--ink);line-height:1.2}
.am-badge span{font-size:12px}
@media(max-width:992px){.about{grid-template-columns:1fr;gap:58px}.am-2{width:150px;height:145px;left:-8px}}
@media(max-width:640px){.am-1{height:300px}.am-2{display:none}.kpi{grid-template-columns:1fr}}

/* ═══════════ CARDS ═══════════ */
.svc-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:26px}
.svc-grid.g3{grid-template-columns:repeat(3,1fr)}
.svc-card{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:32px 28px 28px;overflow:hidden;box-shadow:var(--sh-sm);
  transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s,border-color .35s}
.svc-card::before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:var(--accent);
  transform:scaleX(0);transform-origin:left;transition:transform .4s cubic-bezier(.2,.8,.2,1)}
.svc-card:hover{transform:translateY(-6px);box-shadow:var(--sh-lg);border-color:transparent}
.svc-card:hover::before{transform:scaleX(1)}
.svc-icon{width:58px;height:58px;border-radius:14px;display:grid;place-items:center;margin-bottom:20px;
  background:color-mix(in srgb,var(--accent) 12%,#fff);color:var(--accent);transition:.35s}
.svc-card:hover .svc-icon{background:var(--accent);color:#fff;transform:rotate(-6deg) scale(1.06)}
.svc-icon svg{width:27px;height:27px;stroke:currentColor;fill:none;stroke-width:1.7;
  stroke-linecap:round;stroke-linejoin:round}
.svc-card h3{font-size:19.5px;font-weight:650;color:var(--ink);margin-bottom:9px;line-height:1.35}
.svc-desc{font-size:14.4px;line-height:1.78;margin-bottom:8px}
.list-cap{font-size:12.7px;font-weight:600;color:var(--accent);text-transform:uppercase;
  letter-spacing:.07em;margin:16px 0 12px}
.svc-list{list-style:none;display:grid;gap:9px}
.svc-list.two{grid-template-columns:1fr 1fr;gap:9px 18px}
.svc-list li{position:relative;padding-left:25px;font-size:14.2px;line-height:1.5;color:#475569}
.svc-list li::before{content:"";position:absolute;left:0;top:3px;width:17px;height:17px;border-radius:5px;
  background:color-mix(in srgb,var(--accent) 15%,#fff)}
.svc-list li::after{content:"";position:absolute;left:5px;top:8px;width:6px;height:3.5px;
  border-left:2px solid var(--accent);border-bottom:2px solid var(--accent);transform:rotate(-45deg)}
.svc-link{display:inline-flex;align-items:center;gap:8px;margin-top:20px;font-size:14px;
  font-weight:600;color:var(--accent);text-decoration:none}
.svc-link svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;transition:transform .3s}
.svc-link:hover svg{transform:translateX(4px)}
@media(max-width:1024px){.svc-grid.g3{grid-template-columns:repeat(2,1fr)}}
@media(max-width:760px){.svc-grid,.svc-grid.g3{grid-template-columns:1fr;gap:18px}
  .svc-card{padding:28px 22px}.svc-list.two{grid-template-columns:1fr}}

/* ═══════════ TILES ═══════════ */
.why-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:18px}
.why-grid.g5{grid-template-columns:repeat(5,1fr)}
.why-tile{background:#fff;border:1px solid var(--line);border-radius:16px;padding:24px 15px;
  text-align:center;box-shadow:var(--sh-sm);transition:transform .3s,box-shadow .3s}
.why-tile:hover{transform:translateY(-5px);box-shadow:var(--sh-lg)}
.why-tile .wic{width:50px;height:50px;margin:0 auto 13px;border-radius:14px;display:grid;place-items:center;
  background:color-mix(in srgb,var(--accent) 13%,#fff);color:var(--accent);transition:.3s}
.why-tile:hover .wic{background:var(--accent);color:#fff;transform:scale(1.08)}
.why-tile .wic svg{width:23px;height:23px;stroke:currentColor;fill:none;stroke-width:1.8;
  stroke-linecap:round;stroke-linejoin:round}
.why-tile h4{font-size:13.6px;font-weight:600;color:var(--ink);line-height:1.45}
.closing{margin-top:38px;text-align:center;font-size:15.4px;line-height:1.86;max-width:860px;
  margin-inline:auto;background:var(--soft);border:1px dashed var(--line);border-radius:14px;padding:22px 26px}
.closing strong{color:var(--ink)}
@media(max-width:1150px){.why-grid,.why-grid.g5{grid-template-columns:repeat(4,1fr)}}
@media(max-width:820px){.why-grid,.why-grid.g5{grid-template-columns:repeat(3,1fr);gap:14px}}
@media(max-width:560px){.why-grid,.why-grid.g5{grid-template-columns:repeat(2,1fr);gap:12px}
  .why-tile{padding:20px 11px}.why-tile h4{font-size:12.8px}}

/* ═══════════ SPLIT ═══════════ */
.split{display:grid;grid-template-columns:.92fr 1.08fr;gap:54px;align-items:center}
.split.rev{grid-template-columns:1.08fr .92fr}
.split-img{position:relative}
.split-img img{width:100%;height:450px;object-fit:cover;border-radius:18px;box-shadow:var(--sh-lg)}
.split-tag{position:absolute;right:-18px;bottom:26px;background:#fff;border-radius:12px;padding:14px 18px;
  box-shadow:0 14px 34px rgba(15,23,42,.15);font-size:13.5px;font-weight:600;color:var(--ink)}
.split-tag em{font-style:normal;color:var(--accent)}
@media(max-width:992px){.split,.split.rev{grid-template-columns:1fr;gap:42px}.split-img img{height:330px}}

/* ═══════════ BANDS ═══════════ */
.band{position:relative;overflow:hidden;padding:92px 24px}
.band--purple{background:linear-gradient(120deg,#1E1035 0%,#4C1D95 52%,#7C3AED 100%)}
.band--navy{background:linear-gradient(120deg,#0B1020 0%,#312E81 52%,#4338CA 100%)}
.band::before{content:"";position:absolute;top:-120px;left:-100px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(245,158,11,.32),transparent 70%);filter:blur(10px)}
.band::after{content:"";position:absolute;bottom:-140px;right:-90px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,255,255,.16),transparent 70%);filter:blur(10px)}
.band .wrap{position:relative;z-index:2}
.band .eyebrow{background:rgba(255,255,255,.12);color:#DDD6FE}
.band .eyebrow::before{background:var(--amber)}
.band h2{color:#fff}.band h2 span{color:#FCD34D}
.band p{color:rgba(255,255,255,.79)}
.add-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px 20px}
.add-grid.c2{grid-template-columns:repeat(2,1fr)}
.add{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);border-radius:11px;padding:14px 15px;
  color:#F1F5F9;font-size:14px;font-weight:500;transition:.3s}
.add:hover{background:rgba(255,255,255,.16);border-color:rgba(252,211,77,.45);transform:translateX(4px)}
.add .tk{flex:none;width:22px;height:22px;border-radius:6px;background:rgba(252,211,77,.18);
  display:grid;place-items:center}
.add .tk svg{width:12px;height:12px;stroke:#FCD34D;fill:none;stroke-width:3.2}
.band-note{margin-top:34px;text-align:center;font-size:14.6px;line-height:1.8;color:rgba(255,255,255,.78);
  max-width:820px;margin-inline:auto;font-style:italic}
@media(max-width:1000px){.add-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:760px){.add-grid,.add-grid.c2{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.add-grid,.add-grid.c2{grid-template-columns:1fr}.band{padding:70px 16px}}

/* ═══════════ THEME CARDS ═══════════ */
.theme-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.thm{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:30px 26px;box-shadow:var(--sh-sm);overflow:hidden;transition:transform .35s,box-shadow .35s}
.thm:hover{transform:translateY(-6px);box-shadow:var(--sh-lg)}
.thm::after{content:"";position:absolute;right:-40px;top:-40px;width:130px;height:130px;border-radius:50%;
  background:color-mix(in srgb,var(--accent) 9%,#fff);transition:transform .5s}
.thm:hover::after{transform:scale(1.5)}
.thm .ti{position:relative;z-index:2;width:54px;height:54px;border-radius:15px;display:grid;place-items:center;
  background:color-mix(in srgb,var(--accent) 13%,#fff);color:var(--accent);margin-bottom:16px;transition:.3s}
.thm:hover .ti{background:var(--accent);color:#fff}
.thm .ti svg{width:25px;height:25px;stroke:currentColor;fill:none;stroke-width:1.8}
.thm h3{position:relative;z-index:2;font-size:18.5px;font-weight:650;color:var(--ink);margin-bottom:9px}
.thm p{position:relative;z-index:2;font-size:14.3px;line-height:1.75}
@media(max-width:960px){.theme-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.theme-grid{grid-template-columns:1fr;gap:18px}}

/* ═══════════ TRUST ═══════════ */
.trust{display:grid;grid-template-columns:1.05fr .95fr;gap:52px;align-items:center}
.check2{display:grid;grid-template-columns:1fr 1fr;gap:12px 20px;margin-top:22px}
.chk{display:flex;align-items:flex-start;gap:11px;font-size:14.2px;line-height:1.5;color:#334155;font-weight:500}
.chk .b{flex:none;width:22px;height:22px;border-radius:6px;background:rgba(67,56,202,.11);
  display:grid;place-items:center;margin-top:1px}
.chk .b svg{width:12px;height:12px;stroke:var(--indigo);fill:none;stroke-width:3.2}
.trust-img img{width:100%;height:440px;object-fit:cover;border-radius:18px;box-shadow:var(--sh-lg)}
@media(max-width:992px){.trust{grid-template-columns:1fr;gap:38px}.trust-img img{height:320px}}
@media(max-width:560px){.check2{grid-template-columns:1fr}}

/* ═══════════ PROCESS ═══════════ */
.steps{position:relative;display:grid;grid-template-columns:repeat(3,1fr);gap:30px 34px;margin-top:56px}
.steps::before{content:"";position:absolute;left:8%;right:8%;top:46px;height:2px;
  background:repeating-linear-gradient(90deg,#CBD5E1 0 10px,transparent 10px 20px)}
.step{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:44px 24px 26px;text-align:center;box-shadow:var(--sh-sm);transition:transform .3s,box-shadow .3s}
.step:hover{transform:translateY(-6px);box-shadow:var(--sh-lg)}
.step .num{position:absolute;top:-26px;left:50%;transform:translateX(-50%);width:56px;height:56px;
  border-radius:16px;display:grid;place-items:center;font-size:17px;font-weight:700;color:#fff;
  border:5px solid var(--soft);background:var(--accent);
  box-shadow:0 8px 20px color-mix(in srgb,var(--accent) 42%,transparent)}
.step h4{font-size:17.3px;font-weight:650;color:var(--ink);margin-bottom:8px}
.step p{font-size:14.1px;line-height:1.72}
.a1{--accent:#4338CA}.a2{--accent:#6366F1}.a3{--accent:#0D9488}
.a4{--accent:#7C3AED}.a5{--accent:#D97706}.a6{--accent:#16A34A}
@media(max-width:960px){.steps{grid-template-columns:repeat(2,1fr)}.steps::before{display:none}}
@media(max-width:560px){.steps{grid-template-columns:1fr;gap:44px}}

/* ═══════════ AREAS ═══════════ */
.areas{display:grid;grid-template-columns:1.25fr .75fr;gap:46px;align-items:start}
.loc-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:11px}
.loc{display:flex;align-items:center;gap:9px;background:var(--soft);border:1px solid var(--line);
  border-radius:10px;padding:12px 13px;font-size:13.8px;font-weight:500;color:#334155;
  text-decoration:none;transition:.28s}
.loc svg{width:15px;height:15px;stroke:var(--indigo);fill:none;stroke-width:2;flex:none;transition:.28s}
.loc:hover{background:var(--indigo);border-color:var(--indigo);color:#fff;transform:translateY(-3px)}
.loc:hover svg{stroke:#fff}
.loc.all{background:rgba(67,56,202,.09);border-color:rgba(67,56,202,.26);color:var(--indigo);font-weight:600}
.map-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:26px;
  box-shadow:var(--sh-sm);position:sticky;top:24px}
.map-card h4{font-size:18px;color:var(--ink);margin-bottom:8px;font-weight:650}
.map-card p{font-size:14px;line-height:1.72;margin-bottom:18px}
.map-frame{border-radius:12px;overflow:hidden;height:205px;background:#E4E6F0;margin-bottom:18px}
.map-frame iframe{width:100%;height:100%;border:0;display:block}
.map-card .btn{width:100%;padding:14px}
@media(max-width:992px){.areas{grid-template-columns:1fr;gap:34px}.map-card{position:static}
  .loc-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px){.loc-grid{grid-template-columns:repeat(2,1fr);gap:9px}.loc{font-size:12.8px;padding:11px 11px}}

/* ═══════════ GALLERY ═══════════ */
.gal-filter{display:flex;flex-wrap:wrap;justify-content:center;gap:9px;margin-bottom:32px}
.gal-filter button{border:1px solid var(--line);background:#fff;color:#475569;font-family:inherit;
  font-size:13.3px;font-weight:600;cursor:pointer;padding:10px 18px;border-radius:9px;transition:.28s}
.gal-filter button:hover{border-color:var(--indigo);color:var(--indigo)}
.gal-filter button.on{background:var(--indigo);border-color:var(--indigo);color:#fff;
  box-shadow:0 8px 18px rgba(67,56,202,.26)}
.gal-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:15px}
.gal-item{position:relative;border-radius:16px;overflow:hidden;cursor:pointer;aspect-ratio:4/3;background:#E4E6F0}
.gal-item:nth-child(1),.gal-item:nth-child(8){grid-column:span 2;aspect-ratio:8/3}
.gal-item img{width:100%;height:100%;object-fit:cover;transition:transform .6s cubic-bezier(.2,.8,.2,1)}
.gal-item:hover img{transform:scale(1.08)}
.gal-item .ov{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;
  padding:18px;color:#fff;opacity:0;transition:opacity .35s;
  background:linear-gradient(to top,rgba(11,16,32,.90),rgba(11,16,32,.10) 62%,transparent)}
.gal-item:hover .ov{opacity:1}
.ov strong{font-size:15px;font-weight:600;display:block}
.ov span{font-size:12.4px;color:rgba(255,255,255,.77)}
.ov .zoom{position:absolute;top:15px;right:15px;width:34px;height:34px;border-radius:9px;
  background:rgba(255,255,255,.20);backdrop-filter:blur(6px);display:grid;place-items:center}
.ov .zoom svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2}
.gal-item.hide{display:none}
.lb{position:fixed;inset:0;z-index:1200;background:rgba(4,6,18,.94);display:none;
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

/* ═══════════ REVIEWS ═══════════ */
.rev-score{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid var(--line);
  border-radius:16px;padding:16px 24px;width:max-content;margin:0 auto 42px;box-shadow:var(--sh-sm)}
.rev-score .big{font-size:34px;font-weight:700;color:var(--ink);line-height:1}
.rev-score .st{color:var(--amber);font-size:15px;letter-spacing:2px}
.rev-score small{display:block;font-size:12.5px;color:var(--muted);margin-top:3px}
.rev-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.rev{position:relative;background:#fff;border:1px solid var(--line);border-radius:18px;
  padding:30px 26px 26px;box-shadow:var(--sh-sm);transition:transform .3s,box-shadow .3s}
.rev:hover{transform:translateY(-6px);box-shadow:var(--sh-lg)}
.rev .quote{position:absolute;top:18px;right:24px;font-size:58px;line-height:1;
  color:rgba(67,56,202,.10);font-family:Georgia,serif}
.rev .stars{color:var(--amber);font-size:14.5px;letter-spacing:2px;margin-bottom:13px}
.rev h4{font-size:16.5px;font-weight:650;color:var(--ink);margin-bottom:11px;line-height:1.45}
.rev p{font-size:14.3px;line-height:1.82;margin-bottom:18px}
.rev .who{display:flex;align-items:center;gap:12px;padding-top:15px;border-top:1px solid var(--line)}
.rev .av{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;
  font-size:14px;font-weight:700;color:#fff;background:var(--accent);flex:none}
.rev .who strong{display:block;font-size:14.2px;color:var(--ink);font-weight:600}
.rev .who span{font-size:12.3px}
.rev .verified{margin-left:auto;display:inline-flex;align-items:center;gap:5px;font-size:11.5px;
  font-weight:600;color:var(--green);background:rgba(22,163,74,.10);padding:5px 10px;border-radius:999px}
.rev .verified svg{width:12px;height:12px;stroke:var(--green);fill:none;stroke-width:3}
@media(max-width:1000px){.rev-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.rev-grid{grid-template-columns:1fr;gap:16px}}

/* ═══════════ FAQ ═══════════ */
.faq-cols{display:grid;grid-template-columns:1fr 1fr;gap:18px 26px;align-items:start}
.faq-col{display:grid;gap:16px;align-content:start}
.faq{background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden;transition:.3s}
.faq.open{border-color:rgba(67,56,202,.40);box-shadow:0 12px 30px rgba(67,56,202,.10)}
.faq-q{width:100%;display:flex;align-items:flex-start;gap:13px;text-align:left;background:none;border:0;
  cursor:pointer;font-family:inherit;padding:18px 19px;font-size:14.8px;font-weight:600;
  color:var(--ink);line-height:1.5}
.faq-q .n{flex:none;width:26px;height:26px;border-radius:7px;display:grid;place-items:center;
  font-size:11.5px;font-weight:700;color:var(--indigo);background:rgba(67,56,202,.11);margin-top:1px}
.faq-q .pm{margin-left:auto;flex:none;width:22px;height:22px;position:relative;margin-top:2px}
.faq-q .pm::before,.faq-q .pm::after{content:"";position:absolute;left:50%;top:50%;background:var(--indigo);
  border-radius:2px;transform:translate(-50%,-50%);transition:.3s}
.faq-q .pm::before{width:13px;height:2px}
.faq-q .pm::after{width:2px;height:13px}
.faq.open .faq-q .pm::after{transform:translate(-50%,-50%) rotate(90deg);opacity:0}
.faq-a{max-height:0;overflow:hidden;transition:max-height .38s cubic-bezier(.2,.8,.2,1)}
.faq-a p{padding:0 19px 19px 58px;font-size:14.2px;line-height:1.8}
@media(max-width:900px){.faq-cols{grid-template-columns:1fr}}
@media(max-width:560px){.faq-q{font-size:14px;padding:15px 14px}.faq-a p{padding:0 14px 16px 14px}}

/* ═══════════ CTA ═══════════ */
.cta{position:relative;overflow:hidden;padding:96px 24px;
  background:linear-gradient(120deg,#0B1020 0%,#3730A3 52%,#4338CA 100%)}
.cta::before{content:"";position:absolute;top:-130px;right:-110px;width:420px;height:420px;border-radius:50%;
  background:radial-gradient(circle,rgba(245,158,11,.36),transparent 70%);filter:blur(12px)}
.cta::after{content:"";position:absolute;bottom:-150px;left:-120px;width:400px;height:400px;border-radius:50%;
  background:radial-gradient(circle,rgba(124,58,237,.34),transparent 70%);filter:blur(12px)}
.cta .wrap{position:relative;z-index:2;text-align:center}
.cta .eyebrow{background:rgba(255,255,255,.16);color:#fff}
.cta .eyebrow::before{background:#FCD34D}
.cta h2{font-size:clamp(26px,3.7vw,41px);font-weight:700;color:#fff;line-height:1.2;margin-bottom:16px}
.cta h2 span{color:#FCD34D}
.cta .lead{font-size:16.1px;line-height:1.86;color:rgba(255,255,255,.90);max-width:840px;margin:0 auto 14px}
.cta .lead2{font-size:15.2px;line-height:1.86;color:rgba(255,255,255,.77);max-width:840px;margin:0 auto 26px}
.cta .book{font-size:19px;font-weight:700;color:#fff;margin-bottom:32px}
.act-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:980px;margin:0 auto}
.act{background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.23);border-radius:18px;
  padding:30px 22px;text-decoration:none;display:block;backdrop-filter:blur(10px);transition:.3s}
.act:hover{background:#fff;transform:translateY(-6px);border-color:#fff}
.act .ai{width:56px;height:56px;margin:0 auto 16px;border-radius:16px;display:grid;place-items:center;
  background:rgba(255,255,255,.19);color:#fff;transition:.3s}
.act:hover .ai{background:var(--accent);color:#fff}
.act .ai svg{width:26px;height:26px;stroke:currentColor;fill:none;stroke-width:1.9;
  stroke-linecap:round;stroke-linejoin:round}
.act strong{display:block;font-size:16.5px;color:#fff;margin-bottom:6px;transition:.3s}
.act span{font-size:13.4px;color:rgba(255,255,255,.79);transition:.3s}
.act:hover strong{color:var(--ink)}.act:hover span{color:var(--muted)}
.cta-foot{margin-top:36px;font-size:17.5px;font-weight:600;color:#FCD34D}
@media(max-width:760px){.act-grid{grid-template-columns:1fr;gap:14px}.cta{padding:72px 18px}}


</style>
</head>
<body>

<!-- ═══════════ 01 · HERO + FORM ═══════════ -->
<section class="hero" id="home">
 <div class="rays"></div>
 <div class="hero__inner">

  <div class="hero-copy">
    <span class="hero-badge"><span class="stars">★★★★★</span> Trusted by 250+ Schools &amp; Colleges in Chennai</span>

    <h1>Annual Day Stage Decoration Chennai — <span class="grad">Best Annual Day Event Organizers in Chennai</span></h1>

    <p class="lead">Make your school or college annual day celebration truly unforgettable with our professional Annual Day Stage Decoration Chennai and complete event management services. We specialize in planning, designing, and executing memorable annual day functions for schools, colleges, educational institutions, universities, and academies across Chennai.</p>

    <p class="lead2">As one of the Best Annual Day Event Organizers in Chennai, we provide end-to-end event management solutions — creative stage decoration, theme-based backdrops, professional lighting, sound systems, LED walls, cultural event coordination, photography, videography, and complete on-site event management.</p>

    <div class="usp">
      <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> 🎓 Free Consultation</span>
      <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> Customized Event Packages</span>
      <span><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg> End-to-End Annual Day Event Management</span>
    </div>

    <div class="hero-btns">
      <a href="tel:+917897444744" class="btn btn-in">
        <svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.5 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
        Call Us Today
      </a>

      <a href="https://wa.me/917897444744?text=Hi%2C%20we%20need%20annual%20day%20event%20management%20in%20Chennai" target="_blank" rel="noopener" class="btn btn-glass">
        <svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.3A8.4 8.4 0 1 1 21 11.5Z"/></svg>
        WhatsApp for a Free Quote
      </a>
    </div>

    <div class="stats">
      <div><strong>900+</strong><span>Annual Days Executed</span></div>
      <div><strong>250+</strong><span>Institutions Served</span></div>
      <div><strong>25</strong><span>Areas Covered</span></div>
      <div><strong>4.9★</strong><span>Institution Rating</span></div>
    </div>
  </div>


  <!-- ================= FORM ================= -->
  <div class="lead-form">
    <span class="form-ribbon">🎓 Free Consultation</span>

    <form action="mail.php" method="post" id="enqForm">

      <h3>Get Your <em>Annual Day Proposal</em></h3>

      <p class="sub">
        Share your requirement — a dedicated event coordinator will call back within 30 minutes.
      </p>


      <!-- Contact Person -->
      <div class="fld-row">

        <div class="fld">
          <label for="name">Contact Person <i>*</i></label>
          <input
            type="text"
            id="name"
            name="name"
            placeholder="Your name"
            required>
        </div>

        <!-- Institution -->
        <div class="fld">
          <label for="inst">Institution Name <i>*</i></label>
          <input
            type="text"
            id="inst"
            name="institution"
            placeholder="School / College"
            required>
        </div>

      </div>


      <!-- Phone + Email -->
      <div class="fld-row">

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

        <div class="fld">
          <label for="email">Official Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="name@school.edu.in">
        </div>

      </div>


      <!-- Event Type -->
      <div class="fld">

        <label for="etype">Event Type <i>*</i></label>

        <select id="etype" name="event" required>

          <option value="">Select event type</option>

          <option>School Annual Day</option>

          <option>College Annual Day / Annual Function</option>

          <option>Cultural Festival</option>

          <option>Graduation / Convocation Ceremony</option>

          <option>Award Ceremony / Prize Distribution</option>

          <option>Freshers' / Farewell Function</option>

          <option>Kindergarten Annual Day</option>

          <option>Stage Decoration Only</option>

          <option>Sound, Lighting &amp; LED Wall Only</option>

        </select>

      </div>


      <!-- Date + Audience -->
      <div class="fld-row">

        <div class="fld">

          <label for="date">Event Date</label>

          <input
            type="date"
            id="date"
            name="date">

        </div>


        <div class="fld">

          <label for="pax">Expected Audience</label>

          <select id="pax" name="audience">

            <option value="">Select</option>

            <option>Below 300</option>

            <option>300 – 800</option>

            <option>800 – 1500</option>

            <option>1500 – 3000</option>

            <option>3000 +</option>

          </select>

        </div>

      </div>


      <!-- Requirement -->
      <div class="fld">

        <label for="msg">Requirement (Optional)</label>

        <textarea
          id="msg"
          name="message"
          placeholder="Venue (auditorium / ground), theme idea, LED size, stage dimensions…"></textarea>

      </div>


      <!-- Page Name -->
      <input
        type="hidden"
        name="page"
        value="Annual Day Event Organizers in Chennai">


      <!-- Google reCAPTCHA Token -->
      <input
        type="hidden"
        name="recaptcha_token"
        id="recaptcha_token_contact">


      <!-- Submit -->
      <button type="submit" class="btn-submit">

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

        Institution details are 100% confidential

      </div>

    </form>


    <!-- SUCCESS MESSAGE -->
    <div class="form-ok" id="formOk">

      <div class="tick">

        <svg viewBox="0 0 24 24">
          <path d="M20 6 9 17l-5-5"/>
        </svg>

      </div>

      <h4>Thank You! 🎓</h4>

      <p>
        Your enquiry has been received. Our annual day event manager will contact you shortly with concepts and a quotation.
      </p>

    </div>

  </div>

 </div>
</section>


<!-- ========================= RECAPTCHA ========================= -->

<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>

<script>

document.getElementById('enqForm').addEventListener('submit', function(e) {

    e.preventDefault();

    var form = this;

    /* Basic browser validation */
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    grecaptcha.ready(function() {

        grecaptcha.execute(
            '6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st',
            {action: 'submit'}
        ).then(function(token) {

            document.getElementById('recaptcha_token_contact').value = token;

            form.submit();

        });

    });

});

</script>


<!-- ═══════════ 02 · PROFESSIONAL ANNUAL DAY EVENT MANAGEMENT ═══════════ -->
<section class="sec sec--white" id="about">
 <div class="wrap about">

  <div class="about-copy">
    <div class="shead left" style="margin-bottom:22px">
      <span class="eyebrow">About Us</span>
      <h2>Professional <span>Annual Day Event Management</span> Chennai</h2>
      <div class="divider"></div>
    </div>

    <p>Annual Day is one of the most anticipated celebrations in every educational institution. It is a special occasion where <strong>students showcase their talents</strong>, achievements are recognized, and teachers, parents, and guests come together to celebrate another successful academic year.</p>

    <p>As a trusted provider of Annual Day Event Management Chennai, we understand the importance of creating a well-organized, engaging, and memorable event. Our team carefully plans every aspect of your celebration—from the initial concept and stage design to technical arrangements and live event coordination—ensuring a <strong>seamless experience</strong> for everyone involved.</p>

    <p>Whether you are organizing a <strong>small school function or a large college annual day celebration</strong>, we deliver creative event solutions tailored to your institution's theme, audience, and budget.</p>

    <div class="kpi">
      <div><strong>900+</strong><span>Annual Days Delivered</span></div>
      <div><strong>250+</strong><span>Schools &amp; Colleges</span></div>
      <div><strong>3000+</strong><span>Max Audience Handled</span></div>
      <div><strong>100%</strong><span>On-Time Execution</span></div>
    </div>

    <div class="hero-btns" style="margin-bottom:0">
      <a href="#contact" class="btn btn-in">Schedule Free Consultation</a>
      <a href="#services" class="btn btn-ghost">View Our Services</a>
    </div>
  </div>

  <div class="about-media">
    <img class="am-1" src="images/ad-about-1.jpg" alt="Professional annual day event management Chennai — school stage with LED wall">
    <img class="am-2" src="images/ad-about-2.jpg" alt="Students performing on decorated annual day stage Chennai">
    <div class="am-badge">
      <div class="ic"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg></div>
      <div><strong>250+</strong><span>Institutions Served</span></div>
    </div>
  </div>

 </div>
</section>


<!-- ═══════════ 03 · OUR ANNUAL DAY EVENT MANAGEMENT SERVICES (4) ═══════════ -->
<section class="sec sec--soft" id="services">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">What We Do</span>
    <h2>Our <span>Annual Day Event Management Services</span></h2>
    <p>We provide complete event planning and management services designed specifically for educational institutions.</p>
    <div class="divider"></div>
  </div>

  <div class="svc-grid">

   <!-- School → INDIGO -->
   <article class="svc-card a-in">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V10l7-5 7 5v11M9 21v-6h6v6M9.5 12h.01M14.5 12h.01"/></svg></div>
     <h3>School Annual Day Event Management</h3>
     <p class="svc-desc">Our experienced event planners organize memorable annual day celebrations for schools of all sizes. We focus on creating engaging events that encourage student participation while ensuring smooth coordination throughout the program.</p>
     <p class="list-cap">Our school event services include</p>
     <ul class="svc-list two">
       <li>Annual Day Planning</li>
       <li>Theme Development</li>
       <li>Stage Decoration</li>
       <li>Student Performance Coordination</li>
       <li>Prize Distribution Setup</li>
       <li>Chief Guest Management</li>
       <li>Parent Seating Arrangement</li>
       <li>Photography &amp; Videography</li>
       <li>Sound &amp; Lighting</li>
       <li>Complete Event Coordination</li>
     </ul>
     <a href="#contact" class="svc-link">Plan School Annual Day <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- College → STAGE PURPLE -->
   <article class="svc-card a-stage">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5M22 10v6"/></svg></div>
     <h3>College Annual Day Event Management</h3>
     <p class="svc-desc">We organize professional annual day events for colleges and universities, combining creativity with technical excellence to create impactful celebrations.</p>
     <p class="list-cap">Our college event services include</p>
     <ul class="svc-list two">
       <li>Annual Function Planning</li>
       <li>Cultural Fest Management</li>
       <li>Graduation Celebration Setup</li>
       <li>Convocation Support</li>
       <li>Award Ceremony Management</li>
       <li>Celebrity Guest Coordination</li>
       <li>Live Performances</li>
       <li>Event Branding</li>
       <li>LED Wall Setup</li>
       <li>Technical Event Support</li>
     </ul>
     <a href="#contact" class="svc-link">Plan College Event <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- Stage Decoration → GOLD -->
   <article class="svc-card a-gold">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M3 20h18M5 20V9h14v11M4 9l8-6 8 6M9 20v-6h6v6"/></svg></div>
     <h3>Annual Day Stage Decoration Chennai</h3>
     <p class="svc-desc">A beautifully designed stage creates the perfect atmosphere for every annual day celebration. Our creative decorators design customized stages that match your institution's theme and event objectives.</p>
     <p class="list-cap">Our stage decoration services include</p>
     <ul class="svc-list two">
       <li>Theme-Based Stage Design</li>
       <li>Floral Stage Decoration</li>
       <li>Premium Stage Backdrops</li>
       <li>LED Stage Setup</li>
       <li>Podium Decoration</li>
       <li>Welcome Banner Design</li>
       <li>Award Ceremony Stage</li>
       <li>Dance Performance Stage</li>
       <li>Cultural Program Stage</li>
       <li>Customized Branding Elements</li>
     </ul>
     <a href="#stage" class="svc-link">See Stage Designs <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- School Function Decoration → ROSE -->
   <article class="svc-card a-rose">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M4 20V10a8 8 0 0 1 16 0v10"/><path d="M4 20h16M9 20v-5a3 3 0 0 1 6 0v5"/></svg></div>
     <h3>School Function Decoration Services Chennai</h3>
     <p class="svc-desc">Enhance your school campus with attractive decorations that create a festive and welcoming environment for students, parents, teachers, and guests.</p>
     <p class="list-cap">Our decoration services include</p>
     <ul class="svc-list two">
       <li>Entrance Decoration</li>
       <li>Balloon Decoration</li>
       <li>Welcome Arch</li>
       <li>Campus Decoration</li>
       <li>Floral Arrangements</li>
       <li>Rangoli Designs</li>
       <li>Selfie Booth Setup</li>
       <li>Award Area Decoration</li>
       <li>Guest Reception Area</li>
       <li>Direction Signage</li>
     </ul>
     <a href="#campus" class="svc-link">See Campus Decor <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

  </div>
 </div>
</section>


<!-- ═══════════ 04 · WHY CHOOSE OUR ANNUAL DAY EVENT ORGANIZERS (12) ═══════════ -->
<section class="sec sec--white" id="why-us">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Why Us</span>
    <h2>Why Choose Our <span>Annual Day Event Organizers</span> in Chennai?</h2>
    <p>A successful annual day celebration requires creativity, careful planning, and flawless execution. Our experienced event management team is committed to delivering exceptional events that leave lasting memories for students, parents, staff, and guests.</p>
    <div class="divider"></div>
  </div>

  <h3 style="text-align:center;font-size:19px;color:var(--ink);font-weight:650;margin-bottom:28px">What Makes Us Different?</h3>

  <div class="why-grid">
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/></svg></div><h4>Experienced Annual Day Event Planners</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 20h18M5 20V9h14v11M4 9l8-6 8 6"/></svg></div><h4>Creative Stage Decoration Concepts</h4></div>
    <div class="why-tile a-stage"><div class="wic"><svg viewBox="0 0 24 24"><path d="M9 11l3 3 8-8"/><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/></svg></div><h4>Complete Event Management Services</h4></div>
    <div class="why-tile a-rose"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div><h4>Customized Event Themes</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 11a9 9 0 0 1 18 0v5a3 3 0 0 1-3 3h-2v-7h5M3 12h5v7H6a3 3 0 0 1-3-3Z"/></svg></div><h4>Professional Audio &amp; Lighting Solutions</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="m12 3 2.4 5.3 5.6.6-4.2 3.9 1.2 5.7L12 15.8 6.9 18.5l1.2-5.7L4 8.9l5.6-.6Z"/></svg></div><h4>Premium Stage Design</h4></div>
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1ZM9 7V5h6v2"/></svg></div><h4>Dedicated Event Coordinators</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><h4>Affordable Event Packages</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/></svg></div><h4>Reliable Vendor Network</h4></div>
    <div class="why-tile a-stage"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><h4>On-Time Event Execution</h4></div>
    <div class="why-tile a-rose"><div class="wic"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4M7 9l3 2-3 2M13 12h4"/></svg></div><h4>Modern Event Equipment</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 2 4 6v6c0 5 3.4 9.4 8 10 4.6-.6 8-5 8-10V6Z"/><path d="m9 12 2 2 4-4"/></svg></div><h4>100% Customer Satisfaction</h4></div>
  </div>

  <p class="closing">Whether you're planning a <strong>school annual day, college cultural festival, annual function, graduation celebration, or educational event</strong>, our team delivers professional event management services that ensure every celebration is successful, engaging, and memorable.</p>
 </div>
</section>


<!-- ═══════════ 05 · ANNUAL DAY STAGE DECORATION (detail) ═══════════ -->
<section class="sec sec--soft a-gold" id="stage">
 <div class="wrap split">

  <div class="split-img">
    <img src="images/ad-stage.jpg" alt="Annual day stage decoration Chennai — theme backdrop with LED wall and lighting">
    <div class="split-tag">🎭 <em>Custom</em> Stage Designs</div>
  </div>

  <div>
    <div class="shead left" style="margin-bottom:18px">
      <span class="eyebrow" style="color:var(--gold);background:rgba(217,119,6,.11)">Stage Design</span>
      <h2>Annual Day <span style="color:var(--gold)">Stage Decoration</span> Chennai</h2>
      <div class="divider" style="background:linear-gradient(90deg,var(--gold),var(--stage))"></div>
    </div>
    <p style="font-size:15.3px;line-height:1.9;margin-bottom:14px">A well-designed stage is the highlight of every annual day celebration. Our Annual Day Stage Decoration Chennai services are designed to create a <strong style="color:var(--ink)">visually stunning platform</strong> that enhances student performances and leaves a lasting impression on parents, teachers, and guests.</p>
    <p style="font-size:15.3px;line-height:1.9">We create customized stage designs based on your school's or college's theme, event objectives, and venue size. From elegant floral decorations to modern LED stage setups, our team ensures every detail is professionally executed.</p>

    <p class="list-cap" style="color:var(--gold)">Our stage decoration services include</p>
    <ul class="svc-list two" style="--accent:var(--gold)">
      <li>Theme-Based Stage Design</li>
      <li>Premium Stage Backdrops</li>
      <li>LED Wall Setup</li>
      <li>Floral Stage Decoration</li>
      <li>Podium Decoration</li>
      <li>Welcome Stage Setup</li>
      <li>Award Ceremony Stage</li>
      <li>Dance Performance Stage</li>
      <li>Cultural Program Stage</li>
      <li>Customized Branding &amp; School Logo Display</li>
    </ul>

    <div style="margin-top:26px">
      <a href="#contact" class="btn btn-in" style="background:var(--gold);box-shadow:0 10px 26px rgba(217,119,6,.32)">Request Stage Design</a>
    </div>
  </div>

 </div>
</section>


<!-- ═══════════ 06 · SCHOOL FUNCTION DECORATION (detail) ═══════════ -->
<section class="sec sec--white a-rose" id="campus">
 <div class="wrap split rev">

  <div>
    <div class="shead left" style="margin-bottom:18px">
      <span class="eyebrow" style="color:var(--rose);background:rgba(225,29,72,.10)">Campus Decor</span>
      <h2>School Function <span style="color:var(--rose)">Decoration Services</span> Chennai</h2>
      <div class="divider" style="background:linear-gradient(90deg,var(--rose),var(--gold))"></div>
    </div>
    <p style="font-size:15.3px;line-height:1.9">Create a festive and welcoming atmosphere across your campus with our School Function Decoration Services Chennai. We decorate <strong style="color:var(--ink)">every important area of your school</strong> to make your annual day celebration memorable for students, parents, and invited guests.</p>

    <p class="list-cap" style="color:var(--rose)">Our decoration services include</p>
    <ul class="svc-list two" style="--accent:var(--rose)">
      <li>Main Entrance Decoration</li>
      <li>Balloon Decoration</li>
      <li>Floral Decoration</li>
      <li>Welcome Arch</li>
      <li>Campus Pathway Decoration</li>
      <li>Reception Area Decoration</li>
      <li>Guest Lounge Decoration</li>
      <li>Stage Side Decoration</li>
      <li>Prize Distribution Area</li>
      <li>Selfie Booth &amp; Photo Corner</li>
    </ul>

    <p style="margin-top:20px;font-size:14.8px;line-height:1.85;font-style:italic">
      Every decoration is customized to match your institution's colors, event theme, and celebration style.</p>

    <div style="margin-top:24px">
      <a href="#contact" class="btn btn-in" style="background:var(--rose);box-shadow:0 10px 26px rgba(225,29,72,.30)">Book Campus Decoration</a>
    </div>
  </div>

  <div class="split-img">
    <img src="images/ad-campus.jpg" alt="School function decoration services Chennai — entrance arch and campus decor">
    <div class="split-tag" style="left:-18px;right:auto">🎈 <em>Full</em> Campus Coverage</div>
  </div>

 </div>
</section>


<!-- ═══════════ 07 · CULTURAL EVENT MANAGEMENT ═══════════ -->
<section class="band band--purple" id="cultural">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Performances</span>
    <h2>Cultural <span>Event Management</span> Chennai</h2>
    <p>Annual day celebrations are incomplete without cultural performances. Our Cultural Event Management Chennai services ensure every performance is professionally coordinated for a smooth and engaging experience. We manage:</p>
  </div>

  <div class="add-grid">
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Classical Dance Programs</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Western Dance Performances</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Drama &amp; Skits</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Music Concerts</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Choir Performances</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Fashion Shows</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Talent Competitions</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Traditional Cultural Events</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Prize Distribution Ceremony</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Grand Finale Coordination</div>
  </div>

  <p class="band-note">Our coordinators work closely with teachers and students to ensure every performance runs according to schedule.</p>
 </div>
</section>


<!-- ═══════════ 08 · SOUND · LIGHTING · LED WALL ═══════════ -->
<section class="sec sec--white a-teal" id="technical">
 <div class="wrap split">

  <div class="split-img">
    <img src="images/ad-technical.jpg" alt="Professional sound lighting and LED wall setup for annual day Chennai">
    <div class="split-tag">🎚️ <em>Pro</em> Technicians On-Site</div>
  </div>

  <div>
    <div class="shead left" style="margin-bottom:18px">
      <span class="eyebrow" style="color:var(--teal);background:rgba(13,148,136,.11)">Technical Production</span>
      <h2>Professional <span style="color:var(--teal)">Sound, Lighting &amp; LED Wall Setup</span></h2>
      <div class="divider" style="background:linear-gradient(90deg,var(--teal),var(--indigo))"></div>
    </div>
    <p style="font-size:15.3px;line-height:1.9">The right technical setup is essential for a successful annual day celebration. We provide <strong style="color:var(--ink)">high-quality audio-visual solutions</strong> that deliver an exceptional experience for performers and the audience.</p>

    <p class="list-cap" style="color:var(--teal)">Our technical services include</p>
    <ul class="svc-list two" style="--accent:var(--teal)">
      <li>Professional Sound System</li>
      <li>Wireless Microphones</li>
      <li>LED Video Walls</li>
      <li>Stage Lighting</li>
      <li>Moving Head Lights</li>
      <li>Follow Spot Lights</li>
      <li>Smoke Effects</li>
      <li>Cold Pyro Effects (Venue Permitted)</li>
      <li>Projectors &amp; Screens</li>
      <li>Power Backup &amp; Generator Support</li>
    </ul>

    <p style="margin-top:20px;font-size:14.8px;line-height:1.85;font-style:italic">
      All equipment is installed and managed by experienced technicians to ensure uninterrupted event execution.</p>

    <div style="margin-top:24px">
      <a href="#contact" class="btn btn-in" style="background:var(--teal);box-shadow:0 10px 26px rgba(13,148,136,.30)">Get Technical Quote</a>
    </div>
  </div>

 </div>
</section>


<!-- ═══════════ 09 · PHOTOGRAPHY + ENTERTAINMENT ═══════════ -->
<section class="sec sec--soft" id="media">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Memories &amp; Engagement</span>
    <h2>Photography, Videography &amp; <span>Student Engagement</span></h2>
    <p>Capture every moment and keep your audience engaged from the first performance to the final award.</p>
    <div class="divider"></div>
  </div>

  <div class="svc-grid">

   <!-- Photography → ROSE -->
   <article class="svc-card a-rose">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M3 8.5A2.5 2.5 0 0 1 5.5 6h1.9l1.3-2h6.6l1.3 2h1.9A2.5 2.5 0 0 1 21 8.5v8A2.5 2.5 0 0 1 18.5 19h-13A2.5 2.5 0 0 1 3 16.5Z"/><circle cx="12" cy="12.5" r="3.4"/></svg></div>
     <h3>Photography &amp; Videography Services</h3>
     <p class="svc-desc">Capture every memorable moment of your annual day celebration with our professional photography and videography services.</p>
     <p class="list-cap">Our media services include</p>
     <ul class="svc-list two">
       <li>Candid Photography</li>
       <li>Traditional Photography</li>
       <li>HD Videography</li>
       <li>Cinematic Event Coverage</li>
       <li>Drone Photography (Where Permitted)</li>
       <li>Live Streaming</li>
       <li>Student Group Photography</li>
       <li>Award Ceremony Coverage</li>
       <li>Highlight Videos</li>
       <li>Social Media Reels</li>
     </ul>
     <p style="margin-top:16px;font-size:14px;line-height:1.8;font-style:italic">We deliver high-quality photos and videos that preserve your institution's special moments for years to come.</p>
     <a href="#gallery" class="svc-link">See Our Coverage <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

   <!-- Entertainment → STAGE -->
   <article class="svc-card a-stage">
     <div class="svc-icon"><svg viewBox="0 0 24 24"><path d="M9 18V6l10-2v12"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg></div>
     <h3>Entertainment &amp; Student Engagement</h3>
     <p class="svc-desc">Make your annual day celebration exciting with engaging entertainment that keeps students and guests entertained throughout the event.</p>
     <p class="list-cap">We provide</p>
     <ul class="svc-list two">
       <li>Professional Anchors &amp; Emcees</li>
       <li>Celebrity Guest Coordination</li>
       <li>Live Music Performances</li>
       <li>Dance Troupes</li>
       <li>Magic Shows</li>
       <li>Children's Entertainment</li>
       <li>Mascot Characters</li>
       <li>Interactive Audience Games</li>
       <li>Cultural Hosts</li>
       <li>Special Guest Appearances</li>
     </ul>
     <a href="#contact" class="svc-link">Book Entertainment <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
   </article>

  </div>
 </div>
</section>


<!-- ═══════════ 10 · CUSTOMIZED EVENT THEMES (6) ═══════════ -->
<section class="sec sec--white" id="themes">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Themes</span>
    <h2>Customized <span>Event Themes</span></h2>
    <p>Every institution has its own identity and vision. We design customized annual day themes that reflect your school's values and create a memorable experience. Popular themes include:</p>
    <div class="divider"></div>
  </div>

  <div class="theme-grid">

    <article class="thm a-gold">
      <div class="ti"><svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0Z"/><path d="M17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg></div>
      <h3>Academic Excellence Theme</h3>
      <p>Celebrate student achievements with elegant stage designs and award-focused decorations.</p>
    </article>

    <article class="thm a-rose">
      <div class="ti"><svg viewBox="0 0 24 24"><path d="M12 3v18M4 8l8-5 8 5M4 8v8l8 5 8-5V8"/></svg></div>
      <h3>Cultural Heritage Theme</h3>
      <p>Traditional decor inspired by Indian culture with classical colors and floral arrangements.</p>
    </article>

    <article class="thm a-in">
      <div class="ti"><svg viewBox="0 0 24 24"><path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.9.7-2.2-.1-3a2.1 2.1 0 0 0-2.9 0Z"/><path d="M12 15 9 12a13 13 0 0 1 2-5.4C13.2 3.1 16.4 2 20 2c0 3.6-1.1 6.8-4.6 9A13 13 0 0 1 12 15Z"/></svg></div>
      <h3>Future Leaders Theme</h3>
      <p>Modern stage designs highlighting innovation, leadership, and student success.</p>
    </article>

    <article class="thm a-green">
      <div class="ti"><svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z"/><path d="M2 21c0-3 1.9-5.7 4.5-7"/></svg></div>
      <h3>Eco-Friendly Theme</h3>
      <p>Sustainable decorations using reusable materials, natural flowers, and eco-conscious design concepts.</p>
    </article>

    <article class="thm a-teal">
      <div class="ti"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/></svg></div>
      <h3>International Theme</h3>
      <p>Global-inspired stage concepts suitable for international schools and multicultural celebrations.</p>
    </article>

    <article class="thm a-stage">
      <div class="ti"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></div>
      <h3>Customized School Theme</h3>
      <p>Personalized stage decorations incorporating your school logo, colors, motto, and annual day message.</p>
    </article>

  </div>

  <div style="text-align:center;margin-top:40px">
    <a href="#contact" class="btn btn-in">Design My Institution's Theme</a>
  </div>
 </div>
</section>


<!-- ═══════════ 11 · ADDITIONAL ANNUAL DAY EVENT SERVICES (14) ═══════════ -->
<section class="sec sec--soft" id="addons">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Add-Ons</span>
    <h2>Additional <span>Annual Day Event Services</span></h2>
    <p>To ensure a hassle-free celebration, we provide complete event support beyond stage decoration. Our additional services include:</p>
    <div class="divider"></div>
  </div>

  <div class="why-grid g5">
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></div><h4>Event Planning &amp; Coordination</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="M4 4h16v12H5.2L4 18Z"/><path d="M8 9h8M8 12h5"/></svg></div><h4>Guest Invitation Management</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="12" rx="2"/><path d="M7 11h5M7 15h3M16 11h2"/></svg></div><h4>Registration Desk Setup</h4></div>
    <div class="why-tile a-stage"><div class="wic"><svg viewBox="0 0 24 24"><path d="M4 18v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M4 18h16M7 10V7a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v3"/></svg></div><h4>VIP Seating Arrangement</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0Z"/></svg></div><h4>Award &amp; Trophy Table Decoration</h4></div>
    <div class="why-tile a-rose"><div class="wic"><svg viewBox="0 0 24 24"><path d="M4 4h16v10H4Z"/><path d="M8 20h8M12 14v6"/></svg></div><h4>Event Branding</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 3v18M12 6h7l2 3-2 3h-7M12 12H5l-2 3 2 3h7"/></svg></div><h4>Direction Signage</h4></div>
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 2 4 6v6c0 5 3.4 9.4 8 10 4.6-.6 8-5 8-10V6Z"/></svg></div><h4>Security Coordination</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M4 4v7a3 3 0 0 0 6 0V4M7 4v7M7 14v6M17 4c-1.6 1.4-2.4 3.4-2.4 5.6 0 1.6.8 2.4 2.4 2.4V20"/></svg></div><h4>Catering Coordination</h4></div>
    <div class="why-tile a-stage"><div class="wic"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg></div><h4>Volunteer Management</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><path d="M8 6h8l3 6v6H5v-6Z"/><circle cx="8" cy="18" r="2"/><circle cx="16" cy="18" r="2"/></svg></div><h4>Transportation Assistance</h4></div>
    <div class="why-tile a-rose"><div class="wic"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4v16M14 10h4M14 14h4"/></svg></div><h4>Green Room Setup</h4></div>
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7Z"/></svg></div><h4>Generator Backup</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6Z"/></svg></div><h4>Event Photography &amp; Printing Support</h4></div>
  </div>

  <p class="closing">Whether you're organizing a <strong>school annual day, college annual function, graduation ceremony, or cultural festival</strong>, our experienced team delivers professional event management services that ensure every celebration is beautifully organized and successfully executed.</p>
 </div>
</section>


<!-- ═══════════ 12 · COMPLETE ANNUAL DAY EVENT MANAGEMENT (16) ═══════════ -->
<section class="band band--navy" id="complete">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">End-to-End</span>
    <h2>Complete <span>Annual Day Event Management Services</span></h2>
    <p>We provide comprehensive Annual Day Event Management Chennai services for schools, colleges, universities, educational institutions, and training academies. Our experienced team handles every aspect of the event—from planning and stage decoration to technical support and event execution—ensuring a memorable and stress-free celebration.</p>
  </div>

  <div class="add-grid">
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Annual Day Planning &amp; Coordination</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Theme Concept Development</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Stage Decoration</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Venue Decoration</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Event Branding</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>LED Wall Installation</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Professional Sound System</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Stage Lighting</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Photography &amp; Videography</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Live Streaming</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Guest Management</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Registration Desk Setup</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Prize Distribution Management</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>VIP Seating Arrangement</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Catering Coordination</div>
    <div class="add"><span class="tk"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Event Execution &amp; On-Site Support</div>
  </div>

  <div style="text-align:center;margin-top:42px">
    <a href="#contact" class="btn btn-in" style="background:#fff;color:var(--indigo)">Request a Complete Proposal</a>
  </div>
 </div>
</section>


<!-- ═══════════ 13 · WHY SCHOOLS & COLLEGES CHOOSE US (12) ═══════════ -->
<section class="sec sec--white" id="trust">
 <div class="wrap trust">

  <div>
    <div class="shead left" style="margin-bottom:18px">
      <span class="eyebrow">Institutional Trust</span>
      <h2>Why <span>Schools &amp; Colleges</span> Choose Us</h2>
      <div class="divider"></div>
    </div>
    <p style="font-size:15.3px;line-height:1.9">A successful annual day celebration requires careful planning, creativity, and flawless execution. Our dedicated event management team works closely with educational institutions to organize celebrations that <strong style="color:var(--ink)">inspire students, engage parents, and create unforgettable memories</strong>.</p>

    <p class="list-cap" style="color:var(--indigo);margin-top:20px">Our Advantages</p>
    <div class="check2">
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Experienced Annual Day Event Organizers</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Creative Stage Decoration Concepts</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Customized Event Planning</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Professional Event Coordinators</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>High-Quality Audio &amp; Visual Equipment</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Modern LED Wall Setup</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Affordable Event Packages</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Reliable Vendor Network</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>On-Time Event Execution</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Personalized Event Solutions</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>Transparent Pricing</div>
      <div class="chk"><span class="b"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg></span>100% Customer Satisfaction</div>
    </div>

    <p style="margin-top:22px;font-size:14.8px;line-height:1.85;font-style:italic">Whether it's a kindergarten annual day, school annual function, college cultural festival, or graduation ceremony, we deliver professional event management services tailored to your institution's requirements.</p>

    <div style="margin-top:26px">
      <a href="#contact" class="btn btn-in">Talk to Our Event Manager</a>
    </div>
  </div>

  <div class="trust-img">
    <img src="images/ad-trust.jpg" alt="Annual day event organizers Chennai coordinating a school celebration">
  </div>

 </div>
</section>


<!-- ═══════════ 14 · PLANNING PROCESS (6) ═══════════ -->
<section class="sec sec--soft" id="process">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">How It Works</span>
    <h2>Our <span>Annual Day Event Planning Process</span></h2>
    <p>Six structured stages from the first consultation to post-event wrap-up.</p>
    <div class="divider"></div>
  </div>

  <div class="steps">
    <div class="step a1"><div class="num">1</div><h4>Consultation</h4><p>We discuss your institution's requirements, event objectives, guest count, venue, and budget to understand your expectations.</p></div>
    <div class="step a2"><div class="num">2</div><h4>Theme &amp; Event Planning</h4><p>Our team develops a customized event concept, stage design, decoration plan, and event schedule that aligns with your institution's vision.</p></div>
    <div class="step a3"><div class="num">3</div><h4>Venue Inspection</h4><p>We inspect the venue to determine stage placement, seating arrangements, technical setup, decoration requirements, and guest flow.</p></div>
    <div class="step a4"><div class="num">4</div><h4>Production &amp; Decoration</h4><p>Our professionals install the stage, backdrop, LED walls, lighting, sound systems, branding elements, and decorative setups before the event begins.</p></div>
    <div class="step a5"><div class="num">5</div><h4>Event Execution</h4><p>Our coordinators oversee every aspect of the event, ensuring performances, speeches, prize distribution, and technical operations run smoothly according to schedule.</p></div>
    <div class="step a6"><div class="num">6</div><h4>Post Event Support</h4><p>After the event, our team manages dismantling, equipment removal, and venue cleanup while ensuring all event activities are completed successfully.</p></div>
  </div>
 </div>
</section>


<!-- ═══════════ 15 · AREAS WE SERVE (25) ═══════════ -->
<section class="sec sec--white" id="areas">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Service Coverage</span>
    <h2>Areas We <span>Serve in Chennai</span></h2>
    <p>We proudly provide Annual Day Event Management and Annual Day Stage Decoration services across Chennai, including:</p>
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
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Guindy</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Tambaram</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Porur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Ambattur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Chromepet</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Medavakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Pallikaranai</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Perungudi</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Sholinganallur</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Nungambakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Mylapore</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Egmore</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Avadi</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Mogappair</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Ashok Nagar</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>KK Nagar</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Thoraipakkam</a>
     <a href="#contact" class="loc"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>Navalur</a>
     <a href="#contact" class="loc all"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/></svg>All Nearby Locations in Chennai</a>
   </div>

   <aside class="map-card">
     <h4>🎓 Auditorium &amp; Ground Setups</h4>
     <p>School auditoriums, college campuses, banquet halls, open grounds and convention centres — our production team works around your academic schedule, including overnight rigging.</p>
     <div class="map-frame">
       <iframe src="https://www.google.com/maps?q=Chennai&output=embed" loading="lazy" title="Annual day event management service area Chennai"></iframe>
     </div>
     <a href="tel:+917897444744" class="btn btn-in">Check My Location</a>
   </aside>
  </div>
 </div>
</section>


<!-- ═══════════ 16 · ANNUAL DAY EVENT GALLERY (10 filters) ═══════════ -->
<section class="sec sec--soft" id="gallery">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Portfolio</span>
    <h2>Annual Day <span>Event Gallery</span></h2>
    <p>Our gallery showcases professionally organized annual day celebrations, highlighting our creativity, technical expertise, and attention to detail.</p>
    <div class="divider"></div>
  </div>

  <div class="gal-filter">
    <button class="on" data-f="all">All</button>
    <button data-f="school">School Annual Day</button>
    <button data-f="college">College Annual Day</button>
    <button data-f="cultural">Cultural Festivals</button>
    <button data-f="theme">Theme-Based Stages</button>
    <button data-f="led">LED Stage Setups</button>
    <button data-f="award">Award Ceremony Stages</button>
    <button data-f="perform">Dance &amp; Music</button>
    <button data-f="prize">Prize Distribution</button>
    <button data-f="campus">Campus Decorations</button>
    <button data-f="branding">Branding &amp; Backdrops</button>
  </div>

  <div class="gal-grid" id="galGrid">
    <figure class="gal-item" data-c="school"><img src="images/ad1.jpg" alt="School annual day celebration stage Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>School Annual Day</strong><span>1,800 Audience · Anna Nagar</span></figcaption></figure>
    <figure class="gal-item" data-c="college"><img src="images/ad2.jpg" alt="College annual day function stage Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>College Annual Function</strong><span>OMR Campus</span></figcaption></figure>
    <figure class="gal-item" data-c="cultural"><img src="images/ad3.jpg" alt="Cultural festival event management Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Cultural Festival</strong><span>Multi-Day Coordination</span></figcaption></figure>
    <figure class="gal-item" data-c="theme"><img src="images/ad4.jpg" alt="Theme based annual day stage decoration Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Theme-Based Stage</strong><span>Cultural Heritage Concept</span></figcaption></figure>
    <figure class="gal-item" data-c="led"><img src="images/ad5.jpg" alt="LED stage setup annual day Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>LED Stage Setup</strong><span>32ft × 12ft Video Wall</span></figcaption></figure>
    <figure class="gal-item" data-c="award"><img src="images/ad6.jpg" alt="Award ceremony stage school Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Award Ceremony Stage</strong><span>Academic Excellence Theme</span></figcaption></figure>
    <figure class="gal-item" data-c="perform"><img src="images/ad7.jpg" alt="Students dance performance annual day Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Dance &amp; Music</strong><span>Stage Lighting &amp; Sound</span></figcaption></figure>
    <figure class="gal-item" data-c="prize"><img src="images/ad8.jpg" alt="Prize distribution ceremony school Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Prize Distribution</strong><span>Chief Guest Coordination</span></figcaption></figure>
    <figure class="gal-item" data-c="campus"><img src="images/ad9.jpg" alt="School campus decoration annual day Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Campus Decoration</strong><span>Entrance &amp; Pathway</span></figcaption></figure>
    <figure class="gal-item" data-c="branding"><img src="images/ad10.jpg" alt="Event branding backdrop school annual day Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Branding &amp; Backdrops</strong><span>School Logo Display</span></figcaption></figure>
    <figure class="gal-item" data-c="school"><img src="images/ad11.jpg" alt="Kindergarten annual day stage Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Kindergarten Annual Day</strong><span>Child-Safe Stage Setup</span></figcaption></figure>
    <figure class="gal-item" data-c="college"><img src="images/ad12.jpg" alt="Graduation ceremony convocation Chennai" loading="lazy"><figcaption class="ov"><span class="zoom"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg></span><strong>Graduation Ceremony</strong><span>Convocation Support</span></figcaption></figure>
  </div>

  <p style="text-align:center;margin-top:34px;font-size:15px">Browse our gallery to discover inspiring event ideas and see how we transform educational celebrations into memorable experiences.</p>
  <div style="text-align:center;margin-top:20px">
    <a href="#contact" class="btn btn-in">Request Full Portfolio</a>
  </div>
 </div>
</section>

<div class="lb" id="lightbox"><button class="x" id="lbX" aria-label="Close"><svg viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg></button><img id="lbImg" src="" alt=""></div>


<!-- ═══════════ 17 · WHAT MAKES OUR EVENTS MEMORABLE (10) ═══════════ -->
<section class="sec sec--white" id="memorable">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Our Focus</span>
    <h2>What Makes Our <span>Annual Day Events Memorable?</span></h2>
    <p>Every institution has a unique story to celebrate. We combine innovative event concepts, professional management, and modern production techniques to create annual day celebrations that leave a lasting impression on students, parents, faculty, and guests. Our focus is on delivering:</p>
    <div class="divider"></div>
  </div>

  <div class="why-grid g5">
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2Z"/></svg></div><h4>Creative Event Concepts</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 20h18M5 20V9h14v11M4 9l8-6 8 6"/></svg></div><h4>Beautiful Stage Designs</h4></div>
    <div class="why-tile a-stage"><div class="wic"><svg viewBox="0 0 24 24"><path d="M3 12h4l2 6 4-14 2 8h6"/></svg></div><h4>Seamless Event Coordination</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9Z"/></svg></div><h4>Professional Technical Support</h4></div>
    <div class="why-tile a-green"><div class="wic"><svg viewBox="0 0 24 24"><path d="M12 2 4 6v6c0 5 3.4 9.4 8 10 4.6-.6 8-5 8-10V6Z"/><path d="m9 12 2 2 4-4"/></svg></div><h4>Safe &amp; Organized Event Management</h4></div>
    <div class="why-tile a-rose"><div class="wic"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg></div><h4>Interactive Student Experiences</h4></div>
    <div class="why-tile a-gold"><div class="wic"><svg viewBox="0 0 24 24"><path d="m12 3 2.4 5.3 5.6.6-4.2 3.9 1.2 5.7L12 15.8 6.9 18.5l1.2-5.7L4 8.9l5.6-.6Z"/></svg></div><h4>Premium Event Production</h4></div>
    <div class="why-tile a-stage"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><h4>Timely Execution</h4></div>
    <div class="why-tile a-teal"><div class="wic"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></div><h4>Attention to Every Detail</h4></div>
    <div class="why-tile a-in"><div class="wic"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/></svg></div><h4>Outstanding Customer Service</h4></div>
  </div>
 </div>
</section>


<!-- ═══════════ 18 · CLIENT TESTIMONIALS (5) ═══════════ -->
<section class="sec sec--soft" id="reviews">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Testimonials</span>
    <h2>Client <span>Testimonials</span></h2>
    <p>Feedback from principals, coordinators and administrators across Chennai.</p>
    <div class="divider"></div>
  </div>

  <div class="rev-score">
    <div><div class="big">4.9</div><div class="st">★★★★★</div></div>
    <div><strong style="color:var(--ink);font-size:15px">Excellent Rating</strong>
      <small>Based on 250+ schools &amp; colleges in Chennai</small></div>
  </div>

  <div class="rev-grid">

    <article class="rev a-in">
      <span class="quote">”</span><div class="stars">★★★★★</div>
      <h4>Outstanding Annual Day Celebration</h4>
      <p>"Our school's annual day was beautifully organized. The stage decoration, lighting, and event coordination exceeded our expectations. The team was professional from start to finish."</p>
      <div class="who"><div class="av">P</div><div><strong>Principal</strong><span>CBSE School, Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-gold">
      <span class="quote">”</span><div class="stars">★★★★★</div>
      <h4>Excellent Stage Decoration</h4>
      <p>"The customized stage backdrop and LED setup looked amazing. Parents and students appreciated the overall event experience."</p>
      <div class="who"><div class="av">EC</div><div><strong>Event Coordinator</strong><span>International School</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-stage">
      <span class="quote">”</span><div class="stars">★★★★★</div>
      <h4>Professional Event Management</h4>
      <p>"Everything was perfectly planned, from student performances to prize distribution. Their team ensured the event ran smoothly without any delays."</p>
      <div class="who"><div class="av">CA</div><div><strong>College Administrator</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-teal">
      <span class="quote">”</span><div class="stars">★★★★★</div>
      <h4>Highly Recommended</h4>
      <p>"We've partnered with them for multiple school events. Their creativity, punctuality, and commitment to quality make them our preferred event management company."</p>
      <div class="who"><div class="av">SM</div><div><strong>School Management</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev a-rose">
      <span class="quote">”</span><div class="stars">★★★★★</div>
      <h4>Fantastic Technical Support</h4>
      <p>"The sound, lighting, LED wall, and photography were all professionally managed. We look forward to working with them again."</p>
      <div class="who"><div class="av">EI</div><div><strong>Educational Institution</strong><span>Chennai</span></div>
        <span class="verified"><svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>Verified</span></div>
    </article>

    <article class="rev" style="background:linear-gradient(135deg,#4338CA,#7C3AED);border:0;display:flex;
      flex-direction:column;justify-content:center;text-align:center;color:#fff">
      <h4 style="color:#fff;font-size:20px">Planning this year's annual day? 🎓</h4>
      <p style="color:rgba(255,255,255,.88)">Get a free consultation and a customized event proposal for your institution.</p>
      <a href="#contact" class="btn" style="background:#fff;color:var(--indigo);justify-content:center">Schedule Free Consultation</a>
    </article>

  </div>
 </div>
</section>


<!-- ═══════════ 19 · FAQs (20) ═══════════ -->
<section class="sec sec--white" id="faq">
 <div class="wrap">
  <div class="shead">
    <span class="eyebrow">Support</span>
    <h2>Frequently Asked <span>Questions (FAQs)</span></h2>
    <p>Everything schools and colleges ask before booking an annual day event organizer in Chennai.</p>
    <div class="divider"></div>
  </div>

  <div class="faq-cols">

   <div class="faq-col">
    <div class="faq"><button class="faq-q"><span class="n">1</span>What services are included in your Annual Day Event Management Chennai package?<span class="pm"></span></button><div class="faq-a"><p>Our services include event planning, stage decoration, venue decoration, LED wall setup, sound systems, lighting, photography, videography, event branding, guest management, prize distribution setup, and complete event coordination.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">2</span>Do you provide Annual Day Stage Decoration in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. We specialize in creative annual day stage decorations, including customized backdrops, floral decor, LED stages, podium decoration, and theme-based stage designs for schools and colleges.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">3</span>Do you organize annual day celebrations for schools?<span class="pm"></span></button><div class="faq-a"><p>Yes. We provide complete annual day event management for CBSE, ICSE, State Board, Montessori, matriculation schools, kindergartens, and international schools across Chennai.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">4</span>Do you organize college annual day events?<span class="pm"></span></button><div class="faq-a"><p>Absolutely. We organize annual day celebrations, cultural festivals, graduation ceremonies, freshers' events, farewell functions, and college award ceremonies with complete event management support.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">5</span>Can you customize the stage according to our annual day theme?<span class="pm"></span></button><div class="faq-a"><p>Yes. We create customized stage decorations based on your event theme, institution branding, school colors, logo, and annual day concept.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">6</span>Do you provide School Function Decoration Services in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Yes. We decorate school entrances, stages, campuses, reception areas, prize distribution zones, selfie booths, and guest seating areas to create a festive atmosphere.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">7</span>Do you provide Cultural Event Management Chennai services?<span class="pm"></span></button><div class="faq-a"><p>Yes. We manage dance performances, music programs, drama, fashion shows, talent competitions, cultural performances, and complete stage coordination.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">8</span>Do you arrange LED walls and professional sound systems?<span class="pm"></span></button><div class="faq-a"><p>Yes. We provide LED video walls, professional sound systems, wireless microphones, stage lighting, projectors, generators, and complete audiovisual support.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">9</span>Do you provide photography and videography?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our team offers candid photography, traditional photography, HD videography, cinematic event coverage, drone photography (where permitted), live streaming, and highlight videos.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">10</span>Do you arrange anchors and event hosts?<span class="pm"></span></button><div class="faq-a"><p>Yes. We provide experienced anchors, emcees, presenters, and event coordinators to ensure your annual day program runs smoothly.</p></div></div>
   </div>

   <div class="faq-col">
    <div class="faq"><button class="faq-q"><span class="n">11</span>Can you manage indoor and outdoor annual day events?<span class="pm"></span></button><div class="faq-a"><p>Yes. We organize annual day celebrations in school auditoriums, college campuses, banquet halls, open grounds, convention centers, and outdoor venues.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">12</span>How much does Annual Day Event Management Chennai cost?<span class="pm"></span></button><div class="faq-a"><p>The cost depends on factors such as venue size, stage design, decoration requirements, audiovisual equipment, guest count, and additional services. We provide customized packages based on your budget.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">13</span>How early should we book our annual day event?<span class="pm"></span></button><div class="faq-a"><p>We recommend booking at least 4–8 weeks in advance to allow sufficient time for planning, stage design, technical arrangements, and vendor coordination.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">14</span>Do you provide event branding services?<span class="pm"></span></button><div class="faq-a"><p>Yes. We design customized event branding, including stage backdrops, welcome boards, banners, standees, digital displays, directional signage, and school branding materials.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">15</span>Can you handle large annual day celebrations?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our experienced team can manage events ranging from small school functions to large annual day celebrations with thousands of students, parents, and guests.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">16</span>Which areas do you serve in Chennai?<span class="pm"></span></button><div class="faq-a"><p>We provide annual day event management services across Anna Nagar, Adyar, Velachery, T. Nagar, OMR, ECR, Tambaram, Porur, Guindy, Ambattur, Sholinganallur, Medavakkam, Pallikaranai, Nungambakkam, Mylapore, and all surrounding areas.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">17</span>Do you provide complete event coordination on the event day?<span class="pm"></span></button><div class="faq-a"><p>Yes. Our coordinators supervise the entire event, including stage performances, technical operations, guest management, prize distribution, and event scheduling.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">18</span>Why should we choose your Annual Day Event Organizers in Chennai?<span class="pm"></span></button><div class="faq-a"><p>Our experienced planners, creative stage designs, professional technical support, affordable packages, customized solutions, and commitment to quality make us a trusted choice for annual day celebrations.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">19</span>Do you offer customized event packages?<span class="pm"></span></button><div class="faq-a"><p>Yes. Every event package is customized according to your institution's requirements, guest count, venue, event theme, and budget.</p></div></div>

    <div class="faq"><button class="faq-q"><span class="n">20</span>How can we book your Annual Day Event Management services?<span class="pm"></span></button><div class="faq-a"><p>You can contact us by phone, WhatsApp, email, or through our online enquiry form. Our team will discuss your requirements, recommend the best event package, and schedule a free consultation.</p></div></div>
   </div>

  </div>
 </div>
</section>


<!-- ═══════════ 20 · CONTACT CTA ═══════════ -->
<section class="cta" id="contact">
 <div class="wrap">
  <span class="eyebrow">Get In Touch</span>
  <h2>Contact the Best <span>Annual Day Event Organizers</span> in Chennai</h2>
  <p class="lead">Make your school's or college's annual day celebration truly unforgettable with our professional event planning, creative stage decoration, and complete event management services.</p>
  <p class="lead2">Whether you're organizing a school annual day, college annual function, cultural festival, graduation ceremony, or educational event, our experienced team is ready to deliver a seamless and memorable experience.</p>

  <p class="book">Book Your Annual Day Celebration Today!</p>

  <div class="act-grid">
    <a href="tel:+917897444744" class="act a-in">
      <div class="ai"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg></div>
      <strong>📞 Call Us Today</strong><span>+91 7897444744</span>
    </a>
    <a href="https://wa.me/917897444744?text=Hi%2C%20we%20want%20a%20free%20quote%20for%20our%20annual%20day%20in%20Chennai" target="_blank" rel="noopener" class="act a-green">
      <div class="ai"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-12.6 7.3L3 20.5l1.8-5.3A8.4 8.4 0 1 1 21 11.5Z"/></svg></div>
      <strong>💬 WhatsApp for a Free Quote</strong><span>Instant reply within minutes</span>
    </a>
    <a href="#home" class="act a-gold">
      <div class="ai"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg></div>
      <strong>📅 Schedule Your Free Consultation</strong><span>Fill the enquiry form</span>
    </a>
  </div>

  <p class="cta-foot">🎓 Let's Create an Inspiring Annual Day Celebration Together!</p>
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
  document.querySelectorAll('.svc-card,.why-tile,.step,.act,.loc,.gal-item,.add,.thm,.rev,.faq,.kpi div,.chk')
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

        const message = "Hi, I’m interested in your annual day event organizing services. I’d like to discuss my requirements.";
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