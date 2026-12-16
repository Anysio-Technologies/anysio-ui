<?php

namespace Anysio\Ui;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

/**
 * Registers the shared components under their usual names, so pages keep writing
 * <x-form.primary-button>. A system's own resources/views/components file with the
 * same name is used instead of the shared one.
 */
class UiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components');
    }
}
