<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Setting;

class AboutController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $agency = Agency::firstOrFail();

        $team = [
            ['name' => 'Lic. Jhoselynn Santos', 'position' => 'Directora General', 'photo' => null],
            ['name' => 'Lic. Milagros Rojas', 'position' => 'Coordinadora de Operaciones', 'photo' => null],
            ['name' => 'Bach. Camila Huamán', 'position' => 'Guía Oficial de Turismo', 'photo' => null],
        ];

        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $theme = request('preview_theme') ?: session('preview_theme') ?: ($agency->active_theme ?? 'ethos_earth');

        return view("themes.{$theme}.public.about", compact('agency', 'team', 'settings'));
    }
}
