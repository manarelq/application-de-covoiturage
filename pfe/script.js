function search() {
    // Récupérer la valeur de la barre de recherche
    const searchTerm = document.getElementById('searchInput').value;

    // Ajouter la recherche à l'historique
    addToHistory(searchTerm);

    // Réaliser la recherche et afficher les résultats (à adapter selon votre logique)
    const results = performSearch(searchTerm);
    displayResults(results);
  }

  function addToHistory(term) {
    // Récupérer l'historique existant depuis le localStorage
    let history = JSON.parse(localStorage.getItem('searchHistory')) || [];

    // Ajouter le nouveau terme à l'historique
    history.push(term);

    // Limiter la taille de l'historique à, par exemple, 10 éléments
    history = history.slice(-10);

    // Mettre à jour le localStorage avec le nouvel historique
    localStorage.setItem('searchHistory', JSON.stringify(history));

    // Mettre à jour l'affichage de l'historique
    displayHistory();
  }

  function displayHistory() {
    // Récupérer l'historique depuis le localStorage
    const history = JSON.parse(localStorage.getItem('searchHistory')) || [];

    // Afficher l'historique dans la liste HTML
    const historyList = document.getElementById('historyList');
    historyList.innerHTML = '';

    history.forEach(term => {
      const listItem = document.createElement('li');
      listItem.textContent = term;
      historyList.appendChild(listItem);
    });
  }

  function performSearch(term) {
    // Logique de recherche (à adapter selon les besoins de votre application)
    return ["Résultat 1", "Résultat 2", "Résultat 3"];
  }

  function displayResults(results) {
    // Afficher les résultats dans la page (à adapter selon votre logique)
    const resultsContainer = document.getElementById('results');
    resultsContainer.innerHTML = '';

    results.forEach(result => {
      const resultItem = document.createElement('div');
      resultItem.textContent = result;
      resultsContainer.appendChild(resultItem);
    });
  }

  // Au chargement de la page, afficher l'historique existant
  window.onload = displayHistory;