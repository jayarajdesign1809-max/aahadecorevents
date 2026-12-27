<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pagename=$_GET['citySlug'];

$servername = "localhost"; // Change if needed (e.g., your hosting might use a different DB host)
$username = "u836698313_jayaraj";  // Found in your panel
$password = "Jayaraj@0606"; // You need to check this in your hosting panel
$database = "u836698313_aahadecorevent"; // Found in your panel

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

    $selectquery = "SELECT COUNT(id) AS total FROM duplicatepage WHERE status=1 and pagename='$pagename' ";
    $result = $conn->query($selectquery);
    $countrow = $result->fetch_assoc();
    if($countrow['total']==0)
    {
        echo " no page found !!";
        die();
    }

    $Getpagedetailsqry = "SELECT id,pagename,pagetitle,pagedescription,blogtitle,blogcontent,pagetitle FROM duplicatepage WHERE status=1 and pagename='$pagename' ";
    $Getpagedetailssql = $conn->query($Getpagedetailsqry);
    $row = $Getpagedetailssql->fetch_assoc();    
   
    if($row['pagetitle']=='')
    {
        echo "No Page Found";
        die();
    }
    
    $getSlidderdata['image1']='';
    $getSlidderdata['image2']='';
    $getSlidderdata['image3']='';
    $getSlidderdata['image4']='';
    $getSlidderdata['image5']='';
    
    $getStorydata['image1']='';
    $getStorydata['image2']='';
    $getStorydata['image3']='';
    $getStorydata['image4']='';
    $getStorydata['image5']='';
    $getStorydata['image6']='';
    $getStorydata['image7']='';
    $getStorydata['image8']='';
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);
    
    $selecsliddertquery = "SELECT COUNT(id) AS total FROM slidderimage WHERE  id=1 ";
    $slidderresult = $conn->query($selecsliddertquery);
    $slidderrow = $slidderresult->fetch_assoc();
    
    if($slidderrow['total']>=1)
    {
        $slidderqry = "SELECT *  FROM slidderimage WHERE id=1 ";
        $slidderqry = $conn->query($slidderqry);
        $getSlidderdata = $slidderqry->fetch_assoc();
    
    }
    
    $selectstoryquery = "SELECT COUNT(id) AS total FROM storyimage limit 1 ";
    $storyresult = $conn->query($selectstoryquery);
    $storyrow = $storyresult->fetch_assoc();
    
    if($storyrow['total']>=1)
    {
        $storyqry = "SELECT *  FROM storyimage  limit 1";
        $storyqry = $conn->query($storyqry);
        $getStorydata = $storyqry->fetch_assoc();
    
    }
    
    $PAGENAME=ucfirst($row['pagename']);
    $pagetitle=ucfirst($row['pagetitle']);
    
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="wpOceans">
    <link rel="shortcut icon" type="image/png" href="images/favicon.jpg">   
    <title>Wedding Planners in <?=$row['pagetitle']?> - Aaha Decor Events</title>
    <meta name="description" content="<?=$row['pagedescription']?>">
    <link rel="canonical" href="https://www.aahadecorevents.com/wedding-planners-in-<?=$row['pagename']?>.php"/>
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

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-K14KFC6EJN"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-K14KFC6EJN');
</script>


<style>
</style>

</head>


<body>


<!--HEADER STARTS-->
    <?php include 'header.php' ?>
<!--HEADER ENDS-->



