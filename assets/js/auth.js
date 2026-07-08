document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.toggle-password').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var targetId = btn.getAttribute('data-target');
			var input = document.getElementById(targetId);
			var ikonBuka = btn.querySelector('.ikon-mata-buka');
			var ikonTutup = btn.querySelector('.ikon-mata-tutup');

			if (input.type === 'password') {
				input.type = 'text';
				ikonBuka.style.display = 'none';
				ikonTutup.style.display = 'block';
			} else {
				input.type = 'password';
				ikonBuka.style.display = 'block';
				ikonTutup.style.display = 'none';
			}
		});
	});
});
