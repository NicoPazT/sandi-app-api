<?php

namespace Database\Seeders;

use App\Models\ApiMenu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApiMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tokens = [
            [
                "***REMOVED***",
                "***REMOVED***"
            ],
            [
                "***REMOVED***",
                "***REMOVED***"
            ],
            [
                "***REMOVED***",
                "***REMOVED***"
            ],
            [
                "***REMOVED***",
                "***REMOVED***"
            ],
            [
                "***REMOVED***",
                "***REMOVED***"
            ],
            [
                "***REMOVED***",
                "***REMOVED***"
            ]
        ];

        foreach ($tokens as $token) {
            ApiMenu::create([
                'api_id' => $token[0],
                'api_key' => $token[1],
            ]);
        }
    }
}
