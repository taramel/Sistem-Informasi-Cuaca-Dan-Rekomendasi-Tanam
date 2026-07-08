/*
 * SICUAT - Weather Intelligence Map
 * -------------------------------------------------------------------
 * Mengelola peta Leaflet dengan marker cuaca dinamis (SVG kustom per
 * kondisi langit), clustering, popup premium berisi data cuaca dan
 * rekomendasi tanam, filter wilayah/komoditas, serta dua mode heatmap
 * (curah hujan dan skor kelayakan tanam).
 */

let mapInstance = null;
let clusterGroup = null;
let heatLayerHujan = null;
let heatLayerSkor = null;
let dataWilayahGlobal = [];
let modeAktif = 'marker';

const PETA_WARNA_KONDISI = {
	cerah: '#E8A33D',
	cerah_berawan: '#C9B27A',
	berawan: '#8A958C',
	hujan_ringan: '#5E94A8',
	hujan_sedang: '#4A7A8E',
	hujan_lebat: '#386176',
	badai: '#3A4750',
	kosong: '#B9B4A3'
};

const PETA_LABEL_KONDISI = {
	cerah: 'Cerah',
	cerah_berawan: 'Cerah Berawan',
	berawan: 'Berawan',
	hujan_ringan: 'Hujan Ringan',
	hujan_sedang: 'Hujan Sedang',
	hujan_lebat: 'Hujan Lebat',
	badai: 'Badai',
	kosong: 'Belum Ada Data'
};

function initPetaIntelijen(opsi) {
	mapInstance = L.map('petaIntelijen', {
		zoomControl: true,
		scrollWheelZoom: true
	}).setView(opsi.titikTengah, opsi.zoomAwal);

	L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		attribution: '&copy; OpenStreetMap contributors',
		maxZoom: 18
	}).addTo(mapInstance);

	clusterGroup = L.markerClusterGroup({
		iconCreateFunction: buatIkonCluster,
		maxClusterRadius: 50,
		spiderfyOnMaxZoom: true,
		showCoverageOnHover: false
	});
	mapInstance.addLayer(clusterGroup);

	muatDataPeta(opsi.endpointData);

	document.getElementById('btnRefreshPeta').addEventListener('click', function () {
		muatDataPeta(opsi.endpointData);
	});

	document.getElementById('filterWilayah').addEventListener('change', terapkanFilterPeta);
	document.getElementById('filterKomoditas').addEventListener('change', terapkanFilterPeta);

	document.querySelectorAll('.peta-toggle').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.querySelectorAll('.peta-toggle').forEach(function (b) { b.classList.remove('aktif'); });
			btn.classList.add('aktif');
			modeAktif = btn.getAttribute('data-mode');
			renderModeAktif();
		});
	});
}

function muatDataPeta(endpointData) {
	const overlay = document.getElementById('petaLoadingOverlay');
	overlay.classList.add('tampil');

	fetch(endpointData)
		.then(function (res) { return res.json(); })
		.then(function (json) {
			if (!json.berhasil) {
				throw new Error('Gagal memuat data peta');
			}
			dataWilayahGlobal = json.data;
			isiOpsiFilterWilayah(dataWilayahGlobal);
			hitungStatistikRingkasan(dataWilayahGlobal);
			renderModeAktif();
			overlay.classList.remove('tampil');
		})
		.catch(function (err) {
			overlay.classList.remove('tampil');
			tampilkanToast('error', 'Gagal memuat data peta: ' + err.message);
		});
}

function isiOpsiFilterWilayah(daftar) {
	const select = document.getElementById('filterWilayah');
	const nilaiSaatIni = select.value;
	select.innerHTML = '<option value="">Semua Wilayah</option>';

	daftar.forEach(function (w) {
		const opt = document.createElement('option');
		opt.value = w.id;
		opt.textContent = w.nama_wilayah;
		select.appendChild(opt);
	});

	select.value = nilaiSaatIni;
}

function hitungStatistikRingkasan(daftar) {
	const totalWilayah = daftar.length;
	const adaData = daftar.filter(function (w) { return w.punya_data_cuaca; });
	const tanpaData = totalWilayah - adaData.length;

	const skorList = adaData.filter(function (w) { return w.skor_kelayakan !== null; }).map(function (w) { return w.skor_kelayakan; });
	const suhuList = adaData.map(function (w) { return w.suhu_rata; });

	const skorRata = skorList.length ? (skorList.reduce(function (a, b) { return a + b; }, 0) / skorList.length) : null;
	const suhuRata = suhuList.length ? (suhuList.reduce(function (a, b) { return a + b; }, 0) / suhuList.length) : null;

	document.getElementById('statWilayahTotal').textContent = totalWilayah;
	document.getElementById('statSkorRata').textContent = skorRata !== null ? Math.round(skorRata) : '-';
	document.getElementById('statSuhuRata').textContent = suhuRata !== null ? suhuRata.toFixed(1) + '°C' : '-';
	document.getElementById('statTanpaData').textContent = tanpaData;
}

