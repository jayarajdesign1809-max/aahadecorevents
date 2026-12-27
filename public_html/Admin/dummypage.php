
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
    $servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
    $username = "u836698313_jayaraj";  // Found in your panel
    $password = "Jayaraj@0606"; // You need to check this in your hosting panel
    $database = "u836698313_aahadecorevent"; // Found in your panel

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    $Thispagename=basename($_SERVER['PHP_SELF']);
    $explodepagename=explode('.php',$Thispagename);
    
    $selectquery = "SELECT COUNT(id) AS total FROM duplicatepage WHERE status=1 and pagename='$explodepagename[0]' ";
    $result = $conn->query($selectquery);
    $countrow = $result->fetch_assoc();
    if($countrow['total']==0)
    {
        echo " no page found !!";
        die();
    }

    $Getpagedetailsqry = "SELECT id,pagename,pagetitle,pagedescription,blogtitle,blogcontent FROM duplicatepage WHERE status=1 and pagename='$explodepagename[0]' ";
    $Getpagedetailssql = $conn->query($Getpagedetailsqry);
    $row = $Getpagedetailssql->fetch_assoc();    
   
    if($row['pagetitle']=='')
    {
        echo "No Page Found";
        die();
    }
    
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="wpOceans">
    <link rel="shortcut icon" type="image/png" href="images/favicon.jpg">
    <title><?=$row['pagetitle']?></title>
    <meta name="description" content="<?=$row['pagedescription']?>">
    <link rel="canonical" href="https://www.aahadecorevents.com/<?=$row['pagename']?>.php" />
    <link href="assets/css/themify-icons.css" rel="stylesheet">
    <link href="assets/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/css/flaticon.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/animate.css" rel="stylesheet">
    <link href="assets/css/owl.carousel.css" rel="stylesheet">
    <link href="assets/css/owl.theme.css" rel="stylesheet">
    <link href="assets/css/slick.css" rel="stylesheet">
    <link href="assets/css/slick-theme.css" rel="stylesheet">
    <link href="assets/css/swiper.min.css" rel="stylesheet">
    <link href="assets/css/nice-select.css" rel="stylesheet">
    <link href="assets/css/owl.transitions.css" rel="stylesheet">
    <link href="assets/css/magnific-popup.css" rel="stylesheet">
    <link href="assets/css/jquery.fancybox.css" rel="stylesheet">
    <link href="assets/css/odometer-theme-default.css" rel="stylesheet">
    <link href="assets/css/jquery-ui.css" rel="stylesheet">
    <link href="assets/sass/style.css" rel="stylesheet">
    <link href="assets/sass/home-default.css" rel="stylesheet">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-K14KFC6EJN"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-K14KFC6EJN');
</script>

</head>


<body>


<!--HEADER STARTS-->
    <?php include 'header.php' ?>
<!--HEADER ENDS-->


<!-- start wpo-page-title -->
<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2 class="twinkle-star-regular">Wedding Planners</h2>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
    <div class="frame-shape-1 wow fadeInLeftSlow" data-wow-duration="1200ms"><img src="assets/images/slider/invitation-shape-1.png" alt="Storytelling watercolor pink rose, left corner"></div>
    <div class="frame-shape-2 wow fadeInRightSlow" data-wow-duration="1200ms"><img src="assets/images/slider/invitation-shape-2.png" alt="Inspiring watercolor pink rose, right corner"></div>
