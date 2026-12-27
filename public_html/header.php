<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Google Font: Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link rel="icon" type="image/jpeg" href="images/favicon.jpg">
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet"
  />

  <style>
    /* ========================================
       CSS RESET & VARIABLES
    ======================================== */

    *,
    *::before,
    *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --blue: #079be5;
      --purple: #c34be8;
      --orange-red: #f0441d;
      --golden-yellow: #ffd21f;
      --green: #00a875;
      --charcoal: #292929;
      --white: #ffffff;
      --light-bg: #f8f9fc;

      --gradient-line: linear-gradient(
        90deg,
        var(--purple),
        var(--blue),
        var(--green),
        var(--golden-yellow),
        var(--orange-red)
      );

      --shadow-header: 0 2px 20px rgba(0, 0, 0, 0.06);

      --transition-smooth:
        all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
      font-family: "Poppins", sans-serif;
      background-color: var(--light-bg);
      color: var(--charcoal);
      -webkit-font-smoothing: antialiased;
    }

    body.menu-open {
      overflow: hidden;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    ul {
      list-style: none;
    }


    /* ========================================
       TOP CONTACT BAR
    ======================================== */

    .top-bar {
      background-color: var(--charcoal);
      color: var(--white);
      font-size: 0.78rem;
      font-weight: 400;
      letter-spacing: 0.3px;
      padding: 7px 0;
      position: relative;
      z-index: 1001;
    }

    .top-bar .container {
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;

      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .top-bar-left {
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .top-bar-left a {
      color: var(--white);
      transition: var(--transition-smooth);

      display: flex;
      align-items: center;
      gap: 6px;
    }

    .top-bar-left a:hover {
      color: var(--golden-yellow);
    }

    .top-bar-right {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .top-bar-right a {
      color: var(--white);
      transition: var(--transition-smooth);
      font-size: 0.85rem;
    }

    .top-bar-right a:hover {
      color: var(--golden-yellow);
      transform: translateY(-1px);
    }

    .top-bar-icon {
      font-size: 0.85rem;
    }


    /* ========================================
       MAIN HEADER
    ======================================== */

    .main-header {
      background-color: var(--white);
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: var(--shadow-header);
    }

    .header-inner {
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;

      display: flex;
      align-items: center;
      justify-content: space-between;

      height: 90px;
      gap: 20px;
    }


    /* ========================================
       GRADIENT LINE
    ======================================== */

    .gradient-line {
      height: 4px;
      width: 100%;
      background: var(--gradient-line);
    }


    /* ========================================
       YOUR LOGO
    ======================================== */

    .logo {
      display: flex;
      align-items: center;
      flex-shrink: 0;
      line-height: 0;
    }

    .main-logo {
      width: 300px;
      height: auto;
      max-height: 76px;

      display: block;

      object-fit: contain;
    }


    /* ========================================
       NAVIGATION
    ======================================== */

    .main-nav {
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .main-nav > li {
      position: relative;
    }

    .main-nav > li > a {
      display: flex;
      align-items: center;
      gap: 4px;

      padding: 10px 16px;

      font-size: 0.88rem;
      font-weight: 500;

      color: var(--charcoal);

      border-radius: 8px;

      transition: var(--transition-smooth);

      white-space: nowrap;
    }

    .main-nav > li > a:hover,
    .main-nav > li > a.active {
      color: var(--blue);
      background-color: rgba(7, 155, 229, 0.06);
    }

    .main-nav > li > a .arrow {
      font-size: 0.6rem;
      transition: transform 0.3s ease;
      margin-top: 1px;
    }

    .main-nav > li:hover > a .arrow {
      transform: rotate(180deg);
    }


    /* ========================================
       DROPDOWN
    ======================================== */

    .dropdown {
      position: absolute;

      top: calc(100% + 12px);
      left: 50%;

      transform:
        translateX(-50%)
        translateY(8px);

      min-width: 260px;

      background: var(--white);

      border-radius: 14px;

      box-shadow:
        0 12px 40px rgba(0, 0, 0, 0.1),
        0 2px 8px rgba(0, 0, 0, 0.04);

      padding: 10px 0;

      opacity: 0;
      visibility: hidden;

      transition:
        all 0.3s
        cubic-bezier(0.4, 0, 0.2, 1);

      border: 1px solid rgba(0, 0, 0, 0.04);

      z-index: 999;
    }

    .dropdown::before {
      content: "";

      position: absolute;

      top: -8px;
      left: 50%;

      transform: translateX(-50%) rotate(45deg);

      width: 16px;
      height: 16px;

      background: var(--white);

      border-radius: 3px;

      border-top: 1px solid rgba(0, 0, 0, 0.04);
      border-left: 1px solid rgba(0, 0, 0, 0.04);
    }

    .main-nav > li::after {
      content: "";

      position: absolute;

      top: 100%;
      left: 0;

      width: 100%;
      height: 16px;
    }

    .main-nav > li:hover .dropdown {
      opacity: 1;
      visibility: visible;

      transform:
        translateX(-50%)
        translateY(0);
    }

    .dropdown li a {
      display: flex;
      align-items: center;
      gap: 10px;

      padding: 10px 20px;

      font-size: 0.84rem;
      font-weight: 400;

      color: #555;

      transition: var(--transition-smooth);

      position: relative;
    }

    .dropdown li a::before {
      content: "";

      width: 6px;
      height: 6px;

      border-radius: 50%;

      background: #ddd;

      transition: var(--transition-smooth);

      flex-shrink: 0;
    }

    .dropdown li a:hover {
      color: var(--blue);

      background: rgba(7, 155, 229, 0.04);

      padding-left: 26px;
    }

    .dropdown li a:hover::before {
      background: var(--blue);

      box-shadow:
        0 0 0 3px rgba(7, 155, 229, 0.12);
    }


    /* ========================================
       CTA BUTTON
    ======================================== */

    .header-cta {
      flex-shrink: 0;
    }

    .cta-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;

      gap: 8px;

      padding: 12px 28px;

      background:
        linear-gradient(
          135deg,
          var(--orange-red),
          #e83a15
        );

      color: var(--white);

      font-family: "Poppins", sans-serif;

      font-size: 0.88rem;
      font-weight: 600;

      border: none;
      border-radius: 50px;

      cursor: pointer;

      transition: var(--transition-smooth);

      box-shadow:
        0 4px 15px
        rgba(240, 68, 29, 0.3);

      white-space: nowrap;

      position: relative;
      overflow: hidden;
    }

    .cta-btn::before {
      content: "";

      position: absolute;
      inset: 0;

      background:
        linear-gradient(
          135deg,
          #e83a15,
          var(--orange-red)
        );

      opacity: 0;

      transition: opacity 0.3s ease;

      border-radius: 50px;
    }

    .cta-btn:hover {
      transform: translateY(-2px);

      box-shadow:
        0 8px 25px
        rgba(240, 68, 29, 0.4);
    }

    .cta-btn:hover::before {
      opacity: 1;
    }

    .cta-btn span {
      position: relative;
      z-index: 1;
    }

    .cta-btn .arrow-icon {
      transition: transform 0.3s ease;
      font-size: 1rem;
    }

    .cta-btn:hover .arrow-icon {
      transform: translateX(3px);
    }


    /* ========================================
       MOBILE HAMBURGER
    ======================================== */

    .hamburger {
      display: none;

      flex-direction: column;
      gap: 5px;

      cursor: pointer;

      padding: 8px;

      z-index: 1101;

      background: var(--white);

      border: none;

      position: relative;

      -webkit-tap-highlight-color: transparent;
    }

    .hamburger span {
      display: block;

      width: 26px;
      height: 2.5px;

      background: var(--charcoal);

      border-radius: 4px;

      transition: var(--transition-smooth);
    }

    .hamburger.active span:nth-child(1) {
      transform:
        rotate(45deg)
        translate(5px, 5px);
    }

    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
      transform:
        rotate(-45deg)
        translate(6px, -6px);
    }

    .hamburger:focus {
      outline: none;
    }


    /* ========================================
       MOBILE OVERLAY
    ======================================== */

    .mobile-overlay {
      display: none;

      position: fixed;

      inset: 0;

      background:
        rgba(0, 0, 0, 0.4);

      z-index: 999;

      opacity: 0;

      transition: opacity 0.3s ease;
    }

    .mobile-overlay.active {
      opacity: 1;
    }


    /* ========================================
       MOBILE CTA
    ======================================== */

    .mobile-cta {
      display: none;
    }


    /* ========================================
       RESPONSIVE 1100px
    ======================================== */

    @media (max-width: 1100px) {

      .main-nav > li > a {
        padding: 10px 10px;
        font-size: 0.82rem;
      }

      .main-logo {
        width: 260px;
      }

      .cta-btn {
        padding: 10px 20px;
        font-size: 0.82rem;
      }

    }


    /* ========================================
       RESPONSIVE 960px
    ======================================== */

    @media (max-width: 960px) {

      .hamburger {
        display: flex;
      }

      .mobile-overlay {
        display: block;
        pointer-events: none;
      }

      .mobile-overlay.active {
        pointer-events: auto;
      }


      /* Mobile side menu */

      .main-nav {
        position: fixed;

        top: 0;
        right: 0;

        width: min(340px, 88vw);

        height: 100dvh;
        min-height: 100vh;

        background: var(--white);

        flex-direction: column;

        align-items: stretch;
        justify-content: flex-start;

        padding: 84px 16px 30px;

        gap: 4px;

        overflow-x: hidden;
        overflow-y: auto;

        -webkit-overflow-scrolling: touch;

        transform: translateX(100%);

        transition:
          transform 0.35s
          cubic-bezier(0.4, 0, 0.2, 1);

        box-shadow:
          -10px 0 35px
          rgba(0, 0, 0, 0.14);

        z-index: 1050;

        visibility: hidden;
      }

      .main-nav.open {
        transform: translateX(0);
        visibility: visible;
      }

      .main-nav > li {
        width: 100%;
        position: relative;
      }

      .main-nav > li > a {
        width: 100%;

        min-height: 48px;

        padding: 13px 14px;

        font-size: 0.94rem;

        border-radius: 8px;

        justify-content: space-between;

        color: #111;
      }

      .main-nav > li > a:hover,
      .main-nav > li > a.active {
        color: var(--blue);

        background-color:
          rgba(7, 155, 229, 0.06);
      }

      .main-nav > li > a .arrow {
        margin-left: auto;

        transition:
          transform 0.25s ease;
      }

      .main-nav > li.dropdown-open > a .arrow {
        transform: rotate(180deg);
      }


      /* Mobile dropdown */

      .dropdown {
        position: static;

        width: 100%;

        min-width: 0;

        transform: none !important;

        box-shadow: none;

        border: 0;

        border-radius: 8px;

        background: #f7f9fb;

        padding: 0 !important;

        margin: 0 !important;

        opacity: 1;

        visibility: visible;

        max-height: 0;

        overflow: hidden;

        transition:
          max-height 0.3s ease;
      }

      .dropdown::before {
        display: none;
      }

      .main-nav > li::after {
        display: none;
      }

      .main-nav >
      li.dropdown-open >
      .dropdown {
        max-height: 700px;

        padding: 5px 0 !important;
      }

      .dropdown li {
        width: 100%;
      }

      .dropdown li a {
        width: 100%;

        min-height: 42px;

        padding:
          10px 16px
          10px 28px;

        font-size: 0.84rem;

        color: #444;
      }

      .dropdown li a:hover {
        padding-left: 32px;

        background:
          rgba(7, 155, 229, 0.05);
      }


      /* Hide desktop CTA */

      .header-cta {
        display: none;
      }


      /* Mobile CTA */

      .main-nav .mobile-cta {
        display: block;

        margin-top: 18px;

        padding: 0 0 12px;
      }

      .main-nav .mobile-cta .cta-btn {
        width: 100%;

        min-height: 48px;

        justify-content: center;

        padding: 13px 24px;
      }

    }


    /* ========================================
       RESPONSIVE 600px
    ======================================== */

    @media (max-width: 600px) {

      .top-bar {
        padding: 6px 0;
      }

      .top-bar .container {
        padding: 0 15px;
      }

      .top-bar-left {
        gap: 12px;
        font-size: 0.68rem;
      }

      .top-bar-right {
        display: none;
      }


      .header-inner {
        height: 72px;
        padding: 0 15px;
        gap: 10px;
      }


      /* Logo size on mobile */

      .main-logo {
        width: 215px;
        max-width: 68vw;
        max-height: 58px;
        height: auto;
      }


      .hamburger {
        padding: 7px;
      }

      .hamburger span {
        width: 25px;
      }

    }


    /* ========================================
       SMALL MOBILE
    ======================================== */

    @media (max-width: 400px) {

      .main-logo {
        width: 190px;
        max-width: 65vw;
      }

      .header-inner {
        height: 68px;
      }

    }

  </style>
</head>


<body>


  <!-- ==========================================
       TOP CONTACT BAR
  =========================================== -->

  <div class="top-bar">

    <div class="container">

      <div class="top-bar-left">

        <a href="tel:+917897444744">
          <span class="top-bar-icon">📞</span>
          +91 7897444744
        </a>

        <a href="mailto:info@aahadecorevents.com">
          <span class="top-bar-icon">✉️</span>
          info@aahadecorevents.com
        </a>

      </div>


      <!--<div class="top-bar-right">-->

      <!--  <a-->
      <!--    href="#"-->
      <!--    aria-label="Facebook"-->
      <!--  >-->
      <!--    📘-->
      <!--  </a>-->

      <!--  <a-->
      <!--    href="#"-->
      <!--    aria-label="Instagram"-->
      <!--  >-->
      <!--    📸-->
      <!--  </a>-->

      <!--  <a-->
      <!--    href="#"-->
      <!--    aria-label="YouTube"-->
      <!--  >-->
      <!--    🎬-->
      <!--  </a>-->

      <!--  <a-->
      <!--    href="#"-->
      <!--    aria-label="WhatsApp"-->
      <!--  >-->
      <!--    💬-->
      <!--  </a>-->

      <!--</div>-->

    </div>

  </div>



  <!-- ==========================================
       MAIN HEADER
  =========================================== -->

  <header class="main-header">


    <!-- Gradient Line -->

    <div class="gradient-line"></div>


    <div class="header-inner">


      <!-- =====================================
           YOUR ACTUAL LOGO IMAGE
      ====================================== -->

      <a
        href="/"
        class="logo"
        aria-label="Aaha Decor Events Home"
      >

        <img
          src="https://www.aahadecorevents.com/images/logo.jpg"
          alt="Aaha Decor Events"
          class="main-logo"
        />

      </a>


      <!-- =====================================
           NAVIGATION
      ====================================== -->

      <ul
        class="main-nav"
        id="mainNav"
      >


        <!-- HOME -->

        <li>

          <a
            href="#"
            class="active"
          >
            Home
          </a>

        </li>


        <!-- ABOUT -->

        <!--<li>-->

        <!--  <a href="#">-->
        <!--    About Us-->
        <!--  </a>-->

        <!--</li>-->



        <!-- =================================
             EVENTS DROPDOWN
        ================================== -->

        <li>

          <a href="#">

            Events

            <span class="arrow">
              ▼
            </span>

          </a>


          <ul class="dropdown">

            <li>
              <a href="wedding-planners-in-chennai.php">
                Wedding &amp; Reception
              </a>
            </li>

            <li>
              <a href="engagement-planners-in-chennai.php">
                Engagement
              </a>
            </li>

            <li>
              <a href="corporate-event-management-in-chennai.php">
                Corporate Events
              </a>
            </li>

            <li>
              <a href="birthday-event-planners-in-chennai.php">
                Birthday Party
              </a>
            </li>

            <li>
              <a href="anniversary-event-planners-in-chennai.php">
                Anniversary / Private Parties
              </a>
            </li>

            <li>
              <a href="house-warming-decoration-in-chennai.php">
                House Warming Ceremony
              </a>
            </li>

            <li>
              <a href="temple-and-social-event-planners-in-chennai.php">
                Temple / Social Events
              </a>
            </li>

            <li>
              <a href="school-event-organizer-in-chennai.php">
                Annual / School Day Function
              </a>
            </li>

            <li>
              <a href="baby-shower-event-planners-in-chennai.php">
                Baby Shower (Seemantham)
              </a>
            </li>

            <li>
              <a href="puberty-function-stage-decoration-in-chennai.php">
                Puberty Ceremony
              </a>
            </li>

          </ul>

        </li>



        <!-- =================================
             SERVICES DROPDOWN
        ================================== -->

        <!--<li>-->

        <!--  <a href="#">-->

        <!--    Our Services-->

        <!--    <span class="arrow">-->
        <!--      ▼-->
        <!--    </span>-->

        <!--  </a>-->


        <!--  <ul class="dropdown">-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Flower Decoration-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Stage Decoration-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        DJ Parties-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Light &amp; Sounds-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Entertainment-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Hair Style &amp; Makeup-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Photography &amp; Videography-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Infrastructure &amp; Furniture-->
        <!--      </a>-->
        <!--    </li>-->

        <!--    <li>-->
        <!--      <a href="#">-->
        <!--        Catering-->
        <!--      </a>-->
        <!--    </li>-->

        <!--  </ul>-->

        <!--</li>-->



        <!-- GALLERY -->

        <li>
          <a href="#">
            Gallery
          </a>
        </li>


        <!-- BLOG -->

        <li>
          <a href="#">
            Blog
          </a>
        </li>


        <!-- CONTACT -->

        <li>
          <a href="contact-us.php">
            Contact Us
          </a>
        </li>



        <!-- =================================
             MOBILE CTA
        ================================== -->

        <li class="mobile-cta">

          <a
            href="contact-us.php"
            class="cta-btn"
          >

            <span>
              Get a Quote
            </span>

            <span class="arrow-icon">
              →
            </span>

          </a>

        </li>


      </ul>



      <!-- =====================================
           DESKTOP CTA
      ====================================== -->

      <div class="header-cta">

        <a
          href="contact-us.php"
          class="cta-btn"
        >

          <span>
            Get a Quote
          </span>

          <span class="arrow-icon">
            →
          </span>

        </a>

      </div>



      <!-- =====================================
           HAMBURGER
      ====================================== -->

      <button
        class="hamburger"
        id="hamburger"
        aria-label="Toggle menu"
        aria-expanded="false"
      >

        <span></span>
        <span></span>
        <span></span>

      </button>


    </div>

  </header>



  <!-- ==========================================
       MOBILE OVERLAY
  =========================================== -->

  <div
    class="mobile-overlay"
    id="mobileOverlay"
  ></div>



  <!-- ==========================================
       JAVASCRIPT
  =========================================== -->

  <script>

    document.addEventListener(
      "DOMContentLoaded",
      function () {


        const hamburger =
          document.getElementById(
            "hamburger"
          );


        const mainNav =
          document.getElementById(
            "mainNav"
          );


        const overlay =
          document.getElementById(
            "mobileOverlay"
          );


        const mobileCta =
          document.querySelector(
            ".mobile-cta"
          );


        const dropdownItems =
          document.querySelectorAll(
            ".main-nav > li"
          );


        const MOBILE_BREAKPOINT = 960;



        /* =====================================
           CHECK MOBILE
        ===================================== */

        function isMobile() {

          return (
            window.innerWidth <=
            MOBILE_BREAKPOINT
          );

        }



        /* =====================================
           CLOSE DROPDOWN
        ===================================== */

        function closeDropdown(item) {

          const dropdown =
            item.querySelector(
              ":scope > .dropdown"
            );


          item.classList.remove(
            "dropdown-open"
          );


          if (dropdown) {

            dropdown.style.maxHeight =
              "0px";

          }

        }



        /* =====================================
           OPEN DROPDOWN
        ===================================== */

        function openDropdown(item) {

          const dropdown =
            item.querySelector(
              ":scope > .dropdown"
            );


          if (!dropdown) return;


          item.classList.add(
            "dropdown-open"
          );


          dropdown.style.maxHeight =
            "none";


          const height =
            dropdown.scrollHeight;


          dropdown.style.maxHeight =
            height + "px";

        }



        /* =====================================
           CLOSE ALL DROPDOWNS
        ===================================== */

        function closeAllDropdowns(
          exceptItem = null
        ) {

          dropdownItems.forEach(
            function (item) {

              if (item !== exceptItem) {

                closeDropdown(item);

              }

            }
          );

        }



        /* =====================================
           CLOSE MOBILE MENU
        ===================================== */

        function closeMenu() {

          mainNav.classList.remove(
            "open"
          );


          hamburger.classList.remove(
            "active"
          );


          hamburger.setAttribute(
            "aria-expanded",
            "false"
          );


          overlay.classList.remove(
            "active"
          );


          document.body.classList.remove(
            "menu-open"
          );


          closeAllDropdowns();

        }



        /* =====================================
           OPEN MOBILE MENU
        ===================================== */

        function openMenu() {

          mainNav.classList.add(
            "open"
          );


          hamburger.classList.add(
            "active"
          );


          hamburger.setAttribute(
            "aria-expanded",
            "true"
          );


          overlay.classList.add(
            "active"
          );


          document.body.classList.add(
            "menu-open"
          );

        }



        /* =====================================
           HAMBURGER CLICK
        ===================================== */

        hamburger.addEventListener(
          "click",
          function () {

            if (
              mainNav.classList.contains(
                "open"
              )
            ) {

              closeMenu();

            } else {

              openMenu();

            }

          }
        );



        /* =====================================
           OVERLAY CLICK
        ===================================== */

        overlay.addEventListener(
          "click",
          closeMenu
        );



        /* =====================================
           MOBILE DROPDOWNS
        ===================================== */

        dropdownItems.forEach(
          function (item) {

            const link =
              item.children[0];


            const dropdown =
              item.querySelector(
                ":scope > .dropdown"
              );


            if (
              !link ||
              !dropdown
            ) {
              return;
            }



            link.addEventListener(
              "click",
              function (event) {

                if (!isMobile()) {
                  return;
                }


                event.preventDefault();

                event.stopPropagation();


                const alreadyOpen =
                  item.classList.contains(
                    "dropdown-open"
                  );


                closeAllDropdowns(item);


                if (alreadyOpen) {

                  closeDropdown(item);

                } else {

                  openDropdown(item);

                }

              }
            );

          }
        );



        /* =====================================
           NORMAL MOBILE LINKS
        ===================================== */

        mainNav
          .querySelectorAll(
            ":scope > li"
          )
          .forEach(
            function (item) {

              const link =
                item.children[0];


              const dropdown =
                item.querySelector(
                  ":scope > .dropdown"
                );


              if (
                link &&
                !dropdown
              ) {

                link.addEventListener(
                  "click",
                  function () {

                    if (isMobile()) {

                      closeMenu();

                    }

                  }
                );

              }

            }
          );



        /* =====================================
           MOBILE CTA
        ===================================== */

        if (mobileCta) {

          const cta =
            mobileCta.querySelector(
              "a"
            );


          if (cta) {

            cta.addEventListener(
              "click",
              function () {

                if (isMobile()) {

                  closeMenu();

                }

              }
            );

          }

        }



        /* =====================================
           RESIZE
        ===================================== */

        function handleResize() {

          if (isMobile()) {

            if (mobileCta) {

              mobileCta.style.display =
                "block";

            }

          } else {

            if (mobileCta) {

              mobileCta.style.display =
                "none";

            }


            closeMenu();


            dropdownItems.forEach(
              function (item) {

                const dropdown =
                  item.querySelector(
                    ":scope > .dropdown"
                  );


                if (dropdown) {

                  dropdown.style.maxHeight =
                    "";

                }

              }
            );

          }

        }



        window.addEventListener(
          "resize",
          handleResize
        );


        window.addEventListener(
          "orientationchange",
          handleResize
        );



        /* =====================================
           RECALCULATE OPEN DROPDOWN
        ===================================== */

        window.addEventListener(
          "resize",
          function () {

            if (!isMobile()) {
              return;
            }


            dropdownItems.forEach(
              function (item) {

                if (
                  item.classList.contains(
                    "dropdown-open"
                  )
                ) {

                  const dropdown =
                    item.querySelector(
                      ":scope > .dropdown"
                    );


                  if (dropdown) {

                    dropdown.style.maxHeight =
                      "none";


                    dropdown.style.maxHeight =
                      dropdown.scrollHeight +
                      "px";

                  }

                }

              }
            );

          }
        );



        /* =====================================
           INITIALIZE
        ===================================== */

        handleResize();


      }
    );

  </script>

</body>
</html>