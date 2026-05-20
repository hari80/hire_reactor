<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $client = Client::create([
            'email' => 'client@example.com'
        ]);

        Website::create([
            'client_id' => $client->id,
            'url' => 'https://google.com'
        ]);

        Website::create([
            'client_id' => $client->id,
            'url' => 'https://github.com'
        ]);
    }
}
