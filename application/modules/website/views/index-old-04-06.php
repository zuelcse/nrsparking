<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    
    <!--====== Title ======-->
    <title><?=$domain_title?></title>
    
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?=base_url()?>awedget/img/logo-final.png" type="image/png">
        
    <!--====== Magnific Popup CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/magnific-popup.css">
        
    <!--====== Slick CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/slick.css">
        
    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/LineIcons.css">
        
    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/bootstrap.min.css">
    
    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/default.css">
    
    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    
</head>

<body>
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
                       
                        <a class="navbar-brand" href="<?=base_url()?>">
                            <img style="width: 80px;" src="<?=base_url()?>awedget/img/logo-final.png" alt="Logo">
                        </a>
                        
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTwo" aria-controls="navbarTwo" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarTwo">
                            <ul class="navbar-nav m-auto">
                                <li class="nav-item active"><a class="page-scroll" href="#home">home</a></li>
                                <!-- <li class="nav-item"><a class="page-scroll" href="#services">Services</a></li> -->
                                <!-- <li class="nav-item"><a class="page-scroll" href="#portfolio">Portfolio</a></li> -->
                                <li class="nav-item"><a class="page-scroll" href="#about">About Us</a></li>
                                <li class="nav-item"><a class="page-scroll" href="#pricing">Pricing</a></li>
                                <!-- <li class="nav-item"><a class="page-scroll" href="#team">Team</a></li> -->
                                <li class="nav-item"><a class="page-scroll" href="#contact">Contact our Team</a></li>
                                <li class="nav-item"><a class="page-scroll" href="#booking">Booking on the run</a></li>
                            </ul>
                        </div>
                        
                        <div class="navbar-btn d-none d-sm-inline-block">
                            <ul>
                                <li><a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></li>
                            </ul>
                        </div>
                    </nav> <!-- navbar -->
                </div>
            </div>
        </div> <!-- container -->
    </section>

    <!--====== NAVBAR TWO PART ENDS ======-->
    
    <!--====== SLIDER PART START ======-->

    <section id="home" class="slider_area">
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
                                    <p class="text">Our Parking management system optimize parking spaces and make parking movement easy.</p>
                                    <ul class="slider-btn rounded-buttons">
                                        <li><a class="main-btn rounded-one" href="<?=base_url('create_user')?>">SIGN UP</a></li>
                                        <li><a class="main-btn rounded-two" href="<?=base_url('login')?>">LOG IN</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div> <!-- container -->
                    <div class="slider-image-box d-none d-lg-flex align-items-end">
                        <div class="slider-image">
                            <img src="<?=base_url()?>awedget/frontend/img/slider/first_slider.jpg" alt="Hero">
                        </div> <!-- slider-imgae -->
                    </div> <!-- slider-imgae box -->
                </div> <!-- carousel-item -->

                <div class="carousel-item">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="slider-content">
                                    <h1 class="title">A trusted Parking Solution</h1>
                                    <p class="text">We provide affordable and trusted car parking service with different packages.</p>
                                    <ul class="slider-btn rounded-buttons">
                                        <li><a class="main-btn rounded-one" href="<?=base_url('create_user')?>">SIGN UP</a></li>
                                        <li><a class="main-btn rounded-two" href="<?=base_url('login')?>">LOG IN</a></li>
                                    </ul>
                                </div> <!-- slider-content -->
                            </div>
                        </div>
                    </div> <!-- container -->
                    <div class="slider-image-box d-none d-lg-flex align-items-end">
                        <div class="slider-image">
                            <img src="<?=base_url()?>awedget/frontend/img/slider/second_slider.jpg" alt="Hero">
                        </div> <!-- slider-imgae -->
                    </div> <!-- slider-imgae box -->
                </div> <!-- carousel-item -->

                <!-- <div class="carousel-item">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="slider-content">
                                    <h1 class="title">Based on Bootstrap 4</h1>
                                    <p class="text">We blend insights and strategy to create digital products for forward-thinking organisations.</p>
                                    <ul class="slider-btn rounded-buttons">
                                        <li><a class="main-btn rounded-one" href="<?=base_url('create_user')?>">SIGN UP</a></li>
                                        <li><a class="main-btn rounded-two" href="<?=base_url('login')?>">LOG IN</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider-image-box d-none d-lg-flex align-items-end">
                        <div class="slider-image">
                            <img src="<?=base_url()?>awedget/frontend/img/slider/3.png" alt="Hero">
                        </div>
                    </div>
                </div> -->
            </div>

            <a class="carousel-control-prev" href="#carouselThree" role="button" data-slide="prev">
                <i class="lni lni-arrow-left"></i>
            </a>
            <a class="carousel-control-next" href="#carouselThree" role="button" data-slide="next">
                <i class="lni lni-arrow-right"></i>
            </a>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-md-12">
                        <h2 class="main_headings">Welcome to the car park at 69 Christie Street St Leonards</h2>

                    <div class="section-title pb-25">
                        <!-- <h3 class="title">Pricing Plans</h3> -->
                        <p class="text">NRS Parking is proud to offer customers of the 69 Christie St Car Park with convenient, friendly and reliable car parking services. </p>
                        <p class="text" style="text-align: left;">The car park at 69 Christie Street, St Leonards is steps away from:</p>
                        <ul class="custom_list_style custom_list_arrow" style="text-align: left; line-height:27px;margin-top:24px;color:#6c6c6c;margin-left:20px;">
                            <!-- <li>&#8226; St Leonards Train Station & Bus Interchange</li>
                            <li>&#8226; Ministry of Health</li>
                            <li>&#8226; Royal North Shore Hospital</li>
                            <li>&#8226; Crows Nest Shops</li>
                            <li>&#8226; Countless Commercial Locations and Offices in the area</li>
                            <li>&#8226; Residential Towers and Apartments</li> -->

                            <!-- <li class="custom_list_style">St Leonards Train Station & Bus Interchange</li> -->
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> St Leonards Train Station & Bus Interchange</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Ministry of Health</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Royal North Shore Hospital</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Crows Nest Shops</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Countless Commercial Locations and Offices in the area</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Residential Towers and Apartments</li>
                        </ul>
                        <p class="text" style="line-height:24px;">Pick the package to suit you from monthly parking for our no-hassle parkers, early bird parking for the 9-5ers or hourly parking for the casuals. </p>

                        <p class="text" style="text-align: left; font-weight:700">Book online in three easy steps:</p>
                        <!-- <ul class="text" style="text-align: left;line-height:24px;"> -->
                        <ul class="custom_list_style custom_list_arrow" style="text-align: left; line-height:27px;margin-top:24px;color:#6c6c6c;margin-left:20px;">

                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Sign up to our website portal or our mobile app</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Select your parking package and timing</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Pay online and simply drive through the door with the pin code provided to you.</li>
                        </ul>
                    </div> <!-- section title -->
                    <div class="section-title text-center" style="padding-bottom:50px">
                        <!-- <a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a> -->
                        <!-- <button class="btn btn-primary sign_up_button"><a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button> -->
                        <div class="form-input light-rounded-buttons">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button>
                        </div> 
                    </div>
                    

                    <!-- <div class="section-title text-center pb-25">
                        <p>Returning Member? <a class="solid" href="<?=base_url('login')?>">Click Here To Log In</a></p>
                        <p>Parking has never been easier! </p>
                        <p class="text">Enquire with one of our friendly team members by email at <a href="#">national.r.services@gmail.com</a> or call us at 0434 207 933.</p>
                    </div> -->
                </div>
            </div>
        </div>
    </section>

    <!--====== SLIDER PART ENDS ======-->
    
    <!--====== SLIDER PART START ======-->

    <section id="about" class="about-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                        <h2 class="main_about_headings">About Us</h2>

                    <div class="section-title text-center pb-25">
                        <!-- <h3 class="title">About Us</h3> -->
                        <p class="text" style="line-height:24px;">The car park at 69 Christie Street, St Leonards is a secure, multi-storey underground carpark located underneath the AMA House Building. </p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-6">
                    <div class="section-title pb-25">
                        <img class="all_services_images" src="awedget/img/about_us_images.jpg" width="650" height="380">
                    </div> <!-- section title -->
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="section-title pb-25" style="padding-left:20px">
                        <p class="text" style="line-height:24px; margin-top:0px">NRS Parking is proud to offer customers of the 69 Christie St Car Park with convenient, friendly and reliable car parking services. </p>
                        <p class="text" style="text-align: left;"><strong>NRS is proud to offer a car park that is:</strong></p>
                        
                        <!-- <ul class="text" style="text-align: left;line-height:24px; margin-left:20px;list-style-position: outside"> -->
                        <ul class="custom_list_style custom_list_arrow" style="text-align: left; line-height:27px;margin-top:24px;color:#6c6c6c;margin-left:20px;">
                            <li class="custom_list_style"> <i class="fas fa-arrow-right"></i> Steps from St Leonards Train Station, Bus Interchange, Royal North Shore Hospital & Crows Nest Shops</li>
                            <li class="custom_list_style"> <i class="fas fa-arrow-right"></i> Convenient and easy access for businesses and their staff</li>
                            <li class="custom_list_style"> <i class="fas fa-arrow-right"></i> An accessible permanent parking solution for residents of new, nearby residential apartment towers</li>
                        </ul>


                    </div> <!-- section title -->
                    <!-- <div class="section-title text-center pb-25"> -->
                        <!-- <button class="btn btn-primary sign_up_button"><a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button> -->
                   
                        <!-- <a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a> -->
                    <!-- </div> -->
                    <div class="section-title" style="padding-left:20px;">
                        <!-- <a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a> -->
                        <!-- <button class="btn btn-primary sign_up_button"><a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button> -->
                        <div class="form-input light-rounded-buttons">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button>
                        </div> 
                    </div>
                </div>
            </div>
            <!-- <div class="row">
                <div class="col-lg-12">
                    <div class="contact-map mt-30">
                        <iframe id="gmap_canvas" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3314.548220810093!2d151.19389511477686!3d-33.82397002416394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12aedd7bd4978f%3A0x24783ac17ae25d91!2s69%20Christie%20St%2C%20St%20Leonards%20NSW%202065%2C%20Australia!5e0!3m2!1sen!2sbd!4v1590661185016!5m2!1sen!2sbd" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>

                    </div>
                </div>
            </div> -->
        </div>
    </section>

    <!--====== SLIDER PART ENDS ======-->

    <!--====== FEATRES TWO PART START ======-->
