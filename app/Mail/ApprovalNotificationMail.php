<?php

namespace App\Mail;

use App\Models\EntertainmentRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $requestItem;
    public $targetRole;
    public $actionMessage;
    public $targetName;
    public $targetGender;

    public function __construct(EntertainmentRequest $requestItem, string $targetRole, string $actionMessage = '', ?string $targetName = null, ?string $targetGender = null)
    {
        $this->requestItem = $requestItem;
        $this->targetRole = $targetRole;
        $this->actionMessage = $actionMessage;

        if ($targetName) {
            $this->targetName = $targetName;
            $this->targetGender = $targetGender ?? 'Male';
        } else {
            $user = User::where('role', $targetRole)->first();
            $this->targetName = $user ? $user->name : $targetRole;
            $this->targetGender = $user ? ($user->gender ?? 'Male') : 'Male';
        }
    }

    public function build()
    {
        return $this->subject('[Entertainment Request] Approval Required: ' . $this->requestItem->request_no)
                    ->view('emails.approval_notification');
    }
}
