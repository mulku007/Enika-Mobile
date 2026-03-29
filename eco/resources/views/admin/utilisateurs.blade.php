@extends('baseAdmin')


@section('main-content')
    



<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Espace admin</h3>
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
                    <div id="msg"></div>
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
                                                style="width: 79.6719px;">Statut</th>
                                                <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label="Size: activate to sort column ascending"
                                                style="width: 79.6719px;">Date d'inscription</th>

                                            <th scope="col" class="sorting" tabindex="0"
                                                aria-controls="basic-1" rowspan="1" colspan="1"
                                                aria-label=": activate to sort column ascending"
                                                style="width: 25.6562px;"><i class="fa fa-angle-down"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        
                                        @foreach ($users as $user)
                                            <tr role="row" class="odd">
                                                <td>
                                                    <div class="product-name">#{{ $user->id}}</div>
                                                </td>
                                                <td>
                                                    <div class="product-name">{{ $user->phone_number}}</div>
                                                </td>
                                                <td>{{ $user->statut}}</td>
                                                <td>{{ $user->created_at}}</td>


                                                <td> 
                                                    

                                                                @if ($user['statut'] == 'exclu')
                                                                <form class="js_validated_alerte" action="../api/alertLauncher/changestate/{{$user->id}}/active" method="post">
                                                                    @csrf
                                                                    @method('put')
                                                                    <button class ="btn btn-primary m-1" type="submit">
                                                                   Reintegrer
                                                                </button>
                                                                </form>
                                                                    
                                                                </div>
                                                                @else
                                                                <form class="js_validated_alerte" action="../api/alertLauncher/changestate/{{$user->id}}/exclu" method="post">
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
</div>

<script src="{{asset('js/https/https.js')}}"></script>

@endsection