<!--
    <section id="services" class="features-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                    <div class="section-title text-center pb-10">
                        <h3 class="title">Our Services</h3>
                        <p class="text">Stop wasting time and money designing and managing a website that doesn’t get results. Happiness guaranteed!</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="single-features mt-40">
                        <div class="features-title-icon d-flex justify-content-between">
                            <h4 class="features-title"><a href="#">Graphics Design</a></h4>
                            <div class="features-icon">
                                <i class="lni lni-brush"></i>
                                <img class="shape" src="assets/images/f-shape-1.svg" alt="Shape">
                            </div>
                        </div>
                        <div class="features-content">
                            <p class="text">Short description for the ones who look for something new. Short description for the ones who look for something new.</p>
                            <a class="features-btn" href="#">LEARN MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="single-features mt-40">
                        <div class="features-title-icon d-flex justify-content-between">
                            <h4 class="features-title"><a href="#">Website Design</a></h4>
                            <div class="features-icon">
                                <i class="lni lni-layout"></i>
                                <img class="shape" src="assets/images/f-shape-1.svg" alt="Shape">
                            </div>
                        </div>
                        <div class="features-content">
                            <p class="text">Short description for the ones who look for something new. Short description for the ones who look for something new.</p>
                            <a class="features-btn" href="#">LEARN MORE</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="single-features mt-40">
                        <div class="features-title-icon d-flex justify-content-between">
                            <h4 class="features-title"><a href="#">Digital Marketing</a></h4>
                            <div class="features-icon">
                                <i class="lni lni-bolt"></i>
                                <img class="shape" src="assets/images/f-shape-1.svg" alt="Shape">
                            </div>
                        </div>
                        <div class="features-content">
                            <p class="text">Short description for the ones who look for something new. Short description for the ones who look for something new.</p>
                            <a class="features-btn" href="#">LEARN MORE</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
