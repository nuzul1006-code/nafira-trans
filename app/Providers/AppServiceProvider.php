<?php

namespace App\Providers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Nama bulan/hari pada tampilan tanggal memakai Bahasa Indonesia.
        Carbon::setLocale('id');

        if ($this->app->environment('production') && ! $this->app->runningInConsole()) {
            URL::forceScheme('https');

            $flag = storage_path('framework/migrated.flag');
            if (! is_file($flag)) {
                $lockFp = @fopen(storage_path('framework/migrate.lock'), 'c+');
                if ($lockFp && flock($lockFp, LOCK_EX)) {
                    try {
                        if (! is_file($flag)) {
                            Artisan::call('migrate', ['--force' => true]);

                            if (User::query()->count() === 0) {
                                Artisan::call('db:seed', ['--force' => true]);
                            }

                            @file_put_contents($flag, now()->toIso8601String());
                        }
                    } finally {
                        flock($lockFp, LOCK_UN);
                        fclose($lockFp);
                    }
                }
            }
        }
    }
}
