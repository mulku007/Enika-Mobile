@extends('baseSite')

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
                      <h3> <i data-feather="feather"></i> Les groupes(3) </h3>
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
                      <div class="col-sm-12 col-md-12 p-0">
                          <input type="text" class="form-control" placeholder="Chercher un groupe">
                      </div>

                  </div>
              </div>
          </div>


      </div>

      @foreach ($teams as $team)
      <div class="col-xxl-12 col-xl-12 box-col-12">
        <div class="card">

            <div class="job-search">
                <div class="card-body">
                    <div class="d-sm-flex align-items-start"><img class="img-40 img-fluid m-r-20"
                            src="https://c8.alamy.com/compfr/2bhn621/un-style-de-vie-ecologique-durable-illustration-vectorielle-2bhn621.jpg" alt="">
                        <div class="flex-grow-1">
                            <h6 class="f-w-600"><a href="javascript:void(0)">{{$team->nom}} de {{$team->localite}}</a></h6>
                            <p>Groupe - {{$team->taches}}  </p>
                            <ul class="rating">
                                <li><i class="fa fa-star font-warning"></i></li>
                                <li><i class="fa fa-star font-warning"></i></li>
                                <li><i class="fa fa-star font-warning"></i></li>
                                <li><i class="fa fa-star font-warning"></i></li>
                                <li><i class="fa fa-star font-warning"> </i></li>
                            </ul>
                            <a class="btn btn-outline-primary btn-sm job-apply-btn d-flex align-items-center"
                            href="{{ route('groupes.details', ['slug' => strtolower(str_replace(' ', '-', $team->nom)), 'id' => $team->id_groupe]) }}">
   
                                <i data-feather="edit-3" style="height: 18px !important;"></i>
                                intégrer</a>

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


<div class="btn-showcase">



    <div class="modal fade bd-example-modal-md" tabindex="-1" aria-labelledby="myLargeModalLabel2"
        style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabe2l">Se connecter </h4>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"
                        data-bs-original-title="" title=""></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="exampleFormControlInput1">NUMERO DE TELEPHONE</label>
                        <input class="form-control" id="exampleFormControlInput1" type="number"
                            placeholder="050107xxxx" data-bs-original-title="" title="">
                    </div>
                    <button class="btn btn-primary" type="button">SE CONNECTER</button>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection