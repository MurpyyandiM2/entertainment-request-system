<?php

namespace App\Mail;

use App\Models\EntertainmentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $requestItem;

    public function __construct(EntertainmentRequest $requestItem)
    {
        $this->requestItem = $requestItem;
    }

    public function build()
    {
        return $this->subject('[Entertainment Request] Pengajuan Baru: ' . $this->requestItem->request_no)
                    ->view('emails.new_request');
    }
}
