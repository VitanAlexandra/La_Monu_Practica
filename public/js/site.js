// =============================================
// HAMBURGER MENU
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-menu a');

    if (hamburger) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });

        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                hamburger.classList.remove('active');
                document.body.classList.remove('menu-open');
            });
        });
    }

    // =============================================
    // NAVBAR SCROLL EFFECT
    // =============================================

    const navbar = document.querySelector('.navbar');
    let lastScrollTop = 0;

    window.addEventListener('scroll', function() {
        let scroll = window.pageYOffset || document.documentElement.scrollTop;

        if (scroll > 50) {
            // change only background color and subtle shadow, do not modify height/padding
            navbar.style.background = 'rgba(122, 98, 75, 0.95)'; // brown tint
            navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.12)';
        } else {
            navbar.style.background = 'rgba(122, 98, 75, 0.18)';
            navbar.style.boxShadow = 'none';
        }

        lastScrollTop = scroll <= 0 ? 0 : scroll;
    });

    // =============================================
    // SMOOTH SCROLL FOR LINKS
    // =============================================

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // =============================================
    // FAQ CAROUSEL (compact carousel)
    // =============================================

    const prevBtn = document.querySelector('.faq-prev');
    const nextBtn = document.querySelector('.faq-next');
    const dotsContainer = document.querySelector('.faq-dots');
    const card = document.querySelector('.faq-card');
    const carouselElement = document.querySelector('.faq-carousel');
    const faqData = carouselElement ? JSON.parse(carouselElement.dataset.faqs || '[]') : [];
    let currentIndex = 0;
    let touchStartX = null;

    if (dotsContainer && card && faqData.length) {
        dotsContainer.innerHTML = faqData.map((_, index) => {
            return `<button class="faq-dot ${index === 0 ? 'active' : ''}" aria-label="Întrebarea ${index + 1}"></button>`;
        }).join('');
    }

    const dots = Array.from(document.querySelectorAll('.faq-dot'));
    const questionEl = card ? card.querySelector('.faq-question') : null;
    const answerEl = card ? card.querySelector('.faq-answer') : null;

    if (prevBtn && nextBtn && card && dots.length && questionEl && answerEl) {
        const animateCard = () => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(14px)';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 80);
        };

        const renderFaq = (index) => {
            const item = faqData[index] || faqData[0];
            if (!item) return;

            questionEl.textContent = item.question;
            answerEl.textContent = item.answer;
            dots.forEach((dot, dotIndex) => {
                dot.classList.toggle('active', dotIndex === index);
            });
            animateCard();
        };

        const goPrev = () => {
            currentIndex = currentIndex === 0 ? faqData.length - 1 : currentIndex - 1;
            renderFaq(currentIndex);
        };

        const goNext = () => {
            currentIndex = (currentIndex + 1) % faqData.length;
            renderFaq(currentIndex);
        };

        prevBtn.addEventListener('click', goPrev);
        nextBtn.addEventListener('click', goNext);

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                renderFaq(currentIndex);
            });
        });

        if (carouselElement) {
            carouselElement.addEventListener('pointerdown', (event) => {
                touchStartX = event.clientX;
            });

            carouselElement.addEventListener('pointerup', (event) => {
                if (touchStartX === null) return;
                const diff = event.clientX - touchStartX;
                touchStartX = null;
                if (Math.abs(diff) > 40) {
                    if (diff < 0) goNext();
                    else goPrev();
                }
            });

            carouselElement.addEventListener('pointercancel', () => {
                touchStartX = null;
            });
        }

        renderFaq(currentIndex);
    }

    // =============================================
    // REVIEWS CAROUSEL
    // =============================================

    const reviewsCarouselWrapper = document.querySelector('.reviews-carousel-wrapper');
    const reviewCard = document.querySelector('.review-card');
    const reviewText = reviewCard ? reviewCard.querySelector('.review-text') : null;
    const reviewAuthor = reviewCard ? reviewCard.querySelector('.review-author') : null;
    const reviewsPrevBtn = document.querySelector('.reviews-prev');
    const reviewsNextBtn = document.querySelector('.reviews-next');
    const reviewsDotsContainer = document.querySelector('.reviews-dots');

    if (reviewsCarouselWrapper && reviewCard && reviewText && reviewAuthor) {
        const reviewsData = JSON.parse(reviewsCarouselWrapper.dataset.testimonials || '[]');
        let currentIndex = 0;

        const renderDots = () => {
            if (!reviewsDotsContainer) return;
            reviewsDotsContainer.innerHTML = reviewsData.map((_, index) => {
                return `<button type="button" class="reviews-dot ${index === currentIndex ? 'active' : ''}" aria-label="Recenzia ${index + 1}"></button>`;
            }).join('');
        };

        const updateDots = () => {
            if (!reviewsDotsContainer) return;
            const dots = Array.from(reviewsDotsContainer.querySelectorAll('.reviews-dot'));
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentIndex);
            });
        };

        const renderReview = () => {
            const review = reviewsData[currentIndex] || { text: '', author: '' };
            reviewText.textContent = review.text;
            reviewAuthor.textContent = review.author;
            updateDots();
        };

        const goPrev = () => {
            currentIndex = currentIndex === 0 ? reviewsData.length - 1 : currentIndex - 1;
            renderReview();
        };

        const goNext = () => {
            currentIndex = (currentIndex + 1) % reviewsData.length;
            renderReview();
        };

        renderDots();
        renderReview();

        if (reviewsPrevBtn) {
            reviewsPrevBtn.addEventListener('click', goPrev);
        }

        if (reviewsNextBtn) {
            reviewsNextBtn.addEventListener('click', goNext);
        }

        if (reviewsDotsContainer) {
            reviewsDotsContainer.addEventListener('click', (event) => {
                const dot = event.target.closest('.reviews-dot');
                if (!dot) return;
                const dots = Array.from(reviewsDotsContainer.querySelectorAll('.reviews-dot'));
                const index = dots.indexOf(dot);
                if (index >= 0 && index < reviewsData.length) {
                    currentIndex = index;
                    renderReview();
                }
            });
        }

        let touchStartX = null;
        reviewsCarouselWrapper.addEventListener('pointerdown', (event) => {
            touchStartX = event.clientX;
        });

        reviewsCarouselWrapper.addEventListener('pointerup', (event) => {
            if (touchStartX === null) return;
            const diff = event.clientX - touchStartX;
            touchStartX = null;
            if (Math.abs(diff) > 40) {
                if (diff < 0) goNext();
                else goPrev();
            }
        });

        reviewsCarouselWrapper.addEventListener('pointercancel', () => {
            touchStartX = null;
        });
    }

    // =============================================
    // ANIMATION ON SCROLL (Intersection Observer)
    // =============================================
    // DISABLED - All animations removed for instant hero loading

    // =============================================
    // BUTTON INTERACTIONS
    // =============================================

    document.querySelectorAll('.btn, .btn-primary, .btn-outline, .btn-dark, .btn-gold, .btn-small').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });

        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

