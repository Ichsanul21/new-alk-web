<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PrivacyController extends Controller
{
    public function __invoke(): View
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => __('site.privacy_page.title'),
            'description' => __('site.meta.privacy_description'),
            'url' => lroute('privacy'),
            'inLanguage' => current_locale_is_en() ? 'en' : 'id',
        ];

        return view('pages.privacy', ['schema' => $schema]);
    }
}
