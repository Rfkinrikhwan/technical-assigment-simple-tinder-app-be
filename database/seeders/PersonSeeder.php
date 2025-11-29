<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use Faker\Factory as Faker;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $femaleImages = [
            'https://randomuser.me/api/portraits/women/1.jpg',
            'https://randomuser.me/api/portraits/women/2.jpg',
            'https://randomuser.me/api/portraits/women/3.jpg',
            'https://randomuser.me/api/portraits/women/4.jpg',
            'https://randomuser.me/api/portraits/women/5.jpg',
            'https://randomuser.me/api/portraits/women/6.jpg',
            'https://randomuser.me/api/portraits/women/7.jpg',
            'https://randomuser.me/api/portraits/women/8.jpg',
            'https://randomuser.me/api/portraits/women/9.jpg',
            'https://randomuser.me/api/portraits/women/10.jpg',
            'https://randomuser.me/api/portraits/women/11.jpg',
            'https://randomuser.me/api/portraits/women/12.jpg',
            'https://randomuser.me/api/portraits/women/13.jpg',
            'https://randomuser.me/api/portraits/women/14.jpg',
            'https://randomuser.me/api/portraits/women/15.jpg',
            'https://randomuser.me/api/portraits/women/16.jpg',
            'https://randomuser.me/api/portraits/women/17.jpg',
            'https://randomuser.me/api/portraits/women/18.jpg',
            'https://randomuser.me/api/portraits/women/19.jpg',
            'https://randomuser.me/api/portraits/women/20.jpg',
            'https://randomuser.me/api/portraits/women/21.jpg',
            'https://randomuser.me/api/portraits/women/22.jpg',
            'https://randomuser.me/api/portraits/women/23.jpg',
            'https://randomuser.me/api/portraits/women/24.jpg',
            'https://randomuser.me/api/portraits/women/25.jpg',
            'https://randomuser.me/api/portraits/women/26.jpg',
            'https://randomuser.me/api/portraits/women/27.jpg',
            'https://randomuser.me/api/portraits/women/28.jpg',
            'https://randomuser.me/api/portraits/women/29.jpg',
            'https://randomuser.me/api/portraits/women/30.jpg',
            'https://randomuser.me/api/portraits/women/31.jpg',
            'https://randomuser.me/api/portraits/women/32.jpg',
            'https://randomuser.me/api/portraits/women/33.jpg',
            'https://randomuser.me/api/portraits/women/34.jpg',
            'https://randomuser.me/api/portraits/women/35.jpg',
            'https://randomuser.me/api/portraits/women/36.jpg',
            'https://randomuser.me/api/portraits/women/37.jpg',
            'https://randomuser.me/api/portraits/women/38.jpg',
            'https://randomuser.me/api/portraits/women/39.jpg',
            'https://randomuser.me/api/portraits/women/40.jpg',
            'https://randomuser.me/api/portraits/women/41.jpg',
            'https://randomuser.me/api/portraits/women/42.jpg',
            'https://randomuser.me/api/portraits/women/43.jpg',
            'https://randomuser.me/api/portraits/women/44.jpg',
            'https://randomuser.me/api/portraits/women/45.jpg',
            'https://randomuser.me/api/portraits/women/46.jpg',
            'https://randomuser.me/api/portraits/women/47.jpg',
            'https://randomuser.me/api/portraits/women/48.jpg',
            'https://randomuser.me/api/portraits/women/49.jpg',
            'https://randomuser.me/api/portraits/women/50.jpg',
        ];

        // Foto laki-laki - 50 foto unik untuk 50 orang
        $maleImages = [
            'https://randomuser.me/api/portraits/men/1.jpg',
            'https://randomuser.me/api/portraits/men/2.jpg',
            'https://randomuser.me/api/portraits/men/3.jpg',
            'https://randomuser.me/api/portraits/men/4.jpg',
            'https://randomuser.me/api/portraits/men/5.jpg',
            'https://randomuser.me/api/portraits/men/6.jpg',
            'https://randomuser.me/api/portraits/men/7.jpg',
            'https://randomuser.me/api/portraits/men/8.jpg',
            'https://randomuser.me/api/portraits/men/9.jpg',
            'https://randomuser.me/api/portraits/men/10.jpg',
            'https://randomuser.me/api/portraits/men/11.jpg',
            'https://randomuser.me/api/portraits/men/12.jpg',
            'https://randomuser.me/api/portraits/men/13.jpg',
            'https://randomuser.me/api/portraits/men/14.jpg',
            'https://randomuser.me/api/portraits/men/15.jpg',
            'https://randomuser.me/api/portraits/men/16.jpg',
            'https://randomuser.me/api/portraits/men/17.jpg',
            'https://randomuser.me/api/portraits/men/18.jpg',
            'https://randomuser.me/api/portraits/men/19.jpg',
            'https://randomuser.me/api/portraits/men/20.jpg',
            'https://randomuser.me/api/portraits/men/21.jpg',
            'https://randomuser.me/api/portraits/men/22.jpg',
            'https://randomuser.me/api/portraits/men/23.jpg',
            'https://randomuser.me/api/portraits/men/24.jpg',
            'https://randomuser.me/api/portraits/men/25.jpg',
            'https://randomuser.me/api/portraits/men/26.jpg',
            'https://randomuser.me/api/portraits/men/27.jpg',
            'https://randomuser.me/api/portraits/men/28.jpg',
            'https://randomuser.me/api/portraits/men/29.jpg',
            'https://randomuser.me/api/portraits/men/30.jpg',
            'https://randomuser.me/api/portraits/men/31.jpg',
            'https://randomuser.me/api/portraits/men/32.jpg',
            'https://randomuser.me/api/portraits/men/33.jpg',
            'https://randomuser.me/api/portraits/men/34.jpg',
            'https://randomuser.me/api/portraits/men/35.jpg',
            'https://randomuser.me/api/portraits/men/36.jpg',
            'https://randomuser.me/api/portraits/men/37.jpg',
            'https://randomuser.me/api/portraits/men/38.jpg',
            'https://randomuser.me/api/portraits/men/39.jpg',
            'https://randomuser.me/api/portraits/men/40.jpg',
            'https://randomuser.me/api/portraits/men/41.jpg',
            'https://randomuser.me/api/portraits/men/42.jpg',
            'https://randomuser.me/api/portraits/men/43.jpg',
            'https://randomuser.me/api/portraits/men/44.jpg',
            'https://randomuser.me/api/portraits/men/45.jpg',
            'https://randomuser.me/api/portraits/men/46.jpg',
            'https://randomuser.me/api/portraits/men/47.jpg',
            'https://randomuser.me/api/portraits/men/48.jpg',
            'https://randomuser.me/api/portraits/men/49.jpg',
            'https://randomuser.me/api/portraits/men/50.jpg',
        ];

        $cities = [
            ['name' => 'Jakarta', 'lat' => -6.2088, 'lng' => 106.8456],
            ['name' => 'Bandung', 'lat' => -6.9175, 'lng' => 107.6191],
            ['name' => 'Surabaya', 'lat' => -7.2575, 'lng' => 112.7521],
            ['name' => 'Medan', 'lat' => 3.5952, 'lng' => 98.6722],
            ['name' => 'Bali', 'lat' => -8.3405, 'lng' => 115.0920],
            ['name' => 'Yogyakarta', 'lat' => -7.7956, 'lng' => 110.3695],
        ];

        shuffle($femaleImages);
        shuffle($maleImages);

        for ($i = 0; $i < 50; $i++) {
            $city = $faker->randomElement($cities);
            $name = $faker->firstNameFemale() . ' ' . $faker->lastName();

            Person::create([
                'name' => $name,
                'age' => rand(20, 45),
                'pictures' => [$femaleImages[$i]],
                'location' => $city['name'],
                'latitude' => $city['lat'] + $faker->randomFloat(4, -0.1, 0.1),
                'longitude' => $city['lng'] + $faker->randomFloat(4, -0.1, 0.1),
            ]);
        }

        for ($i = 0; $i < 50; $i++) {
            $city = $faker->randomElement($cities);
            $name = $faker->firstNameMale() . ' ' . $faker->lastName();

            Person::create([
                'name' => $name,
                'age' => rand(20, 45),
                'pictures' => [$maleImages[$i]],
                'location' => $city['name'],
                'latitude' => $city['lat'] + $faker->randomFloat(4, -0.1, 0.1),
                'longitude' => $city['lng'] + $faker->randomFloat(4, -0.1, 0.1),
            ]);
        }
    }
}