<!DOCTYPE html>
<html lang="en" dir="ltr">
   <head>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <title>{{env('APP_NAME')}}</title>
      <!-- Favicon icon -->
      <link rel="icon" type="image/jpg" sizes="16x16" href="{{asset('images/favicon.jpg')}}">
      <link href="{{asset('css/bootstrap.css')}}" rel="stylesheet">
      <link href="{{asset('css/style.css')}}" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="{{asset('css/font_awesome/css/font-awesome.min.css')}}">
      <link href="{{asset('css/animate.css')}}" rel="stylesheet">
      <link href="{{asset('css/my_css.css')}}" rel="stylesheet">
      <link href="{{asset('css/my_responsive.css')}}" rel="stylesheet">
      <script src="{{asset('js/jquery-3.5.1.min.js')}}"></script>
      <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
      <script src="{{asset('js/bootstrap.min.js')}}"></script>
      <style>
         .password-input-wrapper { position: relative; }
         .password-input-wrapper .form-control { padding-right: 40px; }
         .password-toggle {
            position: absolute;
            top: 70%;
            right: 12px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            font-size: 1.05rem;
         }
         .password-toggle:hover {
            color: #495057;
         }
      </style>
   </head>
   <body>
      <div class="authincation">
         <div class="container-fluid h-100 p-0">
            <div class="d-flex justify-content-center h-100 align-items-center rs-d-block">
               <!-- left_panel Sec  -->
               <div class="left_panel">
                  <div class="log_top_pad" style="padding: 10px 100px 50px;">

                     <h1 class="mb-2">Welcome back!</h1>
                     <p class="f-14 mb-0"> Please login to your account.</p>
                  </div>
                  <!-- <img src="images/log.jpg" class="main_img"> -->

                  <div class="works-box style-1 hidden-xs">
                     <div class="inner">
                       <div class="figure-box wow  fadeInLeft animated" data-wow-duration="1s" data-wow-delay="1.7s">
                         <img src="{{asset('images/logo.jpg')}}" alt="Work" width="500" height="500">
                       </div>
                       <ul class="shape1 inline-list">

                         <li class="wow  zoomIn animated animated" data-wow-duration="1s" data-wow-delay="1.7s">
                           <img class="motion-effects3" src="{{asset('images/element22.png')}}" alt="Element" style="height: 150px;">
                         </li>
                       </ul>
                       <ul class="shape2 inline-list">
                         <li>
                           <img class="wow  fadeInRight animated" data-wow-duration="1s" data-wow-delay="1.7s" src="{{asset('images/element21.png')}}" alt="Element">
                         </li>
                       </ul>
                     </div>
                   </div>
               </div>
               <!-- left_panel Sec end -->
                <!-- right panel Sec -->
               <div class="flex_1">
                  <div class="authincation-content">
                     <div class="row no-gutters">
                        <div class="col-xl-12">
                           <div class="auth-form py-4">
                               @if ($errors->has('login_error'))
                                    <div class="alert alert-danger">
                                        {{ $errors->first('login_error') }}
                                    </div>
                                @endif
                              <div class="text-center mb-1">
                                 <h2 class="mb-4"><b>Inventory Management System</b></h2>
                              </div>
                              <!-- form -->
                              <form id="loginForm" method="post" action="{{route('login.submit')}}">
                                @csrf
                                 <div class="form-group">
                                    <label class="mb-1"><strong>Username</strong></label>
                                    <input type="text" class="form-control" name="username" placeholder="Username" value="{{ old('username') }}" tabindex="1">
                                    @error('username')
                                        <div class="text-danger" id="UsernameError">{{$message}}</div>
                                    @enderror
                                 </div>
                                 <div class="form-group password-input-wrapper">
                                    <label class="mb-1"><strong>Password</strong></label>
                                    <input id="password" type="password" class="form-control" name="password" placeholder="Password" tabindex="2">
                                    <span class="password-toggle" id="togglePassword"><i class="fa fa-eye"></i></span>
                                    @error('password')
                                        <div class="text-danger" id="PasswordError">{{$message}}</div>
                                    @enderror
                                 </div>
                                 <div class="form-group">
                                    <div class="d-flex justify-content-center">
                                       <img src="{{$captchData->img}}" id="captchaImg" style="height: 50px;border: 1px solid #dedede;">
                                       <a href="#" style="border: 0;background: 0;outline: 0;color: #7366ff;padding: 10px 15px;"  id="reloadCaptcha">
                                       <i class="fa fa-refresh" aria-hidden="true"></i>
                                       </a>
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <label class="mb-1"><strong>Captcha</strong></label>
                                    <input type="text" class="form-control" name="captcha" id="captcha" placeholder="Enter Captcha" tabindex="3">
                                    <input type="hidden" name="hidden_key" id="hidden_key" value="{{$captchData->key}}">
                                    @error('captcha')
                                        <div class="text-danger" id="CaptchaError">{{$message}}</div>
                                    @enderror
                                 </div>
                                 <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-block f-14">Sign In</button>
                                 </div>
                              </form>
                              <!-- form end-->
                              <div class="new-account mt-3 text-center">
                                 <p class="f-14 mb-0"><a class="text-primary" href=""  data-bs-toggle="modal" data-bs-target="#forgot_pass">Forgot Password?</a></p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
                <!-- right panel end -->
            </div>
         </div>
      </div>
      <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
      <script>
        const captchaUrl = "{{ url('/captcha/api/flat') }}";
        function loadCaptcha() {
            $.ajax({
                url: captchaUrl,
                method: 'GET',
                success: function (data) {
                    $('#captchaImg').attr('src', data.img);
                    $("#hidden_key").val(data.key);
                },
                error: function () {
                    alert('Failed to load captcha.');
                }
            });
        }
      $(document).ready(function(){
          $(".hideall").hide();
          $(".submit_mob").click(function(){
             $(".before_done").slideUp();
             $(".after_done").slideDown();
         });
         //loadCaptcha();
         $('#reloadCaptcha').on('click', function () {
            loadCaptcha();
         });
         $('#togglePassword').on('click', function () {
            const $input = $('#password');
            const $icon = $(this).find('i');
            const type = $input.attr('type') === 'password' ? 'text' : 'password';
            $input.attr('type', type);
            $icon.toggleClass('fa-eye fa-eye-slash');
         });
    });
      </script>
      <!-- modal show hide script-->
</body>
</html>
<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
</div>
