-- =====================================================================
-- SICUAT - Migrasi: Tambah UNIQUE Constraint Anti-Duplikat
-- =====================================================================
-- Jalankan file ini HANYA jika database SICUAT Anda sudah pernah
-- terinstal sebelumnya (dari versi sicuat.sql lama yang belum memiliki
-- constraint berikut). Jika baru instalasi pertama kali, TIDAK PERLU
-- menjalankan file ini karena sicuat.sql terbaru sudah menyertakannya.
--
-- PENTING: pastikan tidak ada data duplikat pada nama_wilayah+kabupaten,
-- nama_kategori, atau nama_komoditas sebelum menjalankan migrasi ini,
-- atau ALTER TABLE akan gagal dengan error duplicate entry. Periksa
-- dengan query SELECT ... GROUP BY ... HAVING COUNT(*) > 1 terlebih
-- dahulu jika ragu.
-- =====================================================================

USE `sicuat`;

ALTER TABLE `wilayah`
	ADD UNIQUE KEY `uq_nama_kabupaten` (`nama_wilayah`, `kabupaten`);

ALTER TABLE `kategori_tanaman`
	ADD UNIQUE KEY `uq_nama_kategori` (`nama_kategori`);

ALTER TABLE `komoditas`
	ADD UNIQUE KEY `uq_nama_komoditas` (`nama_komoditas`);
