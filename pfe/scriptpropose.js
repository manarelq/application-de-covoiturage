

// scriptpropose.js

document.addEventListener('DOMContentLoaded', function () {
  // Sélectionnez le formulaire
  var searchForm = document.querySelector('.searchForm');

  // Ajoutez un gestionnaire d'événements pour le formulaire
  searchForm.addEventListener('submit', function (event) {
      event.preventDefault(); // Empêcher le comportement par défaut de soumission du formulaire

      // Récupérez la valeur du champ trajet
      var trajet = document.getElementById('trajet').value;

      // Exemple : Affichez une alerte avec le trajet saisi
      alert('Trajet saisi : ' + trajet);

      // Vous pouvez également effectuer d'autres actions ici, par exemple, envoyer des données au serveur, etc.
  });
});



