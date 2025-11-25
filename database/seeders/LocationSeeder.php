<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Province;
use App\Models\City;
use App\Models\Barangay;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Ensure Pangasinan exists (create if missing)
            $pangasinan = Province::firstOrCreate(['name' => 'Pangasinan']);

            // === DESTRUCTIVE STEP: REMOVE existing cities/barangays for Pangasinan
            // WARNING: this will delete rows in cities and barangays for Pangasinan.
            $cityIds = City::where('province_id', $pangasinan->id)->pluck('id')->toArray();

            if (!empty($cityIds)) {
                // delete barangays belonging to those cities
                Barangay::whereIn('city_id', $cityIds)->delete();
                // delete the cities
                City::whereIn('id', $cityIds)->delete();
            }

            // Helper to create city + barangays
            $createCityWithBarangays = function (string $cityName, array $barangays) use ($pangasinan) {
                $city = City::create([
                    'province_id' => $pangasinan->id,
                    'name' => $cityName,
                ]);

                foreach ($barangays as $brgy) {
                    Barangay::create([
                        'city_id' => $city->id,
                        'name'    => $brgy,
                    ]);
                }

                return $city;
            };

            // === Allowed municipalities + official barangay lists ===
            // BINALONAN
            $createCityWithBarangays('Binalonan', [
                'Balangobong','Bued','Bugayong','Camangaan','Canarvacanan','Capas','Cili','Dumayat',
                'Linmansangan','Mangcasuy','Moreno','Pasileng Norte','Pasileng Sur','Poblacion',
                'San Felipe Central','San Felipe Sur','San Pablo','Santa Catalina','Santa Maria Norte',
                'Santiago','Santo Niño','Sumabnit','Tabuyoc','Vacante'
            ]);

            // LAOAC
            $createCityWithBarangays('Laoac', [
                'Anis','Balligi','Banuar','Botigue','Caaringayan','Cabilaoan','Cabulalaan','Calaoagan',
                'Calmay','Camiling','Camino','Capangpangan','Carosucan','Centro (Poblacion)','Cuyapo',
                'D. Alarcio','Guigliong','Manare','Marao','Naisan','Palsi','Sicmil'
            ]);

            // MANAOAG
            $createCityWithBarangays('Manaoag', [
                'Babasit','Baguinay','Baritao','Bisal','Bucao','Cabanbanan','Calaocan','Inamotan',
                'Lelemaan','Licsi','Lipit Norte','Lipit Sur','Matulong','Mermer','Nalsian','Oraan East',
                'Oraan West','Pantal','Pao','Parian','Poblacion','Pugaro','San Ramon','Santa Ines',
                'Sapang','Tebuel'
            ]);

            // POZORRUBIO
            $createCityWithBarangays('Pozorrubio', [
                'Alipangpang','Amagbagan','Balacag','Banding','Bantugan','Batakil','Bobonan','Buneg',
                'Cablong','Castaño','Dilan','Don Benito','Haway','Imbalbalatong','Inoman','Laoac',
                'Maambal','Malasin','Malokiat','Manaol','Nama','Nantangalan','Palacpalac','Poblacion',
                'Pugaro','San Roque','San Vicente','Santo Niño','Suyo','Tuao','Uson','Vizcay'
            ]);

            // URDANETA CITY
            $createCityWithBarangays('Urdaneta City', [
                'Anonas','Bactad East','Bactad West','Balacag','Balangobong','Bayaoas','Bolaoen','Cabaruan',
                'Cabuloan','Camanang','Camantiles','Cayambanan','Concepcion','Consolacion','Dilan Paurido',
                'Dr. Pedro T. Orata','Labit Proper','Labit West','Labit East','Macalong','Mabanogbog',
                'Magsaysay','Nancalobasaan','Nancamaliran East','Nancamaliran West','Nancayasan',
                'Palina East','Palina West','Pedro T. Orata (Dr. P. T. Orata)','Poblacion','Santo Domingo',
                'Santa Lucia','San Vicente'
            ]);

            // VILLASIS
            $createCityWithBarangays('Villasis', [
                'Amamperez','Bacag','Barangobong','Barraca','Capulaan','Caramutan','La Paz','Labit',
                'Lipay','Lomboy','Piaz','Puelay','San Blas','San Nicolas','Tombod','Unzad',
                'Zone I','Zone II','Zone III','Zone IV','Poblacion'
            ]);

            // ASINGAN
            $createCityWithBarangays('Asingan', [
                'Ariston East','Ariston West','Bantog','Baro','Bobonan','Cabalitian','Calepaan',
                'Carosucan Norte','Carosucan Sur','Coldit','Domanpot','Dupac','Macalong','Palaris',
                'Poblacion East','Poblacion West','San Vicente Este','San Vicente Weste','Sanchez',
                'Sobol','Toboy'
            ]);

            // ROSALES
            $createCityWithBarangays('Rosales', [
                'Baligas','Bolosan','Cabuan','Cabaruan','Calmay','Culilang','Guiset','Lucero','Poblacion',
                'San Gregorio','San Jose','Sanchez','Santo Tomas','Velasco','Banaoang','Burgos','Gulang-Gulang',
                'Mabini','Malingin','Matalin','Pogon'
            ]);
        }); // end transaction
    }
}
