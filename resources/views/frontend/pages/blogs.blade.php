@extends('layouts.frontend.app')

@section('content')

<!-- Breadcrumb -->
<section class="breadcrumbs-page py-5 bg-light">
    <div class="container">
        <h1 class="mb-3">Blog List</h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="#"><i class="fa fa-home"></i></a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Blog List
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- Blog Section -->
<section class="py-5">
    <div class="container">

        <div class="row">

            <!-- LEFT SIDE -->
            <div class="col-lg-8">

                <!-- BLOG CARD -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="row g-0 align-items-center">

                        <div class="col-md-5">
                            <img src="{{ asset('frontend/assets/images/categories/rituals.png') }}"
                                class="img-fluid rounded-start h-100 object-fit-cover"
                                alt="">
                        </div>

                        <div class="col-md-7">
                            <div class="card-body">

                                <h3 class="mb-3">
                                    <a href="#"
                                        class="text-dark text-decoration-none">

                                        Top Telugu Wedding Tips for Bride & Groom

                                    </a>
                                </h3>

                                <div class="mb-3">
                                    <span class="me-3 text-muted">
                                        <i class="fa fa-calendar"></i>
                                        July 12, 2020
                                    </span>

                                    <span class="badge bg-primary">
                                        Wedding
                                    </span>
                                </div>

                                <p class="text-muted">
                                    Planning a Telugu wedding? From Pellikuthuru rituals
                                    to Muhurtham decor, these simple tips help you stay organized.
                                </p>

                                <a href="#"
                                    class="btn btn-primary">

                                    Read More

                                </a>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- BLOG CARD -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="row g-0 align-items-center">

                        <div class="col-md-5">
                            <img src="{{ asset('frontend/assets/images/categories/photography.png') }}"
                                class="img-fluid rounded-start h-100 object-fit-cover"
                                alt="">
                        </div>

                        <div class="col-md-7">
                            <div class="card-body">

                                <h3 class="mb-3">
                                    <a href="#"
                                        class="text-dark text-decoration-none">

                                        How Photography Enhances Wedding Moments

                                    </a>
                                </h3>

                                <div class="mb-3">
                                    <span class="me-3 text-muted">
                                        <i class="fa fa-calendar"></i>
                                        July 12, 2020
                                    </span>

                                    <span class="badge bg-success">
                                        Photography
                                    </span>
                                </div>

                                <p class="text-muted">
                                    Great photography brings Telugu weddings to life with emotional and candid memories.
                                </p>

                                <a href="#"
                                    class="btn btn-primary">

                                    Read More

                                </a>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- BLOG CARD -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="row g-0 align-items-center">

                        <div class="col-md-5">
                            <img src="{{ asset('frontend/assets/images/categories/bridal_fashion.png') }}"
                                class="img-fluid rounded-start h-100 object-fit-cover"
                                alt="">
                        </div>

                        <div class="col-md-7">
                            <div class="card-body">

                                <h3 class="mb-3">
                                    <a href="#"
                                        class="text-dark text-decoration-none">

                                        Bridal Sarees & Makeup Kits

                                    </a>
                                </h3>

                                <div class="mb-3">
                                    <span class="me-3 text-muted">
                                        <i class="fa fa-calendar"></i>
                                        July 12, 2020
                                    </span>

                                    <span class="badge bg-danger">
                                        Bridal
                                    </span>
                                </div>

                                <p class="text-muted">
                                    Explore bridal sarees, jewelry and makeup essentials for Telugu weddings.
                                </p>

                                <a href="#"
                                    class="btn btn-primary">

                                    Read More

                                </a>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- PAGINATION -->
                <nav class="mt-5">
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

            <!-- RIGHT SIDE -->
            <div class="col-lg-4">

                <!-- SEARCH -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <h4 class="mb-3">Search</h4>

                        <form>
                            <div class="input-group">

                                <input type="text"
                                    class="form-control"
                                    placeholder="Search blogs...">

                                <button class="btn btn-primary"
                                    type="submit">

                                    <i class="fa fa-search"></i>

                                </button>

                            </div>
                        </form>

                    </div>
                </div>

                <!-- CATEGORIES -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <h4 class="mb-3">Categories</h4>

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                Photography
                            </li>

                            <li class="list-group-item">
                                Wedding Planning
                            </li>

                            <li class="list-group-item">
                                Flowers
                            </li>

                            <li class="list-group-item">
                                Catering
                            </li>

                        </ul>

                    </div>
                </div>

                <!-- TAGS -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <h4 class="mb-3">Tags</h4>

                        <div class="d-flex flex-wrap gap-2">

                            <span class="badge bg-secondary">Cake</span>
                            <span class="badge bg-secondary">Decoration</span>
                            <span class="badge bg-secondary">Venue</span>
                            <span class="badge bg-secondary">Dress</span>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection