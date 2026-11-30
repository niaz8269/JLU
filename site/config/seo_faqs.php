<?php

/*
| Code-side FAQs for the main pages (and, later, selected blog posts).
| They are shown on the page and marked up as FAQPage, so search engines and AI answers can quote them.
| No database rows are changed: admin-managed FAQs still come first, these are added after them
| (a question that the admin already has is not repeated).
|
| RULE: every answer may use only facts listed in FACTS.md. Never state a figure, date or recognition claim that is not in FACTS.md;
| where a figure is missing, write "Contact us for the current figure." without explaining why.
*/

$q = [
    'moe' => ['Is Jilin University on the MOE list for English-taught MBBS?', 'Yes. Jilin University is on the Ministry of Education list issued on 1 June 2026, with 100 seats (list order, not a ranking). The list has 43 universities and 2,790 seats in total.'],
    'moe_count' => ['How many MOE listed MBBS universities are there in China?', 'The Ministry of Education list of 1 June 2026 names 43 universities for the English-taught MBBS for international students, with 2,790 seats in total.'],
    'about' => ['What is Jilin University?', 'Jilin University (JLU, 吉林大学) is a public university under the Ministry of Education, in Changchun, Jilin Province. It was founded in 1946, has seven campuses in six districts of Changchun and four affiliated hospitals, and is a Project 985, Project 211 and Double First-Class university.'],
    'students' => ['How big is Jilin University and does it have international students?', 'As of 31 October 2026 Jilin University has 78,377 enrolled students, including 1,923 international students, and 6,281 full-time teachers, of whom 2,481 are professors.'],
    'hospitals' => ['Which hospitals are affiliated with Jilin University?', 'The four affiliated hospitals are The First Hospital of Jilin University, The Second Hospital of Jilin University, The Third Hospital (China-Japan Union Hospital) and the Hospital of Stomatology.'],
    'ranking' => ['What are the academic strengths of Jilin University?', 'Twenty disciplines of Jilin University are in the global top 1% of ESI, and Chemistry is in the top 1‱. The university also has seven state key laboratories and partnerships with 320 universities and institutes in 45 countries and regions.'],
    'english' => ['Is MBBS at Jilin University taught in English?', 'Yes. The Clinical Medicine (MBBS) programme is taught in English for international students.'],
    'hsk' => ['Do I need HSK or Chinese to apply for MBBS at Jilin University?', 'HSK-4 is not required in the first year. The English requirement is an English proficiency certificate.'],
    'duration' => ['How long is MBBS at Jilin University?', 'The MBBS takes six years: five years of study followed by a one-year clinical internship.'],
    'internship' => ['Where can I do the one-year internship?', 'The internship can be done at Jilin University affiliated hospitals, in your home country or elsewhere, subject to the university\'s approval.'],
    'clinical' => ['Is MBBS in China the same as Clinical Medicine?', 'Yes. At Jilin University the English-taught Clinical Medicine degree leads to the MBBS.'],
    'fee_total' => ['What are the MBBS fees at Jilin University?', 'MBBS tuition at Jilin University is ¥35,000 per year. Contact us for other costs.'],
    'fee_tuition' => ['What is the MBBS tuition fee?', 'MBBS tuition at Jilin University is ¥35,000 per year.'],
    'living' => ['How much does it cost to live in Changchun as a student?', 'Contact us for the current figure.'],
    'eligibility' => ['What are the eligibility requirements for MBBS at Jilin University?', 'Eight requirements apply: age 18 to 30 (applicants under 18 need a guardian\'s guarantee); a non-Chinese citizen holding a valid foreign passport; high-school graduation or equivalent; mathematics, physics, chemistry and biology at 70 (or grade C) or above; an English proficiency certificate; an interview run by the medical faculty, which decides the final admission; good health with respect for Chinese law and the university\'s rules; and a CSCA (China Scholastic Competency Assessment) result.'],
    'percent' => ['What percentage is required for MBBS at Jilin University?', 'Mathematics, physics, chemistry and biology must each be at 70 (or grade C) or above.'],
    'age' => ['Is there an age limit for MBBS at Jilin University?', 'Applicants must be 18 to 30 years old. Applicants under 18 need a guardian\'s guarantee.'],
    'documents' => ['Which documents do I need to apply for MBBS?', 'Prepare the online application form, your high-school certificate and transcripts, a recent photograph, a passport copy, the Foreigner Physical Examination Form, your English proficiency certificate and your CSCA transcript. This is a general list, and the university may ask for more.'],
    'apply' => ['How do I apply for MBBS at Jilin University?', 'Check the entry requirements, prepare your documents and apply online with scans. You then receive the pre-admission letter and should pay the fees promptly. With the letter and the JW202 form (signed by hand) you apply for an X student visa, travel to Changchun, and register and attend orientation.'],
    'intakes' => ['When are the MBBS intakes and deadlines?', 'Contact us for the current intake dates.'],
    'seats' => ['How many MBBS seats does Jilin University have?', 'The MOE list of 1 June 2026 shows 100 seats for Jilin University (list order, not a ranking). About 250 MBBS students study at the university at present, 100 of whom enrolled in 2025.'],
    'visa' => ['Which visa do I need to study MBBS in China?', 'You apply for an X student visa using the pre-admission letter and the JW202 form from the university. The JW202 form must be signed by hand: digital signatures are not accepted.'],
    'foundation' => ['What is the Foundation (Pre-Medical) programme?', 'It is a 6-month English-taught pre-medical programme running from March to September, ending in a certificate of completion. Successful completion gives a chance to enter the clinical medicine bachelor, and top scorers are considered for priority MBBS admission.'],
    'foundation_fees' => ['How much does the Foundation programme cost?', 'The Foundation course lasts 6 months, from March to September, and the application fee is ¥600 with tuition of ¥6,000 per semester. For the hostel, live off campus or pay ¥750 per month for the university hostel.'],
    'foundation_apply' => ['Who can apply for the Foundation programme and by when?', 'Applicants should be 18 to 30 years old (inclusive), high-school graduates and in good health: no severe myopia or colour blindness, and any infectious disease (hepatitis B, HIV, tuberculosis) or chronic disease must be cured before applying. Application materials are due by 31 December 2026, and on-campus registration is on 1 March 2027.'],
    'foundation_docs' => ['Which documents are needed for the Foundation programme?', 'Seven items: the online application form; high-school graduation certificate; official transcripts; the passport identity page; the Foreigner Physical Examination Form; a language proficiency certificate; and a recent photograph. After the preliminary review there is a faculty review and a remote interview.'],
    'scholarship' => ['Does Jilin University offer a scholarship for MBBS students?', 'Yes. The MBBS scholarship is ¥8,000 a year for good-performing students, based on performance in class exams, attendance and class behaviour.'],
    'scholarship_amount' => ['How much is the annual scholarship?', 'The MBBS scholarship is ¥8,000 a year.'],
    'scholarship_gov' => ['Can I get a Chinese Government (CSC) scholarship?', 'The 2027/2028 Chinese Government Scholarship Excellence programmes at Jilin University include Environmental Engineering, an English-taught two-year master\'s: apply by 8 January 2027. It covers tuition, on-campus accommodation, a living allowance and comprehensive medical insurance. Contact us for the other programmes.'],
    'scholarship_without' => ['Can I study MBBS at Jilin University without a scholarship?', 'Yes. MBBS tuition is ¥35,000 per year. Contact us for other costs.'],
    'scholarship_basis' => ['What is the annual scholarship based on?', 'It is for good-performing students, based on performance in class exams, attendance and class behaviour.'],
    'who' => ['Who runs this website?', 'This site offers admissions guidance and application support for Jilin University. Our team helps you with documents, applications and arrival planning.'],
    'contact' => ['How can I contact you?', 'Email info@jlu.cas.moe or admissions@jlu.cas.moe, or message us on WhatsApp at +86 176 4041 2827 or +86 180 4156 6030. WeChat QR codes are in the chat window.'],
];

$pick = fn (string ...$keys) => array_map(fn ($k) => $q[$k], $keys);

return [
    'home' => $pick('moe', 'about', 'english', 'hsk', 'duration', 'fee_total', 'eligibility', 'documents', 'apply', 'foundation', 'scholarship', 'who'),
    'mbbs' => $pick('duration', 'clinical', 'moe', 'english', 'hsk', 'eligibility', 'documents', 'internship', 'hospitals', 'seats', 'intakes'),
    'fees' => $pick('fee_total', 'fee_tuition', 'living', 'foundation_fees', 'scholarship_without'),
    'admissions' => $pick('eligibility', 'percent', 'age', 'documents', 'apply', 'hsk', 'visa', 'intakes', 'foundation_apply', 'foundation_docs', 'contact'),
    'scholarships' => $pick('scholarship', 'scholarship_basis', 'scholarship_amount', 'scholarship_gov', 'scholarship_without', 'fee_tuition', 'foundation', 'contact'),

    // Blog posts by slug => $pick(...). Empty for the JLU site until it has its own posts.
    'blogs' => [],
];
