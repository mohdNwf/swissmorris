<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Generic email: a subject, a Blade view and its data.
 * Sent immediately (not queued) so failures surface to the admin.
 */
class AppMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public $subject,
        public string $viewName,
        public array $data = []
    ) {}

    public function build()
    {
        return $this->subject($this->subject)->view($this->viewName, $this->data);
    }
}
