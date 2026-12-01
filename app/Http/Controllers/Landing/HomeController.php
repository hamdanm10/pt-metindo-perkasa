<?php

declare(strict_types=1);

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Articles\LandingArticles;
use App\Services\Landing\LandingMarketplaces;
use App\Services\Landing\LandingProfessorMessages;
use App\Services\Landing\LandingServices;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(LandingArticles $articles, LandingServices $services, LandingProfessorMessages $professor, LandingMarketplaces $marketplaces): View
    {
        return view('landing.home', [
            'articles' => $articles->latest(app()->getLocale(), LandingArticles::LATEST),
            'services' => $services->all(app()->getLocale()),
            'professorMessages' => $professor->all(app()->getLocale()),
            'marketplaces' => $marketplaces->all(),
        ]);
    }
}
