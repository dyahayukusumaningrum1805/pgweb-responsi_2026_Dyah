<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM fasilitas_publik");
$markers = [];
while ($row = mysqli_fetch_assoc($query)) {
    $markers[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif - FaPub Kota Blitar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-search@3.0.9/dist/leaflet-search.min.css" />
    <style>
        :root {
            --bs-primary: #2563eb;
            --bs-primary-rgb: 37, 99, 235;
        }
        body {
            background-color: #f1f5f9;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
        }
        .navbar.bg-primary {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        #map { height: calc(100vh - 56px); width: 100%; }
        .legend-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(6px);
            padding: 12px 14px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.18);
            border: 1px solid #e2e8f0;
            font-size: 12px;
            line-height: 1.5;
            max-width: 220px;
            color: #1e293b;
        }
        .legend-title {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 4px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
        }
        .legend-box img {
            max-width: 100%;
            height: auto;
            display: block;
            margin-bottom: 6px;
        }
        .leaflet-control-layers {
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12) !important;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.15);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-geo-alt-fill"></i> FaPub Kota Blitar</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link active" href="peta.php">Peta Interaktif</a></li>
            <li class="nav-item"><a class="nav-link" href="data.php">Data Fasilitas</a></li>
        </ul>
    </div>
</nav>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js"></script>
<script src="https://unpkg.com/leaflet-search@3.0.9/dist/leaflet-search.min.js"></script>

<script>
    var map = L.map('map', {
        center: [-8.0983, 112.1681],
        zoom: 13,
        fullscreenControl: true
    });

    map.createPane('paneBatas');
    map.getPane('paneBatas').style.zIndex = 410;

    map.createPane('paneJalan');
    map.getPane('paneJalan').style.zIndex = 420;

    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri'
    });

    var wmsUrl = 'http://localhost:8080/geoserver/pgweb/wms';
    var layerBatasName = 'pgweb:kota blitar';
    var layerJalanName = 'pgweb:jalan';

    var wmsBatas = L.tileLayer.wms(wmsUrl, {
        layers: layerBatasName,
        format: 'image/png',
        transparent: true,
        pane: 'paneBatas',
        attribution: 'GeoServer'
    }).addTo(map);

    var wmsJalan = L.tileLayer.wms(wmsUrl, {
        layers: layerJalanName,
        format: 'image/png',
        transparent: true,
        pane: 'paneJalan',
        attribution: 'GeoServer'
    }).addTo(map);

    var dataFasilitas = <?php echo json_encode($markers); ?>;
    var markerLayer = L.layerGroup().addTo(map);

    dataFasilitas.forEach(function(item) {
        var marker = L.marker([item.latitude, item.longitude], { title: item.nama_fasilitas })
            .bindPopup(
                "<b>" + item.nama_fasilitas + "</b><br>" +
                "Kategori: " + item.kategori + "<br>" +
                "Kecamatan: " + item.kecamatan + "<br>" +
                "Alamat: " + item.alamat
            );
        markerLayer.addLayer(marker);
    });

    var searchControl = new L.Control.Search({
        layer: markerLayer,
        propertyName: 'title',
        initial: false,
        zoom: 16,
        textPlaceholder: 'Cari fasilitas...'
    });
    map.addControl(searchControl);

    var baseMaps = {
        "OpenStreetMap": osm,
        "Citra Satelit": satellite
    };

    var overlayMaps = {
        "Batas Kecamatan": wmsBatas,
        "Jaringan Jalan": wmsJalan,
        "Fasilitas Publik": markerLayer
    };

    L.control.layers(baseMaps, overlayMaps).addTo(map);

    var legend = L.control({ position: 'bottomleft' });
    legend.onAdd = function() {
        var div = L.DomUtil.create('div', 'legend-box');
        div.innerHTML =
            '<div class="legend-title">Legenda</div>' +
            '<div><b>Batas Kecamatan</b></div>' +
            '<img src="' + wmsUrl + '?REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=' + encodeURIComponent(layerBatasName) + '" alt="Legenda Batas Kecamatan">' +
            '<div><b>Jaringan Jalan</b></div>' +
            '<img src="' + wmsUrl + '?REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=' + encodeURIComponent(layerJalanName) + '" alt="Legenda Jaringan Jalan">' +
            '<div class="legend-item">' +
                '<img src="https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png" style="height:20px;margin:0;" alt="Marker">' +
                '<span>Fasilitas Publik</span>' +
            '</div>';
        return div;
    };
    legend.addTo(map);

    map.on('click', function(e) {
        if (!map.hasLayer(wmsBatas)) return;

        var size = map.getSize();
        var bounds = map.getBounds();
        var sw = bounds.getSouthWest();
        var ne = bounds.getNorthEast();

        var params = {
            request: 'GetFeatureInfo',
            service: 'WMS',
            srs: 'EPSG:4326',
            styles: '',
            transparent: true,
            version: '1.1.1',
            format: 'image/png',
            bbox: sw.lng + ',' + sw.lat + ',' + ne.lng + ',' + ne.lat,
            height: size.y,
            width: size.x,
            layers: layerBatasName,
            query_layers: layerBatasName,
            info_format: 'application/json',
            x: Math.round(e.containerPoint.x),
            y: Math.round(e.containerPoint.y)
        };

        var url = wmsUrl + L.Util.getParamString(params, wmsUrl, true);

        fetch(url)
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.features && data.features.length > 0) {
                    var props = data.features[0].properties;
                    var namaKec = props.WADMKC || props.NAMOBJ || props.kecamatan || props.KECAMATAN || 'Wilayah Kecamatan';
                    var html = '<b>' + namaKec + '</b><br><hr style="margin:4px 0;">';
                    for (var key in props) {
                        if (props[key] !== null && props[key] !== '') {
                            html += '<small><b>' + key + ':</b> ' + props[key] + '</small><br>';
                        }
                    }
                    L.popup()
                        .setLatLng(e.latlng)
                        .setContent('<div style="max-height:180px;overflow-y:auto;">' + html + '</div>')
                        .openOn(map);
                }
            })
            .catch(function(err) {
                console.log(err);
            });
    });
</script>

</body>
</html>