<?php

namespace App\Providers;

use App\Models\Fasilitas;
use App\Models\Lokasi;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        Paginator::useBootstrapFive();

        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.admin', function ($view) {
            $notifications = collect();

            if (Schema::hasTable('fasilitas') && Schema::hasTable('lokasi')) {
                $perhatian = Fasilitas::with('lokasi')
                    ->whereIn('kondisi', ['rusak_ringan', 'perbaikan'])
                    ->latest('updated_at')
                    ->take(3)
                    ->get()
                    ->map(fn (Fasilitas $f) => [
                        'title' => $f->nama_fasilitas,
                        'subtitle' => 'Kondisi: '.$f->kondisiLabel(),
                        'icon' => 'bi-exclamation-triangle-fill text-warning',
                        'url' => route('admin.fasilitas.edit', $f->id),
                    ]);

                $latestLokasi = Lokasi::latest('created_at')
                    ->take(2)
                    ->get()
                    ->map(fn (Lokasi $l) => [
                        'title' => $l->nama_lokasi,
                        'subtitle' => 'Lokasi baru ('.$l->created_at->diffForHumans().')',
                        'icon' => 'bi-geo-alt-fill text-teal',
                        'url' => route('admin.lokasi.edit', $l->id),
                    ]);

                $notifications = $perhatian->merge($latestLokasi)->take(5);
            }

            $view->with('adminNotifications', $notifications);
        });
    }
}
