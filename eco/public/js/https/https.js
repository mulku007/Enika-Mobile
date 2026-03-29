

function envoyerFormulaireAPI(formulaire, msg = '#msg') {
  $(formulaire).on('submit', function(event) {
      event.preventDefault(); // Empêche le comportement par défaut du formulaire

      var formData = new FormData(this);

      // Stocker l'ancienne valeur du bouton de soumission
      var submitBtn = $(this).find('[type="submit"]');
      var submitBtnValue = submitBtn.html();

      // Afficher le loader
      submitBtn.html('<div class="loader-box"><div class="loader-2"></div></div>');

      // Désactiver le bouton de soumission
      submitBtn.prop('disabled', true);

      function onSuccess(response) {
          console.log('Réponse réussie :', response);
          // Rétablir la valeur du bouton de soumission et cacher le loader
          submitBtn.html(submitBtnValue);
          submitBtn.prop('disabled', false);

          // Vérifier si la clé "success" est true dans la réponse de l'API
          if (response.success) {
              var successMessage = response.message;
              var successDiv = $('<div class="alert alert-success dark" role="alert"></div>');
              successDiv.append(successMessage);

              $(msg).html(successDiv); // Afficher le message de succès dans la div avec l'id 'msg'

              if (response.hasOwnProperty('redirect') && response.redirect) {
                // Rediriger vers la valeur de la clé "redirect"
                window.location.href = response.redirect;
              }
          }
      }

      function onError(xhr, status, error) {
          // Rétablir la valeur du bouton de soumission et cacher le loader
          submitBtn.html(submitBtnValue);
          submitBtn.prop('disabled', false);

          try {
              var response = JSON.parse(xhr.responseText);
              if (response || response.errors ) {
                  var errorMessage = response.message;
                  var errorDiv = $('<div class="alert alert-danger dark" role="alert"></div>');
                  errorDiv.append(errorMessage);

                  $(msg).html(errorDiv); // Afficher le message d'erreur dans la div avec l'id 'msg'
              } else {
                  console.error('Erreur lors de la requête :', error);
              }
          } catch (e) {
              console.error('Erreur lors de la requête :', error);
          }
      }

      var url = $(this).attr('action'); // Récupérer l'URL de l'attribut 'action' du formulaire

      $.ajax({
          url: url,
          method: 'POST',
          dataType: 'json',
          data: formData,
          processData: false, // Indiquer à jQuery de ne pas traiter les données (FormData s'en charge)
          contentType: false, // Indiquer à jQuery de ne pas définir le type de contenu (FormData s'en charge)
          success: function(response) {
              // Rétablir la valeur du bouton de soumission et cacher le loader
              submitBtn.html(submitBtnValue);
              submitBtn.prop('disabled', false);

              onSuccess(response);
          },
          error: function(xhr, status, error) {
              // Rétablir la valeur du bouton de soumission et cacher le loader
              submitBtn.html(submitBtnValue);
              submitBtn.prop('disabled', false);

              onError(xhr, status, error);
          }
      });
  });
}

envoyerFormulaireAPI('.js_add','#msg_log');
envoyerFormulaireAPI('.js_add_demandes')
envoyerFormulaireAPI('.js_add_actuality')
envoyerFormulaireAPI('.js_update_profile')
envoyerFormulaireAPI('.add_alerte')
envoyerFormulaireAPI('.js_login_admin')
envoyerFormulaireAPI('.js_add_admin')
envoyerFormulaireAPI('.js_add_admi')
envoyerFormulaireAPI('.js_log_prestataires')
envoyerFormulaireAPI('.js_addAdhesion')
envoyerFormulaireAPI('.js_add_groupes')
envoyerFormulaireAPI('.js_validated_alerte');
envoyerFormulaireAPI('.js_validated_statut','#msg_log');




