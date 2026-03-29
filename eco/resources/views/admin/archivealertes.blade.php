@extends('baseAdmin')

@section('main-content')
    
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Les alertes </h3>
                </div>
                {{-- <div class="col-sm-6">
                    <ol class="breadcrumb">

                        <li class="ml-3"><button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModalCenter"><i
                                    class="fa-solid fa-circle-plus fs-5"></i> Ajouter une alerte</button>
                        </li>
                    </ol>
                </div> --}}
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
                                            <h5 class="mb-0">Liste des alertes</h5>
                                        </div>

                                        <div class="card-body p-0">
                                            <div class="taskadd">
                                                <div class="table-responsive theme-scrollbar">
                                                    <table class="table">
                                                        @foreach ($alertes as $alerte )
                                                        @php        
                                                        $images = json_decode($alerte['files']);
                                                @endphp
                                                            <tr>
                                                                <td>
                                                                    <div >
                                                                        <img width="100" height="70" style="border-radius: 10px" src="{{ asset('storage/alertes/' . $images[0]) }}" alt="" srcset="">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <h6 class="task_title_0 f-w-600">
                                                                        {{$alerte->type_alerte }} </h6>
                                                                    <p class="project_name_0">à  <span class="task_desc_0" data-lat="{{ explode(',', $alerte->geo_pointer)[0] }}" data-lng="{{ explode(',', $alerte->geo_pointer)[1] }}"></span>
                                                                </p>
                                                                </td>
                                                                <td>
                                                                    {{-- <p class="task_desc_0" data-lat="{{ explode(',', $alerte->geo_pointer)[0] }}" data-lng="{{ explode(',', $alerte->geo_pointer)[1] }}"></p> --}}
      
                                                                 <p class="task_desc_1"><b>Message</b> : {{$alerte->message }} </p>
                                                                </td>
                                                                <td><a href="javascript:void(0)" class=" text-success">{{$alerte->statut }}</a></td>
                                                                <td>

                                                                @if ($alerte->statut  == 'valide')
                                                                  
                                                                    <form class="js_validated_statut" action="../api/alertes/changestate/{{$alerte->id_alertes}}/traitée" method="post">
                                                                        @csrf
                                                                        @method('put')
                    
                                                                        <button class ="btn btn-success m-1" type="submit">
                                                                           Marquer traité
                                                                        </button>
                    
                                                                    </form>
                                                                @endif
                                                            </td>  
                                                                
                                                                <td> <form class="js_validated_statut" action="../api/alertes/changestate/{{$alerte->id_alertes}}/en attente" method="post">
                                                                    @csrf
                                                                    @method('put')
                
                                                                    <button class ="btn btn-danger m-1" type="submit">
                                                                       Restaurer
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
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVOc6SRI6frO_UtZy2ZZHlbVONOXMV3Ww&libraries=places"></script>

    <script >
    // Fonction pour obtenir l'adresse à partir des coordonnées géographiques en utilisant l'API de Google Maps
    function reverseGeocode(latitude, longitude, callback) {
        const apiKey = 'AIzaSyBVOc6SRI6frO_UtZy2ZZHlbVONOXMV3Ww';
        const url = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.results.length > 0) {
                    const address = data.results[0].formatted_address;
                    callback(address);
                } else {
                    callback('Adresse non trouvée');
                }
            })
            .catch(error => {
                console.error('Erreur lors de la récupération de l\'adresse:', error);
                callback('Erreur lors de la récupération de l\'adresse');
            });
    }

    // Utilisation de la fonction reverseGeocode avec les éléments de localisation
    const locationElements = document.querySelectorAll(".task_desc_0");

    locationElements.forEach(element => {
        const latitude = parseFloat(element.getAttribute("data-lat"));
        const longitude = parseFloat(element.getAttribute("data-lng"));

        reverseGeocode(latitude, longitude, (address) => {
            element.innerHTML = address;
        });
    });

    </script>

    <script src="{{asset('js/https/https.js')}}"></script>

    <!-- Container-fluid Ends-->
</div>
@endsection