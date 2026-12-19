<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Project;
use Illuminate\Http\Response;

class LlmsFullController extends Controller
{
    public function __invoke(): Response
    {
        return response()->view('seo.llms-full', [
            'baseUrl' => rtrim(url('/'), '/'),
            'projects' => Project::published()->where('is_sample', false)->ordered()->get(),
            'articles' => Article::published()->where('is_sample', false)->ordered()->get(),
        ])->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
