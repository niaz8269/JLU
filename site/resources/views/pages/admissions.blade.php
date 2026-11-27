@extends('layouts.site')

@section('content')

<!-- ===================== HERO ===================== -->
<section class="adm-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff">Admissions</span>
        <h1 data-i18n="admissions.page_title">Admissions at Jilin University</h1>
        <p>Requirements, application process, key dates and fees for international students applying to Jilin University.</p>
    </div>
</section>

<div class="container">
    <nav class="adm-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>Admissions</span>
    </nav>
</div>

<main class="ds-section" style="padding-top:2rem">
    <div class="container">
        @if ($admissionsSections->isNotEmpty())
            @foreach ($admissionsSections as $sec)
                <section class="mb-4" id="{{ $sec->section_key }}">
                    @if (!empty($sec->heading))<h2 class="ds-title">{{ $sec->heading }}</h2>@endif
                    <div class="page-section-body">{!! $sec->body !!}</div>
                </section>
            @endforeach
        @endif

        <!-- Quick Stats Banner -->
        <div class="quick-stats-banner mb-5">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center">
                        <div class="stat-number">1946</div>
                        <div class="stat-label">Year Founded</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center">
                        <div class="stat-number">1,923</div>
                        <div class="stat-label">International Students</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center">
                        <div class="stat-number">6</div>
                        <div class="stat-label">MBBS Years (5 + 1 internship)</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card text-center">
                        <div class="stat-number">100</div>
                        <div class="stat-label">Seats on the MOE List (1 June 2026)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion admissions-accordion" id="admissionsAccordion">
            <!-- Admissions Overview -->
            <div class="accordion-item" id="admissions-overview">
                <h2 class="accordion-header" id="headingOverview">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOverview" aria-expanded="true" aria-controls="collapseOverview"><span data-i18n="admissions.overview_btn">Admissions Overview</span></button>
                </h2>
                <div id="collapseOverview" class="accordion-collapse collapse show" aria-labelledby="headingOverview" data-bs-parent="#admissionsAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 admissions-section-text">
                                <p>
                                    Jilin University offers an English-taught MBBS and a Foundation (Pre-Medical) programme for
                                    international students. We provide admissions guidance and application support, from checking
                                    eligibility to preparing documents and the visa application.
                                </p>
                                <div class="admissions-highlights">
                                    <h6><i class="fas fa-check-circle text-success me-2"></i><span data-i18n="admissions.key_features">Key Features:</span></h6>
                                    <ul>
                                        <li>Online application system</li>
                                        <li>Admissions guidance</li>
                                        <li>Pre-arrival guidance</li>
                                        <li>Visa and documentation guidance</li>
                                    </ul>
                                </div>
                                <div class="application-types mt-4">
                                    <h6><i class="fas fa-file-alt text-primary me-2"></i><span data-i18n="admissions.app_types">Application Types:</span></h6>
                                    <div class="row g-3 mt-2">
                                        <div class="col-md-6">
                                            <div class="type-card">
                                                <i class="fas fa-user-graduate type-icon"></i>
                                                <h6>MBBS</h6>
                                                <small>Clinical Medicine, taught in English</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="type-card">
                                                <i class="fas fa-user-md type-icon"></i>
                                                <h6>Foundation</h6>
                                                <small>Pre-Medical programme</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 admissions-media">
                                <div class="admission-card card border-0 shadow-sm mb-4">
                                    <div class="card-body p-4">
                                        <h5 class="card-title"><i class="fas fa-headset me-2 text-primary"></i><span data-i18n="admissions.admissions_contact">Admissions Contact</span></h5>
                                        <div class="contact-info mt-3">
                                            <p><i class="fab fa-whatsapp me-2"></i> <strong>WhatsApp:</strong> +86 176 4041 2827 / +86 180 4156 6030</p>
                                            <p><i class="fas fa-envelope me-2"></i> <strong>Email:</strong> admissions@jlu.cas.moe</p>
                                        </div>
                                        <a href="contact" class="btn btn-primary btn-sm mt-3 w-100" target="_blank" rel="noopener noreferrer"><i class="fas fa-paper-plane me-2"></i><span data-i18n="admissions.contact_btn">Contact Admissions</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe src="{{ $videos['overview'] }}" title="JLU Admissions Process Video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admission Requirements -->
            <div class="accordion-item" id="requirements">
                <h2 class="accordion-header" id="headingRequirements">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRequirements" aria-expanded="false" aria-controls="collapseRequirements"><span data-i18n="admissions.requirements_btn">Admission Requirements</span></button>
                </h2>
                <div id="collapseRequirements" class="accordion-collapse collapse" aria-labelledby="headingRequirements" data-bs-parent="#admissionsAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 admissions-section-text">
                                <div class="requirements-grid">
                                    <div class="requirement-card">
                                        <h5><i class="fas fa-graduation-cap text-primary me-2"></i>MBBS (Clinical Medicine)</h5>
                                            <ul class="mt-3">
                                                <li>Age 18 to 30 (applicants under 18 need a guardian's guarantee)</li>
                                                <li>A non-Chinese citizen holding a valid foreign passport</li>
                                                <li>High-school graduation or equivalent</li>
                                                <li>Mathematics, physics, chemistry and biology at 70 (or grade C) or above</li>
                                                <li>TOEFL iBT 70 or above with at least 15 in each section, or IELTS 6.0 or above with at least 5.0 in each band</li>
                                                <li>An interview run by the medical faculty, which decides the final admission</li>
                                                <li>Good health, and abiding by Chinese law and the university's rules</li>
                                                </ul>
                                                <h6 class="mt-3">Documents to prepare</h6>
                                                <ul>
                                                <li>Online application form</li>
                                                <li>High-school certificate and transcripts</li>
                                                <li>Recent photograph</li>
                                                <li>Passport copy</li>
                                                <li>Foreigner Physical Examination Form</li>
                                                <li>English test result (IELTS or TOEFL)</li>
                                                <li>This is a general list; the university may ask for more</li>
                                            </ul>
                                    </div>

                                    <div class="requirement-card mt-4">
                                        <h5><i class="fas fa-user-md text-success me-2"></i>Foundation (Pre-Medical) Programme</h5>
                                            <ul class="mt-3">
                                                <li>Age 18–30 (inclusive), high-school graduate, in good health: no severe myopia or colour blindness; hepatitis B, HIV, tuberculosis and chronic disease must be cured before applying</li>
                                                <li>Online application form</li>
                                                <li>High-school graduation certificate and official transcripts</li>
                                                <li>Passport identity page</li>
                                                <li>Foreigner Physical Examination Form</li>
                                                <li>Language proficiency certificate</li>
                                                <li>Recent photograph</li>
                                            </ul>
                                    </div>
                                </div>

                                <div class="note-box mt-4">
                                    <h6><i class="fas fa-exclamation-circle text-warning me-2"></i>Important Notes:</h6>
                                    <ul class="mb-0">
                                        <li>Contact us to confirm the current requirements for your situation</li>
                                        <li>Top Foundation graduates are considered for priority admission to the MBBS</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-5 admissions-media">
                                <div class="admission-card card border-0 shadow-sm mb-4">
                                    <div class="card-body p-4">
                                        <h5 class="card-title"><i class="fas fa-file-download me-2 text-primary"></i>Application Forms</h5>
                                            <p class="card-text mt-3">The application form is completed online. Contact us or visit the downloads page for any other current forms.</p>
                                            <a href="downloads" class="btn btn-outline-primary btn-sm w-100" target="_blank" rel="noopener noreferrer"><i class="fas fa-download me-2"></i>Downloads</a>
                                    </div>
                                </div>
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe src="{{ $videos['requirements'] }}" title="JLU Admission Requirements Video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Process -->
            <div class="accordion-item" id="process">
                <h2 class="accordion-header" id="headingProcess">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProcess" aria-expanded="false" aria-controls="collapseProcess">
                        Application Process
                    </button>
                </h2>
                <div id="collapseProcess" class="accordion-collapse collapse" aria-labelledby="headingProcess" data-bs-parent="#admissionsAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 admissions-section-text">
                                <div class="process-steps">
                                    <div class="process-step">
                                        <div class="step-number">1</div>
                                        <div class="step-content">
                                            <h6>Check Eligibility</h6>
                                            <p>Confirm that you meet the requirements for the MBBS or the Foundation programme.</p>
                                        </div>
                                    </div>

                                    <div class="process-step">
                                        <div class="step-number">2</div>
                                        <div class="step-content">
                                            <h6>Prepare Documents</h6>
                                            <p>Gather the documents listed under Admission Requirements, such as your high-school certificate and transcripts, passport copy and Foreigner Physical Examination Form.</p>
                                        </div>
                                    </div>

                                    <div class="process-step">
                                        <div class="step-number">3</div>
                                        <div class="step-content">
                                            <h6>Apply Online</h6>
                                            <p>Complete the online application and upload scans of your documents. The MBBS application fee is ¥600 and is non-refundable once processed.</p>
                                        </div>
                                    </div>

                                    <div class="process-step">
                                        <div class="step-number">4</div>
                                        <div class="step-content">
                                            <h6>Receive the Pre-Admission Letter</h6>
                                            <p>If your application is accepted you receive a pre-admission letter. Pay the fees promptly after receiving it.</p>
                                        </div>
                                    </div>

                                    <div class="process-step">
                                        <div class="step-number">5</div>
                                        <div class="step-content">
                                            <h6>Apply for the X Student Visa</h6>
                                            <p>Apply with the pre-admission letter and the JW202 form. The JW202 form must be signed by hand.</p>
                                        </div>
                                    </div>

                                    <div class="process-step">
                                        <div class="step-number">6</div>
                                        <div class="step-content">
                                            <h6>Arrival &amp; Registration</h6>
                                            <p>Travel to Changchun, register at the university and attend orientation.</p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-5 admissions-media">
                                <div class="admission-card card border-0 shadow-sm mb-4">
                                    <div class="card-body p-4">
                                        <h5 class="card-title"><i class="fas fa-laptop me-2 text-primary"></i>Online Application Portal</h5>
                                            <p class="card-text">Apply through our online application system:</p>
                                            <a href="login" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 mb-3">
                                                <i class="fas fa-external-link-alt me-2"></i>Go to Application Portal
                                            </a>
                                            <div class="portal-features">
                                                <h6>Portal Features:</h6>
                                                <ul class="mb-0">
                                                    <li>Online application form</li>
                                                    <li>Document upload</li>
                                                </ul>
                                            </div>
                                    </div>
                                </div>
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe src="{{ $videos['process'] }}" title="JLU Application Process Video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Dates -->
            <div class="accordion-item" id="dates">
                <h2 class="accordion-header" id="headingDates">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDates" aria-expanded="false" aria-controls="collapseDates">
                        Important Dates & Deadlines
                    </button>
                </h2>
                <div id="collapseDates" class="accordion-collapse collapse" aria-labelledby="headingDates" data-bs-parent="#admissionsAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 admissions-section-text">
                                <div class="dates-calendar">
                                    <div class="intake-period mb-4">
                                        <h5 class="intake-title"><i class="fas fa-seedling text-success me-2"></i>MBBS</h5>
                                        <p><a href="contact">Contact us for the current intake dates.</a></p>
                                    </div>

                                    <div class="intake-period">
                                        <h5 class="intake-title"><i class="fas fa-leaf text-warning me-2"></i>Foundation (Pre-Medical) Programme</h5>
                                            <div class="timeline">
                                                <div class="timeline-item">
                                                    <div class="timeline-date">31 December 2026</div>
                                                    <div class="timeline-content">
                                                        <h6>Application Materials Deadline</h6>
                                                        <p>Deadline to submit application materials for the Foundation programme</p>
                                                    </div>
                                                </div>
                                                <div class="timeline-item">
                                                    <div class="timeline-date">1 March 2027</div>
                                                    <div class="timeline-content">
                                                        <h6>On-campus Registration</h6>
                                                        <p>The one-semester programme runs from March to June 2027</p>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>

                                    <div class="alert alert-info mt-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Note:</strong> Please contact us to confirm dates before you apply.
                                    </div>
                                </div>
                                </div>
                                <div class="col-lg-5 admissions-media">
                                    
                                    <div class="ratio ratio-16x9 mb-3">
                                        <iframe src="{{ $videos['dates'] }}" title="JLU Important Dates Video" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tuition & Fees -->
            <div class="accordion-item" id="tuition">
                <h2 class="accordion-header" id="headingTuition">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTuition" aria-expanded="false" aria-controls="collapseTuition">
                        Tuition & Fees
                    </button>
                </h2>
                <div id="collapseTuition" class="accordion-collapse collapse" aria-labelledby="headingTuition" data-bs-parent="#admissionsAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 admissions-section-text">
                                <div class="tuition-tables">
                                    <div class="fee-table-section mb-4">
                                        <h5><i class="fas fa-graduation-cap text-primary me-2"></i>MBBS (English taught)</h5>
                                            <div class="table-responsive">
                                                <table class="table table-bordered tuition-table">
                                                    <thead class="table-light">
                                                        <tr><th>Item</th><th>Amount (¥)</th></tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr><td>Tuition</td><td>36,000 per year</td></tr>
                                                        <tr><td>Application fee</td><td>600</td></tr>
                                                        <tr><td>Hostel</td><td>25–35 per day (room upgrades extra)</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                    </div>

                                    <div class="fee-table-section mb-4">
                                        <h5><i class="fas fa-user-md text-success me-2"></i>Foundation (Pre-Medical) Programme</h5>
                                            <div class="table-responsive">
                                                <table class="table table-bordered tuition-table">
                                                    <thead class="table-light">
                                                        <tr><th>Item</th><th>Amount (¥)</th></tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr><td>Tuition</td><td>12,000 per term</td></tr>
                                                        <tr><td>Hostel</td><td>750–1,500 per month</td></tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                    </div>

                                    <div class="additional-fees mt-4">
                                        <h6><i class="fas fa-receipt text-warning me-2"></i>Not Included:</h6>
                                        <ul>
                                            <li>Books, stationery, dormitory deposit, airfare and personal living costs</li>
                                            <li>Insurance (Foundation programme)</li>
                                            <li>Insurance, the medical examination and the residence permit: contact us for the current figures</li>
                                        </ul>
                                        <p class="mt-2 mb-0">Charges are non-refundable once processed.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 admissions-media">
                                <div class="admission-card card border-0 shadow-sm mb-4">
                                    <div class="card-body p-4">
                                        <h5 class="card-title"><i class="fas fa-receipt me-2 text-primary"></i>Fee Details</h5>
                                        <p class="card-text mt-3">See the fees page for the charges, or contact us for current fees and intake dates.</p>
                                        <a href="fees" class="btn btn-primary btn-sm w-100" target="_blank" rel="noopener noreferrer"><i class="fas fa-external-link-alt me-2"></i>Fee Structure</a>
                                        <div hidden>
                                            <select id="programLevel"><option value="undergraduate">Undergraduate</option></select>
                                            <select id="programSelect"><option value="mbbs">MBBS</option></select>
                                            <input type="number" id="duration" value="6">
                                            <button type="button" id="calculateBtn"></button>
                                            <div id="calculationResult"><span id="totalCost"></span><span id="costBreakdown"></span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@include('partials.seo-faq', ['faqs' => config('seo_faqs.admissions'), 'faqTitle' => 'MBBS admission FAQs'])

<!-- Page Specific JS -->
<script src="{{ get_absolute_url('js/admissions.js') }}"></script>
@endsection
