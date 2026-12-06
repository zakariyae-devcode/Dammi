<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hospital;
use App\Models\City;
class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cityId=City::query()->value('id');
        $hospitals=[
            ['name'=>'Hospital 1','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 2','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 3','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 4','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 5','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 6','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 7','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 8','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 9','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 10','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 11','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 12','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 13','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 14','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 15','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 16','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 17','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 18','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 19','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 20','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 21','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 22','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 23','city_id'=>$cityId,"phone"=>"123456789","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 24','city_id'=>$cityId,"phone"=>"123456789","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 25','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 27','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 28','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 29','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 30','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 31','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],
            ['name'=>'Hospital 32','city_id'=>$cityId,"phone"=>"1234567890","address"=>"123 Main St","latitude"=>40.7128,"longitude"=>-74.0060],

        ];
        foreach($hospitals as $data){
            Hospital::firstOrCreate(["name"=>$data['name']],$data);
        }
    }
}
