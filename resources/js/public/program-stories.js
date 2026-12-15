import Alpine, { startAlpine } from './lib/alpine';

// ─── Program Stories — Public JS ────────────────────────────────────────────
// Components are registered with Alpine.data(); the Blade passes their data
// through data-* attributes (read in init()), since the CSP build of Alpine
// cannot call x-data="fn(args)" with inline JSON.

// ─── Hero Carousel ───────────────────────────────────────────────────────────
// <div x-data="publicCarousel" data-slides="[…json…]">

function publicCarousel(slides) {
    return {
        currentSlide: 0,
        slides: slides || [],
        autoplayInterval: null,
        init() {
            if (this.$el.dataset.slides) {
                this.slides = JSON.parse(this.$el.dataset.slides);
            }
        },
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        },
        prevSlide() {
            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
        },
        goToSlide(index) {
            this.currentSlide = index;
        },
        startAutoplay() {
            this.autoplayInterval = setInterval(() => {
                this.nextSlide();
            }, 5000);
        },
        stopAutoplay() {
            if (this.autoplayInterval) {
                clearInterval(this.autoplayInterval);
            }
        },
        // "Scroll to explore" arrow
        scrollToPrograms() {
            document.getElementById('programs-section').scrollIntoView({ behavior: 'smooth' });
        },
    };
}

// ─── Stories Carousel ───────────────────────────────────────────────────────
// <div x-data="storiesCarousel" data-carousel-id="stories-carousel-1" data-accent="#2563eb">

function storiesCarousel(wrapperId, accentColor) {
    return {
        wrapperId,
        accentColor,
        trackId: wrapperId + '-track',
        currentPage: 0,
        totalPages: 1,
        PER_PAGE: 5,
        _resizeHandler: null,

        init() {
            if (this.$el.dataset.carouselId) {
                this.wrapperId = this.$el.dataset.carouselId;
                this.accentColor = this.$el.dataset.accent;
                this.trackId = this.wrapperId + '-track';
            }

            this.$nextTick(() => {
                this.recalc();
                this._resizeHandler = () => this.recalc();
                window.addEventListener('resize', this._resizeHandler);

                const wrapper = document.getElementById(this.wrapperId + '-wrapper');
                if (wrapper) {
                    let _wheelLocked = false;
                    wrapper.addEventListener('wheel', (e) => {
                        if (this.totalPages <= 1) return;
                        const isScrollingDown = e.deltaY > 0;
                        const atStart = this.currentPage === 0;
                        const atEnd = this.currentPage >= this.totalPages - 1;
                        if ((isScrollingDown && atEnd) || (!isScrollingDown && atStart)) return;
                        e.preventDefault();
                        if (_wheelLocked) return;
                        _wheelLocked = true;
                        setTimeout(() => {
                            _wheelLocked = false;
                        }, 500);
                        if (isScrollingDown) {
                            this.next();
                        } else {
                            this.prev();
                        }
                    }, {
                        passive: false
                    });
                }
            });
        },

        destroy() {
            if (this._resizeHandler) {
                window.removeEventListener('resize', this._resizeHandler);
                this._resizeHandler = null;
            }
        },

        recalc() {
            const track = document.getElementById(this.trackId);
            if (!track) return;

            // Responsive cards per page
            const w = window.innerWidth;
            this.PER_PAGE = w < 481 ? 1 : w < 768 ? 2 : w < 1024 ? 3 : 5;

            const cards = track.querySelectorAll('.story-card-slide');
            const total = cards.length;
            this.totalPages = Math.max(1, Math.ceil(total / this.PER_PAGE));
            if (this.currentPage >= this.totalPages) {
                this.currentPage = this.totalPages - 1;
            }
            const outerWidth = track.parentElement.offsetWidth;
            const gap = 12;
            const cardWidth = (outerWidth - gap * (this.PER_PAGE - 1)) / this.PER_PAGE;
            cards.forEach(card => {
                card.style.flex = `0 0 ${cardWidth}px`;
                card.style.width = `${cardWidth}px`;
            });
            this.slide();
        },

        slide() {
            const track = document.getElementById(this.trackId);
            if (!track) return;
            const outerWidth = track.parentElement.offsetWidth;
            const gap = 12;
            const cardWidth = (outerWidth - gap * (this.PER_PAGE - 1)) / this.PER_PAGE;
            const pageWidth = this.PER_PAGE * cardWidth + (this.PER_PAGE - 1) * gap + gap;
            track.style.transform = `translateX(-${this.currentPage * pageWidth}px)`;
        },

        // One entry per page, for the dot indicators (x-for="(_, i) in dots()")
        dots() {
            return Array.from({ length: this.totalPages });
        },

        prev() {
            if (this.currentPage > 0) {
                this.currentPage--;
                this.slide();
            }
        },
        next() {
            if (this.currentPage < this.totalPages - 1) {
                this.currentPage++;
                this.slide();
            }
        },
        goTo(page) {
            this.currentPage = page;
            this.slide();
        },
    };
}

// ─── Testimonials (right column of each program) ────────────────────────────
// <div x-data="programTestimonials" data-testimonials="[…json…]">

function programTestimonials() {
    return {
        page: 1,
        perPage: 10,
        all: [],
        init() {
            this.all = JSON.parse(this.$el.dataset.testimonials || '[]');
        },
        get totalPages() { return Math.max(1, Math.ceil(this.all.length / this.perPage)); },
        get start() { return (this.page - 1) * this.perPage; },
        get end() { return this.page * this.perPage; },
        isVisible(i) { return i >= this.start && i < this.end; },
        prev() { if (this.page > 1) this.page--; },
        next() { if (this.page < this.totalPages) this.page++; },
    };
}

// ─── Register & start ───────────────────────────────────────────────────────

Alpine.data('publicCarousel', publicCarousel);
Alpine.data('storiesCarousel', storiesCarousel);
Alpine.data('programTestimonials', programTestimonials);

startAlpine();
