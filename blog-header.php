
<!--<div class="social_icon4">-->
<!--    <a class="" href="https://www.facebook.com/people/Aaha-Decor-Events/61569338400510/" target="_blank"><i style="line-height:33px;" class="fa-brands fa-facebook facebook4"></i></a><br>-->
<!--    <a class="" href="https://x.com/Aahadecorevents" target="_blank"><i style="line-height:33px;" class="fa-brands fa-x-twitter twitter4"></i></a><br>-->
<!--    <a class="" href="https://www.instagram.com/aahadecorevents/" target="_blank"><i style="line-height:33px;" class="fa-brands fa-instagram instagram4"></i></a><br>-->
<!--    <a class="" href="https://www.linkedin.com/company/aaha-decor-events/posts/" target="_blank"><i style="line-height:33px;"  class="fa-brands fa-linkedin linkedin4"></i></a><br>-->
<!--    <a class="" href="https://www.youtube.com/@aahadecorevents" target="_blank"><i style="line-height:33px;" class="fa-brands fa-youtube youtube4"></i></a><br>-->
<!--    <a class="" href="http://in.pinterest.com/aahadecorevents1/" target="_blank"><i style="line-height:33px;" class="fa-brands fa-pinterest pinterest4"></i></a>-->
<!--</div>-->
  



<!-- MODAL POPUP STARTS-->
<!-- Modal Structure -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header bg-gold">
    <h3 class="modal-title" id="contactModalLabel">Have an Event in Mind?</h3>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body bg-img">

<div class="row">




<div class="col-md-6">
  <div id="popupSlider" class="carousel slide" data-bs-ride="carousel">
    
    <!-- Indicators (optional) -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#popupSlider" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#popupSlider" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#popupSlider" data-bs-slide-to="2"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://aahadecorevents.com/images/pop.jpg" class="img-fluid w-100" alt="Wedding Event Planners in Chennai">
      </div>
      <!--<div class="carousel-item">-->
      <!--  <img src="images/popup.jpg" class="img-fluid w-100" alt="Stage Decoration Chennai">-->
      <!--</div>-->
      <!--<div class="carousel-item">-->
      <!--  <img src="images/about-2.jpg" class="img-fluid w-100" alt="Aaha Decor Events Wedding">-->
      <!--</div>-->
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#popupSlider" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#popupSlider" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

  </div>
</div>




<div class="col-md-6 bg-white">

<p>Please, Fill out the form below, and we’ll get back to you....</p>

<form id="headerForm" action="mail.php" method="post">
  <div class="mb-3">
    <input type="text" name="name" class="form-control" id="header_name" placeholder="Name" required oninput="limitCharacters_header_name(this,25)">
  </div>

  <div class="mb-3">
    <input type="tel" name="phone" class="form-control" id="phone_validation_aa" placeholder="Phone Number" required onchange="validateMobilenew()">
  </div>

  <div class="mb-3">
    <input type="email" name="email" class="form-control" id="email_id_validation1" placeholder="Email" required onchange="validateEmailnew()">
  </div>

  <div class="mb-3">
     <input type="text" class="form-control" name="event" id="event" placeholder="Event Type*" >

    </div>
    
  <div class="mb-3">
        <input type="text" class="form-control" name="service" id="service" placeholder="Location" >
    </div>

  <div class="mb-3">
    <textarea class="form-control" name="message" id="message_header" rows="4" placeholder="Tell us about your event…" required oninput="limitCharacters_new(this, 250)"></textarea>
  </div>
  <input type="hidden" name="page" value="Website PupUp">
  <input type="hidden" name="recaptcha_token" id="recaptcha_token_header">

  <input type="submit" class="theme-btn" value="Send Message">
</form>

<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>
<script>
document.getElementById('headerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    grecaptcha.ready(function() {
        grecaptcha.execute('6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st', {action: 'submit'}).then(function(token) {
            document.getElementById('recaptcha_token_header').value = token;
            document.getElementById('headerForm').submit();
        });
    });
});
</script>


</div>

</div>

</div>

</div>
</div>
</div>
<!-- MODAL POPUP ENDS -->


<a href="https://api.whatsapp.com/send?phone=7897444744&amp;text=&amp;source=&amp;data=&amp;app_absent=" target="_blank">
    <img class="whatsapp-img" src="https://aahadecorevents.com/images/whatsapp.png" alt="Contact Aaha Decor Events on WhatsApp">
</a>


<!-- start page-wrapper -->
<div class="page-wrapper">

<!-- start preloader -->
<div class="preloader"></div>
<!-- end preloader -->