-->
    <!--====== FEATRES TWO PART ENDS ======-->
    
    <!--====== PORTFOLIO PART START ======-->
<!--
    <section id="portfolio" class="portfolio-area portfolio-four pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                    <div class="section-title text-center pb-10">
                        <h3 class="title">Featured Works</h3>
                        <p class="text">Stop wasting time and money designing and managing a website that doesn’t get results. Happiness guaranteed!</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="portfolio-menu text-center mt-50">
                        <ul>
                            <li data-filter="*" class="active">ALL WORK</li>
                            <li data-filter=".branding-4">BRANDING</li>
                            <li data-filter=".marketing-4">MARKETING</li>
                            <li data-filter=".planning-4">PLANNING</li>
                            <li data-filter=".research-4">RESEARCH</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9 col-md-9">
                    <div class="row no-gutters grid mt-50">
                        <div class="col-lg-4 col-sm-6 branding-4 planning-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/1.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/1.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 marketing-4 research-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/2.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/2.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 branding-4 marketing-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/3.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/3.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 planning-4 research-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/4.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/4.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 marketing-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/5.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/5.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 planning-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/6.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/6.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 research-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/7.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/7.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 branding-4 planning-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/8.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/8.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 marketing-4">
                            <div class="single-portfolio">
                                <div class="portfolio-image">
                                    <img src="assets/images/portfolio/9.png" alt="">
                                    <div class="portfolio-overlay d-flex align-items-center justify-content-center">
                                        <div class="portfolio-content">
                                            <div class="portfolio-icon">
                                                <a class="image-popup" href="assets/images/portfolio/9.png"><i class="lni lni-zoom-in"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
                                            <div class="portfolio-icon">
                                                <a href="#"><i class="lni lni-link"></i></a>
                                                <img src="assets/images/portfolio/shape.svg" alt="shape" class="shape">
                                            </div>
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
-->
    <!--====== PORTFOLIO PART ENDS ======-->
    
    <!--====== PRINICNG START ======-->

    <section id="pricing" class="pricing-area" style="background-image: url('awedget/img/bg_map.jpg');">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                <h2 class="main_pricing_plan_headings">Pricing Plans</h2>
                    <div class="section-title text-center pb-25">
                        <!-- <h3 class="title">Pricing Plans</h3> -->
                        <!-- <p class="text">Stop wasting time and money designing and managing a website that doesn’t get results. Happiness guaranteed!</p> -->
                    </div> <!-- section title -->
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="pricing-style mt-30" style="min-height: 400px; border:1px dashed">
                        <div class="pricing-icon text-center">
                            <img src="assets/images/basic.svg" alt="">
                        </div>
                        <div class="pricing-header text-center">
                            <h5 class="sub-title">Casual Parking</h5>
                            <p class="month"><span class="price">$10 - $40</span>/0-4+ Hour</p>
                        </div>
                        <div class="pricing-list">
                            <p class="fs12" style="text-align:center;">Hourly Parking is a great option for short stay parking needs like meetings and appointments.</p><br>
                            <p class="fs12" style="text-align:center;">Book online in advance for smooth entry and access. When you book online through our website portal or easy-to-use mobile app, you can receive your access code in advance and save time at the door!</p><br>
                            

                            <table class="table table-striped table-dark" style="text-align:center">
                              <thead>
                                <tr>
                                  <th scope="col">Casual Parkers</th>
                                  <th scope="col">Hourly Rate</th>
                                </tr>
                              </thead>
                                  <tbody>
                                    <tr>
                                      <td>0-1 Hours</td>
                                      <td>$10.00</td>
                                    </tr>
                                    <tr>
                                      <td>1-2 Hours</td>
                                      <td>$20.00</td>
                                    </tr>
                                    <tr>
                                      <td>2-3 Hours</td>
                                      <td>$30.00</td>
                                    </tr>
                                    <tr>
                                      <td>3-4 Hours</td>
                                      <td>$35.00</td>
                                    </tr>
                                    <tr>
                                      <td>4+ Hours</td>
                                      <td>$40.00</td>
                                    </tr>
                                  </tbody>
                            </table>
                            <!-- <p class="fs12">Hourly Parking is a great option for short stay parking needs like meetings and appointments.</p> -->
                            <!-- <p class="fs12">Book online in advance for smooth entry and access. When you book online through our website portal or easy-to-use mobile app, you can receive your access code in advance and save time at the door!</p> -->
                            <!-- <br>
                            <br>
                            <br>
                            <table style="text-align: center; margin: 0px auto;">
                                <tr><td colspan="3">Casual Parkers: Hourly Rate</td></tr>
                                <tr>
                                    <td>0-1 Hours</td>
                                    <td>:</td>
                                    <td>$10.00</td>
                                </tr>
                                <tr>
                                    <td>1-2 Hours</td>
                                    <td>:</td>
                                    <td>$20.00</td>
                                </tr>
                                <tr>
                                    <td>2-3 Hours</td>
                                    <td>:</td>
                                    <td>$30.00</td>
                                </tr>
                                <tr>
                                    <td>3-4 Hours</td>
                                    <td>:</td>
                                    <td>$35.00</td>
                                </tr>
                                <tr>
                                    <td>4+ Hours</td>
                                    <td>:</td>
                                    <td>$40.00</td>
                                </tr>
                            </table> -->
                        </div>
                        <!-- <div style="height: 158px;"></div> -->
                        <!-- <div class="pricing-btn rounded-buttons text-center">
                            <a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a>
                        </div> -->

                        <!-- <div class="form-input light-rounded-buttons mt-30" style="margin: 0 40px;">
                            <button class="main-btn light-rounded-two"><a  href="#">LEARN MORE</a></button>
                        </div> --> 
                        <!-- <div class="form-input light-rounded-buttons mt-30" style="margin: 0 40px;">
                            <button class="main-btn light-rounded-two">LEARN MORE</button>
                        </div> -->

                        <!-- <div class="form-input light-rounded-buttons mt-30" style="text-align:center">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="#">LEARN MORE</a></button>
                        </div> -->
                        <div class="form-input light-rounded-buttons" style="text-align:center;">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button>
                        </div>   
                    </div> <!-- pricing style one -->
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="pricing-style mt-30" style="min-height: 400px;border:1px dashed">
                        <div class="pricing-icon text-center">
                            <img src="assets/images/basic.svg" alt="">
                        </div>
                        <div class="pricing-header text-center">
                            <h5 class="sub-title">Early Bird Parking</h5>
                            <p class="month"><span class="price">$20</span>/day</p>
                        </div>
                        <div class="pricing-list">
                            <p class="fs12" style="text-align:center;">This parking option is perfect for workers in the AMA building, St Leonards commercial sites and CBD workers wanting to store their car steps from the train station! Simply enter and exit the car park during the eligible time periods tailored to the 9 to 5ers and enjoy security at a discount rate.</p><br><br>

                        <ul class="custom_list_style custom_list_arrow" style="text-align: left; margin-top:15px;margin-bottom:15px;">
                            <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>Savings and a discounted rate</li>
                            <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>Tailored to business hours</li>
                            <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i> Flexibility for a late stay at the office or early morning train trip</li>
                        </ul><br><br>
                            <p class="fs12" style="text-align:center;border:2px solid #0067f4;border-radius: 20px; background:#e4e4e4;padding:7px;margin-bottom:16px">Parking Conditions: Entry between before 8:30 Am and Exit after 4:30Pm on the same day. Single entry and exit.</p><br><br><br>
                            <!-- <br>
                            <br>
                            <ul style="margin: 0px; padding: 0px;">
                                <li style="margin: 2px;">✓ Savings and a discounted rate</li>
                                <li style="margin: 2px;">✓ Tailored to business hours </li>
                                <li style="margin: 2px;">✓ Flexibility for a late stay at the office or early morning train trip </li>
                            </ul>
                            <br>
                            <br>
                            <div style="background-color: yellow; border-radius: 20px; border: solid 1px; padding: 10px; text-align: center;">
                                <p style="font-size: 13px; line-height: 18px; margin: 0px; padding: 0px;">Parking Conditions: Entry between before 8:30 Am and Exit after 4:30Pm on the same day. Single entry and exit.</p>
                            </div> -->
                            
                        </div>
                        <!-- <div style="height: 146px;"></div> -->
                        <!-- <div class="pricing-btn rounded-buttons text-center">
                            <a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a>
                        </div> -->
                        <!-- <div class="form-input light-rounded-buttons mt-30" style="text-align:center">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="#">LEARN MORE</a></button>
                        </div> -->
                        <div class="form-input light-rounded-buttons" style="text-align:center;">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button>
                        </div>
                        <!-- <div class="form-input light-rounded-buttons mt-30" style="margin: 0 40px;">
                            <button class="main-btn light-rounded-two">LEARN MORE</button>
                        </div>  -->

                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-9">
                    <div class="pricing-style mt-30" style="min-height: 400px;border:1px dashed">
                        <div class="pricing-icon text-center">
                            <img src="assets/images/basic.svg" alt="">
                        </div>
                        <div class="pricing-header text-center">
                            <h5 class="sub-title">Monthly Parking</h5>
                            <p class="month"><span class="price">$399 </span>/month</p>
                        </div>
                        <div class="pricing-list">
                            <p class="fs12" style="text-align:Center;">NRS Parking provides permanent parking solutions at a monthly rate:</p> 

                            <ul class="custom_list_style custom_list_arrow" style="text-align: left; margin-top:17px;margin-bottom:17px;">
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>Unlimited entry and exit</li>
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>Discounted rate and savings</li>
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>24/7 access</li>
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>A guaranteed, dedicated car parking space for your needs</li>
                            </ul>

                            <p class="fs12" style="">Is Monthly Parking for you?</p>
                            <ul class="custom_list_style custom_list_arrow" style="text-align: left; margin-top:15px;margin-bottom:15px;">
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>A no-hassle, all-hours parking spot close to work</li>
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>Never worry about parking fines or 2P street spaces again</li>
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>Convenient billing</li>
                                <li class="custom_list_style" style="color:#6c6c6c; font-size:12px;margin-top:0px;color:#121212;"> <i class="fas fa-arrow-right"></i>No lock-in agreements</li>
                            </ul> 
                            <p class="fs12" style="text-align:Center;">With Monthly Parking, you can use your dedicated NRS Parking car park, 24 hours a day, 7 days a week with a personal access code for unlimited, easy access.</p> 
                            <p class="fs12" style="text-align:Center;">Enquire with one of our friendly team members by email at national.r.services@gmail.com or call us at 0434 207 933 for more information and register today.</p>

                            <!-- <p class="fs12">NRS Parking provides permanent parking solutions at a monthly rate:</p> -->
                            <!-- <ul style="margin: 0px; padding: 0px;">
                                <li style="margin: 0px;">✓ Unlimited entry and exit</li>
                                <li style="margin: 0px;">✓ Discounted rate and savings </li>
                                <li style="margin: 0px;">✓ 24/7 access</li>
                                <li style="margin: 0px;">✓ A guaranteed, dedicated car parking space for your needs </li>
                            </ul><br>
                            <p class="fs12">Is Monthly Parking for you?</p>
                            <ul style="margin: 0px; padding: 0px;">
                                <li style="margin: 0px;">✓ A no-hassle, all-hours parking spot close to work</li>
                                <li style="margin: 0px;">✓ Never worry about parking fines or 2P street spaces again </li>
                                <li style="margin: 0px;">✓ Security and undercover protection for you and your car</li>
                                <li style="margin: 0px;">✓ Convenient billing  </li>
                                <li style="margin: 0px;">✓ No lock-in agreements</li>
                            </ul>
                            <p class="fs12">With Monthly Parking, you can use your dedicated NRS Parking car park, 24 hours a day, 7 days a week with a personal access code for unlimited, easy access. </p>
                            <p class="fs12">Enquire with one of our friendly team members by email at national.r.services@gmail.com or call us at 0434 207 933 for more information and register today.</p> -->
                        </div>
                        <!-- <div class="pricing-btn rounded-buttons text-center">
                            <a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a>
                        </div> -->
                        <!-- <div class="form-input light-rounded-buttons mt-30" style="text-align:center">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="#">LEARN MORE</a></button>
                        </div>  -->
                        <div class="form-input light-rounded-buttons" style="text-align:center;">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button>
                        </div>   
                    </div>
                </div>
                
            </div>
        </div> <!-- container -->
    </section>

    <!--====== PRINICNG ENDS ======-->
    
    <!--====== ABOUT PART START ======-->
