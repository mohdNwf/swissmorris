<?php

namespace Database\Seeders;

use App\Models\ContactUsCms;
use Illuminate\Database\Seeder;

class ContactUsCmsSeeder extends Seeder
{
    public function run(): void
    {
        if (ContactUsCms::exists()) {
            return;
        }

        ContactUsCms::create([
            'hero_title' => 'Get in Touch',
            'hero_description' => '<p>Questions about a watch, an order or servicing? Our team is here to help.</p>',
            'hero_feature_1' => 'Expert advice on every timepiece',
            'hero_feature_2' => 'Fast response within 24 hours',
            'hero_feature_3' => 'Authorised servicing support',

            'email_title' => 'Email Support',
            'email_description' => 'Send us an email and we will reply within one business day.',
            'email' => 'support@example.com',

            'phone_title' => 'Call Our Team',
            'phone_description' => 'Speak with a watch specialist.',
            'phone_number' => '+1 000 000 0000',

            'address_title' => 'Visit Our Store',
            'address_description' => 'See our collection in person.',
            'location' => 'Your store address',

            'form_pretitle' => 'Contact Us',
            'form_title' => 'Send Us a Message',
            'form_subtitle' => 'Fill out the form and we will get back to you shortly.',
            'form_button_text' => 'Send Message',

            'faq_title' => 'Quick Answers',
            'faq_subtitle' => 'Common questions from our customers.',
            'faqs' => [
                ['question' => 'Are your watches authentic?', 'answer' => '<p>Yes, every watch comes with original warranty and documentation.</p>'],
                ['question' => 'Do you offer international shipping?', 'answer' => '<p>Yes, we ship worldwide with insured delivery.</p>'],
            ],

            'social_title' => 'Follow Us',
            'social_description' => 'Stay updated with new arrivals and offers.',
            'support_hours' => 'Mon – Sat, 10:00 AM – 8:00 PM',

            'meta_title' => 'Contact Us',
        ]);
    }
}
