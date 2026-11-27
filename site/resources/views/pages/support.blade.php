@extends('layouts.site')

@section('content')

<!-- ===================== HERO ===================== -->
<section class="support-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff" data-i18n="support.eyebrow">Student Support</span>
        <h1 data-i18n="support.page_title">Support for International Students</h1>
        <p data-i18n="support.hero_sub">Admissions guidance, document preparation and visa guidance to help you apply to Jilin University.</p>
    </div>
</section>

<div class="container">
    <nav class="support-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>Support</span>
    </nav>
</div>

<main class="support-page">
    <div class="container py-5">
        <h2 class="section-title">Before You Apply</h2>
        <div class="row g-4 mt-4">
            <div class="col-md-6 col-sm-12">
                <div class="card feature-card p-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-globe"></i> <span>Admissions Guidance</span></h5>
                        <p class="card-text">We help you check eligibility, prepare your documents and complete the online application for Jilin University.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card feature-card p-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-info-circle"></i> <span>Document Checklist</span></h5>
                        <p class="card-text">We walk you through each required document, from your high-school certificate and transcripts to your passport copy and Foreigner Physical Examination Form.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <h2 class="section-title">After You Are Admitted</h2>
        <div class="row g-4 mt-4">
            <div class="col-md-6 col-sm-12">
                <div class="card feature-card p-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-language"></i> <span>Visa Guidance</span></h5>
                        <p class="card-text">After you receive the pre-admission letter, we explain how to apply for the X student visa with the letter and the JW202 form.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card feature-card p-3 h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-briefcase"></i> <span>Arrival and Registration</span></h5>
                        <p class="card-text">We answer your questions about travelling to Changchun, registering at the university and attending orientation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($faqs->isNotEmpty())
    <div class="container py-5">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div class="accordion support-faq mt-4" id="faqAccordion">
            @foreach ($faqs as $f)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ (int) $f->id }}">
                            {{ $f->question }}
                        </button>
                    </h2>
                    <div id="faq{{ (int) $f->id }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">{!! nl2br(e($f->answer)) !!}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</main>
    @endsection
