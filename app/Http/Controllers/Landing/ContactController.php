<?php

declare(strict_types=1);

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\Landing\LandingContact;
use App\Services\Landing\LandingContent;
use App\Services\Landing\LandingMap;
use App\Services\Landing\LandingSocialLinks;
use App\Services\Landing\LandingTexts;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function __construct(private readonly LandingTexts $texts) {}

    /** The contacts the admin set up, to choose from. */
    public function index(LandingContact $contact, LandingContent $content, LandingMap $map, LandingSocialLinks $social): View
    {
        return view('landing.pages.contact.index', [
            'agents' => $contact->agents(),
            'socialLinks' => $social->all(),
            'contact' => $this->details(),
            'subsidiaries' => $map->pins($content->locations()),
        ]);
    }

    /** The page of one contact. An unknown or switched-off contact is a 404. */
    public function show(LandingContact $contact, LandingContent $content, LandingMap $map, string $slug): View
    {
        $agent = $contact->find($slug);

        abort_if($agent === null, 404);

        return view('landing.pages.contact.show', [
            'agent' => $agent,
            'contact' => $this->details(),
            'subsidiaries' => $map->pins($content->locations()),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function details(): array
    {
        return $this->texts->contact();
    }
}
