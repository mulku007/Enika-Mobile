@extends('baseprestataires')


@section('main-content')



            <!-- Page Sidebar Ends-->
            <div class="page-body"
                style="margin-left: 0 !important; margin-top:0 !important;     min-height: calc(52vh - 15px);">
                

                <div class="container-fluid">

                    <!-- Container-fluid Ends-->

                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-sm-6">
                                    <h3> <i data-feather="feather"></i> Liste des alertes </h3>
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
                                                        data-feather="command"></i>Les alertes en attente ({{$countwaiting}})</a></li>
                                            
    
                                        </ul>
                                    </div>
                                  
                                </div>
                            </div>
                        </div>
    
    
                    </div>

                    @foreach ($lastAlertes as $lastAlerte )
                        
                        <div class="col-xxl-12 col-xl-12 box-col-12">
                            <div class="card">

                                <div class="job-search">
                                    <div class="card-body">
                                        <div class="d-sm-flex align-items-start"><img class="img-40 img-fluid m-r-20"
                                            src="https://bitcoin.fr/wp-content/uploads/2017/07/alerte.png" alt="">
                                        <div class="flex-grow-1">
                                            <h6 class="f-w-600"><a href="javascript:void(0)">{{$lastAlerte->type_alerte}}</a></h6>
                                        <p>Commentaires : {{$lastAlerte->message}}</p><br>
                                           
                                            <p>Date - {{ \Carbon\Carbon::parse($lastAlerte->created_at)->isoformat('DD MMMM YYYY') }}</p>
                                            <ul class="rating">
                                            <li>
                                                <p>{{ \Carbon\Carbon::parse($lastAlerte->created_at)->diffForHumans() }}</p>
                                                </li>
                                            </ul>

                                            <a class="btn btn-outline-primary btn-sm job-apply-btn" href="{{ route('prestataires.taches', ['slug' => Str::slug($lastAlerte->type_alerte), 'id' => $lastAlerte->id_alertes]) }}
                                                ">Detail</a>

                                        </div>

                                        
                                        </div>



                                    </div>
                                </div>
                            </div>

                        </div>

                    @endforeach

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