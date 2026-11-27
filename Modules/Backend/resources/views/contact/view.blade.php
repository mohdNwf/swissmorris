{{-- Enquiry details, loaded into #ajaxModal. Opening it marks the enquiry as read. --}}
<table class="table table-bordered mb-0">
    <tbody>
        <tr>
            <th style="width: 30%;">{{ 'Name' }}</th>
            <td>
                {{ $contact->name }}
                @if ($contact->isRegistered())
                    <span class="badge bg-success ms-1">Registered</span>
                @else
                    <span class="badge bg-secondary ms-1">Guest</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>{{ 'Email' }}</th>
            <td>
                @if ($contact->email)
                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                @else
                    N/A
                @endif
            </td>
        </tr>
        <tr>
            <th>{{ 'Phone Number' }}</th>
            <td>
                @if ($contact->full_phone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact->full_phone) }}">{{ $contact->full_phone }}</a>
                @else
                    N/A
                @endif
            </td>
        </tr>
        <tr>
            <th>{{ 'Topic' }}</th>
            <td>{{ $contact->topic ?? 'N/A' }}</td>
        </tr>
        @if ($contact->product)
            <tr>
                <th>{{ 'Watch' }}</th>
                <td>
                    {{ trim(($contact->product->brand->title ?? '') . ' ' . $contact->product->name) }}
                    @if ($contact->product->reference_number)
                        <span class="text-muted fs-12px">(Ref: {{ $contact->product->reference_number }})</span>
                    @endif
                    @if (! $contact->product->trashed())
                        @can('edit_products')
                            <a href="{{ route('admin.product.edit', $contact->product->id) }}" target="_blank" class="ms-1 fs-12px">Open product <i class="bi bi-box-arrow-up-right"></i></a>
                        @endcan
                    @endif
                </td>
            </tr>
        @endif
        <tr>
            <th>{{ 'Message' }}</th>
            <td style="white-space: pre-wrap;">{{ filled(trim((string) $contact->message)) ? $contact->message : 'No message' }}</td>
        </tr>
        <tr>
            <th>{{ 'Date' }}</th>
            <td>{{ $contact->created_at->format('d-M-Y h:i A') }}</td>
        </tr>
        <tr>
            <th>{{ 'Status' }}</th>
            <td>
                @if ($contact->replied)
                    <span class="badge bg-success">{{ 'Replied' }}</span>
                @else
                    <span class="badge bg-warning text-dark">{{ 'Pending Reply' }}</span>
                @endif
            </td>
        </tr>
    </tbody>
</table>

<div class="text-end mt-3">
    <button type="button" class="btn ol-btn-primary"
        onclick="ajaxModal('{{ route('admin.contact.reply.form', $contact->id) }}', 'Reply to Enquiry')">
        <i class="bi bi-reply me-1"></i> {{ 'Reply' }}
    </button>
</div>

<script>
    // Refresh the list when the modal closes (the enquiry is now read)
    window.refreshIndexNeeded = true;
</script>
