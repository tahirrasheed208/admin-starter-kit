<?php

namespace App\Providers;

use App\Helpers\CacheHelper;
use App\Helpers\Constant;
use App\Helpers\ResponseHelper;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('ps_cache', function () {
            return new CacheHelper;
        });

        $this->app->singleton('ps_response', function () {
            return new ResponseHelper;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! app()->isProduction());
        Model::unguard();
        Paginator::useBootstrapFive();
        JsonResource::withoutWrapping();
        Schema::defaultStringLength(191);

        Blueprint::macro('statusColumn', function () {
            $this->boolean('status')->default(true)->comment('0=inactive, 1=active');
        });

        Blueprint::macro('booleanColumn', function ($name, $default = false) {
            $this->boolean($name)->default($default)->comment('0=no, 1=yes');
        });

        Gate::after(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        RedirectIfAuthenticated::redirectUsing(function () {
            $currentGuard = auth()->guard();

            return route('admin.dashboard');
        });

        Password::defaults(function () {
            $rule = Password::min(8);

            return $this->app->isProduction()
                        ? $rule->mixedCase()->letters()->numbers()->symbols()->max(16)->uncompromised()
                        : $rule;
        });

        $this->loadSmtpSettingsFromDatabase();
    }

    protected function loadSmtpSettingsFromDatabase()
    {
        if (! app()->isProduction()) {
            return;
        }

        try {
            config([
                'mail.default' => setting()->get('mail_driver'),
            ]);

            if (setting()->get('mail_driver') === Constant::MAIL_DRIVER_SMTP) {
                config([
                    'mail.mailers.smtp.host' => setting()->get('smtp_host'),
                    'mail.mailers.smtp.username' => setting()->get('smtp_username'),
                    'mail.mailers.smtp.password' => decrypt(setting()->get('smtp_password')),
                    'mail.mailers.smtp.port' => setting()->get('smtp_port'),
                    'mail.mailers.smtp.encryption' => setting()->get('smtp_encryption'),
                    'mail.from.address' => setting()->get('smtp_from_email'),
                ]);
            }
        } catch (\Throwable $th) {
            Log::emergency($th->getMessage());
        }
    }
}
