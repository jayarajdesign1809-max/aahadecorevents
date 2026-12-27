
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aaha Decor Events — Your Vision, Our Expertise | Chennai</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ==========================================================
   AAHA DECOR EVENTS — HEADER OPTION B  ·  DESIGN TOKENS
   ========================================================== */
:root{
  --purple:#C34BE8; --blue:#079BE5; --green:#00A875; --gold:#FFD21F; --orange:#F0441D;
  --charcoal:#292929; --white:#FFFFFF; --light:#F8F9FC;

  --ink:#292929; --ink-2:#5C6373; --ink-3:#98A0B0;
  --line:#ECEEF4; --line-2:#E3E6EE;

  --grad:linear-gradient(90deg,#C34BE8 0%,#079BE5 26%,#00A875 51%,#FFD21F 75%,#F0441D 100%);

  --sh-hair:0 1px 0 rgba(41,41,41,.05);
  --sh-soft:0 8px 26px -20px rgba(41,41,41,.45);
  --sh-deep:0 18px 40px -24px rgba(41,41,41,.42);
  --sh-mega:0 40px 90px -40px rgba(28,30,40,.45), 0 12px 30px -22px rgba(28,30,40,.25);

  --e:cubic-bezier(.22,.61,.36,1);
  --top-h:40px; --brand-h:98px; --nav-h:64px;
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font-family:'Poppins',system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);
     background:var(--white);-webkit-font-smoothing:antialiased}
a{text-decoration:none;color:inherit}
ul{list-style:none;margin:0;padding:0}
button{font-family:inherit;background:none;border:0;color:inherit;cursor:pointer}
.wrap{max-width:1340px;margin:0 auto;padding:0 30px}
.mi{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.5;
    stroke-linecap:round;stroke-linejoin:round;flex:none}
.skip{position:absolute;left:16px;top:-60px;z-index:3000;background:var(--charcoal);color:#fff;
      padding:10px 18px;border-radius:10px;font-size:14px;transition:top .25s var(--e)}
.skip:focus{top:12px}

/* ==========================================================
   HEADER SHELL
   ========================================================== */
.hdr{position:sticky;top:0;z-index:1000;background:var(--white);
     box-shadow:var(--sh-hair),var(--sh-soft);transition:box-shadow .4s var(--e)}
.hdr.pinned{box-shadow:var(--sh-hair),var(--sh-deep)}
.hdr-body{position:relative;background:var(--white)}

/* ---------- Tier 1 · charcoal utility strip ---------- */
.tier-top{background:var(--charcoal);color:#fff;height:var(--top-h);overflow:hidden;
          transition:height .4s var(--e),opacity .3s var(--e)}
.hdr.pinned .tier-top{height:0;opacity:0}
.top-in{display:flex;align-items:center;justify-content:space-between;height:var(--top-h);gap:16px;
        font-size:12.5px;font-weight:300;letter-spacing:.012em}
.tl{display:flex;align-items:center;gap:4px}
.t-item{display:inline-flex;align-items:center;gap:8px;padding:5px 10px;border-radius:7px;
        color:rgba(255,255,255,.85);transition:color .28s var(--e),background .28s var(--e)}
.t-item .mi{width:14px;height:14px;stroke-width:1.7;opacity:.85;transition:transform .3s var(--e)}
.t-item b{font-weight:500}
.t-item:hover{color:var(--gold);background:rgba(255,255,255,.07)}
.t-item:hover .mi{transform:translateY(-1px)}
.t-div{width:1px;height:15px;background:rgba(255,255,255,.17);margin:0 8px}
.t-soc{display:flex;gap:2px}
.t-soc a{width:28px;height:28px;display:grid;place-items:center;border-radius:7px;color:rgba(255,255,255,.75);
         transition:.28s var(--e)}
.t-soc a:hover{color:var(--gold);background:rgba(255,255,255,.09);transform:translateY(-2px)}
.t-soc .mi{width:15px;height:15px}
.t-badge{display:inline-flex;align-items:center;gap:7px;font-size:11.5px;letter-spacing:.06em;
         color:rgba(255,255,255,.62)}
.t-badge i{width:6px;height:6px;border-radius:50%;background:var(--green);
           box-shadow:0 0 0 3px rgba(0,168,117,.25);display:block;animation:blip 2.6s infinite}
@keyframes blip{0%,100%{opacity:1}50%{opacity:.35}}

/* ---------- Tier 2 · brand row ---------- */
.tier-brand{height:var(--brand-h);overflow:hidden;
            transition:height .42s var(--e),opacity .3s var(--e)}
.hdr.pinned .tier-brand{height:0;opacity:0}
.brand-in{display:flex;align-items:center;justify-content:space-between;gap:30px;height:var(--brand-h)}

.logo{display:flex;align-items:center;gap:14px}
.mark{width:54px;height:54px;position:relative;display:grid;place-items:center;flex:none}
.mark svg{width:100%;height:100%;overflow:visible}
.mark .bloom{transform-origin:50% 50%;transition:transform .8s var(--e)}
.logo:hover .bloom{transform:rotate(72deg) scale(1.04)}
.mark::after{content:"";position:absolute;inset:-8px;border-radius:50%;z-index:-1;opacity:0;
  background:radial-gradient(circle,rgba(195,75,232,.18),rgba(7,155,229,.12) 48%,transparent 72%);
  transition:opacity .45s var(--e)}
