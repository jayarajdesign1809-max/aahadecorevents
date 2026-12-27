
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="wpOceans">
    <link rel="shortcut icon" type="image/png" href="images/favicon.jpg">
    <title>Blogs</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link rel="canonical" href="https://www.aahadecorevents.com/blogs.php" />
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
    <?php include 'db.php' ?>
<!--HEADER ENDS-->

<?php
$selectquery="select * from blog ";
$stmt = $conn->prepare($selectquery);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- start wpo-page-title -->
<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2 class="twinkle-star-regular">Blog's</h2>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
    <div class="frame-shape-1 wow fadeInLeftSlow" data-wow-duration="1200ms"><img src="assets/images/slider/invitation-shape-1.png" alt="Storytelling watercolor pink rose, left corner"></div>
    <div class="frame-shape-2 wow fadeInRightSlow" data-wow-duration="1200ms"><img src="assets/images/slider/invitation-shape-2.png" alt="Inspiring watercolor pink rose, right corner"></div>
</section>
<!-- end page-title -->



<section class="section-padding">
<div class="container">

<!-- FILTER BAR (STATIC DEMO) -->
<form class="blog-filter-bar">
    <select>
    <option>All Categories</option>
    <option>Wedding & Reception</option>
    <!--<option>Engagement</option>-->
    <!--<option>Corporate Events</option>-->
    <!--<option>Birthday Party</option>-->
    <!--<option>Anniversary / Private Parties</option>-->
    <!--<option>House Warming Ceremony</option>-->
    <!--<option>Temple / Social Event</option>-->
    <!--<option>Annual / School Day Function</option>-->
    <!--<option>Baby Shower (Seemantham)</option>-->
    <!--<option>Puberty Ceremony</option>-->

    </select>

    <input type="text" placeholder="Search blogs...">
    <button type="button">Search</button>
</form>

<div class="row">
    <?php
    foreach($result as $eachblog)
    {
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
        <div class="blog-card">
            <div class="blog-img">
                <img src="/blog/<?=$eachblog['imagepath']?>">
                <span class="blog-tag">Wedding</span>
            </div>
            <div class="blog-body">
                <small>29 Jul 2025</small>
                <h3>
                    <a href="blog/<?=$eachblog['pagename']?>.php">
                        <?=$eachblog['blogtite']?>
                    </a>
                </h3>
            </div>
            
        <a href="blog/<?=$eachblog['pagename']?>.php" class="view-more-btn">
            View More →
        </a>
        </div>
    </div>
        <?php
    }
    ?>

    <!-- Blog 2 -->
    <!--<div class="col-lg-4 col-md-6 mb-4">-->
    <!--    <div class="blog-card">-->
    <!--        <div class="blog-img">-->
    <!--            <img src="blog/1.jpg" alt="Engagement Stage Decoration">-->
    <!--            <span class="blog-tag">Engagement</span>-->
    <!--        </div>-->
    <!--        <div class="blog-body">-->
    <!--            <small>10 Jun 2025</small>-->
    <!--            <h3>-->
    <!--                <a href="blog-details.php">-->
    <!--                    Elegant Engagement Stage Decoration Trends-->
    <!--                </a>-->
    <!--            </h3>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Blog 3 -->
    <!--<div class="col-lg-4 col-md-6 mb-4">-->
    <!--    <div class="blog-card">-->
    <!--        <div class="blog-img">-->
    <!--            <img src="blog/1.jpg" alt="Reception Stage Design">-->
    <!--            <span class="blog-tag">Reception</span>-->
    <!--        </div>-->
    <!--        <div class="blog-body">-->
    <!--            <small>22 Apr 2025</small>-->
    <!--            <h3>-->
    <!--                <a href="blog-details.php">-->
    <!--                    Stunning Reception Stage Designs That Wow Guests-->
    <!--                </a>-->
    <!--            </h3>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Blog 4 -->
    <!--<div class="col-lg-4 col-md-6 mb-4">-->
    <!--    <div class="blog-card">-->
    <!--        <div class="blog-img">-->
    <!--            <img src="blog/1.jpg" alt="Birthday Party Decoration">-->
    <!--            <span class="blog-tag">Birthday</span>-->
    <!--        </div>-->
    <!--        <div class="blog-body">-->
    <!--            <small>15 Mar 2025</small>-->
    <!--            <h3>-->
    <!--                <a href="blog-details.php">-->
    <!--                    Creative Birthday Party Decoration Ideas-->
    <!--                </a>-->
    <!--            </h3>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Blog 5 -->
    <!--<div class="col-lg-4 col-md-6 mb-4">-->
    <!--    <div class="blog-card">-->
    <!--        <div class="blog-img">-->
    <!--            <img src="blog/1.jpg" alt="Corporate Event Planning">-->
    <!--            <span class="blog-tag">Corporate</span>-->
    <!--        </div>-->
    <!--        <div class="blog-body">-->
    <!--            <small>08 Feb 2025</small>-->
    <!--            <h3>-->
    <!--                <a href="blog-details.php">-->
    <!--                    Corporate Event Planning Tips for a Successful Event-->
    <!--                </a>-->
    <!--            </h3>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Blog 6 -->
    <!--<div class="col-lg-4 col-md-6 mb-4">-->
    <!--    <div class="blog-card">-->
    <!--        <div class="blog-img">-->
    <!--            <img src="blog/1.jpg" alt="Wedding Stage Decoration">-->
    <!--            <span class="blog-tag">Wedding</span>-->
    <!--        </div>-->
    <!--        <div class="blog-body">-->
    <!--            <small>18 Jan 2025</small>-->
    <!--            <h3>-->
    <!--                <a href="blog-details.php">-->
    <!--                    Top Wedding Stage Decoration Themes in 2025-->
    <!--                </a>-->
    <!--            </h3>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

</div>

<!-- Pagination (STATIC DEMO) -->
<div class="pagination text-center">
    <a href="#" class="active">1</a>
    <a href="#">2</a>
    <a href="#">3</a>
</div>

</div>
</section>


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
                              <h2 class="magic-title mb-3">Your Perfect Event Starts Here!</h2>
                               <p class="magic-subtitle fs-5 mb-4 pe-lg-5">Get in touch with our expert planners to make your vision a reality.</p>
                              <a class="cta-button btn btn-lg px-4 py-3 text-white" href="contact-us.php">Contact Us</a>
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
