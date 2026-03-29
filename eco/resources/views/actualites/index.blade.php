@extends('baseSite')

@section('main-content')
     <!-- Container-fluid starts-->

     <div class="container-fluid">

        <!-- Container-fluid Ends-->

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6">
                        <h3> <i data-feather="feather"></i> Les dernières réalisations</h3>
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
                            <input type="text" class="form-control" placeholder="Chercher un publication">
                        </div>
                      
                    </div>
                </div>
            </div>


        </div>
        @foreach ($lastActualities as $lastActualitie )
                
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
                                    <ul class="blog-social">
                                        <li>Par : @ {{$lastActualitie->groupe->nom}} de  {{$lastActualitie->groupe->localite}}</li>
                                    </ul>
                                    <hr>
                                    <p class="mt-0">{{$lastActualitie->description}}</p>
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
@endsection