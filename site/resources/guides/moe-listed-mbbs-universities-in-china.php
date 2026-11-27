<?php

// The list is in resources/guides/_shared.php.

$s = require __DIR__ . '/_shared.php';

return [
    'updated' => '2026-11-27',
    'title' => 'MOE Listed MBBS Universities in China: Full List of 43',
    'description' => 'The Ministry of Education list of 1 June 2026: 43 universities for the English-taught MBBS, 2,790 seats, with Jilin University on the list (100 seats).',
    'keywords' => 'MOE listed MBBS universities in China, MOE listed MBBS universities, list of MBBS universities in China, English taught MBBS China, Jilin University MOE list',
    'eyebrow' => 'University list',
    'h1' => 'MOE Listed MBBS Universities in China: The Full List of 43',
    'lead' => 'The complete list of universities named in the Ministry of Education list of 1 June 2026, with the number of seats for each, and where Jilin University stands on it.',
    'crumb' => 'MOE listed MBBS universities',
    'cta' => 'Ask about the list',
    'sections' => [

        ['id' => 'overview', 'eyebrow' => 'Overview', 'h' => 'What the list is', 'p' => [
            "The Ministry of Education list issued on 1 June 2026 names 43 universities for the English-taught MBBS for international students, with 2,790 seats in total. The table below shows each name with its number of seats.",
            "Jilin University is first on the list, with 100 seats (list order, not a ranking).",
        ], 'img' => ['src' => 'images/campus2.webp', 'alt' => 'A building on the Jilin University campus', 'caption' => 'Jilin University, first on the list.']],

        ['id' => 'full-list', 'eyebrow' => 'Full list', 'h' => 'The 43 universities and their seats', 'p' => [
            "The Ministry of Education list issued on 1 June 2026 names 43 universities. Jilin University is first, with 100 seats (list order, not a ranking).",
        ], 'table' => [
            'caption' => 'MOE list of 1 June 2026',
            'head' => ['No.', 'University', 'Seats'],
            'rows' => $s['moeRows'],
        ], 'img' => ['src' => 'images/campus3.webp', 'alt' => 'Jilin University building and lawn', 'caption' => 'Jilin University.']],

        ['id' => 'how-to-use', 'eyebrow' => 'Using the list', 'h' => 'How to use the list', 'p' => [
            "Use the list to check that a university you are considering is named on it, and compare the seat numbers if you want a sense of scale.",
        ], 'img' => ['src' => 'images/campus4.webp', 'alt' => 'A campus of Jilin University', 'caption' => 'A Jilin University campus.']],

        ['id' => 'jilin', 'eyebrow' => 'Jilin University', 'h' => 'Jilin University on the list', 'p' => [
            "Jilin University offers the English-taught MBBS in Changchun. It is a six-year programme with tuition of ¥35,000 per year. Read our programme guide, fees guide and application guide for the details. Jilin University is a public university under the Ministry of Education in Changchun, Jilin Province, and belongs to Project 985, Project 211 and the Double First-Class initiative. The MBBS runs for six years: five years of study and a one-year supervised clinical internship. Tuition is ¥35,000 per year. HSK-4 is not required in the first year, and the teaching language is English. Applicants also provide an English proficiency certificate and a CSCA (China Scholastic Competency Assessment) result.",
        ], 'link' => ['mbbs-at-jilin-university', 'Read the MBBS guide'], 'img' => ['src' => 'images/campus5.webp', 'alt' => 'Front view of a Jilin University building', 'caption' => 'Front view of a Jilin University building.']],
    ],
    'faqs' => [
        ['How many universities are on the list?', '43 universities, with 2,790 seats in total, on the Ministry of Education list of 1 June 2026.'],
        ['Where is Jilin University on the list?', 'It is first, with 100 seats. The order follows the list and is not a ranking.'],
        ['When was the list issued?', 'The Ministry of Education issued the list on 1 June 2026.'],
        ['Is the order of the list a ranking?', 'No. The order is the list order, not a ranking of quality.'],
    ],
];