<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
   
    <div class="carousel-inner">
        
        <div class="carousel-item active">
             <?php
            if(!empty($getSlidderdata['image1']))
            {
                ?>
                 <img src="Admin/<?=$getSlidderdata['image1']?>" class="d-block w-100" alt="Wedding Planners in <?=$pagetitle?>">
                <?php
            }
            else {
                ?>
                <img src="/landing-page-img/1.jpg">
                <?php
            }
            ?>
        </div>
        
        <div class="carousel-item">
            <?php
            if(!empty($getSlidderdata['image2']))
            {
                ?>
                 <img src="Admin/<?=$getSlidderdata['image2']?>" class="d-block w-100" alt="Wedding Decor in <?=$pagetitle?>">
                <?php
            }
            else {
                ?>
                <img src="/landing-page-img/2.jpg">
                <?php
            }
            ?>
        </div>
        
     <div class="carousel-item">
          <?php
            if(!empty($getSlidderdata['image3']))
            {
                ?>
                 <img src="Admin/<?=$getSlidderdata['image3']?>" class="d-block w-100" alt="Wedding Organizers in <?=$pagetitle?>">
                <?php
            }
            else {
                ?>
                <img src="/landing-page-img/2.jpg">
                <?php
            }
            ?>
        </div>
        
        <div class="carousel-item">
             <?php
            if(!empty($getSlidderdata['image4']))
            {
                ?>
                 <img src="Admin/<?=$getSlidderdata['image4']?>" class="d-block w-100" alt="Marriage Event Planners in <?=$pagetitle?>">
                <?php
            }
            else {
                ?>
                <img src="/landing-page-img/1.jpg">
                <?php
            }
            ?>
        </div>
        
         <div class="carousel-item">
              <?php
            if(!empty($getSlidderdata['image5']))
            {
                ?>
                 <img src="Admin/<?=$getSlidderdata['image5']?>" class="d-block w-100" alt="Wedding Event Planners in <?=$pagetitle?>">
                <?php
            }
            else {
                ?>
                <img src="/landing-page-img/2.jpg">
                <?php
            }
            ?>
        </div>
        
        
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
    
</div>




 <!-- start wpo-about-section -->
<section class="wpo-about-section">
    <div class="container">
        <div class="wpo-about-wrap">
            <div class="row align-items-center">
                <div class="col-xl-4 col-lg-4">
                    <div class="wpo-about-img wow fadeInLeftSlow" data-wow-duration="1600ms">
                        <div class="about-right-img">
                            <img src="landing-page-img/img-1.jpg" alt="Wedding Event Management in <?=$pagetitle?>" title="Wedding Planners in <?=$pagetitle?>">
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-8 col-lg-8">
                    <div class="wpo-about-text wow fadeInUp" data-wow-duration="1600ms">
                        <h2 style="margin-bottom: 3px !important;"><?=$row['blogtitle']?></h2>
                        <p><?=$row['blogcontent']?></p>

                        <div class="text-left mt-4">
                          <a class="theme-btn btn btn-primary px-4 py-2" href="wedding-enquiry.php">Talk to a Planner →</a>
                       </div>
                     </div>
                       
                    <div class="about-sign">
                        <img src="assets/images/about/signature.png" alt="">
                   </div>
                    
                </div>
                
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end Service-section -->



