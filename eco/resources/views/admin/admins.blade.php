@extends('baseAdmin')

@section('main-content')


<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Les gestionnaires<h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">

                        <li class="ml-3"><button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModalCenter"><i
                                    class="fa-solid fa-circle-plus fs-5"></i> Ajouter un
                                gestionnaire</button></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid dashboard-2">
        <div class="row">
            <div class="col-xl-12 col-md-12 box-col-100 xl-100">
                <div class="row">
                    <div class="card order-card">
                        <div class="card-header pb-0">
                            <div class="d-flex justify-content-between">

                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="table-responsive theme-scrollbar">
                                <table class="table table-bordernone">
                                    <thead>
                                        <tr>
                                            <th class="f-26">Gestionnaire</th>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Sexe</th>
                                            <th>Email</th>
                                            <th>Role gest</th>
                                            <th>Ations</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($admins as $admin )
                                            <tr>
                                                <td>
                                                    <div class="d-flex">
                                                        <div class="number-dot"><span class="f-w-700">#</span>
                                                        </div>
                                                        <div class="flex-grow-1"><span class="f-14 f-w-600">
                                                                {{$admin->id}}</span>
                                                        </div>
                                                </td>
                                                <td> {{$admin->nom}}</td>
                                                <td> {{$admin->prenom}}</td>
                                                <td><span>{{$admin->sexe}}</span>
                                                </td>
                                                <td><span>{{$admin->email}}</span>
                                                </td>
                                                <td><span>{{$admin->role}}</span></td>
                                                <td> 
                                                    

                                                    @if ($admin->statut == 'exclu')
                                                    <form class="js_validated_statut" action="../api/admins/changestate/{{$admin->id}}/active" method="post">
                                                        @csrf
                                                        @method('put')
                                                        <button class ="btn btn-primary m-1" type="submit">
                                                       Reintegrer
                                                    </button>
                                                    </form>
                                                        
                                                    </div>
                                                    @else
                                                    <form class="js_validated_statut" action="../api/admins/changestate/{{$admin->id}}/exclu" method="post">
                                                        @csrf
                                                        @method('put')
    
                                                        <button class ="btn btn-danger m-1" type="submit">
                                                           suspendre
                                                        </button>
    
                                                    </form>
    
                                                    @endif
                                    </td>
                                            </tr>
                                        @endforeach

                                       

                                    </tbody>
                                </table>
                            </div>
                            <div class="code-box-copy">
                                <button class="code-box-copy__btn btn-clipboard"
                                    data-clipboard-target="#total-sold"><i
                                        class="icofont icofont-copy-alt"></i></button>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>


    <!-- modals content -->

    <div class="modal fade" id="exampleModalCenter" tabindex="-1" aria-labelledby="exampleModalCenter"
        style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-radius-25">
                <div class="modal-header">
                    <h5 class="modal-title fs-4">Ajouter un gestionnaire </h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"
                        data-bs-original-title="" title=""></button>
                </div>
                <div id="msg">

                </div>
                <div class="modal-body">

                    <div class="card-body">

                        <form class="js_add_admin" action="../api/admins/create" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="name_gest">Nom</label>
                                    <input class="form-control" id="name_gest" name="nom" type="text"
                                        placeholder="Nom du gestionnaire" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="surname_gest">Prénom</label>
                                    <input class="form-control" id="surname_gest" name="prenom" type="text"
                                        placeholder="Prénom du gestionnaire" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Naissance">Date Naissance</label>
                                    <input class="form-control" id="Naissance" name="date_naiss" type="date"
                                        placeholder="" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Sexe">Sexe</label>
                                    <select class="form-select" id="Sexe" name="sexe" required="">
                                        <option selected="" disabled="" value="">choisir...</option>
                                        <option>Homme </option>
                                        <option>Femme </option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Localisation">Localisation</label>
                                    <input class="form-control" id="Localisation" name="localisation" type="text"
                                        placeholder="Lieu d'habitation" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Role">Role</label>
                                    <select class="form-select" id="Role" name="role" required="">
                                        <option selected="" disabled="" value="">choisir...</option>
                                        <option>Super Admin </option>
                                        <option>Moderateur </option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="Email">Email [Identifiant login]</label>
                                    <input class="form-control" id="Email" type="text" name="email"
                                        placeholder="Email [Identifiant login]" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->

                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="password">Mot de passe </label>
                                    <input class="form-control" id="password" name="password" type="password"
                                        placeholder="Mot de passe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>
                                <div class="col-md-6 mb-3">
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
                                    id="saveGestionnaireBtn">Sauvegarder</button>
                                <!-- <button class="btn btn-secondary" data-bs-original-title="" title="">Cancel</button> -->
                            </div>

                        </form>

                    </div>



                </div>

            </div>
        </div>
    </div>


<script src="{{asset('js/https/https.js')}}"></script>r

@endsection