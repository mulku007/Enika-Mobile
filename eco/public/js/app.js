
// API_KEY : AIzaSyBVOc6SRI6frO_UtZy2ZZHlbVONOXMV3Ww
let mapContent = document.getElementById('map');
// let typeEvents = ['eau usée', 'caniveau bouché', 'regard bouché'];

// Création de la carte Google Map 
class GoogleMap {
    constructor() {
        this.map = null;
        this.bounds = null;
        this.textMaker = null;
        this.markers = []; // Initialiser la variable this.markers en tant que tableau vide

    }

    /**
     * Charge la carte sur un élément
     * @param {HTMLElement} element : élément sur lequel la carte sera chargée
     * @returns 
     */
    async load(element) {
        return new Promise((resolve, reject) => {
            let script = document.createElement('script');
            script.src = 'https://maps.googleapis.com/maps/api/js?key=AIzaSyBVOc6SRI6frO_UtZy2ZZHlbVONOXMV3Ww&libraries=places';

            script.onload = () => {
                this.textMaker = class TextMarker extends google.maps.OverlayView {
                    constructor(pos, map, text,files) {
                        super();
                        this.pos = pos;
                        this.text = text;
                        this.files = files; // Stocker les fichiers dans une propriété de la classe
                        this.setMap(map);
                    }

                    onAdd() {
                        this.div = document.createElement('div');
                        this.div.classList.add('marker');
                        this.div.style.position = 'absolute';

                        switch (this.text) {

                            case 'Ordures':
                                this.div.style.backgroundColor = '#f81f58';
                                break;
                            case 'Caniveaux bouchés':
                                this.div.style.backgroundColor = '#5c61f2';
                                break;
                            case 'Eaux des Regards':
                                this.div.style.backgroundColor = '#eeb82f';
                                break;
                            default:
                                this.div.style.backgroundColor = '#4faad5';
                        }

                        this.getPanes().overlayImage.appendChild(this.div);

                        google.maps.event.addDomListener(this.div, 'click', () => {
                            this.reverseGeocode();
                        });
                    }



                    draw() {
                        let position = this.getProjection().fromLatLngToDivPixel(this.pos);
                        this.div.style.left = position.x + 'px';
                        this.div.style.top = position.y + 'px';
                    }

                    onRemove() {
                        this.div.parentNode.removeChild(this.div);
                    }

                    reverseGeocode() {
                        let geocoder = new google.maps.Geocoder();
                        geocoder.geocode({ location: this.pos }, (results, status) => {
                            if (status === 'OK') {
                                if (results[0]) {
                                    let address = results[0].formatted_address;
                                    this.showAddress(address, this.files); // Vous pouvez également passer les fichiers d'images si nécessaire
      
                                } else {
                                    this.showAddress('Adresse inconnue');
                                }
                            } else {
                                this.showAddress('Erreur de géocodage');
                            }
                        });
                    }

                    showAddress(address, files) {
                        let imageHTML = '';
                    
                        // Vérifier si des fichiers d'images sont disponibles
                        if (files && files.length > 0) {
                            // Convertir la chaîne JSON de fichiers en tableau
                            const images = JSON.parse(files);
                    
                            // Vérifier si l'image à l'indice 0 existe
                            if (images.length > 0) {
                                // Récupérer le nom de l'image à l'indice 0
                                const imageName = images[0];
                    
                                // Générer le HTML pour afficher l'image
                                imageHTML = `<img src="storage/alertes/${imageName}" style="width: 100px; height: 100px; margin-bottom: 10px; border-radius:10px;">`;
                            }
                        }
                    
                        let infoWindow = new google.maps.InfoWindow({
                            content: `
                                <div class="d-flex ">
                                    <div >
                                    ${imageHTML}</div>
                                    <div class="m-3">
                                    <h5>${this.text}</h5>
                                    <p>Adresse: ${address}</p>
                                    </div>
                                    
                                    

                                </div>
                            `
                        });
                        infoWindow.setPosition(this.pos);
                        infoWindow.open(this.map);
                    }
                    
                };

                this.map = new google.maps.Map(element, {
                    mapTypeId: 'terrain',
                });

                // , disableDefaultUI: true

                this.bounds = new google.maps.LatLngBounds();
                resolve(true);
            };

            script.onerror = () => reject();
            document.head.appendChild(script);
        });
    }


    countAlerteByType(alertesData, typeAlerte, target) {
        let count = 0;

        alertesData.forEach((alerte) => {
            if (alerte.type_alerte === typeAlerte) {
                count++;
            }
        });
        document.getElementById(target).innerHTML = count

        return count;
    }

    countByStatut(alertesData, statut, target) {
        let count = 0;

        alertesData.forEach((alerte) => {
            if (alerte.statut === statut) {
                count++;
            }
        });
        document.getElementById(target).innerHTML = count

        return count;
    }



