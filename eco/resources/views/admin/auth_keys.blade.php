@extends('baseAdmin')

@section('main-content')
    


        <div class="page-body">
            <div class="container-fluid">
        
            <div class="row ">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-xl-6 col-md-8">
                                    <div id="msg_log"></div>
                                    <div id="animation-box">
                                        <div class="card">
                                            <div class="animate-widget">
                                               
                                                <div class="text-center p-25">
                                                    <p class="text-muted mb-0 text-center">ce code est la clé de securité pour se connecter au dashbaord du ministère cette clé est necessaire pour demarrer un session pour le dashboard du ministere</p>
                                                </div>
                                                <div class="text-center">
                                                    <p class=" mb-0 text-center fw-bolder">Clé Actif</p>
                                                </div>
                                                <div class="row align-items-center m-3" style="background-color:rgba(233, 233, 233, 0.699); border-radius:15px;">
                                                    <div class="p-3 text-center col-10" style="background-color:rgba(233, 233, 233, 0.699); border-radius:15px;">{{ $lastAuthKey->key }}</div>
                                                    <div class="col-1">
                                                        <div></div>
                                                        <div class="d-flex">
                                                            <i data-feather="copy" class="f-14 border" ></i> 
                                                        </div>
                                                       
    
                                                    </div>
                                                </div>

                                                
                                                <br>
                                            </div>
                                        </div>
                                    </div>

                                    <form class="js_validated_statut theme-form text-center" action="../api/Keysecure/generateKey" method="post">
                                        @csrf
                                        @method('post')

                                        <button class="js-triggeraNimation btn btn-primary" type="submit">Regenérer la clé</button>

                                    </form>
                                </div>
                                <div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <script src="{{asset('js/https/https.js')}}"></script>

@endsection