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

    // Blog posts by slug => rows of [question, answer]. Every post must have at least five (tests/Feature/SeoFaqsTest.php).
    'blogs' => [

        'jilin-university-foundation-programme-2027-applications-close-31-december-2026' => [
            ['When do Foundation programme applications close for 2027?', 'Application materials are due by 31 December 2026. On-campus registration is on 1 March 2027, in early March.'],
            ['How long is the Foundation programme?', 'It lasts six months, from March to September, and it is taught in English. Students who complete it receive a certificate of completion.'],
            ['How much does the Foundation programme cost?', 'The application fee is ¥600 and tuition is ¥6,000 per semester. For the hostel you can live off campus or pay ¥750 per month for the university hostel.'],
            ['Who can apply for the Foundation programme?', 'Applicants aged 18 to 30 inclusive who have graduated from high school and are in good health. Severe myopia and colour blindness are not accepted, and hepatitis B, HIV, tuberculosis or chronic disease must be cured before you apply.'],
            ['Which documents are needed for the Foundation programme?', 'Seven items: the online application form, the high-school graduation certificate, official transcripts, the passport identity page, the Foreigner Physical Examination Form, a language proficiency certificate and a recent photograph.'],
            ['How are Foundation applicants selected?', 'You apply online and your application receives a preliminary review. The faculty then reviews it and holds a remote interview, you are told the result, and if you are admitted you arrive and register.'],
            ['What happens after the Foundation programme?', 'Completing it gives a chance to enter the clinical medicine bachelor, and top scorers are considered for priority MBBS admission. It is a chance, not a guarantee.'],
        ],

        'chinese-government-scholarship-2027-2028-environmental-engineering-masters-jilin-university' => [
            ['What is the Environmental Engineering programme under the Chinese Government Scholarship?', 'It is an English-taught, two-year master\'s programme at Jilin University in the 2027/2028 Excellence programmes of the Chinese Government Scholarship.'],
            ['When is the application deadline?', 'Apply by 8 January 2027. A preliminary admission notice follows by 10 March 2027, and the programme starts about September 2027.'],
            ['Who can apply?', 'Applicants must be non-Chinese citizens, aged up to 45, with a bachelor\'s degree or above and at least three years of work experience. They must also fall into one of four categories: a senior government official at division level or above, a senior manager of an organisation or company, a senior administrator at a university or research institute, or someone with experience at an international organisation.'],
            ['What does the scholarship cover?', 'It covers tuition, on-campus accommodation, a living allowance and comprehensive medical insurance.'],
            ['Is there an application fee?', 'Yes. The application fee is ¥600.'],
            ['Which documents are required?', 'The passport identity page, the notarised highest degree, a transcript, a language certificate, a study plan, recommendation letters, the Foreigner Physical Examination Form, a criminal-record certificate and your research output.'],
        ],

        'chinese-language-and-culture-study-jilin-university-spring-autumn-2027-intakes' => [
            ['When are the 2027 intakes for Chinese Language and Culture Study?', 'There are two. For spring 2027, apply until 31 December 2026 and register on 10 and 11 March 2027. For autumn 2027, apply from March to 30 June 2027.'],
            ['How long is the course?', 'A semester lasts about 15 weeks, with 20 Chinese-language hours every week.'],
            ['Is it a degree programme?', 'No. It is a non-degree course, so it does not lead to a bachelor\'s or master\'s degree.'],
            ['Who can apply?', 'Applicants aged 18 to 60 who hold a high-school graduation certificate or a higher qualification.'],
            ['How much does the course cost?', 'Contact us for the current fee.'],
            ['Does Jilin University have other Chinese-language tracks?', 'Yes. It also runs advanced-study and preparatory Chinese tracks, with applicants aged 18 to 60. Ask us about the entry conditions and fees for each track.'],
            ['Where can students stay in Changchun?', 'International students can choose between the Youyi Guesthouse, the Daxuecheng International Student Dormitory and the Hexie Jiayuan International Student Dormitory.'],
        ],

        'masters-and-phd-applications-2027-28-open-december-2026-jilin-university' => [
            ['When do Master\'s and PhD applications for 2027-28 open?', 'The 2027-28 intake opens in December 2026.'],
            ['Who can apply for a master\'s programme?', 'Applicants must be under 40, hold a bachelor\'s degree and provide two recommendation letters from associate professors or above. Chinese-taught programmes also require HSK 4 with a score of 180 or more.'],
            ['Who can apply for a PhD programme?', 'Applicants must be under 55, hold a master\'s degree and provide two recommendation letters. Chinese-taught programmes also require HSK 4 with a score of 180 or more.'],
            ['Do English-taught postgraduate programmes need HSK?', 'English-taught programmes use a school-level assessment instead of the HSK requirement set for Chinese-taught programmes.'],
            ['What documents do postgraduate applicants need?', 'A degree certificate, transcripts, a study or research proposal and recommendation letters.'],
            ['How much is master\'s and PhD tuition?', 'Tuition per year is ¥21,000 for a master\'s and ¥25,000 for a PhD in Humanities and Social Sciences (Chinese-taught); ¥24,000 and ¥29,000 in Science, Engineering and Agriculture (Chinese-taught); ¥29,000 and ¥33,000 in Medical Science (Chinese-taught); and ¥33,000 and ¥35,000 for English-taught medical programmes in the Medical Sciences faculty.'],
        ],

        'csca-exam-2026-27-dates-subjects-jilin-university-applicants' => [
            ['What is the CSCA?', 'The China Scholastic Competency Assessment is an exam for international students who want to study in China. Universities may use the result as an important reference for admission and scholarships. For the Jilin University MBBS, a CSCA result is one of the eight entry requirements.'],
            ['When are the CSCA sittings in 2026-27?', 'There are six: 14-15 November 2026, 19-20 December 2026, 23-24 January 2027, 13-14 March 2027, 24-25 April 2027 and 26-27 June 2027. Times are Beijing time.'],
            ['Which subjects does the CSCA test?', 'Professional Chinese (Humanities Chinese or Science Chinese), Mathematics, Physics and Chemistry. Mathematics, Physics and Chemistry can be taken in Chinese or English.'],
            ['Which CSCA subjects do I need for the Jilin University MBBS?', 'It depends on the university and the programme. Science, engineering and medical applicants may need Mathematics, Physics and Chemistry. Write to us before you register and we will tell you which subjects to book.'],
            ['Can I take the CSCA at home?', 'There are two formats: online from home if you meet the requirements, or on computer at a designated examination centre.'],
            ['How long does registration stay open?', 'Each sitting has a short registration window. For the November 2026 sitting it ran from 15 to 21 October 2026, a single week. Check the official CSCA registration site for the window of the sitting you want.'],
            ['When do CSCA results come out?', 'Results for the November 2026 sitting were released within 10 working days after the exam. Allow at least that long before an application deadline.'],
        ],

        'foundation-programme-or-direct-mbbs-jilin-university-which-route-2027' => [
            ['How long is each route?', 'The direct MBBS takes six years: five years of study and a one-year clinical internship. The Foundation programme lasts six months, from March to September.'],
            ['What does each route cost?', 'MBBS tuition is ¥35,000 per year. The Foundation has an application fee of ¥600 and tuition of ¥6,000 per semester. Contact us for other costs on either route.'],
            ['Does the Foundation programme guarantee an MBBS place?', 'No. Completing it gives a chance to enter the clinical medicine bachelor, and top scorers are considered for priority MBBS admission, but the certificate is not itself an MBBS offer.'],
            ['What are the entry requirements for the direct MBBS?', 'There are eight: age 18 to 30, a valid foreign passport, high-school graduation, 70 (or grade C) in mathematics, physics, chemistry and biology, an English proficiency certificate, the medical faculty interview, good health, and a CSCA result.'],
            ['Who can apply for the Foundation programme?', 'Applicants aged 18 to 30 inclusive who have graduated from high school and are in good health.'],
            ['Which dates should I plan around?', 'Foundation application materials are due by 31 December 2026, with registration on 1 March 2027. The MBBS intake dates are not fixed yet, so contact us for the current dates.'],
            ['How do I know which route suits me?', 'Send us your transcript. We will check it against the MBBS requirements and tell you which route to apply for.'],
        ],

        'hsk-at-jilin-university-which-programmes-need-it-and-which-do-not' => [
            ['Do I need HSK for the MBBS at Jilin University?', 'HSK-4 is not required in the first year of the MBBS. The language entry requirement is an English proficiency certificate.'],
            ['Do Stomatology (BDS) students need HSK?', 'Yes. BDS students must pass HSK-4 before an internship in China.'],
            ['What HSK level do Chinese-taught master\'s and PhD programmes ask for?', 'HSK 4 with a score of 180 or more.'],
            ['Do Chinese-taught bachelor\'s programmes need HSK?', 'Each programme sets its own HSK level. Write to us with the major you want and we will tell you the level that applies.'],
            ['Do English-taught postgraduate programmes need HSK?', 'No fixed HSK level applies. The school runs its own assessment.'],
            ['How can I learn Chinese at Jilin University?', 'The Foundation programme includes Chinese as a compulsory 3.5-credit course. The non-degree Chinese Language and Culture Study offers about 15 weeks per semester with 20 Chinese-language hours every week.'],
        ],

    ],
];
