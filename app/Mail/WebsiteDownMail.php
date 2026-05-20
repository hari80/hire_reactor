<?php

namespace App\Mail;

use App\Models\Website;
use Illuminate\Mail\Mailable;

class WebsiteDownMail extends Mailable
{
    public function __construct(
        public Website $website
    ) {}

    public function build()
    {
        return $this
            ->from(
                'do-not-reply@example.com'
            )
            ->subject(
                "{$this->website->url} is down!"
            )
            ->text('emails.website-down');
    }
}
