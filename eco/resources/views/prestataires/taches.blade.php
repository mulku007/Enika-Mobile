@extends('baseprestataires')


@section('main-content')




            <!-- Page Sidebar Ends-->
            <div class="page-body"
                style="margin-left: 0 !important; margin-top:0 !important;     min-height: calc(52vh - 15px);">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3><i data-feather="feather"></i> Dash prestataire</h3>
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
                                                    data-feather="command"></i>Statut : {{$alerte['statut']}}</</a></li>
                                        <li class="nav-item"><a class="nav-link" id="contact-top-tab"
                                                data-bs-toggle="tab" href="#top-contact" role="tab"
                                                aria-controls="top-contact" aria-selected="false"></a></li>

                                    </ul>
                                </div>
                                <div class="col-sm-6 col-md-6 p-0">
                                    <div class="form-group mb-0 me-0"></div>
                                    <form class="js_validated_alerte" action="../api/alertes/changestate/{{$alerte['id_alertes']}}" method="post">
                                        @csrf
                                        @method('put')
                                        @if ($alerte['statut'] == 'traitée' || $alerte['statut'] == 'valide')
                                        <div class="btn btn-outline-warning m-1" >
                                           Alerte {{$alerte['statut']}}
                                            
                                        </div>
                                        @else
                                        <button class="btn btn-outline-primary m-1" type="submit">
                                            Marquer traité
                                            <i data-feather="plus-circle"></i>
                                        </button>

                                           
                                        @endif
                                       
                                    </form>
                                </div>

                            </div>

                        </div>
                    </div>


                </div>
                <div id="msg"></div>


                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3>Taches et details</h3>
                            </div>
                            <div class="col-sm-6">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-12 col-xl-12 box-col-12">
                    <div class="card">
                      <div class="job-search">
                        <div class="card-body">
                          <div class="d-sm-flex align-items-start"><img class="img-40 img-fluid m-r-20"
                            src="https://bitcoin.fr/wp-content/uploads/2017/07/alerte.png" alt="">
                            <div class="flex-grow-1">
                              <h6 class="f-w-600"><a href="javascript:void(0)">{{$alerte['type_alerte']}} </a></h6>
                              <p>Date - {{ \Carbon\Carbon::parse($alerte['created_at'])->diffForHumans() }}</p>
                              
                              <a class="btn btn-primary btn-sm job-apply-btn"
                              href="https://www.google.com/maps?q={{ explode(',', $alerte['geo_pointer'])[0] }},{{ explode(',', $alerte['geo_pointer'])[1] }}"
                              target="_blank">
                              Position Géo.
                           </a>
                            </div>
                          </div>
                          <div class="job-description">
                            <h6>Commentaire :</h6>
                            <p> {{$alerte['message']}}</p>
                            </div>
                          <div class="job-description">
                            <h6>Les images de l'alerte </h6>
                            <div>Les de l'alerte ajouter par le lanceur d'allerte </div><br>
                            <ul>
                                @php        
                                        $images = json_decode($alerte['files']);
                                @endphp

                                <div class="row">
                                    @foreach ($images as $image)
                                        <div class="col-xl-4 col-6">
                                            <div class="blog-wrraper">
                                                <a href="https://laravel.pixelstrap.com/tivo/single-blog">
                                                    <img class="img-fluid sm-100-wp p-0" src="{{ asset('storage/alertes/' . $image) }}" alt="">
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                
                            </ul>
                          </div>
                          
                         
                          
                        </div>
                      </div>
                    </div>
                    
                    
                      
                      
                      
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

<script src="{{asset('js/https/https.js')}}"></script>
@endsection