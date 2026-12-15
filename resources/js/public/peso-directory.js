import Alpine, { startAlpine } from './lib/alpine';
import './lib/fuse';

// ─── PESO Directory — Public JS ─────────────────────────────────────────────
// Blade PHP values are injected as JSON: <script type="application/json" id="peso-directory-data">
// and data-slides on the carousel.

// ─── Carousel ────────────────────────────────────────────────────────────────
// <div x-data="pesoPhotoCarousel" data-slides="[…json…]">

            function pesoPhotoCarousel(images) {
                return {
                    slides: images || [],
                    current: 0,
                    autoplayTimer: null,

                    init() {
                        if (this.$el.dataset.slides) {
                            this.slides = JSON.parse(this.$el.dataset.slides);
                        }
                    },
                    next() {
                        this.current = (this.current + 1) % this.slides.length;
                    },
                    prev() {
                        this.current = (this.current - 1 + this.slides.length) % this.slides.length;
                    },
                    goTo(i) {
                        this.current = i;
                    },
                    startAutoplay() {
                        this.autoplayTimer = setInterval(() => this.next(), 5000);
                    },
                    stopAutoplay() {
                        if (this.autoplayTimer) {
                            clearInterval(this.autoplayTimer);
                            this.autoplayTimer = null;
                        }
                    },
                    slideStyle(index) {
                        return this.current === index ?
                            { opacity: 1, zIndex: 1 } :
                            { opacity: 0, zIndex: 0 };
                    },
                    // "Scroll to explore" arrow
                    scrollToDirectory() {
                        document.getElementById('peso-directory-content').scrollIntoView({ behavior: 'smooth' });
                    },
                };
            }

