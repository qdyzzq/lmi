import Alpine, { startAlpine } from './lib/alpine';

// ─── LMI Publication — Public JS ────────────────────────────────────────────
// Blade PHP values are injected as JSON in <script type="application/json" id="publication-data">.

document.addEventListener('alpine:init', () => {
    Alpine.data('communicatorSection', () => {
        const { issues, weeklyIssues, weeklyCards } = JSON.parse(document.getElementById('publication-data').textContent);

        return {
            // ─── State ────────────────────────────────────────────────────────
            activeGroups: {},   // open/closed per group id
            groupYears:   {},   // active CY year per group id
            selectedMonth: '',
            activeTab:    null, // open annual tab: 'jlmf' | 'lmp' | 'lmu' | null
            zoomImage:    null, // holds the imageUrl currently shown in lightbox
            imgScale:     0.3,  // zoom level for lightbox image
            panX:         0,    // horizontal pan offset (px)
            panY:         0,    // vertical pan offset (px)
            isDragging:   false,
            dragStartX:   0,
            dragStartY:   0,

            // ─── Data (injected from blade) ───────────────────────────────────
            issues,
            weeklyIssues,
            weeklyCards,                // { Regional: {...card}, National: {...card} } — published only

            // ─── Area selection ───────────────────────────────────────────────
            // Annual: REGIONAL | PROVINCES | NATIONAL   Weekly: REGIONAL | NATIONAL
            annualMode: 'regional',     // 'regional' | 'provinces' | 'national'
            province:   'Davao City',   // default when "Provinces" is picked
            weeklyArea: weeklyCards.Regional ? 'Regional' : 'National',

            get annualArea() {
                if (this.annualMode === 'national')  return 'National';
                if (this.annualMode === 'provinces') return this.province;
                return 'Regional';
            },

            // Issues of the selected area (older published issues have no area → Regional)
            get areaIssues() {
                return this.issues.filter(i => (i.area ?? 'Regional') === this.annualArea);
            },
            get areaWeeklyIssues() {
                return this.weeklyIssues.filter(i => (i.area ?? 'Regional') === this.weeklyArea);
            },

            // The weekly card (title, subtitle, description, image, link) of the selected area
            get weeklyCard() {
                return this.weeklyCards[this.weeklyArea] ?? {};
            },

            // "Regional Archives" / "Provincial Archives" / "National Archives"
            archivesLabel(area) {
                if (area === 'Regional') return 'Regional Archives';
                if (area === 'National') return 'National Archives';
                return 'Provincial Archives';
            },

            // When the area changes, each section goes back to its latest year
            init() {
                this.$watch('annualArea', () => {
                    ['jlmf', 'lmp', 'lmu'].forEach(g => delete this.groupYears[g]);
                    this.groupYears = { ...this.groupYears };
                });
                this.$watch('weeklyArea', () => {
                    delete this.groupYears['peso-highlights'];
                    this.groupYears = { ...this.groupYears };
                    this.selectedMonth = '';
                });
                // Provinces only have LMU — close the JLMF / LMP panel when switching to them
                this.$watch('annualMode', mode => {
                    if (mode === 'provinces' && this.activeTab && this.activeTab !== 'lmu') this.activeTab = null;
                });
            },

            // ─── Annual tab cards ─────────────────────────────────────────────

            // Open/close an annual tab, pick its latest year on first open, scroll the panel into view
            toggleTab(tab) {
                this.activeTab = this.activeTab === tab ? null : tab;
                if (this.activeTab === tab && this.groupYears[tab] === undefined) {
                    const y = this.getYearsForGroup(tab);
                    if (y.length) this.setGroupYear(tab, y[0]);
                }
                if (this.activeTab) {
                    this.$nextTick(() => document.getElementById('annual-panel').scrollIntoView({ behavior: 'smooth', block: 'nearest' }));
                }
            },

            // ─── Weekly card ──────────────────────────────────────────────────

            // Area selector only when both Regional and National cards are published
            hasManyWeeklyCards() {
                return Object.keys(this.weeklyCards).length > 1;
            },

            toggleWeekly() {
                this.toggleGroup('peso-highlights');
                if (this.activeGroups['peso-highlights']) {
                    this.$nextTick(() => document.getElementById('weekly-panel').scrollIntoView({ behavior: 'smooth', block: 'nearest' }));
                }
            },

            // Weekly months of a year, limited to the selected month (if any)
            getFilteredWeeklyByMonth(year, groupId) {
                return this.getWeeklyByMonth(year, groupId).filter(g => this.selectedMonth === '' || g.month === this.selectedMonth);
            },

            // Weekly image click: open linkUrl in a new tab if set, otherwise zoom the image
            openWeeklyIssue(issue) {
                if (issue.linkUrl) {
                    window.open(issue.linkUrl, '_blank');
                } else if (issue.imageUrl) {
                    this.openZoom(issue.imageUrl);
                }
            },

            // ─── Image error fallbacks ────────────────────────────────────────

            hideOnError(event) {
                event.target.style.display = 'none';
            },

            // Weekly image failed to load → "Image unavailable" placeholder
            imageUnavailable(event) {
                event.target.parentElement.innerHTML = '<div class="w-full flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 text-slate-400 lmi-publication-aspect-3-4"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><span class="text-[0.65rem]">Image unavailable</span></div>';
            },

            // ─── Lightbox (zoom + drag-to-pan) ────────────────────────────────

            openZoom(url) {
                this.zoomImage = url;
                this.imgScale = 0.3;
            },

            closeZoom() {
                this.zoomImage = null;
                this.imgScale = 0.3;
                this.panX = 0;
                this.panY = 0;
            },

            resetZoom() {
                this.imgScale = 0.3;
                this.panX = 0;
                this.panY = 0;
            },

            zoomOut() {
                this.imgScale = Math.max(0.3, this.imgScale - 0.25);
            },

            zoomIn() {
                this.imgScale = Math.min(4, this.imgScale + 0.25);
            },

            zoomPercent() {
                return Math.round(this.imgScale * 100) + '%';
            },

            // Lock page scroll while the lightbox is open (x-effect)
            syncBodyScroll() {
                document.body.style.overflow = this.zoomImage !== null ? 'hidden' : '';
            },

            // Pan limits so the image can't escape the viewport
            panLimits() {
                const vw = this.$refs.viewport.clientWidth, vh = this.$refs.viewport.clientHeight;
                const iw = this.$refs.img.naturalWidth * this.imgScale, ih = this.$refs.img.naturalHeight * this.imgScale;
                return { maxX: Math.max(0, (iw - vw) / 2), maxY: Math.max(0, (ih - vh) / 2) };
            },

            panTo(x, y) {
                const { maxX, maxY } = this.panLimits();
                this.panX = Math.min(maxX, Math.max(-maxX, x));
                this.panY = Math.min(maxY, Math.max(-maxY, y));
            },

            onWheel(event) {
                this.imgScale = Math.min(4, Math.max(0.3, this.imgScale + (event.deltaY < 0 ? 0.15 : -0.15)));
                if (this.imgScale <= 0.3) {
                    this.panX = 0;
                    this.panY = 0;
                } else {
                    this.panTo(this.panX, this.panY);
                }
            },

            startDrag(event) {
                this.isDragging = true;
                this.dragStartX = event.clientX - this.panX;
                this.dragStartY = event.clientY - this.panY;
            },

            onDrag(event) {
                if (this.isDragging) {
                    this.panTo(event.clientX - this.dragStartX, event.clientY - this.dragStartY);
                }
            },

            startTouch(event) {
                if (event.touches.length === 1) {
                    this.isDragging = true;
                    this.dragStartX = event.touches[0].clientX - this.panX;
                    this.dragStartY = event.touches[0].clientY - this.panY;
                }
            },

            onTouchMove(event) {
                if (this.isDragging && event.touches.length === 1) {
                    this.panTo(event.touches[0].clientX - this.dragStartX, event.touches[0].clientY - this.dragStartY);
                }
            },

            // Pan / zoom transform of the lightbox image (object form → allowed by the CSP)
            zoomImageStyle() {
                return {
                    transform: 'translate(calc(-50% + ' + this.panX + 'px), calc(-50% + ' + this.panY + 'px)) scale(' + this.imgScale + ')',
                    transition: this.isDragging ? 'none' : 'transform 0.2s ease',
                };
            },

            // ─── Helpers ──────────────────────────────────────────────────────

            // Returns all years that have data for a given group (sorted descending)
            getYearsForGroup(groupId) {
                const fromIssues = this.areaIssues.filter(i => i.groupId === groupId).map(i => i.year);
                const fromWeekly = this.areaWeeklyIssues.filter(i => i.groupId === groupId).map(i => i.year);
                return [...new Set([...fromIssues, ...fromWeekly])].sort((a, b) => String(b).localeCompare(String(a)));
            },

            // Get the currently active year for a group (defaults to most recent)
            getGroupYear(groupId) {
                if (this.groupYears[groupId] !== undefined) return this.groupYears[groupId];
                const years = this.getYearsForGroup(groupId);
                return years.length > 0 ? years[0] : '';
            },

            // Set active year for a specific group
            setGroupYear(groupId, year) {
                this.groupYears[groupId] = year;
                this.groupYears = { ...this.groupYears };
                this.selectedMonth = '';
            },

            // Toggle accordion open/close, initialise group year on first open
            toggleGroup(groupId) {
                this.activeGroups = { ...this.activeGroups, [groupId]: !this.activeGroups[groupId] };
                if (this.activeGroups[groupId] && this.groupYears[groupId] === undefined) {
                    const years = this.getYearsForGroup(groupId);
                    if (years.length > 0) this.setGroupYear(groupId, years[0]);
                }
            },

            getIssues(year, groupId) {
                return this.areaIssues.filter(i => i.year === year && i.groupId === groupId);
            },

            getMonthByYear(year, groupId) {
                const filtered = this.areaWeeklyIssues.filter(i => String(i.year) === String(year) && i.groupId === groupId);
                const monthMap = {};
                filtered.forEach(issue => {
                    if (!monthMap[issue.month]) {
                        monthMap[issue.month] = { month: issue.month, order: issue.monthOrder, issues: [] };
                    }
                    monthMap[issue.month].issues.push(issue);
                });
                return Object.values(monthMap).sort((a, b) => a.order - b.order);
            },

            // Groups weekly issues by month, returns array of { month, issues[] }
            getWeeklyByMonth(year, groupId) {
                const filtered = this.areaWeeklyIssues.filter(i => String(i.year) === String(year) && i.groupId === groupId);
                const monthMap = {};
                filtered.forEach(issue => {
                    if (!monthMap[issue.month]) {
                        monthMap[issue.month] = { month: issue.month, order: issue.monthOrder, issues: [] };
                    }
                    monthMap[issue.month].issues.push(issue);
                });
                return Object.values(monthMap).sort((a, b) => a.order - b.order);
            },

            driveThumbnailUrl(fileId) {
                if (!fileId || fileId.startsWith('REPLACE')) return '';
                return `https://drive.google.com/thumbnail?id=${fileId}&sz=s500`;
            },

            driveViewUrl(fileId) {
                return `https://drive.google.com/file/d/${fileId}/view?usp=sharing`;
            },

            driveDownloadUrl(fileId) {
                return `https://drive.google.com/uc?export=download&id=${fileId}`;
            },

            // Returns the most recent issue for a group (used for card header text)
            getFirstIssue(groupId) {
                const years = this.getYearsForGroup(groupId);
                if (years.length === 0) return null;
                return this.areaIssues.find(i => i.groupId === groupId && i.year === years[0]) || null;
            },

            // Auto-picks the most recent issue's Drive thumbnail for the group banner.
            // For weekly groups, falls back to the most recent week's imageUrl.
            getGroupBannerUrl(groupId, frequency) {
                const years = this.getYearsForGroup(groupId);
                if (years.length === 0) return '';
                const latestYear = years[0];
                if (frequency !== 'Weekly') {
                    const issue = this.areaIssues.find(i => i.groupId === groupId && i.year === latestYear);
                    return issue ? this.driveThumbnailUrl(issue.driveFileId) : '';
                } else {
                    const weeklies = this.weeklyIssues
                        .filter(i => i.groupId === groupId && i.year === latestYear && i.imageUrl)
                        .sort((a, b) => b.monthOrder - a.monthOrder);
                    return weeklies.length > 0 ? weeklies[0].imageUrl : '';
                }
            },
        };
    });
});

startAlpine();
