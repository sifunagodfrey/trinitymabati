<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeedKenyaCountyLocations extends Seeder
{
    /**
     * Seed additional delivery locations across all 47 Kenyan counties.
     *
     * Existing town records are preserved. Locations are inserted only when
     * the same name does not already exist under the relevant county.
     */
    public function run(): void
    {
        // County names match the current su_counties records in the supplied database dump.
        $locations = [
            'Mombasa' => ['Nyali', 'Bamburi', 'Likoni', 'Changamwe', 'Mtwapa', 'Kisauni', 'Shanzu', 'Mikindani', 'Tudor', 'Miritini'],
            'Kwale' => ['Ukunda', 'Diani', 'Msambweni', 'Lunga Lunga', 'Shimba Hills', 'Kinango', 'Lungalunga', 'Tiwi', 'Gazi', 'Mackinnon Road'],
            'Kilifi' => ['Malindi', 'Mtwapa', 'Mariakani', 'Matsangoni', 'Watamu', 'Ganze', 'Bamba', 'Kaloleni', 'Rabai', 'Vipingo', 'Mnarani', 'Mavueni'],
            'Tana River' => ['Garsen', 'Bura', 'Madogo', 'Bangale', 'Kipini', 'Wenje', 'Ngao', 'Mnazini'],
            'Lamu' => ['Mpeketoni', 'Witu', 'Hindi', 'Faza', 'Mokowe', 'Kiunga', 'Kizingitini', 'Amu'],
            'Taita Taveta' => ['Mwatate', 'Taveta', 'Wundanyi', 'Mackinnon Road', 'Maungu', 'Moshi', 'Maktau', 'Voi'],
            'Garissa' => ['Dadaab', 'Bura East', 'Modogashe', 'Masalani', 'Ijara', 'Balambala', 'Bodhai', 'Liboi', 'Lagdera'],
            'Wajir' => ['Habaswein', 'Buna', 'Griftu', 'Giriftu', 'Tarbaj', 'Eldas', 'Bute', 'Diff', 'Arbajahan', 'Leheley'],
            'Mandera' => ['El Wak', 'Rhamu', 'Takaba', 'Banisa', 'Lafey', 'Kutulo', 'Bur Abor', 'Arabia'],
            'Marsabit' => ['Moyale', 'Sololo', 'Laisamis', 'North Horr', 'Loiyangalani', 'Turbi', 'Kargi', 'Kalacha', 'Maikona'],
            'Isiolo' => ['Merti', 'Garbatulla', 'Kinna', 'Oldonyiro', 'Sericho', 'Ngaremara', 'Archers Post'],
            'Meru' => ['Maua', 'Nkubu', 'Timau', 'Mikinduri', 'Nanyuki Road', 'Kianjai', 'Laare', 'Mitunguu', 'Kibirichia', 'Ruiri', 'Kiirua'],
            'Tharaka Nithi' => ['Chogoria', 'Marimanti', 'Kathwana', 'Mitheru', 'Gatunga', 'Chiakariga', 'Mukothima'],
            'Embu' => ['Runyenjes', 'Siakago', 'Ishiara', 'Kiritiri', 'Manyatta', 'Kangaru', 'Kianjokoma', 'Gachoka', 'Mwea'],
            'Kitui' => ['Mwingi', 'Mutomo', 'Kisasi', 'Kabati', 'Kwa Vonza', 'Zombe', 'Ikutha', 'Kyuso', 'Tseikuru', 'Kanyangi'],
            'Machakos' => ['Athi River', 'Mlolongo', 'Kangundo', 'Tala', 'Matuu', 'Masii', 'Kithimani', 'Kathiani', 'Kalama', 'Joska', 'Syokimau', 'Mitaboni'],
            'Makueni' => ['Makindu', 'Kibwezi', 'Mtito Andei', 'Sultan Hamud', 'Emali', 'Kathonzweni', 'Kikima', 'Nunguni', 'Wote', 'Nguu'],
            'Nyandarua' => ['Engineer', 'Njabini', 'Ndaragwa', 'Kinangop', 'Miharati', 'Gatimu', 'Githioro', 'Ol Joro Orok', 'Shamata', 'Magumu'],
            'Nyeri' => ['Karatina', 'Othaya', 'Mukurwe-ini', 'Mweiga', 'Naro Moru', 'Kiganjo', 'Chaka', 'Gatitu', 'Endarasha', 'Ruring\'u'],
            'Kirinyaga' => ['Kutus', 'Sagana', 'Wang\'uru', 'Kagio', 'Kianyaga', 'Kerugoya', 'Baricho', 'Kimbimbi', 'Tebere'],
            'Murang\'a' => ['Kenol', 'Kangema', 'Kandara', 'Maragua', 'Sabasaba', 'Makuyu', 'Kiriaini', 'Gatanga', 'Githumu', 'Kiriani', 'Kahuro'],
            'Kiambu' => ['Thika', 'Ruiru', 'Juja', 'Kikuyu', 'Limuru', 'Lari', 'Githunguri', 'Karuri', 'Kiambu', 'Wangige', 'Kinoo', 'Kahawa Sukari', 'Kahawa Wendani', 'Ruaka', 'Gatundu'],
            'Turkana' => ['Kakuma', 'Lokichogio', 'Lokichar', 'Lodwar', 'Kalokol', 'Kainuk', 'Lokitaung', 'Nadapal', 'Nakwamekwi'],
            'West Pokot' => ['Makutano', 'Chepareria', 'Alale', 'Sigor', 'Ortum', 'Lelan', 'Kacheliba', 'Kapenguria'],
            'Samburu' => ['Archer\'s Post', 'Wamba', 'Baragoi', 'Suguta Marmar', 'South Horr', 'Maralal', 'Lodokejek', 'Waso'],
            'Trans Nzoia' => ['Kiminini', 'Endebess', 'Kachibora', 'Saboti', 'Kwanza', 'Maili Saba', 'Sikhendu', 'Matisi', 'Kitale'],
            'Uasin Gishu' => ['Turbo', 'Burnt Forest', 'Moi\'s Bridge', 'Matunda', 'Kesses', 'Ziwa', 'Ainabkoi', 'Cheptiret', 'Kapseret', 'Kimumu', 'Langas', 'Pioneer', 'Huruma'],
            'Elgeyo Marakwet' => ['Kapsowar', 'Tambach', 'Chebiemit', 'Fluorspar', 'Chepkorio', 'Soy North', 'Chesoi', 'Arror', 'Kaptarakwa', 'Iten'],
            'Nandi' => ['Ndalat', 'Kilibwoni', 'Mosoriot', 'Kabiyet', 'Lessos', 'Kobujoi', 'Baraton', 'Chepterwai', 'Kaptumo', 'Chemelil'],
            'Baringo' => ['Eldama Ravine', 'Marigat', 'Mogotio', 'Kabartonjo', 'Tenges', 'Chemolingot', 'Kimalel', 'Kampi ya Samaki', 'Ravine'],
            'Laikipia' => ['Nanyuki', 'Nyahururu', 'Rumuruti', 'Doldol', 'Naro Moru', 'Kinamba', 'Sipili', 'Wiyumiririe', 'Matanya', 'Tigithi'],
            'Nakuru' => ['Naivasha', 'Gilgil', 'Molo', 'Njoro', 'Rongai', 'Bahati', 'Mai Mahiu', 'Subukia', 'Elburgon', 'Kuresoi', 'Dundori', 'Salgaa', 'Kabarak'],
            'Narok' => ['Kilgoris', 'Ololulunga', 'Suswa', 'Ntulele', 'Mulot', 'Lolgorian', 'Emurua Dikirr', 'Nairagie Enkare', 'Ewaso Ngiro', 'Mara Rianta'],
            'Kajiado' => ['Ngong', 'Kitengela', 'Ongata Rongai', 'Kiserian', 'Isinya', 'Namanga', 'Ilbisil', 'Loitokitok', 'Mashuru', 'Rombo', 'Magadi', 'Kimana'],
            'Kericho' => ['Litein', 'Londiani', 'Kipkelion', 'Kedowa', 'Kabianga', 'Fort Ternan', 'Kapkatet', 'Sosiot', 'Kiptere', 'Ainamoi'],
            'Bomet' => ['Sotik', 'Longisa', 'Mulot', 'Litein', 'Sigor', 'Chebunyo', 'Kaplong', 'Mogogosiek', 'Tenwek', 'Chepalungu'],
            'Kakamega' => ['Mumias', 'Butere', 'Shinyalu', 'Shisiru', 'Lugari', 'Malava', 'Navakholo', 'Khayega', 'Ikolomani', 'Lirhanda', 'Kakamega'],
            'Vihiga' => ['Luanda', 'Chavakali', 'Mbale', 'Majengo', 'Kaimosi', 'Hamisi', 'Serem', 'Gambogi', 'Ebuyangu'],
            'Bungoma' => ['Webuye', 'Kimilili', 'Chwele', 'Sirisia', 'Malakisi', 'Kanduyi', 'Tongaren', 'Bumula', 'Naitiri', 'Mihuu', 'Misikhu'],
            'Busia' => ['Malaba', 'Nambale', 'Port Victoria', 'Funyula', 'Butula', 'Bumala', 'Amukura', 'Budalangi', 'Matayos', 'Sio Port'],
            'Siaya' => ['Bondo', 'Ugunja', 'Yala', 'Usenge', 'Ndori', 'Siaya', 'Aram', 'Akala', 'Rarieda', 'Wagai'],
            'Kisumu' => ['Ahero', 'Muhoroni', 'Awasi', 'Maseno', 'Kombewa', 'Chemelil', 'Katito', 'Pap Onditi', 'Kisian', 'Miwani'],
            'Homa Bay' => ['Oyugis', 'Kendu Bay', 'Mbita', 'Ndhiwa', 'Rodi Kopany', 'Sindo', 'Kosele', 'Lambwe', 'Rangwe', 'Suba'],
            'Migori' => ['Awendo', 'Rongo', 'Kehancha', 'Isebania', 'Macalder', 'Sori', 'Uriri', 'Muhuru Bay', 'Nyatike'],
            'Kisii' => ['Ogembo', 'Suneka', 'Keroka', 'Nyamache', 'Marani', 'Tabaka', 'Kenyenya', 'Mosocho', 'Masimba', 'Etago'],
            'Nyamira' => ['Keroka', 'Nyansiongo', 'Ekerenyo', 'Magombo', 'Manga', 'Nyamaiya', 'Gesima', 'Miruka'],
            'Nairobi' => ['Westlands', 'Kilimani', 'Lavington', 'Karen', 'Lang\'ata', 'Kibera', 'South B', 'South C', 'Embakasi', 'Donholm', 'Buruburu', 'Kasarani', 'Roysambu', 'Kahawa', 'Githurai', 'Runda', 'Ruai', 'Umoja', 'Eastleigh', 'Industrial Area', 'Parklands', 'Kileleshwa', 'Dagoretti', 'Rongai'],
        ];

        $now = now();

        foreach ($locations as $countyName => $townNames) {
            // Resolve IDs dynamically so the seeder does not depend on town IDs or insertion order.
            $countyId = DB::table('su_counties')
                ->where('name', $countyName)
                ->value('id');

            if (!$countyId) {
                continue;
            }

            foreach ($townNames as $townName) {
                // Keep existing locations and delivery-pricing references intact.
                $exists = DB::table('su_towns')
                    ->where('county_id', $countyId)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($townName)])
                    ->exists();

                if (!$exists) {
                    DB::table('su_towns')->insert([
                        'county_id' => $countyId,
                        'name' => $townName,
                        'created_at' => $now,
                    ]);
                }
            }
        }
    }
}

/*
 * Location data references:
 * - Kenya Law, County Governments Act, Third Schedule (county headquarters):
 *   https://kenyalaw.org/akn/ke/act/2012/17
 * - Kenya National Bureau of Statistics, 2019 Kenya Population and Housing
 *   Census, Volume II, Table 2.5 (urban centres by county):
 *   https://www.knbs.or.ke/wp-content/uploads/2023/09/2019-Kenya-population-and-Housing-Census-Volume-2-Distribution-of-Population-by-Administrative-Units.pdf
 * - KNBS 2019 Census Atlas, county codes and administrative geography:
 *   https://www.knbs.or.ke/wp-content/uploads/2025/11/2019-KPHC-Atlas-Reference-Maps.pdf
 *
 * The dataset combines census urban centres, county headquarters and commonly
 * recognised townships/settlements and Nairobi neighbourhoods. It is intended
 * as a practical delivery-area list, not a legal gazetteer or exhaustive list
 * of every village. Verify exact delivery coverage and pricing operationally.
 */