    // Fonction pour récupérer les alertes depuis le serveur
    getAlertes() {
        return fetch('/api/alertes/fetch')
            .then(response => {
                if (!response.ok) {
                    throw new Error('La requête a échoué.');
                }
                return response.json();
            })
            .then(data => {
                // Ici, 'data' contient directement les alertes sans le champ 'success'
                // Vous pouvez traiter les données ici avant de les renvoyer

                return data['data'];
            })
            .catch(error => {
                console.error('Une erreur s\'est produite lors de la récupération des alertes :', error);
            });
    }


    // Fonction pour récupérer les alertes depuis le serveur
    getMastAlertes() {
        return fetch('/api/alertes/last')
            .then(response => {
                if (!response.ok) {
                    throw new Error('La requête a échoué.');
                }
                return response.json();
            })
            .then(data => {
                // Ici, 'data' contient directement les alertes sans le champ 'success'
                // Vous pouvez traiter les données ici avant de les renvoyer

                const lastAletsContent = document.getElementById('lastAlertes')

                data['data'].forEach((alerte) => {
                    lastAletsContent.innerHTML += `<div class="px-3">
                    <div class="d-flex justify-content-start align-items-center">
                        <div>
                            <i style="height: 20px;" data-feather="alert-octagon"></i>
                        </div>
                       <div class="px-1"></div>
                        <div>
                            
                            <div >${alerte.type_alerte}</div>
                            <small>F465+H9 Lagbora, Côte d'Ivoire</small>

                        </div>
                    </div>

                </div><br>`
                });

            })
            .catch(error => {
                console.error('Une erreur s\'est produite lors de la récupération des alertes :', error);
            });
    }

    clearMarkers() {
        if (this.markers) {
            this.markers.forEach((marker) => {
                marker.setMap(null);
            });
            this.markers = [];
        }
    }

    /**
     * Ajoute un marqueur sur la carte
     * @param {string} Lat : La latitude
     * @param {string} Lng : La longitude
     * @param {string} text : Le texte à afficher
     */
    addMarker(Lat, Lng, text,files) {
        let marker = new this.textMaker(
            new google.maps.LatLng(Lat, Lng),
            this.map,
            text,
            files
        );
        marker.setMap(this.map);
        this.bounds.extend(marker.pos);
        this.markers.push(marker); // Ajout du marqueur au tableau this.markers
    }

    fitBounds() {
        this.map.fitBounds(this.bounds);
    }
}

const initMap = async function () {
    let map = new GoogleMap();

    // let positions = map.generatePositions(100, 5.3388, 9.7366, -8.6069, -2.4949);

    const alertesData = await map.getAlertes();

    map.countAlerteByType(alertesData, 'Ordures', 'ordures');
    map.countAlerteByType(alertesData, 'Caniveaux bouchés', 'caniveau');
    map.countAlerteByType(alertesData, 'Eaux des Regards', 'regards');
    map.countAlerteByType(alertesData, 'Autres', 'autres');


    map.countByStatut(alertesData,'en attente','waiting')
    map.countByStatut(alertesData,'valide','ended')
    

    console.log(map.getMastAlertes())

    await map.load(mapContent);

    alertesData.forEach((alerte) => {
        const geo_pointer = alerte.geo_pointer.split(',');
        let latitude = parseFloat(geo_pointer[0]);
        let longitude = parseFloat(geo_pointer[1]);
        map.addMarker(latitude, longitude, alerte.type_alerte, alerte.files); 
    });
    setInterval(() => updateMarkers(map), 10000);
    map.fitBounds();

};


const updateMarkers = async function (map) {
    const alertesData = await map.getAlertes();

    // Supprimer tous les marqueurs actuels de la carte
    map.clearMarkers();

    map.countAlerteByType(alertesData, 'Ordures', 'ordures');
    map.countAlerteByType(alertesData, 'Caniveaux bouchés', 'caniveau');
    map.countAlerteByType(alertesData, 'Eaux des Regards', 'regards');
    map.countAlerteByType(alertesData, 'Autres', 'autres');

    map.countByStatut(alertesData,'en attente','waiting')
    map.countByStatut(alertesData,'valide','ended')

    // Ajouter les nouveaux marqueurs sans recharger la carte
    alertesData.forEach((alerte) => {
        if (alerte.statut !== 'traité') {
            const geo_pointer = alerte.geo_pointer.split(',');
            const latitude = parseFloat(geo_pointer[0]);
            const longitude = parseFloat(geo_pointer[1]);
            map.addMarker(latitude, longitude, alerte.type_alerte, alerte.files); // Passer les fichiers d'images à la méthode addMarker
       
        }
    });

    // Ne pas appeler map.fitBounds() ici pour éviter de réinitialiser le zoom à chaque mise à jour.
    // map.fitBounds();
};


if (mapContent != null) {
    initMap();
}
