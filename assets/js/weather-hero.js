/*
 * SICUAT - Weather Hero Refresh
 * -------------------------------------------------------------------
 * Menangani tombol refresh pada Weather Hero Section di dashboard
 * petani. Menarik data cuaca terkini langsung dari OpenWeather API
 * (real-time), menyimpannya sebagai data cuaca hari ini, menghitung
 * ulang rekomendasi tanam, lalu memperbarui tampilan secara langsung
 * tanpa memuat ulang halaman.
 */

document.addEventListener('DOMContentLoaded', function () {
	var btnRefresh = document.getElementById('btnRefreshHero');
	if (!btnRefresh) return;

	var endpointRefresh = window.SICUAT_BASE_URL + 'dashboard/refresh_hero';

	btnRefresh.addEventListener('click', function () {
		if (btnRefresh.classList.contains('memuat')) return;

		btnRefresh.classList.add('memuat');

		fetch(endpointRefresh)
			.then(function (res) { return res.json(); })
			.then(function (json) {
				btnRefresh.classList.remove('memuat');

				if (!json.berhasil) {
					tampilkanToastHero('error', json.pesan || 'Gagal memperbarui data cuaca.');
					return;
				}

				perbaruiTampilanHero(json.data);
				tampilkanToastHero('sukses', json.pesan || 'Data cuaca terkini berhasil ditarik.');
			})
			.catch(function () {
				btnRefresh.classList.remove('memuat');
				tampilkanToastHero('error', 'Terjadi kesalahan saat menghubungi server.');
			});
	});

	function perbaruiTampilanHero(data) {
		var container = document.getElementById('weatherHeroContainer');
		var namaWilayah = container.getAttribute('data-wilayah-nama');

		document.getElementById('heroWilayahTanggal').textContent = namaWilayah + ' \u00b7 ' + data.tanggal;
		document.getElementById('heroSuhu').innerHTML = data.suhu_rata + '<sup>\u00b0C</sup>';
		document.getElementById('heroKondisiLabel').textContent = data.kondisi_label;
		document.getElementById('heroDeskripsiSingkat').textContent = 'Rentang suhu hari ini ' + data.suhu_min + '\u00b0 \u2013 ' + data.suhu_max + '\u00b0C';
		document.getElementById('heroKelembapan').textContent = data.kelembapan + '%';
		document.getElementById('heroCurahHujan').textContent = data.curah_hujan + ' mm';

		var anginWrap = document.getElementById('heroMetrikAngin');
		if (data.kecepatan_angin !== null) {
			anginWrap.style.display = '';
			document.getElementById('heroAngin').textContent = data.kecepatan_angin + ' km/j';
		} else {
			anginWrap.style.display = 'none';
		}

		// Perbarui kelas warna gradient sesuai kondisi langit terbaru
		container.className = container.className.replace(/weather-hero-bg-\S+/, 'weather-hero-bg-' + data.kondisi_langit);

		// Perbarui ilustrasi gambar cuaca
		var ilustrasiWrap = document.getElementById('heroIlustrasiWrap');
		ilustrasiWrap.innerHTML = '<div class="ilustrasi-cuaca ilustrasi-cuaca-' + data.kondisi_langit + '">' +
			'<img src="' + data.gambar_cuaca_url + '" alt="Ilustrasi cuaca" class="gambar-cuaca" loading="lazy"></div>';

		perbaruiPanelInsight(data.insight, data.skor_kelayakan);
	}

	function perbaruiPanelInsight(daftarInsight, skorKelayakan) {
		var wrapSkor = document.getElementById('skorKelayakanWrap');
		if (skorKelayakan && skorKelayakan.skor !== null) {
			wrapSkor.innerHTML = '<div class="skor-kelayakan-mini" style="margin:0;">' +
				'<div class="skor-kelayakan-angka">' + Math.round(skorKelayakan.skor) + '</div>' +
				'<div><div class="skor-kelayakan-label">' + skorKelayakan.label + '</div>' +
				'<div class="teks-pudar teks-kecil">Rata-rata skor kelayakan tanam</div></div></div>';
		} else {
			wrapSkor.innerHTML = '';
		}

		var ikonSvgMap = {
			'thermometer': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4v10.5a4 4 0 1 1-4 0V4a2 2 0 1 1 4 0Z"/></svg>',
			'cloud-rain': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 14.5a4.5 4.5 0 0 0 0-9 6 6 0 0 0-11.4-2A5 5 0 0 0 5.5 14.5h12z"/><line x1="9" y1="18" x2="9" y2="21"/><line x1="14" y1="18" x2="14" y2="21"/></svg>',
			'droplets': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 16.3c-1.7 0-3-1.3-3-3 0-1.5 1-2.7 2.5-3 0-2.7 2.2-5 5-5 2.2 0 4 1.4 4.7 3.3.4-.2.9-.3 1.3-.3 1.7 0 3 1.3 3 3s-1.3 3-3 3H7Z"/></svg>',
			'sparkles': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l1.5 4.5L18 8l-4.5 1.5L12 14l-1.5-4.5L6 8l4.5-1.5L12 2z"/><path d="M5 17l.8 2.2L8 20l-2.2.8L5 23l-.8-2.2L2 20l2.2-.8L5 17z"/></svg>',
			'sun': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/></svg>',
			'default': '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
		};

		var wrapDaftar = document.getElementById('daftarInsightHero');

		if (!daftarInsight || daftarInsight.length === 0) {
			wrapDaftar.innerHTML = '<p class="teks-pudar teks-kecil" style="padding:14px 0;">Insight akan muncul setelah data cuaca wilayah Anda tersedia.</p>';
			return;
		}

		var html = '';
		daftarInsight.forEach(function (insight) {
			var ikonSvg = ikonSvgMap[insight.ikon] || ikonSvgMap['default'];
			html += '<div class="insight-item">' +
				'<div class="insight-ikon insight-ikon-' + insight.tipe + '">' + ikonSvg + '</div>' +
				'<div class="insight-teks">' + escapeHtmlHero(insight.teks) + '</div></div>';
		});
		wrapDaftar.innerHTML = html;
	}

	function escapeHtmlHero(teks) {
		var div = document.createElement('div');
		div.textContent = teks;
		return div.innerHTML;
	}

	function tampilkanToastHero(tipe, pesan) {
		var container = document.getElementById('toastContainerGlobal');
		if (!container) {
			container = document.createElement('div');
			container.id = 'toastContainerGlobal';
			container.className = 'toast-container';
			document.body.appendChild(container);
		}

		var toast = document.createElement('div');
		toast.className = 'toast toast-' + (tipe === 'sukses' ? 'sukses' : 'error');

		var ikon = tipe === 'sukses'
			? '<svg class="toast-ikon toast-ikon-sukses" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
			: '<svg class="toast-ikon toast-ikon-error" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

		toast.innerHTML = ikon + '<span class="toast-teks"></span><button type="button" class="toast-tutup" aria-label="Tutup">&times;</button>';
		toast.querySelector('.toast-teks').textContent = pesan;

		toast.querySelector('.toast-tutup').addEventListener('click', function () {
			hapusToast(toast);
		});

		container.appendChild(toast);

		setTimeout(function () { hapusToast(toast); }, 4500);
	}

	function hapusToast(toast) {
		if (!toast.parentNode) return;
		toast.classList.add('toast-keluar');
		setTimeout(function () {
			if (toast.parentNode) toast.parentNode.removeChild(toast);
		}, 250);
	}
});
