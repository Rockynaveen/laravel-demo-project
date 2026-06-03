   <header class="fixed-top header-anim">

        <!-- TOP BAR -->


        <!-- MAIN NAVIGATION -->
        <nav class="navbar navbar-expand-lg bdr-nav w-100 px-3">

            <!-- LEFT: LOGO -->
            <div class="d-flex align-items-center">
                <a class="navbar-brand" href="index.html">
                    <img src="{{asset('frontend/assets/images/aLl_happy_events_final.png')}}" class="header_logo my-2" alt="">
                </a>
            </div>

            <!-- CENTER: NAV ITEMS -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse" data-hover="dropdown"
                data-animations="slideInUp slideInUp slideInUp slideInUp">

                <ul class="navbar-nav nav-center">
  
                    <!-- VENDORS (MEGA MENU) -->
                    <li class="nav-item dropdown mega-parent">
                        <a class="nav-link dropdown-toggle-mob" href="{{route('vendors')}}" data-toggle="dropdown">
                            Vendors <i class="fa fa-chevron-down"></i>
                        </a>
                    </li>
                    <!-- REAL WEDDINGS -->
                    <li class="nav-item dropdown mega-parent">
                        <a class="nav-link dropdown-toggle"
    href="{{ route('realwedding') }}"
    data-bs-toggle="dropdown">

    Real Weddings <i class="fa fa-chevron-down"></i>

</a>

                        <div class="mega-menu real-wedding-mega">
                            <div class="mega-col">
                                <h4>By City</h4>
                                <a href="real_wedding.html">Hyderabad</a>
                                <a href="real_wedding.html">Vijayawada</a>
                                <a href="real_wedding.html">Tirupati</a>
                                <a href="real_wedding.html">Rajahmundry</a>
                                <a href="real_wedding.html">Vizag</a>
                                <a href="real_wedding.html">Warangal</a>
                            </div>


                            <div class="mega-col">
                                <h4>By Culture</h4>
                                <a href="real_wedding.html">Maharashtrian</a>
                                <a href="real_wedding.html">Punjabi / Sikh</a>
                                <a href="real_wedding.html">Bengali</a>
                                <a href="real_wedding.html">Gujarati</a>
                                <a href="real_wedding.html">Marwari</a>
                                <a href="real_wedding.html">Telugu</a>
                                <a href="real_wedding.html">Others</a>
                            </div>

                            <div class="mega-col">
                                <h4>By Theme</h4>
                                <a href="real_wedding.html">Destination</a>
                                <a href="real_wedding.html">Grand & Luxurious</a>
                                <a href="real_wedding.html">Pocket Friendly Stunners</a>
                                <a href="real_wedding.html">Intimate & Minimalist</a>
                                <a href="real_wedding.html">Modern & Stylish</a>
                                <a href="real_wedding.html">International</a>
                                <a href="real_wedding.html">Others</a>
                            </div>
                        </div>
                    </li>

                  <!-- BLOG -->
