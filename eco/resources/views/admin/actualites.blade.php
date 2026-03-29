@extends('baseAdmin')

@section('main-content')
    
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Actualités </h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">

                        <li class="ml-3"><button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModalCenter"><i
                                    class="fa-solid fa-circle-plus fs-5"></i> Ajouter une actualité</button>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->

    <div class="container-fluid">

        <div class="row">

            <div class="col-xxl-12 col-xl-12col-md-12 box-col-12 box-col-100">
                <div class="email-right-aside bookmark-tabcontent">
                    <div class="card email-body">
                        <div class="ps-0">
                            <div class="tab-content">
                                <div class="tab-pane fade active show" id="pills-created" role="tabpanel"
                                    aria-labelledby="pills-created-tab">
                                    <div class="card mb-0">
                                        <div class="card-header">
                                            <h5 class="mb-0">Liste des actualités</h5>
                                        </div>

                                        <div class="card-body p-0">
                                            <div class="taskadd">
                                                <div class="table-responsive theme-scrollbar">
                                                    <table class="table">
                                                        @foreach ($actualities as $actuality)
                                                            <tr>
                                                                <td>
                                                                    <h6 class="task_title_0 f-w-600">
                                                                        {{$actuality->titre}} </h6>
                                                                    <p class="project_name_0">{{$actuality->date}} </p>
                                                                </td>
                                                                <td>
                                                                    <p class="task_desc_0">{{$actuality->description}} .</p>
                                                                </td>
                                                                <td><a class="me-2" href="javascript:void(0)"><i
                                                                            data-feather="more-horizontal"></i></a>
                                                                </td>
                                                                <td> 
                                                    

                                                                 
                                                                    <form class="js_validated_statut" action="../api/actualities/delete/{{$actuality->id_actuality}}" method="post">
                                                                        @csrf
                                                                        @method('delete')
                    
                                                                        <button class ="btn btn-danger m-1" type="submit">
                                                                           Rétrirer
                                                                        </button>
                    
                                                                    </form>
                                                    </td>
                                                            </tr>
                                                        @endforeach
                                                       
                                                       
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Container-fluid Ends-->
    <script src="{{asset('js/https/https.js')}}"></script>
</div>
@endsection