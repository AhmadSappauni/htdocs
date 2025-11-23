/* global L, turf */
(function () {
  const { kecUrl, pangkalanUrl, gasIconUrl } = window.MAP_CONFIG || {};

  // ====== MAP ======
  const map = L.map('map').setView([-3.3189, 114.5926], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  // Layer container
  const kecamatanLayer = L.geoJSON(null).addTo(map);   // untuk poligon (akan kita rebuild sesuai filter)
  const pangkalanLayer = L.layerGroup().addTo(map);    // untuk marker

  // Warna per kecamatan
  const kecColors = {
    "BANJARMASIN UTARA":  "#1f77b4",
    "BANJARMASIN TENGAH": "#ff7f0e",
    "BANJARMASIN SELATAN":"#2ca02c",
    "BANJARMASIN TIMUR":  "#d62728",
    "BANJARMASIN BARAT":  "#9467bd"
  };

  // UI
  const selKec   = document.getElementById('filterKecamatan');
  const searchEl = document.getElementById('searchBox');
  const listEl   = document.getElementById('listPangkalan');
  const countEl  = document.getElementById('countText');

  // Data
  let geoKecamatan=null, geoPangkalan=null, daftarKecamatan=[];

  // ====== Muat kecamatan ======
  fetch(kecUrl)
    .then(r => { if(!r.ok) throw new Error('Fetch kecamatan: '+r.status); return r.json(); })
    .then(data => {
      geoKecamatan = data;

      // Isi dropdown
      daftarKecamatan = [...new Set(data.features.map(f => f.properties.NAMOBJ))].sort();
      daftarKecamatan.forEach(n => {
        const o = document.createElement('option'); o.value = n; o.textContent = n;
        selKec.appendChild(o);
      });

      // Render awal: semua kecamatan
      renderKecamatan(null);

      // Lanjut muat pangkalan
      loadPangkalan();
    })
    .catch(console.error);

  // ====== Muat pangkalan ======
  function loadPangkalan(){
    fetch(pangkalanUrl)
      .then(r => { if(!r.ok) throw new Error('Fetch pangkalan: '+r.status); return r.json(); })
      .then(data => {
        geoPangkalan = data;
        render(); // semua
        selKec.addEventListener('change', render);
        searchEl.addEventListener('input', render);
      })
      .catch(console.error);
  }

  // ====== Render poligon sesuai filter ======
  function renderKecamatan(filterNama){
    kecamatanLayer.clearLayers();

    if (!geoKecamatan) return;

    // Tentukan fitur yang akan ditampilkan:
    const features = filterNama
      ? geoKecamatan.features.filter(f => f.properties.NAMOBJ === filterNama)
      : geoKecamatan.features;

    if (!features.length) return;

    const layer = L.geoJSON({ type:'FeatureCollection', features }, {
      style: f => ({
        color: '#333',
        weight: 1.5,
        fillColor: kecColors[f.properties.NAMOBJ] || '#cccccc',
        fillOpacity: 0.35
      }),
      onEachFeature: (f, l) => l.bindPopup(`<b>${f.properties.NAMOBJ}</b>`)
    }).addTo(kecamatanLayer);

    // Sesuaikan view ke poligon yang tampil
    map.fitBounds(layer.getBounds());
  }

  // ====== Render marker + daftar + panggil renderKecamatan ======
  function render(){
    const namaFilter = selKec.value || null;                 // '' → null (semua)
    const keyword = (searchEl.value || '').trim().toLowerCase();

    // 1) Update poligon sesuai filter (hanya satu atau semua)
    renderKecamatan(namaFilter);

    // 2) Tampilkan marker pangkalan
    pangkalanLayer.clearLayers();
    listEl.innerHTML = '';

    // Siapkan poligon untuk filter spasial titik (hanya jika ada filter)
    let polyKec = null;
    if (namaFilter && geoKecamatan) {
      polyKec = geoKecamatan.features.find(f => f.properties.NAMOBJ === namaFilter) || null;
    }

    // Ikon (opsional)
    const markerOpts = gasIconUrl ? {
      icon: L.icon({ iconUrl: gasIconUrl, iconSize:[28,28], iconAnchor:[14,28], popupAnchor:[0,-24] })
    } : {};

    let count = 0;
    if (geoPangkalan && Array.isArray(geoPangkalan.features)) {
      geoPangkalan.features.forEach(ft => {
        const [lng, lat] = ft.geometry.coordinates;
        const nama = (ft.properties?.nama || 'Pangkalan LPG') + '';

        // Filter kata kunci
        if (keyword && !nama.toLowerCase().includes(keyword)) return;

        // Filter spasial (kalau ada pilihan kecamatan)
        if (polyKec && !turf.booleanPointInPolygon(turf.point([lng,lat]), polyKec)) return;

        L.marker([lat,lng], markerOpts)
          .bindPopup(`<b>${nama}</b>`)
          .addTo(pangkalanLayer);

        const li = document.createElement('li');
        li.textContent = nama;
        li.onclick = () => map.setView([lat,lng], 16);
        listEl.appendChild(li);

        count++;
      });
    }
    countEl.textContent = `(${count})`;
  }
})();
