document.addEventListener('DOMContentLoaded', function () {

	var toggleSidebar = document.querySelector('[data-toggle-sidebar]');
	var sidebar = document.querySelector('.sidebar');

	if (toggleSidebar && sidebar) {
		toggleSidebar.addEventListener('click', function () {
			sidebar.classList.toggle('terbuka');
		});
	}

	var userChip = document.querySelector('[data-toggle-dropdown]');
	var dropdown = document.querySelector('.dropdown-menu');

	if (userChip && dropdown) {
		userChip.addEventListener('click', function (e) {
			e.stopPropagation();
			dropdown.classList.toggle('terbuka');
		});

		document.addEventListener('click', function () {
			dropdown.classList.remove('terbuka');
		});
	}

	var alerts = document.querySelectorAll('.alert[data-auto-hide]');
	alerts.forEach(function (alert) {
		setTimeout(function () {
			alert.style.transition = 'opacity 0.4s ease';
			alert.style.opacity = '0';
			setTimeout(function () { alert.remove(); }, 400);
		}, 5000);
	});

	document.querySelectorAll('[data-confirm]').forEach(function (el) {
		el.addEventListener('click', function (e) {
			var pesan = el.getAttribute('data-confirm') || 'Apakah Anda yakin?';
			if (!confirm(pesan)) {
				e.preventDefault();
			}
		});
	});

	document.querySelectorAll('.gauge-kelopak').forEach(function (gauge) {
		var skor = parseFloat(gauge.getAttribute('data-skor')) || 0;
		var lingkaran = gauge.querySelector('.gauge-kelopak-nilai');
		if (!lingkaran) return;

		var radius = 34;
		var keliling = 2 * Math.PI * radius;
		var offset = keliling - (skor / 100) * keliling;

		lingkaran.style.strokeDasharray = keliling;
		lingkaran.style.strokeDashoffset = keliling;

		var warna = '#B3261E';
		if (skor >= 80) warna = '#1B6B45';
		else if (skor >= 60) warna = '#4F8A5B';
		else if (skor >= 40) warna = '#C98A2C';

		lingkaran.style.stroke = warna;

		requestAnimationFrame(function () {
			lingkaran.style.strokeDashoffset = offset;
		});
	});

	if (typeof initGrafikCuaca === 'function') {
		initGrafikCuaca();
	}
});
