<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    /** صفحة بوابة البداية index.html. */
    public function index(): View
    {
        return view('pages.index');
    }
}
