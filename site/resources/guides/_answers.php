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
    ['Tuition', '¥35,000 per year'],
    ['Entry requirements', 'Age 18 to 30; valid foreign passport; high-school graduation; 70 (or grade C) in mathematics, physics, chemistry and biology; an English proficiency certificate; medical-faculty interview; good health; a CSCA result'],
    ['Intakes', 'Contact us for current intake dates'],
    ['Scholarship', '¥8,000 a year for good-performing students'],
];

return [
    'mbbs-at-jilin-university' => [
        'answer' => 'The MBBS at Jilin University in Changchun is taught in English over six years: five years of study and a one-year clinical internship. Tuition is ¥35,000 a year. Entry has eight requirements, including age 18 to 30, high-school graduation, an English proficiency certificate, a CSCA result and an interview run by the medical faculty.',
        'facts' => $facts,
    ],
    'jilin-university-foundation-program' => [
        'answer' => 'The Jilin University Foundation Programme is a 6-month pre-medical course, running from March to September, for students preparing for the MBBS. The application fee is ¥600 and tuition is ¥6,000 per semester. Applicants should be aged 18 to 30, and application materials are due by 31 December 2026. Registration on campus is on 1 March 2027, and top scorers are considered for priority MBBS admission.',
        'facts' => [
            ['Programme', 'Foundation (Bridging Medicine), pre-medical'],
            ['Duration', '6 months, March to September'],
            ['Application fee', '¥600'],
            ['Tuition', '¥6,000 per semester'],
            ['Hostel', 'Off campus, or ¥750 per month in the university hostel'],
            ['Age', '18 to 30'],
            ['Application deadline', '31 December 2026'],
            ['Registration', '1 March 2027 on campus'],
        ],
    ],
    'mbbs-fees-at-jilin-university' => [
        'answer' => 'MBBS tuition at Jilin University is ¥35,000 per year. The degree takes six years: five years of study and a one-year clinical internship, taught in English in Changchun. The Foundation course before the MBBS lasts six months, from March to September, and has an application fee of ¥600 and tuition of ¥6,000 per semester. Contact us for other costs.',
        'facts' => [
            ['MBBS tuition', '¥35,000 per year'],
            ['Foundation application fee', '¥600'],
            ['Foundation tuition', '¥6,000 per semester'],
            ['Other costs', 'Contact us'],
        ],
    ],
    'how-to-apply-mbbs-at-jilin-university' => [
        'answer' => 'The MBBS application at Jilin University has six steps: you check the entry requirements, prepare your documents including an English proficiency certificate and a CSCA transcript, apply online with scans, receive a pre-admission letter, then apply for an X student visa using that letter and the JW202 form. You then travel to Changchun, register on campus and attend orientation.',
        'facts' => [
            ['Documents', 'General list: application form, high-school certificate and transcripts, photograph, passport copy, Foreigner Physical Examination Form, English proficiency certificate, CSCA transcript'],
            ['More documents', 'The university may ask for more'],
            ['Visa', 'X student visa with the JW202 form'],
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
