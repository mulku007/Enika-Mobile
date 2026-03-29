


@extends('baseSite')

@section('main-content')
    

      <!-- Page Sidebar Ends-->
      <div class="page-body"
        style="margin-left: 0 !important; margin-top:0 !important;     min-height: calc(52vh - 15px);">
        <div class="container-fluid">
          <div class="page-title">
            <div class="row">
              <div class="col-sm-6">
                <h3>Lancer une alertes</h3>
              </div>
              <div class="col-sm-6">

              </div>
            </div>
          </div>
        </div>

        <form class="add_alerte" action="api/alertes/create" method="post" enctype="multipart/form-data">
        @csrf
          
        <div id="msg"></div>

        <div class="col-xl-12 col-md-12 col-sm-12">
          <div class="row">
            <div class="col-sm-12">
              <div class="card">
                <div class="card-header pb-2">
                  <h5>Votre coordonée geogrphique actuel</h5>
                  <small> <b>NB : </b> Les coordonnées doivent correspondre à l'emplacement de ce que vous signalez.</small>
                  
                </div>
                <div class="px-3 pb-3">
                  <input type="text" class="form-control js-geoPointer" name="geo_pointer"  hidden>
                  <input type="text" class="form-control js_geo_pointer">

                </div>


              </div>
            </div>


          </div>
        </div>


          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">



              <div class="col-xl-4 col-md-4 col-sm-12">
                <div class="row">
                  <div class="col-sm-12">
                    <div class="card">
                      <div class="card-header pb-0">
                        <h5>Le type d'alerte</h5>
                      </div>
                      <div class="card-body p-xl-4">
                        <div class="avatar-showcase">
                          <div class="pepole-knows scroll-bar-wrap">
                            <ul class="horizontal-scroll scroll-demo ps-container d-inline ps-theme-default ps-active-x">
                              <li>
                                <div class="add-friend text-center">
                                  <img class="img-60 img-fluid rounded-circle" alt=""
                                    src="https://c8.alamy.com/compfr/2arcchf/illustration-vectorielle-plate-des-conteneurs-de-dechets-gestion-des-dechets-reduction-et-tri-des-dechets-poubelles-avec-panneaux-de-recyclage-isoles-sur-fond-blanc-poubelles-pleines-de-dessins-animes-poubelles-avec-ordures-2arcchf.jpg"><span
                                    class="d-block f-w-600">Ordures </span>
                                  <button class="btn btn-primary btn-xs action" data-target="Ordures" type="button">Selectionner</button>
                                </div>
                              </li>
    
                              <li>
                                <div class="add-friend text-center"><img class="img-60 img-fluid rounded-circle" alt=""
                                    src="https://cdn-icons-png.flaticon.com/512/580/580455.png"><span
                                    class="d-block f-w-600">Eaux des Regards</span>
                                  <button class="btn btn-primary btn-xs action" data-target="Eaux des Regards" type="button">Selectionner</button>
                                </div>
                              </li>
                              <li>
                                <div class="add-friend text-center"><img class="img-60 img-fluid rounded-circle" alt=""
                                    src="https://cdn-icons-png.flaticon.com/512/580/580455.png">
                                  <span class="d-block f-w-600">Caniveaux bouchés</span>
                                  <button class="btn btn-primary btn-xs action center" type="button" data-target="Caniveaux bouchés">Selectionner</button>
                                </div>
                              </li>
    
    
                              <li>
                                <div class="add-friend text-center"><img class="img-60 img-fluid rounded-circle" alt=""
                                    src="https://img1.freepng.fr/20180621/row/kisspng-logo-preventive-healthcare-sanitation-com-clip-ar-cleaning-sanitation-5b2c00806f9f34.7328432215296103684572.jpg">
                                  <span class="d-block f-w-600">Autres</span>
                                  <button class="btn btn-primary btn-xs action" data-target="Autres" type="button">Selectionner</button>
                                </div>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div>
                          <input type="text" id="type-alerte" class="form-control" name="type_alerte" hidden>
                        </div>
                      </div>
    
                    </div>
                  </div>
    
    
                </div>
              </div>



              <div class="col-sm-12 col-md-8">
                <div class="card">
                  <div class="card-header pb-0">
                    <h4>Images et Commentataires</h4>
                    
                  </div>
                  <div class="card-body add-post">

                    
                    <div class="row justify-content-center">
                      <style>
                        .video-container {
                          position: relative;
                          width: 80%;
                          height: 80%;
                        }

                        .video-container video {
                          width: 100%;
                          height: 100%;
                        }

                        .button-container {
                          position: absolute;
                          bottom: 10px;
                          left: 50%;
                          transform: translateX(-50%);
                          display: flex;
                          justify-content: space-between;
                          width: 200px;
                        }

                        .button-container .btn {
                          margin: 0 5px;
                        }
                      </style>

                      <div class="video-container hidden">
                        <video id="videoElement" style="border-radius: 20px; width:100% !important;" autoplay></video>
                        <div class="button-container">
                          <button class="btn btn-dark" style="  padding: 0.7rem 0.7rem .45rem .70rem !important;" type="button"
                            id="stop">
                            <i data-feather="camera-off"></i>
                          </button>

                          <button class="btn btn-primary" style="  padding: 0.7rem 0.7rem .45rem .70rem !important;" type="button"
                            id="photoButton">
                            <i data-feather="camera" style="height:18px;"></i>
                          </button>
                          <!-- <button class="btn btn-warning" style="  padding: 0.7rem 0.7rem .45rem .70rem !important;" type="button">
                            15:00
                          </button> -->
                          <!-- <button class="btn btn-dark" style="  padding: 0.7rem 0.7rem .45rem .70rem !important;" type="button"
                            id="recordButton">
                            <i data-feather="video" style="height:18px;"></i>
                          </button> -->
                        </div>
                      </div>

                      <div class="col-sm-12 col-md-12">
                        <div class="d-flex justify-content-center flex-wrap" id="files">
                        </div><br>

                        <div class="col-sm-12 col-md-12">
                          <div class="d-flex justify-content-center">


                            {{-- <button class="btn btn-primary d-flex align-items-center justify-content-center" type="button"
                              id="cameraButton"> <i data-feather="camera" style="height:18px;"></i> ajouter une
                              preuve</button> --}}

                              <label for="images" class="btn btn-primary d-flex align-items-center justify-content-center" > 
                                <i data-feather="camera" style="height:18px;"></i> ajouter des images
                              </label>

                              <input type="file" hidden  name="images[]" multiple  id="images" accept=".jpg, .jpeg, .png">
                            
                          </div>
                        </div>


                      </div>
                    </div>

                    <div class="row">
                      <div class="col">
                        <div class="form-group">
                          <label class="form-label" for="exampleFormControlInput3">Commentaires à propos de l'alerte : </label>
                          <textarea class="form-control" name="message" id="exampleFormControlInput3" placeholder="Votre commentaire (Facultatif mais utile pour plus de detail)" id="" cols="10" rows="4"  ></textarea>
                        </div>
                      </div>
                    </div>

                    
                    <div class="row justify-content-center">
  
                      <div class="col-sm-12 col-md-12">
                        <div class="d-flex justify-content-center flex-wrap" >
                        </div><br>

                        <div class="col-sm-12 col-md-12">
                          <div class="d-flex justify-content-center">
                            <input class="form-control" type="text" id="filesInput" name="files[]" multiple hidden />



                            @if (!$statut)
                          <button class="btn btn-primary d-flex align-items-center justify-content-center"
                                data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg" data-bs-original-title="" title=""
                                type="button" >
                            Soumettre l'alerte
                          </button>
                            @else
                          <button class="btn btn-primary d-flex align-items-center justify-content-center"  type="submit">
                              Soumettre l'alerte
                          </button>
                          @endif          


                          </div>
                        </div>


                      </div>
                    </div>
                    
                  </div>
                </div>
              </div>


            </div>
           
  
{{-- 

            <div class="container-fluid">
              <div class="page-title">
                <div class="row">
                  <div class="col-sm-6">
                    <h3>Alerte reçentes</h3>
                  </div>
                  <div class="col-sm-6">

                  </div>
                </div>
              </div>
            </div>
            <div class="col-xxl-12 col-xl-12 box-col-12">
              <div class="card">

                <div class="job-search">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-start"><img class="img-40 img-fluid m-r-20"
                        src="https://bitcoin.fr/wp-content/uploads/2017/07/alerte.png" alt="">
                      <div class="flex-grow-1">
                        <h6 class="f-w-600"><a href="javascript:void(0)">Ordure non ramassé depuis des jours</a></h6>
                        <p>Tivo - United States</p>
                        <ul class="rating">
                          <li><i class="fa fa-star font-warning"></i></li>
                          <li><i class="fa fa-star font-warning"></i></li>
                          <li><i class="fa fa-star font-warning"></i></li>
                          <li><i class="fa fa-star font-warning"></i></li>
                          <li><i class="fa fa-star font-warning"> </i></li>
                        </ul><a class="btn btn-outline-primary btn-sm job-apply-btn" href="#">En attente</a>
                      </div>
                    </div>



                  </div>
                </div>
              </div>

            </div> --}}
          </div>



          
          <!-- Container-fluid starts-->
        


       
        </form>


        <div class="col-sm-12">
          <div class="card">
            <div class="card-header pb-0">
              <h4>Comment crée un groupe</h4>
            </div>
            <div class="card-body">
              <div class="d-flex justify-content-center">
                <a class="btn btn-primary" href="groupes/demandes">Creer un groupe</a>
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
    </div>








      <style>
        .customizer-links {
          display: none !important;
        }

        .hidden {
          display: none;
        }

        .capture {
          width: 150px;
          height:130px;
          border-radius: 10px;
          margin: 2px;
        }

        .image-container {
          display: flex;
          align-items: center;
          margin-bottom: 10px;
        }



        .image-container button {
          padding: 5px 7px;
          border-radius: 10px;
          background-color: rgb(145, 142, 142);
          font-size: 7px;
          color: white;
          border: none;
          cursor: pointer;
          position: relative;
          top: 3px;
        }

        .delete-icon {
      cursor: pointer;
      font-size: 16px;
      color: red;
      margin-left: 5px;
    }
    
      </style>

      <script>

