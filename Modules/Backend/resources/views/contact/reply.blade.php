{{-- Email reply form, loaded into #ajaxModal. Validation: assets/js/contact/index.js --}}
<form class="ajaxForm" action="{{ route('admin.contact.reply', $contact->id) }}" method="POST" id="contactReplyForm" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label ol-form-label">{{ 'Recipient' }}</label>
        <input type="text" class="form-control ol-form-control" value="{{ $contact->name }} ({{ $contact->email ?: 'no email' }})" disabled>
    </div>

    <div class="mb-3">
        <label class="form-label ol-form-label">{{ 'Original Enquiry' }}</label>
        <div class="p-3 bg-light rounded text-secondary fs-13px" style="border: 1px solid #e2e8f0; max-height: 120px; overflow-y: auto; font-style: italic;">
            @if (filled(trim((string) $contact->message)))
                {!! nl2br(e($contact->message)) !!}
            @else
                {{ 'No message' }}
            @endif
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label ol-form-label" for="subject">{{ 'Subject' }} <span class="text-danger">*</span></label>
        <input type="text" name="subject" id="subject" class="form-control ol-form-control"
            value="Response to your enquiry - {{ config('app.name') }}" placeholder="{{ 'Enter subject' }}">
    </div>

    <div class="mb-3">
        <label class="form-label ol-form-label" for="reply_message">{{ 'Response Message' }} <span class="text-danger">*</span></label>
        <textarea name="reply_message" id="reply_message" rows="6" class="form-control ol-form-control" placeholder="{{ 'Enter response message' }}"></textarea>
    </div>

    @if ($contact->replied)
        <div class="alert alert-info small py-2"><i class="bi bi-info-circle me-1"></i>This enquiry was already replied to. Sending will email the customer again.</div>
    @endif

    <div class="text-end d-flex justify-content-end gap-2 mt-4">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ 'Cancel' }}</button>
        <button type="submit" class="btn ol-btn-primary"><i class="bi bi-send me-1"></i> {{ 'Send Email' }}</button>
    </div>
</form>
