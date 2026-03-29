<!DOCTYPE html>
<html lang="fr">

<!-- Mirrored from admin.pixelstrap.com/tivo/template/add-post.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Apr 2023 10:23:23 GMT -->

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="tivo admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
  <meta name="keywords"
    content="admin template, Tivo admin template, dashboard template, flat admin template, responsive admin template, web app">
  <meta name="author" content="pixelstrap">
  <link rel="icon" href="{{ asset('images/favicon/favicon.png') }}" type="image/x-icon">
  <link rel="shortcut icon" href="{{ asset('images/favicon/favicon.png') }} " type="image/x-icon">
  <title>Tivo - Premium Admin Template</title>
  <link rel="preconnect" href="https://fonts.googleapis.com/">
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
    rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- <link rel="stylesheet" type="text/css" href="../assets/css/vendors/font-awesome.css"> -->
  <!-- ico-font-->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/icofont.css') }}">
  <!-- Themify icon-->
  <!-- <link rel="stylesheet" type="text/css" href="../assets/css/vendors/themify.css"> -->
  <!-- Flag icon-->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/flag-icon.css') }}">
  <!-- Feather icon-->
  <link rel="stylesheet" type="text/css" href="{{asset('css/vendors/feather-icon.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/scrollbar.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/select2.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/dropzone.css') }}">
  <!-- Bootstrap css-->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/bootstrap.css') }}">
  <!-- App css-->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/datatables.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/datatable-extension.css') }}">
  
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/animate.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/date-picker.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/owlcarousel.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/prism.css') }} ">
  <link rel="stylesheet" type="text/css" href="{{asset('css/style.css')}}">
  <link id="color" rel="stylesheet" href="{{asset('css/color-1.css')}}" media="screen">
  <!-- Responsive css-->
  <link rel="stylesheet" type="text/css" href="{{asset('css/responsive.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">

  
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

    <!-- Page Header Ends-->
    <!-- Page Body Start-->
    <div class="page-body-wrapper container">
      <!-- Page Sidebar Start-->

      <div class="row">

        <div class="col-md-12 project-list">
          <div class="card">
            <div class="row">
              <div class="col-sm-12 col-md-12 p-0">
                <ul class="nav nav-tabs border-tab" id="top-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <img class="rounded-circle image-radius m-r-15" height="40px" src="{{ asset('images/logogouv.png') }}"
                                alt="" srcset="">
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('prestataires/') }}">
                            <i data-feather="home"></i><span class="sm-d-none">Accueil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('prestataires/equipe') }}">
                            <i data-feather="users"></i><span class="sm-d-none">Mes membres</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('prestataires/alertes') }}">
                            <i data-feather="alert-triangle"></i><span class="sm-d-none">Les alertes</span>
                            
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('prestataires/actualites') }}">
                            <i data-feather="message-circle"></i><span class="sm-d-none">Nos Actualités</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-primary" href="{{route('prestataires.profile')}}">
                            <i data-feather="user"></i><span class="sm-d-none">Mon compte</span>
                        </a>
                    </li>

                    <li class="nav-item">
                      <a class="nav-link text-warning" href="{{route('prestataires.logout')}}">
                          <i data-feather="power"></i>
                      </a>
                  </li>

                </ul>
                
              </div>
              <!-- <div class="col-sm-2 col-md-5 p-0">
                <div class="form-group mb-0 me-0"></div>
                <a class="btn btn-outline-primary m-1" href="projectcreate.html">
                  <i data-feather="user" style="height:18px;"></i>

                </a>
              </div> -->
            </div>
          </div>
        </div>

      </div>

      @yield('main-content')

      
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
      <script src="{{ asset('js/scrollbar/custom.js') }}"></script>
      <!-- Sidebar jquery-->
      <script src="{{ asset('js/config.js') }}"></script>
      <script src="{{ asset('js/sidebar-menu.js') }}"></script>
      <script src="{{ asset('js/editor/ckeditor/ckeditor.js') }}"></script>
      <script src="{{ asset('js/editor/ckeditor/adapters/jquery.js') }}"></script>
      <script src="{{ asset('js/dropzone/dropzone-script.js') }}"></script>
      <script src="{{ asset('js/select2/select2.full.min.js') }}"></script>
      <script src="{{ asset('js/select2/select2-custom.js') }}"></script>
      <!-- Template js-->
      <script src="{{ asset('js/script.js') }}"></script>
      <script src="{{ asset('js/theme-customizer/customizer.js') }}"></script>
      
      
      <script src="{{ asset('js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
      <script src="{{ asset('js/datatable/datatables/datatable.custom.js') }}"></script>
      <!-- login js-->
</body>

<!-- Mirrored from admin.pixelstrap.com/tivo/template/add-post.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Apr 2023 10:23:23 GMT -->

</html>



