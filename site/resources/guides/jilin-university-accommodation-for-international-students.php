<?php

// Every fact on this page is listed in FACTS.md.

return [
    'updated' => '2026-11-27',
    'title' => 'Jilin University Accommodation for International Students',
    'description' => 'Hostel options at Jilin University: Youyi Guesthouse, Daxuecheng and Hexie Jiayuan international student dormitories, with daily and monthly rates in RMB.',
    'keywords' => 'Jilin University hostel, Jilin University accommodation, Jilin University dormitory, Youyi Guesthouse, Daxuecheng dormitory, Hexie Jiayuan, Jilin University hostel fee',
    'eyebrow' => 'Accommodation',
    'h1' => 'Where International Students Live at Jilin University',
    'lead' => 'Accommodation is charged separately from tuition, and the rate depends on the building and on your programme. This guide lists the international student residences, their rates and what is not included.',
    'crumb' => 'Jilin University accommodation',
    'cta' => 'Ask about a room',
    'answer' => "International students at Jilin University can stay at the Youyi Guesthouse (¥40–60 per day per bed), the Daxuecheng International Student Dormitory (¥25–50 per day per bed) or the Hexie Jiayuan International Student Dormitory (¥1,200–1,300 per month per suite). Stomatology (BDS) hostel rates are ¥25–35 per day. For MBBS and Foundation accommodation, contact us.",
    'facts' => [
        ['Youyi Guesthouse', '¥40–60 per day per bed'],
        ['Daxuecheng International Student Dormitory', '¥25–50 per day per bed'],
        ['Hexie Jiayuan International Student Dormitory', '¥1,200–1,300 per month per suite'],
        ['BDS hostel', '¥25–35 per day'],
    ],
    'sections' => [

        ['id' => 'rates', 'eyebrow' => 'Rates', 'h' => 'Residences and rates', 'p' => [
            "Rates are in Chinese yuan. Daily rates are per bed, and the Hexie Jiayuan rate is per suite for a month. We do not convert them to other currencies. The Youyi Guesthouse and the Daxuecheng dormitory are priced per bed per day, while Hexie Jiayuan is priced per suite per month, so the three cannot be compared until you convert them to the same period.",
        ], 'table' => [
            'caption' => 'International student residences',
            'head' => ['Residence', 'Rate'],
            'rows' => [
                ['Youyi Guesthouse', '¥40–60 per day per bed'],
                ['Daxuecheng International Student Dormitory', '¥25–50 per day per bed'],
                ['Hexie Jiayuan International Student Dormitory', '¥1,200–1,300 per month per suite'],
            ],
        ], 'img' => ['src' => 'images/campus2.webp', 'alt' => 'A building on the Jilin University campus', 'caption' => 'Jilin University campus.']],

        ['id' => 'mbbs', 'eyebrow' => 'MBBS', 'h' => 'Hostel for MBBS and BDS students', 'p' => [
            "Stomatology (BDS) students pay ¥25 to ¥35 per day for the hostel. For MBBS accommodation, contact us for the current information.",
        ], 'link' => ['mbbs-fees-at-jilin-university', 'Read the MBBS fee guide'], 'img' => ['src' => 'images/campus3.webp', 'alt' => 'Jilin University building and lawn', 'caption' => 'Jilin University campus.']],

        ['id' => 'foundation', 'eyebrow' => 'Foundation', 'h' => 'Accommodation for the Foundation programme', 'p' => [
            "The Foundation programme runs for six months, from March to September, and registration is on 1 March 2027, so arrive in time to settle in before classes begin. Contact us for accommodation information.",
        ], 'link' => ['jilin-university-foundation-program', 'Read the Foundation programme guide'], 'img' => ['src' => 'images/campus4.webp', 'alt' => 'The Qianwei campus of Jilin University', 'caption' => 'Jilin University campus.']],

        ['id' => 'compare', 'eyebrow' => 'Comparing', 'h' => 'Comparing daily and monthly prices', 'p' => [
            "The dormitory prices above are quoted per bed per day, except the Hexie Jiayuan suite, which is quoted per month. A suite is not a single bed, so ask us how many people it houses before you compare it with a per-bed price.",
            "When you write to us, tell us your programme and your expected arrival date, and we will help you with the residence that applies to you.",
        ], 'img' => ['src' => 'images/campus13.webp', 'alt' => 'A view of Changchun city', 'caption' => 'Changchun.']],

        ['id' => 'extras', 'eyebrow' => 'Costs', 'h' => 'What the hostel rate does not cover', 'p' => [
            "For other costs, contact us. Confirm the building and room type in writing before you pay.",
        ], 'img' => ['src' => 'images/campus11.webp', 'alt' => 'A street view of Changchun', 'caption' => 'Changchun.']],

        ['id' => 'scholarship', 'eyebrow' => 'Funded places', 'h' => 'Accommodation under the Chinese Government Scholarship', 'p' => [
            "Students on the Environmental Engineering master's under the Chinese Government Scholarship have on-campus accommodation funded as part of the scholarship, alongside tuition, a living allowance and medical insurance.",
        ], 'link' => ['jilin-university-scholarships', 'Read the scholarships guide'], 'img' => ['src' => 'images/campus12.webp', 'alt' => 'A view of Changchun city', 'caption' => 'Changchun.']],
    ],
    'faqs' => [
        ['How much is the hostel at Jilin University?', 'It depends on the building and programme: ¥25–35 per day for the BDS hostel, and the residence rates in the table above. For MBBS and Foundation accommodation, contact us.'],
        ['What international student dormitories are there?', 'The Youyi Guesthouse, the Daxuecheng International Student Dormitory and the Hexie Jiayuan International Student Dormitory.'],
        ['Which residence is priced by the month?', 'The Hexie Jiayuan International Student Dormitory, at ¥1,200 to ¥1,300 per month per suite.'],
        ['What does MBBS accommodation cost?', 'Contact us for other costs, including accommodation.'],
        ['Is accommodation free on a scholarship?', 'Students on the Chinese Government Scholarship for Environmental Engineering have on-campus accommodation funded.'],
    ],
];
