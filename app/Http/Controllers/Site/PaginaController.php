<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\TextoInstitucional;

class PaginaController extends Controller
{
    public function privacidade()
    {
        seo()->titulo('Política de Privacidade');

        return view('site.privacidade', [
            'texto' => TextoInstitucional::porChave('privacidade'),
        ]);
    }
}
