<?php

namespace App\Http\Controllers;

use App\Services\Pricing;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', ['pricing' => Pricing::current()]);
    }
}
