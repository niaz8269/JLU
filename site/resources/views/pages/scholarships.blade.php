@extends('layouts.site')

@section('content')

<!-- ===================== HERO ===================== -->
<section class="schol-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff">Funding</span>
        <h1 data-i18n="scholarships.page_title">Scholarships at Jilin University</h1>
        <p data-i18n="scholarships.lead_desc">Explore various scholarship opportunities to support your education.</p>
    </div>
</section>

<div class="container">
    <nav class="schol-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>Scholarships</span>
    </nav>
</div>

<!-- ===================== OVERVIEW ===================== -->
<section class="ds-section" style="padding-top:2rem;padding-bottom:1.5rem">
    <div class="container">
        <span class="ds-eyebrow" data-i18n="scholarships.available_heading">Available Scholarships</span>
        <h2 class="ds-title">Annual scholarship for MBBS students</h2>
        <p class="ds-lead" data-i18n="scholarships.available_desc">The MBBS has an annual scholarship based on academic performance, class behaviour, attendance and sports participation. Contact us for current information.</p>
    </div>
</section>

<!-- ===================== SCHOLARSHIP TABLE ===================== -->
<section class="ds-section" style="padding-top:0">
    <div class="container">
        <h2 class="ds-title" style="font-size:1.5rem" data-i18n="scholarships.details_heading">Scholarship Details</h2>
        <div class="schol-table-wrap">
            <table class="schol-table">
                <thead>
                    <tr>
                        <th data-i18n="scholarships.col_name">Scholarship Name</th>
                        <th data-i18n="scholarships.col_eligibility">Eligibility Criteria</th>
                        <th data-i18n="scholarships.col_benefits">Benefits</th>
                        <th data-i18n="scholarships.col_deadline">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($scholarships->isNotEmpty())
                        @foreach ($scholarships as $s)
                            <tr>
                                <td data-label="Scholarship Name">{{ $s->name }}</td>
                                <td data-label="Eligibility">{{ $s->eligibility ?: '—' }}</td>
                                <td data-label="Benefits">{{ $s->coverage ?: '—' }}</td>
                                <td data-label="Details">{{ $s->description ?: '—' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="4" class="text-center text-muted py-3">No scholarships available at the moment.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ===================== HOW TO APPLY ===================== -->
<section class="ds-section ds-section--soft">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="ds-eyebrow">Application</span>
                <h2 class="ds-title" data-i18n="scholarships.apply_heading">How to Apply</h2>
                <p class="ds-lead mb-4">How to apply for the Chinese Government Scholarship, Environmental Engineering master's, 2027/2028.</p>
                <a href="{{ get_absolute_url('login') }}" class="ds-btn ds-btn--primary ds-btn--lg">
                    <strong data-i18n="scholarships.apply_btn">APPLY NOW</strong>
                </a>
            </div>
            <div class="col-lg-7">
                <ol class="schol-steps">
                    <li data-i18n="scholarships.step1">Check the eligibility: non-Chinese citizen, up to age 45, bachelor's degree or above and at least 3 years of work experience.</li>
                    <li data-i18n="scholarships.step2">Prepare the documents, including your passport identity page, notarised highest degree and transcript.</li>
                    <li data-i18n="scholarships.step3">Apply by 8 January 2027 (application fee ¥600), or ask us for application support.</li>
                    <li data-i18n="scholarships.step4">A preliminary admission notice follows by 10 March 2027.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

@include('partials.seo-faq', ['faqs' => config('seo_faqs.scholarships'), 'faqTitle' => 'Scholarship FAQs'])

<!-- ===================== CONTACT ===================== -->
<section class="ds-section">
    <div class="container">
        <div class="schol-contact">
            <span class="ds-eyebrow" data-i18n="scholarships.contact_heading">Contact Information</span>
            <p data-i18n="scholarships.contact_desc">If you have any questions regarding scholarships, please contact our admissions guidance team for Jilin University:</p>
            <ul>
                <li><strong>Email:</strong>   {{ $contact['email'] }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection
