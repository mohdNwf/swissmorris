@extends('emails.layout')

@section('title', 'New enquiry')

@section('header_title', 'New enquiry received')

@section('content')
    <p style="margin:0 0 20px;">A visitor sent an enquiry. Reply to this email to answer them directly.</p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:14px;">
        @foreach ([
            'Name' => $contact->name,
            'Email' => $contact->email,
            'Phone' => $contact->full_phone,
            'Topic' => $contact->topic,
            'Watch' => $contact->product ? trim(($contact->product->brand->title ?? '') . ' ' . $contact->product->name) : null,
        ] as $label => $value)
            @if (filled($value))
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid #f0efed;color:#78716c;width:30%;">{{ $label }}</td>
                    <td style="padding:10px 0;border-bottom:1px solid #f0efed;font-weight:600;">{{ $value }}</td>
                </tr>
            @endif
        @endforeach
    </table>

    @if (filled(trim((string) $contact->message)))
        <p style="margin:24px 0 8px;color:#78716c;font-size:13px;">Message</p>
        <div style="padding:16px;background:#fafaf9;border:1px solid #e7e5e4;border-radius:8px;">
            {!! nl2br(e($contact->message)) !!}
        </div>
    @endif

    <p style="margin:28px 0 0;text-align:center;">
        <a href="{{ route('admin.contacts') }}" style="display:inline-block;padding:12px 24px;background:#1c1917;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:600;">View in admin</a>
    </p>
@endsection
