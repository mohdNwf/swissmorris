@extends('emails.layout')

@section('title', $subject)

@section('header_title', 'Response to your enquiry')

@section('content')
    <p style="margin:0 0 16px;">Dear {{ $contact->name }},</p>
    <p style="margin:0 0 24px;">{!! $reply_message !!}</p>

    @if (filled(trim((string) $contact->message)))
        <p style="margin:0 0 8px;color:#78716c;font-size:13px;">Your original message:</p>
        <div style="padding:14px 16px;background:#fafaf9;border:1px solid #e7e5e4;border-radius:8px;font-size:14px;color:#57534e;">
            {!! nl2br(e($contact->message)) !!}
        </div>
    @endif

    <p style="margin:24px 0 0;">Kind regards,<br>{{ config('app.name') }}</p>
@endsection
