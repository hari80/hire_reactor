<?php

namespace App\Jobs;

use App\Mail\WebsiteDownMail;
use App\Models\Website;
use App\Services\WebsiteMonitorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class CheckWebsiteJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Website $website
    ) {}

    public function handle(
        WebsiteMonitorService $service
    ): void {

        $isUp = $service->check(
            $this->website
        );

        if (!$isUp) {

            $mail = new WebsiteDownMail(
                $this->website
            );

            logger(
                $mail->render()
            );

            Mail::to(
                $this->website
                    ->client
                    ->email
            )->send(
                new WebsiteDownMail(
                    $this->website
                )
            );
        }
    }
}
