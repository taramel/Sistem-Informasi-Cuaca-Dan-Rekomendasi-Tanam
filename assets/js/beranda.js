document.addEventListener('DOMContentLoaded', function () {

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('aktif');
			}
		});
	}, { threshold: 0.12 });

	document.querySelectorAll('.reveal').forEach(function (el) {
		observer.observe(el);
	});

	var nav = document.getElementById('berandaNav');
	if (nav) {
		window.addEventListener('scroll', function () {
			if (window.scrollY > 40) {
				nav.classList.add('beranda-nav-solid');
			} else {
				nav.classList.remove('beranda-nav-solid');
			}
		});
	}

	muatGrafikPublik();
	muatPetaPublik();
});

/*
 * Grafik tren cuaca publik: menampilkan data aktual 14 hari terakhir
 * dari wilayah dengan catatan cuaca terbanyak di sistem, sebagai
 * contoh nyata kemampuan SICUAT tanpa memerlukan login.
 */
function muatGrafikPublik() {
	var canvas = document.getElementById('grafikPublikCanvas');
	if (!canvas) return;

	var elLoading = document.getElementById('grafikPublikLoading');
	var elKosong = document.getElementById('grafikPublikKosong');
	var elSubjudul = document.getElementById('grafikPublikSubjudul');

	fetch(window.SICUAT_BASE_URL + 'beranda/data_grafik_publik')
		.then(function (res) { return res.json(); })
		.then(function (json) {
			elLoading.style.display = 'none';

			if (!json.berhasil || !json.data || json.data.length === 0) {
				elKosong.style.display = 'block';
				elSubjudul.textContent = 'Belum ada data cuaca tercatat di sistem.';
				return;
			}

			elSubjudul.textContent = 'Contoh data aktual dari wilayah ' + json.nama_wilayah + ', diperbarui melalui sinkronisasi OpenWeather.';

			var label = [];
			var suhuMax = [];
			var suhuMin = [];
			var curahHujan = [];

			json.data.forEach(function (d) {
				var tgl = new Date(d.tanggal);
				label.push(tgl.getDate() + '/' + (tgl.getMonth() + 1));
				suhuMax.push(parseFloat(d.suhu_max));
				suhuMin.push(parseFloat(d.suhu_min));
				curahHujan.push(parseFloat(d.curah_hujan));
			});

			canvas.style.display = 'block';

			new Chart(canvas, {
				type: 'line',
				data: {
					labels: label,
					datasets: [
						{
							label: 'Suhu Maksimum (\u00b0C)',
							data: suhuMax,
							borderColor: '#E8A33D',
							backgroundColor: 'rgba(232,163,61,0.08)',
							tension: 0.35,
							pointRadius: 2,
							yAxisID: 'ySuhu'
						},
						{
							label: 'Suhu Minimum (\u00b0C)',
							data: suhuMin,
							borderColor: '#1B6B45',
							backgroundColor: 'rgba(27,107,69,0.08)',
							tension: 0.35,
							pointRadius: 2,
							yAxisID: 'ySuhu'
						},
						{
							label: 'Curah Hujan (mm)',
							data: curahHujan,
							type: 'bar',
							backgroundColor: 'rgba(138,183,196,0.55)',
							yAxisID: 'yHujan'
						}
					]
				},
				options: {
					responsive: true,
					interaction: { mode: 'index', intersect: false },
					plugins: {
						legend: { position: 'bottom', labels: { font: { family: 'Inter', size: 11.5 } } }
					},
					scales: {
						ySuhu: { type: 'linear', position: 'left', title: { display: true, text: '\u00b0C' } },
						yHujan: { type: 'linear', position: 'right', title: { display: true, text: 'mm' }, grid: { drawOnChartArea: false } }
					}
				}
			});
		})
		.catch(function () {
			elLoading.style.display = 'none';
			elKosong.style.display = 'block';
			elKosong.textContent = 'Gagal memuat data cuaca. Silakan muat ulang halaman.';
			elSubjudul.textContent = 'Terjadi kendala saat memuat data.';
		});
}

/*
 * Peta cuaca publik: menampilkan marker sederhana seluruh wilayah
 * cakupan SICUAT beserta kondisi cuaca dasarnya, tanpa skor
 * kelayakan tanam atau rekomendasi komoditas (fitur tersebut menjadi
 * nilai tambah setelah pengguna masuk ke sistem).
 */
function muatPetaPublik() {
	var elKanvas = document.getElementById('petaPublikKanvas');
	if (!elKanvas || typeof L === 'undefined') return;

	var elLoading = document.getElementById('petaPublikLoading');

	var map = L.map('petaPublikKanvas', {
		zoomControl: true,
		scrollWheelZoom: false
	}).setView([0.95, 109.3], 9);

	L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		attribution: '&copy; OpenStreetMap contributors',
		maxZoom: 17
	}).addTo(map);

	var warnaKondisi = {
		cerah: '#E8A33D',
		cerah_berawan: '#C9B27A',
		berawan: '#8A958C',
		hujan_ringan: '#5E94A8',
		hujan_sedang: '#4A7A8E',
		hujan_lebat: '#386176',
		badai: '#3A4750',
		kosong: '#B9B4A3'
	};

	fetch(window.SICUAT_BASE_URL + 'beranda/data_peta_publik')
		.then(function (res) { return res.json(); })
		.then(function (json) {
			elLoading.style.display = 'none';

			if (!json.berhasil) return;

			json.data.forEach(function (w) {
				if (w.latitude === null || w.longitude === null) return;

				var kondisi = w.punya_data_cuaca ? w.kondisi_langit : 'kosong';
				var warna = warnaKondisi[kondisi] || warnaKondisi.kosong;

				var marker = L.circleMarker([w.latitude, w.longitude], {
					radius: 11,
					fillColor: warna,
					fillOpacity: 0.9,
					color: '#fff',
					weight: 2
				}).addTo(map);

				var isiPopup = '<strong>' + escapeHtmlBeranda(w.nama_wilayah) + '</strong><br>' + escapeHtmlBeranda(w.kabupaten);
				if (w.punya_data_cuaca) {
					isiPopup += '<br>' + Math.round(w.suhu_rata) + '\u00b0C &middot; ' + Math.round(w.kelembapan) + '% kelembapan';
				} else {
					isiPopup += '<br><em>Belum ada data cuaca</em>';
				}

				marker.bindPopup(isiPopup);
			});
		})
		.catch(function () {
			elLoading.style.display = 'none';
		});
}

function escapeHtmlBeranda(teks) {
	var div = document.createElement('div');
	div.textContent = teks;
	return div.innerHTML;
}
