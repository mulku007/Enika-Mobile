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
                                                aria-controls="top-contact" aria-selected="false"></a></li>

                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>


                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h4>Demande d'integration</h4>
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
                                                            style="width: 204.828px;">Nom et prenom</th>
                                                        <th scope="col" class="sorting" tabindex="0"
                                                            aria-controls="basic-1" rowspan="1" colspan="1"
                                                            aria-label="Size: activate to sort column ascending"
                                                            style="width: 79.6719px;">Numero</th>
                                                            <th scope="col" class="sorting" tabindex="0"
                                                            aria-controls="basic-1" rowspan="1" colspan="1"
                                                            aria-label="Size: activate to sort column ascending"
                                                            style="width: 79.6719px;">Message</th>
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

                                                    @foreach ($memberswaiting as $waiting)
                                                        <tr role="row" class="odd">
                                                            <td>
                                                                <div class="product-name">{{$waiting->noms}}</div>
                                                            </td>
                                                            <td>{{$waiting->phone_number}}</td>
                                                            <td>{{$waiting->message}}</td>

                                                            <td>{{$waiting->created_at}}</td>

                                                            <td><a href="{{ route('prestataires.validemember', $waiting->id_adhesion) }}"
                                                                class="badge badge-primary rounded-pill">accepter</a>
                                                             

                                                                        <a href="{{ route('prestataires.deniedmember', $waiting->id_adhesion) }}"
                                                                    class="badge badge-secondary rounded-pill">Décliner</a>
                                                                    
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


                <!-- Container-fluid starts-->

                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h4>Les membres du groupe</h4>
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
                                                            style="width: 204.828px;">Nom et prenom</th>
                                                        <th scope="col" class="sorting" tabindex="0"
                                                            aria-controls="basic-1" rowspan="1" colspan="1"
                                                            aria-label="Size: activate to sort column ascending"
                                                            style="width: 79.6719px;">Numero</th>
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


                                                    @foreach ($members as $member)
                                                        <tr role="row" class="odd">
                                                            <td>
                                                                <div class="product-name">{{$member->noms}}</div>
                                                            </td>
                                                            <td>{{$member->phone_number}}</td>

                                                            <td>{{$member->created_at}}</td>

                                                            <td> <a href=""
                                                                class="badge badge-light-secondary rounded-pill"><i
                                                                    data-feather="minus"></i></a></td>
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