</section>
<!-- end page-title -->




 <!-- start of wpo-hero-section -->
        <section class="wpo-hero-section">
            <h2 class="hidden">hidden</h2>
            <div class="container-fluid">
                <div class="row">
                    <div class="wpo-hero-items owl-carousel">
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h1.jpg" alt="">
                            </div>
                        </div>
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h2.jpg" alt="">
                            </div>
                        </div>
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h3.jpg" alt="">
                            </div>
                        </div>
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h4.jpg" alt="">
                            </div>
                        </div>
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h5.jpg" alt="">
                            </div>
                        </div>
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h6.jpg" alt="">
                            </div>
                        </div>
                        <div class="wpo-hero-item">
                            <div class="wpo-hero-img">
                                <img src="assets/images/slider/h7.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of wpo-hero-section-->
        
        <!-- start wpo-about-section -->
        <section class="wpo-about-section">
            <div class="container">
                <div class="wpo-about-wrap">
                    <div class="row align-items-center">
                        <div class="col-xl-4 col-lg-4 col-md-12 col-12">
                            <div class="wpo-about-img wow fadeInLeftSlow" data-wow-duration="1600ms">
                                <div class="about-right-img">
                                    <img src="assets/images/about/img-1.jpg" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-7 col-md-12 col-12">
                            <div class="wpo-about-text wow fadeInUp" data-wow-duration="1600ms">
                                
                                  <h2><?=$row['blogtitle']?></h2>
                                <p><?=$row['blogcontent']?></p>

                             <div class="text-left mt-4">
                          <a class="theme-btn btn btn-primary px-4 py-2" href="contact-us.php">Contact Us</a>
                      </div>
                              
                              
                               </div>
                                    <div class="about-sign">
                                        <img src="assets/images/about/signature.png" alt="">
                               
                            </div>
                        </div>
                        
                        
                        <div class="col-xl-1 col-lg-1 col-md-12 col-12">
                            <div class="about-social wow fadeInRightSlow" data-wow-duration="1600ms">
                                <ul>
                                    <li>
                                        <a href="#">
                                            <i class="ti-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="ti-twitter-alt"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="ti-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="ti-pinterest"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end Service-section -->
        <!-- start wpo-fun-fact-section -->
        <section class="wpo-fun-fact-section pt-120">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-fun-fact-grids clearfix">
                            <div class="grid">
                                <div class="info">
                                    <div class="flower"><img src="assets/images/funfact/1.svg" alt=""></div>
                                    <h3><span class="odometer" data-count="3210">00</span>+</h3>
                                    <p>Happy Couples</p>
                                </div>
                            </div>
                            <div class="grid">
                                <div class="info">
                                    <div class="flower"><img src="assets/images/funfact/2.svg" alt=""></div>
                                    <h3><span class="odometer" data-count="230">00</span>+</h3>
                                    <p>Location</p>
                                </div>
                            </div>
                            <div class="grid">
                                <div class="info">
                                    <div class="flower"><img src="assets/images/funfact/3.svg" alt=""></div>
                                    <h3><span class="odometer" data-count="3325">00</span>+</h3>
                                    <p>Wedding</p>
                                </div>
                            </div>
                            <div class="grid">
                                <div class="info">
                                    <div class="flower"><img src="assets/images/funfact/4.svg" alt=""></div>
                                    <h3><span class="odometer" data-count="526">00</span>+</h3>
                                    <p>Decoration</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end wpo-fun-fact-section -->

        <!-- start wpo-service-section -->
        <section class="wpo-service-section section-padding" id="Service">
            <div class="container">
                <div class="wpo-section-title">
                    <h4 class="poort-text poort-in-right">Our Services</h4>
                    <h2 class="poort-text poort-in-right">What We Offer For You</h2>
                </div>
                <div class="wpo-service-wrap">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-service-img">
                                    <img src="assets/images/service/img-1.jpg" alt="">
                                </div>
                                <div class="wpo-service-text">
                                    <h3>Decorations</h3>
                                    <p>Stunning decor that brings charm and elegance to your special event.</p>
                                    <a href="service-single.html" class="more">Read More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-service-item wow fadeInUp" data-wow-duration="1200ms">
                                <div class="wpo-service-img">
                                    <img src="assets/images/service/img-2.jpg" alt="">
                                </div>
                                <div class="wpo-service-text">
                                    <h3>Event Planning</h3>
                                    <p>Expert event planning ensures a flawless and memorable celebration.</p>
                                    <a href="service-single.html" class="more">Read More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-service-item wow fadeInUp" data-wow-duration="1400ms">
                                <div class="wpo-service-img">
                                    <img src="assets/images/service/img-3.jpg" alt="">
                                </div>
                                <div class="wpo-service-text">
                                    <h3>Photography</h3>
                                    <p>Artistic photography capturing every precious moment with perfection.</p>
                                    <a href="service-single.html" class="more">Read More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-service-item wow fadeInUp" data-wow-duration="1600ms">
                                <div class="wpo-service-img">
                                    <img src="assets/images/service/img-4.jpg" alt="">
                                </div>
                                <div class="wpo-service-text">
                                    <h3>Bridal Makeup</h3>
                                    <p>Perfect bridal makeup for a glamorous and picture-perfect wedding.</p>
                                    <a href="service-single.html" class="more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end Service-section -->

        <!-- start wpo-portfolio-section -->
        <section class="wpo-portfolio-section-s6">
            <div class="container-fluid">
                <div class="sortable-gallery">
                    <div class="gallery-filters"></div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="portfolio-grids gallery-container clearfix">
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/42.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">Jack & Rose</a></h4>
                                            <span>Chaina - Sep 2019</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/43.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">Jenifer & Harry</a></h4>
                                            <span>Austria- Jan 2019</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/44.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">Miller & Aiyana</a></h4>
                                            <span>Japan - Oct 2020</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/45.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">James & Amelia</a></h4>
                                            <span>Canada - May 2024</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="middle-content-wrap">
                                        <img src="assets/images/portfolio/white.jpg" alt="">
                                        <div class="wpo-section-title">
                                            <h4 class="poort-text poort-in-right">Our Amazing Work</h4>
                                            <h2 class="poort-text poort-in-right">Featured Wedding Story</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/46.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">Lucas & Mia</a></h4>
                                            <span>Singapore - May 2024</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/47.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">Jane & Peter</a></h4>
                                            <span>Singapore - 16 May 2024</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/49.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">Miller & Tuna</a></h4>
                                            <span>Singapore - 16 May 2024</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/images/portfolio/48.jpg" alt="">
                                        <div class="portfolio-content">
                                            <h4><a href="portfolio-single.html">William & Mone</a></h4>
                                            <span>Singapore - 16 May 2024</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- end container -->
        </section>
        <!-- end wpo-portfolio-section -->

        <!-- start wpo-team-section -->
        <section class="wpo-team-section">
            <div class="container">
                <div class="wpo-section-title">
                    <h4 class="poort-text poort-in-right">Our Team</h4>
                    <h2 class="poort-text poort-in-right">Awesome Organizers</h2>
                </div>
                <div class="wpo-team-wrap">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-team-item wow fadeInUp" data-wow-duration="1200ms">
                                <div class="team-img-wrap">
                                    <div class="wpo-team-img">
                                        <img src="assets/images/team/img-1.jpg" alt="">
                                    </div>
                                </div>
                                <div class="wpo-team-text">
                                    <h3><a href="team-single.html">Jenny Wilson</a></h3>
                                    <span>Dress Designer</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-team-item wow fadeInUp" data-wow-duration="1400ms">
                                <div class="team-img-wrap">
                                    <div class="wpo-team-img">
                                        <img src="assets/images/team/img-2.jpg" alt="">
                                    </div>
                                </div>
                                <div class="wpo-team-text">
                                    <h3><a href="team-single.html">Robert Fox</a></h3>
                                    <span>Wedding Planner</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-team-item wow fadeInUp" data-wow-duration="1600ms">
                                <div class="team-img-wrap">
                                    <div class="wpo-team-img">
                                        <img src="assets/images/team/img-3.jpg" alt="">
                                    </div>
                                </div>
                                <div class="wpo-team-text">
                                    <h3><a href="team-single.html">Annette Black</a></h3>
                                    <span>Planner</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-team-item wow fadeInUp" data-wow-duration="1800ms">
                                <div class="team-img-wrap">
                                    <div class="wpo-team-img">
                                        <img src="assets/images/team/img-4.jpg" alt="">
                                    </div>
                                </div>
                                <div class="wpo-team-text">
                                    <h3><a href="team-single.html">Jerome Bell</a></h3>
                                    <span>Assistant</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-team-section -->

        <!--Start wpo-testimonial-section-->
        <section class="wpo-testimonial-section section-padding">
            <div class="container-fluid">
                <div class="wpo-testimonial-wrap">
                    <div class="row justify-content-center">
                        <div class="col col-xl-6 col-lg-8 col-12 wow fadeInUp" data-wow-duration="1700ms">
                            <div class="wpo-testimonial-items">
                                <div class="wpo-testimonial-active">
                                    <div class="wpo-testimonial-item">
                                        <div class="wpo-testimonial-text">
                                            <i class="ti-quote-right"></i>
                                            <p>Varius aenean fringilla consectetur adipiscing felis, lectus. Id eros, porta quam quis proin non vulputate lacinia imperdiet. Mus ut amet tortor iEros, sed at semper sed in tempor ultrices sed. Id sem nulla quisque vel duiscoue necrd.</p>
                                            <div class="wpo-testimonial-text-btm">
                                                <h3>Marlin & Williamson</h3>
                                                <span>Wedding- 23.05.2024</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="wpo-testimonial-item">
                                        <div class="wpo-testimonial-text">
                                            <i class="ti-quote-right"></i>
                                            <p>Varius aenean fringilla consectetur adipiscing felis, lectus. Id eros, porta quam quis proin non vulputate lacinia imperdiet. Mus ut amet tortor iEros, sed at semper sed in tempor ultrices sed. Id sem nulla quisque vel duiscoue necrd.</p>
                                            <div class="wpo-testimonial-text-btm">
                                                <h3>Rihanna & William</h3>
                                                <span>Wedding- 08.12.2024</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="wpo-testimonial-item">
                                        <div class="wpo-testimonial-text">
                                            <i class="ti-quote-right"></i>
                                            <p>Varius aenean fringilla consectetur adipiscing felis, lectus. Id eros, porta quam quis proin non vulputate lacinia imperdiet. Mus ut amet tortor iEros, sed at semper sed in tempor ultrices sed. Id sem nulla quisque vel duiscoue necrd.</p>
                                            <div class="wpo-testimonial-text-btm">
                                                <h3>Sarah & Daniel</h3>
                                                <span>Wedding- 12.08.2024</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End wpo-testimonial-section-->

        <!-- start wpo-product-section -->
        <section class="wpo-product-section section-padding">
            <div class="container">
                <div class="wpo-section-title">
                    <h4 class="poort-text poort-in-right">Our Shop</h4>
                    <h2 class="poort-text poort-in-right">Special Products For You</h2>
                </div>
                <div class="wpo-product-wrap">
                    <div class="row">
                        <div class="col col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-product-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="product-img-wrap">
                                    <div class="wpo-product-img">
                                        <img src="assets/images/product/1.jpg" alt="">
                                        <ul>
                                            <li><a href="wishlist.html"><i class="fi flaticon-heart"></i></a></li>
                                            <li><a href="cart.html">Add To Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="wpo-product-text">
                                    <h3><a href="shop-single.html">Stylish Designer Gown</a></h3>
                                    <ul>
                                        <li>$912.00</li>
                                        <li>$800.00</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-product-item wow fadeInUp" data-wow-duration="1200ms">
                                <div class="product-img-wrap">
                                    <div class="wpo-product-img">
                                        <img src="assets/images/product/2.jpg" alt="">
                                        <ul>
                                            <li><a href="wishlist.html"><i class="fi flaticon-heart"></i></a></li>
                                            <li><a href="cart.html">Add To Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="wpo-product-text">
                                    <h3><a href="shop-single.html">Wedding Shoes</a></h3>
                                    <ul>
                                        <li>$800.00</li>
                                        <li>$750.00</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-product-item wow fadeInUp" data-wow-duration="1400ms">
                                <div class="product-img-wrap">                           
                                    <div class="wpo-product-img">
                                        <img src="assets/images/product/3.jpg" alt="">
                                        <ul>
                                            <li><a href="wishlist.html"><i class="fi flaticon-heart"></i></a></li>
                                            <li><a href="cart.html">Add To Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="wpo-product-text">
                                    <h3><a href="shop-single.html">Weeding Cake</a></h3>
                                    <ul>
                                        <li>$150.00</li>
                                        <li>$100.00</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-product-item wow fadeInUp" data-wow-duration="1600ms">
                                <div class="product-img-wrap">
                                    <div class="wpo-product-img">
                                        <img src="assets/images/product/4.jpg" alt="">
                                        <ul>
                                            <li><a href="wishlist.html"><i class="fi flaticon-heart"></i></a></li>
                                            <li><a href="cart.html">Add To Cart</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="wpo-product-text">
                                    <h3><a href="shop-single.html">Flower Bouquets</a></h3>
                                    <ul>
                                        <li>$360.00</li>
                                        <li>$320.00</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- end container -->
        </section>
        <!-- end wpo-product-section -->

        <!-- start of wpo-contact-section -->
        <section class="wpo-contact-section-s8 section-padding"
            style="background: url(./assets/images/contact/bg.jpg) no-repeat center center;  background-size: cover;">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col col-lg-12 col-md-12 col-12">
                        <div class="wpo-contact-section-wrapper wow fadeInLeftSlow" data-wow-duration="1400ms">
                            <div class="wpo-contact-section-inner">
                                <div class="wpo-contact-form-area">
                                    <div class="wpo-section-title">
                                        <h2>Make an Inquiry</h2>
                                    </div>
                                    <form method="post" class="contact-validation-active" id="contact-form-main">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-12">
                                                <input type="text" class="form-control" name="name" id="name"
                                                    placeholder="Name">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-12">
                                                <input type="email" class="form-control" name="email" id="email"
                                                    placeholder="Email">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-12">
                                                <input type="text" class="form-control" name="phone" id="phone"
                                                    placeholder="Phone">
                                            </div>
                                            <div class="date col-lg-6 col-md-6 col-12">
                                                <input class="form-control" name="date" autocomplete="off" type="text"
                                                    id="datepicker" placeholder="Wedding Date">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-12">
                                                <select name="guest" class="form-control">
                                                    <option disabled="disabled" selected>Number Of Guests</option>
                                                    <option>01</option>
                                                    <option>02</option>
                                                    <option>03</option>
                                                    <option>04</option>
                                                    <option>05</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-12">
                                                <select name="meal" class="form-control last">
                                                    <option disabled="disabled" selected>Meal Preferences</option>
                                                    <option>Chicken Soup</option>
                                                    <option>Motton Kabab</option>
                                                    <option>Chicken BBQ</option>
                                                    <option>Mix Salad</option>
                                                    <option>Beef Ribs </option>
                                                </select>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-12">
                                                <div class="fullwidth">
                                                    <textarea class="form-control" name="note" id="note"
                                                        placeholder="Your Note..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-area">
                                            <button type="submit" class="theme-btn">Send An Inquiry</button>
                                            <div id="c-loader">
                                                <i class="ti-reload"></i>
                                            </div>
                                        </div>
                                        <div class="clearfix error-handling-messages">
                                            <div id="success">Thank you</div>
                                            <div id="error"> Error occurred while sending email. Please try again later.
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of wpo-contact-section -->

        <!-- start wpo-pricing-section -->
        <section class="wpo-pricing-section section-padding">
            <div class="container">
                <div class="wpo-section-title">
                    <h4 class="poort-text poort-in-right">Best Pricing</h4>
                    <h2 class="poort-text poort-in-right">Choose Your Packages</h2>
                </div>
                <div class="wpo-pricing-wrap">
                    <div class="row">
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-pricing-item wow fadeInUp" data-wow-duration="1200ms">
                                <div class="wpo-pricing-item-inner">
                                    <div class="wpo-pricing-top">
                                        <div class="wpo-pricing-text">
                                            <h4>Basic Package</h4>
                                            <h2><small>$</small>150<span>/Monthly</span></h2>
                                        </div>
                                    </div>
                                    <div class="wpo-pricing-bottom">
                                        <div class="wpo-pricing-bottom-text">
                                            <ul>
                                                <li>Stylish makeup for bride.</li>
                                                <li>Top label arrengement</li>
                                                <li>Amazing meal & breakfast</li>
                                                <li>Full body Polish</li>
                                                <li>Manicure Pedicure</li>
                                            </ul>
                                            <a class="theme-btn" href="pricing.html">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-pricing-item wow fadeInUp" data-wow-duration="1400ms">
                                <div class="wpo-pricing-item-inner">
                                    <div class="wpo-pricing-top">
                                        <div class="wpo-pricing-text">
                                            <h4>Standard Package</h4>
                                            <h2><small>$</small>500<span>/Monthly</span></h2>
                                        </div>
                                    </div>
                                    <div class="wpo-pricing-bottom">
                                        <div class="wpo-pricing-bottom-text">
                                            <ul>
                                                <li>Stylish makeup for bride.</li>
                                                <li>Top label arrengement</li>
                                                <li>Amazing meal & breakfast</li>
                                                <li>Full body Polish</li>
                                                <li>Manicure Pedicure</li>
                                            </ul>
                                            <a class="theme-btn" href="pricing.html">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="shape-1"><img src="assets/images/pricing/shape-1.svg" alt=""></div>
                                <div class="shape-2"><img src="assets/images/pricing/shape-2.svg" alt=""></div>
                            </div>
                        </div>
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-pricing-item wow fadeInUp" data-wow-duration="1600ms">
                                <div class="wpo-pricing-item-inner">
                                    <div class="wpo-pricing-top">
                                        <div class="wpo-pricing-text">
                                            <h4>Luxary Package</h4>
                                            <h2><small>$</small>750<span>/Monthly</span></h2>
                                        </div>
                                    </div>
                                    <div class="wpo-pricing-bottom">
                                        <div class="wpo-pricing-bottom-text">
                                            <ul>
                                                <li>Stylish makeup for bride.</li>
                                                <li>Top label arrengement</li>
                                                <li>Amazing meal & breakfast</li>
                                                <li>Full body Polish</li>
                                                <li>Manicure Pedicure</li>
                                            </ul>
                                            <a class="theme-btn" href="pricing.html">Choose Plan</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- start wpo-pricing-section -->


        <!-- start wpo-blog-section -->
        <section class="wpo-blog-section-s3 soft-bg3 section-padding">
            <div class="container">
                <div class="wpo-section-title">
                    <h4 class="poort-text poort-in-right">Latest News</h4>
                    <h2 class="poort-text poort-in-right">Our Latest Wedding News</h2>
                </div>
                <div class="wpo-blog-items">
                    <div class="row">
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-blog-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-blog-img">
                                    <img src="assets/images/blog/img-1.jpg" alt="">
                                </div>
                                <div class="wpo-blog-content">
                                    <ul>
                                        <li>By <a href="blog-single.html">Robertson Doe</a></li>
                                        <li>25 Sep 2024</li>
                                    </ul>
                                    <h2><a href="blog.html">Best Wedding Gown For Your Dream Day</a></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-blog-item wow fadeInUp" data-wow-duration="1200ms">
                                <div class="wpo-blog-img">
                                    <img src="assets/images/blog/img-2.jpg" alt="">
                                </div>
                                <div class="wpo-blog-content">
                                    <ul>
                                        <li>By <a href="blog-single.html">David Luis</a></li>
                                        <li>23 Sep 2024</li>
                                    </ul>
                                    <h2><a href="blog.html">You Must Need a Great Photographer</a></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-blog-item wow fadeInUp" data-wow-duration="1400ms">
                                <div class="wpo-blog-img">
                                    <img src="assets/images/blog/img-3.jpg" alt="">
                                </div>
                                <div class="wpo-blog-content">
                                    <ul>
                                        <li>By <a href="blog-single.html">Aliana de</a></li>
                                        <li>21 Sep 2024</li>
                                    </ul>
                                    <h2><a href="blog.html">Top 10 Wedding Bouquet Arranging Idea </a>
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-blog-section -->
        <!-- start wpo-partners-section -->
        <section class="wpo-partners-section section-padding">
            <h2 class="hidden">Partners</h2>
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="partner-grids partners-slider owl-carousel">
                            <div class="grid">
                                <img src="assets/images/partners/1.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/2.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/3.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/4.png" alt>
                            </div>
                            <div class="grid">
                                <img src="assets/images/partners/5.png" alt>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-partners-section-->



<!-- start of wpo-contact-section -->
<section class="wpo-contact-section-s4" id="rsvp">
    <div class="wpo-contact-section-inner section-padding"
        style="background: url(assets/images/rsvp/bg.jpg) no-repeat center center;  background-size: cover;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col col-xl-8 col-lg-8 col-md-8 col-12">
                    <div class="wpo-contact-section-wrapper">
                        <div class="wpo-contact-form-area">
                            <div class="">
                                <h3 class="mb-3">Your Perfect Event Starts Here!</h3>
                                <p class="mb-4">Get in touch with our expert planners to make your vision a reality.Contact us today to start planning your perfect celebration.</p>
                                <a style="text-align: left;" class="theme-btn" href="contact-us.php">contact us Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end of wpo-contact-section -->



        



<!--FOOTER STARTS-->
    <?php include 'footer.php' ?>
<!--FOOTER ENDS-->