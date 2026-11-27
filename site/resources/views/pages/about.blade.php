@extends('layouts.site')

@section('content')

<!-- ===================== HERO ===================== -->
<section class="about-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff">About Us</span>
        <h1 data-i18n="about.page_title">About Jilin University</h1>
        <p>A public university in Changchun, founded in 1946, with four affiliated hospitals supporting clinical teaching.</p>
    </div>
</section>

<div class="container">
    <nav class="about-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>About</span>
    </nav>
</div>

<main class="ds-section" style="padding-top:2rem">
    <div class="container">
        @if ($aboutSections->isNotEmpty())
            @foreach ($aboutSections as $sec)
                <section class="mb-4" id="{{ $sec->section_key }}">
                    @if (!empty($sec->heading))<h2 class="ds-title">{{ $sec->heading }}</h2>@endif
                    <div class="page-section-body">{!! $sec->body !!}</div>
                </section>
            @endforeach
        @endif

        <div class="accordion about-accordion" id="aboutAccordion">
            <!-- History & Overview -->
            <div class="accordion-item" id="history">
                <h2 class="accordion-header" id="headingHistory">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHistory" aria-expanded="true" aria-controls="collapseHistory"><span data-i18n="about.history_btn">History &amp; Overview</span></button>
                </h2>
                <div id="collapseHistory" class="accordion-collapse collapse show" aria-labelledby="headingHistory" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 about-section-text">
                                <p>
                                    Jilin University (吉林大学) was founded in 1946 and is a public university under the Ministry of Education,
                                    based in Changchun, Jilin Province, with seven campuses.
                                </p>
                                <ul>
                                    <li>A Project 985, Project 211 and Double First-Class university.</li>
                                    <li>78,377 enrolled students, including 1,923 international students, and 6,281 full-time teachers (as of 31 October 2026).</li>
                                    <li>Motto: "Truth · Innovation · Aspiration" (求实创新 励志图强).</li>
                                </ul>
                            </div>
                            <div class="col-lg-5 about-media">
                                <div class="ratio ratio-16x9 mb-3">
                                    <!-- Replace src with real campus history video URL -->
                                    <iframe src="{{ $videos['history'] }}" title="JLU History Video" allowfullscreen></iframe>
                                </div>
                                <div class="row g-2 about-media-images">
                                    <div class="col-6">
                                        <img src="images/campus3.webp" alt="Historic campus building" class="img-fluid" loading="lazy">
                                    </div>
                                    <div class="col-6">
                                        <img src="images/campus1.webp" alt="Students at JLU" class="img-fluid" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vision & Mission -->
            <div class="accordion-item" id="vision">
                <h2 class="accordion-header" id="headingVision">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVision" aria-expanded="false" aria-controls="collapseVision"><span data-i18n="about.vision_btn">Motto</span></button>
                </h2>
                <div id="collapseVision" class="accordion-collapse collapse" aria-labelledby="headingVision" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 about-section-text">
                                <p>
                                    Jilin University's motto is "Truth · Innovation · Aspiration". In clinical medicine, the university's
                                    four affiliated hospitals support teaching and clinical training.
                                </p>
                                <ul>
                                    <li>The First Hospital of Jilin University and The Second Hospital of Jilin University.</li>
                                    <li>The Third Hospital (China-Japan Union Hospital).</li>
                                    <li>Hospital of Stomatology.</li>
                                </ul>
                            </div>
                            <div class="col-lg-5 about-media">
                                <div class="ratio ratio-16x9 mb-3">
                                    <!-- Replace src with real vision & mission video URL -->
                                    <iframe src="{{ $videos['vision'] }}" title="JLU Motto Video" allowfullscreen></iframe>
                                </div>
                                <div class="row g-2 about-media-images">
                                    <div class="col-6">
                                        <img src="images/class2.webp" alt="Students in lecture" class="img-fluid" loading="lazy">
                                    </div>
                                    <div class="col-6">
                                        <img src="images/class3.webp" alt="Research facilities" class="img-fluid" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campus Life -->
            <div class="accordion-item" id="campus">
                <h2 class="accordion-header" id="headingCampus">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCampus" aria-expanded="false" aria-controls="collapseCampus"><span data-i18n="about.campus_btn">Campus Life</span></button>
                </h2>
                <div id="collapseCampus" class="accordion-collapse collapse" aria-labelledby="headingCampus" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 about-section-text">
                                <p>
                                    JLU is based in Changchun, Jilin Province, and has seven campuses. International students can
                                    stay in university hostels.
                                </p>
                                <ul>
                                    <li>Hostel rooms for MBBS students at ¥25–35 per day (room upgrades extra).</li>
                                    <li>Foundation programme hostel at ¥750–1,500 per month.</li>
                                    <li>Contact us for current hostel availability.</li>
                                </ul>
                            </div>
                            <div class="col-lg-5 about-media">
                                <div class="ratio ratio-16x9 mb-3">
                                    <!-- Replace src with real campus life video URL -->
                                    <iframe src="{{ $videos['campus'] }}" title="JLU Campus Life Video" allowfullscreen></iframe>
                                </div>
                                <div class="row g-2 about-media-images">
                                    <div class="col-6">
                                        <img src="images/campus9.webp" alt="Campus grounds" class="img-fluid" loading="lazy">
                                    </div>
                                    <div class="col-6">
                                        <img src="images/sports2.webp" alt="Students on campus" class="img-fluid" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- International Relations -->
            <div class="accordion-item" id="international">
                <h2 class="accordion-header" id="headingInternational">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInternational" aria-expanded="false" aria-controls="collapseInternational">
                        International Relations
                    </button>
                </h2>
                <div id="collapseInternational" class="accordion-collapse collapse" aria-labelledby="headingInternational" data-bs-parent="#aboutAccordion">
                    <div class="accordion-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-7 about-section-text">
                                <p>
                                    Jilin University has 1,923 international students (31 October 2026).
                                </p>
                                <ul>
                                    <li>English-taught MBBS, on the Ministry of Education list of 1 June 2026.</li>
                                    <li>A Foundation (Pre-Medical) programme for students preparing for medical study.</li>
                                    <li>We provide admissions guidance and application support.</li>
                                </ul>
                            </div>
                            <div class="col-lg-5 about-media">
                                <div class="ratio ratio-16x9 mb-3">
                                    <!-- Replace src with real international relations video URL -->
                                    <iframe src="{{ $videos['international'] }}" title="JLU International Relations Video" allowfullscreen></iframe>
                                </div>
                                <div class="row g-2 about-media-images">
                                    <div class="col-6">
                                        <img src="images/class1.webp" alt="International students" class="img-fluid" loading="lazy">
                                    </div>
                                    <div class="col-6">
                                        <img src="images/practice1.webp" alt="Global collaboration" class="img-fluid" loading="lazy">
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

<!-- ===================== CTA BAND ===================== -->
<section class="ds-section ds-section--soft">
    <div class="container">
        <div class="ds-cta-band">
            <h2>Join Jilin University</h2>
            <p>Explore our programs and start your application with admissions guidance.</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="{{ get_absolute_url('programs') }}" class="ds-btn ds-btn--lg" style="background:#fff;color:var(--ds-red)!important">View Programs</a>
                <a href="{{ get_absolute_url('login') }}" class="ds-btn ds-btn--ghost-light ds-btn--lg">Apply Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Page Specific JS -->
<script src="{{ get_absolute_url('js/about.js') }}"></script>
@endsection
