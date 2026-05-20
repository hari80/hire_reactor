<?php

namespace App\Services;

use App\Models\Website;
use Illuminate\Support\Facades\Http;

class WebsiteMonitorService
{
    public function check(
        Website $website
    ): bool {

        try {

            $response = Http::timeout(10)
                ->connectTimeout(10)
                ->get($website->url);

            $isUp =
                $response->status() >= 200 &&
                $response->status() < 400;
        } catch (\Exception $e) {

            $isUp = false;
        }

        $website->update([
            'status' => $isUp
                ? 'up'
                : 'down',

            'last_checked_at' => now(),
        ]);

        return $isUp;
    }
}