.logo:hover .mark::after{opacity:1}
.l-txt{display:flex;flex-direction:column;line-height:1}
.l-name{font-size:25px;font-weight:600;letter-spacing:-.02em;color:var(--charcoal);white-space:nowrap}
.l-name span{font-weight:300;color:#3C3C3C}
.l-tag{margin-top:8px;display:flex;align-items:center;gap:9px;font-size:9.5px;font-weight:500;
       letter-spacing:.26em;text-transform:uppercase;color:var(--ink-3);white-space:nowrap;
       transition:color .3s var(--e)}
.l-tag::before{content:"";width:22px;height:2px;border-radius:2px;background:var(--grad);
               transition:width .4s var(--e)}
.logo:hover .l-tag{color:var(--blue)}
.logo:hover .l-tag::before{width:34px}

/* contact tiles */
.info{display:flex;align-items:center;gap:6px}
.info-item{display:flex;align-items:center;gap:12px;padding:9px 14px;border-radius:14px;
           transition:background .3s var(--e)}
.info-item:hover{background:var(--light)}
.i-tile{width:42px;height:42px;flex:none;display:grid;place-items:center;border-radius:13px;
        background:var(--light);color:var(--ink-2);border:1px solid var(--line);
        transition:background .32s var(--e),color .32s var(--e),border-color .32s var(--e),transform .35s var(--e)}
.info-item:hover .i-tile{transform:translateY(-2px) rotate(-4deg)}
.info-item.c1:hover .i-tile{background:rgba(195,75,232,.10);color:var(--purple);border-color:rgba(195,75,232,.22)}
.info-item.c2:hover .i-tile{background:rgba(0,168,117,.10);color:var(--green);border-color:rgba(0,168,117,.22)}
.info-item.c3:hover .i-tile{background:rgba(7,155,229,.10);color:var(--blue);border-color:rgba(7,155,229,.22)}
.i-txt{display:flex;flex-direction:column;gap:4px;line-height:1}
.i-lab{font-size:9.5px;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:var(--ink-3)}
.i-val{font-size:14px;font-weight:500;color:var(--charcoal);white-space:nowrap;transition:color .3s var(--e)}
.info-item:hover .i-val{color:var(--blue)}
.i-div{width:1px;height:34px;background:var(--line-2)}

/* ---------- Tier 3 · nav rail ---------- */
.tier-nav{border-top:1px solid var(--line);height:var(--nav-h);transition:border-color .3s var(--e)}
.hdr.pinned .tier-nav{border-top-color:transparent;height:70px}
.nav-in{display:flex;align-items:center;height:100%;gap:18px}

/* mini logo (appears when condensed) */
.mini{display:flex;align-items:center;gap:11px;max-width:0;opacity:0;overflow:hidden;
      transform:translateX(-10px);
      transition:max-width .5s var(--e),opacity .35s var(--e),transform .5s var(--e)}
.hdr.pinned .mini{max-width:320px;opacity:1;transform:none}
.mini svg{width:38px;height:38px;flex:none}
.mini .mn{font-size:18px;font-weight:600;letter-spacing:-.015em;white-space:nowrap}
.mini .mn span{font-weight:300}

/* nav */
.nav{margin:0 auto}
.nav>ul{display:flex;align-items:center;gap:3px}
.nav-item{position:static}
.nav-link{position:relative;display:inline-flex;align-items:center;gap:7px;padding:10px 16px;
  border-radius:11px;font-size:14.5px;font-weight:500;color:var(--charcoal);white-space:nowrap;
  transition:color .28s var(--e),background .28s var(--e)}
.nav-link:hover,.nav-link:focus-visible,
.nav-item.open>.nav-link,.has-drop:hover>.nav-link{color:var(--blue);background:rgba(7,155,229,.07)}
.nav-link.active{color:var(--blue)}
.nav-link.active::after{content:"";position:absolute;left:50%;bottom:1px;width:16px;height:3px;
  border-radius:3px;background:var(--grad);transform:translateX(-50%)}
.car{width:11px;height:11px;stroke-width:2.1;opacity:.65;transition:transform .32s var(--e)}
.has-drop:hover .car,.nav-item.open .car{transform:rotate(180deg);opacity:1}

/* actions */
.acts{display:flex;align-items:center;gap:10px;margin-left:auto}
.icon-btn{width:44px;height:44px;display:grid;place-items:center;border-radius:13px;
  border:1px solid var(--line-2);color:var(--charcoal);
  transition:color .3s var(--e),border-color .3s var(--e),background .3s var(--e),transform .3s var(--e)}
.icon-btn:hover{color:var(--green);border-color:rgba(0,168,117,.35);background:rgba(0,168,117,.06);
  transform:translateY(-2px)}
.cta{position:relative;overflow:hidden;display:inline-flex;align-items:center;gap:11px;
  padding:11px 12px 11px 22px;border-radius:14px;background:var(--orange);color:#fff;
  font-size:14.5px;font-weight:600;letter-spacing:.008em;white-space:nowrap;
  box-shadow:0 10px 24px -14px rgba(240,68,29,.95);
  transition:transform .3s var(--e),box-shadow .3s var(--e),background .3s var(--e)}
.cta .pill{width:28px;height:28px;border-radius:9px;background:rgba(255,255,255,.20);display:grid;
  place-items:center;transition:transform .35s var(--e),background .3s var(--e)}
.cta .pill .mi{width:15px;height:15px;stroke-width:2.1}
.cta::after{content:"";position:absolute;top:0;left:-120%;width:50%;height:100%;transform:skewX(-20deg);
  background:linear-gradient(100deg,transparent,rgba(255,255,255,.4),transparent);transition:left .75s var(--e)}
.cta:hover{background:#E23C15;transform:translateY(-2px);box-shadow:0 16px 30px -14px rgba(240,68,29,1)}
.cta:hover .pill{background:rgba(255,255,255,.30);transform:translateX(3px)}
.cta:hover::after{left:140%}
.cta:active{transform:translateY(0)}

.burger{display:none;width:46px;height:46px;border-radius:13px;border:1px solid var(--line-2);
  place-items:center;transition:.3s var(--e)}
.burger:hover{border-color:rgba(7,155,229,.4);background:var(--light)}
.burger span{display:block;width:19px;height:2px;border-radius:2px;background:var(--charcoal);margin:2.5px auto;
  transition:background .3s var(--e)}
.burger:hover span{background:var(--blue)}

/* ---------- 4px brand gradient line ---------- */
.line{position:relative;height:4px;background:var(--grad);overflow:hidden}
.line::after{content:"";position:absolute;inset:0;width:26%;
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent);
  animation:sheen 7s ease-in-out infinite}
@keyframes sheen{0%{transform:translateX(-120%)}55%,100%{transform:translateX(520%)}}

/* ==========================================================
   FULL-WIDTH MEGA MENU
   ========================================================== */
.scrim{position:fixed;inset:0;z-index:900;background:rgba(24,26,34,.30);backdrop-filter:blur(2px);
  opacity:0;visibility:hidden;transition:opacity .35s var(--e),visibility .35s}
body.mega-on .scrim{opacity:1;visibility:visible}

.drop{position:absolute;left:0;right:0;top:100%;z-index:60;padding:14px 0 34px;
  opacity:0;visibility:hidden;pointer-events:none;transform:translateY(-10px);
  transition:opacity .32s var(--e),transform .4s var(--e),visibility .32s}
.has-drop:hover>.drop,.nav-item.open>.drop,.has-drop:focus-within>.drop{
  opacity:1;visibility:visible;pointer-events:auto;transform:translateY(0)}
.mega{background:#fff;border:1px solid var(--line);border-radius:26px;box-shadow:var(--sh-mega);overflow:hidden}
.mega-grid{display:grid;grid-template-columns:1fr 1fr 1fr 320px;gap:0}
.m-col{padding:30px 28px;border-right:1px solid var(--line);opacity:0;transform:translateY(10px);
  transition:opacity .45s var(--e) .04s,transform .5s var(--e) .04s}
.m-col:nth-child(2){transition-delay:.1s}
.m-col:nth-child(3){transition-delay:.16s}
.has-drop:hover .m-col,.nav-item.open .m-col{opacity:1;transform:none}
.m-head{display:flex;align-items:center;gap:9px;margin:0 0 16px;padding-bottom:13px;
  border-bottom:1px solid var(--line);font-size:10.5px;font-weight:600;letter-spacing:.2em;
  text-transform:uppercase;color:var(--ink-3)}
.m-head i{width:7px;height:7px;border-radius:50%;display:block}
.d-pu{background:var(--purple)} .d-bl{background:var(--blue)}
.d-gr{background:var(--green)} .d-go{background:var(--gold)} .d-or{background:var(--orange)}
.m-link{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:11px 13px;
  border-radius:12px;font-size:14.5px;font-weight:400;color:#3A3F4B;
  transition:background .26s var(--e),color .26s var(--e),transform .28s var(--e)}
.m-link .mi{width:15px;height:15px;opacity:0;transform:translateX(-8px);color:var(--blue);
  transition:opacity .26s var(--e),transform .3s var(--e)}
.m-link:hover,.m-link:focus-visible{background:var(--light);color:var(--blue);transform:translateX(4px);font-weight:500}
.m-link:hover .mi{opacity:1;transform:translateX(0)}

/* featured rail */
.m-feat{padding:30px 28px;background:linear-gradient(170deg,#FBFCFF,#F4F6FB);display:flex;flex-direction:column}
.f-visual{height:118px;border-radius:16px;position:relative;overflow:hidden;margin-bottom:18px;
  background:linear-gradient(135deg,#C34BE8,#079BE5 45%,#00A875)}
.f-visual::before{content:"";position:absolute;inset:0;
  background:radial-gradient(circle at 78% 22%,rgba(255,210,31,.55),transparent 52%),
             radial-gradient(circle at 18% 82%,rgba(240,68,29,.45),transparent 55%)}
.f-visual::after{content:"";position:absolute;inset:0;
  background:linear-gradient(transparent 45%,rgba(20,20,30,.35))}
.f-chip{position:absolute;left:12px;bottom:12px;z-index:2;background:rgba(255,255,255,.94);
  padding:6px 12px;border-radius:999px;font-size:10px;font-weight:600;letter-spacing:.14em;
  text-transform:uppercase;color:var(--charcoal)}
.m-feat h4{margin:0 0 9px;font-size:17.5px;font-weight:600;line-height:1.35;letter-spacing:-.012em}
.m-feat p{margin:0 0 16px;font-size:13px;line-height:1.7;color:var(--ink-2);font-weight:300}
.f-list{display:flex;flex-direction:column;gap:9px;margin-bottom:20px}
.f-list span{display:flex;align-items:center;gap:9px;font-size:12.5px;color:var(--ink-2);font-weight:400}
.f-list .mi{width:15px;height:15px;color:var(--green);stroke-width:2.2}
.f-btn{margin-top:auto;display:inline-flex;align-items:center;justify-content:center;gap:9px;
  padding:12px 18px;border-radius:13px;background:var(--charcoal);color:#fff;font-size:13.5px;font-weight:500;
  transition:background .3s var(--e),gap .3s var(--e)}
.f-btn:hover{background:var(--blue);gap:14px}

/* mega footer strip */
.m-foot{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;
  padding:15px 28px;background:var(--light);border-top:1px solid var(--line);font-size:13px;color:var(--ink-2)}
.m-foot b{color:var(--charcoal);font-weight:500}
.m-foot .fl{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
.m-foot a{display:inline-flex;align-items:center;gap:8px;font-weight:500;color:var(--charcoal);
  transition:color .26s var(--e)}
.m-foot a:hover{color:var(--orange)}
.m-foot .mi{width:15px;height:15px}

/* ==========================================================
   MOBILE
   ========================================================== */
.ov{position:fixed;inset:0;z-index:1100;background:rgba(22,24,32,.5);backdrop-filter:blur(4px);
  opacity:0;visibility:hidden;transition:.35s var(--e)}
.ov.on{opacity:1;visibility:visible}
.dw{position:fixed;top:0;right:0;bottom:0;z-index:1200;width:min(410px,92vw);background:#fff;
  display:flex;flex-direction:column;transform:translateX(103%);transition:transform .48s var(--e);
  box-shadow:-24px 0 70px -34px rgba(0,0,0,.55)}
.dw.on{transform:none}
.dw::before{content:"";position:absolute;inset:0 0 auto 0;height:4px;background:var(--grad)}
.dw-h{display:flex;align-items:center;justify-content:space-between;padding:24px 22px 18px;border-bottom:1px solid var(--line)}
.dw-x{width:42px;height:42px;border-radius:12px;border:1px solid var(--line-2);display:grid;place-items:center;
  transition:.3s var(--e)}
.dw-x:hover{background:var(--light);color:var(--orange);transform:rotate(90deg)}
.dw-n{flex:1;overflow-y:auto;padding:14px 16px 22px}
.dw-l,.acc-b{display:flex;align-items:center;justify-content:space-between;width:100%;padding:14px;
  border-radius:12px;font-size:15.5px;font-weight:500;color:var(--charcoal);text-align:left;
  transition:background .25s var(--e),color .25s var(--e)}
.dw-l:hover,.acc-b:hover,.dw-l.active{background:var(--light);color:var(--blue)}
.acc.open>.acc-b{background:var(--light);color:var(--blue)}
.acc.open>.acc-b .car{transform:rotate(180deg)}
.acc-p{display:grid;grid-template-rows:0fr;transition:grid-template-rows .42s var(--e)}
.acc.open .acc-p{grid-template-rows:1fr}
.acc-i{overflow:hidden}
.sub{padding:6px 0 10px 12px;margin:2px 0 6px 16px;border-left:2px solid var(--line-2)}
.sub h5{margin:12px 0 4px;padding:0 12px;font-size:9.5px;font-weight:600;letter-spacing:.18em;
  text-transform:uppercase;color:var(--ink-3)}
.sub a{display:block;padding:9px 12px;border-radius:10px;font-size:14px;color:var(--ink-2);font-weight:400;
  transition:.24s var(--e)}
.sub a:hover{color:var(--blue);background:var(--light);transform:translateX(4px)}
.dw-f{padding:18px 22px 26px;border-top:1px solid var(--line);background:var(--light)}
.dw-f .cta{width:100%;justify-content:center;margin-bottom:16px}
.dw-c{display:flex;flex-direction:column;gap:11px}
.dw-c a{display:flex;align-items:center;gap:11px;font-size:13.5px;color:var(--ink-2);transition:color .25s var(--e)}
.dw-c a:hover{color:var(--blue)}

@media (max-width:1240px){
  .info-item.c1{display:none} .i-div:first-of-type{display:none}
}
@media (max-width:1180px){
  .nav{display:none} .burger{display:grid} .mini{display:none}
  .tier-nav{display:none}
  .hdr.pinned .tier-brand{height:var(--brand-h);opacity:1}
  .hdr.pinned .tier-top{height:var(--top-h);opacity:1}
  .brand-in{height:84px} :root{--brand-h:84px}
  .info{display:none}
  .acts{display:flex}
}
@media (max-width:640px){
  .wrap{padding:0 18px}
  .l-name{font-size:20px} .l-tag{font-size:8.5px;letter-spacing:.2em}
  .mark{width:44px;height:44px}
  .cta{display:none} .icon-btn{display:none}
  .top-in{font-size:11.5px;justify-content:center}
  .t-lab,.t-badge,.t-soc,.t-item.hide-sm{display:none}
  :root{--brand-h:76px}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;
    transition-duration:.01ms!important}
}

/* ---------- demo page ---------- */
.hero{position:relative;overflow:hidden;background:var(--light);padding:104px 0 116px;text-align:center}
.hero::before,.hero::after{content:"";position:absolute;border-radius:50%;filter:blur(96px);opacity:.28}
.hero::before{width:440px;height:440px;background:#C34BE8;top:-150px;left:-110px}
.hero::after{width:520px;height:520px;background:#079BE5;bottom:-230px;right:-130px}
.hero .wrap{position:relative;z-index:2}
.eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 16px;border-radius:999px;background:#fff;
  border:1px solid var(--line);font-size:11.5px;font-weight:600;letter-spacing:.16em;text-transform:uppercase}
.eyebrow i{width:7px;height:7px;border-radius:50%;background:var(--grad);display:block}
.hero h1{margin:26px auto 18px;max-width:900px;font-size:clamp(34px,5.4vw,60px);font-weight:600;
  line-height:1.13;letter-spacing:-.03em}
.hero h1 em{font-style:normal;background:linear-gradient(100deg,#C34BE8,#079BE5 42%,#00A875 72%,#F0441D);
  -webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{max-width:620px;margin:0 auto 34px;font-size:17px;line-height:1.75;color:var(--ink-2);font-weight:300}
.filler{padding:110px 0;text-align:center;color:var(--ink-2);font-weight:300}
</style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<!-- ICON SPRITE -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="pin" viewBox="0 0 20 20"><path d="M10 17.5s5.5-4.9 5.5-9a5.5 5.5 0 1 0-11 0c0 4.1 5.5 9 5.5 9Z"/><circle cx="10" cy="8.3" r="2.1"/></symbol>
<symbol id="ph" viewBox="0 0 20 20"><path d="M6.6 3.5 8.3 7 6.8 8.6c.9 1.9 2.4 3.4 4.3 4.3l1.6-1.5 3.5 1.7v2.4c0 .6-.5 1.1-1.1 1C8.6 15.9 4.1 11.4 3.5 4.9c-.1-.6.4-1.1 1-1.1h2.1Z"/></symbol>
<symbol id="ml" viewBox="0 0 20 20"><rect x="2.8" y="4.6" width="14.4" height="10.8" rx="2.2"/><path d="m3.6 6.2 6.4 4.6 6.4-4.6"/></symbol>
<symbol id="cv" viewBox="0 0 20 20"><path d="m5.5 8 4.5 4.5L14.5 8"/></symbol>
<symbol id="ar" viewBox="0 0 20 20"><path d="M3.8 10h12.4m-5-5 5 5-5 5"/></symbol>
<symbol id="xx" viewBox="0 0 20 20"><path d="m5 5 10 10M15 5 5 15"/></symbol>
<symbol id="ck" viewBox="0 0 20 20"><path d="m4.5 10.5 3.4 3.4 7.6-7.8"/></symbol>
<symbol id="wa" viewBox="0 0 20 20"><path d="M3.4 16.6 4.5 13a6.6 6.6 0 1 1 2.6 2.5l-3.7 1.1Z"/><path d="M7.6 8c.3 1.6 2.8 4.1 4.4 4.4l.9-1.2 1.6.8v1.2c-2.6.4-6-2.9-6.4-6.4h1.2l.8 1.6L7.6 8Z" stroke-width="1.1"/></symbol>
<symbol id="ig" viewBox="0 0 20 20"><rect x="3.6" y="3.6" width="12.8" height="12.8" rx="4"/><circle cx="10" cy="10" r="3.1"/><circle cx="13.7" cy="6.4" r=".95" fill="currentColor" stroke="none"/></symbol>
<symbol id="fb" viewBox="0 0 20 20"><path d="M12.9 4.2h-1.7a2.7 2.7 0 0 0-2.7 2.7v2.2H6.9v2.6h1.6v5.1h2.6v-5.1h1.8l.5-2.6h-2.3V7.3c0-.4.3-.8.8-.8h1.5V4.2Z"/></symbol>
<symbol id="yt" viewBox="0 0 20 20"><rect x="2.6" y="5.2" width="14.8" height="9.6" rx="3.2"/><path d="m8.6 8.2 4 1.8-4 1.8V8.2Z"/></symbol>
</defs></svg>

<div class="scrim" id="scrim"></div>

<!-- ==========================================================
     HEADER
     ========================================================== -->
<header class="hdr" id="hdr">
 <div class="hdr-body">

  <!-- TIER 1 -->
  <div class="tier-top">
    <div class="wrap top-in">
      <div class="tl">
        <a class="t-item" href="#"><svg class="mi"><use href="#pin"/></svg>
          <span><span class="t-lab">Based in </span><b>Chennai</b><span class="t-lab"> · Serving all Tamil Nadu</span></span></a>
      </div>
      <div class="tl">
        <span class="t-badge"><i></i>Booking dates for 2025–26</span>
        <span class="t-div"></span>
        <a class="t-item" href="tel:+919876543210"><svg class="mi"><use href="#ph"/></svg>
          <span class="t-lab">Call Us:&nbsp;</span><b>+91 98765 43210</b></a>
        <a class="t-item hide-sm" href="mailto:hello@aahadecorevents.com"><svg class="mi"><use href="#ml"/></svg>
          <span class="t-lab">Email Us:&nbsp;</span><b>hello@aahadecorevents.com</b></a>
        <span class="t-div"></span>
        <div class="t-soc">
          <a href="#" aria-label="Instagram"><svg class="mi"><use href="#ig"/></svg></a>
          <a href="#" aria-label="Facebook"><svg class="mi"><use href="#fb"/></svg></a>
          <a href="#" aria-label="YouTube"><svg class="mi"><use href="#yt"/></svg></a>
        </div>
      </div>
    </div>
  </div>

  <!-- TIER 2 -->
  <div class="tier-brand">
    <div class="wrap brand-in">
      <a class="logo" href="#" aria-label="Aaha Decor Events — Home">
        <span class="mark">
          <svg viewBox="0 0 64 64" aria-hidden="true">
            <g class="bloom" transform="translate(32 32)">
              <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#C34BE8" transform="rotate(0)"   opacity=".93"/>
              <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#079BE5" transform="rotate(72)"  opacity=".93"/>
              <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#00A875" transform="rotate(144)" opacity=".93"/>
              <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#FFD21F" transform="rotate(216)" opacity=".93"/>
              <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#F0441D" transform="rotate(288)" opacity=".93"/>
            </g>
            <circle cx="32" cy="32" r="8.6" fill="#fff"/><circle cx="32" cy="32" r="4" fill="#FFD21F"/>
          </svg>
        </span>
        <span class="l-txt">
          <span class="l-name">Aaha <span>Decor Events</span></span>
          <span class="l-tag">Your Vision, Our Expertise</span>
        </span>
      </a>

      <div class="info">
        <a class="info-item c1" href="#">
          <span class="i-tile"><svg class="mi"><use href="#pin"/></svg></span>
          <span class="i-txt"><span class="i-lab">Visit Us</span><span class="i-val">Anna Nagar, Chennai</span></span>
        </a>
        <span class="i-div"></span>
        <a class="info-item c2" href="tel:+919876543210">
          <span class="i-tile"><svg class="mi"><use href="#ph"/></svg></span>
          <span class="i-txt"><span class="i-lab">Call Us</span><span class="i-val">+91 98765 43210</span></span>
        </a>
        <span class="i-div"></span>
        <a class="info-item c3" href="mailto:hello@aahadecorevents.com">
          <span class="i-tile"><svg class="mi"><use href="#ml"/></svg></span>
          <span class="i-txt"><span class="i-lab">Email Us</span><span class="i-val">hello@aahadecorevents.com</span></span>
        </a>
      </div>

      <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="dw">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <!-- TIER 3 -->
  <div class="tier-nav">
    <div class="wrap nav-in">
      <a class="mini" href="#" aria-hidden="true" tabindex="-1">
        <svg viewBox="0 0 64 64">
          <g transform="translate(32 32)">
            <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#C34BE8"/>
            <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#079BE5" transform="rotate(72)"/>
            <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#00A875" transform="rotate(144)"/>
            <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#FFD21F" transform="rotate(216)"/>
            <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#F0441D" transform="rotate(288)"/>
          </g>
          <circle cx="32" cy="32" r="8.6" fill="#fff"/><circle cx="32" cy="32" r="4" fill="#FFD21F"/>
        </svg>
        <span class="mn">Aaha <span>Decor Events</span></span>
      </a>

      <nav class="nav" aria-label="Primary">
        <ul>
          <li class="nav-item"><a class="nav-link active" href="#" aria-current="page">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>

          <!-- EVENTS -->
          <li class="nav-item has-drop">
            <button class="nav-link toggler" aria-expanded="false" aria-haspopup="true">Events
              <svg class="mi car"><use href="#cv"/></svg></button>
            <div class="drop"><div class="wrap"><div class="mega">
              <div class="mega-grid">
                <div class="m-col">
                  <h3 class="m-head"><i class="d-pu"></i>Weddings &amp; Ceremonies</h3>
                  <a class="m-link" href="#">Wedding &amp; Reception <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Engagement <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">House Warming Ceremony <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Puberty Ceremony <svg class="mi"><use href="#ar"/></svg></a>
                </div>
                <div class="m-col">
                  <h3 class="m-head"><i class="d-or"></i>Private Celebrations</h3>
                  <a class="m-link" href="#">Birthday Party <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Anniversary / Private Parties <svg class="mi"><use href="#ar"/></svg></a>
                </div>
                <div class="m-col">
                  <h3 class="m-head"><i class="d-bl"></i>Corporate &amp; Community</h3>
                  <a class="m-link" href="#">Corporate Events <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Temple / Social Events <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Annual / School Day Function <svg class="mi"><use href="#ar"/></svg></a>
                </div>
                <aside class="m-feat">
                  <div class="f-visual"><span class="f-chip">Signature</span></div>
                  <h4>The Grand Wedding Collection</h4>
                  <p>Mandap, stage, florals, lighting and hospitality — curated end‑to‑end.</p>
                  <div class="f-list">
                    <span><svg class="mi"><use href="#ck"/></svg>Dedicated event manager</span>
                    <span><svg class="mi"><use href="#ck"/></svg>3D décor preview</span>
                  </div>
                  <a class="f-btn" href="#">Book a free visit <svg class="mi"><use href="#ar"/></svg></a>
                </aside>
              </div>
              <div class="m-foot">
                <span>Not sure which package suits you? <b>Our planners will guide you.</b></span>
                <span class="fl">
                  <a href="tel:+919876543210"><svg class="mi"><use href="#ph"/></svg>+91 98765 43210</a>
                  <a href="#"><svg class="mi"><use href="#wa"/></svg>Chat on WhatsApp</a>
                  <a href="#">View Gallery <svg class="mi"><use href="#ar"/></svg></a>
                </span>
              </div>
            </div></div></div>
          </li>

          <!-- SERVICES -->
          <li class="nav-item has-drop">
            <button class="nav-link toggler" aria-expanded="false" aria-haspopup="true">Our Services
              <svg class="mi car"><use href="#cv"/></svg></button>
            <div class="drop"><div class="wrap"><div class="mega">
              <div class="mega-grid">
                <div class="m-col">
                  <h3 class="m-head"><i class="d-gr"></i>Décor &amp; Design</h3>
                  <a class="m-link" href="#">Flower Decoration <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Stage Decoration <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Infrastructure &amp; Furniture <svg class="mi"><use href="#ar"/></svg></a>
                </div>
                <div class="m-col">
                  <h3 class="m-head"><i class="d-go"></i>Sound, Light &amp; Show</h3>
                  <a class="m-link" href="#">DJ Parties <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Light &amp; Sounds <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Entertainment <svg class="mi"><use href="#ar"/></svg></a>
                </div>
                <div class="m-col">
                  <h3 class="m-head"><i class="d-pu"></i>Guest Experience</h3>
                  <a class="m-link" href="#">Hair Style &amp; Makeup <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Photography &amp; Videography <svg class="mi"><use href="#ar"/></svg></a>
                  <a class="m-link" href="#">Catering <svg class="mi"><use href="#ar"/></svg></a>
                </div>
                <aside class="m-feat">
                  <div class="f-visual" style="background:linear-gradient(135deg,#F0441D,#FFD21F 55%,#00A875)">
                    <span class="f-chip">All‑in‑one</span></div>
                  <h4>One Team. Every Detail Covered.</h4>
                  <p>Bundle décor, lighting, catering and photography into one custom package.</p>
                  <div class="f-list">
                    <span><svg class="mi"><use href="#ck"/></svg>Single point of contact</span>
                    <span><svg class="mi"><use href="#ck"/></svg>Transparent pricing</span>
                  </div>
                  <a class="f-btn" href="#">Build my package <svg class="mi"><use href="#ar"/></svg></a>
                </aside>
              </div>
              <div class="m-foot">
                <span>Serving <b>Chennai &amp; surrounding districts</b> · 500+ events delivered</span>
                <span class="fl">
                  <a href="mailto:hello@aahadecorevents.com"><svg class="mi"><use href="#ml"/></svg>hello@aahadecorevents.com</a>
                  <a href="#">Download brochure <svg class="mi"><use href="#ar"/></svg></a>
                </span>
              </div>
            </div></div></div>
          </li>

          <li class="nav-item"><a class="nav-link" href="#">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
        </ul>
      </nav>

      <div class="acts">
        <a class="icon-btn" href="#" aria-label="Chat on WhatsApp"><svg class="mi"><use href="#wa"/></svg></a>
        <a class="cta" href="#">Plan Your Event <span class="pill"><svg class="mi"><use href="#ar"/></svg></span></a>
      </div>
    </div>
  </div>

 </div>
 <div class="line" aria-hidden="true"></div>
</header>

<!-- MOBILE DRAWER -->
<div class="ov" id="ov"></div>
<aside class="dw" id="dw" aria-hidden="true" aria-label="Mobile menu">
  <div class="dw-h">
    <div class="logo">
      <span class="mark" style="width:40px;height:40px">
        <svg viewBox="0 0 64 64"><g transform="translate(32 32)">
          <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#C34BE8"/>
          <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#079BE5" transform="rotate(72)"/>
          <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#00A875" transform="rotate(144)"/>
          <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#FFD21F" transform="rotate(216)"/>
          <ellipse cx="0" cy="-14" rx="7" ry="13" fill="#F0441D" transform="rotate(288)"/></g>
          <circle cx="32" cy="32" r="8.6" fill="#fff"/><circle cx="32" cy="32" r="4" fill="#FFD21F"/></svg>
      </span>
      <span class="l-txt"><span class="l-name" style="font-size:17px">Aaha <span>Decor Events</span></span>
        <span class="l-tag">Your Vision, Our Expertise</span></span>
    </div>
    <button class="dw-x" id="dwx" aria-label="Close menu"><svg class="mi"><use href="#xx"/></svg></button>
  </div>

  <nav class="dw-n" aria-label="Mobile primary">
    <a class="dw-l active" href="#">Home</a>
    <a class="dw-l" href="#">About Us</a>

    <div class="acc">
      <button class="acc-b" aria-expanded="false">Events <svg class="mi car"><use href="#cv"/></svg></button>
      <div class="acc-p"><div class="acc-i"><div class="sub">
        <h5>Weddings &amp; Ceremonies</h5>
        <a href="#">Wedding &amp; Reception</a><a href="#">Engagement</a>
        <a href="#">House Warming Ceremony</a><a href="#">Puberty Ceremony</a>
        <h5>Private Celebrations</h5>
        <a href="#">Birthday Party</a><a href="#">Anniversary / Private Parties</a>
        <h5>Corporate &amp; Community</h5>
        <a href="#">Corporate Events</a><a href="#">Temple / Social Events</a>
        <a href="#">Annual / School Day Function</a>
      </div></div></div>
    </div>

    <div class="acc">
      <button class="acc-b" aria-expanded="false">Our Services <svg class="mi car"><use href="#cv"/></svg></button>
      <div class="acc-p"><div class="acc-i"><div class="sub">
        <h5>Décor &amp; Design</h5>
        <a href="#">Flower Decoration</a><a href="#">Stage Decoration</a><a href="#">Infrastructure &amp; Furniture</a>
        <h5>Sound, Light &amp; Show</h5>
        <a href="#">DJ Parties</a><a href="#">Light &amp; Sounds</a><a href="#">Entertainment</a>
        <h5>Guest Experience</h5>
        <a href="#">Hair Style &amp; Makeup</a><a href="#">Photography &amp; Videography</a><a href="#">Catering</a>
      </div></div></div>
    </div>

    <a class="dw-l" href="#">Gallery</a>
    <a class="dw-l" href="#">Blog</a>
    <a class="dw-l" href="#">Contact Us</a>
  </nav>

  <div class="dw-f">
    <a class="cta" href="#">Get a Quote <span class="pill"><svg class="mi"><use href="#ar"/></svg></span></a>
    <div class="dw-c">
      <a href="tel:+919876543210"><svg class="mi"><use href="#ph"/></svg>+91 98765 43210</a>
      <a href="mailto:hello@aahadecorevents.com"><svg class="mi"><use href="#ml"/></svg>hello@aahadecorevents.com</a>
      <a href="#"><svg class="mi"><use href="#pin"/></svg>Anna Nagar, Chennai</a>
    </div>
  </div>
</aside>

<!-- DEMO -->
<main id="main">
  <section class="hero"><div class="wrap">
    <span class="eyebrow"><i></i>Chennai's Premium Event Designers</span>
    <h1>Crafting Celebrations That Feel <em>Effortlessly Grand</em></h1>
    <p>Weddings, receptions, corporate galas and private parties — designed, decorated and delivered with flawless detail.</p>
  </div></section>
  <section class="filler"><div class="wrap">↑ Scroll — the top bar &amp; brand row fold away into a compact sticky nav with the mini logo.</div></section>
  <section class="filler" style="background:var(--light)"><div class="wrap">© Aaha Decor Events — Your Vision, Our Expertise</div></section>
</main>

<script>
/* sticky condense */
const hdr=document.getElementById('hdr');
const sync=()=>hdr.classList.toggle('pinned',window.scrollY>60);
sync();addEventListener('scroll',sync,{passive:true});

/* mega menus: hover + click + keyboard + scrim */
const items=[...document.querySelectorAll('.has-drop')],scrim=document.getElementById('scrim');
const on =()=>document.body.classList.add('mega-on');
const off=()=>document.body.classList.remove('mega-on');
const closeAll=x=>{items.forEach(i=>{if(i!==x){i.classList.remove('open');
  i.querySelector('.toggler').setAttribute('aria-expanded','false');}}); if(!x) off();};
items.forEach(i=>{
  const b=i.querySelector('.toggler');
  i.addEventListener('mouseenter',on);
  i.addEventListener('mouseleave',()=>{if(!i.classList.contains('open'))off();});
  b.addEventListener('click',e=>{e.preventDefault();
    const o=!i.classList.contains('open');closeAll(i);i.classList.toggle('open',o);
    b.setAttribute('aria-expanded',String(o));o?on():off();});
  i.addEventListener('focusin',on);
  i.addEventListener('focusout',e=>{if(!i.contains(e.relatedTarget)){i.classList.remove('open');
    b.setAttribute('aria-expanded','false');off();}});
});
scrim.addEventListener('click',()=>closeAll());
document.addEventListener('click',e=>{if(!e.target.closest('.has-drop'))closeAll();});

/* drawer */
const dw=document.getElementById('dw'),ov=document.getElementById('ov'),bg=document.getElementById('burger');
const openD=()=>{dw.classList.add('on');ov.classList.add('on');dw.setAttribute('aria-hidden','false');
  bg.setAttribute('aria-expanded','true');document.body.style.overflow='hidden';};
const closeD=()=>{dw.classList.remove('on');ov.classList.remove('on');dw.setAttribute('aria-hidden','true');
  bg.setAttribute('aria-expanded','false');document.body.style.overflow='';};
bg.onclick=openD; ov.onclick=closeD; document.getElementById('dwx').onclick=closeD;
dw.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeD));
document.querySelectorAll('.acc-b').forEach(b=>b.onclick=()=>{
  const a=b.parentElement,o=a.classList.toggle('open');b.setAttribute('aria-expanded',String(o));});
addEventListener('keydown',e=>{if(e.key==='Escape'){closeAll();closeD();}});
</script>
</body>
</html>
