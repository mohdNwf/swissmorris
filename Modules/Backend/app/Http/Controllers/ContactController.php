<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\AppMail;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

/**
 * Admin → Enquiries: website enquiries with view, email reply, CSV export and delete.
 */
class ContactController extends Controller
{
    // Sent back after a reply: close #ajaxModal and redraw the table on its current page.
    private const CLOSE_MODAL_AND_RELOAD = "bootstrap.Modal.getInstance(document.getElementById('ajaxModal')).hide(); $('#contacts-table').DataTable().ajax.reload(null, false);";

    public function index()
    {
        return view('backend::contact.index', ['topics' => Contact::TOPICS]);
    }

    public function data(Request $request)
    {
        $query = $this->filtered(
            Contact::query()->with('product.brand')->select('contacts.*')
                ->selectRaw('exists(select 1 from users where users.email = contacts.email) as is_registered'),
            $request
        );

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('name', function ($contact) {
                $badgeType = $contact->is_registered
                    ? '<span class="badge bg-success">Registered</span>'
                    : '<span class="badge bg-secondary">Guest</span>';
                $badgeRead = $contact->has_read
                    ? ''
                    : '<span class="badge bg-warning text-dark">Unread</span>';
                $badgeReplied = $contact->replied
                    ? '<span class="badge bg-info">Replied</span>'
                    : '';

                return '
                    <div class="min-w-200px">
                        <div class="'.($contact->has_read ? '' : 'fw-bold').'">'.e(limit_text($contact->name, 40)).'</div>
                        <div class="d-flex gap-1 mt-1 flex-wrap">'.$badgeType.$badgeRead.$badgeReplied.'</div>
                    </div>
                ';
            })
            ->editColumn('email', function ($contact) {
                return '<div class="fs-13px">'.e($contact->email).'</div>'
                    .($contact->full_phone ? '<div class="text-muted fs-12px">'.e($contact->full_phone).'</div>' : '');
            })
            ->addColumn('subject', function ($contact) {
                $product = $contact->product
                    ? '<div class="text-muted fs-12px"><i class="bi bi-smartwatch me-1"></i>'.e(limit_text(trim(($contact->product->brand->title ?? '').' '.$contact->product->name), 35)).'</div>'
                    : '';

                return '<div class="fs-13px">'.e($contact->topic ?: '-').'</div>'.$product;
            })
            ->addColumn('date', fn ($contact) => '<span class="text-nowrap">'.$contact->created_at->format('d-m-Y').'</span><div class="text-muted fs-12px">'.$contact->created_at->format('h:i A').'</div>')
            ->addColumn('action', function ($contact) {
                $viewUrl = route('admin.contact.view', $contact->id);
                $replyUrl = route('admin.contact.reply.form', $contact->id);
                $delete = auth()->user()->can('delete_contacts')
                    ? '<a href="javascript:void(0);" onclick="confirmModal(\''.route('admin.contact.delete', $contact->id).'\')" class="btn btn-sm btn-outline-danger" style="font-size: 11px;" data-bs-toggle="tooltip" title="Delete" aria-label="Delete">
                            <i class="bi bi-trash"></i>
                        </a>'
                    : '';

                return '
                    <div class="d-flex gap-2 justify-content-center flex-nowrap">
                        <a href="javascript:void(0);" onclick="ajaxModal(\''.$viewUrl.'\', \'View Enquiry\')" class="btn btn-sm btn-outline-info" style="font-size: 11px;" data-bs-toggle="tooltip" title="View" aria-label="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="javascript:void(0);" onclick="ajaxModal(\''.$replyUrl.'\', \'Reply to Enquiry\')" class="btn btn-sm btn-outline-success" style="font-size: 11px;" data-bs-toggle="tooltip" title="Reply" aria-label="Reply">
                            <i class="bi bi-reply"></i>
                        </a>
                        '.$delete.'
                    </div>
                ';
            })
            ->filterColumn('subject', function ($query, $keyword) {
                $query->where(fn ($q) => $q->where('topic', 'like', "%{$keyword}%")
                    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$keyword}%")));
            })
            ->filterColumn('email', function ($query, $keyword) {
                $query->where(fn ($q) => $q->where('email', 'like', "%{$keyword}%")->orWhere('phone', 'like', "%{$keyword}%"));
            })
            ->orderColumn('date', 'created_at $1')
            ->rawColumns(['name', 'email', 'subject', 'date', 'action'])
            ->make(true);
    }

    /**
     * Enquiry details (modal). Opening it marks the enquiry as read.
     */
    public function show($id)
    {
        $contact = Contact::with('product.brand')->findOrFail($id);

        if (! $contact->has_read) {
            $contact->update(['has_read' => true]);
        }

        return view('backend::contact.view', compact('contact'));
    }

    public function replyForm($id)
    {
        $contact = Contact::findOrFail($id);

        return view('backend::contact.reply', compact('contact'));
    }

    public function reply(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'reply_message' => 'required|string|max:10000',
        ], [
            'subject.required' => 'Please enter a subject',
            'reply_message.required' => 'Please enter a response message',
        ]);

