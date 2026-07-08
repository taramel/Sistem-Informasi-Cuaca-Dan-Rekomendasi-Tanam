-- =====================================================================
-- SICUAT - Migrasi: Hapus Role Penyuluh
-- =====================================================================
-- Jalankan file ini HANYA jika database SICUAT Anda sudah pernah
-- terinstal sebelumnya dan masih memiliki role 'penyuluh'.
--
-- PENTING: Akun dengan role 'penyuluh' akan diubah menjadi 'admin'
-- terlebih dahulu (agar tidak melanggar constraint enum saat kolom
-- diubah), BUKAN dihapus datanya. Jika Anda ingin menghapus akun
-- tersebut sepenuhnya, jalankan DELETE secara manual setelah migrasi
-- ini, atau sesuaikan baris UPDATE di bawah sesuai kebutuhan.
-- =====================================================================

USE `sicuat`;

-- Langkah 1: alihkan sementara akun penyuluh menjadi admin agar tidak
-- memblokir perubahan enum pada langkah berikutnya.
UPDATE `users` SET `role` = 'admin' WHERE `role` = 'penyuluh';

-- Langkah 2: ubah enum kolom role agar hanya menerima admin dan petani.
ALTER TABLE `users`
	MODIFY COLUMN `role` ENUM('admin','petani') NOT NULL DEFAULT 'petani';

-- Langkah 3 (opsional): hapus akun yang sebelumnya berperan sebagai
-- penyuluh jika memang tidak diperlukan lagi. Sesuaikan kondisi WHERE
-- dengan username/email akun penyuluh yang ingin dihapus.
-- DELETE FROM `users` WHERE `username` = 'penyuluh1';
