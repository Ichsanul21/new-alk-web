<?php

namespace App\Http\Controllers;

use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $from = '/'.ltrim($request->path() === '/' ? '' : $request->path(), '/');
        $redirect = Redirect::query()->where('from_path', $from)->first();

        if (! $redirect) {
            abort(404);
        }

        $redirect->increment('hits');

        return redirect()->to($redirect->to_path, $redirect->status_code ?: 301);
    }
}
