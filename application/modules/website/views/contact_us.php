<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="google-site-verification" content="bXD_h5DpJDjvksrL5Z44_8iUJyEwNZTWQNv7FH1TCf0" />
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-P5M6JTT');
    </script>
    <!-- End Google Tag Manager -->



    <!--====== Title ======-->
    <title><?= $domain_title ?></title>

    <meta name="keywords" content="Parking space in st Leonards, Paid parking">
    <meta name="description" content="Do you have enough parking spaces for your vehicle, if not then contact us now for paid parking with customize plan? Feel free to contact us.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="https://www.nrsparking.com.au/contact-us" />

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?= base_url() ?>awedget/img/logo-final.png" type="image/png">

    <!--====== Magnific Popup CSS ======-->
    <link rel="stylesheet" href="<?= base_url() ?>awedget/frontend/css/magnific-popup.css">

    <!--====== Slick CSS ======-->
    <link rel="stylesheet" href="<?= base_url() ?>awedget/frontend/css/slick.css">

    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="<?= base_url() ?>awedget/frontend/css/LineIcons.css">

    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="<?= base_url() ?>awedget/frontend/css/bootstrap.min.css">

    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?= base_url() ?>awedget/frontend/css/default.css">

    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?= base_url() ?>awedget/frontend/css/style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-181046239-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-181046239-1');
    </script>


</head>