// ─────────────────────────────────────────────────────────────────────────────

            const _pesoDataEl = document.getElementById('peso-directory-data');
            const _pesoDataset = _pesoDataEl ? JSON.parse(_pesoDataEl.textContent) : {};

            document.addEventListener('alpine:init', () => {
                Alpine.data('pesoPhotoCarousel', pesoPhotoCarousel);

                Alpine.data('pesoDirectory', () => ({
                    pesoData: _pesoDataset,
                    province: '',
                    officeType: '',
                    showType: false,
                    showResults: false,
                    search: '',
                    _fuseCache: {},
                    _filteredCache: null,
                    _filteredCacheKey: '',

                    typeColor(type, part) {
                        const map = {
                            'PESO': {
                                main: '#16a34a',
                                bg: '#f0fdf4',
                                border: '#bbf7d0'
                            },
                            'JPO': {
                                main: '#2563eb',
                                bg: '#eff6ff',
                                border: '#bfdbfe'
                            },
                        };
                        return (map[type] ?? {
                            main: '#6366f1',
                            bg: '#eef2ff',
                            border: '#c7d2fe'
                        })[part];
                    },

                    // ── :style objects (the CSP build of Alpine needs objects, not CSS strings) ──
                    // Office type cards; t = 'ALL' gives the indigo "All Offices" colours.
                    typeCardStyle(t) {
                        return this.officeType === t ? {
                            background: this.typeColor(t, 'bg'),
                            borderColor: this.typeColor(t, 'main'),
                            boxShadow: '0 0 0 3px ' + this.typeColor(t, 'bg'),
                            transform: 'translateY(-2px)',
                        } : {
                            background: 'white',
                            borderColor: '#e2e8f0',
                        };
                    },
                    typeIconStyle(t) {
                        return { color: this.officeType === t ? this.typeColor(t, 'main') : '#94a3b8' };
                    },
                    typeLabelStyle(t) {
                        return { color: this.officeType === t ? this.typeColor(t, 'main') : '#64748b' };
                    },
                    typeCountStyle(t) {
                        return this.officeType === t ? {
                            background: 'white',
                            color: this.typeColor(t, 'main'),
                            border: '1px solid ' + this.typeColor(t, 'border'),
                        } : {
                            background: '#f1f5f9',
                            color: '#94a3b8',
                            border: '1px solid #e2e8f0',
                        };
                    },
                    // ALL / PESO / JPO switch in the results header
                    quickTypeStyle(opt) {
                        return this.officeType === opt ? {
                            background: opt === 'JPO' ? '#2563eb' : opt === 'PESO' ? '#16a34a' : '#1e293b',
                            color: 'white',
                        } : {
                            color: '#64748b',
                        };
                    },
                    // Result cards
                    entryCardStyle(entry, isOpen) {
                        return isOpen ? {
                            borderColor: this.typeColor(entry.type, 'border'),
                            background: this.typeColor(entry.type, 'bg'),
                            boxShadow: '0 4px 16px rgba(0,0,0,0.08)',
                        } : {
                            borderColor: '#e2e8f0',
                            background: 'white',
                            boxShadow: '0 1px 4px rgba(0,0,0,0.04)',
                        };
                    },
                    entryMainBgStyle(entry) {
                        return { background: this.typeColor(entry.type, 'main') };
                    },
                    entryMainColorStyle(entry) {
                        return { color: this.typeColor(entry.type, 'main') };
                    },
                    entryTypeBadgeStyle(entry) {
                        return {
                            background: this.typeColor(entry.type, 'bg'),
                            color: this.typeColor(entry.type, 'main'),
                            border: '1.5px solid ' + this.typeColor(entry.type, 'border'),
                        };
                    },
                    entryDetailsStyle(entry) {
                        return { borderTop: '1.5px solid ' + this.typeColor(entry.type, 'border') };
                    },

                    // Rows of the expanded card: [label, icon path, value, href], empty values left out.
                    entryDetails(entry) {
                        return [
                            [entry.position_title || (entry.type === 'JPO' ? 'JPO Manager' : 'PESO Manager'), 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', entry.persons_name, null],
                            ['Email Address', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', entry.email, entry.email ? `mailto:${entry.email}` : null],
                            ['Address', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z', entry.address, null],
                        ].filter(r => r[2]);
                    },

                    get officeTypes() {
                        const all = Object.values(this.pesoData ?? {}).flat();
                        return [...new Set(all.map(e => e.type).filter(Boolean))].sort();
                    },

                    selectProvince(val) {
                        this.province = val;
                        this.officeType = '';
                        this.showResults = false;
                        this.showType = !!val;
                        this.search = '';
                        this._fuseCache = {};
                        this._filteredCache = null;
                        if (val) this.$nextTick(() =>
                            this.$refs.typeSection?.scrollIntoView({
                                behavior: 'smooth',
                                block: 'nearest'
                            })
                        );
                    },

                    // Province dropdown item: select it and close the dropdown.
                    // Called from inside the dropdown's x-data="{ open: false }", so `this`
                    // is Alpine's merged scope and `this.open` is the dropdown's flag.
                    pickProvince(val) {
                        this.selectProvince(val);
                        this.open = false;
                    },

                    // "Cancel" in the results header
                    resetDirectory() {
                        this.province = '';
                        this.officeType = '';
                        this.showType = false;
                        this.showResults = false;
                        this.search = '';
                    },

                    selectType(t) {
                        this.officeType = t;
                        this.showResults = !!t;
                        this.search = '';
                        this._filteredCache = null;
                        if (t) this.$nextTick(() =>
                            this.$refs.resultsSection?.scrollIntoView({
                                behavior: 'smooth',
                                block: 'nearest'
                            })
                        );
                    },

                    countFor(province, type) {
                        const entries = this.pesoData?.[province] ?? [];
                        return type === 'ALL' ? entries.length : entries.filter(e => e.type === type)
                            .length;
                    },

                    filteredEntries() {
                        const cacheKey = this.province + '|' + this.officeType + '|' + this.search;
                        if (this._filteredCache !== null && this._filteredCacheKey === cacheKey)
                            return this._filteredCache;

                        let entries = this.pesoData?.[this.province] ?? [];
                        if (this.officeType !== 'ALL') entries = entries.filter(e => e.type === this
                            .officeType);

                        let result;
                        if (!this.search.trim()) {
                            result = entries;
                        } else {
                            const fuseCacheKey = this.province + '|' + this.officeType;
                            if (!this._fuseCache[fuseCacheKey] || this._fuseCache[fuseCacheKey]._list !==
                                entries) {
                                this._fuseCache[fuseCacheKey] = new Fuse(entries, {
                                    keys: [{
                                        name: 'name',
                                        weight: 0.6
                                    }, {
                                        name: 'persons_name',
                                        weight: 0.3
                                    }, {
                                        name: 'type',
                                        weight: 0.1
                                    }],
                                    threshold: 0.4,
                                    distance: 200,
                                    minMatchCharLength: 2,
                                    includeScore: true,
                                });
                                this._fuseCache[fuseCacheKey]._list = entries;
                            }
                            result = this._fuseCache[fuseCacheKey].search(this.search.trim()).map(r => r
                                .item);
                        }

                        this._filteredCache = result;
                        this._filteredCacheKey = cacheKey;
                        return result;
                    },
                }));
            });

// ─── "View Directory" button in the How-to-Avail footer (outside any Alpine component) ──
document.querySelectorAll('[data-peso-scroll-directory]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('.bg-white.rounded-2xl.shadow-2xl')?.scrollIntoView({ behavior: 'smooth' });
    });
});

startAlpine();
