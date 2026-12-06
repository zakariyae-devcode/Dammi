<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities=[
            
            ['name' => 'Casablanca', 'name_ar' => 'الدار البيضاء'],
            ['name' => 'Rabat', 'name_ar' => 'الرباط'],
            ['name' => 'Marrakech', 'name_ar' => 'مراكش'],
            ['name' => 'Fès', 'name_ar' => 'فاس'],
            ['name' => 'Tanger', 'name_ar' => 'طنجة'],
            ['name' => 'Agadir', 'name_ar' => 'أكادير'],
            ['name' => 'Meknès', 'name_ar' => 'مكناس'],
            ['name' => 'Oujda', 'name_ar' => 'وجدة'],
            ["name"=>'Taourirt','name_ar'=>'تاوريرت'],
            ['name' => 'Kenitra', 'name_ar' => 'القنيطرة'],
            ['name' => 'Tétouan', 'name_ar' => 'تطوان'],
            ['name' => 'Salé', 'name_ar' => 'سلا'],
            ['name' => 'Nador', 'name_ar' => 'الناظور'],
            ['name' => 'Safi', 'name_ar' => 'آسفي'],
            ['name' => 'El Jadida', 'name_ar' => 'الجديدة'],
            ['name' => 'Béni Mellal', 'name_ar' => 'بني ملال'],
            ['name' => 'Taza', 'name_ar' => 'تازة'],
            ['name' => 'Laâyoune', 'name_ar' => 'العيون'],
            ['name' => 'Dakhla', 'name_ar' => 'الداخلة'],
            ['name' => 'Ouarzazate', 'name_ar' => 'ورزازات'],
            ['name' => 'Ifrane', 'name_ar' => 'إفران'],
            ['name' => 'Essaouira', 'name_ar' => 'الصويرة'],
            ['name' => 'Tiznit', 'name_ar' => 'تزنيت'],
            ['name' => 'Settat', 'name_ar' => 'سطات'],
            ['name' => 'Khouribga', 'name_ar' => 'خريبكة'],
            ['name' => 'Ksar El Kebir', 'name_ar' => 'القصر الكبير'],
            ['name' => 'Larache', 'name_ar' => 'العرائش'],
            ['name' => 'Sidi Kacem', 'name_ar' => 'سيدي قاسم'],
            ['name' => 'Guelmim', 'name_ar' => 'كلميم'],
            ['name' => 'Kénitra', 'name_ar' => 'القنيطرة'],
            ['name' => 'Tétouan', 'name_ar' => 'تطوان'],
            ['name' => 'Salé', 'name_ar' => 'سلا'],
            ['name' => 'Nador', 'name_ar' => 'الناظور'],
            ['name' => 'Safi', 'name_ar' => 'آسفي'],
            ['name' => 'El Jadida', 'name_ar' => 'الجديدة'],
            ['name' => 'Béni Mellal', 'name_ar' => 'بني ملال'],
            ['name' => 'Taza', 'name_ar' => 'تازة'],
            ['name' => 'Laâyoune', 'name_ar' => 'العيون'],
            ['name' => 'Dakhla', 'name_ar' => 'الداخلة'],
            ['name' => 'Ouarzazate', 'name_ar' => 'ورزازات'],
            ['name' => 'Ifrane', 'name_ar' => 'إفران'],
            ['name' => 'Essaouira', 'name_ar' => 'الصويرة'],
            ['name' => 'Tiznit', 'name_ar' => 'تزنيت'],
            ['name' => 'Settat', 'name_ar' => 'سطات'],
            ['name' => 'Khouribga', 'name_ar' => 'خريبكة'],
            ['name' => 'Ksar El Kebir', 'name_ar' => 'القصر الكبير'],
            ['name' => 'Larache', 'name_ar' => 'العرائش'],
            ['name' => 'Sidi Kacem', 'name_ar' => 'سيدي قاسم'],
            ['name' => 'Guelmim', 'name_ar' => 'كلميم'],
            ['name' => 'Tanger-Assilah', 'name_ar' => 'طنجة أصيلة'],
            ['name' => 'Oued Zem', 'name_ar' => 'واد زم'],
            ['name' => 'Berkane', 'name_ar' => 'بركان'],
            ['name' => 'Sidi Ifni', 'name_ar' => 'سيدي إفني'],
            ['name' => 'Tahla', 'name_ar' => 'طاهلة'],
            ['name' => 'Azrou', 'name_ar' => 'أزرو'],
            ['name' => 'Boujdour', 'name_ar' => 'بوجدور'],
            ['name' => 'Tan-Tan', 'name_ar' => 'طانطان'],
            ['name' => 'Midelt', 'name_ar' => 'ميدلت'],
            ['name' => 'Zagora', 'name_ar' => 'زاكورة'],
            ['name' => 'Sefrou', 'name_ar' => 'صفرو'],
            ['name' => 'Tafraout', 'name_ar' => 'تافراوت'],
            ['name' => 'Chefchaouen', 'name_ar' => 'شفشاون'],
            ['name' => 'Ouarzazate', 'name_ar' => 'ورزازات'],
            ['name' => 'Tinghir', 'name_ar' => 'تنغير'],
            ['name' => 'Errachidia', 'name_ar' => 'الرشيدية'],
            ['name' => 'Boulemane', 'name_ar' => 'بولمان'],
            ['name' => 'Sidi Bennour', 'name_ar' => 'سيدي بنور'],
            ['name' => 'Taza', 'name_ar' => 'تازة'],
            ['name' => 'Benslimane', 'name_ar' => 'بن سليمان'],
            ['name' => 'Khénifra', 'name_ar' => 'خنيفرة'],
            ['name' => 'Sidi Slimane', 'name_ar' => 'سيدي سليمان'],
            ['name' => 'Oulad Teima', 'name_ar' => 'أولاد تايمة'],
            ['name' => 'Tiflet', 'name_ar' => 'تيفلت'],
            ['name' => 'Sidi Yahya El Gharb', 'name_ar' => 'سيدي يحيى الغرب'],
            ['name' => 'Aït Melloul', 'name_ar' => 'أيت ملول'],
            ['name' => 'Tahla', 'name_ar' => 'طاهلة'],
            ['name' => 'Beni Ansar', 'name_ar' => 'بني أنصار'],
            ['name' => 'Oulad Ayad', 'name_ar' => 'أولاد أعياد'],
            
            
        ];
        foreach ($cities as $data) {
           City::firstOrCreate(["name"=>$data['name']],$data);
        }
    }
}
