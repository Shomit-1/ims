<!DOCTYPE html>
<html lang="en">
   <head>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>{{ env('APP_NAME')}}</title>
      <link rel="stylesheet" type="text/css" href="{{ asset('css/font_awesome/css/font-awesome.min.css') }}">
      <!-- Plugins css start-->
      <link rel="stylesheet" type="text/css" href="{{ asset('css/scrollbar.css') }}">

      <!-- Bootstrap css-->
      <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.css') }}">
      <!-- App css-->
      <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
      <link rel="stylesheet" type="text/css" href="{{ asset('css/my_css.css') }}">
      <!-- Responsive css-->
      <link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css') }}">
      <link rel="stylesheet" type="text/css" href="{{ asset('css/my_responsive.css') }}">
      <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
      <link href="https://fonts.googleapis.com/css2?family=Anek+Gujarati:wght@100;200;300;400;500;600&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Bad+Script&display=swap" rel="stylesheet">
      <!-- Toastr CSS -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
     <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
     <!-- Select2 CSS -->
     <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <style>
        body{font-family: 'Anek Gujarati', sans-serif;}
      </style>
   </head>
   <body>
      <!-- page-wrapper Start-->
      <div class="page-wrapper null compact-wrapper" id="pageWrapper">
         <div class="overlay hideall"></div>
         <!-- Page Header Start-->
         @include('elements.header')
         <!-- Page Header Ends-->

         <!-- Side menu part start-->
        @include('elements.sidebar')
         <!-- Side menu part end-->

         <!-- Page Body Start-->
         <div class="page-body-wrapper">

         <img src="{{ asset('images/logo.webp') }}" style="position: fixed;top: 50%;left: 50%;height: 100%;opacity: 0.1;margin: auto;transform: translate(-50%, -50%);z-index:-1;">
         @yield('content')
         <!-- Page Body Ends-->

         @include('elements.footer')
            <!-- footer part start-->
            <!-- jQuery (required by Toastr) -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <!-- Select2 JS -->
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <!-- Toastr JS -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
            <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


            <!-- latest jquery-->
            <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
            <script src="{{ asset('js/sidebar-menu.js') }}"></script>
            <script src="{{ asset('js/myJs.js') }}"></script>

            <script>
            $(document).ready(function(){
                // Auto-uppercase input fields as the user types
            $('input[type="text"],textarea').on('input', function () {
                this.value = this.value.toUpperCase();
            });

            $(".number_filed").on("input", function () {
                let value = $(this).val();

                // Allow only digits and one decimal point
                value = value.replace(/[^0-9.]/g, ''); // Remove non-numeric and non-dot
                let parts = value.split('.');

                if (parts.length > 2) {
                    // If more than one decimal point, keep only the first
                    value = parts[0] + '.' + parts[1];
                }

                $(this).val(value);
            });
            /*$(".category button").click(function(){
                $(".category button").removeClass("active");
                $(this).addClass("active");
            });
            $(".regularPrebooking button").click(function(){
                $(".regularPrebooking button").removeClass("buttonActive");
                $(this).addClass("buttonActive");
            });*/
            });
            </script>
            @stack('scripts')
        </body>
        </html>
