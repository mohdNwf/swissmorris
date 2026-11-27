<?php

namespace Modules\Backend\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use Illuminate\Http\Request;
use Modules\Backend\Http\Requests\LegalDocument\StoreRequest;

class LegalDocumentController extends Controller
{
    /**
     * Show edit/stepper page
     */
    public function edit(Request $request)
    {
        $documents = LegalDocument::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        // Find active document based on query param or default to first
        $activeId = $request->query('id');
        $activeDoc = null;
        if ($activeId) {
            $activeDoc = LegalDocument::find($activeId);
        }
        if (! $activeDoc && $documents->isNotEmpty()) {
            $activeDoc = $documents->first();
        }

        return view('backend::cms.legal.edit', compact('documents', 'activeDoc'));
    }

    /**
     * Store new document
     */
    public function store(StoreRequest $request)
    {
        try {
            $doc = LegalDocument::create($request->validated());

            return redirect()
                ->route('admin.legal_cms', ['id' => $doc->id])
                ->with('success', 'Legal document created successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong: '.$e->getMessage());
        }
    }

    /**
     * Update CMS data
     */
    public function update(StoreRequest $request, $id)
    {
        try {
            $doc = LegalDocument::findOrFail(decrypt($id));
            $doc->update($request->validated());

            return redirect()
                ->route('admin.legal_cms', ['id' => $doc->id])
                ->with('success', 'Legal document updated successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong: '.$e->getMessage());
        }
    }

    /**
     * Delete document
     */
    public function destroy($id)
    {
        try {
            $doc = LegalDocument::findOrFail(decrypt($id));
            $doc->delete();

            return redirect()
                ->route('admin.legal_cms')
                ->with('success', 'Legal document deleted successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Something went wrong: '.$e->getMessage());
        }
    }
}
