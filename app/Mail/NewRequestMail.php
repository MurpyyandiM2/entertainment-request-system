<?php

namespace App\Mail;

use App\Models\EntertainmentRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $requestItem;
    public $targetName;
    public $targetRole;
    public $targetGender;

    public function __construct(EntertainmentRequest $requestItem, ?string $targetName = null, ?string $targetRole = null, ?string $targetGender = null)
    {
        $this->requestItem = $requestItem;
        $this->targetRole = $targetRole ?? 'Head of Department';

        if ($targetName) {
            $this->targetName = $targetName;
            $this->targetGender = $targetGender ?? 'Male';
        } else {
            $hod = User::where('role', 'Head of Department')
                ->where('department', $requestItem->department)
                ->first();
            $this->targetName = $hod ? $hod->name : 'Head of Department';
            $this->targetGender = $hod ? ($hod->gender ?? 'Male') : 'Male';
        }
    }

    public function build()
    {
        return $this->subject('[Entertainment Request] New Request: ' . $this->requestItem->request_no)
                    ->view('emails.new_request');
    }
}