function renderModeAktif() {
	clusterGroup.clearLayers();
	bersihkanHeatmap();

	const dataTerfilter = ambilDataTerfilter();

	if (modeAktif === 'marker') {
		renderMarkerCuaca(dataTerfilter);
	} else if (modeAktif === 'heatmap-hujan') {
		renderMarkerCuaca(dataTerfilter, true);
		renderHeatmapHujan(dataTerfilter);
	} else if (modeAktif === 'heatmap-skor') {
		renderMarkerCuaca(dataTerfilter, true);
		renderHeatmapSkor(dataTerfilter);
	}
}

function ambilDataTerfilter() {
	const wilayahId = document.getElementById('filterWilayah').value;
	const komoditas = document.getElementById('filterKomoditas').value;

	return dataWilayahGlobal.filter(function (w) {
		if (wilayahId && String(w.id) !== String(wilayahId)) return false;
		if (komoditas && !w.rekomendasi_top3.some(function (r) { return r.nama_komoditas === komoditas; })) return false;
		return true;
	});
}

function terapkanFilterPeta() {
	renderModeAktif();
}

function bersihkanHeatmap() {
	if (heatLayerHujan && mapInstance.hasLayer(heatLayerHujan)) mapInstance.removeLayer(heatLayerHujan);
	if (heatLayerSkor && mapInstance.hasLayer(heatLayerSkor)) mapInstance.removeLayer(heatLayerSkor);
}

function renderMarkerCuaca(daftar, modeKecil) {
	daftar.forEach(function (w) {
		if (w.latitude === null || w.longitude === null) return;

		const kondisi = w.punya_data_cuaca ? w.kondisi_langit : 'kosong';
		const icon = buatIkonMarkerCuaca(kondisi, modeKecil);

		const marker = L.marker([w.latitude, w.longitude], { icon: icon });
		marker.bindPopup(buatKontenPopup(w), { maxWidth: 320, className: 'popup-cuaca-premium' });
		clusterGroup.addLayer(marker);
	});
}

function buatIkonMarkerCuaca(kondisi, kecil) {
	const warna = PETA_WARNA_KONDISI[kondisi] || PETA_WARNA_KONDISI.kosong;
	const ukuran = kecil ? 30 : 40;
	const svgIkon = svgIkonKondisi(kondisi);

	const html = '<div class="marker-cuaca-pin" style="--warna-marker:' + warna + '; width:' + ukuran + 'px; height:' + ukuran + 'px;">' +
		'<div class="marker-cuaca-isi">' + svgIkon + '</div>' +
		'</div>';

	return L.divIcon({
		html: html,
		className: 'marker-cuaca-wrapper',
		iconSize: [ukuran, ukuran],
		iconAnchor: [ukuran / 2, ukuran],
		popupAnchor: [0, -ukuran]
	});
}

