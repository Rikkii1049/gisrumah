<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>GIS-RUMAH</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/leaflet-boundarycanvas@0.0.4/leaflet-boundarycanvas.min.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #6dd5ed 0%, #2193b0 100%);
      min-height: 100vh;
    }
    .navbar {
      box-shadow: 0 2px 8px rgba(33,147,176,0.15);
    }
    #map {
      border-radius: 20px;
      box-shadow: 0 4px 24px rgba(33,147,176,0.25);
      margin-top: 30px;
      margin-bottom: 30px;
    }
    .card-info {
      position: absolute;
      top: 90px;
      left: 40px;
      z-index: 1000;
      background: rgba(255,255,255,0.95);
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(33,147,176,0.15);
      padding: 20px 30px;
      min-width: 260px;
    }
    .search-bar {
      margin-bottom: 15px;
    }
    @media (max-width: 768px) {
      .card-info {
        left: 10px;
        top: 70px;
        padding: 12px 16px;
        min-width: 180px;
      }
      #map {
        border-radius: 10px;
      }
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
  <marquee class="navbar-brand fw-bold" behavior="scroll" direction="left" scrollamount="5"><i class="bi bi-geo-alt-fill"></i> SELAMAT DATANG DI SISTEM INFORMASI GEOGRAFIS REKOMENDASI RUMAH MAKAN HALAL SEKITAR UNIVERSITAS NEGERI MANADO</marquee>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
    <li class="nav-item">
      <a class="nav-link active" href="{{ route('home') }}">Home</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('login') }}">Login</a>
      
    </li>
    </ul>
  </div>
</nav>
<div class="container-fluid text-center p-3">
  <div id="map" style="height: 60vh; width: 90%; margin: 0 auto; border-radius: 15px;"></div>
  <button id="btnCariLokasi" class="btn btn-primary mt-3" type="button">
    <i class="bi bi-geo-alt"></i> Cari Lokasi Saya
  </button>
</div>

<div class="container-fluid">
  <div class="row">
    <div class="col">
      <div id="card-container"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

{{-- Map functions --}}
<script>
var map = L.map('map').setView([1.28, 124.88], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19
}).addTo(map);

let restosData = [];
let restoMarkers = [];
let userCircle = null;
let userMarker = null;

// Load mask region
fetch("geojson/regions.geojson")
    .then(res => res.json())
    .then(geo => {
        const regionLayer = L.geoJSON(geo, {
            style: { color: "red", weight: 2, fillOpacity: 0 }
        }).addTo(map);

        const regionBounds = regionLayer.getBounds();
        map.fitBounds(regionBounds);
        map.setMaxBounds(regionBounds);

        map.on('drag', () => map.panInsideBounds(regionBounds, { animate: false }));
        const minZoomForRegion = map.getBoundsZoom(regionBounds);
        map.setMinZoom(minZoomForRegion);
        map.on('zoomend', () => {
            if (map.getZoom() < minZoomForRegion) map.setZoom(minZoomForRegion);
        });
    })
    .catch(err => console.error(err));

fetch('/api/restos')
  .then(res => res.json())
  .then(restos => {
      restosData = restos;
  });

