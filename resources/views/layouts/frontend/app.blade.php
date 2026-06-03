<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>All Happy Events</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/favicon.png') }}">

    <!-- CSS -->
    <link href="{{ asset('frontend/assets/css/base.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/css/style.css') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Owl Carousel -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- Magnific Popup -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
</head>

<body>

    <div class="page-wrapper">

        @include('frontend.partials.header')

        @yield('content')

        @include('frontend.partials.footer')

    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('frontend/assets/library/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Owl Carousel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!-- Other Libraries -->
    <script src="{{ asset('frontend/assets/library/select2/js/select2.min.js') }}"></script>

    <script src="{{ asset('frontend/assets/library/jquery-ui/js/jquery-ui.min.js') }}"></script>

    <script src="{{ asset('frontend/assets/library/jquery-ui/js/jquery.ui.touch-punch.min.js') }}"></script>

    <script src="{{ asset('frontend/assets/library/magnific-popup/jquery.magnific-popup.min.js') }}"></script>

    <script src="{{ asset('frontend/assets/library/isotope-layout/isotope.pkgd.min.js') }}"></script>

    <script src="{{ asset('frontend/assets/library/datepicker/js/datepicker.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('frontend/assets/js/script.js') }}"></script>

    <!-- Owl Carousel Init -->
    <script>
        $(document).ready(function () {

            $('#slider-categories').owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,

                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 4
                    }
                }
            });

        });
    </script>

</body>
</html>