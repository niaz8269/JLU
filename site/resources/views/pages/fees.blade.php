@extends('layouts.site')

@section('content')

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {!! $faqSchema !!}

  ]
}
</script>

<!-- ===================== HERO ===================== -->
<section class="fees-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff">Fee Structure</span>
        <h1>MBBS Fees in China at Jilin University</h1>
        <p>Tuition, application fee and hostel charges for the English-taught MBBS at Jilin University, plus the Foundation (Pre-Medical) programme.</p>
        <div class="home-hero__trust">
            <span class="ds-pill"><i class="fas fa-check-circle"></i> Fees listed in RMB</span>
            <span class="ds-pill"><i class="fas fa-check-circle"></i> Tuition charged per year</span>
            <span class="ds-pill"><i class="fas fa-check-circle"></i> Annual scholarship</span>
        </div>
    </div>
</section>

<div class="container">
    <nav class="fees-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>MBBS Fees</span>
    </nav>
</div>

<!-- Admin-managed intro sections (optional) -->
@if ($feeSections->isNotEmpty())
<section class="ds-section" style="padding-bottom:0">
    <div class="container">
        @foreach ($feeSections as $sec)
        <div class="mb-4" id="{{ $sec->section_key }}">
            @if (!empty($sec->heading))<h2 class="ds-title">{{ $sec->heading }}</h2>@endif
            <div class="page-section-body">{!! $sec->body !!}</div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- ===================== FEE TABLES ===================== -->
<section class="ds-section">
    <div class="container">
        <div class="ds-section-head">
            <span class="ds-eyebrow">Tuition &amp; Charges</span>
            <h2 class="ds-title">JLU fee breakdown (in RMB ¥)</h2>
            <p class="ds-lead">Charges are non-refundable once processed. Fees do not cover books, stationery, dorm deposit, airfare or personal costs.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="fee-table-card">
                    <div class="fee-table-card__head">
                        <h3>MBBS (English taught)</h3>
                        <span class="tag">6 years: 5 years of study + 1-year internship</span>
                    </div>
                    <table class="fee-table">
                        <tbody>
                            <tr><th>Tuition fee</th><td>¥36,000 per year</td></tr>
                            <tr><th>Application fee</th><td>¥600</td></tr>
                            <tr><th>Hostel</th><td>¥25–35 per day (room upgrades extra)</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="fee-table-card">
                    <div class="fee-table-card__head">
                        <h3>Foundation (Pre-Medical) Programme</h3>
                        <span class="tag">1 semester</span>
                    </div>
                    <table class="fee-table">
                        <tbody>
                            <tr><th>Tuition fee</th><td>¥12,000 per term</td></tr>
                            <tr><th>Hostel</th><td>¥750–1,500 per month</td></tr>
                            <tr><th>Not included</th><td>Personal living costs, stationery, dormitory deposit, airfare, insurance</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== OTHER COSTS ===================== -->
<section class="ds-section ds-section--soft">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="ds-eyebrow">Other costs</span>
                <h2 class="ds-title">Other costs to confirm</h2>
                <p class="ds-lead mb-4">Contact us for the current figures for insurance, the medical examination, the residence permit, a first-year total, a six-year total and the cost of living in Changchun.</p>
                <a href="{{ get_absolute_url('contact') }}" class="ds-btn ds-btn--primary">Contact us for current fees and intake dates</a>
            </div>
            <div class="col-lg-6">
                <div class="ds-card">
                    <div class="ds-icon-badge ds-icon-badge--navy"><i class="fas fa-hand-holding-usd"></i></div>
                    <h3>Annual scholarship</h3>
                    <p>The MBBS has an annual scholarship based on academic performance, class behaviour, attendance and sports participation.
                    <a href="{{ get_absolute_url('scholarships') }}">See scholarships →</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FEE FAQ ===================== -->
<section class="ds-section">
    <div class="container">
        <div class="ds-section-head">
            <span class="ds-eyebrow">FAQ</span>
            <h2 class="ds-title">MBBS fees — frequently asked questions</h2>
        </div>
        <div style="max-width:820px;margin:0 auto">
            @foreach ($feeFaqs as $f)
            <details class="ds-faq">
                <summary>{{ $f['q'] }}</summary>
                <div class="ds-faq__body">{{ $f['a'] }}</div>
            </details>
            @endforeach
        </div>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="ds-section ds-section--soft">
    <div class="container">
        <div class="ds-cta-band">
            <h2>Questions about MBBS fees?</h2>
            <p>Talk to our admissions counsellors for guidance on current fees, intake dates and the application process.</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="{{ get_absolute_url('login') }}" class="ds-btn ds-btn--lg" style="background:#fff;color:var(--ds-red)!important">
                    Apply Now
                </a>
                <a href="https://wa.me/+8617640412827" target="_blank" rel="noopener noreferrer" class="ds-btn ds-btn--ghost-light ds-btn--lg">
                    <i class="fab fa-whatsapp"></i> Ask on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
