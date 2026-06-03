@extends('layouts.frontend.app')
@section('content')
    <!-- preloader -->
    <div class="preloader">
        <div class="status">
            <img src="{{asset('frontend/assets/images/aLl_happy_events_final.png')}}" alt="">
        </div>
    </div>
    <!-- end preloader -->
    <!-- CITY POPUP -->
    <div id="cityPopup" class="city-popup-overlay">
        <div class="city-popup-box">

            <!-- Close -->
            <span id="closeCityPopup" class="city-close">&times;</span>

            <!-- Search Bar -->
            <div class="city-search-wrap">
                <i class="fa fa-search"></i>
                <input type="text" placeholder="Search City, State...">
            </div>

            <!-- City Columns -->
            <div class="city-columns">

                <div class="city-col">
                    <h4>Top Cities</h4>
                    <a href="#">All Cities</a>
                    <a href="#">Delhi NCR</a>
                    <a href="#">Mumbai</a>
                    <a href="#">Bangalore</a>
                    <a href="#">Chennai</a>
                    <a href="#">Pune</a>
                    <a href="#">Lucknow</a>
                    <a href="#">Jaipur</a>
                    <a href="#">Kolkata</a>
                    <a href="#">Hyderabad</a>
                </div>

                <div class="city-col">
                    <h4>Popular Cities</h4>
                    <a href="#">Gurgaon</a>
                    <a href="#">Goa</a>
                    <a href="#">Udaipur</a>
                    <a href="#">Jim Corbett</a>
                    <a href="#">Chandigarh</a>
                    <a href="#">Indore</a>
                    <a href="#">Agra</a>
                    <a href="#">Kanpur</a>
                    <a href="#">Ahmedabad</a>
                    <a href="#">Navi Mumbai</a>
                </div>

                <div class="city-col">
                    <h4>Other Cities</h4>
                    <a href="#">Nagpur</a>
                    <a href="#">Dehradun</a>
                    <a href="#">Thane</a>
                    <a href="#">Surat</a>
                    <a href="#">Vadodara</a>
                    <a href="#">Raipur</a>
                    <a href="#">Mysore</a>
                    <a href="#">Hubli</a>
                    <a href="#">Dhitara</a>
                    <a href="#">Toranagallu</a>
                </div>

                <div class="city-col">
                    <h4>States</h4>
                    <a href="#">Kerala</a>
                    <a href="#">Rajasthan</a>
                    <a href="#">Himachal Pradesh</a>
                    <a href="#">Maharashtra</a>

                    <h4 style="margin-top:20px;">International Cities</h4>
                    <a href="#">Dubai</a>
                    <a href="#">Thailand</a>
                    <a href="#">Bali</a>
                    <a href="#">Abu Dhabi</a>
                </div>

            </div>

        </div>
    </div>


    <!-- =============================
       *
       *   Page Content Start
       *
      =============================== -->

    <!-- Hero-section -->
    <section class="slider-wrap style-second">
        <div class="slider-content">
            <div class="container">
                <div class="row">
                    <div class="col-xl-10 col-lg-12 mx-auto">

                        <h1>Find Most Trusted Vendors for All Your Celebrations</h1>
                        <p class="lead txt-white text-center">
                            Explore verified venues, photographers, makeup artists, and more — with genuine reviews,
                            transparent pricing, and real availability.
                        </p>

                        <div class="form-bg row no-gutters align-items-center">
                            <div class="col-12 col-md-5">
                                <select class="form-light-select theme-combo home-select-1" name="state">
                                    <option>Select Vendor Category</option>
                                    <option value="AL">Wedding Venues</option>
                                    <option value="WY">Photographers</option>
                                    <option value="WY">Bridal Makeup</option>
                                    <option value="WY">Decor & Planning</option>
                                    <option value="WY">Catering Services</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-5">
                                <div class="px-2 w-100">
                                    <select class="form-light-select theme-combo home-select-2" name="state">
                                        <option>Select Location</option>
                                        <option value="AL">Hyderabad</option>
                                        <option value="WY">Vijayawada</option>
                                        <option value="WY">Chennai</option>
                                        <option value="WY">Bengaluru</option>
                                        <option value="WY">Mumbai</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-2">
                                <a href="" class="btn btn-default text-nowrap btn-block">Search Now</a>
                            </div>

                        </div>

                        <p class="lead txt-white text-center">Or browse featured categories</p>

                        <div class="slider-category">
                            <a href="javascript:"><i class="weddingdir_cake_floor"></i></a>
                            <a href="javascript:"><i class="weddingdir_fashion"></i></a>
                            <a href="javascript:"><i class="weddingdir_cup_cakes"></i></a>
                            <a href="javascript:"><i class="weddingdir_flowers"></i></a>
                            <a href="javascript:"><i class="weddingdir_music"></i></a>

                            <a href="javascript:" class="more-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </a>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <main id="body-content">

        <!-- Most Popular Categories Start -->
   <section class="wide-tb-120">
    <div class="container">

        <!-- Section Title -->
        <div class="section-title text-center">
            <h1>Popular Wedding Categories</h1>
            <p>
                Browse trusted vendors across India for venues,
                photography, bridal fashion, décor and more.
            </p>
        </div>

        <!-- Categories Slider -->
        <div class="owl-carousel owl-theme dots-black" id="slider-categories">

            <!-- Category -->
            <div class="item">
                <div class="popular-categories">
                    <img src="{{ asset('frontend/assets/images/categories/blanket_hall.png') }}" alt="Venues & Banquet Halls">

                    <div class="content-wrap">
                        <div class="content">
                            <div class="mt-auto d-flex align-items-center justify-content-between w-100">

                                <div class="catlinks">
                                    <a href="#">
                                        <h3>Venues & Banquet Halls</h3>
                                    </a>

                                    <a href="#">
                                        <span class="count-listings">12 Vendors</span>
                                    </a>
                                </div>

                                <a href="#" class="icon">
                                    <i class="weddingdir_venue"></i>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div class="item">
                <div class="popular-categories">
                    <img src="{{ asset('frontend/assets/images/categories/photography.png') }}" alt="Photography & Films">

                    <div class="content-wrap">
                        <div class="content">
                            <div class="mt-auto d-flex align-items-center justify-content-between w-100">

                                <div class="catlinks">
                                    <a href="#">
                                        <h3>Photography & Films</h3>
                                    </a>

                                    <a href="#">
                                        <span class="count-listings">32 Vendors</span>
                                    </a>
                                </div>

                                <a href="#" class="icon">
                                    <i class="weddingdir_camera"></i>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div class="item">
                <div class="popular-categories">
                    <img src="{{ asset('frontend/assets/images/categories/categories_3.jpg') }}" alt="Cakes & Desserts">

                    <div class="content-wrap">
                        <div class="content">
                            <div class="mt-auto d-flex align-items-center justify-content-between w-100">

                                <div class="catlinks">
                                    <a href="#">
                                        <h3>Cakes & Desserts</h3>
                                    </a>

                                    <a href="#">
                                        <span class="count-listings">10 Vendors</span>
                                    </a>
                                </div>

                                <a href="#" class="icon">
                                    <i class="weddingdir_cake"></i>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div class="item">
                <div class="popular-categories">
                    <img src="{{ asset('frontend/assets/images/categories/music.png') }}" alt="Music & Entertainment">

                    <div class="content-wrap">
                        <div class="content">
                            <div class="mt-auto d-flex align-items-center justify-content-between w-100">

                                <div class="catlinks">
                                    <a href="#">
                                        <h3>Music & Entertainment</h3>
                                    </a>

                                    <a href="#">
                                        <span class="count-listings">10 Vendors</span>
                                    </a>
                                </div>

                                <a href="#" class="icon">
                                    <i class="weddingdir_music"></i>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div class="item">
                <div class="popular-categories">
                    <img src="{{ asset('frontend/assets/images/categories/bridal_fashion.png') }}" alt="Bridal Fashion">

                    <div class="content-wrap">
                        <div class="content">
                            <div class="mt-auto d-flex align-items-center justify-content-between w-100">

                                <div class="catlinks">
                                    <a href="#">
                                        <h3>Bridal Fashion</h3>
                                    </a>

                                    <a href="#">
                                        <span class="count-listings">10 Vendors</span>
                                    </a>
                                </div>

                                <a href="#" class="icon">
                                    <i class="weddingdir_fashion"></i>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category -->
            <div class="item">
                <div class="popular-categories">
                    <img src="{{ asset('frontend/assets/images/categories/rituals.png') }}" alt="Wedding Rituals">

                    <div class="content-wrap">
                        <div class="content">
                            <div class="mt-auto d-flex align-items-center justify-content-between w-100">

                                <div class="catlinks">
                                    <a href="#">
                                        <h3>Wedding Rituals</h3>
                                    </a>

                                    <a href="#">
                                        <span class="count-listings">10 Vendors</span>
                                    </a>
                                </div>

                                <a href="#" class="icon">
                                    <i class="weddingdir_pheras"></i>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
        <!-- Most Popular Categories End -->

        <!-- Popular locations Start -->
        <section class="wide-tb-120 bg-light-gray">
            <div class="container">
                <div class="section-title text-center">
                    <h1>Popular Wedding Locations</h1>
                    <p>Discover top wedding venues and vendors across India’s most loved cities</p>
                </div>

                <div class="row">

                    <!-- Popular Locations Alternate -->
                    <div class="col-md-6 col-lg-3 col-xl-4">
                        <div class="popular-locations-alternate">
                            <div class="overlay-box">
                                <div class="mt-auto">
                                    <h3>
                                        <a href="#">Hyderabad</a>
                                        <span>120+ Listings</span>
                                    </h3>
                                </div>
                            </div>
                            <img src="{{asset('frontend/assets/images/locations/location_1.jpg')}}" alt="">
                        </div>
                    </div>
                    <!-- Popular Locations Alternate -->

                    <!-- Popular Locations Alternate -->
                    <div class="col-md-6 col-lg-3 col-xl-4">
                        <div class="popular-locations-alternate">
                            <div class="overlay-box">
                                <div class="mt-auto">
                                    <h3>
                                        <a href="#">Vijayawada</a>
                                        <span>95+ Listings</span>
                                    </h3>
                                </div>
                            </div>
                            <img src="{{asset('frontend/assets/images/locations/location_2.jpg')}}" alt="">
                        </div>
                    </div>
                    <!-- Popular Locations Alternate -->

                    <!-- Popular Locations Alternate -->
                    <div class="col-md-6 col-lg-3 col-xl-4">
                        <div class="popular-locations-alternate">
                            <div class="overlay-box">
                                <div class="mt-auto">
                                    <h3>
                                        <a href="#">Tirupati</a>
                                        <span>150+ Listings</span>
                                    </h3>
                                </div>
                            </div>
                            <img src="{{asset('frontend/assets/images/locations/loaction_3.jpg')}}" alt="">
                        </div>
                    </div>
                    <!-- Popular Locations Alternate -->

                    <!-- Popular Locations Alternate -->
                    <div class="col-md-6 col-lg-3 col-xl-4">
                        <div class="popular-locations-alternate">
                            <div class="overlay-box">
                                <div class="mt-auto">
                                    <h3>
                                        <a href="#">Rajahmundry</a>
                                        <span>80+ Listings</span>
                                    </h3>
                                </div>
                            </div>
                            <img src="{{asset('frontend/assets/images/locations/location_4.jpg')}}" alt="">
                        </div>
                    </div>
                    <!-- Popular Locations Alternate -->

                    <!-- Popular Locations Alternate -->
                    <div class="col-md-6 col-lg-3 col-xl-4">
                        <div class="popular-locations-alternate">
                            <div class="overlay-box">
                                <div class="mt-auto">
                                    <h3>
                                        <a href="#">Vizag</a>
                                        <span>200+ Listings</span>
                                    </h3>
                                </div>
                            </div>
                            <img src="{{asset('frontend/assets/images/locations/location_5.jpg')}}" alt="">
                        </div>
                    </div>
                    <!-- Popular Locations Alternate -->

                    <!-- Popular Locations Alternate -->
                    <div class="col-md-6 col-lg-3 col-xl-4">
                        <div class="popular-locations-alternate">
                            <div class="overlay-box">
                                <div class="mt-auto">
                                    <h3>
                                        <a href="#">Warangal</a>
                                        <span>110+ Listings</span>
                                    </h3>
                                </div>
                            </div>
                            <img src="{{asset('frontend/assets/images/locations/location_6.jpg')}}" alt="">
                        </div>
                    </div>
                    <!-- Popular Locations Alternate -->

                </div>
            </div>
        </section>
        <!-- Popular locations End -->

        <!-- Top Wedding Vendors Start -->
     <section class="wide-tb-120">
    <div class="container">

        <!-- Section Title -->
        <div class="section-title text-center">
            <h1>Top Wedding Vendors</h1>
            <p>
                Handpicked professionals trusted by thousands
                of Indian couples
            </p>
        </div>

        <!-- Vendors Row -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

            <!-- Vendor Listing -->
            <div class="col">
                <div class="vendor-wrap-alt">

                    <div class="img">
                        <img src="{{ asset('frontend/assets/images/vendors/vendor_1.png') }}"
                            alt="Cool Wed Photographers">

                        <div class="img-content">
                            <span class="rating">4.7</span>

                            <a href="#" class="favorite">
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">

                        <div class="vendor-heading">
                            <h3>
                                <i class="weddingdir_camera"></i>

                                <a href="#">
                                    Cool Wed Photographers
                                </a>
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Vendor Listing End -->


            <!-- Vendor Listing -->
            <div class="col">
                <div class="vendor-wrap-alt">

                    <div class="img">
                        <img src="{{ asset('frontend/assets/images/vendors/vendor_2.png') }}"
                            alt="Royal Convention & Banquet Hall">

                        <div class="img-content">
                            <span class="rating">4.8</span>

                            <a href="#" class="favorite">
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">

                        <div class="vendor-heading">
                            <h3>
                                <i class="weddingdir_venue"></i>

                                <a href="#">
                                    Royal Convention & Banquet Hall
                                </a>
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Vendor Listing End -->


            <!-- Vendor Listing -->
            <div class="col">
                <div class="vendor-wrap-alt">

                    <div class="img">
                        <img src="{{ asset('frontend/assets/images/vendors/vendor_3.png') }}"
                            alt="Bloom & Petals Wedding Florist">

                        <div class="img-content">
                            <span class="rating">4.6</span>

                            <a href="#" class="favorite">
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">

                        <div class="vendor-heading">
                            <h3>
                                <i class="weddingdir_flowers"></i>

                                <a href="#">
                                    Bloom & Petals Wedding Florist
                                </a>
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Vendor Listing End -->


            <!-- Vendor Listing -->
            <div class="col">
                <div class="vendor-wrap-alt">

                    <div class="img">
                        <img src="{{ asset('frontend/assets/images/vendors/vendor_4.png') }}"
                            alt="Sweet Oven Wedding Cakes">

                        <div class="img-content">
                            <span class="rating">4.5</span>

                            <a href="#" class="favorite">
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">

                        <div class="vendor-heading">
                            <h3>
                                <i class="weddingdir_cake_stand"></i>

                                <a href="#">
                                    Sweet Oven Wedding Cakes
                                </a>
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Vendor Listing End -->


            <!-- Vendor Listing -->
            <div class="col">
                <div class="vendor-wrap-alt">

                    <div class="img">
                        <img src="{{ asset('frontend/assets/images/vendors/vendor_5.png') }}"
                            alt="Bridal Couture Studio">

                        <div class="img-content">
                            <span class="rating">4.7</span>

                            <a href="#" class="favorite">
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">

                        <div class="vendor-heading">
                            <h3>
                                <i class="weddingdir_fashion"></i>

                                <a href="#">
                                    Bridal Couture Studio
                                </a>
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Vendor Listing End -->


            <!-- Vendor Listing -->
            <div class="col">
                <div class="vendor-wrap-alt">

                    <div class="img">
                        <img src="{{ asset('frontend/assets/images/vendors/vendor_6.png') }}"
                            alt="DJ Beats Music Crew">

                        <div class="img-content">
                            <span class="rating">4.9</span>

                            <a href="#" class="favorite">
                                <i class="fa fa-heart-o"></i>
                            </a>
                        </div>
                    </div>

                    <div class="content">

                        <div class="vendor-heading">
                            <h3>
                                <i class="weddingdir_music"></i>

                                <a href="#">
                                    DJ Beats Music Crew
                                </a>
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
            <!-- Vendor Listing End -->

        </div>
        <!-- Vendors Row End -->

    </div>
