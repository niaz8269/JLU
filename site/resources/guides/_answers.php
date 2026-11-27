<?php

/*
| Short direct answers ("Quick answer" box) and key-facts tables shown at the top of each guide.
| They give Google and AI Overviews a 40–60 word answer they can quote. Every figure here must be listed
| in FACTS.md.
|
| When a guide file is added as resources/guides/{slug}.php, add an entry below keyed by the same slug:
|   'slug' => ['answer' => '...', 'facts' => $facts or a custom list of [label, value] rows],
*/

$facts = [
    ['Degree', 'MBBS (Bachelor of Medicine, Bachelor of Surgery), Clinical Medicine'],
    ['Duration', '6 years: 5 years of study + 1-year clinical internship'],
    ['Teaching language', 'English'],
    ['MOE status', 'On the MOE list of 1 June 2026, 100 seats'],
    ['Tuition', '¥36,000 per year'],
    ['Application fee', '¥600 (non-refundable once processed)'],
    ['Hostel', '¥25–35 per day (room upgrades extra)'],
    ['Entry requirements', 'Age 18 to 30; valid foreign passport; high-school graduation; 70 (or grade C) in mathematics, physics, chemistry and biology; an English proficiency certificate; medical-faculty interview; good health'],
    ['Intakes', 'Contact us for current intake dates'],
    ['Scholarship', 'Annual scholarship for MBBS students'],
];

return [
    'mbbs-at-jilin-university' => [
        'answer' => 'The MBBS at Jilin University in Changchun is taught in English over six years: five years of study and a one-year clinical internship. Tuition is ¥36,000 a year and the application fee is ¥600. Entry requires age 18 to 30, high-school graduation, 70 (or grade C) in mathematics, physics, chemistry and biology, an English proficiency certificate, and an interview run by the medical faculty.',
        'facts' => $facts,
    ],
    'jilin-university-foundation-program' => [
        'answer' => 'The Jilin University Foundation Programme is a one-semester pre-medical course, running from March to June 2027, for students preparing for the MBBS. Tuition is ¥12,000 per term. Applicants should be aged 18 to 30, and application materials are due by 31 December 2026. Registration on campus is on 1 March 2027, and top scorers are considered for priority MBBS admission.',
        'facts' => [
            ['Programme', 'Foundation (Bridging Medicine), pre-medical'],
            ['Duration', '1 semester, March to June 2027'],
            ['Tuition', '¥12,000 per term'],
            ['Hostel', '¥750–1,500 per month'],
            ['Age', '18 to 30'],
            ['Application deadline', '31 December 2026'],
            ['Registration', '1 March 2027 on campus'],
        ],
    ],
    'mbbs-fees-at-jilin-university' => [
        'answer' => 'MBBS tuition at Jilin University is ¥36,000 a year, with a ¥600 application fee and a hostel charge of ¥25 to ¥35 a day. Books, stationery, the dormitory deposit, airfare and personal expenses are extra. Contact us for the current insurance, residence permit, medical examination and living costs and for a total.',
        'facts' => [
            ['Tuition', '¥36,000 per year'],
            ['Application fee', '¥600'],
            ['Hostel', '¥25–35 per day'],
            ['Foundation tuition', '¥12,000 per term'],
            ['Refunds', 'Non-refundable once processed'],
            ['Totals', 'Contact us for the current figure'],
        ],
    ],
    'how-to-apply-mbbs-at-jilin-university' => [
        'answer' => 'The MBBS application at Jilin University has six steps: you check the entry requirements, prepare your documents including an English proficiency certificate, apply online with scans, receive a pre-admission letter, then apply for an X student visa using that letter and the JW202 form. You then travel to Changchun, register on campus and attend orientation.',
        'facts' => [
            ['Documents', 'General list: application form, high-school certificate and transcripts, photograph, passport copy, Foreigner Physical Examination Form, English proficiency certificate'],
            ['More documents', 'The university may ask for more'],
            ['Visa', 'X student visa with the JW202 form'],
            ['Application fee', '¥600'],
        ],
    ],
    'jilin-university-overview' => [
        'answer' => 'Jilin University is a public university in Changchun, founded in 1946 and under the Ministry of Education. It belongs to Project 985, Project 211 and the Double First-Class initiative, has four affiliated hospitals, seven campuses and 48 schools, and enrolled 78,377 students, including 1,923 international students, on 31 October 2026.',
        'facts' => [
            ['Founded', '1946'],
            ['Location', 'Changchun, Jilin Province'],
            ['Students', '78,377 (1,923 international), 31 October 2026'],
            ['Teachers', '6,281 full-time, 2,481 professors'],
            ['Status', 'Project 985, Project 211, Double First-Class'],
            ['Campuses and schools', '7 campuses in six districts, 48 schools in nine faculties'],
            ['Hospitals', 'Four affiliated hospitals'],
            ['Academic strengths', '20 disciplines in the global top 1% of ESI'],
        ],
    ],
    'moe-listed-mbbs-universities-in-china' => [
        'answer' => 'The Ministry of Education list of 1 June 2026 names 43 universities for the English-taught MBBS for international students, with 2,790 seats in total. Jilin University is first on the list with 100 seats (list order, not a ranking). The full table of universities and seats is on this page.',
        'facts' => [
            ['Issued', '1 June 2026'],
            ['Universities', '43'],
            ['Seats in total', '2,790'],
            ['Jilin University', 'On the list, 100 seats (list order, not a ranking)'],
        ],
    ],
];
