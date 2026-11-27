<?php

namespace App\Listeners;

use App\Events\ContactSubmitted;
use App\Mail\AppMail;
use App\Models\ContactUsCms;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Emails the site admin when a new enquiry comes in.
 */
class SendContactAdminNotification
{
    public function handle(ContactSubmitted $event): void
    {
        $contact = $event->contact->loadMissing('product');
        $adminEmail = ContactUsCms::value('email') ?: config('mail.from.address');

        if (! $adminEmail) {
            Log::warning('Enquiry #'.$contact->id.' saved, but no admin email is configured to notify.');

            return;
        }

        try {
            $mail = (new AppMail(
                'New enquiry from '.$contact->name,
                'emails.contact_admin',
                ['contact' => $contact]
            ));

            if ($contact->email) {
                $mail->replyTo($contact->email, $contact->name);
            }

            Mail::to($adminEmail)->send($mail);
        } catch (\Throwable $e) {
            // Never break the visitor's submission because of a mail problem
            Log::error('Failed to send enquiry notification: '.$e->getMessage(), ['contact_id' => $contact->id]);
        }
    }
}
