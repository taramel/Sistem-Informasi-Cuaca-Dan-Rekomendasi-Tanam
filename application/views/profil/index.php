<?php $heading = 'Profil Saya'; $this->load->view('templates/header', array('title' => $title, 'heading' => $heading)); ?>

<div class="judul-halaman">
	<span class="eyebrow">Akun Saya</span>
	<h2>Profil Saya</h2>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">

	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:16px;">Informasi Pribadi</h3>

		<div class="flex-gap-12" style="margin-bottom:20px;">
			<div class="avatar" style="width:64px; height:64px; font-size:22px;">
				<?php if (!empty($pengguna['foto'])) : ?>
					<img src="<?= base_url($pengguna['foto']) ?>" alt="Foto profil">
				<?php else : ?>
					<?= strtoupper(substr($pengguna['nama_lengkap'], 0, 1)) ?>
				<?php endif; ?>
			</div>
			<div>
				<div style="font-weight:700; font-size:16px;"><?= html_escape($pengguna['nama_lengkap']) ?></div>
				<?= badge_role($pengguna['role']) ?>
			</div>
		</div>

		<form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
			<?= csrf_field() ?>

			<div class="grup-form">
				<label for="foto">Foto Profil <span class="opsional">(opsional, maks. 2MB)</span></label>
				<input type="file" id="foto" name="foto" class="kontrol-form" accept="image/jpeg,image/png">
			</div>

			<div class="grup-form">
				<label for="nama_lengkap">Nama Lengkap</label>
				<input type="text" id="nama_lengkap" name="nama_lengkap" class="kontrol-form" required value="<?= html_escape($pengguna['nama_lengkap']) ?>">
			</div>

			<div class="grup-form">
				<label for="email">Email</label>
				<input type="email" id="email" name="email" class="kontrol-form" required value="<?= html_escape($pengguna['email']) ?>">
			</div>

			<div class="grup-form">
				<label for="no_telepon">No. Telepon</label>
				<input type="text" id="no_telepon" name="no_telepon" class="kontrol-form" value="<?= html_escape($pengguna['no_telepon']) ?>">
			</div>

			<div class="grup-form">
				<label for="wilayah_id">Wilayah</label>
				<select id="wilayah_id" name="wilayah_id" class="kontrol-form">
					<option value="">Tidak ada</option>
					<?php foreach ($daftar_wilayah as $id => $nama) : ?>
						<option value="<?= $id ?>" <?= $pengguna['wilayah_id'] == $id ? 'selected' : '' ?>><?= html_escape($nama) ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<button type="submit" class="btn btn-primer">Simpan Perubahan</button>
		</form>
	</div>

	<div class="kartu kartu-padding">
		<h3 style="font-size:14px; color:var(--warna-primer); margin-bottom:16px;">Ubah Password</h3>
		<form action="<?= base_url('profil/ubah_password') ?>" method="post">
			<?= csrf_field() ?>

			<div class="grup-form">
				<label for="password_lama">Password Lama</label>
				<div class="input-dengan-ikon">
					<input type="password" id="password_lama" name="password_lama" class="kontrol-form kontrol-form-ikon-kanan" required autocomplete="current-password">
					<button type="button" class="toggle-password" data-target="password_lama" aria-label="Tampilkan atau sembunyikan password">
						<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
					</button>
				</div>
			</div>

			<div class="grup-form">
				<label for="password_baru">Password Baru</label>
				<div class="input-dengan-ikon">
					<input type="password" id="password_baru" name="password_baru" class="kontrol-form kontrol-form-ikon-kanan" placeholder="minimal 6 karakter" required autocomplete="new-password">
					<button type="button" class="toggle-password" data-target="password_baru" aria-label="Tampilkan atau sembunyikan password">
						<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
					</button>
				</div>
			</div>

			<div class="grup-form">
				<label for="konfirmasi_password">Konfirmasi Password Baru</label>
				<div class="input-dengan-ikon">
					<input type="password" id="konfirmasi_password" name="konfirmasi_password" class="kontrol-form kontrol-form-ikon-kanan" required autocomplete="new-password">
					<button type="button" class="toggle-password" data-target="konfirmasi_password" aria-label="Tampilkan atau sembunyikan password">
						<svg class="ikon-mata-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						<svg class="ikon-mata-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
					</button>
				</div>
			</div>

			<button type="submit" class="btn btn-aksen">Ubah Password</button>
		</form>

		<div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--warna-garis);">
			<div class="teks-pudar teks-kecil" style="margin-bottom:4px;">Username</div>
			<div style="font-weight:600;"><?= html_escape($pengguna['username']) ?></div>
		</div>

		<div style="margin-top:14px;">
			<div class="teks-pudar teks-kecil" style="margin-bottom:4px;">Bergabung Sejak</div>
			<div style="font-weight:600;"><?= tanggal_indo($pengguna['created_at']) ?></div>
		</div>
	</div>
</div>

<?php $extra_js = '<script src="' . base_url('assets/js/auth.js') . '"></script>'; ?>

<?php $this->load->view('templates/footer', array('extra_js' => $extra_js)); ?>
