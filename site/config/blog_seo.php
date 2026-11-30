<?php

// SEO overrides for individual blog posts, applied in code so the blog rows in the database stay untouched.
// 'title' / 'description' replace the <title> and meta description only (the visible H1 and article are unchanged).
// 'guides' => true adds a short "Planning your MBBS in China?" box under the article, linking to the keyword guides (config/seo_guides.php).
// Keyed by blog slug.
return [
    'posts' => [
        'jilin-university-foundation-programme-2027-applications-close-31-december-2026' => [
            'title' => 'Foundation Programme 2027: Apply by 31 December',
        ],
        'chinese-government-scholarship-2027-2028-environmental-engineering-masters-jilin-university' => [
            'title' => 'CSC 2027/28 Environmental Engineering Master\'s',
        ],
        'chinese-language-and-culture-study-jilin-university-spring-autumn-2027-intakes' => [
            'title' => 'Chinese Language Study 2027: Spring and Autumn',
        ],
        'masters-and-phd-applications-2027-28-open-december-2026-jilin-university' => [
            'title' => 'Master\'s and PhD 2027–28 Applications Open',
        ],
        'csca-exam-2026-27-dates-subjects-jilin-university-applicants' => [
            'title' => 'CSCA 2026-27: Dates, Subjects and Planning',
        ],
        'foundation-programme-or-direct-mbbs-jilin-university-which-route-2027' => [
            'title' => 'Foundation or Direct MBBS at Jilin University?',
        ],
        'hsk-at-jilin-university-which-programmes-need-it-and-which-do-not' => [
            'title' => 'HSK at Jilin University: Who Needs It',
        ],
    ],
];