</section>
        <!-- Top Wedding Vendors End -->


        <!-- Callout Style Main Start -->
        <section class="call-out-bg">
            <div class="overlay"></div>
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-6">
                        <h1 class="mb-md-0 txt-white">
                            Planning Your Big Day? Find Trusted Wedding Vendors Instantly
                        </h1>
                    </div>

                    <div class="col-lg-6 text-lg-right mt-lg-0 mt-md-4">
                        <a href="javascript:" class="btn btn-default btn-rounded btn-lg mr-3 mb-3">
                            Get Started
                        </a>
                        <a href="javascript:" class="btn btn-outline-default btn-rounded btn-lg mb-3">
                            Explore Services
                        </a>
                    </div>

                </div>
            </div>
        </section>
        <!-- Callout Style Main End -->


        <!-- Real Wedding Start -->
        <section class="wide-tb-120">
            <div class="container">
                <div class="section-title text-center">
                    <h1>Real Weddings</h1>
                    <p>Beautiful love stories from couples across India</p>
                </div>

                <div class="row">
                    <!-- Real Wedding Stories -->
                    <div class="col-lg-4 col-md-6">
                        <div class="real-wedding-wrap top-heading">

                            <div class="real-wedding">
                                <div class="head">
                                    <h3><a href="">Aaradhya Weds Karthik</a></h3>
                                    <p><i class="fa fa-map-marker"></i> Hyderabad, Telangana</p>
                                </div>
                                <div class="img">
                                    <div class="overlay">
                                        <i class="weddingdir_heart_double_alt"></i>
                                        Our Story
                                    </div>
                                    <a href="">
                                        <img src="{{asset('frontend/assets/images/realwedding/wedding_1_1.jpg')}}" alt="">
                                    </a>
                                    <div class="date">March 12, 2023</div>
                                </div>
                                <ul class="list-unstyled gallery">
                                    <li><a href=""><img src="{{asset('frontend/assets/images/realwedding/wedding_1_2.jpg')}}" alt=""></a></li>
                                    <li><a href=""><img src="{{asset('frontend/assets/images/realwedding/wedding_1_3.jpg')}}" alt=""></a></li>
                                    <li>
                                        <a href="">
                                            <div class="load-more">Load <br>More</div>
                                            <img src="{{asset('frontend/assets/images/realwedding/wedding_1_4.jpg')}}" alt="">
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <!-- Real Wedding Stories -->

                    <!-- Real Wedding Stories -->
                    <div class="col-lg-4 col-md-6">
                        <div class="real-wedding-wrap top-heading">
                            <div class="real-wedding">
                                <div class="head">
                                    <h3><a href="">Meera Weds Raghav</a></h3>
                                    <p><i class="fa fa-map-marker"></i> Bengaluru, Karnataka</p>
                                </div>
                                <div class="img">
                                    <div class="overlay">
                                        <i class="weddingdir_heart_double_alt"></i>
                                        Our Story
                                    </div>
                                    <a href="">
                                        <img src="{{asset('frontend/assets/images/realwedding/wedding_2_1.jpg')}}" alt="">
                                    </a>
                                    <div class="date">November 02, 2022</div>
                                </div>
                                <ul class="list-unstyled gallery">
                                    <li><a href=""><img src="{{asset('frontend/assets/images/realwedding/wedding_2_2.jpg')}}" alt=""></a></li>
                                    <li><a href=""><img src="{{asset('frontend/assets/images/realwedding/wedding_2_3.jpg')}}" alt=""></a></li>
                                    <li>
                                        <a href="">
                                            <div class="load-more">Load <br>More</div>
                                            <img src="{{asset('frontend/assets/images/realwedding/wedding_2_4.jpg')}}" alt="">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Real Wedding Stories -->

                    <!-- Real Wedding Stories -->
                    <div class="col-lg-4 col-md-6 mx-auto">
                        <div class="real-wedding-wrap top-heading">
                            <div class="real-wedding">
                                <div class="head">
                                    <h3><a href="">Ishita Weds Arjun</a></h3>
                                    <p><i class="fa fa-map-marker"></i> Chennai, Tamil Nadu</p>
                                </div>
                                <div class="img">
                                    <div class="overlay">
                                        <i class="weddingdir_heart_double_alt"></i>
                                        Our Story
                                    </div>
                                    <a href="">
                                        <img src="{{asset('frontend/assets/images/realwedding/wedding_3_1.jpg')}}" alt="">
                                    </a>
                                    <div class="date">January 18, 2024</div>
                                </div>
                                <ul class="list-unstyled gallery">
                                    <li><a href=""><img src="{{asset('frontend/assets/images/realwedding/wedding_3_2.jpg')}}" alt=""></a></li>
                                    <li><a href=""><img src="{{asset('frontend/assets/images/realwedding/wedding_3_3.jpg')}}" alt=""></a></li>
                                    <li>
                                        <a href="">
                                            <div class="load-more">Load <br>More</div>
                                            <img src="{{asset('frontend/assets/images/realwedding/wedding_3_4.jpg')}}" alt="">
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Real Wedding Stories -->
                </div>

                <div class="text-center">
                    <a href="javascript:" class="btn btn-default btn-rounded btn-lg">View More Real Weddings</a>
                </div>

            </div>
        </section>
        <!-- Real Wedding End -->


        <!-- Gallery Start -->
        <section class="wide-tb-90">
            <div class="container">
                <div class="section-title text-center mb-4">
                    <h1>Gallery</h1>
                </div>

                <div class="popular-carousel-wrap">

                    <!-- Prev Button -->
                    <button class="pc-prev">&#10094;</button>

                    <!-- Carousel -->
                    <div class="popular-carousel" id="popularCarousel">

                        <!-- CARD 1 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/fashion/fashion_1.png')}}" alt="">
                            <p>Wedding Saree</p>
                        </div>

                        <!-- CARD 2 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/fashion/fashion_4.png')}}" alt="">
                            <p>Mehndhi Outfits</p>
                        </div>

                        <!-- CARD 3 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/fashion/fashion_2.png')}}" alt="">
                            <p>Bridal Fashion</p>
                        </div>

                        <!-- CARD 4 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/categories/rituals.png')}}" alt="">
                            <p>Decorations</p>
                        </div>

                        <!-- CARD 5 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/weddings/coolwed.png')}}" alt="">
                            <p>Pre-Wedding</p>
                        </div>

                        <!-- CARD 1 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/fashion/fashion_1.png')}}" alt="">
                            <p>Wedding Saree</p>
                        </div>

                        <!-- CARD 2 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/fashion/fashion_4.png')}}" alt="">
                            <p>Mehndhi Outfits</p>
                        </div>

                        <!-- CARD 3 -->
                        <div class="pc-item">
                            <img src="{{asset('frontend/assets/images/fashion/fashion_2.png')}}" alt="">
                            <p>Bridal Fashion</p>
                        </div>

                    </div>

                    <!-- Next Button -->
                    <button class="pc-next">&#10095;</button>

                </div>
            </div>
        </section>
        <!-- Gallery End -->


        <!-- project-slider area start -->
        <section class="rr-project-slider-area pt-5 rr-project-slider-bg p-relative fix section_one">
            <div class="container-fluid">
                <div class="section-title text-center">
                    <h1>Latest Blogs</h1>
                    <p>Freash inspiration and trending ideas from Indian weddings</p>
                </div>
                <div class="swiper-container rr-project-active">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="rr-project-slider-item wow rrfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".3s">
                                <div class="rr-project-slider-thumb">
                                    <img src="{{asset('frontend/assets/images/blogs/blog_1.jpg')}}" alt="">
                                </div>
                                <div class="rr-project-slider-content text-center">
                                    <h3 class="rr-project-slider-title"><a href="#" class="bloghead">Bridal
                                            Exhibitions</a></h3>
                                    <p>As grand weddings return, bridal exhibitions are back too—here’s the best of
                                        upcoming
                                        bridal expos in one list.</p>
                                    <a href="#" class="more-link">Updated: Feb 2025</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="rr-project-slider-item wow rrfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".4s">
                                <div class="rr-project-slider-thumb">
                                    <img src="{{asset('frontend/assets/images/blogs/blog_2.jpg')}}" alt="">
                                </div>
                                <div class="rr-project-slider-content text-center">
                                    <h3 class="rr-project-slider-title"><a href="#" class="bloghead">The Best
                                            Facials</a></h3>
                                    <p>wedding planning stress, discover finest facials to rejuvenate your skin and
                                        give you
                                        a serene, ethereal glow.</p>
                                    <a href="#" class="more-link">Updated: Sep 2025</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="rr-project-slider-item wow rrfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".5s">
                                <div class="rr-project-slider-thumb">
                                    <img src="{{asset('frontend/assets/images/blogs/blog_3.jpg')}}" alt="">
                                </div>
                                <div class="rr-project-slider-content text-center">
                                    <h3 class="rr-project-slider-title"><a href="#" class="bloghead">Real Brides
                                            Reveal</a></h3>
                                    <p>Wondering where to shop your bridal outfit? Real brides reveal unique stores
                                        beyond the
                                        usual names.</p>
                                    <a href="#" class="more-link">Updated: Jul 2025</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="rr-project-slider-item wow rrfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".6s">
                                <div class="rr-project-slider-thumb">
                                    <img src="{{asset('frontend/assets/images/blogs/blog_4.jpg')}}" alt="">
                                </div>
                                <div class="rr-project-slider-content text-center">
                                    <h3 class="rr-project-slider-title"><a href="#" class="bloghead">Hiring a
                                            Planner</a></h3>
                                    <p>Planning a wedding can feel like a whirlwind of choices and decisions—so many
                                        vendors and
                                        so many options!</p>
                                    <a href="#" class="more-link">Updated: Nov 2025</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- project-slider area end -->

    </main>


  

    <!-- Back to Top
    ================================================== -->
    <a id="back-to-top" href="javascript:" class="btn btn-outline-primary back-to-top"><i
            class="fa fa-arrow-up"></i></a>


    <!-- Modal -->
    <div class="modal fade" id="login_form" tabindex="-1" aria-labelledby="login_form" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered register-tab">
            <div class="modal-content">
                <div class="modal-body p-0">

                    <div class="d-flex justify-content-between align-items-center p-3 px-4 bg-light-gray">
                        <h2 class="m-0">Welcome to All Happy Events</h2>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-x" fill="currentColor"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </button>
                    </div>

                    <ul class="nav nav-pills mb-3 horizontal-tab-second justify-content-center nav-fill pt-2"
                        id="pills-tab" role="tablist">

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active show" id="pills-login-tab" data-toggle="pill" href="#pills-login"
                                role="tab" aria-controls="pills-login" aria-selected="false">Log In</a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="pills-register-tab" data-toggle="pill" href="#pills-hr-vendor"
                                role="tab" aria-controls="pills-hr-vendor" aria-selected="false">Register</a>
                        </li>
                    </ul>

                    <div class="p-3 px-4 pt-0">

                        <div class="tab-content" id="pills-tabContent">

                            <!-- Login -->
                            <div class="tab-pane fade show active" id="pills-login" role="tabpanel"
                                aria-labelledby="pills-login-tab">

                                <form>

                                    <div class="form-group">
                                        <input type="email" class="form-control" placeholder="Email or Username">
                                    </div>

                                    <div class="form-group">
                                        <input type="password" class="form-control" placeholder="Password">
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox form-dark">
                                            <input type="checkbox" class="custom-control-input" id="customCheck112">
                                            <label class="custom-control-label" for="customCheck112">Remember Me</label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-default btn-rounded mt-3">Log In</button>
                                    </div>
                                </form>

                            </div>

                            <!-- Register -->
                            <div class="tab-pane fade" id="pills-hr-vendor" role="tabpanel"
                                aria-labelledby="pills-register-tab">

                                <form>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col text-center">
                                                <div
                                                    class="custom-control custom-radio custom-control-inline form-dark">
                                                    <input type="radio" id="dgest" name="dgest"
                                                        class="custom-control-input">
                                                    <label class="custom-control-label" for="dgest">Couple</label>
                                                </div>
                                            </div>

                                            <div class="col text-center">
                                                <div
                                                    class="custom-control custom-radio custom-control-inline form-dark">
                                                    <input type="radio" id="owner" name="dgest"
                                                        class="custom-control-input">
                                                    <label class="custom-control-label" for="owner">Vendor</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <input class="form-control" placeholder="Create Username" type="text">
                                    </div>

                                    <div class="form-group">
                                        <input class="form-control" placeholder="Password" type="password">
                                    </div>

                                    <div class="form-group">
                                        <input class="form-control" placeholder="First Name" type="text">
                                    </div>

                                    <div class="form-group">
                                        <input class="form-control" placeholder="Last Name" type="text">
                                    </div>

                                    <div class="form-group">
                                        <input class="form-control" placeholder="Email Address" type="text">
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-default btn-rounded mt-3">Create
                                            Account</button>
                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->

    <!-- SEARCH FULLSCREEN OVERLAY -->
    <div id="searchOverlay" class="search-overlay" aria-hidden="true" role="dialog" aria-label="Site search">

        <!-- Close Button -->
        <button class="close-search" id="closeSearch" aria-label="Close search">&times;</button>

        <!-- Heading -->
        <div class="search-heading">
            Find Everything for Your Perfect Indian Wedding
            <p>Search across verified vendors, photos, ideas & real wedding inspirations.</p>
        </div>

        <!-- Search Bar Area -->
        <div class="search-box">

            <!-- Category dropdown (custom) -->
            <div class="search-dropdown" id="searchCategory" tabindex="0" role="button" aria-haspopup="listbox"
                aria-expanded="false">

                <span class="selected">All</span>
                <i class="fa fa-chevron-down dropdown-arrow" aria-hidden="true"></i>

                <ul class="search-cats" role="listbox" aria-labelledby="searchCategory" tabindex="-1">
                    <li role="option" data-value="all" aria-selected="true">All</li>
                    <li role="option" data-value="vendors">Vendors</li>
                    <li role="option" data-value="photos">Photos</li>
                    <li role="option" data-value="articles">Articles</li>
                </ul>
            </div>

            <input id="searchInput" type="text" class="search-input"
                placeholder="Search for venues, makeup artists, decor, ideas..." aria-label="Search query">

            <input type="hidden" id="searchCategoryValue" name="category" value="all">
        </div>

        <!-- Popular Searches -->
        <div class="popular-search-title">Popular Searches</div>

        <div class="popular-searches" id="popularSearches">
            <button class="tag">Bridal Mehendi Designs</button>
            <button class="tag">Telugu Wedding Decor</button>
            <button class="tag">Bridal Hairstyles Ideas</button>
            <button class="tag">Best Bridal Entry Songs</button>
            <button class="tag">Photographers in Hyderabad</button>
            <button class="tag">Wedding Venues in Chennai</button>
        </div>

    </div>
    <!-- END SEARCH FULLSCREEN OVERLAY -->
@endsection