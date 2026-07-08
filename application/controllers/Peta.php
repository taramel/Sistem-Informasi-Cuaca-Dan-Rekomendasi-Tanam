<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peta extends Petani_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Wilayah_model');
		$this->load->model('Rekomendasi_model');
		$this->load->model('Komoditas_model');
		$this->load->library('Weather_insight_engine');
		$this->load->library('Cuaca_sync');
	}

	public function index()
	{
		$data['title'] = 'Peta Intelijen Cuaca - SICUAT';
		$data['daftar_komoditas'] = $this->Komoditas_model->get_aktif();
		$this->load->view('peta/index', $data);
	}

	/**
	 * Endpoint JSON yang dipanggil via AJAX oleh Leaflet untuk menyusun
	 * marker peta. Mengembalikan seluruh wilayah dengan data cuaca
	 * terbaru, skor kelayakan tanam rata-rata, dan komoditas terbaik
	 * pada tanggal data cuaca tersebut.
	 */
	public function data_wilayah()
	{
		$daftar_wilayah = $this->Wilayah_model->get_dengan_cuaca_terbaru();
		$hasil = array();
		$peringatan_sinkronisasi = array();

		foreach ($daftar_wilayah as $w) {
			// Auto-sync realtime: jika data wilayah ini belum ada, bukan
			// untuk hari ini, atau sudah melewati interval kesegaran,
			// tarik ulang dari OpenWeather API sebelum dikirim ke peta.
			if (!empty($w['latitude']) && !empty($w['longitude']) && $this->cuaca_sync->perlu_sinkronisasi($w)) {
				$hasil_sync = $this->cuaca_sync->sinkronkan_wilayah($w, $this->current_user['id']);

				if ($hasil_sync['berhasil']) {
					$w_terbaru = $this->Wilayah_model->get_satu_dengan_cuaca_terbaru($w['id']);
					if ($w_terbaru) {
						$w = $w_terbaru;
					}
				} else {
					$peringatan_sinkronisasi[] = $w['nama_wilayah'] . ': ' . $hasil_sync['pesan'];
				}
			}

			$item = array(
				'id'                  => (int) $w['id'],
				'nama_wilayah'        => $w['nama_wilayah'],
				'kabupaten'           => $w['kabupaten'],
				'provinsi'            => $w['provinsi'],
				'latitude'            => $w['latitude'] !== null ? (float) $w['latitude'] : null,
				'longitude'           => $w['longitude'] !== null ? (float) $w['longitude'] : null,
				'ketinggian_mdpl'     => $w['ketinggian_mdpl'],
				'jenis_tanah_dominan' => $w['jenis_tanah_dominan'],
				'punya_data_cuaca'    => !empty($w['data_cuaca_id']),
			);

			if (!empty($w['data_cuaca_id'])) {
				$item['tanggal_cuaca']    = $w['tanggal'];
				$item['suhu_min']         = (float) $w['suhu_min'];
				$item['suhu_max']         = (float) $w['suhu_max'];
				$item['suhu_rata']        = (float) $w['suhu_rata'];
				$item['kelembapan']       = (float) $w['kelembapan'];
				$item['curah_hujan']      = (float) $w['curah_hujan'];
				$item['kecepatan_angin']  = $w['kecepatan_angin'] !== null ? (float) $w['kecepatan_angin'] : null;
				$item['kondisi_langit']   = $w['kondisi_langit'];
				$item['sumber_data']      = $w['sumber_data'];
				$item['diperbarui_pada']  = !empty($w['updated_at']) ? $w['updated_at'] : $w['created_at'];
				$item['live']             = $w['sumber_data'] === 'openweather_api' && $item['tanggal_cuaca'] === date('Y-m-d');

				$daftar_rekomendasi = $this->Rekomendasi_model->get_terbaik_by_wilayah_tanggal($w['id'], $w['tanggal'], 20);
				$skor_kelayakan = $this->weather_insight_engine->skor_kelayakan_harian($daftar_rekomendasi);

				$item['skor_kelayakan'] = $skor_kelayakan['skor'];
				$item['kategori_kelayakan'] = $skor_kelayakan['kategori'];
				$item['label_kelayakan'] = $skor_kelayakan['label'];

				$item['rekomendasi_top3'] = array();
				foreach (array_slice($daftar_rekomendasi, 0, 3) as $r) {
					$item['rekomendasi_top3'][] = array(
						'nama_komoditas'      => $r['nama_komoditas'],
						'skor_total'          => (float) $r['skor_total'],
						'kategori_kesesuaian' => $r['kategori_kesesuaian'],
					);
				}
			} else {
				$item['skor_kelayakan'] = null;
				$item['kategori_kelayakan'] = null;
				$item['label_kelayakan'] = 'Belum ada data';
				$item['rekomendasi_top3'] = array();
				$item['live'] = false;
			}

			$hasil[] = $item;
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'berhasil'   => true,
				'data'       => $hasil,
				'peringatan' => $peringatan_sinkronisasi,
			)));
	}
}
