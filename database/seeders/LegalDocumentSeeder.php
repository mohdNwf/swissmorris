<?php

namespace Database\Seeders;

use App\Models\LegalDocument;
use Illuminate\Database\Seeder;

class LegalDocumentSeeder extends Seeder
{
    /**
     * Starting legal pages. Only created when missing, so admin edits are never overwritten.
     */
    public function run(): void
    {
        $documents = [
            'privacy-policy' => 'Privacy Policy',
            'terms-and-conditions' => 'Terms and Conditions',
            'shipping-and-returns' => 'Shipping & Returns',
            'warranty-policy' => 'Warranty Policy',
        ];

        $order = 1;
        foreach ($documents as $slug => $title) {
            LegalDocument::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'description' => '<p>This is the default '.$title.' page. You can update this content in Admin → CMS Pages → Legal Documents.</p>',
                    'sort_order' => $order++,
                    'status' => 1,
                ]
            );
        }
    }
}
