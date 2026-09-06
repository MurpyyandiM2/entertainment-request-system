<?php

namespace App\Mail;

use App\Models\EntertainmentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $requestItem;
    public $targetRole;
    public $actionMessage;

    public function __construct(EntertainmentRequest $requestItem, string $targetRole, string $actionMessage)
    {
        $this->requestItem = $requestItem;
        $this->targetRole = $targetRole;
        $this->actionMessage = $actionMessage;
    }

    public function build()
    {
        return $this->subject('[Entertainment Request] Perlunya Persetujuan Anda: ' . $this->requestItem->request_no)
                    ->view('emails.approval_notification');
    }
}
