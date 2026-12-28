<?php

namespace Database\Seeders;

use App\Helpers\Base62IdParser;
use App\Models\Link;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $numOfRows = 1000000;
        $range = range(1, $numOfRows);
        $chunkSize = 1000;
        $faker = \Faker\Factory::create();


        foreach (array_chunk($range, $chunkSize) as $chunk) {
            $links = array_map(function ($id) use ($faker) {
                return [
                    'destination_url' => $faker->url(),
                    'short_code' => Base62IdParser::encode($id),
                    'expires_at' => $faker->optional()->dateTimeBetween('+1 week', '+1 year')
                ];
            }, $chunk);

            DB::table('links')->insert($links);
        }
    }
}
