<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'Ariyalur',
            'Chengalpattu',
            'Chennai',
            'Coimbatore',
            'Cuddalore',
            'Dharmapuri',
            'Dindigul',
            'Erode',
            'Kallakurichi',
            'Kancheepuram',
            'Karur',
            'Krishnagiri',
            'Madurai',
            'Mayiladuthurai',
            'Nagapattinam',
            'Namakkal',
            'Perambalur',
            'Pudukkottai',
            'Ramanathapuram',
            'Ranipet',
            'Salem',
            'Sivaganga',
            'Tenkasi',
            'Thanjavur',
            'Theni',
            'Thiruvallur',
            'Thiruvarur',
            'Thoothukudi',
            'Tiruchirappalli',
            'Tirunelveli',
            'Tirupattur',
            'Tiruppur',
            'Tiruvannamalai',
            'Vellore',
            'Viluppuram',
            'Virudhunagar',
        ];
        foreach ($locations as $location) {
            DB::table('locations')->insert([
                'state' => 'Tamil Nadu',
                'name' => $location,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