<!--
    <section id="about" class="about-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="faq-content mt-45">
                        <div class="about-title">
                            <h6 class="sub-title">A Little More About Us</h6>
                            <h4 class="title">Frequently Asked Questions <br> About Our Site</h4>
                        </div>
                        <div class="about-accordion">
                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <a href="#" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Frequently Asked Question One</a>
                                    </div>

                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p class="text">Morbi vehicula arcu et pellentesque tincidunt. Nunc ligula nulla, lobortis a elementum non, vulputate ut arcu. Aliquam erat volutpat. Nullam lacinia felis.</p>
                                        </div>
                                    </div> 
                                </div>
                                <div class="card">
                                    <div class="card-header" id="headingTwo">
                                        <a href="#" class="collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Frequently Asked Question Two</a>
                                    </div>
                                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p class="text">Morbi vehicula arcu et pellentesque tincidunt. Nunc ligula nulla, lobortis a elementum non, vulputate ut arcu. Aliquam erat volutpat. Nullam lacinia felis.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="headingThree">
                                        <a href="#" class="collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Frequently Asked Question Three</a>
                                    </div>
                                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p class="text">Morbi vehicula arcu et pellentesque tincidunt. Nunc ligula nulla, lobortis a elementum non, vulputate ut arcu. Aliquam erat volutpat. Nullam lacinia felis.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="headingFore">
                                        <a href="#" class="collapsed" data-toggle="collapse" data-target="#collapseFore" aria-expanded="false" aria-controls="collapseFore">Frequently Asked Question Four</a>
                                    </div>
                                    <div id="collapseFore" class="collapse" aria-labelledby="headingFore" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p class="text">Morbi vehicula arcu et pellentesque tincidunt. Nunc ligula nulla, lobortis a elementum non, vulputate ut arcu. Aliquam erat volutpat. Nullam lacinia felis.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="headingFive">
                                        <a href="#" class="collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">Frequently Asked Question Five</a>
                                    </div>
                                    <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p class="text">Morbi vehicula arcu et pellentesque tincidunt. Nunc ligula nulla, lobortis a elementum non, vulputate ut arcu. Aliquam erat volutpat. Nullam lacinia felis.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="about-image mt-50">
                        <img src="assets/images/about.jpg" alt="about">
                    </div>
                </div>
            </div>
        </div>
    </section>
