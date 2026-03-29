@extends('baseAdmin')

@section('main-content')





    
<div class="page-body">
   
    <!-- Container-fluid starts-->

    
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
                                            <h3 class="mb-1 f-20 txt-primary text-capitalize"> <a href="#">{{$profile['nom']}} {{$profile['prenom']}}</a></h3>
                                            <p class="f-12 mb-0 text-secondary">Role : {{$profile['role']}}</p>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <ul>
                                            <li class="my-3">
                                                <span>Email : </span>
                                                <strong>{{$profile['email']}}</strong>
                                            </li>
                                            <li class="my-3">
                                                <span>Identifiant : </span>
                                                <strong>{{$profile['id']}}</strong>
                                            </li>
                                         
                                            <li class="my-3">
                                                <span>Dernier mise à jour du profile : </span>
                                                <strong>{{$profile['updated_at']}}</strong>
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
                        <form class="js_update_profile" action="../api/admins/update" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="name_gest">Nom</label>
                                    <input class="form-control" id="name_gest" name="nom" type="text" value="{{$profile['nom']}}"
                                        placeholder="Nom du gestionnaire" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="surname_gest">Prénom</label>
                                    <input class="form-control" id="surname_gest" name="prenom" type="text" value="{{$profile['prenom']}}"
                                        placeholder="Prénom du gestionnaire" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Naissance">Date Naissance</label>
                                    <input class="form-control" id="Naissance" name="date_naiss" type="date" value="{{$profile['date_naiss']}}"
                                        placeholder="" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Sexe">Sexe</label>
                                    <select class="form-select" id="Sexe" name="sexe" required="">
                                        <option selected="" disabled="" value="">choisir...</option>
                                        <option @if ($profile['sexe'] === 'Homme') selected @endif>Homme</option>
                                        <option @if ($profile['sexe'] === 'Femme') selected @endif>Femme</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="Localisation">Localisation</label>
                                    <input class="form-control" id="Localisation" name="localisation" type="text"
                                        placeholder="Lieu d'habitation" data-bs-original-title="" value="{{$profile['localisation']}}" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                               
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="Email">Email [Identifiant login]</label>
                                    <input class="form-control" id="Email" type="text" name="email" value="{{$profile['email']}}"
                                        placeholder="Email [Identifiant login]" data-bs-original-title="" title="">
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
         
    </div>




    <!-- Container-fluid Ends-->
</div>










 <script src="{{asset('js/https/https.js')}}"></script>
@endsection