function hideGlobalLoader() {
    const loader = document.querySelector('.loader, .preloader, #loader, #preloader, .site-preloader, #sitePreloader');
    if (!loader) {
        return;
    }

    loader.classList.add('hidden');
    loader.style.opacity = '0';
    loader.style.visibility = 'hidden';
    loader.style.pointerEvents = 'none';
    loader.style.display = 'none';
}

window.addEventListener('load', hideGlobalLoader);
window.addEventListener('DOMContentLoaded', hideGlobalLoader);
setTimeout(hideGlobalLoader, 3000);

    // =============================================
    // GALLERY LIGHTBOX (Optional Enhancement)
    // =============================================

    // Removed hover-zoom behavior for gallery images to keep static size on hover

    // =============================================
    // FORM VALIDATION & SUBMISSION
    // =============================================

    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        const input = newsletterForm.querySelector('input');
        const button = newsletterForm.querySelector('button');

        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (input.value.trim() !== '') {
                alert('Mulțumim pentru abonare!');
                input.value = '';
            } else {
                alert('Te rog introdu o adresă de email.');
            }
        });
    }

    // =============================================
    // HERO SLIDER INDICATOR
    // =============================================

    const heroIndicator = document.querySelector('.hero-indicator i');
    if (heroIndicator) {
        heroIndicator.addEventListener('click', function() {
            const nextSection = document.querySelector('.about-location');
            if (nextSection) {
                nextSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // =============================================
    // CONTACT BUTTON
    // =============================================

    // Removed: header CTA buttons now use direct anchor navigation.
});
