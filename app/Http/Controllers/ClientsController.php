<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\View\View;

class ClientsController extends Controller
{
    public function __invoke(): View
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => __('site.clients.page_heading'),
            'description' => __('site.meta.clients_description'),
            'url' => lroute('clients'),
            'inLanguage' => current_locale_is_en() ? 'en' : 'id',
        ];

        return view('pages.clients', [
            'clients' => Client::active()->ordered()->get(),
            'schema' => $schema,
        ]);
    }
}