<!-- start wpo-fun-fact-section -->
<section class="wpo-fun-fact-section">
<div class="container">
    <div class="row">
        <div class="col col-xs-12">
            <div class="wpo-fun-fact-grids clearfix">
                <div class="grid">
                    <div class="info">
                        <div class="flower"><img src="assets/images/funfact/1.svg" alt=""></div>
                        <h3><span class="odometer" data-count="800">00</span>+</h3>
                        <p>Happy Couples</p>
                    </div>
                </div>
                <div class="grid">
                    <div class="info">
                        <div class="flower"><img src="assets/images/funfact/2.svg" alt=""></div>
                        <h3><span class="odometer" data-count="140">00</span>+</h3>
                        <p>Location</p>
                    </div>
                </div>
                <div class="grid">
                    <div class="info">
                        <div class="flower"><img src="assets/images/funfact/3.svg" alt=""></div>
                        <h3><span class="odometer" data-count="950">00</span>+</h3>
                        <p>Wedding</p>
                    </div>
                </div>
                <div class="grid">
                    <div class="info">
                        <div class="flower"><img src="assets/images/funfact/4.svg" alt=""></div>
                        <h3><span class="odometer" data-count="500">00</span>+</h3>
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
            <!-- Wedding Planning -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-planning-services.jpg" alt="Wedding Event Management in <?=$pagetitle?>" title="Wedding Planning Services in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Wedding Planning</h3>
                        <p>End-to-end planning for a stress-free celebration.</p>
                    </div>
                </div>
            </div>

            <!-- Venue Selection -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1200ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-venue-selection.jpg" alt="Wedding Venue Selection in <?=$pagetitle?>" title="Wedding Venue selection in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Venue Selection</h3>
                        <p>Perfect venues that fit your vibe and budget.</p>
                    </div>
                </div>
            </div>

            <!-- Stage Decoration -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1400ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-stage-decoration.jpg" alt="Wedding Stage Decoration in <?=$pagetitle?>" title="Wedding Stage Decoration in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Stage Decoration</h3>
                        <p>Custom decor that matches your theme and style.</p>
                    </div>
                </div>
            </div>

            <!-- Catering -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1600ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-catering-services.jpg" alt="Wedding Catering Services in <?=$pagetitle?>" title="Wedding Catering Services in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Catering</h3>
                        <p>Delicious menus to delight every guest.</p>
                    </div>
                </div>
            </div>
        </div><br>

        <div class="row">
            <div class="col-lg-1 col-md-6 col-sm-6 col-12"></div>

            <!-- Photography & Videography -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-photography-videography.jpg" alt="Wedding Photographer & Videographer in <?=$pagetitle?>" title="Wedding Photography & Videography in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Photography & Videography</h3>
                        <p>Capturing every smile, tear, and moment.</p>
                    </div>
                </div>
            </div>

            <!-- Bridal Makeup -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-bridal-makeup.jpg" alt="Wedding Bridal Makeup Artist in <?=$pagetitle?>" title="wedding Braidal Makeup in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Bridal Makeup</h3>
                        <p>Flawless looks for your big day.</p>
                    </div>
                </div>
            </div>

            <!-- Entertainment -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                    <div class="wpo-service-img">
                        <img src="/landing-page-img/wedding-entertainment-services.jpg" alt="wedding Entertainment Services in <?=$pagetitle?>" title="Wedding Entertainment Services in <?=$pagetitle?>">
                    </div>
                    <div class="wpo-service-text">
                        <h3>Entertainment</h3>
                        <p>DJ mixes, live performances, and dance to keep the energy flowing!</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-1 col-md-6 col-sm-6 col-12"></div>
        </div>
    </div>