<li class="nav-item dropdown mega-parent">

    <a class="nav-link dropdown-toggle"
        href="{{ route('blogs') }}"
        id="blogDropdown"
        role="button"
        data-bs-toggle="dropdown"
        aria-expanded="false">

        Blog <i class="fa fa-chevron-down"></i>

    </a>

    <div class="dropdown-menu mega-menu blog-mega fix-mega p-4 border-0 shadow"
        aria-labelledby="blogDropdown">

        <div class="row">

            <!-- COLUMN 1 -->
            <div class="col-lg-4">
                <h4>Browse by Category</h4>

                <a class="dropdown-item" href="#">Bridal Makeup</a>
                <a class="dropdown-item" href="#">Honeymoon Travel</a>
                <a class="dropdown-item" href="#">Event Songs and Videos</a>
                <a class="dropdown-item" href="#">Bridal Hairstyles</a>
                <a class="dropdown-item" href="#">Event Decor Ideas</a>
                <a class="dropdown-item" href="#">Bridal Style Advice</a>
                <a class="dropdown-item" href="#">Event Gifts and Favors</a>
                <a class="dropdown-item" href="#">Budget Events</a>

            </div>

            <!-- COLUMN 2 -->
            <div class="col-lg-4">
                <h4>Popular Sections</h4>

                <a class="dropdown-item" href="#">South Indian Wedding</a>
                <a class="dropdown-item" href="#">Real Brides Reveal</a>
                <a class="dropdown-item" href="#">Bridal Buys</a>
                <a class="dropdown-item" href="#">Real Wedding</a>
                <a class="dropdown-item" href="#">Mehendi Ideas</a>
                <a class="dropdown-item" href="#">Indian Wedding Ideas</a>

            </div>

            <!-- COLUMN 3 -->
            <div class="col-lg-4">
                <h4>Most Searched Blogs</h4>

                <a class="dropdown-item" href="#">Event Songs</a>
                <a class="dropdown-item" href="#">Best Bridal Entry Songs</a>
                <a class="dropdown-item" href="#">Chandni Chowk Lehengas</a>
                <a class="dropdown-item" href="#">Best Bridal Hairstyles</a>
                <a class="dropdown-item" href="#">Bridal Mehendi Designs</a>
                <a class="dropdown-item" href="#">Best Groom Entry Songs</a>
                <a class="dropdown-item" href="#">Wedding Hashtags</a>
                <a class="dropdown-item" href="#">2026 Marriage Dates</a>

            </div>

        </div>

    </div>

</li>
            </div>

            <!-- RIGHT SIDE: LOGIN + SEARCH -->
            <div class="d-flex align-items-center ml-auto gx-2 loginsearch">

                <!-- TOGGLE (MOBILE) -->
                <button class="navbar-toggler x collapsed p-3" type="button" data-toggle="collapse"
                    data-target="#navbarCollapse">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <!-- <a id="openSearch" class="search-icon text-dark p-3">
                    <i class="fa fa-search"></i>
                </a> -->

                <div class="rr-header-right d-flex align-items-center justify-content-end p-relative mr-30">

                    <div class="rr-header-icon-search d-none d-xl-block">
                        <button class="search-open-btn" data-toggle="modal" data-target="#searchOverlay">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M7.22222 13.4444C10.6587 13.4444 13.4444 10.6587 13.4444 7.22222C13.4444 3.78578 10.6587 1 7.22222 1C3.78578 1 1 3.78578 1 7.22222C1 10.6587 3.78578 13.4444 7.22222 13.4444Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M15 15L11.6167 11.6167" stroke="white" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>

                    <div class="rr-header-icon-card d-none d-xl-block p-relative">
                        <svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M3.16667 1L1 3.8V13.6C1 13.9713 1.15218 14.3274 1.42307 14.5899C1.69395 14.8525 2.06135 15 2.44444 15H12.5556C12.9386 15 13.306 14.8525 13.5769 14.5899C13.8478 14.3274 14 13.9713 14 13.6V3.8L11.8333 1H3.16667Z"
                                stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M1 3.79999H14" stroke="#fff" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M10.3889 6.60001C10.3889 7.34261 10.0845 8.0548 9.54273 8.57991C9.00095 9.10501 8.26615 9.40001 7.49997 9.40001C6.73379 9.40001 5.99899 9.10501 5.45722 8.57991C4.91545 8.0548 4.61108 7.34261 4.61108 6.60001"
                                stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>0</span>
                    </div>

                    <div class="rr-header-contat d-none d-md-block ml-35">
                        <a class="rr-btn" href="#" role="button" data-toggle="modal"
                            data-target="#login_form"><span>Login<i class="fa-sharp fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>

                </div>

                <!-- <div class="wm-city-dropdown">
                    <button id="openCityPopup" class="city-btn">
                        All Cities <i class="fa fa-chevron-down"></i>
                    </button>
                </div> -->

            </div>

        </nav>

    </header>