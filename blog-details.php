
<!DOCTYPE html>
<html lang="en">
    <!--HEADER STARTS-->
    <?php include 'blog-header.php' ?>
    <?php include 'db.php' ?>
<!--HEADER ENDS-->
<?php
$blogslug=$_GET['blogslug'];
$selectquery="select * from blog where pagename='$blogslug' ";
$stmt = $conn->prepare($selectquery);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
//print_r($result);
?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="wpOceans">
    <link rel="shortcut icon" type="image/png" href="images/favicon.jpg">
    <title><?=$result[0]['pagetitle']?> - Aaha Decor Events</title>
    <meta name="description" content="<?=$result[0]['pagedescription']?>">
    <meta name="keywords" content="<?=$result[0]['keyword']?>">
    <link rel="canonical" href="https://www.aahadecorevents.com/viewblog-<?=$result[0]['pagename']?>.php" />
    <link href="https://aahadecorevents.com/assets/css/themify-icons.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/flaticon.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/animate.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/owl.carousel.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/owl.theme.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/slick.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/slick-theme.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/swiper.min.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/nice-select.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/owl.transitions.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/magnific-popup.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/jquery.fancybox.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/odometer-theme-default.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/css/jquery-ui.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/sass/style.css" rel="stylesheet">
    <link href="https://aahadecorevents.com/assets/sass/home-default.css" rel="stylesheet">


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




<body>





<!-- start wpo-page-title -->
<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2 class="twinkle-star-regular">Blog Details</h2>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
    <div class="frame-shape-1 wow fadeInLeftSlow" data-wow-duration="1200ms"><img src="assets/images/slider/invitation-shape-1.png"</div>
    <div class="frame-shape-2 wow fadeInRightSlow" data-wow-duration="1200ms"><img src="assets/images/slider/invitation-shape-2.png"</div>
</section>
<!-- end page-title -->

