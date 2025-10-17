<?php

namespace App\Providers;

use BezhanSalleh\LanguageSwitch\LanguageSwitch;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        FileUpload::configureUsing(function (FileUpload $fileUpload) {
            $fileUpload
                ->disk('public')
                ->directory(function ($component): string {
                    $modelClass = $component->getModel();

                    return Str::plural(Str::kebab(class_basename($modelClass))).DIRECTORY_SEPARATOR.date('FY');
                });
        });

        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(config('languages')); // also accepts a closure
        });
    }
}
