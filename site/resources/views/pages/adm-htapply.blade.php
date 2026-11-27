@extends('layouts.site')

@section('content')
<!-- ===================== HERO ===================== -->
<section class="hta-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff">Admissions</span>
        <h1>Jilin University — How to Apply</h1>
        <p>Entry requirements, documents and the step-by-step application process for international MBBS students, with our guidance.</p>
    </div>
</section>

<div class="container">
    <nav class="hta-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>How to Apply</span>
    </nav>
</div>

<main class="ds-section" style="padding-top:2rem">
    <div class="container">

        <!-- Admission Requirements -->
        <div class="ds-section-head">
            <span class="ds-eyebrow">Eligibility</span>
            <h2 id="admissions-requirements" class="ds-title">Admission Requirements</h2>
        </div>

        <div class="hta-req-grid">
            <div class="ds-card hta-req-card">
                <h3>Age and Citizenship</h3>
                <ul>
                    <li>Age 18 to 30 (applicants under 18 need a guardian's guarantee).</li>
                    <li>A non-Chinese citizen holding a valid foreign passport.</li>
                </ul>
            </div>
            <div class="ds-card hta-req-card">
                <h3>Academic Background</h3>
                <ul>
                    <li>High-school graduation or equivalent.</li>
                    <li>Mathematics, physics, chemistry and biology at 70 (or grade C) or above.</li>
                </ul>
            </div>
            <div class="ds-card hta-req-card">
                <h3>English</h3>
                <ul>
                    <li>An English proficiency certificate.</li>
                    <li>A CSCA (China Scholastic Competency Assessment) result.</li>
                </ul>
            </div>
            <div class="ds-card hta-req-card">
                <h3>Interview, Health and Conduct</h3>
                <ul>
                    <li>An interview run by the medical faculty, which decides the final admission.</li>
                    <li>Good health, and abiding by Chinese law and the university's rules.</li>
                </ul>
            </div>
        </div>

        <!-- How to Apply -->
        <div class="ds-section-head" style="margin-top:3.5rem">
            <span class="ds-eyebrow">Process</span>
            <h2 id="how-to-apply" class="ds-title">How to Apply — Step by Step</h2>
        </div>

        <ol class="hta-steps">
            <li><span class="hta-step-num">1</span><div class="hta-step-body">Check that you meet the eligibility requirements.</div></li>
            <li><span class="hta-step-num">2</span><div class="hta-step-body">Prepare your documents.</div></li>
            <li><span class="hta-step-num">3</span><div class="hta-step-body">Apply online and upload scans of your documents.</div></li>
            <li><span class="hta-step-num">4</span><div class="hta-step-body">Receive the pre-admission letter and pay the fees promptly.</div></li>
            <li><span class="hta-step-num">5</span><div class="hta-step-body">Apply for the X student visa with the pre-admission letter and the JW202 form (signed by hand).</div></li>
            <li><span class="hta-step-num">6</span><div class="hta-step-body">Travel to Changchun, register and attend orientation.</div></li>
        </ol>

        <div class="text-center" style="margin:2rem 0 3rem">
            <a href="{{ get_absolute_url('login') }}" class="ds-btn ds-btn--primary ds-btn--lg">Start Your Application</a>
        </div>

        <!-- Application Deadlines -->
        <div class="ds-section-head">
            <span class="ds-eyebrow">Dates</span>
            <h2 class="ds-title">Application Deadlines</h2>
        </div>

        <p><a href="{{ get_absolute_url('contact') }}">Contact us for the current intake dates.</a></p>

        <!-- Required Documents -->
        <div class="ds-section-head" style="margin-top:3.5rem">
            <span class="ds-eyebrow">Checklist</span>
            <h2 class="ds-title">Required Documents</h2>
        </div>

        <div class="ds-card hta-docs">
            <ul>
                <li>Online application form.</li>
                <li>High-school certificate and transcripts.</li>
                <li>Recent photograph.</li>
                <li>Passport copy.</li>
                <li>Foreigner Physical Examination Form.</li>
                <li>English proficiency certificate.</li>
            </ul>
            <p style="margin:1rem 0 0">This is a general list. The university may ask for more.</p>
        </div>

    </div>
</main>

<!-- ===================== CTA BAND ===================== -->
<section class="ds-section ds-section--soft">
    <div class="container">
        <div class="ds-cta-band">
            <h2>Ready to begin your MBBS journey?</h2>
            <p>Start your application to Jilin University or reach our counsellors for guidance on requirements and documents.</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="{{ get_absolute_url('login') }}" class="ds-btn ds-btn--lg" style="background:#fff;color:var(--ds-red)!important">Apply Now</a>
                <a href="https://wa.me/+8617640412827" target="_blank" rel="noopener noreferrer" class="ds-btn ds-btn--ghost-light ds-btn--lg">
                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

@include('partials.chatbot')
@include('partials.socials')
@endsection
