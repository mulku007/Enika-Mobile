@extends('baseSite')

@section('main-content')

    

            <!-- Page Sidebar Ends-->
            <div class="page-body"
                style="margin-left: 0 !important; margin-top:0 !important;     min-height: calc(52vh - 15px);">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3><i data-feather="feather"></i> Demande de creation de groupe</h3>
                            </div>
                            <div class="col-sm-6">

                            </div>
                        </div>
                    </div>
                </div>


                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3>Questionnaire</h3>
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
                          <div id="msg"></div>
                          <div class="job-description">
                            <h6 class="mb-0">Détails personnels </h6>
                            <form class="form theme-form js_add_demandes" method="post" action="../api/demandes/create">
                              @csrf
                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput1">Nom et prénom : <span class="font-danger">*</span></label>
                                    <input class="form-control" id="exampleFormControlInput1" name="noms" type="text" placeholder="Votre nom complet">
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput3">Numero de telephone : <span class="font-danger">*</span></label>
                                    <input class="form-control" id="exampleFormControlInput3" name="phone_number" type="number" placeholder="Votre email">
                                  </div>
                                </div>
                              </div>
                            

                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput1">Localité demander  :<span class="font-danger">*</span></label>
                                    <input class="form-control" id="exampleFormControlInput1" name="localisation" type="text" placeholder="La localité du groupe">
                                    
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col">
                                  <div class="form-group">
                                    <label class="form-label" for="exampleFormControlInput1">Message : <span class="font-danger">*</span></label>
                                    <textarea class="form-control" id="exampleFormControlInput1" name="message" id="" cols="30" rows="4" placeholder="Votre nom complet"></textarea>
                                  </div>
                                </div>
                              </div>

                              
                              
                              <div class="card-footer">

                                <button class="btn btn-primary" type="submit" onclick="">Adhérer</button>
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