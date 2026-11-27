<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;

class GalleryController extends Controller
{
    private const TITLES = [
        'campus' => 'Campus Photos',
        'events' => 'University Events',
        'student-life' => 'Student Life',
        'facilities' => 'Facilities',
        'virtual-tour' => 'Virtual Tour',
    ];

    /** /gallery: published images grouped by category. */
    public function index()
    {
        $items = GalleryItem::query()->where('is_published', 1)->orderBy('sort_order')->orderBy('id')->get();

        $sections = [];
        foreach ($items as $g) {
            $cat = $g->category ?: 'gallery';
            $sections[$cat]['id'] = $cat;
            $sections[$cat]['title'] = self::TITLES[$cat] ?? ucwords(str_replace('-', ' ', $cat));
            $sections[$cat]['images'][] = [
                'src' => (string) $g->image_path,
                'title' => (string) $g->title,
                'alt' => $g->title ?: 'Gallery image',
            ];
        }

        return view('pages.gallery', [
            'has_items' => $items->isNotEmpty(),
            'sections' => array_values($sections),
            'page_title' => 'Jilin University Gallery | Campus & Changchun Photos',
            'page_description' => "Photos of Jilin University and the city of Changchun, China: campus buildings, city views and winter scenes for prospective students.",
            'page_keywords' => 'Jilin University gallery, campus photos, Changchun photos',
            'page_url' => 'https://jlu.cas.moe/gallery',
            'page_image' => 'https://jlu.cas.moe/images/logo.png',
            'body_class' => 'ds-page',
            'page_css' => ['css/design-system.css', 'css/gallery.css'],
        ]);
    }
}
