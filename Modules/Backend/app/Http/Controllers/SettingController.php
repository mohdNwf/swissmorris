<?php

namespace Modules\Backend\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Backend\Http\Requests\Setting\UpdateSmtpSettingRequest;
use Modules\Backend\Http\Requests\Setting\UpdateSystemSettingRequest;

class SettingController extends Controller
{
    private const SYSTEM_KEYS = [
        'system_currency',
        'currency_position',
        'currency_decimals',
        'whatsapp_number',
        'whatsapp_buy_now_message',
        'recaptcha_enabled',
        'recaptcha_site_key',
        'recaptcha_secret_key',
        'script_header',
        'script_body',
    ];

    // Image settings: uploaded to the "uploads" disk, the stored path is the setting value
    private const SYSTEM_FILES = [
        'admin_sidebar_logo',
        'favicon',
    ];

    public function system()
    {
        $settings = array_intersect_key(Setting::allCached(), array_flip([...self::SYSTEM_KEYS, ...self::SYSTEM_FILES]));

        $currencies = Currency::orderBy('code')->get();

        return view('backend::setting.system', compact('settings', 'currencies'));
    }

    public function systemUpdate(UpdateSystemSettingRequest $request)
    {
        foreach (self::SYSTEM_KEYS as $key) {
            Setting::set($key, $request->validated($key));
        }

        foreach (self::SYSTEM_FILES as $key) {
            $old = Setting::get($key);

            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $path = $file->storeAs('uploads/system', $key.'_'.time().'_'.Str::random(6).'.'.$file->getClientOriginalExtension(), 'uploads');
                Setting::set($key, $path);
            } elseif ($request->boolean('remove_'.$key)) {
                Setting::set($key, null);
            } else {
                continue;
            }

            if ($old && Storage::disk('uploads')->exists($old)) {
                Storage::disk('uploads')->delete($old);
            }
        }

        return redirect()->back()->with('success', 'System settings updated successfully.');
    }

    public function smtp()
    {
        $smtp = Setting::getJson('smtp');
        $hasPassword = ! empty($smtp['password']);
        unset($smtp['password']); // never sent back to the browser

        return view('backend::setting.smtp', compact('smtp', 'hasPassword'));
    }

    public function smtpUpdate(UpdateSmtpSettingRequest $request)
    {
        $data = $request->safe()->except('password');
        $saved = Setting::getJson('smtp');

        // Empty password keeps the saved one; a new one is stored encrypted
        $data['password'] = $request->filled('password')
            ? Crypt::encryptString($request->password)
            : ($saved['password'] ?? null);

        Setting::set('smtp', $data);

        return redirect()->back()->with('success', 'SMTP settings updated successfully.');
    }

    /**
     * Send a test email with the saved SMTP settings.
     */
    public function smtpTest(Request $request)
    {
        $request->validate(['test_email' => 'required|email|max:255']);

        try {
            Mail::raw(
                'This is a test email from '.config('app.name').'. Your SMTP settings are working.',
                fn ($message) => $message->to($request->test_email)->subject('SMTP test email')
            );
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->with('error', 'Test email failed: '.$e->getMessage());
        }

        return redirect()->back()->with('success', 'Test email sent to '.$request->test_email.'.');
    }
}
