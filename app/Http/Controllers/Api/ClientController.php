<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        return Client::select(
            'id',
            'email'
        )->get();
    }

    public function websites(Client $client)
    {
        return $client->websites;
    }
}
