@extends('baseSite')

@section('main-content')



            <!-- Page Sidebar Ends-->
            <div class="page-body"
                style="margin-left: 0 !important; margin-top:0 !important;     min-height: calc(52vh - 15px);">

                
                <div class="row">
                    <div class="col-xl-6 col-sm-12 box-col-6">
                        <div class="">
                          <div class="card-body">
                            <div class="d-flex faq-widgets">
                              <div class="flex-grow-1">
                                <h1 class="text-dark fw-bolder">L'application des lanceurs d'alertes environnementales
                                </h1>
                                <p class="mb-3 text-dark"> Rejoignez la communauté thelma : des citoyens, institutions,
                                    collectivités et entreprises engagés pour préserver nos territoires

                                </p>
                                <h3 class="text-dark fw-bolder">Rejoignez nous 
                                </h3><br>
                                <div><a href="/signaler" class="btn btn-primary">En signalant ligne</a></div>
                                <div><div class="text-start p-3 fw-bolder">OU</div></div>
                                <div><a href="/" class="btn btn-primary">Télecharger maintenant</a></div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-6 col-sm-12 box-col-6">
                        <div class="">
                          <div class="card-body">
                            <div class="d-flex faq-widgets">
                                <img height="450" class="barner-sm" src="https://thelma.app/assets/svg/Home/thelma_hero.png" alt="" srcset="">
                            </div>
                          </div>
                        </div>
                      </div>
                     
                </div>
               
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-12">
                                <h3 class="text-center mb-3">S’informer, alerter, s’engager</h3>
                               <div class="d-flex justify-content-center">
                                <div class="text-center h6 w-50">Participez à la préservation des espaces partagés
                                    non seulement dans les espaces naturels
                                    mais aussi dans les villes ambassadrices thelma.
                                </div>
                               </div>
                            </div>
                           
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-4 box-col-4">
                        <div class="card bg-primary height-equal">
                          <div class="card-body">
                            <div class="d-flex faq-widgets">
                              <div class="flex-grow-1">
                                <h4>Participez</h4>
                                <p class="mb-3"> les anomalies constatées dans les espaces partagés: ​dépôts sauvages, dégradations…</p>
                                <a href="/groupes" class="btn btn-warning">Participez maintenant</a>
                              </div><i data-feather="file-text"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-4 box-col-4">
                        <div class="card bg-primary height-equal">
                          <div class="card-body">
                            <div class="d-flex faq-widgets">
                              <div class="flex-grow-1">
                                <h4>Signalez</h4>
                                <p class="mb-3"> les anomalies constatées dans les espaces partagés: ​dépôts sauvages, dégradations…</p>
                                <a href="/signaler" class="btn btn-success">Signalez maintenant</a>

                              </div><i data-feather="file-text"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-4 box-col-4">
                        <div class="card bg-primary height-equal">
                          <div class="card-body">
                            <div class="d-flex faq-widgets">
                              <div class="flex-grow-1">
                                <h4>Rejoignez</h4>
                                <p class="mb-3">une communauté internationale d’acteurs des territoires a travers des groupe </p>
                                <a href="/groupes/demandes" class="btn btn-info">Rejoindre maintenant</a>

                              </div>
                              <i data-feather="file-text"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                </div>

                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-12">
                                <h3 class="text-center mb-3">Ce que je peux signaler pour préserver les espaces naturels</h3>
                               <div class="d-flex justify-content-center">
                                <div class="text-center h6 w-50">Participez à la préservation des espaces partagés
                                    non seulement dans les espaces naturels
                                    mais aussi dans les villes ambassadrices thelma.
                                </div>
                               </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 faq-articles">
                    <div class="header-faq">
                    </div>
                    <div class="row">
                      <div class="col-xl-4 col-md-6">
                        <div class="row">
                          <div class="col-sm-12">
                            <div class="card">
                              <div class="card-body">
                                <div class="d-flex"><i class="m-r-30" data-feather="file-text"></i>

                                  <div class="flex-grow-1">
                                    <h6 class="f-w-600">Sigalez les Ordures</h6>
                                    <p>Un dépôt sauvage d'Ordures en pleine nature ou l'air libre  ? Grâce à un module de signalement simple, vous
                                          êtes géolocalisé et pouvez ajouter un commentaire ainsi qu’une ou plusieurs photos.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-4 col-md-6">
                        <div class="row">
                          <div class="col-sm-12">
                            <div class="card">
                              <div class="card-body">
                                <div class="d-flex"><i class="m-r-30" data-feather="file-text"></i>
                                  <div class="flex-grow-1">
                                    <h6 class="f-w-600"> Signalez les eaux des Regards  </h6>
                                    <p> Une fuite d'eaux usée provenant d'un regard  ? Grâce à un module de signalement simple, vous
                                        êtes géolocalisé et pouvez ajouter un commentaire ainsi qu’une ou plusieurs photos. </p>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-4">
                        <div class="row">
                          <div class="col-xl-12 col-md-6">
                            <div class="card">
                              <div class="card-body">
                                <div class="d-flex"><i class="m-r-30" data-feather="file-text"></i>

                                  <div class="flex-grow-1">
                                    <h6 class="f-w-600"> Signalez Caniveaux bouchés</h6>
                                    <p>Une fuite d'eaux usée provenant d'un caniveau  ? Grâce à un module de signalement simple, vous
                                        êtes géolocalisé et pouvez ajouter un commentaire ainsi qu’une ou plusieurs photos.</p>

                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>


                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-sm-12">
                                    <h3 class="text-center mb-3">Le comité éthique et scientifique</h3>
                              
                                </div>
                            
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-xl-12 col-md-12">
                        <div class="row">
                          <div class="col-sm-12 ">
                            <div class="card bg-warning">
                              <div class="card-body">
                                <div class="d-flex">

                                  <div class="flex-grow-1">
                                    <h3 class="f-w-600">Eco est une solution du groupe Afriklabtech</h3>
                                    <p>Un dépôt sauvage d'Ordures en pleine nature ou l'air libre  ? Grâce à un module de signalement simple, vous
                                          êtes géolocalisé et pouvez ajouter un commentaire ainsi qu’une ou plusieurs photos.</p>
                                          <i class="m-r-30" data-feather="linkedin"></i><i class="m-r-30" data-feather="facebook"></i><i class="m-r-30" data-feather="youtube"></i>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>


                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row">
                                <div class="col-sm-12">
                                    <h3 class="text-center mb-3">Foire Aux Questions</h3>
                               
                                </div>
                            
                            </div>
                        </div>
                    </div>


                
               
                  <div class="card">
                    <div class="card-header p-2">
                      <h5 class="mb-0">
                        <button class="btn collapsed d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#collapseicon13" aria-expanded="false">
                            <i data-feather="help-circle" class="m-1"></i>JE NE PARVIENS PAS À CRÉER MON COMPTE ?
                        </button>
                      </h5>
                    </div>
                    <div class="collapse" id="collapseicon13" aria-labelledby="collapseicon13" data-parent="#accordionoc">
                      <div class="card-body">
                        <p class="mb-0">• Vérifiez que tous les champs obligatoires sont bien renseignés.​

                            • Vérifiez que votre adresse électronique soit valide et que votre mot de passe comporte bien 8 caractères.
                            Si le problème persiste, nous vous invitons à nous contacter: support@spallian.com</p>
                      </div>
                    </div>
                  </div>

                  <div class="card">
                    <div class="card-header p-2">
                      <h5 class="mb-0">
                        <button class="btn collapsed d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#collapseicon14" aria-expanded="false">
                            <i data-feather="help-circle" class="m-1"></i>JE NE SUIS PAS GÉOLOCALISÉ ?</button>
                      </h5>
                    </div>
                    <div class="collapse" id="collapseicon14" aria-labelledby="collapseicon14" data-parent="#accordionoc">
                      <div class="card-body">
                        <p class="mb-0">
                            • Vérifiez votre couverture réseau. <br>

                            • Vérifiez que la géolocalisation est bien activée sur votre téléphone. <br>

                            • Activez la géolocalisation sur l’application thelma, mettez-la en arrière puis relancez-la.​ <br>

                            • Si l’incident persiste, nous vous invitons à contacter notre service support technique: support@spallian.com <br>
                        </p>
                      </div>
                    </div>
                  </div>

                  
                  <div class="card">
                    <div class="card-header p-2">
                      <h5 class="mb-0">
                        <button class="btn collapsed d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#collapseicon15" aria-expanded="false">
                            <i data-feather="help-circle" class="m-1"></i>JE REPRESENTE UNE COLLECTIVITE ET JE VEUX INSTALLER THELMA SUR MON TERRITOIRE ?</button>
                      </h5>
                    </div>
                    <div class="collapse" id="collapseicon15" aria-labelledby="collapseicon15" data-parent="#accordionoc">
                      <div class="card-body">
                        <p class="mb-0">
                            • Retrouvez toutes les informations sur www.spallian.com/thelma pour connaitre les modalités et prendre rendez-vous avec nos équipes


                        </p>
                      </div>
                    </div>
                  </div>


                  
                  <div class="card">
                    <div class="card-header p-2">
                      <h5 class="mb-0">
                        <button class="btn collapsed d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#collapseicon16" aria-expanded="false">
                            <i data-feather="help-circle" class="m-1"></i>J’AI DES QUESTIONS A PROPOS DE MON SIGNALEMENT ?</button>
                      </h5>
                    </div>
                    <div class="collapse" id="collapseicon16" aria-labelledby="collapseicon16" data-parent="#accordionoc">
                      <div class="card-body">
                        <p class="mb-0">
                            • Rendez-vous dans le menu principal, dans l’onglet « Mon activité », vous y trouverez l’état d’avancement de vos signalements.


                        </p>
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

            <script src="{{asset('js/https/https.js')}}"></script>


@endsection