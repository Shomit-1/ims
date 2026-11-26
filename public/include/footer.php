<div class="modal fade" id="check" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-body p-4 py-4" style="border: 5px solid #ef9ea2;text-align: center;background: #f3fdff;border-radius: 5px;">
            <div class="mb-3">
                  <div class=" paymentDv text-center">
                        <label class="col-form-label pe-3 f-16">Direction : <b style="color:red;">*</b></label>
                        <div class="form-check radio radio-primary d-inline-block col-form-label">
                              <input class="form-check-input" id="22" type="radio" name="radio2">
                              <label class="form-check-label mb-0 f-16" for="22"><b>In</b></label>
                        </div>
                        &nbsp;&nbsp;
                        <div class="form-check radio radio-primary d-inline-block col-form-label">
                              <input class="form-check-input" id="11" type="radio" name="radio2" disabled>
                              <label class="form-check-label mb-0 f-16" for="11"><b>Out</b></label>
                        </div>
                  </div>
            </div>
            <div class="">
               <a href="checkin.php" class="checkout p-2 f-18 mb-2 text-center d-block mx-1">
                  Regular
               </a>
               <a href="checkin.php" class="p-2 f-18 mb-2 text-center d-block checkin mx-1">
                  Monthly Pass
               </a>
               <a href="checkout.php" class="checkout2 p-2 f-18 mb-2 text-center d-block mx-1">
               Space Booking / Prebooking
               </a>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="payNow" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
         <div class="modal-header py-2">
             <h5 class="modal-title f-18"><img src="images/icon/pay.png" style="height: 35px; margin-right: 5px;">Pay Now</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></button>
         </div>
         <div class="modal-body" style="text-align:left;">
            <div class="mb-2">
               <div>
                  <b class="mb-1 d-block f-24">View Parking Area Name </b>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                              Paying For :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-16 px-2">July 2024</b>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                              Client Name :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-16 px-2">View Name</b>
                        <a href="" class="btn p-0 ">
                               <span class="badge rounded-pill badge-primary "><i class="fa fa-phone"></i></span>
                               9804589658
                            </a>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                              Billing Address :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-16 px-2">View Address</b>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                              Total Vehicle Quantity :
                        </h6>
                     </div>
                     <div class="col-md-8">
                     <b class="f-16 px-2" data-bs-toggle="modal" data-bs-target="#carDetails" style="cursor: pointer;">10</b>
                     </div>
                  </div>
               </div>

            </div>
            <p class="heaad mb-1 f-16 py-1">Total Payable Amount : <b><i class="fa fa-inr"></i> 1000</b></p>
            <span class="f-14 discount d-block mb-3 text-center">Your Discount Amount&nbsp;&nbsp;<b class="f-16"><i class="fa fa-inr"></i> 100</b></span>

            <div class="mb-2 row">
               <label class="col-form-label col-md-3 pe-0">Payment Type: <b style="color:red;">*</b></label>
               <div class="col-md-9 paymentDv">
                     <div class="form-check radio radio-primary d-inline-block col-form-label">
                        <input class="form-check-input" id="22" type="radio" name="radio2">
                        <label class="form-check-label mb-0" for="22">Cash</label>
                     </div>
                     <div class="form-check radio radio-primary d-inline-block col-form-label">
                        <input class="form-check-input" id="11" type="radio" name="radio2">
                        <label class="form-check-label mb-0" for="11">Credit</label>
                     </div>
                     <div class="form-check radio radio-primary d-inline-block col-form-label">
                        <input class="form-check-input" id="55" type="radio" name="radio2">
                        <label class="form-check-label mb-0" for="55">Debit</label>
                     </div>
                     <div class="form-check radio radio-primary d-inline-block col-form-label">
                        <input class="form-check-input" id="44" type="radio" name="radio2">
                        <label class="form-check-label mb-0" for="44">UPI</label>
                     </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <input class="btn btn-light" type="reset" value="Cancel" data-bs-dismiss="modal" aria-label="Close">
            <button type="submit" class="btn btn-primary tx-13 py-1">Done</button>
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="carDetails" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
         <div class="modal-header py-2">
             <h5 class="modal-title f-18"><img src="images/icon/car.png" style="height: 35px; margin-right: 5px;">Vehicle Details</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close" data-bs-original-title="" title=""></button>
         </div>
         <div class="modal-body" style="text-align:left;">
            <div class="mb-2">
               <div>
                  <b class="mb-1 d-block f-24">View Parking Area Name </b>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                              Client Name :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-14 px-2">View Name</b>
                        <a href="" class="btn p-0 ">
                               <span class="badge rounded-pill badge-primary "><i class="fa fa-phone"></i></span>
                               9804589658
                            </a>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                        Total Amount :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-14 px-2"><i class="fa fa-inr"></i> 2000</b>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                              Date :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-144 px-2">25/04/2024</b>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <h6 class="mb-1 f-14">
                        Month :
                        </h6>
                     </div>
                     <div class="col-md-8">
                        <b class="f-14 px-2">25/04/2024 – 25/05/2024</b>
                     </div>
                  </div>
               </div>

            </div>
            <div class="table-responsive">
               <table class="table">
                  <thead>
                  <tr>
                     <th>Sl. No.</th>
                     <th>Category</th>
                     <th>Vehicle No.</th>
                     <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                     <td>1</td>
                     <td>Bike</td>
                     <td>WBXXXXXX</td>
                     <td style="text-align:center;">
                        <i class="fa fa-circle" style="color: #27ca27;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Active"></i>
                     </td>
                  </tr>
                  <tr>
                     <td>1</td>
                     <td>Bike</td>
                     <td>WBXXXXXX</td>
                     <td style="text-align:center;">
                        <i class="fa fa-circle" style="color: #27ca27;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Active"></i>
                     </td>
                  </tr>
                  <tr>
                     <td>1</td>
                     <td>Bike</td>
                     <td>WBXXXXXX</td>
                     <td style="text-align:center;">
                        <i class="fa fa-circle" style="color: #27ca27;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Active"></i>
                     </td>
                  </tr>
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>
<!--change pass start-->
<style>
.progress-bar-danger {
    background-color: #d9534f;
}
.progress-bar-warning {
    background-color: #f0ad4e;
}
.show-pass {
    position: absolute;
    top: 0;
    right: 10px;
    height: 37px;
    line-height: 37px;
}
.progress {
    height: 7px;
}
ul.strength_cate{
    border: 1px solid #ddd;
    padding: 5px 15px;
    margin: 5px 0 0;
    font-size: 13px;
    background:#fff;
}
span.low-upper-case .fa-circle, span.one-number .fa-circle,  span.one-special-char .fa-circle,  span.eight-character .fa-circle{
    font-size:10px;
}
span.low-upper-case .fa-check, span.one-number .fa-check,  span.one-special-char .fa-check,  span.eight-character .fa-check{
    color: #29d529;
    font-size: 14px;
}
</style>
<div class="modal fade" id="change_pass" data-bs-backdrop="static" aria-modal="true" role="dialog">
   <div class="modal-dialog modal-md">
      <div class="modal-content">
         <div class="modal-header d-flex py-2">
            <h5 class="modal-title f-18"><img src="images/icon/chang_pass.png" style="height: 25px;"> Change Password</h5>
         </div>
         <div class="modal-body p-3 ">
            <!-- form starts-->
            <form>
               <div class="card">
                  <div class="card-body p-0">
                     <div class="mb-3 row">
                        <label class="col-md-4 col-form-label">Old Password<b style="color:red;">*</b></label>
                        <div class="col-md-8">
                           <input type="password" class="form-control" placeholder="***************">
                        </div>
                     </div>
                     <div class="mb-3 row">
                        <label class="col-md-4 col-form-label">New Password<b style="color:red;">*</b></label>
                        <div class="col-md-8">
                           <div class="form-group">
                              <div class="p-relative mb-1">
                                 <input id="password" class="form-control input-md" name="password" type="password" placeholder="***************">
                                 <!--password Show -->
                                 <span class="show-pass" onclick="toggle()">
                                    <i class="fa fa-eye" onclick="myFunction(this)"></i>
                                 </span>
                                 <!--password Show end-->
                              </div>
                              <!--password strength criteria-->
                              <div id="popover-password">
                                 <div class="progress">
                                    <div id="password-strength" class="progress-bar" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width:0%">
                                    </div>
                                 </div>
                                 <ul class="list-unstyled strength_cate">
                                    <li class="">
                                       <span class="low-upper-case">
                                          <i class="fa fa-circle" aria-hidden="true"></i>
                                          &nbsp;Lowercase &amp; Uppercase
                                       </span>
                                    </li>
                                    <li class="">
                                       <span class="one-number">
                                          <i class="fa fa-circle" aria-hidden="true"></i>
                                          &nbsp;Number (0-9)
                                       </span>
                                    </li>
                                    <li class="">
                                       <span class="one-special-char">
                                          <i class="fa fa-circle" aria-hidden="true"></i>
                                          &nbsp;Special Character (!@#$%^&*)
                                       </span>
                                    </li>
                                    <li class="">
                                       <span class="eight-character">
                                          <i class="fa fa-circle" aria-hidden="true"></i>
                                          &nbsp;Atleast 8 Character
                                       </span>
                                    </li>
                                 </ul>
                              </div>
                              <!--password strength criteria end-->
                           </div>
                        </div>
                     </div>
                     <div class="mb-3 row">
                        <label class="col-md-4 col-form-label" style="padding-right: 0;">Confirm New Password<b style="color:red;">*</b></label>
                        <div class="col-md-8">
                           <input type="password" class="form-control" placeholder="***************">
                        </div>
                     </div>
                  </div>
               </div>
            </form>
            <!-- form ends-->
         </div>
         <div class="modal-footer">
            <input class="btn btn-light" type="reset" value="Cancel" data-bs-dismiss="modal" aria-label="Close">
            <button type="submit" class="btn btn-primary tx-13 py-1 reset_pass" data-bs-dismiss="modal" aria-label="Close"><i class="fa fa-check"></i> Confirm</button>
         </div>
      </div>
   </div>
</div>
<!--password strength Script-->
<script>
   let state = false;
   let password = document.getElementById("password");
   let passwordStrength = document.getElementById("password-strength");
   let lowUpperCase = document.querySelector(".low-upper-case i");
   let number = document.querySelector(".one-number i");
   let specialChar = document.querySelector(".one-special-char i");
   let eightChar = document.querySelector(".eight-character i");

   password.addEventListener("keyup", function() {
      let pass = document.getElementById("password").value;
      checkStrength(pass);
   });

   function toggle() {
      if (state) {
         document.getElementById("password").setAttribute("type", "password");
         state = false;
      } else {
         document.getElementById("password").setAttribute("type", "text")
         state = true;
      }
   }

   function myFunction(show) {
      show.classList.toggle("fa-eye-slash");
   }

   function checkStrength(password) {
      let strength = 0;

      //If password contains both lower and uppercase characters
      if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {
         strength += 1;
         lowUpperCase.classList.remove('fa-circle');
         lowUpperCase.classList.add('fa-check');
      } else {
         lowUpperCase.classList.add('fa-circle');
         lowUpperCase.classList.remove('fa-check');
      }
      //If it has numbers and characters
      if (password.match(/([0-9])/)) {
         strength += 1;
         number.classList.remove('fa-circle');
         number.classList.add('fa-check');
      } else {
         number.classList.add('fa-circle');
         number.classList.remove('fa-check');
      }
      //If it has one special character
      if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {
         strength += 1;
         specialChar.classList.remove('fa-circle');
         specialChar.classList.add('fa-check');
      } else {
         specialChar.classList.add('fa-circle');
         specialChar.classList.remove('fa-check');
      }
      //If password is greater than 7
      if (password.length > 7) {
         strength += 1;
         eightChar.classList.remove('fa-circle');
         eightChar.classList.add('fa-check');
      } else {
         eightChar.classList.add('fa-circle');
         eightChar.classList.remove('fa-check');
      }

      // If value is less than 2
      if (strength < 2) {
         passwordStrength.classList.remove('progress-bar-warning');
         passwordStrength.classList.remove('progress-bar-success');
         passwordStrength.classList.add('progress-bar-danger');
         passwordStrength.style = 'width: 10%';
      } else if (strength == 3) {
         passwordStrength.classList.remove('progress-bar-success');
         passwordStrength.classList.remove('progress-bar-danger');
         passwordStrength.classList.add('progress-bar-warning');
         passwordStrength.style = 'width: 60%';
      } else if (strength == 4) {
         passwordStrength.classList.remove('progress-bar-warning');
         passwordStrength.classList.remove('progress-bar-danger');
         passwordStrength.classList.add('progress-bar-success');
         passwordStrength.style = 'width: 100%';
      }
   }
</script>
<!--password strength Script end-->
<!--change pass end-->
<!-- footer start-->
<footer class="footer">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12 footer-copyright text-center">
            <p class="mb-0">Design & Developed By <a href="">popcorn technology</a>.</p>
         </div>
      </div>
   </div>
</footer>
</div>
</div>
<!-- latest jquery-->
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/sidebar-menu.js"></script>
<script src="js/myJs.js"></script>
<script>
$(document).ready(function(){
   $(".category button").click(function(){
      $(".category button").removeClass("active");
      $(this).addClass("active");
   });
   $(".regularPrebooking button").click(function(){
      $(".regularPrebooking button").removeClass("buttonActive");
      $(this).addClass("buttonActive");
   });
});
   </script>
</body>
</html>
