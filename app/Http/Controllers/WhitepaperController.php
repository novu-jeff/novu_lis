<?php

namespace App\Http\Controllers;

use App\Support\WhitePaperDocx;
use Illuminate\View\View;

class WhitepaperController extends Controller
{
    public function index(): View
    {
        return view('whitepaper.index', $this->viewData());
    }

    public function download(WhitePaperDocx $docx)
    {
        return $docx->download(
            'whitepaper.index',
            $this->viewData(),
            'WP_LIS.docx',
            'LIS White Paper',
            'Legislative Information System'
        );
    }

    private function viewData(): array
    {
        return [
            'productName' => 'LIS',
            'productLabel' => 'Legislative Information System',
            'homeRoute' => route('home.index'),
            'loginRoute' => \Illuminate\Support\Facades\Route::has('members.login')
                ? route('members.login')
                : route('home.index'),
            'loginLabel' => \Illuminate\Support\Facades\Route::has('members.login')
                ? 'SB Member Login'
                : 'Home',
        ];
    }
}