function svgIkonKondisi(kondisi) {
	const svgMap = {
		cerah: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="20" x2="12" y2="22"/><line x1="4" y1="12" x2="2" y2="12"/><line x1="22" y1="12" x2="20" y2="12"/><line x1="5.6" y1="5.6" x2="4.2" y2="4.2"/><line x1="19.8" y1="19.8" x2="18.4" y2="18.4"/><line x1="5.6" y1="18.4" x2="4.2" y2="19.8"/><line x1="19.8" y1="4.2" x2="18.4" y2="5.6"/></svg>',
		cerah_berawan: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-9.6-3.2"/><circle cx="8" cy="9" r="3.2"/><path d="M5.5 19a3.5 3.5 0 0 1 0-7" /></svg>',
		berawan: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 19h12z"/></svg>',
		hujan_ringan: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M16 14.5a3.5 3.5 0 0 0 0-7 5 5 0 0 0-9.6-1.7A4 4 0 0 0 5 13.5h11z"/><line x1="9" y1="17" x2="8" y2="20"/><line x1="14" y1="17" x2="13" y2="20"/></svg>',
		hujan_sedang: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M16 13.5a3.5 3.5 0 0 0 0-7 5 5 0 0 0-9.6-1.7A4 4 0 0 0 5 12.5h11z"/><line x1="8" y1="16" x2="7" y2="20"/><line x1="12" y1="16" x2="11" y2="20"/><line x1="16" y1="16" x2="15" y2="20"/></svg>',
		hujan_lebat: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M16 12.5a3.5 3.5 0 0 0 0-7 5 5 0 0 0-9.6-1.7A4 4 0 0 0 5 11.5h11z"/><line x1="7" y1="15" x2="6" y2="21"/><line x1="11" y1="15" x2="10" y2="21"/><line x1="15" y1="15" x2="14" y2="21"/></svg>',
		badai: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 11.5a3.5 3.5 0 0 0 0-7 5 5 0 0 0-9.6-1.7A4 4 0 0 0 5 10.5h11z"/><polyline points="11 14 8 19 11 19 9 23" fill="none"/></svg>',
		kosong: '<svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><circle cx="12" cy="16" r="0.5" fill="white"/></svg>'
	};
	return svgMap[kondisi] || svgMap.kosong;
}

function buatIkonCluster(cluster) {
	const jumlah = cluster.getChildCount();
	let ukuran = 38;
	if (jumlah >= 10) ukuran = 46;
	if (jumlah >= 25) ukuran = 54;

	return L.divIcon({
		html: '<div class="marker-cluster-sicuat" style="width:' + ukuran + 'px; height:' + ukuran + 'px;"><span>' + jumlah + '</span></div>',
		className: 'marker-cluster-wrapper',
		iconSize: [ukuran, ukuran]
	});
}

function buatKontenPopup(w) {
	if (!w.punya_data_cuaca) {
		return '<div class="popup-cuaca">' +
			'<div class="popup-cuaca-header popup-cuaca-header-kosong">' +
			'<div class="popup-cuaca-wilayah">' + escapeHtmlPeta(w.nama_wilayah) + '</div>' +
			'<div class="popup-cuaca-kabupaten">' + escapeHtmlPeta(w.kabupaten) + '</div>' +
			'</div>' +
			'<div class="popup-cuaca-body">' +
			'<p class="popup-cuaca-kosong-teks">Belum ada data cuaca untuk wilayah ini.</p>' +
			'<a href="' + window.SICUAT_BASE_URL + 'cuaca/sync/' + w.id + '" class="popup-cuaca-btn">Sinkronisasi Sekarang</a>' +
			'</div></div>';
	}

	const warna = PETA_WARNA_KONDISI[w.kondisi_langit] || PETA_WARNA_KONDISI.kosong;
	const labelKondisi = PETA_LABEL_KONDISI[w.kondisi_langit] || w.kondisi_langit;

	let rekomendasiHtml = '';
	if (w.rekomendasi_top3.length > 0) {
		rekomendasiHtml = '<div class="popup-cuaca-rekomendasi-judul">Rekomendasi Tanam Terbaik</div>';
		w.rekomendasi_top3.forEach(function (r) {
			rekomendasiHtml += '<div class="popup-cuaca-rekom-item">' +
				'<span class="popup-cuaca-rekom-nama">' + escapeHtmlPeta(r.nama_komoditas) + '</span>' +
				'<span class="popup-cuaca-rekom-skor" style="color:' + warnaSkorPeta(r.skor_total) + '">' + Math.round(r.skor_total) + '</span>' +
				'</div>';
		});
	}

	const skorBadge = w.skor_kelayakan !== null
		? '<div class="popup-cuaca-skor-badge" style="background:' + warnaSkorPeta(w.skor_kelayakan) + '22; color:' + warnaSkorPeta(w.skor_kelayakan) + ';">' + Math.round(w.skor_kelayakan) + '</div>'
		: '';

	const statusLive = w.live
		? '<span class="popup-cuaca-live"><span class="popup-cuaca-live-dot"></span>LIVE</span>'
		: '<span class="popup-cuaca-live popup-cuaca-live-off">Data Tersimpan</span>';

	return '<div class="popup-cuaca">' +
		'<div class="popup-cuaca-header" style="background:linear-gradient(135deg,' + warna + 'cc,' + warna + '88);">' +
		statusLive +
		'<div class="popup-cuaca-wilayah">' + escapeHtmlPeta(w.nama_wilayah) + '</div>' +
		'<div class="popup-cuaca-kabupaten">' + escapeHtmlPeta(w.kabupaten) + ', ' + escapeHtmlPeta(w.provinsi) + '</div>' +
		'<div class="popup-cuaca-suhu-besar">' + Math.round(w.suhu_rata) + '°<span>C</span></div>' +
		'<div class="popup-cuaca-kondisi-label">' + labelKondisi + '</div>' +
		'</div>' +
		'<div class="popup-cuaca-body">' +
		'<div class="popup-cuaca-metrik-grid">' +
		'<div class="popup-cuaca-metrik"><span class="popup-cuaca-metrik-label">Kelembapan</span><span class="popup-cuaca-metrik-nilai">' + Math.round(w.kelembapan) + '%</span></div>' +
		'<div class="popup-cuaca-metrik"><span class="popup-cuaca-metrik-label">Curah Hujan</span><span class="popup-cuaca-metrik-nilai">' + w.curah_hujan.toFixed(1) + ' mm</span></div>' +
		'<div class="popup-cuaca-metrik"><span class="popup-cuaca-metrik-label">Angin</span><span class="popup-cuaca-metrik-nilai">' + (w.kecepatan_angin !== null ? Math.round(w.kecepatan_angin) + ' km/j' : '-') + '</span></div>' +
		'</div>' +
		(skorBadge ? '<div class="popup-cuaca-skor-row">' + skorBadge + '<span class="popup-cuaca-skor-label">' + escapeHtmlPeta(w.label_kelayakan) + '</span></div>' : '') +
		rekomendasiHtml +
		'<a href="' + window.SICUAT_BASE_URL + 'rekomendasi?wilayah_id=' + w.id + '" class="popup-cuaca-btn">Lihat Detail Rekomendasi</a>' +
		'<div class="popup-cuaca-diperbarui">Diperbarui ' + formatWaktuRelatifPeta(w.diperbarui_pada) + '</div>' +
		'</div></div>';
}

