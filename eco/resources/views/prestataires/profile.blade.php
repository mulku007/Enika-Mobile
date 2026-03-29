@extends('baseprestataires')

@section('main-content')

    <div class="container-fluid dashboard-2">
        <div class="row">

            <div class="col-xl-3 col-lg-5 col-md-5 box-col-30 xl-30">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title mb-0">Mon Profile</h4>
                        <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row mb-2">
                                <div class="profile-title">
                                    <div class="d-lg-flex d-block align-items-center"><img class="me-3 rounded-circle" src="assets/images/user/user.png" alt="">
                                        <div class="flex-grow-1">
                                            <h3 class="mb-1 f-20 txt-primary text-capitalize"> <a href="#">{{$moderateur['noms']}}</a></h3>
                                            <p class="f-12 mb-0 text-secondary">Moderateur de groupe</p>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <ul>
                                            <li class="my-3">
                                                <span>Numéero de telephone : </span>
                                                <strong>{{$moderateur['phone_number']}}</strong>
                                            </li>
                                            <li class="my-3">
                                                <span>Identifiant : </span>
                                                <strong>{{$moderateur['id']}}</strong>
                                            </li>
                                         
                                            <li class="my-3">
                                                <span>Dernier mise à jour du profile : </span>
                                                <strong>{{$moderateur['updated_at']}}</strong>
                                            </li>
                                        </ul>

                                    </div>

                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>

            <div class="col-xl-9 col-lg-7 col-md-7 box-col-70 xl-70">

                <div class="card best-seller">

                    <div class="card-body">
                        <div id="msg">

                        </div>
                        <form class="js_update_profile" action="../api/moderateur/update" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="name_gest">Nom et prenom</label>
                                    <input class="form-control" id="name_gest" name="noms" type="text" value="{{$moderateur['noms']}}"
                                        placeholder="Nom du groupe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                              
                            </div>

                           

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" >Numéro de téléphone</label>
                                    <input class="form-control" id="text" type="text" name="phone_number" value="{{$moderateur['phone_number']}}"
                                        placeholder="Identifiant du moderateur en charge du groupe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->

                                </div>

                            </div>
                           
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="password">Mot de passe </label>
                                    <input class="form-control" id="password" name="old_password" type="password"
                                        placeholder="Mot de passe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>
                              
                            </div>
                            <label class="text-danger">Si vous ne souhaitez pas modifié le mot de passe laisser cette partie vide </label>

                            <div class="row">
                                
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="repeat">Répéter Mot de passe </label>
                                    <input class="form-control" id="repeat" name="password_confirmation" type="password"
                                        placeholder="Répéter Mot de passe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>
                            </div>
                           

                            <div class="checkbox p-0">
                                <input id="dafault-checkbox" type="checkbox" data-bs-original-title="" title="">
                                <!-- <label class="mb-0" for="dafault-checkbox">Remember my preference</label> -->
                            </div>

                            <div class="card-footer text-end">
                                <button class="btn btn-primary btn-block w-100" type="submit"
                                    id="saveGestionnaireBtn">Enregistrer</button>
                                <!-- <button class="btn btn-secondary" data-bs-original-title="" title="">Cancel</button> -->
                            </div>

                        </form>

                    </div>


                </div>

            </div>
        </div>
         <!-- footer start-->
         <footer class="footer bg-dark" style="margin-left: 0 !important;">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 p-0 footer-left">
                        <p class="mb-0 text-white">Copyright © 2023.Tous les droits sont réservés.</p>
                    </div>
                    <div class="col-md-6 p-0 footer-right">
                        <p class="mb-0">Artisanal et fabriqué avec <i class="fa fa-heart font-danger"></i></p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
 <script src="{{asset('js/https/https.js')}}"></script>
@endsection