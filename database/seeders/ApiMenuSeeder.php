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
                "36be0ae6",
                "812b4692cbfba8ca77410921c0d29bea"
            ],
            [
                "bc2419e8",
                "37d381e462fe6118168b95915b51ac35"
            ],
            [
                "c71a1471",
                "b1b3462cb0c0a306aff14e4932d5a84d"
            ],
            [
                "ecdfe56e",
                "4b2c6e940893b987ca1a70c7e43e63eb"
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