// Cari lokasi
document.getElementById('btnCariLokasi').addEventListener('click', function() {
    if (!map) return;
      // user location (hardcoded cuz no GPS on Laptops T_T)
      // 1.2804881392510756, 124.87807660504616
      // 1.266165950638341, 124.87582220186206
      userLat = 1.2804881392510756;
      userLon = 124.87807660504616;
      const radiusMeters = 500;

      // Original find location using GPS
      // navigator.geolocation.getCurrentPosition(
      //   (position) => {
      //       userLat = position.coords.latitude;
      //       userLon = position.coords.longitude;
      //       console.log("User location found:", userLat, userLon);

      //   },
      //   (error) => {
      //       switch(error.code) {
      //           case error.PERMISSION_DENIED:
      //               alert("User denied the request for Geolocation.");
      //               break;
      //           case error.POSITION_UNAVAILABLE:
      //               alert("Location information is unavailable.");
      //               break;
      //           case error.TIMEOUT:
      //               alert("The request to get user location timed out.");
      //               break;
      //           default:
      //               alert("An unknown error occurred while getting location.");
      //               break;
      //       }
      //   },
      //   {
      //       enableHighAccuracy: true, 
      //       timeout: 10000,          
      //       maximumAge: 0            
      //   }
      // );

    // Remove old circle/marker
    if (userCircle) map.removeLayer(userCircle);
    if (userMarker) map.removeLayer(userMarker);
    restoMarkers.forEach(m => map.removeLayer(m));
    restoMarkers = [];

    // Add user circle
    userCircle = L.circle([userLat, userLon], {
        radius: radiusMeters,
        color: '#007bff',
        fillColor: '#007bff',
        fillOpacity: 0.2
    }).addTo(map);

    // Add user marker
    userMarker = L.marker([userLat, userLon], { title: "Lokasi Anda" })
                  .addTo(map)
                  .bindPopup("<b>Kamu Disini!</b>")
                  .openPopup();

    map.fitBounds(userCircle.getBounds());

    // makers for each resto
    restosData.forEach(r => {
        const lat = parseFloat(r.latitude);
        const lon = parseFloat(r.longitude);
        if (!lat || !lon) return;

        const distance = map.distance([userLat, userLon], [lat, lon]);
        if (distance <= radiusMeters) {
            const popupContent = `
              <div style="width:220px; font-family: Arial, sans-serif;">
                <div style="width:100%; height:110px; overflow:hidden; border-radius:6px;">
                  <img src="images/${r.image_url}" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <h4 style="font-size:16px; margin:8px 0 4px;">${r.nama}</h4>
                <p style="font-size:13px; margin:0 0 8px; color:#555;">Buka: ${r.jam}</p>
                <p style="font-size:13px; margin:0 0 8px; color:#555;">Alamat: ${r.alamat}</p>
                <p style="font-size:13px; margin:0 0 8px; color:#555;">Halal: ${r.halal}</p>
                <div style="display:flex; gap:8px; margin-top:8px;">
                  <button class="btnRoute" style="flex:1; padding:6px; background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer; font-size:13px;">
                    Detail
                  </button>
                </div>
              </div>
            `;

            const marker = L.circleMarker([lat, lon], {
                radius: 4,
                color: "red",
                fillColor: "white",
                fillOpacity: 1
            }).addTo(map)
              .bindPopup(popupContent)
              .bindTooltip(r.nama, { permanent: true, direction: 'top', offset: [0, -6] });

            marker.on('popupopen', function(e) {
                const btn = e.popup._contentNode.querySelector('.btnRoute');
                if (btn) {
                    btn.addEventListener('click', () => {
                        showDetailCard(r);
                    });
                }
            });

            restoMarkers.push(marker);
        }
    });
});

// Resto details func
function showDetailCard(r) {
    const container = document.getElementById('card-container');
    if (!container) return;

    // Clear any existing card
    container.innerHTML = '';

    // Create the card HTML
    const cardHTML = `
    <div class="card" style="width: 100%;">
        <button type="button" class="btn-close" aria-label="Close" 
            style="position: absolute; top: 8px; right: 8px;" onclick="this.parentElement.remove()"></button>
        <div class="card-body">
            <h5 class="card-title">${r.nama}</h5>
            <p class="card-text" style="font-size: 14px; margin-bottom:4px;">Buka: ${r.jam}</p>
            <p class="card-text" style="font-size: 14px; margin-bottom:4px;">Alamat: ${r.alamat}</p>
            <p class="card-text" style="font-size: 14px; margin-bottom:4px;">No. Telepon: ${r.notelp}</p>
            <p class="card-text" style="font-size: 14px; margin-bottom:4px;">Sahur: ${r.sahur}</p>
            <p class="card-text" style="font-size: 14px; margin-bottom:4px;">Halal: ${r.halal}</p>
            <p class="card-text" style="font-size: 14px;">Deskripsi: ${r.description}</p>
            <p class="card-text" style="font-size: 16px;"><strong>Foto Lokasi</strong></p>
            <div class="row p-2">
              <div class="col gap-2">
                <img src="images/${r.image_url}" class="card-img-top" alt="${r.nama}" style="height: 500px; object-fit: contain;">
              </div>
            </div>
        </div>
    </div>
    `;
    // Append the card to the container
    container.insertAdjacentHTML('beforeend', cardHTML);
}
</script>
</body>
</html>