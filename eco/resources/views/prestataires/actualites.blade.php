@extends('baseprestataires')


@section('main-content')


 <!-- Container-fluid starts-->

 <div class="container-fluid">

    <!-- Container-fluid Ends-->

    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3> <i data-feather="feather"></i> Liste de nos actualités </h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">

                        <li class="ml-3"><a class="btn btn-primary" href="{{url('prestataires/createactualites')}}"><i
                                    class="fa-solid fa-circle-plus fs-5"></i> Ajouter une actualité</a></li>
                    </ol>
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
                                        data-feather="command"></i>Nos actualités ({{$countactualities}})</a></li>
                            

                        </ul>
                    </div>
                  
                </div>
            </div>
        </div>


    </div>

        @foreach ($actualities as $lastActualitie )
                    
            <div class="col-xl-12 col-md-12">
                <div class="card">
                    <div class="blog-box blog-list row">
                        <div class="col-xl-3 col-sm-12">
                            <div class="blog-wrraper"><a href="blog-single.html"><img
                                        class="img-fluid sm-100-w p-0" src="{{ asset('storage/actualites/' . $lastActualitie->images) }}"
                                        alt=""></a></div>
                        </div>
                        <div class="col-xl-6 col-12">
                            <div class="blog-details">
                                <div class="blog-date"><span>{{ \Carbon\Carbon::parse($lastActualitie->created_at)->isoformat('DD') }}</span>  {{ \Carbon\Carbon::parse($lastActualitie->created_at)->isoformat('MMMM YYYY') }}</div><a
                                href="learning-detailed.html">

                                    <h6>{{$lastActualitie->titre}}</h6>
                                </a>
                                <div class="blog-bottom-content">
                                   
                                    <hr>
                                    <p class="mt-0">{{$lastActualitie->description}}</p>
                                    <ul class="blog-social mt-2">
                                        {{-- <li><a class="badge badge-primary" href="">modifier</a></li> --}}
                                        
                                        <li>
                                            <form class="js_validated_statut" action="../api/actualities/delete/{{$lastActualitie->id_actuality}}" method="post">
                                                @csrf
                                                @method('delete')
    
                                                <button class ="btn btn-danger m-1" type="submit">
                                                    suprimer
                                                </button>
    
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

</div>
    <script src="{{asset('js/https/https.js')}}"></script>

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


@endsection