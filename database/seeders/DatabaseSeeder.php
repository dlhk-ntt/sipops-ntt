<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Desa;
use App\Models\User;
use App\Models\AppInfo;
use App\Models\Kabkota;
use App\Models\ItemUnit;
use App\Models\Provinsi;
use App\Models\PSScheme;
use App\Models\Dashboard;
use App\Models\Kecamatan;
use App\Models\KupsClass;
use App\Models\Kelembagaan;
use App\Models\ReferenceData;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Provinsi::create([
        //     'name' => 'Nanggroe Aceh Darussalam',
        //     'capital' => 'Banda Aceh',
        //     'kode_prov' => 11,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sumatra Utara',
        //     'capital' => 'Medan',
        //     'kode_prov' => 12,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sumatra Barat',
        //     'capital' => 'Padang',
        //     'kode_prov' => 13,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Riau',
        //     'capital' => 'Pekanbaru',
        //     'kode_prov' => 14,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Jambi',
        //     'capital' => 'Jambi',
        //     'kode_prov' => 15,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sumatra Selatan',
        //     'capital' => 'Palembang',
        //     'kode_prov' => 16,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Bengkulu',
        //     'capital' => 'Bengkulu',
        //     'kode_prov' => 17,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Lampung',
        //     'capital' => 'Bandar Lampung',
        //     'kode_prov' => 18,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kepulauan Bangka Belitung',
        //     'capital' => 'Pangkalpinang',
        //     'kode_prov' => 19,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kepulauan Riau',
        //     'capital' => 'Tanjungpinang',
        //     'kode_prov' => 21,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'DKI Jakarta',
        //     'capital' => '',
        //     'kode_prov' => 31,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Jawa Barat',
        //     'capital' => 'Bandung',
        //     'kode_prov' => 32,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Jawa Tengah',
        //     'capital' => 'Semarang',
        //     'kode_prov' => 33,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'DI Yogyakarta',
        //     'capital' => 'Yogyakarta',
        //     'kode_prov' => 34,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Jawa Timur',
        //     'capital' => 'Surabaya',
        //     'kode_prov' => 35,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Banten',
        //     'capital' => 'Serang',
        //     'kode_prov' => 36,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Bali',
        //     'capital' => 'Denpasar',
        //     'kode_prov' => 51,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Nusa Tenggara Barat',
        //     'capital' => 'Mataram',
        //     'kode_prov' => 52,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Nusa Tenggara Timur',
        //     'capital' => 'Kupang',
        //     'kode_prov' => 53,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kalimantan Barat',
        //     'capital' => 'Pontianak',
        //     'kode_prov' => 61,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kalimantan Tengah',
        //     'capital' => 'Palangka Raya',
        //     'kode_prov' => 62,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kalimantan Selatan',
        //     'capital' => 'Banjarbaru',
        //     'kode_prov' => 63,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kalimantan Timur',
        //     'capital' => 'Samarinda',
        //     'kode_prov' => 64,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Kalimantan Utara',
        //     'capital' => 'Tanjung Selor',
        //     'kode_prov' => 65,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sulawesi Utara',
        //     'capital' => 'Manado',
        //     'kode_prov' => 71,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sulawesi Tengah',
        //     'capital' => 'Palu',
        //     'kode_prov' => 72,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sulawesi Selatan',
        //     'capital' => 'Makassar',
        //     'kode_prov' => 73,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sulawesi Tenggara',
        //     'capital' => 'Kendari',
        //     'kode_prov' => 74,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Gorontalo',
        //     'capital' => 'Gorontalo',
        //     'kode_prov' => 75,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Sulawesi Barat',
        //     'capital' => 'Mamuju',
        //     'kode_prov' => 76,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Maluku',
        //     'capital' => 'Ambon',
        //     'kode_prov' => 81,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Maluku Utara',
        //     'capital' => 'Sofifi',
        //     'kode_prov' => 82,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Papua',
        //     'capital' => 'Jayapura',
        //     'kode_prov' => 94,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Papua Barat',
        //     'capital' => 'Manokwari',
        //     'kode_prov' => 91,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Papua Selatan',
        //     'capital' => 'Merauke',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Papua Tengah',
        //     'capital' => 'Nabire',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Papua Pegunungan',
        //     'capital' => 'Wamena',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Provinsi::create([
        //     'name' => 'Papua Barat Daya',
        //     'capital' => 'Sorong',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // Kabkota::create([
        //     'name' => 'Alor',
        //     'capital' => 'Kalabahi',
        //     'capital_lat' => -8.221319684143864,
        //     'capital_long' => 124.53838185817358,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 7,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Belu',
        //     'capital' => 'Atambua',
        //     'capital_lat' => -9.10625530801586,
        //     'capital_long' => 124.88866155702271,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 6,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Ende',
        //     'capital' => 'Ende',
        //     'capital_lat' => -8.844218821582544,
        //     'capital_long' => 121.64344690210214,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 11,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Flores Timur',
        //     'capital' => 'Larantuka',
        //     'capital_lat' => -8.325990872531463,
        //     'capital_long' => 122.99367222652108,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 9,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Kupang',
        //     'capital' => 'Oelamasi',
        //     'capital_lat' => -10.080252764658525,
        //     'capital_long' => 123.86953170154999,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 3,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Lembata',
        //     'capital' => 'Lewoleba',
        //     'capital_lat' => -8.374270718876446,
        //     'capital_long' => 123.41882761192312,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 8,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Malaka',
        //     'capital' => 'Betun',
        //     'capital_lat' => -9.568759725215443,
        //     'capital_long' => 124.90178655446522,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 5321,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Manggarai',
        //     'capital' => 'Ruteng',
        //     'capital_lat' => -8.610074650799916,
        //     'capital_long' => 120.46613426148957,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 13,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Manggarai Barat',
        //     'capital' => 'Labuan Bajo',
        //     'capital_lat' => -8.493034136965534,
        //     'capital_long' => 119.88827670912451,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 15,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Manggarai Timur',
        //     'capital' => 'Borong',
        //     'capital_lat' => -8.814506977794991,
        //     'capital_long' => 120.60796197488088,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 19,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Nagekeo',
        //     'capital' => 'Mbay',
        //     'capital_lat' => -8.567214703388814,
        //     'capital_long' => 121.26358528151252,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 18,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Ngada',
        //     'capital' => 'Bajawa',
        //     'capital_lat' => -8.785567416726082,
        //     'capital_long' => 120.97088935241203,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 12,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Rote Ndao',
        //     'capital' => 'Baa',
        //     'capital_lat' => -10.737326190647352,
        //     'capital_long' => 123.03491592394346,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 14,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Sabu Raijua',
        //     'capital' => 'Seba',
        //     'capital_lat' => -10.457100039823132,
        //     'capital_long' => 121.87659831971325,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 5320,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Sikka',
        //     'capital' => 'Maumere',
        //     'capital_lat' => -8.61981732824458,
        //     'capital_long' => 122.22075973909529,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 10,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Sumba Barat',
        //     'capital' => 'Waikabubak',
        //     'capital_lat' => -9.631723446667365,
        //     'capital_long' => 119.41203548720881,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 1,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Sumba Barat Daya',
        //     'capital' => 'Tambolaka',
        //     'capital_lat' => -9.428454585975103,
        //     'capital_long' => 119.23843826523171,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 17,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Sumba Tengah',
        //     'capital' => 'Waibakul',
        //     'capital_lat' => -9.622120850808471,
        //     'capital_long' => 119.60086458614256,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 16,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Sumba Timur',
        //     'capital' => 'Waingapu',
        //     'capital_lat' => -9.649996204487863,
        //     'capital_long' => 120.26672435777982,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 2,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Timor Tengah Selatan',
        //     'capital' => 'Soe',
        //     'capital_lat' => -9.872592419947793,
        //     'capital_long' => 124.30314737005176,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 4,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Timor Tengah Utara',
        //     'capital' => 'Kefamenanu',
        //     'capital_lat' => -9.44860882894892,
        //     'capital_long' => 124.4766628470046,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 5,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kabkota::create([
        //     'name' => 'Kota Kupang',
        //     'capital' => 'Kupang',
        //     'capital_lat' => -10.163595278676283,
        //     'capital_long' => 123.60084385287729,
        //     'provinsi_id' => 19,
        //     'kode_prov' => 53,
        //     'kode_kabkota' => 71,
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // PSScheme::create([
        //     'name' => 'HD',
        //     'description' => 'Hutan Desa',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'HKm',
        //     'description' => 'Hutan Kemasyarakatan',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'HTR',
        //     'description' => 'Hutan Tanaman Rakyat',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'Kemitraan Kehutanan',
        //     'description' => 'Kemitraan Kehutanan',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'Kemitraan Konservasi',
        //     'description' => 'Kemitraan Konservasi',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'KK',
        //     'description' => 'KK',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'Kulin KK',
        //     'description' => 'Kulin KK',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // PSScheme::create([
        //     'name' => 'HA',
        //     'description' => 'Hutan Adat',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // Kelembagaan::create([
        //     'name' => 'Gapoktan',
        //     'description' => 'Gapoktan',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'HKM',
        //     'description' => 'HKM',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'Kelompok Masyarakat Pelestari Hutan',
        //     'description' => 'Kelompok Masyarakat Pelestari Hutan',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'Koperasi Tani',
        //     'description' => 'Koperasi Tani',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'KSU',
        //     'description' => 'KSU',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'KT',
        //     'description' => 'KT',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'KTH',
        //     'description' => 'KTH',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'KWT',
        //     'description' => 'KWT',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'LD',
        //     'description' => 'LD',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // Kelembagaan::create([
        //     'name' => 'LPHD',
        //     'description' => 'LPHD',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // KupsClass::create([
        //     'name' => 'Platinum',
        //     'description' => 'Platinum',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // KupsClass::create([
        //     'name' => 'Gold',
        //     'description' => 'Gold',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // KupsClass::create([
        //     'name' => 'Silver',
        //     'description' => 'Silver',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // KupsClass::create([
        //     'name' => 'Blue',
        //     'description' => 'Blue',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // ReferenceData::create([
        //     'table_name' => 'provinsis',
        //     'name' => 'Provinsi',
        //     'url' => '/admin/provinsi',
        //     'icon' => 'fa-map-pin',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'kabkotas',
        //     'name' => 'Kabupaten/Kota',
        //     'url' => '/admin/kabkota',
        //     'icon' => 'fa-city',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'categories',
        //     'name' => 'Kategori',
        //     'url' => '/admin/category',
        //     'icon' => 'fa-list-ul',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'kps_groups',
        //     'name' => 'Kelompok KPS',
        //     'url' => '/admin/kpsgroup',
        //     'icon' => 'fa-address-card',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'p_s_schemes',
        //     'name' => 'Skema Perhutanan Sosial',
        //     'url' => '/admin/psscheme',
        //     'icon' => 'fa-tree',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'kelembagaans',
        //     'name' => 'Kelembagaan',
        //     'url' => '/admin/kelembagaan',
        //     'icon' => 'fa-users',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'kups_classes',
        //     'name' => 'Kelas KUPS',
        //     'url' => '/admin/kupsclass',
        //     'icon' => 'fa-star',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ReferenceData::create([
        //     'table_name' => 'item_units',
        //     'name' => 'Satuan Barang',
        //     'url' => '/admin/unit',
        //     'icon' => 'fa-file',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // ItemUnit::create([
        //     'code' => 'bks',
        //     'name' => 'Bungkus',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'btg',
        //     'name' => 'Batang',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'btl',
        //     'name' => 'Botol',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'dus',
        //     'name' => 'Dus',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'gln',
        //     'name' => 'Galon',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'gr',
        //     'name' => 'Gram',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'ikt',
        //     'name' => 'Ikat',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'kg',
        //     'name' => 'Kilogram',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'ktg',
        //     'name' => 'Kantung',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'kuin',
        //     'name' => 'Kuintal',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'lbr',
        //     'name' => 'Lembar',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'ltr',
        //     'name' => 'Liter',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'pack',
        //     'name' => 'Pack',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'pch',
        //     'name' => 'Pouch',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'sach',
        //     'name' => 'Sachet',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);
        // ItemUnit::create([
        //     'code' => 'ton',
        //     'name' => 'Ton',
        //     'created_by' => 'system',
        //     'modified_by' => 'system'
        // ]);

        // AppInfo::create([
        //     'code' => 'SIPS',
        //     'name' => 'Sistem Informasi Perhutanan Sosial',
        //     'description' => 'Sistem Informasi Perhutanan Sosial untuk provinsi Nusa Tenggara Timur',
        //     'logo' => '',
        //     'phone' => '',
        //     'whatsapp' => '',
        //     'email' => '',
        //     'instagram' => '',
        //     'facebook' => '',
        //     'twitter' => '',
        //     'youtube' => '',
        //     'tiktok' => '',
        //     'guide_mp4' => '',
        //     'guide_pdf' => '',
        //     'created_by' => 'system',
        //     'modified_by' => 'system',
        // ]);

        // Dashboard::create([
        //     'carousel' => '[]',
        //     'chart' => '[]',
        //     'article' => '[]',
        //     'created_by' => 'system',
        //     'modified_by' => 'system',
        // ]);

        // Kecamatan::create(['name' => '', 'kabkota_id' => , 'created_by' => 'system', 'modified_by' => 'system']);
        
        // Desa::create(['name' => '', 'kecamatan_id' => , 'created_by' => 'system', 'modified_by' => 'system']);

        // User::create([
        //     'id' => '9999',
        //     'username' => 'visitor',
        //     'name' => 'Visitor',
        //     'email' => 'visitor@anu.com',
        //     'phone_no' => '12345678',
        //     'password' => '-',
        //     'role' => 'visitor',
        //     'created_by' => 'system',
        //     'modified_by' => 'system',
        // ]);
        $this->call(AppInfosTableSeeder::class);
        $this->call(CategoriesTableSeeder::class);
        $this->call(DashboardsTableSeeder::class);
        $this->call(DesasTableSeeder::class);
        $this->call(ItemUnitsTableSeeder::class);
        $this->call(KabkotasTableSeeder::class);
        $this->call(KecamatansTableSeeder::class);
        $this->call(KelembagaansTableSeeder::class);
        $this->call(KupsClassesTableSeeder::class);
        $this->call(PSSchemesTableSeeder::class);
        $this->call(ProvinsisTableSeeder::class);
        $this->call(ReferenceDataTableSeeder::class);
        $this->call(UsersTableSeeder::class);
    }
}
