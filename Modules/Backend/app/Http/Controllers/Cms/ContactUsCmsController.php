<?php

namespace Modules\Backend\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\ContactUsCms;
use Modules\Backend\Http\Requests\ContactUsCms\StoreRequest;

class ContactUsCmsController extends Controller
{
    /**
     * Show edit page
     */
    public function edit()
    {
        $cms = ContactUsCms::current();

        return view('backend::cms.contact-us.edit', compact('cms'));
    }

    /**
     * Update CMS data
     */
    public function update(StoreRequest $request, $id)
    {
        try {
            $contactUsCms = ContactUsCms::findOrFail(decrypt($id));
            $directory = $contactUsCms->fileDirectory();

            $uploads = ContactUsCms::handleImageUploads(
                $request,
                ContactUsCms::fileFields(),
                $directory,
                $contactUsCms
            );

            $data = $request->validated();
            $data['faqs'] = $this->buildFaqs($request);

            $contactUsCms->update(array_merge($data, $uploads));

            return redirect()
                ->back()
                ->with('success', 'Contact us cms updated successfully');
        } catch (\Exception $e) {
            report($e);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Build the FAQ / quick-answers repeater (question + answer).
     */
    private function buildFaqs(StoreRequest $request): array
    {
        $faqs = [];

        foreach ($request->input('faqs', []) as $item) {
            $faq = [
                'question' => $item['question'] ?? null,
                'answer' => $item['answer'] ?? null,
            ];

            // Skip completely empty rows
            if (! array_filter($faq)) {
                continue;
            }

            $faqs[] = $faq;
        }

        return $faqs;
    }
}
