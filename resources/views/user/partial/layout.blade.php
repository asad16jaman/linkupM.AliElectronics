<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ optional($company)->name ?? "company Name" }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- company Favicon Icon -->
     <link rel="icon" type="image/png" href="{{ asset('storage').'/'.optional($company)->logo }}">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/user/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/user/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/user/css/style.css') }}" rel="stylesheet">
    <style>
        .bg-breadcrumb {
            position: relative;
            overflow: hidden;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('assets/user/img/carousel-1.jpg') }});
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            padding: 20px 0 27px 0;
        }
        .submenu a{
            color: #fff!important;
        }
        .submenu a:hover{
            background-color: #DC143C !important;
            color: #FFD333!important;
        }
    </style>
    @yield('style')
</head>

<body>

    @yield('content')
    <!-- Back to Top -->
    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

    @include('user.partial.notify')
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/user/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/user/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Contact Javascript File -->
    <script src="{{ asset('assets/user/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('assets/user/mail/contact.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/user/js/main.js') }}"></script>
    <script>
        $(document).ready(function () {
            @if(session('success'))
                $('#toastSuccess').toast('show');
            @endif

            @if(session('error'))
                $('#toastError').toast('show');
            @endif
        });

    </script>

     <script>

		let typingAnimationElements = document.querySelectorAll('.lll');
            let company = "{{ $company->name ?? 'Company Name' }}";

            function playTypingAnimation(text, element, i = 0) {
                if (i < text.length) {
                    element.textContent += text[i];
                    setTimeout(() => playTypingAnimation(text, element, i + 1), 100);
                } else {
                    setTimeout(() => {
                        element.textContent = '';
                        playTypingAnimation(text, element, 0);
                    }, 2000); 
                }
            }
            
            typingAnimationElements.forEach(el => {
                playTypingAnimation(company, el);
            });

	</script>
    @stack('script')
</body>

</html>