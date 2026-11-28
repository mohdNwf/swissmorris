<?php

namespace Modules\Frontend\Http\Controllers;

use App\Events\ContactSubmitted;
use App\Http\Controllers\Controller;
use App\Models\CommonCms;
use App\Models\Contact;
use App\Models\ContactUsCms;
use App\Models\Product;
use App\Support\Honeypot;
use Illuminate\Http\Request;
use Modules\Frontend\Http\Requests\Contact\StoreRequest;

class ContactUsController extends Controller
{
    /**
     * Contact page. ?product={slug} pre-fills a watch enquiry (e.g. "Check our selling price").
     */
    public function index(Request $request)
    {
        $cms = ContactUsCms::current();
        $commonCms = CommonCms::current();
        $topics = Contact::TOPICS;

        $product = $request->filled('product')
            ? Product::active()->with('brand')->where('slug', $request->product)->first()
            : null;

        return view('frontend::contact.index', compact('cms', 'commonCms', 'topics', 'product'));
    }

    public function store(StoreRequest $request)
    {
        if (Honeypot::isSpam($request)) {
            return redirect()->back()
                ->withInput($request->except([Honeypot::FIELD, Honeypot::TIME_FIELD]))
                ->with('error', 'Your message could not be sent. Please try again.');
        }

        $contact = Contact::create($request->contactData());

        ContactSubmitted::dispatch($contact);

        // Back to the clean page (drops ?product=) so the form starts empty
        return redirect()->route('frontend.contact_us.index')
            ->with('success', 'Thanks for reaching out! Our team will get back to you soon.');
    }
}
