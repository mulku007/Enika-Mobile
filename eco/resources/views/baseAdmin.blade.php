<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from admin.pixelstrap.com/tivo/template/dashboard-02.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Apr 2023 10:20:18 GMT -->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="tivo admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Tivo admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href=" {{asset('images/favicon/favicon.png')}}" type="image/x-icon">
    <link rel="shortcut icon" href=" {{asset('images/favicon/favicon.png')}}" type="image/x-icon">
    <title>Tivo - Premium Admin Template</title>
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/icofont.css') }}">
<!-- Themify icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/themify.css') }}">
<!-- Flag icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/flag-icon.css') }}">
<!-- Feather icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/feather-icon.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/scrollbar.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/owlcarousel.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/prism.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/datatable-extension.css') }}">
<!-- Bootstrap css-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/bootstrap.css') }}">
<!-- App css-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
<link id="color" rel="stylesheet" href="{{ asset('css/color-1.css') }}" media="screen">
<!-- Responsive css-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">
 <!-- latest jquery-->
 <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
</head>

<body>
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- Loader starts-->
    <div class="loader-wrapper">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"> </div>
        <div class="dot"></div>
    </div>
    <!-- Loader ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Page Header Start-->
        <div class="page-header">
            <div class="header-wrapper row m-0">
                <div class="header-logo-wrapper col-auto p-0">
                    <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i>
                    </div>
                    <div class="logo-header-main"><a href="index.html"><img class="img-fluid for-light img-100"
                                src="{{asset('images/logo/logo2.png')}}" alt=""><img class="img-fluid for-dark"
                                src="{{asset('images/logo/logo.png')}}" alt=""></a></div>
                </div>
                <div class="left-header col horizontal-wrapper ps-0">
                    <div class="left-menu-header">

                    </div>
                </div>
                <div class="nav-right col-6 pull-right right-header p-0">
                    <ul class="nav-menus">

                        <li>
                            <div class="mode"><i class="fa fa-moon-o"></i></div>
                        </li>

                        <li class="onhover-dropdown">
                            <div class="message"><i data-feather="message-square"></i></div>
                            <ul class="message-dropdown onhover-show-div">
                                <li><i data-feather="message-square"> </i>
                                    <h6 class="f-18 mb-0">Messages</h6>
                                </li>
                                <li>
                                    <div class="d-flex align-items-start">
                                        <div class="message-img bg-light-primary"><img src="{{asset('images/user/3.jpg')}}"
                                                alt=""></div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1"><a href="email_inbox.html">Emay Walter</a></h5>
                                            <p>Do you want to go see movie?</p>
                                        </div>
                                        <div class="notification-right"><i data-feather="x"></i></div>
                                    </div>
                                </li>
                                <li>
                                    <div class="d-flex align-items-start">
                                        <div class="message-img bg-light-primary"><img src="{{asset('images/user/6.jpg')}}"
                                                alt=""></div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1"><a href="email_inbox.html">Jason Borne</a></h5>
                                            <p>Thank you for rating us.</p>
                                        </div>
                                        <div class="notification-right"><i data-feather="x"></i></div>
                                    </div>
                                </li>
                                <li>
                                    <div class="d-flex align-items-start">
                                        <div class="message-img bg-light-primary"><img
                                                src="{{asset('images/user/10.jpg')}}" alt=""></div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1"><a href="email_inbox.html">Sarah Loren</a></h5>
                                            <p>What`s the project report update?</p>
                                        </div>
                                        <div class="notification-right"><i data-feather="x"></i></div>
                                    </div>
                                </li>
                                <li><a class="btn btn-primary" href="email_inbox.html">Check Messages</a></li>
                            </ul>
                        </li>
                        <li class="maximize"><a href="#!" onclick="javascript:toggleFullScreen()"><i
                                    data-feather="maximize-2"></i></a></li>

                        <li class="profile-nav onhover-dropdown">
                            <div class="account-user"><i data-feather="user"></i></div>
                            <ul class="profile-dropdown onhover-show-div">
                                <li><a href="{{url('/admin/profile')}}"><i data-feather="user"></i><span>Compte</span></a></li>
                                {{-- <li><a href="edit-profile.html"><i data-feather="settings"></i><span>Settings</span></a> --}}
                                </li>
                                <li>
                                    <form action="{{ route('admin.logout') }}" method="get">
                                        @csrf
                                        <button type="submit" style="border: none; background: none; cursor: pointer;">
                                            <i data-feather="log-out"></i><span>Déconnexion</span>
                                        </button>
                                    </form>
                                </li>
                                
                            </ul>
                        </li>
                    </ul>
                </div>
                <script class="result-template" type="text/x-handlebars-template">
            <div class="ProfileCard u-cf">                        
            <div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
            <div class="ProfileCard-details">
            <div class="ProfileCard-realName"></div>
            </div>
            </div>
          </script>
                <script class="empty-template"
                    type="text/x-handlebars-template"><div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div></script>
            </div>
        </div>
        <!-- Page Header Ends-->
        <!-- Page Body Start-->
        <div class="page-body-wrapper">
            <!-- Page Sidebar Start-->
            <div class="sidebar-wrapper">
                <div>
                    <div class="logo-wrapper"><a href="index.html"><img class="img-fluid for-light"
                                src="{{asset('images/logo/logo.png')}}" alt=""></a>
                        <div class="back-btn"><i data-feather="grid"></i></div>
                        <div class="toggle-sidebar icon-box-sidebar"><i class="status_toggle middle sidebar-toggle"
                                data-feather="grid"> </i></div>
                    </div>
                    <div class="logo-icon-wrapper"><a href="index.html">
                            <div class="icon-box-sidebar"><i data-feather="grid"></i></div>
                        </a></div>
                        <nav class="sidebar-main">
                            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                            <div id="sidebar-menu">
                              <ul class="sidebar-links" id="simple-bar">
                                <li class="back-btn">
                                  <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                      aria-hidden="true"></i></div>
                                </li>
                                <li class="pin-title sidebar-list">
                                  <h6>Pinned</h6>
                                </li>
                                <hr>
                                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                    href="{{url('/admin')}}"><i data-feather="home"></i><span
                                      class="lan-3">Dashboard</span></a>
                
                                </li>
                                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                    href="{{url('/admin/utilisateurs')}}"><i data-feather="users"> </i><span>Les utlisateurs</span></a></li>
                                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                      href="{{url('/admin/groupes')}}"><i data-feather="globe"> </i><span>Les groupes</span></a></li>
                                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                    href="{{url('/admin/admins')}}"><i data-feather="monitor"> </i><span>Les admins</span></a></li>
                                
                                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                    href=" {{url('/admin/prestataires')}}" ><i
                                      data-feather="anchor"></i><span>Les prestataires</span></a></li>
                
                                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                    href="{{url('/admin/actualites')}}"><i data-feather="airplay"></i><span>Les actualités</span></a></li>
                
                                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                      href="{{url('/admin/alertes')}}"><i data-feather="alert-triangle"></i><span>Les  alertes</span></a></li>
                                      <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                        href="{{url('/admin/archive_alertes')}}"><i data-feather="alert-triangle"></i><span>Historique alertes</span></a></li>
                                      <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                        href="{{url('/admin/demandes')}}"><i data-feather="flag"></i><span>Demandes Groupe</span></a></li>

                                        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav"
                                            href="{{url('/admin/auth_keys')}}"><i data-feather="lock"></i><span>Clé ministère</span></a></li>
                              </ul>
                            </div>
                            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
                          </nav>
                </div>
            </div>
            <!-- Page Sidebar Ends-->
@yield('main-content')
            <!-- footer start-->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 p-0 footer-left">
                            <p class="mb-0">Copyright © 2023 Tivo. All rights reserved.</p>
                        </div>
                        <div class="col-md-6 p-0 footer-right">
                            <p class="mb-0">Hand-crafted & made with <i class="fa fa-heart font-danger"></i></p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <style>
        .customizer-links {
            display: none !important;
        }
    </style>
  
<!-- Bootstrap js-->
<script src="{{ asset('js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- feather icon js-->
<script src="{{ asset('js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- scrollbar js-->
<script src="{{ asset('js/scrollbar/simplebar.js') }}"></script>
<script src="{{ asset('js/scrollbar/custom.js') }}"></script>
<!-- Sidebar jquery-->
<script src="{{ asset('js/config.js') }}"></script>
<script src="{{ asset('js/sidebar-menu.js') }}"></script>
<script src="{{ asset('js/chart/knob/knob.min.js') }}"></script>
<script src="{{ asset('js/chart/knob/knob-chart.js') }}"></script>
<script src="{{ asset('js/chart/apex-chart/apex-chart.js') }}"></script>
<script src="{{ asset('js/chart/apex-chart/stock-prices.js') }}"></script>
<script src="{{ asset('js/prism/prism.min.js') }}"></script>
<script src="{{ asset('js/clipboard/clipboard.min.js') }}"></script>
<script src="{{ asset('js/custom-card/custom-card.js') }}"></script>
<script src="{{ asset('js/notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('js/datepicker/date-picker/datepicker.en.js') }}"></script>
<script src="{{ asset('js/datepicker/date-picker/datepicker.custom.js') }}"></script>
<script src="{{ asset('js/owlcarousel/owl.carousel.js') }}"></script>
<script src="{{ asset('js/typeahead/handlebars.js') }}"></script>
<script src="{{ asset('js/typeahead/typeahead.bundle.js') }}"></script>
<script src="{{ asset('js/typeahead/typeahead.custom.js') }}"></script>
<script src="{{ asset('js/typeahead-search/handlebars.js') }}"></script>
<script src="{{ asset('js/typeahead-search/typeahead-custom.js') }}"></script>
<script src="{{ asset('js/dashboard/dashboard_2.js') }}"></script>

<!-- scrollbar js-->
<!-- Sidebar jquery-->

<script src="{{ asset('js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/datatable/datatables/datatable.custom.js') }}"></script>

<!-- Template js-->
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/theme-customizer/customizer.js') }}"></script>

    <!-- login js-->
</body>

<!-- Mirrored from admin.pixelstrap.com/tivo/template/dashboard-02.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Apr 2023 10:20:30 GMT -->

</html>