-->
    <!--====== ABOUT PART ENDS ======-->
    
    <!--====== TESTIMONIAL PART START ======-->
<!--
    <section id="testimonial" class="testimonial-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-xl-5 col-lg-6">
                    <div class="testimonial-left-content mt-45">
                        <h6 class="sub-title">Testimonials</h6>
                        <h4 class="title">What Clients Says <br> About Us</h4>
                        <ul class="testimonial-line">
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                        </ul>
                        <p class="text">Duis et metus et massa tempus lacinia. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Maecenas ultricies, orci molestie blandit interdum. <br> <br> ipsum ante pellentesque nisl, eget mollis turpis quam nec eros. ultricies, orci molestie blandit interdum.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="testimonial-right-content mt-50">
                        <div class="quota">
                            <i class="lni lni-quotation"></i>
                        </div>
                        <div class="testimonial-content-wrapper testimonial-active">
                            <div class="single-testimonial">
                                <div class="testimonial-text">
                                    <p class="text">“Praesent scelerisque, odio eu fermentum malesuada, nisi arcu volutpat nisl, sit amet convallis nunc turp.”</p>
                                </div>
                                <div class="testimonial-author d-sm-flex justify-content-between">
                                    <div class="author-info d-flex align-items-center">
                                        <div class="author-image">
                                            <img src="assets/images/author-1.jpg" alt="author">
                                        </div>
                                        <div class="author-name media-body">
                                            <h5 class="name">Mr. Jems Bond</h5>
                                            <span class="sub-title">CEO Mbuild Firm</span>
                                        </div>
                                    </div>
                                    <div class="author-review">
                                        <ul class="star">
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                        </ul>
                                        <span class="review">( 7 Reviews )</span>
                                    </div>
                                </div>
                            </div>
                            <div class="single-testimonial">
                                <div class="testimonial-text">
                                    <p class="text">“Praesent scelerisque, odio eu fermentum malesuada, nisi arcu volutpat nisl, sit amet convallis nunc turp.”</p>
                                </div>
                                <div class="testimonial-author d-sm-flex justify-content-between">
                                    <div class="author-info d-flex align-items-center">
                                        <div class="author-image">
                                                <img src="assets/images/author-2.jpg" alt="author">
                                        </div>
                                        <div class="author-name media-body">
                                            <h5 class="name">Mr. Jems Bond</h5>
                                            <span class="sub-title">CEO Mbuild Firm</span>
                                        </div>
                                    </div>
                                    <div class="author-review">
                                        <ul class="star">
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                        </ul>
                                        <span class="review">( 7 Reviews )</span>
                                    </div>
                                </div>
                            </div>
                            <div class="single-testimonial">
                                <div class="testimonial-text">
                                    <p class="text">“Praesent scelerisque, odio eu fermentum malesuada, nisi arcu volutpat nisl, sit amet convallis nunc turp.”</p>
                                </div>
                                <div class="testimonial-author d-sm-flex justify-content-between">
                                    <div class="author-info d-flex align-items-center">
                                        <div class="author-image">
                                                <img src="assets/images/author-3.jpg" alt="author">
                                        </div>
                                        <div class="author-name media-body">
                                            <h5 class="name">Mr. Jems Bond</h5>
                                            <span class="sub-title">CEO Mbuild Firm</span>
                                        </div>
                                    </div>
                                    <div class="author-review">
                                        <ul class="star">
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                            <li><i class="lni lni-star-filled"></i></li>
                                        </ul>
                                        <span class="review">( 7 Reviews )</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
