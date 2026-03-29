@extends('baseAdmin')


@section('main-content')


<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Groupes</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">

                        <li class="ml-3"><button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModalCenter"><i
                                    class="fa-solid fa-circle-plus fs-5"></i> Ajouter un
                                groupe</button></li>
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
                        <h4>Liste des groupes</h4>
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
                                                style="width: 120.828px;">Identifiant</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Prdouct name: activate to sort column ascending"
                                                style="width: 204.828px;">Nom groupe</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Prdouct name: activate to sort column ascending"
                                                style="width: 120.828px;">Taches du groupe</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Prdouct name: activate to sort column ascending"
                                                style="width: 204.828px;">Localisation</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Size: activate to sort column ascending"
                                                style="width: 122.6719px;">Moderateur</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Color: activate to sort column ascending"
                                                style="width: 122.797px;">Date de creation</th>

                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label=": activate to sort column ascending"
                                                style="width: 25.6562px;"><i class="fa fa-angle-down"></i>
                                            </th>


                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($teams as  $team)
                                            
                                        <tr role="row" class="odd">
                                            <td>
                                                <div class="product-name"># {{$team->id_groupe}}</div>
                                            </td>
                                            <td>
                                                <div class="product-name">{{$team->nom}}</div>
                                            </td>
                                            <td>
                                                <div class="product-name">{{$team->taches}}</div>
                                            </td>
                                            <td>
                                                <div class="product-name">{{$team->localite}}</div>
                                            </td>
                                            <td>{{$team->id_prestataire}}</td>

                                            <td>{{$team->created_at}}</td>

                                            <td> 
                                                    

                                                @if ($team->statut == 'exclu')
                                                <form class="js_validated_statut" action="../api/groupes/changestate/{{$team->id_groupe}}/active" method="post">
                                                    @csrf
                                                    @method('put')
                                                    <button class ="btn btn-primary m-1" type="submit">
                                                   Reintegrer
                                                </button>
                                                </form>
                                                    
                                                </div>
                                                @else
                                                <form class="js_validated_statut" action="../api/groupes/changestate/{{$team->id_groupe}}/exclu" method="post">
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
                    <h5 class="modal-title fs-4">Ajouter un groupe </h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"
                        data-bs-original-title="" title=""></button>
                </div>
                <div id="msg">

                </div>
                <div class="modal-body">

                    <div class="card-body">

                        <form class="js_add_groupes" action="../api/groupes/create" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" for="name_gest">Nom du groupe</label>
                                    <input class="form-control" id="name_gest" name="nom" type="text"
                                        placeholder="Nom du groupe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                              
                            </div>

                           

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Localisation">Localisation</label>
                                    <input class="form-control" id="Localisation" name="localite" type="text"
                                        placeholder="La situation geographique du groupe" data-bs-original-title="" title="">
                                    <!-- <small class="form-text text-muted" id="emailHelp">We'll never share your email with anyone else.</small> -->
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label pt-0" for="Role">Tache(s) du groupe</label>
                                    <select class="form-select" id="Role" name="taches" required="">
                                        <option selected="" disabled="" value="">choisir...</option>
                                        <option>Ordures</option>
                                        <option> Caniveaux bouchés </option>
                                        <option> Eaux des Regards </option>
                                        <option>Autres</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row" hidden>
                                <div class="col-md-12 mb-3">
                                    <label class="col-form-label pt-0" >Identifiant [Identifiant du moderateur en charge du groupe]</label>
                                    <input class="form-control" id="text" type="text" name="id_prestataire"
                                        placeholder="Identifiant du moderateur en charge du groupe" data-bs-original-title="" title="" value="009">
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