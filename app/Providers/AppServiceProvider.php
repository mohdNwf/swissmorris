<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Root user and the "administrator" role pass every permission check
        Gate::before(function ($user, $ability) {
            return ($user->isRoot() || $user->hasRole('administrator')) ? true : null;
        });

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        $this->configureMailFromSettings();

        // Favicon for the frontend and admin layouts
        View::composer([
            'frontend::layouts.master',
            'backend::layouts.admin',
            'backend::auth.login',
        ], function ($view) {
            $view->with('faviconUrl', setting_file_url('favicon', asset('favicon.ico')));
        });
    }

    /**
     * Use the SMTP details saved in Admin → Settings → SMTP for all outgoing mail,
     * falling back to .env when none are saved.
     */
    protected function configureMailFromSettings(): void
    {
        if ($this->app->runningUnitTests()) {
            return;
        }

        try {
            $smtp = Setting::getJson('smtp');
        } catch (\Throwable) {
            return; // settings table not migrated yet
        }

        if (empty($smtp['from_email'])) {
            return;
        }

        if (($smtp['protocol'] ?? 'smtp') === 'sendmail') {
            config(['mail.default' => 'sendmail']);
        } elseif (! empty($smtp['host'])) {
            try {
                $password = ! empty($smtp['password']) ? Crypt::decryptString($smtp['password']) : null;
            } catch (\Throwable) {
                $password = null; // APP_KEY changed: password must be saved again
            }

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $smtp['host'],
                'mail.mailers.smtp.port' => (int) ($smtp['port'] ?? 587),
                'mail.mailers.smtp.username' => $smtp['username'] ?? null,
                'mail.mailers.smtp.password' => $password,
                // "ssl" = implicit TLS (smtps, usually 465); "tls" = STARTTLS (usually 587)
                'mail.mailers.smtp.scheme' => ($smtp['crypto'] ?? '') === 'ssl' ? 'smtps' : 'smtp',
            ]);
        }

        config([
            'mail.from.address' => $smtp['from_email'],
            'mail.from.name' => ($smtp['from_name'] ?? null) ?: config('app.name'),
        ]);
    }
}
