@extends('layouts.frontend.app')

@section('content')

<!-- Breadcrumb -->
<section class="breadcrumbs-page py-5 bg-light">
    <div class="container">
        <h1 class="mb-3">Real Wedding List</h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="javascript:void(0)">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Real Wedding List
                </li>
            </ol>
        </nav>
    </div>
</section>

<main id="body-content">

    <!-- Real Wedding Section -->
    <section class="py-5">
        <div class="container">

            <div class="row g-4">

                <!-- CARD -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden h-100">

                        <div class="position-relative">
                            <img src="{{ asset('frontend/assets/images/realwedding/wedding_1_1.jpg') }}"
                                class="card-img-top"
                                alt="">

                            <div class="position-absolute top-0 start-0 bg-dark text-white px-3 py-2 small">
                                Our Story
                            </div>

                            <div class="position-absolute bottom-0 end-0 bg-danger text-white px-3 py-2 small">
                                December 5, 2025
                            </div>
                        </div>

                        <!-- Gallery -->
                        <div class="row g-1 p-2">
                            <div class="col-4">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_1_2.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">
                            </div>

                            <div class="col-4">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_1_3.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">
                            </div>

                            <div class="col-4 position-relative">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_1_4.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">

                                <div class="position-absolute top-50 start-50 translate-middle text-white fw-bold text-center">
                                    Load <br> More
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <h4 class="card-title">
                                <a href="#" class="text-decoration-none text-dark">
                                    Arjun Weds Sravani
                                </a>
                            </h4>

                            <p class="mb-0 text-muted">
                                <i class="fa fa-map-marker-alt me-2"></i>
                                Gazuvaka, Vizag, India
                            </p>
                        </div>

                    </div>
                </div>

                <!-- CARD -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden h-100">

                        <div class="position-relative">
                            <img src="{{ asset('frontend/assets/images/realwedding/wedding_2_1.jpg') }}"
                                class="card-img-top"
                                alt="">

                            <div class="position-absolute top-0 start-0 bg-dark text-white px-3 py-2 small">
                                Our Story
                            </div>

                            <div class="position-absolute bottom-0 end-0 bg-danger text-white px-3 py-2 small">
                                June 26, 2025
                            </div>
                        </div>

                        <div class="row g-1 p-2">
                            <div class="col-4">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_2_2.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">
                            </div>

                            <div class="col-4">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_2_3.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">
                            </div>

                            <div class="col-4 position-relative">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_2_4.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">

                                <div class="position-absolute top-50 start-50 translate-middle text-white fw-bold text-center">
                                    Load <br> More
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <h4 class="card-title">
                                <a href="#" class="text-decoration-none text-dark">
                                    Raja Weds Pooja
                                </a>
                            </h4>

                            <p class="mb-0 text-muted">
                                <i class="fa fa-map-marker-alt me-2"></i>
                                Vadodara, Gujarat, India
                            </p>
                        </div>

                    </div>
                </div>

                <!-- CARD -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden h-100">

                        <div class="position-relative">
                            <img src="{{ asset('frontend/assets/images/realwedding/wedding_3_1.jpg') }}"
                                class="card-img-top"
                                alt="">

                            <div class="position-absolute top-0 start-0 bg-dark text-white px-3 py-2 small">
                                Our Story
                            </div>

                            <div class="position-absolute bottom-0 end-0 bg-danger text-white px-3 py-2 small">
                                June 26, 2025
                            </div>
                        </div>

                        <div class="row g-1 p-2">
                            <div class="col-4">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_3_2.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">
                            </div>

                            <div class="col-4">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_3_3.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">
                            </div>

                            <div class="col-4 position-relative">
                                <img src="{{ asset('frontend/assets/images/realwedding/wedding_3_4.jpg') }}"
                                    class="img-fluid rounded"
                                    alt="">

                                <div class="position-absolute top-50 start-50 translate-middle text-white fw-bold text-center">
                                    Load <br> More
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <h4 class="card-title">
                                <a href="#" class="text-decoration-none text-dark">
                                    Karen Weds Raymond
                                </a>
                            </h4>

                            <p class="mb-0 text-muted">
                                <i class="fa fa-map-marker-alt me-2"></i>
                                Vadodara, Gujarat, India
                            </p>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Pagination -->
            <div class="mt-5">
                <nav>
                    <ul class="pagination justify-content-center">

                        <li class="page-item disabled">
                            <a class="page-link" href="#">
                                <i class="fa fa-angle-left"></i>
                            </a>
                        </li>

                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>

        </div>
    </section>

</main>

<!-- Contact Section -->
<section class="py-5 bg-light">
    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Personal Wedding Planner</h2>

            <p class="text-muted mb-2">
                Making Weddings Beautiful & Stress-Free
            </p>

            <p class="text-secondary">
                Explore inspiration, compare vendors, plan events, and craft the unforgettable celebration you dream of.
            </p>
        </div>

        <div class="row g-4">

            <!-- CARD 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <h4 class="mb-3">Talk To Our Team</h4>

                        <p class="text-muted">
                            Need help or guidance? Get in touch with us anytime.
                        </p>

                        <div class="mb-4">
                            <h6>
                                <i class="fa-solid fa-envelope me-2"></i>
                                Vendors
                            </h6>

                            <p class="mb-1">vendors@gmail.com</p>
                            <p>+91 90000 00001</p>
                        </div>

                        <div class="mb-4">
                            <h6>
                                <i class="fa-solid fa-envelope me-2"></i>
                                Users
                            </h6>

                            <p class="mb-1">support@gmail.com</p>
                            <p>+91 90000 00002</p>
                        </div>

                        <button class="btn btn-dark w-100">
                            Request a Call Back
                        </button>

                    </div>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <h4 class="mb-3">Find Our Office</h4>

                        <p class="text-muted">
                            Visit us for consultations, demos & assistance.
                        </p>

                        <div class="bg-light p-3 rounded mb-4">
                            <i class="fa-solid fa-location-dot me-2"></i>
                            India, Hyderabad, Kavadiguda
                            <br>
                            100ft Road, Gandhi Nagar
                            <br>
                            500080
                        </div>

                        <button class="btn btn-outline-dark w-100">
                            View on Map
                        </button>

                    </div>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <h4 class="mb-3">Stay Updated</h4>

                        <p class="text-muted">
                            Get wedding ideas, tips & inspiration via email.
                        </p>

                        <input type="email"
                            class="form-control mb-3"
                            placeholder="Enter Your Email">

                        <button class="btn btn-dark w-100">
                            Subscribe
                        </button>

                    </div>
                </div>
            </div>

            <!-- CARD 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <h4 class="mb-3">Grow With Us</h4>

                        <p class="text-muted">
                            Join as a vendor & reach thousands of couples.
                        </p>

                        <button class="btn btn-dark w-100 mb-4">
                            Register as Vendor
                        </button>

                        <div class="d-flex gap-3 fs-5">
                            <a href="#" class="text-dark">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>

                            <a href="#" class="text-dark">
                                <i class="fa-brands fa-twitter"></i>
                            </a>

                            <a href="#" class="text-dark">
                                <i class="fa-brands fa-instagram"></i>
                            </a>

                            <a href="#" class="text-dark">
                                <i class="fa-brands fa-pinterest"></i>
                            </a>

                            <a href="#" class="text-dark">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection