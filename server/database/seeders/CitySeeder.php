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
            
           
            ['name' => 'Oujda', 'name_ar' => 'وجدة'],
            ["name"=>"Nador","name_ar"=>"الناظور"],
            ["name"=>"Taourirt","name_ar"=>"تاوريرت"],
            ["name"=>"Guercif","name_ar"=>"كريسيف"],
            ["name"=>"Jerada","name_ar"=>"جرادة"],
            ["name"=>"Figuig","name_ar"=>"فكيك"],
            ["name"=>"Berkane","name_ar"=>"بركان"],
            ["name"=>"Driouch","name_ar"=>"دريوش"],
           
            
       
        ];
        foreach ($cities as $data) {
           City::firstOrCreate(["name"=>$data['name']],$data);
        }
    }
}
