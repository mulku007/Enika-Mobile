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
    <div class="container-fluid dashboard-2">
      <div class="row">
        <div class="col-xl-12 col-md-12 box-col-100 xl-100">
          <div class="row">
            <div class="col-lg-4 col-md-6 box-col-4">
              <div class="card profit-card">
                <div class="card-header pb-0">
                  <div class="d-flex justify-content-between">
                    <div class="flex-grow-1">
                      <p class="square-after f-w-600 header-text-primary">Nombre de prestataires<i class="fa fa-circle">
                        </i></p>
                      <h4>{{$countprestataires}}</h4>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="d-flex">
                  
                  </div>
                  <div class="right-side icon-right-primary"><i class="fa fa-users"></i>
                    <div class="shap-block">
                      <div class="rounded-shap animate-bg-primary"><i></i><i></i></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 box-col-4">
              <div class="card visitor-card">
                <div class="card-header pb-0">
                  <div class="d-flex justify-content-between">
                    <div class="flex-grow-1">
                      <p class="square-after f-w-600 header-text-info">Nombre d'utilisateur<i class="fa fa-circle">
                        </i></p>
                      <h4>{{$countuser}}</h4>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="d-flex">
                   
                  </div>
                  <div class="right-side icon-right-info"><i class="fa fa-user"></i>
                    <div class="shap-block">
                      <div class="rounded-shap animate-bg-primary"><i></i><i></i></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-12 box-col-4">
              <div class="card sell-card">
                <div class="card-header pb-0">
                  <div class="d-flex justify-content-between">
                    <div class="flex-grow-1">
                      <p class="square-after f-w-600 header-text-success">Alerte en attente<i class="fa fa-circle">
                        </i></p>
                      <h4>{{$countwaiting}}</h4>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="d-flex">
                   
                  </div>
                  <div class="right-side icon-right-success"><i class="fa fa-shopping-basket"></i>
                    <div class="shap-block">
                      <div class="rounded-shap animate-bg-secondary"><i></i><i></i></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 box-col-12">
              <div class="card order-card">
                <div class="card-header pb-0">
                  <div class="d-flex justify-content-between">

                    <h3 class="mb-3">Dernières alerte</h3>
                  </div>
                </div>
                <div class="card-body pt-0">
                  <div class="table-responsive theme-scrollbar">
                    <table class="table table-bordernone">
                      <thead>
                        <tr>
                          <th class="f-26">Alerte Liste</th>
                          <th>Status</th>
                          <th>Type de demandes</th>
                          <th> Date</th>
                          <th> Localisation</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($lastAlertes as $lastAlerte )
                        <tr>
                          <td>
                            <div class="d-flex">
                              <div class="number-dot"><span class="f-w-700">#</span></div>
                              <div class="flex-grow-1"><span class="f-14 f-w-600">{{$lastAlerte->id_alertes}}</span></div>
                            </div>
                          </td>
                          <td> <span>{{$lastAlerte->statut}}</span></td>
                          <td>{{$lastAlerte->type_alerte}}</td>
                          <td>{{$lastAlerte->created_at}}</td>
                          <td>
                            <p class="project_name_0">à  <span class="task_desc_0" data-lat="{{ explode(',', $lastAlerte->geo_pointer)[0] }}" data-lng="{{ explode(',', $lastAlerte->geo_pointer)[1] }}"></span>

                          </td>
                        </tr>
                        @endforeach
                        

                      </tbody>
                    </table>
                  </div>
                  <div class="code-box-copy">
                    <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#total-sold"><i
                        class="icofont icofont-copy-alt"></i></button>

                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
    <!-- Container-fluid Ends-->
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

  
@endsection