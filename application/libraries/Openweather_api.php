<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Openweather_api
| -------------------------------------------------------------------
| Library untuk mengambil data cuaca aktual dari OpenWeatherMap
| (Current Weather Data API) berdasarkan koordinat suatu wilayah,
| lalu mengonversinya ke format yang sesuai dengan struktur tabel
| data_cuaca pada SICUAT.
|
| Dokumentasi endpoint: https://openweathermap.org/current
*/

class Openweather_api {

	private $api_key;
	private $base_url = 'https://api.openweathermap.org/data/2.5/weather';
	private $forecast_url = 'https://api.openweathermap.org/data/2.5/forecast';
	private $ci;

	public function __construct()
	{
		$this->ci =& get_instance();
		$this->api_key = $this->ci->config->item('openweather_api_key');
	}

	/**
	 * Mengambil data cuaca aktual untuk satu titik koordinat.
	 *
	 * @param float $latitude
	 * @param float $longitude
	 * @return array array('berhasil' => bool, 'data' => array|null, 'pesan' => string)
	 */
	public function ambil_cuaca($latitude, $longitude)
	{
		if (empty($this->api_key)) {
			return array(
				'berhasil' => false,
				'data'     => null,
				'pesan'    => 'API key OpenWeather belum dikonfigurasi di application/config/openweather.php',
			);
		}

		if (empty($latitude) || empty($longitude)) {
			return array(
				'berhasil' => false,
				'data'     => null,
				'pesan'    => 'Wilayah ini belum memiliki koordinat latitude/longitude. Lengkapi data wilayah terlebih dahulu.',
			);
		}

		$url = $this->base_url . '?' . http_build_query(array(
			'lat'   => $latitude,
			'lon'   => $longitude,
			'appid' => $this->api_key,
			'units' => 'metric',
			'lang'  => 'id',
		));

		$response = $this->kirim_request($url);

		if (!$response['berhasil']) {
			return $response;
		}

		$json = json_decode($response['data'], true);

		if (!isset($json['main']) || !isset($json['weather'][0])) {
			return array(
				'berhasil' => false,
				'data'     => null,
				'pesan'    => 'Format respons API tidak sesuai dugaan. Pesan API: ' . (isset($json['message']) ? $json['message'] : 'tidak diketahui'),
			);
		}

		return array(
			'berhasil' => true,
			'data'     => $this->konversi_ke_format_sicuat($json),
			'pesan'    => 'Data cuaca berhasil diambil dari OpenWeather.',
		);
	}

