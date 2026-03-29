<!DOCTYPE html>
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.com/tivo/template/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Apr 2023 10:21:34 GMT -->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="tivo admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Tivo admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{ asset('images/favicon/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('images/favicon/favicon.png') }}" type="image/x-icon">
    <title>Tivo - Premium Admin Template</title><link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/font-awesome.css') }}">
<!-- ico-font-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/icofont.css') }}">
<!-- Themify icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/themify.css') }}">
<!-- Flag icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/flag-icon.css') }}">
<!-- Feather icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/feather-icon.css') }}">
<!-- Bootstrap css-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/vendors/bootstrap.css') }}">
<!-- App css-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
<link id="color" rel="stylesheet" href="{{ asset('css/color-1.css') }}" media="screen">
<!-- Responsive css-->
<link rel="stylesheet" type="text/css" href="{{ asset('css/responsive.css') }}">
<link rel="stylesheet" href="{{asset('css/custom.css')}}">

  </head>
  <body>
    <!-- Loader starts-->
    <div class="loader-wrapper">
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"> </div>
      <div class="dot"></div>
    </div>
    <!-- Loader ends-->
    <!-- login page start-->
    <div class="container-fluid p-0">
      <div class="row m-0">
        <div class="col-12 p-0">    
          <div class="login-card">
            <div>
              <div><a class="logo" href="index.html"><img class="img-fluid for-light" src="{{ asset('images/logo/logo2.png') }}" alt="looginpage"></a></div>
              <div class="login-main"> 
                <form class="theme-form js_add_admi" action="../api/admins/login" method="post">
                  @csrf
                  <h4 class="text-center">Connectez-vous à un compte</h4>
                  <p class="text-center">Entrez votre e-mail et votre mot de passe pour vous connecter</p>
    <div id="msg">
    </div>
                  <div class="form-group">
                      <label class="col-form-label">Adresse e-mail</label>
                      <input class="form-control" type="email" required="" name="email" placeholder="Test@gmail.com">
                      @error('email')
                      <span class="text-danger">{{ $message }}</span>
                      @enderror
                  </div>
                  <div class="form-group">
                      <label class="col-form-label">Mot de passe</label>
                      <div class="form-input position-relative">
                          <input class="form-control" type="password" name="password" required="" placeholder="*********">
                          @error('password')
                          <span class="text-danger">{{ $message }}</span>
                          @enderror
                          <div class="show-hide"><span class="show"></span></div>
                      </div>
                  </div>
                  <div class="form-group mb-0">
                      {{-- <div class="checkbox p-0">
                          <input id="checkbox1" type="checkbox">
                          <label class="text-muted" for="checkbox1">Se souvenir du mot de passe</label>
                      </div> --}}
                      <div class="text-end mt-3">
                          <input class="form-control" type="hidden" name="_token" value="{{Session::token()}}">
                          <button class="btn btn-primary btn-block w-100" type="submit">S'identifier</button>
                      </div>
                  </div>
                  <div class="login-social-title">
                      <h6>Identifiant à usage personnel</h6>
                  </div>
              </form>
              
              </div>
            </div>
          </div>
        </div>
      </div>
<!-- latest jquery-->
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<!-- Bootstrap js-->
<script src="{{ asset('js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- feather icon js-->
<script src="{{ asset('js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- scrollbar js-->
<!-- Sidebar jquery-->
<script src="{{ asset('js/config.js') }}"></script>
<!-- Template js-->
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/https/https.js') }}"></script>

      <!-- login js-->
    </div>
  </body>

<!-- Mirrored from admin.pixelstrap.com/tivo/template/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Apr 2023 10:21:34 GMT -->
</html>