<!-- start wpo-blog-single-section -->
<section class="wpo-blog-single-section section-padding">
    <div class="container">
        <div class="row">

            <!-- LEFT SIDE : BLOG CONTENT -->
            <div class="col col-lg-8 col-12">
                <div class="wpo-blog-content">

                    <div class="post format-standard-image">
                        <div class="entry-media">
                        </div>

                         <img src="https://aahadecorevents.com/blog/<?=$result[0]['imagepath']?>"><br>
                        <h1><?=$result[0]['blogtite']?></h1>
                        <div class="entry-meta">
                            <ul>
                                <li>
                                 <i class="fi flaticon-calendar"></i>
                                        Jan 31, 2026
                                </li>
                                <li>
                                    <i class="fi flaticon-user"></i>
                                    By <a href="https://aahadecorevents.com/blog.php">Aaha Decor Events</a>
                                </li>
                                
                            </ul>
                        </div>
                       
                    </div>
                    <p><?=$result[0]['blogcontent']?></p>
                </div>
            </div>

            <!-- RIGHT SIDE : SIDEBAR -->
            <div class="col col-lg-4 col-12">
                <div class="blog-sidebar">

                    <!-- ENQUIRY FORM (NOW AT BOTTOM) -->
                    <div class="widget contact-widget sidebar-form">
                        <h3>Enquire Now</h3>
                        <form action="https://aahadecorevents.com/mail.php" method="post" id="blogForm">
                            <input type="text" name="name" placeholder="Your Name" required>
                            <input type="tel" name="phone" placeholder="Phone Number" required>
                            <input type="email" name="email" placeholder="Email Address" required>
                            <input type="text" name="event" placeholder="Event Type" required>
                            <textarea name="message" placeholder="Your Message"></textarea>
                            
                            <input type="hidden" name="page" value="blogForm">
                            <input type="hidden" name="recaptcha_token" id="recaptcha_token_contact">
                            <button type="submit">Send Enquiry</button>
                        </form>
                        
                          <script src="https://www.google.com/recaptcha/api.js?render=6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st"></script>
                        <script>
                        document.getElementById('blogForm').addEventListener('submit', function(e) {
                            e.preventDefault();
                            grecaptcha.ready(function() {
                                grecaptcha.execute('6Lcrg4srAAAAAJR0C3VTCNyn9Xaz6fJ-03gUa2st', {action: 'submit'}).then(function(token) {
                                    document.getElementById('recaptcha_token_contact').value = token;
                                    document.getElementById('blogForm').submit();
                                });
                            });
                        });
                        </script>
                        
                    </div>
                    
                    
                    
                 <!-- RELATED POSTS -->
                    <div class="widget recent-post-widget">
                        <h3>Related Posts</h3>
                    
                        <div class="posts">
                            <?php 
                                $gettotalblogcntqry="select count(id) as total from blog where status='1' ";
                                $getblogcntsql = $conn->prepare($gettotalblogcntqry);
                                $getblogcntsql->execute();
                                $blogcntrow = $getblogcntsql->fetchAll(PDO::FETCH_ASSOC);
                                $blogcntrowk=$blogcntrow[0];
                                if($blogcntrowk['total']>0)
                                {
                                    $blogselectquery = "SELECT id,blogtite,Category,pagename,imagepath FROM blog WHERE status=1 order by id desc limit 4 ";
                                    $blogsql = $conn->prepare($blogselectquery);
                                    $blogsql->execute();
                                    
                                    while ($blogrow = $blogsql->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                        <div class="post">
                                            <div class="img-holder">
                                                <img src="https://aahadecorevents.com/blog/<?=$blogrow['imagepath']?>" alt="">
                                            </div>
                                            <div class="details">
                                                <h4>
                                                    <a href="https://aahadecorevents.com/blog/<?=$blogrow['pagename']?>.php"><?=$blogrow['blogtite']?>
                                                    </a>
                                                </h4>
                                                <span class="date">19 Jun 2024</span>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                            ?>
                                    <!-- <div class="post">-->
                                    <!--    <div class="img-holder">-->
                                    <!--        <img src="assets/images/recent-posts/img-1.jpg" alt="">-->
                                    <!--    </div>-->
                                    <!--    <div class="details">-->
                                    <!--        <h4>-->
                                    <!--            <a href="blog-details.php">-->
                                    <!--                Best Wedding Gift You May Like and Prefer-->
                                    <!--            </a>-->
                                    <!--        </h4>-->
                                    <!--        <span class="date">19 Jun 2024</span>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                            <!--<div class="post">-->
                            <!--    <div class="img-holder">-->
                            <!--        <img src="assets/images/recent-posts/img-1.jpg" alt="">-->
                            <!--    </div>-->
                            <!--    <div class="details">-->
                            <!--        <h4>-->
                            <!--            <a href="blog-details.php">-->
                            <!--                Best Wedding Gift You May Like and Prefer-->
                            <!--            </a>-->
                            <!--        </h4>-->
                            <!--        <span class="date">19 Jun 2024</span>-->
                            <!--    </div>-->
                            <!--</div>-->

                            <!--<div class="post">-->
                            <!--    <div class="img-holder">-->
                            <!--        <img src="assets/images/recent-posts/img-2.jpg" alt="">-->
                            <!--    </div>-->
                            <!--    <div class="details">-->
                            <!--        <h4>-->
                            <!--            <a href="blog-details.php">-->
                            <!--                Best Hair Style Tips You May Follow in your Wedding-->
                            <!--            </a>-->
                            <!--        </h4>-->
                            <!--        <span class="date">22 May 2024</span>-->
                            <!--    </div>-->
                            <!--</div>-->

                            <!--<div class="post">-->
                            <!--    <div class="img-holder">-->
                            <!--        <img src="assets/images/recent-posts/img-3.jpg" alt="">-->
                            <!--    </div>-->
                            <!--    <div class="details">-->
                            <!--        <h4>-->
                            <!--            <a href="blog-details.php">-->
                            <!--                How To Avoid Massive Weasting Money in Your Wedding-->
                            <!--            </a>-->
                            <!--        </h4>-->
                            <!--        <span class="date">12 Apr 2024</span>-->
                            <!--    </div>-->
                            <!--</div>-->

                        </div>
                    </div>


                </div>
            </div>

        </div>
    </div>
</section>
<!-- end wpo-blog-single-section -->


<!-- start of wpo-contact-section -->
<section class="wpo-contact-section-s4" id="rsvp">
    <div class="wpo-contact-section-inner section-padding"
        style="background: url(https://aahadecorevents.com/assets/images/rsvp/bg.jpg) no-repeat center center;  background-size: cover;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col col-xl-8 col-lg-8 col-md-8 col-12">
                    <div class="wpo-contact-section-wrapper">
                        <div class="wpo-contact-form-area">
                            <div class="">
                              <h2 class="magic-title mb-3">Your Perfect Event Starts Here!</h2>
                               <p class="magic-subtitle fs-5 mb-4 pe-lg-5">Get in touch with our expert planners to make your vision a reality.</p>
                              <a class="cta-button btn btn-lg px-4 py-3 text-white" href="https://aahadecorevents.com/contact-us.php">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end of wpo-contact-section -->

<style>

/* BLOG CONTENT LIST ONLY (EXCLUDES META, HEADER, FOOTER) */
.wpo-blog-content ul:not(.entry-meta ul) {
  margin: 15px 0 15px 20px;
  padding: 0;
  list-style: none;
}

.wpo-blog-content ul:not(.entry-meta ul) li {
  position: relative;
  padding-left: 22px;
  margin-bottom: 8px;
  font-size: 18px;
  line-height: 1.6;
  color: #333;
}

/* Custom bullet */
.wpo-blog-content ul:not(.entry-meta ul) li::before {
  content: "•";
  position: absolute;
  left: 0;
  top: 2px;
  color: #b8860b; /* gold */
  font-size: 18px;
}
</style>


<!--FOOTER STARTS-->
    <?php include 'blog-footer.php' ?>
<!--FOOTER ENDS-->