-- =====================================================================
-- SICUAT - Migrasi: Tambah Kolom Reset Password
-- =====================================================================
-- Jalankan file ini HANYA jika database SICUAT Anda sudah pernah
-- terinstal sebelumnya. Jika baru instalasi pertama kali dari
-- sicuat.sql terbaru, TIDAK PERLU menjalankan file ini.
-- =====================================================================

USE `sicuat`;

ALTER TABLE `users`
	ADD COLUMN `reset_token` VARCHAR(64) DEFAULT NULL AFTER `status`,
	ADD COLUMN `reset_token_expired_at` DATETIME DEFAULT NULL AFTER `reset_token`;