-->
    <!--====== TESTIMONIAL PART ENDS ======-->
    
    <!--====== TEAM START ======-->
<!--
    <section id="team" class="team-area pt-120 pb-130">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                    <div class="section-title text-center pb-30">
                        <h3 class="title">Meet The Team</h3>
                        <p class="text">Stop wasting time and money designing and managing a website that doesn’t get results. Happiness guaranteed!</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-6">
                    <div class="team-style-eleven text-center mt-30 wow fadeIn" data-wow-duration="1s" data-wow-delay="0s">
                        <div class="team-image">
                            <img src="assets/images/team-1.jpg" alt="Team">
                        </div>
                        <div class="team-content">
                            <div class="team-social">
                                <ul class="social">
                                    <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
                                    <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-instagram"></i></a></li>
                                </ul>
                            </div>
                            <h4 class="team-name"><a href="#">Jeffery Riley</a></h4>
                            <span class="sub-title">Art Director</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="team-style-eleven text-center mt-30 wow fadeIn" data-wow-duration="1s" data-wow-delay="0s">
                        <div class="team-image">
                            <img src="assets/images/team-2.jpg" alt="Team">
                        </div>
                        <div class="team-content">
                            <div class="team-social">
                                <ul class="social">
                                    <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
                                    <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-instagram"></i></a></li>
                                </ul>
                            </div>
                            <h4 class="team-name"><a href="#">Riley Beata</a></h4>
                            <span class="sub-title">Web Developer</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="team-style-eleven text-center mt-30 wow fadeIn" data-wow-duration="1s" data-wow-delay="0s">
                        <div class="team-image">
                            <img src="assets/images/team-3.jpg" alt="Team">
                        </div>
                        <div class="team-content">
                            <div class="team-social">
                                <ul class="social">
                                    <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
                                    <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-instagram"></i></a></li>
                                </ul>
                            </div>
                            <h4 class="team-name"><a href="#">Mark A. Parker</a></h4>
                            <span class="sub-title">UX Designer</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
