<?php

namespace Modules\Mailchimp\Listeners;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\VendorWelcome;

class MailchimpUser
{

    public function handleNewVendor($event)
    {
        $user = $event->user;
        $vendor = $event->vendor;

        try {
            Mail::to($user->email)->send(new VendorWelcome($vendor));
        } catch (\Exception $e) {
            Log::error('Vendor welcome mail failed: ' . $e->getMessage());
        }

        // If you still want to keep Mailchimp list sync, you can add it here
        // using config('mailchimp.*') values. For now we only send SMTP mail.
    }


    public function subscribe($events)
    {
        $events->listen(
            'App\\Events\\NewVendor',
            [MailchimpUser::class, 'handleNewVendor']
        );
    }
}
