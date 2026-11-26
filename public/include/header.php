<!DOCTYPE html>
<html lang="en">
   <head>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>ME PMS</title>
      <link rel="stylesheet" type="text/css" href="css/font_awesome/css/font-awesome.min.css">
      <!-- Plugins css start-->
      <link rel="stylesheet" type="text/css" href="css/scrollbar.css">

      <!-- Bootstrap css-->
      <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
      <!-- App css-->
      <link rel="stylesheet" type="text/css" href="css/style.css">
      <link rel="stylesheet" type="text/css" href="css/my_css.css">
      <!-- Responsive css-->
      <link rel="stylesheet" type="text/css" href="css/responsive.css">
      <link rel="stylesheet" type="text/css" href="css/my_responsive.css">
      <script src="js/jquery-3.5.1.min.js"></script>
      <link href="https://fonts.googleapis.com/css2?family=Anek+Gujarati:wght@100;200;300;400;500;600&display=swap" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Bad+Script&display=swap" rel="stylesheet">
      <style>
        body{font-family: 'Anek Gujarati', sans-serif;}
      </style>
   </head>
   <body>
      <!-- page-wrapper Start-->
      <div class="page-wrapper null compact-wrapper" id="pageWrapper">
         <div class="overlay hideall"></div>
         <!-- Page Header Start-->
         <div class="page-header">
            <div class="header-wrapper row m-0">
               <!-- Logo & Hamburger icon-->
               <div class="header-logo-wrapper col-md-3 col-6  p-0 d-flex align-items-center">
                  <div class="logo-wrapper">
                     <a href="" >
                     ME PMS
                        <!-- <img class="img-fluid" src="images/magpet.png" alt=""  style="height: 40px;"> -->
                     </a>
                  </div>
                  <div class="toggle-sidebar" checked="checked">
                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-align-center status_toggle middle sidebar-toggle">
                        <line x1="18" y1="10" x2="6" y2="10"></line>
                        <line x1="21" y1="6" x2="3" y2="6"></line>
                        <line x1="21" y1="14" x2="3" y2="14"></line>
                        <line x1="18" y1="18" x2="6" y2="18"></line>
                     </svg>
                  </div>
               </div>
               <!-- Center text part-->
               <div class="left-header col-6 hidden-xs horizontal-wrapper ps-0 text-center">
                  <h4 class="mb-0"></h4>
               </div>
               <!-- right icon & profile pic part-->
               <div class="nav-right col-md-3 col-6 pull-right right-header p-0">
                  <ul class="nav-menus w-100">
                     <li>
                        <a href="index.php" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Dashboard "><div><img src="images/icon/home.png" style="height: 18px;"></div></a>
                     </li>
                     <li>
                        <a href="" data-bs-toggle="modal" data-bs-target="#change_pass"><div  data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Change Password "><img src="images/icon/key.png" style="height: 18px;"></div></a>
                     </li>
                     <li>
                        <a href="login.html" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Logout "><div><img src="images/icon/logout.png" style="height: 18px;"></div></a>
                     </li>
                     <li class="profile-nav onhover-dropdown p-0 me-0">
                        <div class="media profile-media">
                           <img class="b-r-10 img-40" src="images/1.jpg" alt="">
                           <div class="media-body">
                              <span>Esha Roy</span>
                              <p class="mb-0 font-roboto">Admin <i class="middle fa fa-angle-down"></i></p>
                           </div>
                        </div>
                        <ul class="profile-dropdown onhover-show-div">
                           <li>
                              <a href="" data-bs-original-title="" title="">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                 </svg>
                                 <span>My Profile </span>
                              </a>
                           </li>
                           <li>
                              <a href="" data-bs-original-title="" title="">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                 </svg>
                                 <span>Settings</span>
                              </a>
                           </li>
                           <li>
                              <a href="login.html" data-bs-original-title="" title="">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-in">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                    <polyline points="10 17 15 12 10 7"></polyline>
                                    <line x1="15" y1="12" x2="3" y2="12"></line>
                                 </svg>
                                 <span>Log Out</span>
                              </a>
                           </li>
                        </ul>
                     </li>
                  </ul>
               </div>

               <!-- right icon & profile pic part end-->
            </div>
         </div>
         <!-- Page Header Ends-->

         <!-- Side menu part start-->
         <header>
               <div class="h-100">
                  <ul class="menu pb-0" style="height: 97%;overflow: auto;overflow-x:hidden">
                     <li>
                        <a href="index.php">
                           <img src="images/icon/dashboard.png"> Dashboard
                        </a>
                     </li>
                     <!-- Master -->
                     <li class="dropdwn">
                        <a style="cursor:pointer;">
                        <img src="images/icon/master.png"> Master&nbsp;&nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                        <div class="mega_menu">
                           <ul>
                              <li>
                                 <a href="car_category.php"><img src="images/icon/car.png"> Car Category Master </a>
                              </li>
                              <li>
                                 <a href="parking_area.php"><img src="images/icon/parking.png">Parking Area Master</a>
                              </li>
                              <li>
                                 <a href="contractor_master.php"><img src="images/icon/contractor.png"> Contractor Master </a>
                              </li>
                              <li>
                                 <a href="rate_setup.php"><img src="images/icon/rate.png"> Rate Setup Master</a>
                              </li>
                               <li>
                                   <a href="shift_master.php"><img src="images/icon/shift.png"> Shift Master</a>
                               </li>
                           </ul>
                        </div>
                     </li>
                     <!-- Master end-->
                     <!-- Monthly Billing -->
                     <li class="dropdwn">
                        <a style="cursor:pointer;">
                        <img src="images/icon/bill.png"> Monthly Billing&nbsp;&nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                        <div class="mega_menu">
                           <ul>
                              <li>
                                 <a href="monthly_space_booking.php"><img src="images/icon/monthly.png"> Space Booking</a>
                              </li>
                              <li>
                                 <a href="monthly_billing_vehicle.php"><img src="images/icon/vehicle.png"> Vehicle Wise</a>
                              </li>
                           </ul>
                        </div>
                     </li>
                     <!-- Monthly Billing end-->
                     <!-- Monthly Renewal -->
                     <li class="dropdwn">
                        <a style="cursor:pointer;">
                        <img src="images/icon/renew.png"> Monthly Renewal&nbsp;&nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                        <div class="mega_menu">
                           <ul>
                              <li>
                              <a href="renewal_for_individual.php">
                                 <img src="images/icon/individual.png"> Monthly Renewal For Individual
                              </a>
                              </li>
                              <li>
                              <a href="renewal_for_organization.php">
                                 <img src="images/icon/organization.png"> Monthly Renewal For Organization
                              </a>
                              </li>
                           </ul>
                        </div>
                     </li>
                     <!-- Monthly Renewal end-->

                     <li>
                        <a href="manager_panel.php">
                           <img src="images/icon/dashboard.png"> Manager / TC Panel
                        </a>
                     </li>

                      <li>
                          <a href="employee_master.php">
                              <img src="images/icon/users.png"> Employee master
                          </a>
                      </li>
                  </ul>
               </div>
            </header>

         <!-- Side menu part end-->

         <!-- Page Body Start-->
         <div class="page-body-wrapper">

         <img src="images/logo.webp" style="position: fixed;top: 50%;left: 50%;height: 100%;opacity: 0.1;margin: auto;transform: translate(-50%, -50%);z-index:-1;">
