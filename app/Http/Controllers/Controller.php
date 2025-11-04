<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

abstract class Controller
{
    protected function sharedViewData(): array
    {
        return [
            'globals' => Setting::globals(),
            'currentLocale' => LaravelLocalization::getCurrentLocale(),
            'availableLocales' => LaravelLocalization::getSupportedLocales(),
        ];
    }
}
