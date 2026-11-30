<?php

// Every fact on this page is listed in FACTS.md.

return [
    'updated' => '2026-11-27',
    'title' => 'Jilin University Tuition Fees: All Programmes (RMB)',
    'description' => "Jilin University tuition fees by programme: MBBS ¥35,000, BDS ¥50,000, other bachelor's, master's, PhD, Foundation and hostel rates, in RMB.",
    'keywords' => 'Jilin University tuition fee, Jilin University fees, Jilin University tuition for international students, JLU fee structure, Jilin University master fee, Jilin University hostel fee',
    'eyebrow' => 'Fee guide',
    'h1' => 'Jilin University Tuition Fees for International Students, Programme by Programme',
    'lead' => 'One page with the yearly tuition for every programme, grouped by level, followed by the hostel rates. Where a figure is marked contact us, ask us for the current amount.',
    'crumb' => 'Jilin University tuition fees',
    'cta' => 'Ask about fees',
    'answer' => "Tuition at Jilin University is charged in RMB per academic year. English-taught bachelor's fees listed here range from ¥23,000 to ¥50,000, with the MBBS at ¥35,000. Chinese-taught bachelor's programmes cost ¥19,000 to ¥25,000. Master's tuition runs from ¥21,000 to ¥33,000 and PhD tuition from ¥25,000 to ¥35,000. The six-month Foundation programme has an application fee of ¥600 and tuition of ¥6,000 per semester.",
    'facts' => [
        ['Currency', 'Chinese yuan (¥), per academic year unless noted'],
        ['MBBS', '¥35,000 per year'],
        ['Stomatology (BDS)', '¥50,000 per year'],
        ['Foundation programme tuition', '¥6,000 per semester'],
        ['Foundation application fee', '¥600'],
        ['Chinese Language and Culture Study', 'Contact us for the fee'],
    ],
    'sections' => [

        ['id' => 'english-bachelor', 'eyebrow' => 'Bachelor', 'h' => "English-taught bachelor's programmes", 'p' => [
            "All amounts are in Chinese yuan and are charged per academic year. We do not convert them into other currencies.",
        ], 'table' => [
            'caption' => "Tuition for English-taught bachelor's programmes",
            'head' => ['Programme', 'Length', 'Tuition per year'],
            'rows' => [
                ['MBBS (Clinical Medicine)', '6 years (5 + 1 internship)', '¥35,000'],
                ['Stomatology (BDS)', '5 years (4 + 1 clinical internship)', '¥50,000'],
                ['Pharmacy', '4 years', '¥28,000'],
                ['Clinical Pharmacy', '5 years', '¥28,000'],
                ['Computer Sciences', '4 years', '¥25,000'],
                ['Mechanical Engineering', '4 years', '¥23,000'],
                ['Transportation Engineering', '4 years', '¥23,000'],
                ['Law, Nursing, Automotive Engineering', 'Contact us', 'Contact us for the current figure'],
            ],
        ], 'img' => ['src' => 'images/campus2.webp', 'alt' => 'A building on the Jilin University campus', 'caption' => 'Jilin University campus.']],

        ['id' => 'chinese-bachelor', 'eyebrow' => 'Chinese-taught', 'h' => "Chinese-taught bachelor's majors", 'p' => [
            "The 35 Chinese-taught bachelor's majors fall into three fee bands. Humanities and Social Sciences cost ¥19,000 a year, and so do Science, Engineering and Agriculture. Art and Physical Education cost ¥25,000 a year.",
            "These programmes are open to applicants with a valid foreign passport, aged 18 to 30, who have completed high school and reach the HSK level set for the programme.",
        ], 'img' => ['src' => 'images/campus3.webp', 'alt' => 'Jilin University building and lawn', 'caption' => 'Jilin University campus.']],

        ['id' => 'postgraduate', 'eyebrow' => 'Postgraduate', 'h' => "Master's and PhD tuition", 'p' => [
            "Postgraduate tuition depends on the field and the language of teaching. The Medical Science figure for Chinese-taught programmes can differ between schools. Contact us for the figure for your school.",
        ], 'table' => [
            'caption' => "Master's and PhD tuition per year",
            'head' => ['Field', "Master's", 'PhD'],
            'rows' => [
                ['Humanities and Social Sciences (Chinese-taught)', '¥21,000', '¥25,000'],
                ['Science, Engineering and Agriculture (Chinese-taught)', '¥24,000', '¥29,000'],
                ['Medical Science (Chinese-taught)', '¥29,000', '¥33,000'],
                ['Medical (English-taught, Medical Sciences faculty)', '¥33,000', '¥35,000'],
            ],
        ], 'link' => ['jilin-university-masters-and-phd-for-international-students', "Read the master's and PhD guide"], 'img' => ['src' => 'images/campus4.webp', 'alt' => 'The Qianwei campus of Jilin University', 'caption' => 'Jilin University campus.']],

        ['id' => 'foundation', 'eyebrow' => 'Foundation', 'h' => 'Foundation and language programme fees', 'p' => [
            "The Foundation (Pre-Medical) programme is a six-month course, running from March to September. The application fee is ¥600 and tuition is ¥6,000 per semester.",
            "The non-degree Chinese Language and Culture Study has its own fee. Contact us for the current figure.",
        ], 'link' => ['jilin-university-foundation-program', 'Read the Foundation programme guide'], 'img' => ['src' => 'images/campus5.webp', 'alt' => 'Front view of a Jilin University building', 'caption' => 'Jilin University campus.']],

        ['id' => 'hostel', 'eyebrow' => 'Accommodation', 'h' => 'Hostel rates', 'p' => [
            "Accommodation is charged separately from tuition for the BDS, where the hostel costs ¥25 to ¥35 per day. For MBBS and Foundation accommodation, contact us for other costs.",
            "For the three international student residences and their rates, see the accommodation guide.",
        ], 'link' => ['jilin-university-accommodation-for-international-students', 'See the accommodation guide'], 'img' => ['src' => 'images/campus8.webp', 'alt' => 'A Jilin University building seen from the campus path', 'caption' => 'Jilin University campus.']],

        ['id' => 'extras', 'eyebrow' => 'Planning', 'h' => 'What the fees leave out', 'p' => [
            "For other costs, contact us.",
            "For a Chinese Government Scholarship place in Environmental Engineering, tuition, on-campus accommodation, a living allowance and comprehensive medical insurance are funded. The application fee for that programme is ¥600.",
        ], 'link' => ['jilin-university-scholarships', 'Read the scholarships guide'], 'img' => ['src' => 'images/campus12.webp', 'alt' => 'A view of Changchun city', 'caption' => 'Changchun.']],
    ],
    'faqs' => [
        ['How much is Jilin University MBBS tuition?', '¥35,000 per year. Contact us for other costs.'],
        ['How much does the BDS cost?', 'Stomatology (BDS) tuition is ¥50,000 per year. HSK 4 must be passed before an internship in China.'],
        ['What are the master\'s fees?', "Master's tuition is ¥21,000 for Humanities and Social Sciences, ¥24,000 for Science, Engineering and Agriculture, ¥29,000 for Chinese-taught Medical Science and ¥33,000 for English-taught Medical programmes."],
        ['How much is the hostel?', 'The BDS hostel costs ¥25 to ¥35 per day, and the residence rates are listed in the accommodation guide. For MBBS and Foundation accommodation, contact us for other costs.'],
        ['What is the fee for Law, Nursing or Automotive Engineering?', 'Contact us for the current figure.'],
        ['What does the Foundation programme cost?', 'The six-month Foundation course, March to September, has an application fee of ¥600 and tuition of ¥6,000 per semester.'],
    ],
];
