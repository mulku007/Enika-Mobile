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
                                                    data-feather="command"></i>Statut : Prestataire</a></li>
                                        <li class="nav-item"><a class="nav-link" id="contact-top-tab"
                                                data-bs-toggle="tab" href="#top-contact" role="tab"
                                                aria-controls="top-contact" aria-selected="false"><i
                                                    data-feather="check-circle"></i>Taches(5)</a></li>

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
                                <h3>Ajouter une actualité</h3>
                            </div>
                            <div class="col-sm-6">

                            </div>
                        </div>
                    </div>
                </div>



                <div class="col-xxl-12 col-xl-12 box-col-12">
                    <div class="card">
                      <div class="job-search">
                        <div class="card-body pb-0">
                          
                          <div class="job-description">
                            <h6 class="mb-0">Détails personnels </h6>
                            <div id="msg"></div>
                            <form class="form theme-form js_add_actuality"  action="../api/actualities/create" method="post" enctype="multipart/form-data">
                              @csrf
                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput1">Titre :<span class="font-danger">*</span></label>
                                    <input class="form-control" id="exampleFormControlInput1" name="titre" type="text" placeholder="Votre nom complet">
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput3">Date :<span class="font-danger">*</span></label>
                                    <input class="form-control" id="exampleFormControlInput3" type="date"  name="date" >
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput3">Ajouter des images :<span class="font-danger">*</span></label>
                                    <input class="form-control"  type="file"  name="images"  accept=".jpg, .jpeg, .png">
                                  </div>
                                </div>
                              </div>

                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput3">Description:<span class="font-danger">*</span></label>
                                    <textarea class="form-control" id="exampleFormControlInput3"  placeholder="Votre message" name="description" id="" cols="10" rows="5"  ></textarea>
                                  </div>
                                </div>
                              </div>

                              
                              
                              <div class="card-footer">
                                <input class="form-control"  name="id_groupe" type="text" hidden  value="{{$id}}">

                                <button class="btn btn-primary" type="submit">Soumettre</button>
                              </div>
                            </form>
                           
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