function showSelectedImages() {
      const input = document.getElementById('images');
      const filesContainer = document.getElementById('files');

      // Écouter les modifications de l'input
      input.addEventListener('change', () => {
        filesContainer.innerHTML = ''; // Effacer le contenu existant

        // Parcourir les fichiers sélectionnés
        Array.from(input.files).forEach((file, index) => {
          const reader = new FileReader();

          // Lorsque le fichier est chargé, ajouter une balise d'image dans le contenu
          reader.onload = () => {
            const img = document.createElement('img');
            img.src = reader.result;
            img.classList.add('capture'); // Vous pouvez ajouter des classes pour le style si nécessaire

            // Ajouter l'icône de suppression à chaque image
            const deleteIcon = document.createElement('span');
            deleteIcon.innerHTML = '&#10060;'; // You can change the icon here
            deleteIcon.classList.add('delete-icon');
            deleteIcon.addEventListener('click', () => {
              // Supprimer l'image sélectionnée lorsque l'icône de suppression est cliquée
              filesContainer.removeChild(imageContainer);
              // Supprimer le fichier de l'input
              const newFileList = Array.from(input.files).filter((_, i) => i !== index);
              input.files = new FileList(...newFileList);
            });

            // Ajouter l'image et l'icône de suppression dans le conteneur des fichiers
            const imageContainer = document.createElement('div');
            imageContainer.appendChild(img);
            imageContainer.appendChild(deleteIcon);
            filesContainer.appendChild(imageContainer);
          };

          // Lire le fichier en tant que URL de données
          reader.readAsDataURL(file);
        });
      });
    }

    // Appeler la fonction pour activer l'affichage des images sélectionnées
    showSelectedImages();



        // Vérifier si le navigateur prend en charge la géolocalisation
        if ('geolocation' in navigator) {
          // Demander la permission d'accéder à la position de l'utilisateur
          navigator.geolocation.getCurrentPosition(position => {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            document.querySelector('.js-geoPointer').value = latitude + ',' + longitude
            // Créer les attributs data-lat et data-lng avec les valeurs de latitude et longitude
            document.querySelector('.js_geo_pointer').setAttribute('data-lat', latitude);
            document.querySelector('.js_geo_pointer').setAttribute('data-lng', longitude);


             // Utilisation de la fonction reverseGeocode avec les éléments de localisation
              const locationElements = document.querySelectorAll(".js_geo_pointer");

            locationElements.forEach(element => {
                const latitude = parseFloat(element.getAttribute("data-lat"));
                const longitude = parseFloat(element.getAttribute("data-lng"));

                reverseGeocode(latitude, longitude, (address) => {
                    element.value = address;
                });
            });

            // console.log('Latitude :', latitude);
            // console.log('Longitude :', longitude);
          }, error => {
            console.error('Erreur de géolocalisation :', error.message);
          });
        } else {
          console.error('La géolocalisation n\'est pas prise en charge par votre navigateur');
        }





        // Sélectionner tous les boutons "Selectionner"
        const selectButtons = document.querySelectorAll('.action');

        // Parcourir chaque bouton
        selectButtons.forEach(button => {
          // Ajouter un gestionnaire d'événements au clic
          button.addEventListener('click', () => {
            // Désactiver tous les boutons "Selectionner"
            selectButtons.forEach(btn => {
              btn.innerHTML = "Selectionner";
            });

            
            // Récupérer la nouvelle valeur du champ "type-alerte"

            // Mettre à jour l'attribut data-target de l'élément sélectionné avec la nouvelle valeur
              const newvalue = button.dataset.target 
              document.getElementById('type-alerte').value = newvalue;

            // Activer le bouton actuellement cliqué et ajouter l'icône de coche
            button.innerHTML = '<i class="fas fa-check w-100"></i>';
          });
        });














        const cameraButton = document.getElementById('cameraButton');
        const videoElement = document.getElementById('videoElement');
        const photoButton = document.getElementById('photoButton');
        const recordButton = document.getElementById('recordButton');
        const stopButton = document.getElementById('stop');
        const videoContainer = document.querySelector('.video-container');
        const filesDiv = document.getElementById('files');



        let mediaStream;
        const takenPhotos = []; // Tableau pour stocker les images prises
        let photoCounter = 0; // Compteur pour renommer les images

        function updateFilesInput() {
  // Récupérer l'élément "input" par son ID
  const filesInput = document.getElementById('filesInput');

  // Convertir les noms des fichiers pris en une chaîne séparée par des virgules
  const filesString = takenPhotos.map(photo => photo.name).join(',');

  // Mettre à jour la valeur de l'attribut "value" de l'élément "input"
  filesInput.value = filesString;
}

        // Gérer le clic sur le bouton pour activer la caméra
        cameraButton.addEventListener('click', async () => {
          try {
            mediaStream = await navigator.mediaDevices.getUserMedia({ video: true });

            // Afficher le flux vidéo dans l'élément vidéo
            videoElement.srcObject = mediaStream;
            videoContainer.classList.remove('hidden'); // Afficher l'élément vidéo
          } catch (error) {
            console.error('Erreur lors de l\'accès à la caméra:', error);
          }
        });

        // Gérer le clic sur le bouton pour prendre une photo
        photoButton.addEventListener('click', () => {
          if (mediaStream && videoElement.srcObject) {
            const canvas = document.createElement('canvas');
            canvas.width = videoElement.videoWidth;
            canvas.height = videoElement.videoHeight;

            const context = canvas.getContext('2d');
            context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);

            // Récupérer l'image au format base64
            const photoDataUrl = canvas.toDataURL('image/png');

            // Générer un nom court pour l'image en utilisant la date avec la micro-seconde
            const photoName = `photo_${Date.now()}.png`;

            // Ajouter la photo à la liste des photos prises
            takenPhotos.push({ name: photoName, dataUrl: photoDataUrl });

            // Mettre à jour l'input "files" avec les noms de fichiers pris
            updateFilesInput();
            // Créer un conteneur pour l'image et le bouton Supprimer
            const imageContainer = document.createElement('div');
            imageContainer.classList.add('c');

            // Créer un élément image
            const imageElement = document.createElement('img');
            imageElement.src = photoDataUrl;
            imageElement.classList.add('capture');

            // Créer un bouton Supprimer avec une icône
            const deleteButton = document.createElement('button');
            deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i>';
            
            deleteButton.addEventListener('click', () => {
              filesDiv.removeChild(imageContainer);
            });

            // Ajouter l'image et le bouton Supprimer au conteneur
            imageContainer.appendChild(imageElement);
            imageContainer.appendChild(deleteButton);

            // Ajouter le conteneur à la div "files"
            filesDiv.appendChild(imageContainer);
          }
        });

        // Gérer le clic sur le bouton pour enregistrer une vidéo
        recordButton.addEventListener('click', () => {
          if (mediaStream && videoElement.srcObject) {
            const mediaRecorder = new MediaRecorder(mediaStream);
            const chunks = [];

            mediaRecorder.addEventListener('dataavailable', (event) => {
              chunks.push(event.data);
            });

            mediaRecorder.addEventListener('stop', () => {
              const videoBlob = new Blob(chunks, { type: 'video/webm' });

              // Créer un objet URL pour le blob vidéo
              const videoUrl = URL.createObjectURL(videoBlob);

              // Créer un conteneur pour la vidéo et le bouton Supprimer
              const videoContainer = document.createElement('div');
              videoContainer.classList.add('video-container');

              // Créer un élément vidéo
              const videoElement = document.createElement('video');
              videoElement.src = videoUrl;
              videoElement.classList.add('capture');
              videoElement.controls = true;

              // Créer un bouton Supprimer avec une icône
              const deleteButton = document.createElement('button');
              deleteButton.innerHTML = '<i class="fas fa-trash-alt"></i>';
              deleteButton.addEventListener('click', () => {
                filesDiv.removeChild(videoContainer);
              });

              // Ajouter la vidéo et le bouton Supprimer au conteneur
              videoContainer.appendChild(videoElement);
              videoContainer.appendChild(deleteButton);

              // Ajouter le conteneur à la div "files"
              filesDiv.appendChild(videoContainer);
            });

            // Démarrer l'enregistrement vidéo
            mediaRecorder.start();

            // Arrêter l'enregistrement après 5 secondes (vous pouvez ajuster cette durée selon vos besoins)
            setTimeout(() => {
              mediaRecorder.stop();
            }, 5000);
          }
        });

        // Gérer le clic sur le bouton pour arrêter la caméra
        stopButton.addEventListener('click', () => {
          if (mediaStream) {
            const tracks = mediaStream.getTracks();

            tracks.forEach((track) => {
              track.stop();
            });

            mediaStream = null;

            // Masquer la div qui affiche le flux de la caméra
            videoContainer.classList.add('hidden');
          }
        });


      </script>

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

 

  </script>
@endsection