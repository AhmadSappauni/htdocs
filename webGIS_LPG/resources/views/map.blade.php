<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SIG LPG Banjarmasin</title>

  {{-- Leaflet CSS --}}
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

  {{-- App CSS --}}
  <link rel="stylesheet" href="{{ asset('css/map.css') }}">
</head>
<body>
  <div id="map"></div>

  {{-- Sidebar kanan --}}
  <aside class="sidebar" id="sidebar">
    <header>Daftar Pangkalan <small id="countText">(0)</small></header>
    <div class="controls">
      <select id="filterKecamatan">
        <option value="">Filter Kecamatan: Semua</option>
      </select>
      <input type="text" id="searchBox" placeholder="Cari nama pangkalan...">
    </div>
    <ul id="listPangkalan"></ul>
  </aside>

  {{-- Leaflet JS & Turf --}}
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/@turf/turf@6.5.0/turf.min.js"></script>

  {{-- Konfigurasi URL asset untuk dipakai di map.js --}}
  <<script>
  window.MAP_CONFIG = {
    kecUrl: "{{ asset('geojson/banjarmasin_kecamatan.geojson') }}",
    pangkalanUrl: "{{ asset('geojson/pangkalan_lpg.geojson') }}",
    gasIconUrl: "{{ asset('img/LPG.webp') }}"
  };
</script>
<script src="{{ asset('js/map.js') }}?v=2"></script>

</body>
</html>
