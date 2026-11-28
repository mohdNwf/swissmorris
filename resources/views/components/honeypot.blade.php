{{-- Spam trap (App\Support\Honeypot): hidden from people, filled in by bots. --}}
<div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
    <label for="{{ \App\Support\Honeypot::FIELD }}">Leave this field empty</label>
    <input type="text" name="{{ \App\Support\Honeypot::FIELD }}" id="{{ \App\Support\Honeypot::FIELD }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="{{ \App\Support\Honeypot::TIME_FIELD }}" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
