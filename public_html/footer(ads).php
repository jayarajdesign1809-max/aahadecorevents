<footer class="wpo-site-footer-s5">
    <div class="wpo-upper-footer">
        <div class="container">
            <div class="row" align="center">

                <div class="col col-lg-12 col-md-12 col-sm-12 col-12">
                    <center>

                        <h3 style="color:#ffffff;">Contact Us</h3>
                        <br>

                     <a href="#">
                        <img src="images/logo.jpg" alt="Aaha Decor Events" title="Best Wedding Planner in chennai" width="180">
                    </a>
                        <br><br>

                        <p style="color:#ffffff;">
                            <i class="fa fa-phone"></i>
                            &nbsp;<a class="text-white" href="tel:+917897444744">+91 78974 44744</a>
                        </p>
                        
                        <p style="color:#ffffff;">
                            <i class="fa fa-envelope"></i>
                            &nbsp;<a class="text-white" href="mailto:info@aahadecorevents.com">info@aahadecorevents.com</a>
                        </p>


                        <h3 style="color:#ffffff;">Follow Us</h3>
                        <br>

                        <a href="https://www.facebook.com/people/Aaha-Decor-Events/61569338400510/" target="_blank">
                            <i class="fa-brands fa-facebook" style="color:#f5c26b;"></i>
                        </a>
                        &nbsp;&nbsp;&nbsp;
                        <a href="https://www.instagram.com/aahadecorevents/" target="_blank">
                            <i class="fa-brands fa-instagram" style="color:#f5c26b;"></i>
                        </a>
                        &nbsp;&nbsp;&nbsp;
                        <a href="https://www.youtube.com/@aahadecorevents" target="_blank">
                            <i class="fa-brands fa-youtube" style="color:#f5c26b;"></i>
                        </a>
                        &nbsp;&nbsp;&nbsp;
                        <a href="https://www.linkedin.com/company/aaha-decor-events/posts/" target="_blank">
                            <i class="fa-brands fa-linkedin" style="color:#f5c26b;"></i>
                        </a>
                        &nbsp;&nbsp;&nbsp;
                        <a href="http://in.pinterest.com/aahadecorevents1/" target="_blank">
                            <i class="fa-brands fa-pinterest" style="color:#f5c26b;"></i>
                        </a>

                    </center>
                </div>

            </div>
        </div>
    </div>
</footer>



</div>
<!-- end of page-wrapper -->

<!-- All JavaScript files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/modernizr.custom.js"></script>
<script src="assets/js/jquery-plugin-collection.js"></script>
<script src="assets/js/gsap-active.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/3d-swiper.js"></script>



  <!-- Snow Container -->
  <div class="snow-container"></div>

  <!-- Snow Script -->
<script>
const snowContainer = document.querySelector('.snow-container');

function createSnowflake() {
  const snow = document.createElement('div');
  snow.classList.add('snow');

  // Random size
  const size = Math.random() * 10 + 6; // 6px to 16px
  snow.style.width = size + 'px';
  snow.style.height = size + 'px';

  // Random horizontal position
  snow.style.left = Math.random() * 100 + 'vw';

  // Random falling speed
  snow.style.animationDuration = Math.random() * 10 + 10 + 's';

  // Random opacity
  snow.style.opacity = Math.random() * 0.5 + 0.3;

  snowContainer.appendChild(snow);

  // Remove after it falls
  setTimeout(() => snow.remove(), 22000);
}

// Slow and soft snowfall
setInterval(createSnowflake, 600);
</script>



</body>
</html>