<!-- Start header -->
<header id="header">
  <div class="wpo-site-header wpo-header-style-1">
    <nav class="navigation navbar navbar-expand-lg navbar-light">
      <div class="container-fluid">

        <div class="row align-items-center w-100 mx-0">

          <!-- Mobile Menu Icon -->
          <div class="col-2 d-lg-none ps-2">
            <div class="mobail-menu">
              <button type="button" class="navbar-toggler open-btn" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar first-angle"></span>
                <span class="icon-bar middle-angle"></span>
                <span class="icon-bar last-angle"></span>
              </button>
            </div>
          </div>

          <!-- Logo -->
          <div class="col-8 col-lg-3 text-center text-lg-start">
            <div class="navbar-header">
              <a class="navbar-brand" href="index.php">
                <img src="https://aahadecorevents.com/images/logo.jpg" alt="Aaha Decor Events official logo">
              </a>
            </div>
          </div>

          <!-- Enquire Button (Mobile) -->
          <div class="col-2 d-lg-none p-0">
            <a href="https://aahadecorevents.com/contact-us.php" class="theme-btn p-2">Enquire</a>
          </div>

          <!-- Navbar Links -->
          <div class="col-12 col-lg-7">
            <div id="navbar" class="collapse navbar-collapse navigation-holder">
              <button class="menu-close d-lg-none"><i class="ti-close"></i></button>
              <ul class="nav navbar-nav mb-2 mb-lg-0 justify-content-lg-center">

                <li><a href="https://aahadecorevents.com/index.php">Home</a></li>
                <li><a href="https://aahadecorevents.com/about-us.php">About Us</a></li>

                <li class="menu-item-has-children">
                  <a href="#">Events <i class="fa fa-angle-down dropdown-icon  "></i></a>
                  <ul class="sub-menu">
                    <li><a href="https://aahadecorevents.com/wedding-planners-in-chennai.php">Wedding & Reception</a></li>
                    <li><a href="https://aahadecorevents.com/engagement-planners-in-chennai.php">Engagement</a></li>
                    <li><a href="https://aahadecorevents.com/corporate-event-management-in-chennai.php">Corporate Events</a></li>
                    <li><a href="https://aahadecorevents.com/birthday-event-planners-in-chennai.php">Birthday Party</a></li>
                    <li><a href="https://aahadecorevents.com/anniversary-event-planners-in-chennai.php">Anniversary/Private Parties</a></li>
                    <li><a href="https://aahadecorevents.com/house-warming-decoration-in-chennai.php">House Warming Ceremony</a></li>
                    <li><a href="https://aahadecorevents.com/temple-and-social-event-planners-in-chennai.php">Temple / Social Event</a></li>
                    <li><a href="https://aahadecorevents.com/school-event-organizer-in-chennai.php">Annual/School Day Function</a></li>
                    <li><a href="https://aahadecorevents.com/baby-shower-event-planners-in-chennai.php">Baby Shower (Seemantham)</a></li>
                    <li><a href="https://aahadecorevents.com/puberty-function-stage-decoration-in-chennai.php">Puberty Ceremony</a></li>
                  </ul>
                </li>

                <li class="menu-item-has-children">
                  <a href="#">Our Services <i class="fa fa-angle-down dropdown-icon "></i></a>
                  <ul class="sub-menu">
                    <li><a href="https://aahadecorevents.com/flower-decoration-services-in-chennai.php">Flower Decoration</a></li>
                    <li><a href="https://aahadecorevents.com/stage-decoration-services-in-chennai.php">Stage Decoration</a></li>
                    <li><a href="https://aahadecorevents.com/dj-services-in-chennai.php">DJ Parties</a></li>
                    <li><a href="https://aahadecorevents.com/light-and-sound-services-in-chennai.php">Light & Sounds</a></li>
                    <li><a href="https://aahadecorevents.com/event-entertainment-services-in-chennai.php">Entertainment</a></li>
                    <li><a href="https://aahadecorevents.com/bridal-makeup-artist-in-chennai.php">Hair Style & Makeup</a></li>
                    <li><a href="https://aahadecorevents.com/best-wedding-photographers-in-chennai.php">Photography & Videography</a></li>
                    <li><a href="https://aahadecorevents.com/event-furniture-services-in-chennai.php">Infrastructure & Furnitures</a></li>
                    <li><a href="https://aahadecorevents.com/best-catering-services-in-chennai.php">Catering</a></li>
                  </ul>
                </li>

                <li><a href="https://aahadecorevents.com/testimonials.php">Testimonials</a></li>
                <!--<li><a href="blog.php">Blog</a></li>-->
                <li><a href="https://aahadecorevents.com/wedding-gallery.php">Gallery</a></li>
                <li><a href="https://aahadecorevents.com/contact-us.php">Contact Us</a></li>

              </ul>
            </div>
          </div>

          <!-- Enquire Button (Desktop) -->
          <div class="col-lg-2 d-none d-lg-flex justify-content-start">
            <a href="https://aahadecorevents.com/contact-us.php" class="theme-btn">Enquire Now</a>
          </div>

        </div>

      </div>
    </nav>
  </div>
  <script>
//       function limitCharacters_header_name(textarea, maxChars) {
//           if (textarea.value.length > maxChars) {
//             textarea.value = textarea.value.substring(0, maxChars);
//           }
//           document.getElementById('header_name').textContent = textarea.value.length + ' / ' + maxChars;
//         }
//       function limitCharacters_new(textarea, maxChars) {
//           if (textarea.value.length > maxChars) {
//             textarea.value = textarea.value.substring(0, maxChars);
//           }
//           document.getElementById('message_header').textContent = textarea.value.length + ' / ' + maxChars;
//         }
//      function validateMobilenew() {
//       var mobile = document.getElementById("phone_validation_aa").value;

//       // Check if input is 10 digits and numeric
//       const pattern = /^[0-9]{10}$/;
//       if (!pattern.test(mobile)) {
//           document.getElementById("phone_validation_aa").value = '';
//           alert('Please enter valid mobile number');
          
//       }
      
//       return true;
//     }
//     function validateEmailnew() {
//       var email = document.getElementById("email_id_validation1").value;

//       // Simple regex for validating email
//       const pattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
// 4
//       if (!pattern.test(email)) {
//           alert('Please enter valid email id ');
//           document.getElementById("email_id_validation1").value='';
//         return false;
//       }
      
//       alert("Email is valid!");
//       return true;
//     }
// </script>



</header>
<!-- End header -->