/**
 * Mengubah timestamp "YYYY-MM-DD HH:MM:SS" dari server menjadi teks
 * relatif ("2 menit lalu", "1 jam lalu") untuk ditampilkan di popup,
 * sebagai indikator kesegaran data cuaca yang sedang dilihat.
 */
function formatWaktuRelatifPeta(timestamp) {
	if (!timestamp) {
		return '-';
	}

	const waktuServer = new Date(timestamp.replace(' ', 'T'));
	const selisihDetik = Math.floor((Date.now() - waktuServer.getTime()) / 1000);

	if (selisihDetik < 60) {
		return 'baru saja';
	}
	if (selisihDetik < 3600) {
		return Math.floor(selisihDetik / 60) + ' menit lalu';
	}
	if (selisihDetik < 86400) {
		return Math.floor(selisihDetik / 3600) + ' jam lalu';
	}
	return Math.floor(selisihDetik / 86400) + ' hari lalu';
}

function warnaSkorPeta(skor) {
	if (skor >= 80) return '#1B6B45';
	if (skor >= 60) return '#4F8A5B';
	if (skor >= 40) return '#C98A2C';
	return '#B3261E';
}

function renderHeatmapHujan(daftar) {
	const titik = daftar
		.filter(function (w) { return w.punya_data_cuaca && w.latitude !== null; })
		.map(function (w) { return [w.latitude, w.longitude, Math.min(w.curah_hujan / 50, 1)]; });

	if (titik.length === 0) return;

	heatLayerHujan = L.heatLayer(titik, {
		radius: 55,
		blur: 40,
		maxZoom: 12,
		gradient: { 0.2: '#FCF0DA', 0.4: '#E8A33D', 0.6: '#5E94A8', 0.8: '#386176', 1.0: '#1F4A4D' }
	}).addTo(mapInstance);
}

function renderHeatmapSkor(daftar) {
	const titik = daftar
		.filter(function (w) { return w.punya_data_cuaca && w.skor_kelayakan !== null && w.latitude !== null; })
		.map(function (w) { return [w.latitude, w.longitude, w.skor_kelayakan / 100]; });

	if (titik.length === 0) return;

	heatLayerSkor = L.heatLayer(titik, {
		radius: 55,
		blur: 40,
		maxZoom: 12,
		gradient: { 0.2: '#B3261E', 0.4: '#C98A2C', 0.6: '#4F8A5B', 1.0: '#1B6B45' }
	}).addTo(mapInstance);
}

function escapeHtmlPeta(teks) {
	const div = document.createElement('div');
	div.textContent = teks;
	return div.innerHTML;
}
