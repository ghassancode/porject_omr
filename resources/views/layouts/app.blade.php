@php
$settings = \App\Models\Setting::getSettings();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0, minimal-ui">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="description" content="#">
     <meta name="keywords" content="Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
     <meta name="author" content="#">
     <meta name="csrf-token" content="{{ csrf_token() }}">


     <title>{{ config('app.name', 'Laravel') }}</title>

     <!-- Favicon icon -->
     <link rel="icon" href="{{ asset('assets/admin/files/assets/images/favicon.ico') }}" type="image/x-icon">
     <!-- Google font-->
     <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,800" rel="stylesheet">
     <!-- Required Fremwork -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/bower_components/bootstrap/css/bootstrap.min.css')}}">
     <!-- <link rel="stylesheet" type="text/css" href="../files/assets/css/bootstrap_rtl.css"> -->
     <!-- themify-icons line icon -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/icon/font-awesome/css/font-awesome.min.css')}}">
     <!-- themify-icons line icon -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/icon/themify-icons/themify-icons.css')}}">
     <!-- ico font -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/icon/icofont/css/icofont.css')}}">
     <!-- feather Awesome -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/icon/feather/css/feather.css')}}">
     <!-- Syntax highlighter Prism css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/pages/prism/prism.css')}}">
     <!-- Style.css -->
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/css/style.css')}}">
     <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/files/assets/css/jquery.mCustomScrollbar.css')}}">

     <style>
          .input-group-addon {
               border-radius: 0% 0% 0% 0%;
          }

     </style>

     @yield('style')

     @vite([])
     @isset($header)

     {{ $header }}

     @endisset

</head>

<body>

     <!-- Pre-loader start -->
     <div class="theme-loader">
          <div class="ball-scale">
               <div class='contain'>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
                    <div class="ring">
                         <div class="frame"></div>
                    </div>
               </div>
          </div>
     </div>
     <!-- Pre-loader end -->

     <!-- Menu header start -->
     <div id="pcoded" class="pcoded">
          <div class="pcoded-overlay-box"></div>
          <div class="pcoded-container navbar-wrapper">
          
               @include('bartial.backend.navbar')
               
               <!-- Sidebar inner chat end-->
               <div class="pcoded-main-container">
                    <div class="pcoded-wrapper">
                         <nav class="pcoded-navbar">
                              @include('bartial.backend.sidebar')
                         </nav>
                         <div class="pcoded-content">
                              <div class="pcoded-inner-content">

                                   <!-- Main-body start -->
                                   {{ $slot }}
                                   <!-- Main-body end -->

                                   <div id="styleSelector">

                                   </div>
                              </div>
                         </div>
                    </div>
               </div>
          </div>
     </div>
     <!-- Page Heading -->

     <!-- Page Content -->
     <!-- Required Jquery -->
     <!-- jquery slimscroll js -->
     <!-- modernizr js -->


     <!-- Required Jquery -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/jquery/js/jquery.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/jquery-ui/js/jquery-ui.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/popper.js/js/popper.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/bootstrap/js/bootstrap.min.js')}}"></script>
     <!-- jquery slimscroll js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/jquery-slimscroll/js/jquery.slimscroll.js')}}"></script>
     <!-- modernizr js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/modernizr/js/modernizr.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/modernizr/js/css-scrollbars.js')}}"></script>
     <!-- jquery file upload js -->
     <script src="{{ asset('assets/admin/files\assets\pages\jquery.filer\js\jquery.filer.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files\assets\pages\filer\custom-filer.js')}}" type="text/javascript"></script>
     <script src="{{ asset('assets/admin/files\assets\pages\filer\jquery.fileuploads.init.js')}}" type="text/javascript"></script>

     <!-- Syntax highlighter prism js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/pages/prism/custom-prism.js')}}"></script>
     <!-- i18next.min.js -->
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/i18next/js/i18next.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/i18next-xhr-backend/js/i18nextXHRBackend.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/bower_components/jquery-i18next/js/jquery-i18next.min.js')}}"></script>
     <script src="{{ asset('assets/admin/files/assets/js/vartical-layout.min.js')}}"></script>
     <!-- Custom js -->
     <script src="{{ asset('assets/admin/files/assets/js/pcoded.min.js')}}"></script>



     <script src="{{ asset('assets/admin/files/assets/js/jquery.mCustomScrollbar.concat.min.js')}}"></script>
     <script type="text/javascript" src="{{ asset('assets/admin/files/assets/js/script.js')}}"></script>
     <!-- Global site tag (gtag.js) - Google Analytics -->
     <script async="" src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>

     @yield('script')

     <script src="{{ asset('assets/admin/files/assets/js/menu/menu-rtl.js')}}"></script>

     <script>
          window.dataLayer = window.dataLayer || [];

          function gtag() {
               dataLayer.push(arguments);
          }
          gtag('js', new Date());

          gtag('config', 'UA-23581568-13');

     </script>

     
</body>

</html>
