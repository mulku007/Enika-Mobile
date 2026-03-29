@extends('baseAdmin')


@section('main-content')


<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Demandes </h3>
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
                        <h4>Liste des demandes </h4>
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
                                                style="width: 204.828px;">Noms</th>

                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Prdouct name: activate to sort column ascending"
                                                style="width: 120.828px;">Numero de téléphone</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Size: activate to sort column ascending"
                                                style="width: 201.6719px;">Corps</th>
                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Color: activate to sort column ascending"
                                                style="width: 122.797px;">Date de creation</th>

                                           


                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach ($demandes as $demande )
                                            
                                        <tr role="row" class="odd">
                                            <td>
                                                <div class="product-name">#{{$demande->id_demande}}</div>
                                            </td>
                                            <td>
                                                <div class="product-name"> {{$demande->noms}}</div>
                                            </td>

                                            <td>
                                                <div class="product-name">+255 {{$demande->phone_number}}</div>
                                            </td>
                                            <td> {{$demande->message}}</td>

                                            <td>{{$demande->created_at}}</td>

                                           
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
</div>
    
@endsection