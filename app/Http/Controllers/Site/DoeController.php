<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\TextoInstitucional;
use App\Services\GeradorPix;

class DoeController extends Controller
{
    public function index(GeradorPix $pix)
    {
        seo()->titulo('Doe — Ajude a transformar vidas')->jsonLd(seo()->breadcrumbJsonLd([
            ['nome' => 'Home', 'url' => route('home')],
            ['nome' => 'Doe'],
        ]))->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'DonateAction',
            'recipient' => ['@type' => 'NGO', 'name' => 'Instituto Construindo Campeões'],
        ]);

        return view('site.doe', [
            'intro' => TextoInstitucional::porChave('doe_intro'),
            'impacto' => TextoInstitucional::porChave('doe_impacto'),
            'transparencia' => TextoInstitucional::porChave('doe_transparencia'),
            'qrCodeSvg' => $pix->qrCodeSvg(),
        ]);
    }
}
