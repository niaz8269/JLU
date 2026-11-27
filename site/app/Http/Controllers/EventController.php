<?php

namespace App\Http\Controllers;

use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(private EventService $events)
    {
    }

    /** /events: all published events, newest first. */
    public function index()
    {
        $tableExists = $this->events->tableExists();

        return view('pages.events.index', [
            'table_exists' => $tableExists,
            'events' => $tableExists ? $this->events->cards() : [],
            'page_title' => 'Jilin University News & Events for Applicants',
            'page_description' => 'News and events for applicants to Jilin University, including application dates and intake announcements.',
            'page_keywords' => 'JLU events, campus events, medical university events, Jilin University news, webinars',
            'page_url' => 'https://jlu.cas.moe/events',
            'page_image' => 'https://jlu.cas.moe/images/logo.png',
            'body_class' => 'ds-page',
            'page_css' => ['css/design-system.css', 'css/events.css'],
        ]);
    }

    /** /event?slug=...: one published event; 404 page when missing. */
    public function show(Request $request)
    {
        $slug = $request->query('slug');
        $slug = is_string($slug) ? trim($slug) : '';
        $event = $this->events->findPublished($slug);

        if (! $event) {
            return response()->view('pages.events.not-found', [
                'page_title' => 'Event Not Found | JLU',
                'page_description' => 'The event you requested could not be found.',
                'page_keywords' => 'JLU events',
                'page_url' => 'https://jlu.cas.moe/events',
                'page_image' => 'https://jlu.cas.moe/images/logo.png',
                'body_class' => 'ds-page',
                'page_css' => ['css/design-system.css', 'css/event.css'],
            ], 404);
        }

        return view('pages.events.show', $this->events->postMeta($event) + [
            'event' => $event,
            'detail' => $this->events->detail($event),
        ]);
    }
}
