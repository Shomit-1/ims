<div class="page-header">
            <div class="header-wrapper row m-0">
               <!-- Logo & Hamburger icon-->
               <div class="header-logo-wrapper col-md-3 col-6  p-0 d-flex align-items-center">
                  <div class="logo-wrapper">
                     <a href="" >{{env('APP_NAME')}}</a>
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
                        <a href="{{route('dashboard')}}" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Dashboard "><div><img src="{{asset('images/icon/home.png')}}" style="height: 18px;"></div></a>
                     </li>
                     <li>
                        <a href="" data-bs-toggle="modal" data-bs-target="#change_pass"><div  data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Change Password "><img src="{{asset('images/icon/key.png')}}" style="height: 18px;"></div></a>
                     </li>
                     <li>
                        <a href="{{route('logout')}}" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Logout "><div><img src="{{asset('images/icon/logout.png')}}" style="height: 18px;"></div></a>
                     </li>
                     <li class="profile-nav onhover-dropdown p-0 me-0">
                        <div class="media profile-media">
                           <img class="b-r-10 img-40" src="{{ asset('images/user.png') }}" alt="">
                           <div class="media-body">
                              <span>{{session('name')}}</span>
                              <p class="mb-0 font-roboto"> <i class="middle fa fa-angle-down"></i></p>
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
                              <a href="{{route('logout')}}" data-bs-original-title="" title="">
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
