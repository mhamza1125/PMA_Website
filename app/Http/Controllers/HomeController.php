<?php

namespace App\Http\Controllers;

use App\Services\Pricing;
use App\Support\OrderFormToken;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $pricing = Pricing::current();

        return view('home', [
            'pricing' => $pricing,
            'formToken' => OrderFormToken::reuseOrIssue(old('form_token'), $pricing),
        ]);
    }
}
