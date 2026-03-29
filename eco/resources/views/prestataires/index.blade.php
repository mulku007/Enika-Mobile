@extends('baseprestataires')


@section('main-content')
    
            <!-- Page Sidebar Ends-->
            <div class="page-body"
                style="margin-left: 0 !important; margin-top:0 !important;     min-height: calc(52vh - 15px);">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3><i data-feather="feather"></i> Dash prestataire : {{$groupe->nom}}</h3>
                            </div>
                            <div class="col-sm-6">

                            </div>
                        </div>
                    </div>
                </div>



                <div class="row">

                    <div class="col-md-12 project-list">
                        <div class="card">
                            <div class="row">
                                <div class="col-sm-6 col-md-6 p-0">
                                    <ul class="nav nav-tabs border-tab" id="top-tab" role="tablist">
                                        <li class="nav-item"><a class="nav-link" id="contact-top-tab"
                                                data-bs-toggle="tab" href="#top-contact" role="tab"
                                                aria-controls="top-contact" aria-selected="false"><i
                                                    data-feather="command"></i>Statut : Prestataire</a></li>
                                        <li class="nav-item"><a class="nav-link" id="contact-top-tab"
                                                data-bs-toggle="tab" href="#top-contact" role="tab"
                                                aria-controls="top-contact" aria-selected="false"><i
                                                    data-feather="check-circle"></i>Taches({{$countTask}})</a></li>

                                    </ul>
                                </div>
                              
                            </div>
                        </div>
                    </div>


                </div>

                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3>Requettes et statistiques</h3>
                            </div>
                            <div class="col-sm-6">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12 col-md-12 box-col-100 xl-100">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h5>Les alertes en attentes</h5>
                                </div>
                                <div class="card-body p-xl-4">
                                    <div class="avatar-showcase">
                                        <div class="pepole-knows scroll-bar-wrap">
                                            <ul
                                                class="horizontal-scroll scroll-demo ps-container ps-theme-default ps-active-x">
                                                <li>
                                                    <div class="add-friend text-center">
                                                         <div class="d-flex">
                                                            <span class=" f-w-600">Ordures <span
                                                                    class="badge badge-primary ">{{$ordures}}</span></span>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="add-friend text-center">

                                                        <div class="d-flex">
                                                            <span class=" f-w-600">Eaux des Regards <span
                                                                    class="badge badge-primary ">{{$eaux_des_regards}}</span></span>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="add-friend text-center">
                                                        <div class="d-flex">
                                                            <span class=" f-w-600">Caniveaux bouchés <span
                                                                    class="badge badge-primary ">{{$caniveaux_bouches}}</span></span>
                                                        </div>

                                                    </div>
                                                </li>


                                                <li>
                                                    <div class="add-friend text-center">
                                                        <div class="d-flex">
                                                            <span class=" f-w-600">Autres <span
                                                                    class="badge badge-primary ">{{$autres}}</span></span>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>


                
                <div class="col-xl-12 col-md-12 box-col-100 xl-100">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h5>Mon equipes</h5>
                                </div>
                                <div class="card-body p-xl-4">
                                    <div class="avatar-showcase">
                                        <div class="pepole-knows scroll-bar-wrap">
                                            <ul
                                                class="horizontal-scroll scroll-demo ps-container ps-theme-default ps-active-x">
                                                <li>
                                                    <div class="add-friend text-center">
                                                         <div class="d-flex">
                                                            <span class=" f-w-600">Membres <span
                                                                    class="badge badge-primary ">{{$countGroupDetails['nombreMembres']}}</span></span>
                                                        </div>
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="add-friend text-center">

                                                        <div class="d-flex">
                                                            <span class=" f-w-600">Demande d'integration <span
                                                                    class="badge badge-primary ">{{$countGroupDetails['nombreAdhesionsEnAttente']}}</span></span>
                                                        </div>
                                                    </div>
                                                </li>
                                               
                                                <li>
                                                    <div class="add-friend text-center">
                                                        <div class="d-flex">
                                                            <span class=" f-w-600">Actualités <span
                                                                    class="badge badge-primary ">{{$countGroupDetails['nombreActualites']}}</span></span>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

                <!-- Container-fluid starts-->

                <div class="container-fluid">

                    <!-- Container-fluid Ends-->

                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-sm-8">
                                    <h3>Dernières activités</h3>
                                </div>
                                <div class="col-sm-4">
                                    <a class="float-end fw-bolder" href="{{route('prestataires.activites')}}"> Voir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-xxl-12 col-xl-12 box-col-12">
                        @foreach ($activities as $activity)
                            <div class="card">

                                <div class="job-search">
                                    <div class="card-body">

                                        <div class="d-sm-flex align-items-start"><img class="img-40 img-fluid m-r-20"
                                            src="https://bitcoin.fr/wp-content/uploads/2017/07/alerte.png" alt="">
                                            <div class="flex-grow-1">
                                                <h6 class="f-w-600"><a href="javascript:void(0)">{{$activity->type_alerte}} - statut : {{$activity->statut}}</a></h6>
                                                <p>Date - {{$activity->updated_at}}</p>
                                            
                                            </div>
                                        </div>



                                    </div>
                                </div>
                            </div>
                        @endforeach


                       

                    </div>
                </div>

                <!-- footer start-->
                <footer class="footer bg-dark" style="margin-left: 0 !important;">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6 p-0 footer-left">
                                <p class="mb-0">Copyright © 2023.Tous les droits sont réservés.</p>
                            </div>
                            <div class="col-md-6 p-0 footer-right">
                                <p class="mb-0">Artisanal et fabriqué avec <i class="fa fa-heart font-danger"></i></p>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
@endsection