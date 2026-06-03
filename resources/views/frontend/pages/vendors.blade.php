@extends('layouts.frontend.app')
@section('content')
<!--  Search Result Header Start -->
<section class="search-result-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 mx-auto mb-5">
                <h1>Find the Perfect Wedding Photographer</h1>
                <p class="lead">Search over 360,000 Photographers with reviews, pricing, availability and more</p>
                <div class="input-group">
                    <input type="text" aria-label="First name" class="form-control form-light"
                        placeholder="Search Wedding Photographers">
                    <input type="text" aria-label="Last name" class="form-control form-light left-border"
                        placeholder="Search Wedding Location">
                    <div class="input-group-prepend">
                        <button type="submit" class="btn btn-default">Search Now</button>
                    </div>
                </div>
            </div>
        </div>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html"><i class="fa fa-home"></i></a></li>
                <li class="breadcrumb-item">Vendors</li>
                <li class="breadcrumb-item active" aria-current="page">Wedding Photographers</li>
            </ol>
        </nav>

    </div>
</section>
<!--  Search Result Header End -->

<main id="body-content">

    <section class="wide-tb-50">
        <div class="container">
            <div class="row">

                <div class="col-lg-4">
                    <aside class="row sidebar-widgets">
                        <!-- Sidebar Primary Start -->
                        <div class="sidebar-primary col-lg-12 col-md-6">

                            <!-- Widget Wrap -->
                            <div class="widget search-result-toggle">
                                <a data-toggle="collapse" href="#categoriestypes" role="button" aria-expanded="false"
                                    class="link" aria-controls="categoriestypes">
                                    <h3 class="widget-title">No. Of Days<i class="fa fa-angle-up"></i></h3>
                                </a>

                                <div class="collapse show" id="categoriestypes">
                                    <div>
                                        <div class="inner">
                                            <p>
                                                <input type="text" class="form-control"
                                                    placeholder="Enter Number Of Days">
                                            </p>

                                            <ul class="list-unstyled">
                                                <li>
                                                    <label><input type="radio" name="days" value="1"> 1 day</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="2"> 2 days</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="3"> 3 days</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="4"> 4 days</label>
                                                </li>
                                            </ul>

                                            <div class="view-all">
                                                <a href="javascript:" class="btn btn-link-default p-0">+ View More</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- Widget Wrap -->

                            <!-- Widget Wrap -->
                            <div class="widget search-result-toggle">
                                <a data-toggle="collapse" href="#city" role="button" aria-expanded="false" class="link"
                                    aria-controls="city">
                                    <h3 class="widget-title">Services<i class="fa fa-angle-up"></i></h3>
                                </a>

                                <div class="collapse show" id="city">
                                    <div>
                                        <div class="inner">
                                            <!-- <p>
                                                <input type="text" class="form-control" placeholder="Enter city/town">
                                            </p> -->

                                            <ul class="list-unstyled">
                                                <li>
                                                    <label><input type="radio" name="days" value="photo">Photo +
                                                        Video</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="package"> Photo
                                                        Package</label>
                                                </li>
                                            </ul>
                                            <div class="view-all">
                                                <a href="javascript:" class="btn btn-link-default p-0">+ View More</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Sidebar Primary End -->

                        <!-- Sidebar Secondary Start -->
                        <div class="sidebar-secondary col-lg-12 col-md-6">

                            <!-- Widget Wrap -->
                            <div class="widget search-result-toggle">
                                <a data-toggle="collapse" href="#capacity" role="button" aria-expanded="false"
                                    class="link" aria-controls="capacity">
                                    <h3 class="widget-title">Price <i class="fa fa-angle-up"></i></h3>
                                </a>

                                <div class="collapse show" id="capacity">
                                    <div>
                                        <div class="inner">
                                            <p>
                                                <input type="text" class="form-control"
                                                    placeholder="Enter Your Price Range">
                                            </p>
                                            <div class="custom-control custom-checkbox form-dark mb-3">
                                                <input type="checkbox" class="custom-control-input" id="99">
                                                <label class="custom-control-label" for="99"><i
                                                        class="fa-solid fa-less-than fa-sm"></i> <i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>40,000</label>
                                            </div>

                                            <div class="custom-control custom-checkbox form-dark mb-3">
                                                <input type="checkbox" class="custom-control-input" id="199">
                                                <label class="custom-control-label" for="199"><i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>40,000 - <i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>80,000</label>
                                            </div>

                                            <div class="custom-control custom-checkbox form-dark mb-3">
                                                <input type="checkbox" class="custom-control-input" id="299">
                                                <label class="custom-control-label" for="299"><i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>80,000 - <i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>1,20,000</label>
                                            </div>

                                            <div class="custom-control custom-checkbox form-dark mb-3">
                                                <input type="checkbox" class="custom-control-input" id="399">
                                                <label class="custom-control-label" for="399"><i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>1,20,000 - <i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>1,60,000</label>
                                            </div>

                                            <div class="custom-control custom-checkbox form-dark mb-3">
                                                <input type="checkbox" class="custom-control-input" id="400+">
                                                <label class="custom-control-label" for="400+"><i
                                                        class="fa-solid fa-greater-than fa-sm"></i> <i
                                                        class="fa-solid fa-indian-rupee-sign fa-sm"></i>1,60,000</label>
                                            </div>

                                            <div class="view-all">
                                                <a href="javascript:" class="btn btn-link-default p-0">+ View More</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- Widget Wrap -->

                            <!-- Widget Wrap -->
                            <div class="widget search-result-toggle">
                                <a data-toggle="collapse" href="#settings" role="button" aria-expanded="false"
                                    class="link" aria-controls="settings">
                                    <h3 class="widget-title">Rating<i class="fa fa-angle-up"></i></h3>
                                </a>

                                <div class="collapse show" id="settings">
                                    <div>
                                        <div class="inner">
                                            <ul class="list-unstyled">
                                                <li>
                                                    <label><input type="radio" name="days" value="all ratings"> All
                                                        Ratings</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="lessthan three">Rated
                                                        <i class="fa-solid fa-less-than fa-sm"></i> 4</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="four">Rated 4<i
                                                            class="fa-solid fa-plus fa-xs"></i></label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days"
                                                            value="greaterthan four">Rated 4.5<i
                                                            class="fa-solid fa-plus fa-xs"></i></label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="five">Rated 4.8<i
                                                            class="fa-solid fa-plus fa-xs"></i></label>
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- Widget Wrap -->

                            <!-- Widget Wrap -->
                            <div class="widget search-result-toggle">
                                <a data-toggle="collapse" href="#amenities" role="button" aria-expanded="false"
                                    class="link" aria-controls="amenities">
                                    <h3 class="widget-title">Review Count<i class="fa fa-angle-up"></i></h3>
                                </a>

                                <div class="collapse show" id="amenities">
                                    <div>
                                        <div class="inner">

                                            <ul class="list-unstyled">
                                                <li>
                                                    <label><input type="radio" name="days" value="lessthan five"><i
                                                            class="fa-solid fa-less-than fa-xs"></i> 5 reviews</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="greaterthan five"> 5<i
                                                            class="fa-solid fa-plus fa-xs"></i> reviews</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="greaterthan fifteen">
                                                        15<i class="fa-solid fa-plus fa-xs"></i> reviews</label>
                                                </li>
                                                <li>
                                                    <label><input type="radio" name="days" value="greaterthan thirty">
                                                        30<i class="fa-solid fa-plus fa-xs"></i> reviews</label>
                                                </li>
                                            </ul>

                                            <div class="view-all">
                                                <a href="javascript:" class="btn btn-link-default p-0">+ View More</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- Widget Wrap -->
                        </div>
                        <!-- Sidebar Secondary End -->

                        <a href="#" class="btn btn-primary mb-2 ml-3">
                            <i class="fa fa-check"></i> Apply Filters
                        </a>

                    </aside>
                </div>

                <div class="col-lg-8">
                    <div class="result-count">
                        <strong>244 results:</strong>
                        <ul class="nav nav-pills theme-tabbing list-style-map" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link show active" id="pills-listing-tab" data-toggle="pill"
                                    href="#pills-listing" role="tab" aria-controls="pills-listing"
                                    aria-selected="false"><i class="fa fa-list-ul"></i> List</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " id="pills-images-tab" data-toggle="pill" href="#pills-images"
                                    role="tab" aria-controls="pills-images" aria-selected="true"><i
                                        class="fa fa-th-large"></i> Images</a>
                            </li>
                        </ul>
                       
                    </div>

                    <div class="tab-content theme-tabbing search-result-tabbing" id="pills-tabContent">

                        <div class="tab-pane fade active show" id="pills-listing" role="tabpanel"
                            aria-labelledby="pills-listing-tab">
                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <span class="featured">
                                                <i class="fa fa-star"></i>
                                                <span>Handpicked</span>
                                            </span>
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_3.jpg')}}" alt=""
                                                    class="rounded"></a>

                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">Poetric Pics Photography</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-regular fa-star"></i>
                                                    </span>
                                                    (22 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i> Gandhi Nagar,
                                                Tirupathi, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 50,000 per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        200</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 200</li>
                                                        <li>Shot In 3 Cities</li>
                                                        <li>On Time Service 10 votes</li>
                                                        <li>Value for Money 15 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <span class="featured">
                                                <i class="fa fa-star"></i>
                                                <span>Handpicked</span>
                                            </span>
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_4.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>

                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">Video Crafts</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-solid fa-star-half-stroke"></i>
                                                    </span>
                                                    (12 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i> Eluru Road,
                                                Vijayawada, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 75,000 per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        112</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+2
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 112</li>
                                                        <li>Shot In 2 Cities</li>
                                                        <li>On Time Service 10 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_1.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">7 Frames Photography</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                    </span>
                                                    (30 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i> Araku Valley
                                                Road,
                                                Vizag, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 1,00,000
                                                per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        95</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 95</li>
                                                        <li>Shot In 5 Cities</li>
                                                        <li>On Time Service 10 votes</li>
                                                        <li>Value for Money 35 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <span class="featured">
                                                <i class="fa fa-star"></i>
                                                <span>Handpicked</span>
                                            </span>
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_2.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>

                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">Frozen Memories</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-solid fa-star-half-stroke"></i>
                                                    </span>
                                                    (10 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i> hitech city,
                                                Hyderabad, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 1,50,000
                                                per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        50</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 50</li>
                                                        <li>Shot In 3 Cities</li>
                                                        <li>On Time Service 15 votes</li>
                                                        <li>Value for Money 5 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_5.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>

                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">Prasad Studio</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-regular fa-star"></i>
                                                        <i class="fa-regular fa-star"></i>
                                                    </span>
                                                    (40 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i> Hunter Road,
                                                Warangal, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 20,000 per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        350</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 200</li>
                                                        <li>Shot In 5 Cities</li>
                                                        <li>On Time Service 32 votes</li>
                                                        <li>Value for Money 50 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_6.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>

                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">Pragathi Filims</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-solid fa-star-half-stroke"></i>
                                                    </span>
                                                    (15 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i>AV Appa Rao
                                                Road,
                                                Rajahmundry, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 50,000 per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        250</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 200</li>
                                                        <li>Shot In 5 Cities</li>
                                                        <li>On Time Service 30 votes</li>
                                                        <li>Value for Money 25 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <span class="featured">
                                                <i class="fa fa-star"></i>
                                                <span>Handpicked</span>
                                            </span>
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_7.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>

                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">3Knots Photography</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-solid fa-star-half-stroke"></i>
                                                        <i class="fa-regular fa-star"></i>
                                                    </span>
                                                    (42 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i> Ram Nagar,
                                                Hyderabad, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 25,000 per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        450</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 450</li>
                                                        <li>Shot In 6 Cities</li>
                                                        <li>On Time Service 65 votes</li>
                                                        <li>Value for Money 99 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result List -->
                            <div class="result-list">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="img">
                                            <a href="vendor_details.html"><img
                                                    src="{{asset('frontend/assets/images/photography/photography_8.jpg')}}" alt=""
                                                    class="rounded"></a>
                                        </div>

                                    </div>
                                    <div class="col-md-8">
                                        <div class="content">
                                            <div class="head">
                                                <a href="#" class="favorite active"><i class="fa fa-heart"></i></a>
                                                <h3><a href="vendor_details.html">Vinayakaa Production</a></h3>
                                                <div class="rating">
                                                    <span class="stars">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa-solid fa-star-half-stroke"></i>
                                                    </span>
                                                    (15 review)
                                                </div>
                                            </div>
                                            <p class="text-muted"><i class="fa-solid fa-location-dot"></i>Balaji Road,
                                                Tirupati, India</p>
                                            <p class="text-muted">Photo + Video</p>
                                            <h4 class="fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> 85,000 per
                                                day</h4>
                                            <div class="bottom">
                                                <a href="#"><span class="badge border rounded p-2">Average Bookings
                                                        275</span></a>
                                                <div class="hover-more">
                                                    <a href="#"><span class="badge border rounded p-2 more-btn">+3
                                                            more...</span></a>
                                                    <ul class="more-list">
                                                        <li>Average Bookings 275</li>
                                                        <li>Shot In 3 Cities</li>
                                                        <li>On Time Service 27 votes</li>
                                                        <li>Value for Money 12 votes</li>
                                                    </ul>
                                                </div>
                                                <a href="vendor_details.html"
                                                    class="btn btn-outline-primary btn-rounded" data-toggle="modal"
                                                    data-target="#request_quote">Request Pricing</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search Result List -->

                            <!-- Search Result Pagination -->
                            <div class="theme-pagination">
                                <nav>
                                    <ul class="pagination">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" aria-label="Previous">
                                                <span aria-hidden="true"><i class="fa fa-angle-left"></i></span>
                                            </a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Next">
                                                <span aria-hidden="true"><i class="fa fa-angle-right"></i></span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <!-- Post Pagination -->
                        </div>

                        <div class="tab-pane fade" id="pills-images" role="tabpanel" aria-labelledby="pills-images-tab">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_3.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="featured">
                                                        <i class="fa fa-star"></i>
                                                        <span>Handpicked</span>
                                                    </span>
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹50,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">Poetric Pics Photography<span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker "></i> Gandhi Nagar, Tirupati, India
                                                </div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-regular fa-star"></i>
                                                </span>
                                                (22 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_4.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="featured">
                                                        <i class="fa fa-star"></i>
                                                        <span>Handpicked</span>
                                                    </span>
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹75,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">Video Crafts<span class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Eluru Road, Vijayawada, India
                                                </div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-solid fa-star-half-stroke"></i>
                                                </span>
                                                (12 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_1.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹1,00,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html"> 7 Frames Photography <span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Araku Valley Road, Vizag, India
                                                </div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </span>
                                                (30 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_2.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="featured">
                                                        <i class="fa fa-star"></i>
                                                        <span>Handpicked</span>
                                                    </span>
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹1,50,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">Frozen Memories <span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Hitech, Hyderabad, India</div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-solid fa-star-half-stroke"></i>
                                                </span>
                                                (10 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_5.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">

                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹20,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">Prasad Studio <span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Hunter Road, Warangal, India</div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-regular fa-star"></i>
                                                    <i class="fa-regular fa-star"></i>
                                                </span>
                                                (40 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_6.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹75,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">Pragathi Filims <span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Av Appa Rao Road, Rajahmundry,
                                                    India</div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-solid fa-star-half-stroke"></i>
                                                </span>
                                                (15 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_7.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="featured">
                                                        <i class="fa fa-star"></i>
                                                        <span>Handpicked</span>
                                                    </span>
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹25,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">3Knots Photography <span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Ram Nagar, Hyderabad, India</div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-solid fa-star-half-stroke"></i>
                                                    <i class="fa-regular fa-star"></i>
                                                </span>
                                                (42 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="wedding-listing">
                                        <div class="img">
                                            <a href="vendor_details.html">
                                                <img src="{{asset('frontend/assets/images/photography/photography_8.jpg')}}" alt="">
                                            </a>
                                            <div class="img-content">
                                                <div class="top">
                                                    <span class="price">
                                                        <i class="fa fa-tag"></i>
                                                        <span>₹85,000</span>
                                                    </span>
                                                </div>
                                                <div class="bottom">
                                                    <a class="tags" href="vendor_details.html">
                                                        Photo + Video
                                                    </a>
                                                    <a class="favorite" href="javascript">
                                                        <i class="fa fa-heart-o"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content">
                                            <div class="gap">
                                                <h3><a href="vendor_details.html">Vinayakaa Production <span
                                                            class="verified"><i
                                                                class="fa fa-check-circle"></i></span></a></h3>
                                                <div><i class="fa fa-map-marker"></i> Balaji Road, Tirupati, India</div>
                                            </div>
                                            <div class="reviews">
                                                <span class="stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa-solid fa-star-half-stroke"></i>
                                                </span>
                                                (15 review)
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Search Result Pagination -->
                            <div class="theme-pagination">
                                <nav>
                                    <ul class="pagination">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" aria-label="Previous">
                                                <span aria-hidden="true"><i class="fa fa-angle-left"></i></span>
                                            </a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Next">
                                                <span aria-hidden="true"><i class="fa fa-angle-right"></i></span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <!-- Post Pagination -->
                        </div>

                       

                    </div>


                </div>

            </div>
        </div>
    </section>

    <!-- Questions Might You Have Start -->
  <!-- Questions Might You Have Start -->
<section class="wide-tb-90 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1">

                <!-- Tabs -->
                <ul class="nav nav-pills mb-3 horizontal-tab-second justify-content-center nav-fill"
                    id="pills-tab1" role="tablist">

                    <li class="nav-item" role="presentation">
                        <a class="nav-link active"
                            id="pills-hr-general-tab"
                            data-bs-toggle="pill"
                            href="#pills-hr-general"
                            role="tab"
                            aria-controls="pills-hr-general"
                            aria-selected="true">
                            Find a Photographer
                        </a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a class="nav-link"
                            id="pills-hr-vendor-tab"
                            data-bs-toggle="pill"
                            href="#pills-hr-vendor"
                            role="tab"
                            aria-controls="pills-hr-vendor"
                            aria-selected="false">
                            Photographer FAQs
                        </a>
                    </li>

                </ul>

                <div class="tab-content" id="pills-tabContent1">

                    <!-- First Tab -->
                    <div class="tab-pane fade show active"
                        id="pills-hr-general"
                        role="tabpanel"
                        aria-labelledby="pills-hr-general-tab">

                        <h3 class="mt-5 mb-4 fw-7 text-center">
                            Wedding Photography Services & Tips
                        </h3>

                        <div class="accordion theme-accordian" id="accordionExample">

                            <!-- Item 1 -->
                            <div class="accordion-item">

                                <div class="card-header" id="headingOne">
                                    <a href="javascript:"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne"
                                        aria-expanded="true"
                                        aria-controls="collapseOne">

                                        What all services provided by wedding photographers?

                                    </a>
                                </div>

                                <div id="collapseOne"
                                    class="collapse show"
                                    aria-labelledby="headingOne"
                                    data-bs-parent="#accordionExample">

                                    <div class="card-body">
                                        Wedding photographers provide a number of services.
                                    </div>

                                </div>

                            </div>

                            <!-- Item 2 -->
                            <div class="accordion-item">

                                <div class="card-header" id="headingTwo">
                                    <a href="javascript:"
                                        class="collapsed"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo"
                                        aria-expanded="false"
                                        aria-controls="collapseTwo">

                                        Why is hiring a professional wedding photographer important?

                                    </a>
                                </div>

                                <div id="collapseTwo"
                                    class="collapse"
                                    aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">

                                    <div class="card-body">
                                        Professional photographers capture memories beautifully.
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Vendor Tab -->
                    <div class="tab-pane fade"
                        id="pills-hr-vendor"
                        role="tabpanel"
                        aria-labelledby="pills-hr-vendor-tab">

                        <h3 class="mt-5 mb-4 fw-7 text-center">
                            Photographer Questions Might You Have
                        </h3>

                        <div class="accordion theme-accordian" id="accordionVendor">

                            <!-- Vendor Item 1 -->
                            <div class="accordion-item">

                                <div class="card-header" id="headingOneVendor">

                                    <a href="javascript:"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseOneVendor"
                                        aria-expanded="true"
                                        aria-controls="collapseOneVendor">

                                        How do I find top-rated wedding photographers?

                                    </a>

                                </div>

                                <div id="collapseOneVendor"
                                    class="collapse show"
                                    aria-labelledby="headingOneVendor"
                                    data-bs-parent="#accordionVendor">

                                    <div class="card-body">
                                        Finding photographers is easy using online platforms.
                                    </div>

                                </div>

                            </div>

                            <!-- Vendor Item 2 -->
                            <div class="accordion-item">

                                <div class="card-header" id="headingTwoVendor">

                                    <a href="javascript:"
                                        class="collapsed"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwoVendor"
                                        aria-expanded="false"
                                        aria-controls="collapseTwoVendor">

                                        How can I find a wedding photographer near me?

                                    </a>

                                </div>

                                <div id="collapseTwoVendor"
                                    class="collapse"
                                    aria-labelledby="headingTwoVendor"
                                    data-bs-parent="#accordionVendor">

                                    <div class="card-body">
                                        Use city and budget filters to find nearby photographers.
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                    <!-- End Vendor Tab -->

                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Questions Might You Have End -->

    <!-- Pricing Table Start -->
    <section class="wide-tb-90">
        <div class="container">
            <div class="intro-box">
                <h2>Our Popular Services</h2>
                <p class="desc">
                    Explore the most loved categories and trending search terms couples use while booking photographers.
                </p>
            </div>
            <div class="row">
                <!-- Pricing Plan Wrap -->
                <div class="col-md-4">
                    <div class="pricing-table-wrap">
                        <h3>More Vendors</h3>
                        <div class="plan-price">
                            <!-- <sup>$</sup>350 -->
                        </div>
                        <ul class="list-unstyled">
                            <li>Bridal Wear and Groom Wear</li>
                            <li>Wedding Planners</li>
                            <li>Sangeet Choreographers</li>
                            <li>Bridal Mehendi and Makeup Artists</li>
                            <li>Wedding Entertainment</li>
                            <li>Wedding Decorators</li>
                            <li>Wedding Cards</li>
                            <li>Wedding Pandits</li>
                        </ul>
                        <a href="javascript:" class="btn btn-default btn-rounded">Explore More</a>
                    </div>
                </div>
                <!-- Pricing Plan Wrap -->

                <!-- Pricing Plan Wrap -->
                <div class="col-md-4">
                    <div class="pricing-table-wrap premium">
                        <h3>Popular Searches</h3>
                        <div class="plan-price">
                            <!-- <sup>$</sup>1200 -->
                        </div>
                        <ul class="list-unstyled">
                            <li>Candid Photographers</li>
                            <li>Top Wedding Photographers</li>
                            <li>Traditional Wedding Photographers</li>
                            <li>Wedding Videographers</li>
                            <li>Budget Wedding Photography</li>
                            <li>Luxury Wedding Photography</li>
                            <li>Pre Wedding Photographers</li>
                            <li>Wedding Photography Packages</li>
                        </ul>
                        <a href="javascript:" class="btn btn-primary btn-rounded">Explore More</a>
                    </div>
                </div>
                <!-- Pricing Plan Wrap -->

                <!-- Pricing Plan Wrap -->
                <div class="col-md-4">
                    <div class="pricing-table-wrap">
                        <h3>Top Articles To Read</h3>
                        <div class="plan-price">
                            <!-- <sup>$</sup>650 -->
                        </div>
                        <ul class="list-unstyled">
                            <li>Best Bridal Entry Songs</li>
                            <li>Wittiest Wedding Hashtags</li>
                            <li>Best Bridal Hairstyles</li>
                            <li>Best Groom Entry Songs</li>
                            <li>Bridal Blouse Designs</li>
                            <li>Latest Sabyasachi Lehengas</li>
                            <li>Wedding Songs</li>
                            <li>2025 Marriage Dates</li>
                        </ul>
                        <a href="javascript:" class="btn btn-default btn-rounded">Explore More</a>
                    </div>
                </div>
                <!-- Pricing Plan Wrap -->
            </div>
        </div>
    </section>
    <!-- Pricing Table End -->

</main>

<section class="wedding-contact-modern">
    <div class="container">

        <!-- Main Header -->
        <div class="intro-box">
            <h2>Our Personal Wedding Planner</h2>
            <p class="mini">Making Weddings Beautiful & Stress-Free</p>
            <p class="desc">
                Explore inspiration, compare vendors, plan events, and craft the unforgettable celebration you dream of.
            </p>
        </div>

        <div class="content-grid">

            <!-- CARD 1 – Talk to Team (Now includes BOTH Vendors + Users) -->
            <div class="info-card">
                <h3>Talk To Our Team</h3>
                <p>Need help or guidance? Get in touch with us anytime.</p>

                <div class="contact-dual">
                    <div>
                        <h4><i class="fa-solid fa-envelope"></i> Vendors</h4>
                        <p>vendors@gmail.com</p>
                        <p>+91 90000 00001</p>
                    </div>
                    <div>
                        <h4><i class="fa-solid fa-envelope"></i> Users</h4>
                        <p>support@gmail.com</p>
                        <p>+91 90000 00002</p>
                    </div>
                </div>

                <button class="talk-btn">Request a Call Back</button>
            </div>

            <!-- ✔ CARD 2 – Find Our Office (kept same) -->
            <div class="info-card">
                <h3>Find Our Office</h3>
                <p class="address">Visit us for consultations, demos & assistance.</p>

                <div class="map-block">
                    <i class="fa-solid fa-location-dot"></i> India, Hyderabad, Kavadiguda
                    <br>100ft Road, Gandhi Nagar
                    <br>500080
                </div>

                <button class="map-btn">View on Map</button>
            </div>

            <!-- CARD 3 – Stay Updated (button below input) -->
            <div class="info-card">
                <h3>Stay Updated</h3>
                <p>Get wedding ideas, tips & inspiration via email.</p>

                <input type="email" placeholder="Enter Your Email" class="subscribe-email">
                <button class="sub-line-btn">Subscribe</button>
            </div>

            <!-- CARD 4 – Grow with us (with social icons) -->
            <div class="info-card">
                <h3>Grow With Us</h3>
                <p>Join as a vendor & reach thousands of couples.</p>

                <button class="cta-btn">Register as Vendor</button>

                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i><i class="fa-brands fa-twitter"></i></i></a>
                    <a href="#"><i><i class="fa-brands fa-instagram"></i></i></a>
                    <a href="#"><i><i class="fa-brands fa-pinterest"></i></i></a>
                    <a href="#"><i><i class="fa-brands fa-youtube"></i></i></a>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
