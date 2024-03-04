// resultats-recherche.js

var latitude = 12.3456;
var longitude = 78.9101;
function initMap() {
    try {
        var map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: latitude, lng: longitude },
            zoom: 15
        });

        var marker = new google.maps.Marker({
            position: { lat: latitude, lng: longitude },
            map: map,
            title: 'Résultat de la recherche'
        });
    } catch (error) {
        console.error('Une erreur s\'est produite lors de l\'initialisation de la carte :', error);
    }
}


document.addEventListener('DOMContentLoaded', function () {
    initMap();
});