	/**
	 * Mengirim permintaan HTTP menggunakan cURL.
	 */
	private function kirim_request($url)
	{
		if (!function_exists('curl_init')) {
			return array('berhasil' => false, 'data' => null, 'pesan' => 'Ekstensi cURL tidak tersedia pada server PHP ini.');
		}

		$curl = curl_init();
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_TIMEOUT, 12);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);

		$body = curl_exec($curl);
		$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$curl_error = curl_error($curl);
		curl_close($curl);

		if ($body === false) {
			return array('berhasil' => false, 'data' => null, 'pesan' => 'Gagal menghubungi server OpenWeather: ' . $curl_error);
		}

		if ($http_code === 401) {
			return array('berhasil' => false, 'data' => null, 'pesan' => 'API key ditolak (401). Jika key baru saja dibuat, tunggu beberapa saat hingga aktif (umumnya sampai 2 jam).');
		}

		if ($http_code === 429) {
			return array('berhasil' => false, 'data' => null, 'pesan' => 'Batas pemanggilan API harian/menit telah tercapai (429).');
		}

		if ($http_code !== 200) {
			return array('berhasil' => false, 'data' => null, 'pesan' => 'Server OpenWeather mengembalikan status ' . $http_code . '.');
		}

		return array('berhasil' => true, 'data' => $body, 'pesan' => '');
	}

	/**
	 * Mengonversi respons OpenWeather menjadi struktur kolom data_cuaca SICUAT.
	 *
	 * Catatan konversi:
	 * - OpenWeather Current Weather tidak menyediakan suhu_min/suhu_max harian
	 *   penuh seperti forecast; field 'temp_min'/'temp_max' pada endpoint ini
	 *   merepresentasikan rentang suhu yang teramati pada saat itu di area
	 *   sekitar titik koordinat. Ini dipakai sebagai pendekatan suhu_min/suhu_max.
	 * - Curah hujan dari endpoint current weather hanya tersedia sebagai
	 *   akumulasi 1 jam terakhir (rain.1h), bukan akumulasi harian. Nilai ini
	 *   tetap dipakai sebagai estimasi karena endpoint historis/forecast
	 *   memerlukan subscription berbayar.
	 */
	private function konversi_ke_format_sicuat($json)
	{
		$suhu_saat_ini = $json['main']['temp'];
		$suhu_min = isset($json['main']['temp_min']) ? $json['main']['temp_min'] : $suhu_saat_ini;
		$suhu_max = isset($json['main']['temp_max']) ? $json['main']['temp_max'] : $suhu_saat_ini;

		$curah_hujan = 0;
		if (isset($json['rain']['1h'])) {
			$curah_hujan = $json['rain']['1h'];
		} elseif (isset($json['rain']['3h'])) {
			$curah_hujan = $json['rain']['3h'];
		}

		$kode_cuaca = isset($json['weather'][0]['id']) ? $json['weather'][0]['id'] : 800;

		return array(
			'suhu_min'        => round($suhu_min, 2),
			'suhu_max'        => round($suhu_max, 2),
			'suhu_rata'       => round(($suhu_min + $suhu_max) / 2, 2),
			'kelembapan'      => isset($json['main']['humidity']) ? $json['main']['humidity'] : null,
			'curah_hujan'     => round($curah_hujan, 2),
			'kecepatan_angin' => isset($json['wind']['speed']) ? round($json['wind']['speed'] * 3.6, 2) : null,
			'kondisi_langit'  => $this->petakan_kondisi_langit($kode_cuaca),
			'intensitas_uv'   => null,
			'deskripsi_asli'  => isset($json['weather'][0]['description']) ? $json['weather'][0]['description'] : '',
			'lokasi_terdeteksi' => isset($json['name']) ? $json['name'] : '',
		);
	}

	/**
	 * Memetakan kode cuaca OpenWeather (lihat dokumentasi "Weather Condition
	 * Codes") ke enum kondisi_langit pada tabel data_cuaca SICUAT.
	 */
	private function petakan_kondisi_langit($kode)
	{
		if ($kode >= 200 && $kode < 300) return 'badai';
		if ($kode >= 300 && $kode < 400) return 'hujan_ringan';
		if ($kode >= 500 && $kode < 502) return 'hujan_ringan';
		if ($kode >= 502 && $kode < 504) return 'hujan_sedang';
		if ($kode == 504 || ($kode >= 520 && $kode < 532)) return 'hujan_lebat';
		if ($kode >= 600 && $kode < 700) return 'hujan_ringan';
		if ($kode >= 700 && $kode < 800) return 'berawan';
		if ($kode == 800) return 'cerah';
		if ($kode == 801 || $kode == 802) return 'cerah_berawan';
		if ($kode == 803 || $kode == 804) return 'berawan';

		return 'cerah_berawan';
	}

	/**
	 * Mengambil prakiraan cuaca 5 hari ke depan (endpoint gratis OpenWeather
	 * hanya menyediakan granularitas per 3 jam hingga maksimum 5 hari;
	 * endpoint 7-16 hari memerlukan subscription berbayar "One Call API
	 * 3.0"). Data per-3-jam diagregasi menjadi ringkasan harian: suhu
	 * min/max, rata-rata kelembapan, total estimasi curah hujan, dan
	 * kondisi langit dominan pada siang hari.
	 *
	 * @param float $latitude
	 * @param float $longitude
	 * @return array array('berhasil' => bool, 'data' => array|null, 'pesan' => string)
	 */
	public function ambil_prakiraan($latitude, $longitude)
	{
		if (empty($this->api_key)) {
			return array(
				'berhasil' => false,
				'data'     => null,
				'pesan'    => 'API key OpenWeather belum dikonfigurasi.',
			);
		}

		if (empty($latitude) || empty($longitude)) {
			return array(
				'berhasil' => false,
				'data'     => null,
				'pesan'    => 'Wilayah ini belum memiliki koordinat latitude/longitude.',
			);
		}

		$url = $this->forecast_url . '?' . http_build_query(array(
			'lat'   => $latitude,
			'lon'   => $longitude,
			'appid' => $this->api_key,
			'units' => 'metric',
			'lang'  => 'id',
		));

		$response = $this->kirim_request($url);

		if (!$response['berhasil']) {
			return $response;
		}

		$json = json_decode($response['data'], true);

		if (!isset($json['list']) || !is_array($json['list'])) {
			return array(
				'berhasil' => false,
				'data'     => null,
				'pesan'    => 'Format respons prakiraan tidak sesuai dugaan.',
			);
		}

		return array(
			'berhasil' => true,
			'data'     => $this->agregasi_prakiraan_harian($json['list']),
			'pesan'    => 'Prakiraan 5 hari berhasil diambil dari OpenWeather.',
		);
	}

	/**
	 * Mengelompokkan data per-3-jam menjadi ringkasan per hari kalender.
	 * Kondisi langit yang dipilih sebagai representasi hari tersebut
	 * adalah kondisi pada slot waktu siang (12:00) jika tersedia, atau
	 * kondisi dengan kode cuaca paling parah (mode konservatif untuk
	 * peringatan pertanian) jika slot siang tidak ada.
	 */
	private function agregasi_prakiraan_harian($daftar_slot)
	{
		$per_hari = array();

		foreach ($daftar_slot as $slot) {
			$tanggal = date('Y-m-d', $slot['dt']);

			if (!isset($per_hari[$tanggal])) {
				$per_hari[$tanggal] = array(
					'tanggal'      => $tanggal,
					'suhu_list'    => array(),
					'kelembapan_list' => array(),
					'curah_hujan_total' => 0,
					'kode_cuaca_siang' => null,
					'kode_cuaca_terparah' => 800,
					'angin_list'   => array(),
				);
			}

			$per_hari[$tanggal]['suhu_list'][] = $slot['main']['temp'];
			$per_hari[$tanggal]['kelembapan_list'][] = $slot['main']['humidity'];
			$per_hari[$tanggal]['angin_list'][] = isset($slot['wind']['speed']) ? $slot['wind']['speed'] : 0;

			if (isset($slot['rain']['3h'])) {
				$per_hari[$tanggal]['curah_hujan_total'] += $slot['rain']['3h'];
			}

			$kode_slot = isset($slot['weather'][0]['id']) ? $slot['weather'][0]['id'] : 800;
			$jam_slot = date('H', $slot['dt']);

			if ($jam_slot === '12') {
				$per_hari[$tanggal]['kode_cuaca_siang'] = $kode_slot;
			}

			if ($this->tingkat_keparahan_kode($kode_slot) > $this->tingkat_keparahan_kode($per_hari[$tanggal]['kode_cuaca_terparah'])) {
				$per_hari[$tanggal]['kode_cuaca_terparah'] = $kode_slot;
			}
		}

		$hasil = array();
		foreach ($per_hari as $tanggal => $agregat) {
			$kode_representatif = $agregat['kode_cuaca_siang'] !== null ? $agregat['kode_cuaca_siang'] : $agregat['kode_cuaca_terparah'];

			$hasil[] = array(
				'tanggal'         => $tanggal,
				'suhu_min'        => round(min($agregat['suhu_list']), 1),
				'suhu_max'        => round(max($agregat['suhu_list']), 1),
				'suhu_rata'       => round(array_sum($agregat['suhu_list']) / count($agregat['suhu_list']), 1),
				'kelembapan'      => round(array_sum($agregat['kelembapan_list']) / count($agregat['kelembapan_list'])),
				'curah_hujan'     => round($agregat['curah_hujan_total'], 1),
				'kecepatan_angin' => round((array_sum($agregat['angin_list']) / count($agregat['angin_list'])) * 3.6, 1),
				'kondisi_langit'  => $this->petakan_kondisi_langit($kode_representatif),
			);
		}

		// Hari pertama pada hasil forecast biasanya hari ini yang sudah
		// separuh berjalan; tetap disertakan namun dibatasi maksimum 5 hari
		// kalender sesuai cakupan endpoint gratis.
		return array_slice($hasil, 0, 5);
	}

	/**
	 * Skala keparahan kasar untuk menentukan kondisi paling ekstrem dalam
	 * satu hari ketika slot siang (12:00) tidak tersedia pada data forecast.
	 */
	private function tingkat_keparahan_kode($kode)
	{
		if ($kode >= 200 && $kode < 300) return 5;
		if ($kode >= 500 && $kode < 600) return 4;
		if ($kode >= 300 && $kode < 400) return 3;
		if ($kode >= 600 && $kode < 700) return 3;
		if ($kode >= 700 && $kode < 800) return 2;
		if ($kode == 803 || $kode == 804) return 1;

		return 0;
	}
}