-->
    <!--====== TEAM  ENDS ======-->
    
    <!--====== CONTACT PART START ======-->

    <section id="contact" class="contact-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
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
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-wrapper form-style-two pt-115">
                        <h4 class="contact-title pb-10"><i class="lni lni-envelope"></i> Leave <span>A Message.</span></h4>
                        
                        <form id="contact-form" action="assets/contact.php" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-input mt-25">
                                        <label>Name</label>
                                        <div class="input-items default">
                                            <input name="name" type="text" placeholder="Name">
                                            <i class="lni lni-user"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <div class="col-md-6">
                                    <div class="form-input mt-25">
                                        <label>Email</label>
                                        <div class="input-items default">
                                            <input type="email" name="email" placeholder="Email">
                                            <i class="lni lni-envelope"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <div class="col-md-12">
                                    <div class="form-input mt-25">
                                        <label>Massage</label>
                                        <div class="input-items default">
                                            <textarea name="massage" placeholder="Massage"></textarea>
                                            <i class="lni lni-pencil-alt"></i>
                                        </div>
                                    </div> <!-- form input -->
                                </div>
                                <p class="form-message"></p>
                                <div class="col-md-12">
                                    <div class="form-input light-rounded-buttons mt-30">
                                        <button class="main-btn light-rounded-two">Send Message</button>
                                    </div> 
                                    <!-- form input -->
                                </div>
                            </div>
                        </form>
                    </div> <!-- contact wrapper form -->
                </div>
            </div>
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
    
    <!--====== SLIDER PART START ======-->

    <section id="booking" class="booking-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <h2 class="main_about_headings">Booking on the run</h2>

                    <!-- <div class="section-title text-center pb-25"> -->
                        <!-- <h3 class="title">Booking on the run</h3> -->
                        <!-- <p class="text"><strong>Parking Made Easier</strong></p> -->
                    <!-- </div> -->
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12 col-md-12">
                    <div class="section-title pb-25">
                        <!-- <p class="text">Introducing the NRS Parking – St Leonards Mobile Booking.</p>
                        <p class="text"> Our booking portal is supported for easy use on your mobile device.</p>
                        <p class="text">This makes it easier than ever to book a parking spot for your upcoming visit in seconds. </p>
                        <p class="text"> Book for a one-off casual visit, book in advance, sign up for a permanent spot at our monthly rate.
                        </p> -->
                        <!-- <ul class="text" style="text-align: left;line-height:24px"> -->
                        <ul class="custom_list_style custom_list_arrow" style="text-align: left; line-height:27px;margin-top:24px;color:#6c6c6c;margin-left:20px;">
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Introducing the NRS Parking – St Leonards Mobile Booking.</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Our booking portal is supported for easy use on your mobile device.</li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> This makes it easier than ever to book a parking spot for your upcoming visit in seconds. </li>
                            <li class="custom_list_style"><i class="fas fa-arrow-right"></i> Book for a one-off casual visit, book in advance, sign up for a permanent spot at our monthly rate. </li>
                        </ul>
                    </div>
                    <div class="section-title text-center">
                        <div class="form-input light-rounded-buttons">
                            <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button>
                        </div> 
                    </div>

                    
                    <!-- <div class="section-title text-center pb-25"> -->
                        <!-- <button class="btn btn-primary sign_up_button"><a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button> -->

                        <!-- <a class="solid" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a> -->
                    <!-- </div> -->
                </div>
            </div>
        </div>
    </section>

    <!--====== SLIDER PART ENDS ======-->

    <!--====== FOOTER PART START ======-->

    <!-- <section class="footer-area footer-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="footer-logo text-center">
                        <a class="mt-30" href="<?=base_url()?>">
                            <img style="width: 80px;" src="<?=base_url()?>awedget/img/logo.png" alt="Logo">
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
                        <p class="text">&copy; Copyright <?=date('Y')?> | National Recruitment services (NRS) Parking | All Rights Reserved

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

     <section class="footer-area footer-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="copyright" style="padding-top:15px;">
                        <p class="text">&copy; Copyright <?=date('Y')?> | National Recruitment services (NRS) Parking | All Rights Reserved

                        </p>
                    </div>
                </div>

                <div class="col-lg-3">
                    <ul class="social" style="padding-top:10px;">
                        <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
                        <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                        <li><a href="#"><i class="lni lni-instagram-original"></i></a></li>
                        <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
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
    <script src="<?=base_url()?>awedget/frontend/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/vendor/modernizr-3.7.1.min.js"></script>
    
    <!--====== Bootstrap js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/popper.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/bootstrap.min.js"></script>
    
    <!--====== Slick js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/slick.min.js"></script>
    
    <!--====== Magnific Popup js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/jquery.magnific-popup.min.js"></script>
    
    <!--====== Ajax Contact js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/ajax-contact.js"></script>
    
    <!--====== Isotope js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/imagesloaded.pkgd.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/isotope.pkgd.min.js"></script>
    
    <!--====== Scrolling Nav js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/jquery.easing.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/scrolling-nav.js"></script>
    
    <!--====== Main js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/main.js"></script>

    
</body>

</html>
