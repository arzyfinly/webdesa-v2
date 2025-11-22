<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ 'Web Desa '}}</title>

    <!-- PLUGINS CSS STYLE -->
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link href="{{ asset('landing_page/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('landing_page/plugins/selectbox/select_option1.css') }}">
    <link rel="stylesheet" href="{{ asset('landing_page/plugins/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing_page/plugins/flexslider/flexslider.css') }}" type="text/css"
        media="screen" />
    <link rel="stylesheet" href="{{ asset('landing_page/plugins/calender/fullcalendar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing_page/plugins/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('landing_page/plugins/pop-up/magnific-popup.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('landing_page/plugins/rs-plugin/css/settings.css') }}"
        media="screen">
    <link rel="stylesheet" type="text/css" href="{{ asset('landing_page/plugins/owl-carousel/owl.carousel.css') }}"
        media="screen">

    <!-- GOOGLE FONT -->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,600italic,400italic,700' rel='stylesheet'
        type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,700' rel='stylesheet' type='text/css'>

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="{{ asset('landing_page/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('landing_page/css/default.css') }}" id="option_color">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>
<style>
    .whatsapp-float {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 9999;
      background-color: #25d366;
      border-radius: 50%;
      padding: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      transition: transform 0.3s ease;
    }

    .whatsapp-float:hover {
      transform: scale(1.1);
    }

    .whatsapp-float img {
      width: 30px;
      height: 30px;
      display: block;
    }
  </style>

<body class="body-wrapper">

    <div class="main_wrapper">

       @include('layouts_frontend.nav')

        @yield('content')

        @include('layouts_frontend.footer')

        <a href="https://wa.me/6281234567890" target="_blank" class="whatsapp-float">
            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" />

          </a>
    </div>

    <!-- JQUERY SCRIPTS -->
    <script src="{{ asset('landing_page/plugins/jquery/jquery-1.11.1.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/flexslider/jquery.flexslider.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/rs-plugin/js/jquery.themepunch.tools.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/rs-plugin/js/jquery.themepunch.revolution.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/selectbox/jquery.selectbox-0.1.3.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/pop-up/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/animation/waypoints.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/count-up/jquery.counterup.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/animation/wow.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/animation/moment.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/calender/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/owl-carousel/owl.carousel.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/timer/jquery.syotimer.js') }}"></script>
    <script src="{{ asset('landing_page/plugins/smoothscroll/SmoothScroll.js') }}"></script>
    <script src="{{ asset('landing_page/js/custom.js') }}"></script>

</body>

</html>
