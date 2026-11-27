<!-- Shared Footer for Jilin University -->
<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <h5 data-i18n="footer.about_university">About University</h5>
                <ul class="footer-links">
                    <li><a href="/about#history" data-i18n="footer.history">History</a></li>
                    <li><a href="/about#vision" data-i18n="footer.vision_mission">Motto</a></li>
                    <li><a href="/about#campus" data-i18n="footer.campus_tour">Campus Tour</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <h5>Programmes</h5>
                <ul class="footer-links">
                    <li><a href="/mbbs">MBBS</a></li>
                    <li><a href="/programs">All Programmes</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <h5 data-i18n="footer.admissions">Admissions</h5>
                <ul class="footer-links">
                    <li><a href="/admissions#requirements" data-i18n="footer.requirements">Requirements</a></li>
                    <li><a href="/admissions#process" data-i18n="footer.application_process">Application Process</a></li>
                    <li><a href="/fees" data-i18n="footer.tuition_fees">Tuition Fees</a></li>
                    <li><a href="/scholarships" data-i18n="footer.scholarships">Scholarships</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <h5 data-i18n="footer.contact_info">Contact Info</h5>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> {{ $siteFoot['address'] }}</p>
                    @if ($siteFoot['phone'] || $siteFoot['phone2'])<p><i class="fas fa-phone"></i> {{ $siteFoot['phone'] ?: $siteFoot['phone2'] }}
                       @if ($siteFoot['phone'] && $siteFoot['phone2'])<br>{{ $siteFoot['phone2'] }}@endif
                    </p>@endif
                    <p><i class="fas fa-envelope"></i> {{ $siteFoot['email'] }}</p>
                </div>
                <div class="social-footer mt-3">
                    @foreach ($siteFoot['socials'] as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"><i class="fab {{ $social['icon'] }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <h5 data-i18n="footer.quick_links">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="/gallery" data-i18n="footer.photo_gallery">Photo Gallery</a></li>
                    <li><a href="/downloads" data-i18n="footer.downloads">Downloads</a></li>
                    <li><a href="/events" data-i18n="footer.news_events">News &amp; Events</a></li>
                    <li><a href="/admissions" data-i18n="footer.international_students">International Students</a></li>
                    <li><a href="/adm-HtApply">How to Apply</a></li>
                    <li><a href="/support">Support</a></li>
                    <li><a href="/sitemap.xml" data-i18n="footer.sitemap">Sitemap</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <h5 data-i18n="footer.newsletter">Newsletter</h5>
                <p data-i18n="footer.newsletter_desc">Subscribe to get updates on admissions and events</p>
                <div class="input-group mb-3">
                    <input type="email" class="form-control" placeholder="Your Email" data-i18n-placeholder="footer.newsletter_placeholder">
                    <button class="btn btn-secondary-custom" type="button" data-i18n="footer.subscribe">Subscribe</button>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; {{ $siteFoot['year'] }} <span data-i18n="footer.copyright">Jilin University. All Rights Reserved.</span> | <a href="/privacy" style="color: white;" data-i18n="footer.privacy_policy">Privacy Policy</a> | <a href="/terms" style="color: white" data-i18n="footer.terms_of_use">Terms of Use</a></p>
            <p><b><span data-i18n="footer.powered_by">Powered by:</span> <a href="https://cas.moe/" target="_blank" rel="noopener noreferrer" style="white-space: nowrap; text-decoration: none;">CAS</a></b></p>
        </div>
    </div>
</footer>

<!-- Structured Data for Footer -->
<script type="application/ld+json">@verbatim
{
    "@context": "https://schema.org",
    "@type": "ContactPage",
    "name": "Contact Jilin University",
    "description": "Contact information for Jilin University admissions guidance and application support",
    "url": "https://jlu.cas.moe/contact",
    "mainEntity": {
        "@type": "Organization",
        "name": "Jilin University",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+86 176 4041 2827",
            "contactType": "Admissions",
            "email": "info@jlu.cas.moe",
            "areaServed": "Worldwide",
            "availableLanguage": ["English", "Chinese"]
        }
    }
}
@endverbatim</script>

@include('partials.consultants')
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- Global JS -->
<script src="{!! get_absolute_url('js/global.js') !!}"></script>
</body>
</html>
