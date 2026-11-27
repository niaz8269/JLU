@extends('layouts.site')

@section('content')
<!-- ===================== HERO ===================== -->
<section class="hta-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff">Admissions</span>
        <h1>Jilin University — How to Apply</h1>
        <p>Eligibility, required documents and the step-by-step application process for international MBBS students, with our guidance.</p>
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
                <h3>General Eligibility</h3>
                <ul>
                    <li>Completed or completing Grade 12 (or equivalent).</li>
                    <li>70 (or grade C) or above in mathematics, physics, chemistry and biology.</li>
                    <li>An interview by the medical faculty.</li>
                </ul>
            </div>
            <div class="ds-card hta-req-card">
                <h3>Language</h3>
                <ul>
                    <li>No HSK is required for the MBBS.</li>
                    <li>TOEFL iBT 70 or above (each section at least 15) or IELTS 6.0 or above (each band at least 5.0).</li>
                </ul>
            </div>
            <div class="ds-card hta-req-card">
                <h3>Health Certificate</h3>
                <ul>
                    <li>Physical examination report (Foreigner Physical Examination Form).</li>
                </ul>
            </div>
            <div class="ds-card hta-req-card">
                <h3>Passport and Visa</h3>
                <ul>
                    <li>Passport copy valid for at least 18 months.</li>
                    <li>X student visa, applied for with the pre-admission letter and JW202 form.</li>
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
                <li>Grade 12 certificate and transcript.</li>
                <li>Passport copy valid for at least 18 months.</li>
                <li>Recent passport-size photograph with a white background.</li>
                <li>Proof of financial capability.</li>
                <li>Physical examination report (Foreigner Physical Examination Form).</li>
                <li>English test result (IELTS or TOEFL).</li>
                <li>Police clearance certificate.</li>
            </ul>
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
