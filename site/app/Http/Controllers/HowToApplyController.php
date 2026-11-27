<?php

namespace App\Http\Controllers;

/** adm-HtApply: the public "How to Apply" page (eligibility, steps, deadlines, document checklist). */
class HowToApplyController extends Controller
{
    public function __invoke()
    {
        return view('pages.adm-htapply', [
            'page_title' => 'How to Apply to Jilin University | MBBS Steps',
            'page_description' => 'How to apply for MBBS at Jilin University — eligibility criteria, required documents, and the full application process for international students.',
            'page_keywords' => 'JLU how to apply, MBBS application process China, Jilin University admission requirements, international student application, MBBS eligibility China, required documents MBBS China',
            'page_url' => 'https://jlu.cas.moe/adm-HtApply',
            'page_image' => 'https://jlu.cas.moe/images/logo.png',
            'body_class' => 'ds-page',
            'page_css' => ['css/design-system.css', 'css/adm-htapply.css'],
        ]);
    }
}