</div> <!-- end container -->
</section>
<!-- end Service-section -->

    
<!-- start wpo-portfolio-section -->
<section class="wpo-portfolio-section-s6" style=background-color:#F8F3F2;"">
    <div class="container-fluid">
        <div class="sortable-gallery">
            <div class="gallery-filters"></div>
            <br><br>
            <div class="row">
                <div class="col-lg-12">
                    <div class="portfolio-grids gallery-container clearfix">
                        <div class="grid">
                            <div class="img-holder">
                                <?php
                                if(!empty($getStorydata['image1']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image1']?>" alt="Wedding Stage Decorators in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/42.jpg">
                                    <?php
                                }
                                ?>
                               
                            </div>
                        </div>
                        
                        <div class="grid">
                            <div class="img-holder">
                                 <?php
                                if(!empty($getStorydata['image2']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image2']?>" alt="Best Wedding Planners in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/43.jpg">
                                    <?php
                                }
                                ?>
  
                            </div>
                        </div>
                    
                    
                        <div class="grid">
                            <div class="img-holder">
                                 <?php
                                if(!empty($getStorydata['image3']))
                                {
                                    ?>
                                    <img src="Admin/<?=$getStorydata['image3']?>" alt="Budget Wedding Planners in <?=$PAGENAME?>">
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <img src="assets/images/portfolio/44.jpg">
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="img-holder">
                                <?php
                                if(!empty($getStorydata['image4']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image4']?>" alt="Beach Wedding Planners in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/45.jpg">
                                    <?php
                                }
                                ?>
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
                                <?php
                                if(!empty($getStorydata['image5']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image5']?>" alt="Luxury Wedding Planners in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/46.jpg">
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="img-holder">
                                <?php
                                if(!empty($getStorydata['image6']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image6']?>" alt="Christian Wedding Planners in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/47.jpg">
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="img-holder">
                                <?php
                                if(!empty($getStorydata['image7']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image7']?>" alt="Destination Wedding Planners in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/49.jpg">
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                        <div class="grid">
                            <div class="img-holder">
                                <?php
                                if(!empty($getStorydata['image8']))
                                {
                                    ?>
                                     <img src="Admin/<?=$getStorydata['image8']?>" alt="Best Wedding Decorators in <?=$PAGENAME?>">
                                    <?php
                                }
                                else {
                                    ?>
                                    <img src="assets/images/portfolio/48.jpg">
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
          <div class="row">
        
        <div class="col-md-4"></div>
        
        <div class="col-md-4">
            <a style="width:100%; text-align:center;" class="theme-btn mt-4 w-100" href="wedding-gallery.php">View More Gallery</a>
        </div>
        
        </div>
        
        
    </div> <!-- end container -->
</section>
<!-- end wpo-portfolio-section -->



<!--WHY US STARTS-->
<div class="container mt-1 mb-5 why-choose-us text-center">
    <h2 class="text-center mb-5">Why Choose Us?</h2>
    <div class="row">
   
      <!-- Card 1 -->
      <div class="col-lg-3 col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-smile icon fa-3x mb-3 text-gold"></i>
            <h5 class="card-title">Personalized Themes</h5>
            <p class="card-text">Celebrate your love story with tailor-made decor, blending creativity and elegance for a truly unforgettable experience.</p>
          </div>
        </div>
      </div>
      
      <!-- Card 2 -->
      <div class="col-lg-3 col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-laptop-file icon fa-3x mb-3 text-gold"></i>
            <h5 class="card-title">Seamless Execution</h5>
            <p class="card-text">From planning to execution, we handle every detail with precision, ensuring a smooth, hassle-free celebration.</p>
          </div>
        </div>
      </div>

       <!-- Card 3 -->
      <div class="col-lg-3 col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-thumbs-up icon fa-3x mb-3 text-gold"></i>
            <h5 class="card-title">Expert Craftsmanship</h5>
            <p class="card-text">Our skilled designers craft exquisite, high-quality decor, bringing sophistication and elegance to every event.</p>
          </div>
        </div>
      </div>
      
      <!-- Card 4 -->
      <div class="col-lg-3 col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <i class="fas fa-handshake icon fa-3x mb-3 text-gold"></i>
            <h5 class="card-title">Versatile Styling</h5>
            <p class="card-text">Whether classic, modern, or extravagant, we design stunning setups to suit your event’s theme and ambiance.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

<!--WHY US ENDS-->   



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
                                            <p>AahaDecorEvents made our wedding day stress-free with their exceptional professionalism. From start to finish, they managed every detail so we could relax and enjoy the celebration!</p>
                                            <div class="wpo-testimonial-text-btm">
                                                <h3>Ravi & Priya</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="wpo-testimonial-item">
                                        <div class="wpo-testimonial-text">
                                            <i class="ti-quote-right"></i>
                                            <p>AahaDecorEvents took care of everything for our wedding, giving us peace of mind throughout the entire process. We knew we were in good hands, and the result was flawless!</p>
                                            <div class="wpo-testimonial-text-btm">
                                                <h3>Vijay & Anjali</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="wpo-testimonial-item">
                                        <div class="wpo-testimonial-text">
                                            <i class="ti-quote-right"></i>
                                            <p>Our wedding day was everything we dreamed of, thanks to AahaDecorEvents’ attention to detail. They made sure every part of the day was perfect, allowing us to enjoy every moment without stress!</p>
                                            <div class="wpo-testimonial-text-btm">
                                                <h3>Karthik & Meera</h3>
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
                            
<form id="contactForm" method="post" class="contact-validation-active" action="mail.php">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-12">
            <input type="text" class="form-control" name="name" id="landing_name"
                placeholder="Name" required oninput="limitCharacters_name(this,25)">
        </div>

        <div class="col-lg-6 col-md-6 col-12">
            <input type="email" class="form-control" name="email" id="email_landing"
                placeholder="Email" required onchange="validateEmaillanding()">
        </div>

        <div class="col-lg-6 col-md-6 col-12">
            <input type="text" class="form-control" name="phone" id="phone_landing"
                placeholder="Phone" required onchange="validateMobilelanding()">
        </div>

        <div class="date col-lg-6 col-md-6 col-12"> 
            <input class="form-control" name="date" autocomplete="off" type="text"
                id="datepicker" placeholder="mm/dd/yyyy" required>
        </div>

        <div class="col-lg-6 col-md-6 col-12">
            <input type="text" class="form-control" name="location" id="location"
                placeholder="Location" required>
        </div>

        <div class="col-lg-6 col-md-6 col-12">
            <select name="event" class="form-control last" required>
                <option disabled selected>Type of Event</option>
                <option>Wedding</option>
                <option>Reception</option>
                <option>Engagement</option>
            </select>
        </div>

        <div class="col-lg-12 col-md-6 col-12">
            <select name="service" class="form-control last" required>
                <option disabled selected>Service Needed</option>
                <option>Full Wedding Planning</option>
                <option>Stage Decoration</option>
                <option>Venue Booking</option>
                <option>Catering Services</option>
                <option>Photography & Videography</option>
                <option>Makeup Artist</option>
                <option>Entertainment (DJ,Music,etc.)</option>
            </select>
        </div>

        <div class="col-lg-12 col-md-12 col-12">
            <div class="fullwidth">
                <textarea class="form-control" name="message" id="message"
                    placeholder="Your Note..." oninput="limitCharacters_landing(this,250)"></textarea>
            </div>
        </div>
    </div>
    <div class="submit-area">
        <button type="submit" class="theme-btn">Send An Inquiry</button>
        <div id="c-loader">
            <i class="ti-reload"></i>
        </div>
    </div>
    <input type="hidden" name="recaptcha_token" id="recaptcha_token_contact">
    <div class="clearfix error-handling-messages">
        <div id="success">Thank you</div>
        <div id="error">Error occurred while sending email. Please try again later.</div>
    </div>
</form>

<script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    grecaptcha.ready(function() {
        grecaptcha.execute('6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st', {action: 'submit'}).then(function(token) {
            document.getElementById('recaptcha_token_contact').value = token;
            e.target.submit();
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
</section>
<!-- end of wpo-contact-section -->

     <script> 
      function limitCharacters_name(textarea, maxChars) {
          if (textarea.value.length > maxChars) {
            textarea.value = textarea.value.substring(0, maxChars);
          }
          document.getElementById('landing_name').textContent = textarea.value.length + ' / ' + maxChars;
        }
      function limitCharacters_landing(textarea, maxChars) {
          if (textarea.value.length > maxChars) {
            textarea.value = textarea.value.substring(0, maxChars);
          }
          document.getElementById('note_landing').textContent = textarea.value.length + ' / ' + maxChars;
        }
     function validateMobilelanding() {
      var mobile = document.getElementById("phone_landing").value;

      // Check if input is 10 digits and numeric
      const pattern = /^[0-9]{10}$/;
      if (!pattern.test(mobile)) {
          document.getElementById("phone_landing").value = '';
          alert('Please enter valid mobile number');
          
      }
      
      return true;
    }
    function validateEmaillanding() {
      var email = document.getElementById("email_landing").value;

      // Simple regex for validating email
      const pattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
4
      if (!pattern.test(email)) {
          alert('Please enter valid email id ');
          document.getElementById("email_landing").value='';
        return false;
      }
      
      alert("Email is valid!");
      return true;
    }
    
</script> 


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
                                <h3 class="mb-3">Your Perfect Wedding Starts Here</h3>
                                <p class="mb-4">Talk to our experts, and relax while we plan everything for you.</p>
                                <a style="text-align: left;" class="theme-btn" href="wedding-enquiry.php">Book a Free Consultation →</a>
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