        if (! $contact->email) {
            return response()->json(['error' => 'This enquiry has no email address to reply to.']);
        }

        try {
            Mail::to($contact->email)->send(new AppMail(
                $data['subject'],
                'emails.contact_reply',
                [
                    'contact' => $contact,
                    'subject' => $data['subject'],
                    'reply_message' => nl2br(e($data['reply_message'])),
                ]
            ));
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['error' => 'Mail sending failed: '.$e->getMessage().' Check Settings → SMTP.']);
        }

        $contact->update(['replied' => true, 'has_read' => true]);

        return response()->json([
            'success' => 'Reply sent to '.$contact->email.'.',
            'functionCall' => self::CLOSE_MODAL_AND_RELOAD,
        ]);
    }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Enquiry deleted successfully.');
    }

    public function exportCsv(Request $request)
    {
        $query = $this->filtered(Contact::query()->with('product.brand'), $request);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('topic', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $contacts = $query->latest()->get();

        return response()->streamDownload(function () use ($contacts) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows accents / ™ correctly
            fputcsv($file, ['SI No', 'Name', 'Email', 'Phone Number', 'Topic', 'Watch', 'Message', 'Read Status', 'Reply Status', 'Date']);

            foreach ($contacts as $i => $contact) {
                fputcsv($file, array_map([$this, 'csvSafe'], [
                    $i + 1,
                    $contact->name,
                    $contact->email,
                    $contact->full_phone ?? '',
                    $contact->topic ?? '',
                    $contact->product ? trim(($contact->product->brand->title ?? '').' '.$contact->product->name) : '',
                    $contact->message,
                    $contact->has_read ? 'Read' : 'Unread',
                    $contact->replied ? 'Replied' : 'Pending',
                    $contact->created_at->format('d-m-Y h:i A'),
                ]));
            }

            fclose($file);
        }, 'enquiries_'.date('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Filters shared by the table and the CSV export.
     */
    private function filtered(Builder $query, Request $request): Builder
    {
        // Date range (created date, inclusive). Invalid dates are ignored.
        foreach (['date_from' => '>=', 'date_to' => '<='] as $field => $operator) {
            $value = (string) $request->input($field, '');
            $date = \DateTime::createFromFormat('!Y-m-d', $value);
            if ($date && $date->format('Y-m-d') === $value) {
                $query->whereDate('created_at', $operator, $value);
            }
        }

        // Guest / registered: the enquiry email belongs to a user account
        if (in_array($request->input('user_type'), ['guest', 'registered'], true)) {
            $registered = fn ($q) => $q->selectRaw('1')->from('users')->whereColumn('users.email', 'contacts.email');
            $request->input('user_type') === 'registered' ? $query->whereExists($registered) : $query->whereNotExists($registered);
        }

        if (in_array($request->input('has_read'), ['0', '1'], true)) {
            $query->where('has_read', $request->has_read === '1');
        }
        if (in_array($request->input('replied'), ['0', '1'], true)) {
            $query->where('replied', $request->replied === '1');
        }
        if ($request->filled('topic') && in_array($request->topic, Contact::TOPICS, true)) {
            $query->where('topic', $request->topic);
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', '%'.$request->email.'%');
        }
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%'.$request->phone.'%');
        }

        return $query;
    }

    /**
     * Stop spreadsheet formula injection: prefix values starting with = + - @ with a quote.
     */
    private function csvSafe($value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
