@extends('baseAdmin')


@section('main-content')
    
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Prestataires</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">

                        <li class="ml-3"><button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModalCenter"><i
                                    class="fa-solid fa-circle-plus fs-5"></i> Ajouter un
                                prestataire</button></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->

    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4>Liste des utlisateurs</h4>
                    </div>
                    <div class="card-body">
                        <div class="order-history table-responsive theme-scrollbar">
                            <div id="basic-1_wrapper" class="dataTables_wrapper no-footer">

                                <table class="table table-bordernone display dataTable no-footer"
                                    id="basic-1" role="grid" aria-describedby="basic-1_info">
                                    <thead>
                                        <tr role="row">
                                            <th scope="col" class="sorting" tabindex="0"
                                            aria-controls="basic-1" rowspan="1" colspan="1"
                                            aria-label="Prdouct name: activate to sort column ascending"
                                            style="width: 204.828px;">Identifiant</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Prdouct name: activate to sort column ascending"
                                                style="width: 204.828px;">Nom et prenom</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Size: activate to sort column ascending"
                                                style="width: 100.6719px;">Num. telephone</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Color: activate to sort column ascending"
                                                style="width: 122.797px;">Date d'inscription</th>

                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label=": activate to sort column ascending"
                                                style="width: 25.6562px;"><i class="fa fa-angle-down"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($moderateurs as $moderateur)
                                            <tr role="row" class="odd">
                                                <td>
                                                    <div class="product-name">#{{$moderateur->id }}</div>
                                                </td>
                                                <td>
                                                    <div class="product-name">{{$moderateur->noms }}</div>
                                                </td>
                                                <td>{{$moderateur->phone_number }}</td>

                                                <td>{{$moderateur->created_at }}</td>

                                                <td> 
                                                    

                                                    @if ($moderateur->statut == 'exclu')
                                                    <form class="js_validated_statut" action="../api/moderateur/changestate/{{$moderateur->id}}/active" method="post">
                                                        @csrf
                                                        @method('put')
                                                        <button class ="btn btn-primary m-1" type="submit">
                                                       Réintegrer
                                                    </button>
                                                    </form>
                                                        
                                                    </div>
                                                    @else
                                                    <form class="js_validated_statut" action="../api/moderateur/changestate/{{$moderateur->id}}/exclu" method="post">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container-fluid Ends-->

    
    <!-- modals content -->

    <div class="modal fade" id="exampleModalCenter" tabindex="-1" aria-labelledby="exampleModalCenter"
        style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-radius-25">
                <div class="modal-header">
                    <h5 class="modal-title fs-4">Ajouter un prestataire </h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"
                        data-bs-original-title="" title=""></button>
                </div>
                <div id="msg">

                </div>
                <div class="modal-body">

                    <div class="card-body">

                        <form class="js_add_groupes" action="../api/moderateur/create" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="name_gest">Nom et prenom</label>
                                    <input class="form-control" id="name_gest" name="noms" type="text"
                                        placeholder="Nom du groupe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                              
                            </div>

                           

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" >Numéro de téléphone</label>
                                    <input class="form-control" id="text" type="text" name="phone_number"
                                        placeholder="Identifiant du moderateur en charge du groupe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->

                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" >Groupe affilié</label>
                                    <input class="form-control" id="text" type="text" name="id_groupe"
                                        placeholder="Identifiant du groupe en charge a gerer" data-bs-original-title="" title="">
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
                                    id="saveGestionnaireBtn">créer le groupe</button>
                                <!-- <button class="btn btn-secondary" data-bs-original-title="" title="">Cancel</button> -->
                            </div>

                        </form>

                    </div>



                </div>

            </div>
        </div>
    </div>
    <script src="{{asset('js/https/https.js')}}"></script>

</div>
@endsection