<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P5M6JTT" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

    <!--[if IE]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  <![endif]-->

    <!--====== PRELOADER PART START ======-->

    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== PRELOADER PART ENDS ======-->

    <!--====== NAVBAR TWO PART START ======-->

    <section class="navbar-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">

                        <a class="navbar-brand" href="<?= base_url() ?>">
                            <img style="width: 80px;" src="<?= base_url() ?>awedget/img/logo-final.png" alt="Logo">
                        </a>

                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTwo" aria-controls="navbarTwo" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarTwo">
                            <ul class="navbar-nav m-auto">
                                <li class="nav-item"><a href="<?= base_url() ?>">home</a></li>
                                <!-- <li class="nav-item"><a class="page-scroll" href="#services">Services</a></li> -->
                                <!-- <li class="nav-item"><a class="page-scroll" href="#portfolio">Portfolio</a></li> -->
                                <li class="nav-item"><a href="<?= base_url('about-us') ?>">About Us</a></li>
                                <li class="nav-item"><a href="<?= base_url('pricing') ?>">Pricing</a></li>
                                <!-- <li class="nav-item"><a class="page-scroll" href="#team">Team</a></li> -->
                                <li class="nav-item active"><a href="<?= base_url('contact-us') ?>">Contact our Team</a></li>
                                <li class="nav-item"><a href="<?= base_url('booking-on-the-run') ?>">Booking on the run</a></li>
                                <li class="nav-item"><a href="<?=base_url('blogs')?>">Blog</a></li>
                            </ul>
                        </div>

                        <!-- <div class="navbar-btn d-none d-sm-inline-block">
                            <ul>
                                <li><a class="solid" href="<?= base_url('home') ?>">SIGN UP AND BOOK HERE</a></li>
                            </ul>
                        </div> -->

                        <div class="navbar-btn d-none d-sm-inline-block">
                            <div class="form-input light-rounded-buttons">
                                <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?= base_url('create_user') ?>">SIGN UP AND BOOK HERE</a></button></li>
                            </div>
                        </div>

                    </nav> <!-- navbar -->
                </div>
            </div>
        </div> <!-- container -->
    </section>

    <!--====== PORTFOLIO PART ENDS ======-->
    <!-- <section id="home" class="slider_area">
        <div id="carouselThree" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselThree" data-slide-to="0" class="active"></li>
                <li data-target="#carouselThree" data-slide-to="1"></li>
                <li data-target="#carouselThree" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="slider-content">
                                    <h1 class="title">Car Parking is Now Digital</h1>
                                    <p class="text">Our Parking management system Optimises parking spaces and make parking movement easy.</p>
                                    <ul class="slider-btn rounded-buttons">
                                        <li><a class="main-btn rounded-one" href="<?= base_url('create_user') ?>">SIGN UP</a></li>
                                        <li><a class="main-btn rounded-two" href="<?= base_url('login') ?>">LOG IN</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="slider-image-box d-none d-lg-flex align-items-end">
                        <div class="slider-image">
                            <img src="<?= base_url() ?>awedget/frontend/img/slider/first_slider.jpg" alt="Hero">
                        </div> 
                    </div> 
                </div>

                <div class="carousel-item">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="slider-content">
                                    <h1 class="title">A trusted Parking Solution</h1>
                                    <p class="text">We provide affordable and trusted car parking to services with different packages.</p>
                                    <ul class="slider-btn rounded-buttons">
                                        <li><a class="main-btn rounded-one" href="<?= base_url('create_user') ?>">SIGN UP</a></li>
                                        <li><a class="main-btn rounded-two" href="<?= base_url('login') ?>">LOG IN</a></li>
                                    </ul>
                                </div> 
                            </div>
                        </div>
                    </div> 
                    <div class="slider-image-box d-none d-lg-flex align-items-end">
                        <div class="slider-image">
                            <img src="<?= base_url() ?>awedget/frontend/img/slider/second_slider.jpg" alt="Hero">
                        </div> 
                    </div> 
                </div> 
            </div>

            <a class="carousel-control-prev" href="#carouselThree" role="button" data-slide="prev">
                <i class="lni lni-arrow-left"></i>
            </a>
            <a class="carousel-control-next" href="#carouselThree" role="button" data-slide="next">
                <i class="lni lni-arrow-right"></i>
            </a>
        </div>
    </section> -->

    <!--====== TEAM  ENDS ======-->

    <!--====== CONTACT PART START ======-->

    <section id="contact" class="contact-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <h2 class="main_about_headings">Contact</h2>

                </div>
            </div>
            <div class="contact-info">
                <div class="row">


                    <div class="col-lg-3 col-md-6">
                        <div class="single-contact-info contact-color-3 mt-30 d-flex ">
                            <div class="contact-info-icon">
                                <i class="lni lni-phone"></i>
                            </div>
                            <div class="contact-info-content media-body">
                                <p class="text">0434 207 933</p>
                                <!--<p class="text">1300 925 000</p>-->
                                <!-- <p class="text">+333 985-458-609</p> -->
                            </div>
                        </div> <!-- single contact info -->
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="single-contact-info contact-color-2 mt-30 d-flex ">
                            <div class="contact-info-icon">
                                <i class="lni lni-envelope"></i>
                            </div>
                            <div class="contact-info-content media-body">
                                <p class="text">national.r.services@gmail.com</p>
                                <!-- <p class="text">support@uideck.com</p> -->
                            </div>
                        </div> <!-- single contact info -->
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <div class="single-contact-info contact-color-1 mt-30 d-flex ">
                            <div class="contact-info-icon">
                                <i class="lni lni-map-marker"></i>
                            </div>
                            <div class="contact-info-content media-body">
                                <p class="text"> 69 Christie Street St Leonards NSW 2065</p>
                            </div>
                        </div> <!-- single contact info -->
                    </div>
                </div>
            </div> <!-- contact info -->
            <?php $this->load->view('includes/contact'); ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-map mt-30">
                        <iframe id="gmap_canvas" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3314.548220810093!2d151.19389511477686!3d-33.82397002416394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12aedd7bd4978f%3A0x24783ac17ae25d91!2s69%20Christie%20St%2C%20St%20Leonards%20NSW%202065%2C%20Australia!5e0!3m2!1sen!2sbd!4v1590661185016!5m2!1sen!2sbd" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>

                    </div>
                </div>
            </div>
        </div> <!-- container -->
    </section>

    <!--====== CONTACT PART ENDS ======-->



    <!--====== FOOTER PART START ======-->

    <!-- <section class="footer-area footer-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="footer-logo text-center">
                        <a class="mt-30" href="<?= base_url() ?>">
                            <img style="width: 80px;" src="<?= base_url() ?>awedget/img/logo.png" alt="Logo">
                        </a>
                    </div>
                    <ul class="social text-center mt-30">
                        <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
                        <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                        <li><a href="#"><i class="lni lni-instagram-original"></i></a></li>
                        <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
                    </ul>
                    <div class="footer-support text-center" style="padding-top:0px">
                        <span class="number">0434 207 933</span>
                        <span class="mail">national.r.services@gmail.com</span>
                    </div>
                    <div class="copyright text-center mt-10">
                        <p class="text">&copy; Copyright <?= date('Y') ?> | National Recruitment services (NRS) Parking | All Rights Reserved

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section class="footer-area footer-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-8">
                    <div class="copyright" style="padding-top:15px;text-align:center">
                        <p class="text">&copy; Copyright <?= date('Y') ?> | National Recruitment services (NRS) Parking | All Rights Reserved

                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4">
                    <ul class="social" style="padding-top:10px;">
                        <li><a href="https://www.facebook.com/nrsparking"><i class="lni lni-facebook-filled"></i></a></li>
                        <li><a href="https://www.twitter.com/nrs_parking"><i class="lni lni-twitter-original"></i></a></li>
                        <li><a href="https://www.instagram.com/nrsparking"><i class="lni lni-instagram-original"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/nrs-parking"><i class="lni lni-linkedin-original"></i></a></li>
                        <li><a href="https://www.pinterest.com/nrsparking"><i class="lni lni-pinterest"></i></a></li>
                    </ul>
                </div>

            </div>
        </div> <!-- container -->
    </section>
    <!--====== FOOTER PART ENDS ======-->

    <!--====== BACK TOP TOP PART START ======-->

    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>

    <!--====== BACK TOP TOP PART ENDS ======-->

    <!--====== PART START ======-->

    <!--
    <section class="">
        <div class="container">
            <div class="row">
                <div class="col-lg-">
                    
                </div>
            </div>
        </div>
    </section>
-->

    <!--====== PART ENDS ======-->




    <!--====== Jquery js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="<?= base_url() ?>awedget/frontend/js/vendor/modernizr-3.7.1.min.js"></script>

    <!--====== Bootstrap js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/popper.min.js"></script>
    <script src="<?= base_url() ?>awedget/frontend/js/bootstrap.min.js"></script>

    <!--====== Slick js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/slick.min.js"></script>

    <!--====== Magnific Popup js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/jquery.magnific-popup.min.js"></script>

    <!--====== Ajax Contact js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/ajax-contact.js"></script>

    <!--====== Isotope js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/imagesloaded.pkgd.min.js"></script>
    <script src="<?= base_url() ?>awedget/frontend/js/isotope.pkgd.min.js"></script>

    <!--====== Scrolling Nav js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/jquery.easing.min.js"></script>
    <script src="<?= base_url() ?>awedget/frontend/js/scrolling-nav.js"></script>

    <!--====== Main js ======-->
    <script src="<?= base_url() ?>awedget/frontend/js/main.js"></script>


</body>

</html>