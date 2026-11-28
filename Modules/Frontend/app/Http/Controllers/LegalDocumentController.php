<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;

class LegalDocumentController extends Controller
{
    /**
     * A legal page (privacy policy, terms …). Without a slug, the first active document.
     */
    public function show(?string $slug = null)
    {
        $documents = LegalDocument::active()->sorted()->get(['id', 'title', 'slug']);

        $document = $slug
            ? LegalDocument::active()->where('slug', $slug)->firstOrFail()
            : LegalDocument::active()->sorted()->firstOrFail();

        return view('frontend::legal.show', compact('document', 'documents'));
    }
}
