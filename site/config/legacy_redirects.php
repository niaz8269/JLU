<?php

/*
| Old / mistyped addresses that Google (Search Console "Not found (404)") or old links still use.
| Each becomes a permanent 301 to the closest real page, so visitors and link signals are not lost.
| Add entries here only when the JLU site has its own 404s in Search Console.
*/
return [
    // path => destination
    'paths' => [
        '/apply' => '/login',
        '/mbbs-in-china' => '/mbbs',
        '/index.html' => '/',
        '/introduction.html' => '/about',
        '/contact.html' => '/contact',
    ],

    // any file path below /downloads/ that does not exist (old brochure / form links) goes to the downloads page
    'downloads_fallback' => '/downloads',

    // old /blog-post?slug=<old> addresses of renamed or removed posts => destination
    'blog_slugs' => [],
];
