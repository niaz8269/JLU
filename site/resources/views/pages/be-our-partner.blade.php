@extends('layouts.site')

@section('content')

<!-- ===================== HERO ===================== -->
<section class="partner-hero">
    <div class="container">
        <span class="ds-eyebrow" style="color:#cfdcff" data-i18n="partner.eyebrow">Be Our Partner</span>
        <h1 data-i18n="partner.page_title">Agencies and consultants</h1>
        <p>Get in touch with our admissions team.</p>
    </div>
</section>

<div class="container">
    <nav class="partner-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>Be Our Partner</span>
    </nav>
</div>

<main class="partner-page-wrap">
  <section class="partner-container">
    <div class="partner-split">
      <div class="partner-text">
        <p data-i18n="partner.hero_sub">Agencies and consultants who would like to work with us on Jilin University admissions are welcome to get in touch.</p>
        <p>Email <a href="mailto:info@jlu.cas.moe">info@jlu.cas.moe</a> or message us on WhatsApp at +86 176 4041 2827.</p>
      </div>
    </div>

    <div class="partner-wave">
      <div>
        <h4 data-i18n="partner.wave_title">Get in touch</h4>
        <p data-i18n="partner.wave_desc">Write to us or message our team using the contact details on the contact page.</p>
        <a class="btn" href="contact" target="_blank" rel="noopener noreferrer" data-i18n="partner.wave_btn">Contact Us Now</a>
      </div>
    </div>

    <div class="partner-form-wrap">
      <h3 data-i18n="partner.form_title">Register your interest</h3>
      <p class="sub" data-i18n="partner.form_sub">Complete this form and submit once. Your details will be sent to our team.</p>

      <div id="partnerFormAlert" class="partner-alert"></div>

      <form id="partnerRegistrationForm" class="partner-form" action="send_partner_registration" method="post">
        <input type="text" name="first_name" class="form-control" placeholder="First Name*" data-i18n-placeholder="partner.first_name" required>
        <input type="text" name="last_name" class="form-control" placeholder="Last Name*" data-i18n-placeholder="partner.last_name" required>

        <input type="email" name="email" class="form-control" placeholder="Email*" data-i18n-placeholder="partner.email" required>
        <input type="text" name="mobile" class="form-control" placeholder="Mobile number*" data-i18n-placeholder="partner.mobile" required>

        <input type="text" name="company_name" class="form-control" placeholder="Company Name*" data-i18n-placeholder="partner.company_name" required>
        <input type="text" name="current_business" class="form-control" placeholder="Current Business*" data-i18n-placeholder="partner.current_business" required>

        <input type="text" name="address" class="form-control" placeholder="Address*" data-i18n-placeholder="partner.address" required>
        <input type="text" name="street_address" class="form-control" placeholder="Street Address*" data-i18n-placeholder="partner.street_address" required>

        <input type="text" name="city" class="form-control" placeholder="City*" data-i18n-placeholder="partner.city" required>
        <input type="text" name="state" class="form-control" placeholder="State*" data-i18n-placeholder="partner.state" required>

        <input type="text" name="pincode" class="form-control" placeholder="Pin Code/Zip Code*" data-i18n-placeholder="partner.pincode" required>
        <input type="text" name="region" class="form-control" placeholder="State/Province/Region*" data-i18n-placeholder="partner.region" required>

        <input type="text" name="whatsapp" class="form-control full" placeholder="Whatsapp Number*" data-i18n-placeholder="partner.whatsapp" required>

        <div class="partner-submit-wrap">
          <button type="submit" id="partnerSubmitBtn" class="partner-submit" data-i18n="partner.register_btn">Register</button>
        </div>
      </form>
    </div>
  </section>
</main>

<script src="js/be-our-partner.js?v=20260217a"></script>
@endsection
