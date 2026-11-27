@extends('layouts.site')
@section('content')

<!-- Gallery Hero -->
<section class="gallery-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1><i class="fas fa-images me-3"></i><span data-i18n="gallery.hero_title">University Gallery</span></h1>
                <p data-i18n="gallery.hero_desc">Photos of Jilin University and the city of Changchun</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="gallery-stats">
                    <span class="badge bg-light text-dark p-3">
                        <i class="fas fa-camera me-2"></i>
                        <span data-i18n="gallery.photos_label">Photos</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Content -->
<main class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="gallery-sidebar">
                    <h3 class="sidebar-title"><i class="fas fa-bars me-2"></i><span data-i18n="gallery.quick_links">Quick Links</span></h3>
                    <ul class="sidebar-links">
                        @foreach ($sections as $section)
                        <li><a href="#{{ $section['id'] }}" @if ($loop->first) class="active" @endif><i class="fas fa-images"></i> <span>{{ $section['title'] }}</span></a></li>
                        @endforeach
                    </ul>
                    
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="mb-3"><i class="fas fa-info-circle me-2"></i> <span data-i18n="gallery.gallery_info">Gallery Info</span></h6>
                        <p class="small mb-2">Click on any image to view it in full size.</p>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="gallery-content">
                    @unless ($has_items)
                        <p class="text-muted">No gallery images yet.</p>
                    @endunless
                    @foreach ($sections as $section)
                        <section class="gallery-section" id="{{ $section['id'] }}">
                            <div class="section-header">
                                <h2>{{ $section['title'] }}</h2>
                            </div>
                            <div class="gallery-grid">
                                @foreach ($section['images'] as $g)
                                    <div class="gallery-item">
                                        <img src="{{ $g['src'] }}" alt="{{ $g['alt'] }}" loading="lazy">
                                        @if (!empty($g['title']))
                                            <div class="gallery-item-content"><h4>{{ $g['title'] }}</h4></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</main>

@verbatim
<!-- Lightbox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<!-- Gallery JS -->
<script>
    // Simple Gallery JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Gallery page loaded');
        
        // Initialize Lightbox
        initializeLightbox();
        
        // Initialize sidebar navigation
        initializeSidebarNav();
        
        // Initialize video click handlers
        initializeVideoHandlers();
        
        // Add scroll spy for sidebar
        initializeScrollSpy();
    });
    
    // Lightbox Configuration
    function initializeLightbox() {
        // Configure lightbox for images only
        const imageLinks = document.querySelectorAll('.gallery-item:not(.video-item) img');
        
        imageLinks.forEach(img => {
            const link = document.createElement('a');
            link.href = img.src;
            link.setAttribute('data-lightbox', 'gallery');
            link.setAttribute('data-title', img.alt);
            
            img.parentNode.insertBefore(link, img);
            link.appendChild(img);
        });
        
        // Lightbox options
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'showImageNumberLabel': true,
            'positionFromTop': 100,
            'disableScrolling': false
        });
        
        console.log('Lightbox initialized for ' + imageLinks.length + ' images');
    }
    
    // Sidebar Navigation
    function initializeSidebarNav() {
        const sidebarLinks = document.querySelectorAll('.sidebar-links a');
        
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Get target section
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                
                if (targetSection) {
                    // Remove active class from all links
                    sidebarLinks.forEach(l => l.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Scroll to section
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    console.log('Scrolled to section: ' + targetId);
                }
            });
        });
    }
    
    // Video Click Handlers
    function initializeVideoHandlers() {
        const videoItems = document.querySelectorAll('.video-item');
        
        videoItems.forEach(item => {
            item.addEventListener('click', function() {
                const title = this.querySelector('h4').textContent;
                
                // Create video modal
                showVideoModal(title);
                
                console.log('Video clicked: ' + title);
            });
        });
    }
    
    // Video Modal
    function showVideoModal(title) {
        // Remove existing modal
        const existingModal = document.querySelector('.video-modal');
        if (existingModal) {
            existingModal.remove();
        }
        
        // Create modal
        const modal = document.createElement('div');
        modal.className = 'video-modal';
        modal.innerHTML = `
            <div class="modal-content">
                <button class="close-modal">&times;</button>
                <h4>${title}</h4>
                <div class="video-container">
                    <p>No video is available yet.</p>
                </div>
                
            </div>
        `;
        
        // Add styles
        const styles = document.createElement('style');
        styles.textContent = `
            .video-modal {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.9);
                z-index: 99999;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: fadeIn 0.3s ease;
            }
            
            .video-modal .modal-content {
                background: white;
                border-radius: 10px;
                padding: 30px;
                max-width: 800px;
                width: 90%;
                position: relative;
                animation: slideUp 0.3s ease;
            }
            
            .close-modal {
                position: absolute;
                top: 15px;
                right: 15px;
                background: var(--primary-color, #0830b8);
                color: white;
                border: none;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                font-size: 20px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
            }
            
            .close-modal:hover {
                background: #052a96;
                transform: rotate(90deg);
            }
            
            .video-modal h4 {
                color: #333;
                margin-bottom: 20px;
                font-size: 1.5rem;
            }
            
            .video-modal p {
                color: #666;
                text-align: center;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        
        document.head.appendChild(styles);
        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';
        
        // Close button
        const closeBtn = modal.querySelector('.close-modal');
        closeBtn.addEventListener('click', closeVideoModal);
        
        // Close on ESC
        document.addEventListener('keydown', function escHandler(e) {
            if (e.key === 'Escape') {
                closeVideoModal();
                document.removeEventListener('keydown', escHandler);
            }
        });
        
        // Close on overlay click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeVideoModal();
            }
        });
    }
    
    function closeVideoModal() {
        const modal = document.querySelector('.video-modal');
        if (modal) {
            modal.remove();
            document.body.style.overflow = '';
        }
    }
    
    // Scroll Spy for Sidebar
    function initializeScrollSpy() {
        const sections = document.querySelectorAll('.gallery-section');
        const sidebarLinks = document.querySelectorAll('.sidebar-links a');
        
        function updateActiveLink() {
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.clientHeight;
                
                if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                    currentSection = '#' + section.id;
                }
            });
            
            sidebarLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === currentSection) {
                    link.classList.add('active');
                }
            });
        }
        
        window.addEventListener('scroll', updateActiveLink);
        updateActiveLink(); // Initial call
    }
    
    // Show toast notification
    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'gallery-toast';
        toast.textContent = message;
        
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #333;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            z-index: 99999;
            animation: slideIn 0.3s ease;
            max-width: 300px;
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => {
                    if (toast.parentNode) toast.remove();
                }, 300);
            }
        }, 3000);
    }
</script>
@endverbatim

@endsection
