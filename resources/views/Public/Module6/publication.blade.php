<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logoIcon/dole_logo.png') }}">
    @vite('resources/css/app.css')
    @vite('resources/js/public/publication.js')
    <style nonce="{{ \App\Support\Csp::nonce() }}">
        .lmi-publication-hero-title { font-size: clamp(1.4rem, 3.5vw, 2.75rem) !important; }
        .lmi-publication-hero-subtitle { font-size: clamp(0.7rem, 1.4vw, 0.95rem) !important; }
        .lmi-publication-lightbox { z-index: 9999 !important; }
        .lmi-publication-lightbox-controls { z-index: 10000 !important; }
        .lmi-publication-zoom-viewport { width: 90vw !important; height: 85vh !important; overflow: hidden !important; display: flex !important; align-items: center !important; justify-content: center !important; position: relative !important; }
        .lmi-publication-zoom-img { position: absolute !important; top: 50% !important; left: 50% !important; transform-origin: center !important; width: auto !important; height: auto !important; max-width: none !important; max-height: none !important; pointer-events: none !important; }
        .lmi-publication-card-h-250 { height: 250px !important; }
        .lmi-publication-card-h-340 { height: 340px !important; }
        .lmi-publication-panel-title { font-size: clamp(1.1rem, 2.2vw, 1.6rem) !important; }
        .lmi-publication-issue-title { font-size: clamp(1.6rem, 3.2vw, 2.6rem) !important; letter-spacing: 0.15em !important; text-shadow: 0 2px 16px rgba(0,0,0,0.5) !important; }
        .lmi-publication-weekly-subtitle { font-size: clamp(0.6rem, 1vw, 1rem) !important; }
        .lmi-publication-weekly-desc { font-size: clamp(0.75rem, 1.2vw, 0.95rem) !important; }
        .lmi-publication-bg-jlmf { background: linear-gradient(120deg, #1a3a7a 0%, #1d4fa3 40%, #1a3a80 100%) !important; }
        .lmi-publication-bg-lmp { background: linear-gradient(120deg, #6b1528 0%, #8b1e35 40%, #6b1528 100%) !important; }
        .lmi-publication-bg-lmu { background: linear-gradient(120deg, #6b5035 0%, #8b6d4c 40%, #6b5035 100%) !important; }
        .lmi-publication-fade-b-jlmf { background: linear-gradient(to bottom, transparent 55%, #1a3a7a 100%) !important; }
        .lmi-publication-fade-r-jlmf { background: linear-gradient(to right, transparent 55%, #1a2035 100%) !important; }
        .lmi-publication-fade-b-lmp { background: linear-gradient(to bottom, transparent 55%, #6b1528 100%) !important; }
        .lmi-publication-fade-r-lmp { background: linear-gradient(to right, transparent 55%, #6b1528 100%) !important; }
        .lmi-publication-fade-b-lmu { background: linear-gradient(to bottom, transparent 55%, #6b5035 100%) !important; }
        .lmi-publication-fade-r-lmu { background: linear-gradient(to right, transparent 55%, #6b5035 100%) !important; }
        .lmi-publication-overflow-hidden { overflow: hidden !important; }
        .lmi-publication-weekly-img { aspect-ratio: 3/4 !important; display: block !important; background: #f1f5f9 !important; }
        .lmi-publication-aspect-3-4 { aspect-ratio: 3/4 !important; }
    </style>
    <title>LMI Publication</title>
</head>
<body class="bg-slate-100 min-h-screen">
@include('partials.navbar')

{{-- ── Hero Banner ── --}}
<div class="relative w-full h-[500px] md:h-[700px] lg:h-[900px] overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset('images/lmipublication.JPG') }}"
             alt="RDC XI Communicator Banner"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 via-slate-900/40 to-slate-100 dark:to-slate-900"></div>
    </div>
    <div class="relative z-10 h-full flex flex-col items-center justify-center px-4 text-center gap-1.5">
        <h2 class="text-white font-black tracking-tight leading-none drop-shadow-[0_2px_16px_rgba(0,0,0,1)] lmi-publication-hero-title">
            LMI Publication
        </h2>
        <p class="text-slate-200 font-medium drop-shadow-[0_1px_8px_rgba(0,0,0,1)] lmi-publication-hero-subtitle">
            The Official Newsletter of DOLE Region XI
        </p>
    </div>
    {{-- Scroll down arrow --}}
    <div class="absolute bottom-6 sm:bottom-16 md:bottom-24 lg:bottom-32 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <a href="#publication-content"
           class="flex flex-col items-center cursor-pointer group">
            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white group-hover:text-blue-300 transition-colors"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
            <p class="text-white text-xs sm:text-sm mt-1 sm:mt-2 font-medium group-hover:text-blue-300 transition-colors">
                Scroll to explore
            </p>
        </a>
    </div>
</div>

{{-- ── Main Content ── --}}
<div id="publication-content" class="max-w-9xl mx-auto px-3 sm:px-6 py-6" x-data="communicatorSection">

{{-- ── Lightbox Modal —  --}}
<template x-teleport="body">
<div
     x-show="zoomImage !== null"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click.self="closeZoom()"
    @keydown.escape.window="closeZoom()"
    x-effect="syncBodyScroll()"
    x-cloak
    class="fixed inset-0 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 lmi-publication-lightbox">

    {{-- Close button --}}
    <button @click="closeZoom()"
            class="absolute top-4 right-4 text-white bg-white/10 hover:bg-white/25 rounded-full w-9 h-9 flex items-center justify-center transition-colors lmi-publication-lightbox-controls">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    {{-- Zoom controls --}}
    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex items-center gap-2 bg-black/50 backdrop-blur-sm rounded-full px-3 py-1.5 lmi-publication-lightbox-controls">
        <button @click="zoomOut()"
                class="text-white w-7 h-7 flex items-center justify-center hover:text-blue-300 transition-colors text-lg font-bold">−</button>
        <span class="text-white text-xs font-semibold w-10 text-center" x-text="zoomPercent()"></span>
        <button @click="zoomIn()"
                class="text-white w-7 h-7 flex items-center justify-center hover:text-blue-300 transition-colors text-lg font-bold">+</button>
        <span class="text-white/40 text-xs mx-1">|</span>
        <button @click="resetZoom()"
                class="text-white text-xs hover:text-blue-300 transition-colors font-medium">Reset</button>
    </div>

    {{-- Drag-to-pan viewport — clamped pan so image can't escape the viewport --}}
<div x-ref="viewport"
     @click.stop
     @wheel.prevent="onWheel($event)"
     @mousedown.prevent="startDrag($event)"
     @mousemove.prevent="onDrag($event)"
     @mouseup="isDragging = false"
     @mouseleave="isDragging = false"
     @touchstart.prevent="startTouch($event)"
     @touchmove.prevent="onTouchMove($event)"
     @touchend="isDragging = false"
     :style="{ cursor: isDragging ? 'grabbing' : 'grab' }"
     class="lmi-publication-zoom-viewport">
    <img x-ref="img"
         :src="zoomImage"
         :style="zoomImageStyle()"
         class="rounded-xl shadow-2xl select-none lmi-publication-zoom-img"
         draggable="false">
</div>
</div>
</template>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200/60 dark:border-slate-700/60 overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 px-5 sm:px-6 py-4 flex items-center gap-3">
            <div class="w-10 h-10 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0 ring-1 ring-white/20">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 12h6m-4 4h2"/>
                </svg>
            </div>
            <div>
                <h3 class="text-white font-bold text-[0.95rem] leading-snug"
                    x-text="'LMI Publications — ' + (annualArea === 'Regional' ? 'Davao Region XI' : annualArea)">LMI Publications — Davao Region XI</h3>
                <p class="text-slate-400 text-xs mt-0.5 leading-snug">Browse annual and weekly releases</p>
            </div>
        </div>

       

        {{-- ── Publication Groups ── --}}
        <div class="px-5 sm:px-6 pb-6 pt-4 flex flex-col gap-4">

            
            <div class="flex flex-col gap-0">

                {{-- ── Area selector (annual): REGIONAL | PROVINCES | NATIONAL ── --}}
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <div class="inline-flex bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-300 dark:border-slate-600 p-1" role="radiogroup" aria-label="Publication coverage">
                    <button type="button" role="radio" :aria-checked="(annualMode === 'national').toString()" @click="annualMode = 'national'"
                                    class="px-4 py-2 rounded-md text-xs font-bold tracking-widest uppercase transition focus-visible:ring-2 focus-visible:ring-[#023E8A]/40 focus:outline-none"
                                    :class="annualMode === 'national' ? 'bg-slate-900 text-white shadow dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700'">National</button>
                    <button type="button" role="radio" :aria-checked="(annualMode === 'regional').toString()" @click="annualMode = 'regional'"
                                    class="px-4 py-2 rounded-md text-xs font-bold tracking-widest uppercase transition focus-visible:ring-2 focus-visible:ring-[#023E8A]/40 focus:outline-none"
                                    :class="annualMode === 'regional' ? 'bg-slate-900 text-white shadow dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700'">Regional</button>
                    <button type="button" role="radio" :aria-checked="(annualMode === 'provinces').toString()" @click="annualMode = 'provinces'"
                                    class="px-4 py-2 rounded-md text-xs font-bold tracking-widest uppercase transition focus-visible:ring-2 focus-visible:ring-[#023E8A]/40 focus:outline-none"
                                    :class="annualMode === 'provinces' ? 'bg-slate-900 text-white shadow dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700'">Provincial</button>
                    </div>
                    <select x-show="annualMode === 'provinces'" x-cloak x-model="province" aria-label="Province"
                        class="text-[0.8rem] font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg px-4 py-2.5 shadow-sm cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#023E8A]/30">
                        <option value="Davao City">Davao City</option>
                        <option value="Davao de Oro">Davao de Oro</option>
                        <option value="Davao del Norte">Davao del Norte</option>
                        <option value="Davao del Sur">Davao del Sur</option>
                        <option value="Davao Occidental">Davao Occidental</option>
                        <option value="Davao Oriental">Davao Oriental</option>
                    </select>
                </div>

                {{-- ── Tab Cards Row ── --}}
                {{-- Cards are fixed-height wrappers; overflow-hidden is only on the inner image area, NOT the card itself so the chevron bar below never clips --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-10 items-start">

                    {{-- ── TAB 1: Jobs & Labor Market Forecast ── --}}
                    <div class="rounded-xl shadow-md cursor-pointer group select-none transition-all duration-200"
                         x-show="annualMode !== 'provinces'"
                         :class="activeTab === 'jlmf' ? 'ring-2 ring-blue-500 shadow-xl' : 'ring-1 ring-white/10 hover:shadow-xl hover:ring-blue-300/40'"
                         @click="toggleTab('jlmf')">
                        {{-- Inner image+text area — overflow-hidden only here --}}
                        <div class="relative flex overflow-hidden rounded-t-xl bg-slate-800 lmi-publication-card-h-250">
                            <div class="w-1/3 flex-shrink-0 relative overflow-hidden">
                                <template x-if="getGroupBannerUrl('jlmf', 'Annual')">
                                    <div class="relative w-full h-full">
                                        <img :src="getGroupBannerUrl('jlmf', 'Annual')" class="absolute inset-0 w-full h-full object-cover scale-110 blur-[1px] opacity-80">
                                        <img :src="getGroupBannerUrl('jlmf', 'Annual')" alt="Jobs and Labor Market Forecast" class="absolute inset-0 w-full h-full object-contain p-2">
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 flex flex-col justify-center px-5 py-4 transition-colors duration-200"
                                 :class="activeTab === 'jlmf' ? 'bg-blue-900' : 'bg-blue-900 group-hover:bg-blue-800'">
                                 {{-- TOP divider --}}
                                <div class="flex items-center gap-3 w-full max-w-m">
                                    
                                    <div class="flex-1 border-t border-white/25"></div>
                                    
                                </div>
                                <h2 class="text-white text-[25px] font-bold text-center tracking-widest leading-snug drop-shadow mb-2" x-text="getFirstIssue('jlmf') ? getFirstIssue('jlmf').label.toUpperCase() : '{{ strtoupper($groupData['jlmf']['title'] ?? 'JOBS AND LABOR MARKET FORECAST') }}'"></h2>
                                <h3 class="text-slate-100 text-center text-[0.65rem] tracking-widest font-semibold" x-text="getFirstIssue('jlmf') ? getFirstIssue('jlmf').subtitle.toUpperCase() : '{{ strtoupper($groupData['jlmf']['badge'] ?? 'ANNUAL') }}'"></h3>
                                <p class="pt-5 text-slate-100 text-center text-[0.55rem] tracking-widest line-clamp-3" x-text="getFirstIssue('jlmf') ? '&quot;' + getFirstIssue('jlmf').description + '&quot;' : '{{ addslashes($groupData['jlmf']['description'] ?? '') }}'"></p>
                                {{-- Bottom divider --}}
                                <div class="flex items-center mt-1 gap-3 w-full max-w-m">
                                    
                                    <div class="flex-1 border-t border-white/25"></div>
                                    
                                </div>
                            </div>
                        </div>
                        {{-- Chevron footer — always visible, rotates when active --}}
                        <div class="flex items-center justify-center gap-1.5 py-2 rounded-b-xl transition-colors duration-200"
                             :class="activeTab === 'jlmf' ? 'bg-blue-950' : 'bg-blue-950 group-hover:bg-blue-900'">
                            <span class="text-[0.6rem] font-bold tracking-widest uppercase transition-colors duration-200"
                                  :class="activeTab === 'jlmf' ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'"
                                  x-text="activeTab === 'jlmf' ? 'Close' : 'CLICK TO EXPLORE'"></span>
                            <svg class="w-3.5 h-3.5 transition-all duration-300"
                                 :class="activeTab === 'jlmf' ? 'rotate-180 text-white' : 'text-slate-400 group-hover:text-slate-200'"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    {{-- ── TAB 2: Jobs and Labor Market Profile ── --}}
                    <div class="rounded-xl shadow-md cursor-pointer group select-none transition-all duration-200"
                         x-show="annualMode !== 'provinces'"
                         :class="activeTab === 'lmp' ? 'ring-2 ring-blue-400 shadow-xl' : 'ring-1 ring-white/10 hover:shadow-xl hover:ring-blue-300/40'"
                         @click="toggleTab('lmp')">
                        <div class="relative flex overflow-hidden rounded-t-xl bg-slate-800 lmi-publication-card-h-250">
                            <div class="w-1/3 flex-shrink-0 relative overflow-hidden">
                                <template x-if="getGroupBannerUrl('lmp', 'Annual')">
                                    <div class="relative w-full h-full">
                                        <img :src="getGroupBannerUrl('lmp', 'Annual')" class="absolute inset-0 w-full h-full object-cover scale-110 blur-[1px] opacity-80">
                                        <img :src="getGroupBannerUrl('lmp', 'Annual')" alt="Jobs and Labor Market Profile" class="absolute inset-0 w-full h-full object-contain p-2">
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 flex flex-col justify-center px-5 py-4 transition-colors duration-200"
                                 :class="activeTab === 'lmp' ? 'bg-red-900' : 'bg-red-900 group-hover:bg-red-800'">
                                 <div class="flex items-center gap-3 w-full max-w-m">
                                    {{-- Top divider --}}
                                    
                                    <div class="flex-1 border-t border-white/25"></div>
                                    
                                </div>
                                <h2 class="text-white text-[25px] font-bold text-center tracking-widest leading-snug drop-shadow mb-2" x-text="getFirstIssue('lmp') ? getFirstIssue('lmp').label.toUpperCase() : '{{ strtoupper($groupData['lmp']['title'] ?? 'LABOR MARKET PROFILE') }}'"></h2>
                                <h3 class="text-slate-100 text-center text-[0.65rem] tracking-widest font-semibold" x-text="getFirstIssue('lmp') ? getFirstIssue('lmp').subtitle.toUpperCase() : '{{ strtoupper($groupData['lmp']['badge'] ?? 'ANNUAL') }}'"></h3>
                                <p class="pt-5 text-slate-100 text-center text-[0.55rem] tracking-widest line-clamp-3" x-text="getFirstIssue('lmp') ? '&quot;' + getFirstIssue('lmp').description + '&quot;' : '{{ addslashes($groupData['lmp']['description'] ?? '') }}'"></p>
                                <div class="flex items-center mt-1 gap-3 w-full max-w-m">
                                    {{-- Bottom divider --}}
                                    
                                    <div class="flex-1 border-t border-white/25"></div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-center gap-1.5 py-2 rounded-b-xl transition-colors duration-200"
                             :class="activeTab === 'lmp' ? 'bg-red-950' : 'bg-red-950 group-hover:bg-red-900'">
                            <span class="text-[0.6rem] font-bold tracking-widest uppercase transition-colors duration-200"
                                  :class="activeTab === 'lmp' ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'"
                                  x-text="activeTab === 'lmp' ? 'Close' : 'CLICK TO EXPLORE'"></span>
                            <svg class="w-3.5 h-3.5 transition-all duration-300"
                                 :class="activeTab === 'lmp' ? 'rotate-180 text-white' : 'text-slate-400 group-hover:text-slate-200'"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    {{-- ── TAB 3: Labor Market Updates ── --}}
                    <div class="rounded-xl shadow-md cursor-pointer group select-none transition-all duration-200"
                         :class="(activeTab === 'lmu' ? 'ring-2 ring-blue-400 shadow-xl' : 'ring-1 ring-white/10 hover:shadow-xl hover:ring-blue-300/40') + (annualMode === 'provinces' ? ' sm:col-span-3' : '')"
                         @click="toggleTab('lmu')">
                        <div class="relative flex overflow-hidden rounded-t-xl bg-slate-800 lmi-publication-card-h-250">
                            <div class="w-1/3 flex-shrink-0 relative overflow-hidden">
                                <template x-if="getGroupBannerUrl('lmu', 'Annual')">
                                    <div class="relative w-full h-full">
                                        <img :src="getGroupBannerUrl('lmu', 'Annual')" class="absolute inset-0 w-full h-full object-cover scale-110 blur-[1px] opacity-80">
                                        <img :src="getGroupBannerUrl('lmu', 'Annual')" alt="Labor Market Updates" class="absolute inset-0 w-full h-full object-contain p-2">
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 flex flex-col justify-center px-5 py-4 transition-colors duration-200"
                                 :class="activeTab === 'lmu' ? 'bg-[#8B6B5A]' : 'bg-[#8B6B5A] group-hover:bg-[#A67C6A]'">
                                 <div class="flex items-center gap-3 w-full max-w-m">
                                    {{-- Top divider --}}
                                    
                                    <div class="flex-1 border-t border-white/25"></div>
                                    
                                </div>
                                <h2 class="text-white text-[25px] font-bold text-center tracking-widest leading-snug drop-shadow mb-2" x-text="getFirstIssue('lmu') ? getFirstIssue('lmu').label.toUpperCase() : '{{ strtoupper($groupData['lmu']['title'] ?? 'LABOR MARKET UPDATE') }}'"></h2>
                                <h3 class="text-slate-100 text-center text-[0.65rem] tracking-widest font-semibold" x-text="getFirstIssue('lmu') ? getFirstIssue('lmu').subtitle.toUpperCase() : '{{ strtoupper($groupData['lmu']['badge'] ?? 'ANNUAL') }}'"></h3>
                                <p class="pt-5 text-slate-100 text-center text-[0.55rem] tracking-widest line-clamp-3" x-text="getFirstIssue('lmu') ? '&quot;' + getFirstIssue('lmu').description + '&quot;' : '{{ addslashes($groupData['lmu']['description'] ?? '') }}'"></p>
                                <div class="flex items-center mt-1 gap-3 w-full max-w-m">
                                    {{-- Bottom divider --}}
                                    
                                    <div class="flex-1 border-t border-white/25"></div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-center gap-1.5 py-2 rounded-b-xl transition-colors duration-200"
                             :class="activeTab === 'lmu' ? 'bg-[#6F4E37]' : 'bg-[#6F4E37] group-hover:bg-[#8B6B5A]'">
                            <span class="text-[0.6rem] font-bold tracking-widest uppercase transition-colors duration-200"
                                  :class="activeTab === 'lmu' ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'"
                                  x-text="activeTab === 'lmu' ? 'Close' : 'CLICK TO EXPLORE'"></span>
                            <svg class="w-3.5 h-3.5 transition-all duration-300"
                                 :class="activeTab === 'lmu' ? 'rotate-180 text-white' : 'text-slate-400 group-hover:text-slate-200'"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                </div>{{-- /tab cards row --}}

                {{-- ── Shared Panel — shows content for whichever tab is active ── --}}
                <div id="annual-panel"
                     x-show="activeTab !== null"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="w-full mt-3 rounded-xl overflow-hidden shadow-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50"
                     x-cloak>

                    {{-- Panel header — title + year switcher --}}
                    <div class="flex items-center justify-between px-5 pt-4 pb-3 gap-4">
                        <div class="flex flex-col gap-1 min-w-0">
                            <span class="inline-flex items-center gap-1.5 text-[0.62rem] font-bold tracking-widest uppercase text-rose-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 flex-shrink-0"></span>
                                <span x-text="archivesLabel(annualArea)">Regional Archives</span>
                            </span>
                            <h2 class="text-slate-800 dark:text-slate-100 font-black tracking-wide leading-tight lmi-publication-panel-title">
                                <span x-show="activeTab === 'jlmf'">JOBS AND LABOR MARKET FORECAST</span>
                                <span x-show="activeTab === 'lmp'">LABOR MARKET PROFILE</span>
                                <span x-show="activeTab === 'lmu'">LABOR MARKET UPDATE</span>
                            </h2>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <span class="text-[0.72rem] font-semibold text-slate-600 dark:text-slate-600  tracking-wider hidden sm:block">ARCHIVE YEAR</span>
                            {{-- Year selects per tab — only the active one is shown --}}
                            <template x-if="activeTab === 'jlmf'">
                                <select @change="setGroupYear('jlmf', $event.target.value)" :value="getGroupYear('jlmf')" @click.stop
                                    class="text-[0.75rem] font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg px-4.5 py-3 shadow-sm cursor-pointer hover:border-[#023E8A] focus:outline-none focus:ring-2 focus:ring-[#023E8A]/30 transition-colors">
                                    <template x-for="year in getYearsForGroup('jlmf')" :key="year">
                                        <option :value="year" :selected="getGroupYear('jlmf') === year" x-text="year + ' Series'"></option>
                                    </template>
                                </select>
                            </template>
                            <template x-if="activeTab === 'lmp'">
                                <select @change="setGroupYear('lmp', $event.target.value)" :value="getGroupYear('lmp')" @click.stop
                                    class="text-[0.75rem] font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg px-4.5 py-3 shadow-sm cursor-pointer hover:border-[#023E8A] focus:outline-none focus:ring-2 focus:ring-[#023E8A]/30 transition-colors">
                                    <template x-for="year in getYearsForGroup('lmp')" :key="year">
                                        <option :value="year" :selected="getGroupYear('lmp') === year" x-text="year + ' Series'"></option>
                                    </template>
                                </select>
                            </template>
                            <template x-if="activeTab === 'lmu'">
                                <select @change="setGroupYear('lmu', $event.target.value)" :value="getGroupYear('lmu')" @click.stop
                                    class="text-[0.75rem] font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg px-4.5 py-3 shadow-sm cursor-pointer hover:border-[#023E8A] focus:outline-none focus:ring-2 focus:ring-[#023E8A]/30 transition-colors">
                                    <template x-for="year in getYearsForGroup('lmu')" :key="year">
                                        <option :value="year" :selected="getGroupYear('lmu') === year" x-text="year + ' Series'"></option>
                                    </template>
                                </select>
                            </template>
                        </div>
                    </div>
                    <div class="border-b border-slate-200 dark:border-slate-700 mx-5"></div>

                    {{-- Panel body — JLMF content --}}
                    <template x-if="activeTab === 'jlmf'">
                        <div class="px-5 py-4">
                            <template x-if="getIssues(getGroupYear('jlmf'), 'jlmf').length > 0">
                                <div class="flex flex-col gap-4">
                                    <template x-for="issue in getIssues(getGroupYear('jlmf'), 'jlmf')" :key="issue.id">
                                        <div class="w-full rounded-2xl overflow-hidden shadow-xl flex flex-col sm:flex-row lmi-publication-bg-jlmf">
                                            <div class="relative flex-shrink-0 overflow-hidden h-56 w-full sm:h-auto sm:w-[28%]">
                                                <img :src="driveThumbnailUrl(issue.driveFileId)" :alt="issue.label" class="absolute inset-0 w-full h-full object-cover scale-110 blur-[2px] opacity-80" loading="lazy" x-on:error="hideOnError($event)">
                                                <img :src="driveThumbnailUrl(issue.driveFileId)" :alt="issue.label" class="absolute inset-0 w-full h-full object-contain p-8" loading="lazy" x-on:error="hideOnError($event)">
                                                <div class="absolute inset-0 sm:hidden lmi-publication-fade-b-jlmf"></div>
                                                <div class="absolute inset-0 hidden sm:block lmi-publication-fade-r-jlmf"></div>
                                            </div>
                                            <div class="flex flex-col justify-center items-center flex-1 px-6 sm:px-10 py-8 sm:py-10 gap-5 sm:gap-8 min-w-0 relative text-center">
                                                <div class="flex items-center gap-2 w-full max-w-m mb-1">
                                                    
                                                    <div class="flex-1 border-t border-white/30"></div>
                                                    
                                                </div>
                                                <h2 class="text-white font-black leading-tight lmi-publication-issue-title" x-text="issue.label"></h2>
                                                <p class="text-white text-[1rem] font-bold tracking-[0.3em]" x-text="issue.subtitle"></p>
                                                <p class="text-slate-100 text-[0.95rem] font-semibold leading-relaxed italic max-w-2xl" x-text="issue.description"></p>
                                                <div class="flex items-center justify-center gap-6 flex-wrap pt-2">
                                                    <template x-if="issue.driveFileId">
                                                        <a :href="driveDownloadUrl(issue.driveFileId)" rel="noopener noreferrer" @click.stop class="inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-widest  text-slate-900 bg-white hover:bg-slate-100 px-8 py-4 rounded-lg transition-colors shadow-md">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                            DOWNLOAD
                                                        </a>
                                                    </template>
                                                    <template x-if="issue.driveFileId">
                                                        <a :href="driveViewUrl(issue.driveFileId)" target="_blank" rel="noopener noreferrer" @click.stop class="inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-widest  text-white/80 hover:text-white border border-white/30 hover:border-white/60 px-8 py-4 rounded-lg transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                            READ ONLINE
                                                        </a>
                                                    </template>
                                                </div>
                                                <div class="flex items-center gap-2 w-full max-w-m mt-1">
                                                    
                                                    <div class="flex-1 border-t border-white/30"></div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="getIssues(getGroupYear('jlmf'), 'jlmf').length === 0">
                                <div class="py-10 flex flex-col items-center justify-center gap-2 text-slate-400">
                                    <svg class="w-7 h-7 opacity-40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    <p class="text-sm">No issues available yet.</p>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Panel body — LMP content --}}
                    <template x-if="activeTab === 'lmp'">
                        <div class="px-5 py-4">
                            <template x-if="getIssues(getGroupYear('lmp'), 'lmp').length > 0">
                                <div class="flex flex-col gap-4">
                                    <template x-for="issue in getIssues(getGroupYear('lmp'), 'lmp')" :key="issue.id">
                                        <div class="w-full rounded-2xl overflow-hidden shadow-xl flex flex-col sm:flex-row lmi-publication-bg-lmp">
                                            <div class="relative flex-shrink-0 overflow-hidden h-56 w-full sm:h-auto sm:w-[28%]">
                                                <img :src="driveThumbnailUrl(issue.driveFileId)" :alt="issue.label" class="absolute inset-0 w-full h-full object-cover scale-110 blur-[2px] opacity-80" loading="lazy" x-on:error="hideOnError($event)">
                                                <img :src="driveThumbnailUrl(issue.driveFileId)" :alt="issue.label" class="absolute inset-0 w-full h-full object-contain p-8" loading="lazy" x-on:error="hideOnError($event)">
                                                <div class="absolute inset-0 sm:hidden lmi-publication-fade-b-lmp"></div>
                                                <div class="absolute inset-0 hidden sm:block lmi-publication-fade-r-lmp"></div>
                                            </div>
                                            <div class="flex flex-col justify-center items-center flex-1 px-6 sm:px-10 py-8 sm:py-10 gap-5 sm:gap-8 min-w-0 relative text-center">
                                                <div class="flex items-center gap-2 w-full max-w-m mb-1">
                                                    
                                                    <div class="flex-1 border-t border-white/30"></div>
                                                    
                                                </div>
                                                <h2 class="text-white font-black leading-tight lmi-publication-issue-title" x-text="issue.label"></h2>
                                                <p class="text-white text-[1rem] font-bold tracking-[0.3em]" x-text="issue.subtitle"></p>
                                                <p class="text-slate-100 text-[0.95rem] font-semibold leading-relaxed italic max-w-2xl" x-text="issue.description"></p>
                                                <div class="flex items-center justify-center gap-6 flex-wrap pt-2">
                                                    <template x-if="issue.driveFileId">
                                                        <a :href="driveDownloadUrl(issue.driveFileId)"  rel="noopener noreferrer" @click.stop class="inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-widest  text-slate-900 bg-white hover:bg-slate-100 px-8 py-4 rounded-lg transition-colors shadow-md">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                            DOWNLOAD
                                                        </a>
                                                    </template>
                                                    <template x-if="issue.driveFileId">
                                                        <a :href="driveViewUrl(issue.driveFileId)" target="_blank" rel="noopener noreferrer" @click.stop class="inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-widest  text-white/80 hover:text-white border border-white/30 hover:border-white/60 px-8 py-4 rounded-lg transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                            READ ONLINE
                                                        </a>
                                                    </template>
                                                </div>
                                                <div class="flex items-center gap-2 w-full max-w-m mt-1">
                                                    
                                                    <div class="flex-1 border-t border-white/30"></div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="getIssues(getGroupYear('lmp'), 'lmp').length === 0">
                                <div class="py-10 flex flex-col items-center justify-center gap-2 text-slate-400">
                                    <svg class="w-7 h-7 opacity-40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    <p class="text-sm">No issues available yet.</p>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Panel body — LMU content --}}
                    <template x-if="activeTab === 'lmu'">
                        <div class="px-5 py-4">
                            <template x-if="getIssues(getGroupYear('lmu'), 'lmu').length > 0">
                                <div class="flex flex-col gap-4">
                                    <template x-for="issue in getIssues(getGroupYear('lmu'), 'lmu')" :key="issue.id">
                                        <div class="w-full rounded-2xl overflow-hidden shadow-xl flex flex-col sm:flex-row lmi-publication-bg-lmu">
                                            <div class="relative flex-shrink-0 overflow-hidden h-56 w-full sm:h-auto sm:w-[28%]">
                                                <img :src="driveThumbnailUrl(issue.driveFileId)" :alt="issue.label" class="absolute inset-0 w-full h-full object-cover scale-110 blur-[2px] opacity-80" loading="lazy" x-on:error="hideOnError($event)">
                                                <img :src="driveThumbnailUrl(issue.driveFileId)" :alt="issue.label" class="absolute inset-0 w-full h-full object-contain p-8" loading="lazy" x-on:error="hideOnError($event)">
                                                <div class="absolute inset-0 sm:hidden lmi-publication-fade-b-lmu"></div>
                                                <div class="absolute inset-0 hidden sm:block lmi-publication-fade-r-lmu"></div>
                                            </div>
                                            <div class="flex flex-col justify-center items-center flex-1 px-6 sm:px-10 py-8 sm:py-10 gap-5 sm:gap-8 min-w-0 relative text-center">
                                                <div class="flex items-center gap-2 w-full max-w-m mb-1">
                                                    
                                                    <div class="flex-1 border-t border-white/30"></div>
                                                    
                                                </div>
                                                <h2 class="text-white font-black leading-tight lmi-publication-issue-title" x-text="issue.label"></h2>
                                                <p class="text-white text-[1rem] font-bold tracking-[0.3em]" x-text="issue.subtitle"></p>
                                                <p class="text-slate-100 text-[0.95rem] font-semibold leading-relaxed italic max-w-2xl" x-text="issue.description"></p>
                                                <div class="flex items-center justify-center gap-6 flex-wrap pt-2">
                                                    <template x-if="issue.driveFileId">
                                                        <a :href="driveDownloadUrl(issue.driveFileId)"  rel="noopener noreferrer" @click.stop class="inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-widest  text-slate-900 bg-white hover:bg-slate-100 px-8 py-4 rounded-lg transition-colors shadow-md">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                            DOWNLOAD
                                                        </a>
                                                    </template>
                                                    <template x-if="issue.driveFileId">
                                                        <a :href="driveViewUrl(issue.driveFileId)" target="_blank" rel="noopener noreferrer" @click.stop class="inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-widest  text-white/80 hover:text-white border border-white/30 hover:border-white/60 px-8 py-4 rounded-lg transition-colors">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                            READ ONLINE
                                                        </a>
                                                    </template>
                                                </div>
                                                <div class="flex items-center gap-2 w-full max-w-m mt-1">
                                                    
                                                    <div class="flex-1 border-t border-white/30"></div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="getIssues(getGroupYear('lmu'), 'lmu').length === 0">
                                <div class="py-10 flex flex-col items-center justify-center gap-2 text-slate-400">
                                    <svg class="w-7 h-7 opacity-40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    <p class="text-sm">No issues available yet.</p>
                                </div>
                            </template>
                        </div>
                    </template>

                </div>{{-- /shared panel --}}

            </div>{{-- /annual panel tabs --}}

            

            {{-- ══════════════════════════════════════════════════════════════ --}}
            {{-- ── WEEKLY CARD — only shown when WeeklyCardSetting is published ── --}}
            {{-- ══════════════════════════════════════════════════════════════ --}}
            @if (!empty($weeklyCards))
            <div class="flex flex-col pt-5 gap-0">

                {{-- ── Area selector (weekly): REGIONAL | NATIONAL — only when both are published ── --}}
                <div x-show="hasManyWeeklyCards()" x-cloak class="flex flex-wrap items-center gap-3 mb-4">
                    <div class="inline-flex bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-slate-300 dark:border-slate-600 p-1" role="radiogroup" aria-label="Weekly coverage">
                    <button type="button" role="radio" :aria-checked="(weeklyArea === 'National').toString()" @click="weeklyArea = 'National'"
                                    class="px-4 py-2 rounded-md text-xs font-bold tracking-widest uppercase transition focus-visible:ring-2 focus-visible:ring-[#023E8A]/40 focus:outline-none"
                                    :class="weeklyArea === 'National' ? 'bg-slate-900 text-white shadow dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700'">National</button>
                    <button type="button" role="radio" :aria-checked="(weeklyArea === 'Regional').toString()" @click="weeklyArea = 'Regional'"
                                    class="px-4 py-2 rounded-md text-xs font-bold tracking-widest uppercase transition focus-visible:ring-2 focus-visible:ring-[#023E8A]/40 focus:outline-none"
                                    :class="weeklyArea === 'Regional' ? 'bg-slate-900 text-white shadow dark:bg-white dark:text-slate-900' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700'">Regional</button>
                    </div>
                </div>

                {{-- ── Tab Card: Regional LMI Weekly (PESO Weekly Highlights) ── --}}
                <div class="rounded-xl shadow-md cursor-pointer group select-none transition-all duration-200"
                     :class="activeGroups['peso-highlights'] ? 'ring-2 ring-blue-400 shadow-xl' : 'ring-1 ring-white/10 hover:shadow-xl hover:ring-blue-300/40'"
                     @click="toggleWeekly()">

                    {{-- Inner image+text area — same layout as annual cards --}}
                    <div class="relative flex overflow-hidden rounded-t-xl bg-slate-800 lmi-publication-card-h-340">

                        {{-- Left: static clickable image — driven by WeeklyCardSetting (admin-managed) --}}
                        <div class="w-2/5 flex-shrink-0 relative overflow-hidden group/img">
                            <a :href="weeklyCard.link_url || 'https://philjobnet.gov.ph/'"
                               target="_blank" rel="noopener noreferrer"
                               class="absolute inset-0 block">
                                {{-- Blurred background layer --}}
                                <img :src="weeklyCard.image_url || '{{ asset('images/philjobnet.png') }}'"
                                     alt=""
                                     class="absolute inset-0 w-full h-full object-cover scale-110 blur-[1px] opacity-80">
                                {{-- Sharp foreground image --}}
                                <img :src="weeklyCard.image_url || '{{ asset('images/philjobnet.png') }}'"
                                     :alt="(weeklyCard.title || 'LMI Weekly') + ' — Latest Issue'"
                                     class="absolute inset-0 w-full h-full object-contain p-2 transition-opacity duration-200 group-hover/img:opacity-80">
                                {{-- Hover overlay with link icon --}}
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity duration-200 bg-black/25">
                                    <svg class="w-8 h-8 text-white drop-shadow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </div>
                            </a>
                        </div>

                        {{-- Right: text panel --}}
                        <div class="flex-1 flex flex-col justify-between gap-4 px-5 py-6 transition-colors duration-200"
                             :class="activeGroups['peso-highlights'] ? 'bg-slate-700' : 'bg-slate-900 group-hover:bg-slate-800'">
                            {{-- Top divider --}}
                            <div class="flex items-center gap-3 w-full">
                                
                                <div class="flex-1 border-t border-white/25"></div>
                                
                            </div>
                            <div class="flex flex-col items-center gap-3">
                                <h2 class="text-white font-black text-center tracking-widest leading-tight drop-shadow lmi-publication-issue-title" x-text="weeklyCard.title || (weeklyArea === 'National' ? 'NATIONAL LMI WEEKLY' : 'REGIONAL LMI WEEKLY')"></h2>
                                <h3 class="text-white text-center font-bold tracking-[0.3em] lmi-publication-weekly-subtitle" x-text="weeklyCard.subtitle || 'WEEKLY TRENDS BULLETIN'"></h3>
                                <p class="text-slate-100 text-center font-semibold leading-relaxed italic max-w-2xl pt-2 lmi-publication-weekly-desc" x-show="weeklyCard.description" x-text="'&quot;' + weeklyCard.description + '&quot;'"></p>
                            </div>
                            {{-- Bottom divider --}}
                            <div class="flex items-center gap-3 w-full">
                                
                                <div class="flex-1 border-t border-white/25"></div>
                                
                            </div>
                        </div>
                    </div>

                    {{-- Chevron footer — same as annual cards --}}
                    <div class="flex items-center justify-center gap-1.5 py-2 rounded-b-xl transition-colors duration-200"
                         :class="activeGroups['peso-highlights'] ? 'bg-slate-800' : 'bg-slate-800 group-hover:bg-slate-700'">
                        <span class="text-[0.6rem] font-bold tracking-widest uppercase transition-colors duration-200"
                              :class="activeGroups['peso-highlights'] ? 'text-white' : 'text-slate-400 group-hover:text-slate-200'"
                              x-text="activeGroups['peso-highlights'] ? 'Close' : 'CLICK TO EXPLORE'"></span>
                        <svg class="w-3.5 h-3.5 transition-all duration-300"
                             :class="activeGroups['peso-highlights'] ? 'rotate-180 text-white' : 'text-slate-400 group-hover:text-slate-200'"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                {{-- ── Weekly Panel (expands below the card) ── --}}
                <div id="weekly-panel"
                     x-show="activeGroups['peso-highlights']"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="w-full mt-3 rounded-xl overflow-hidden shadow-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50"
                     x-cloak>

                    {{-- Panel header — title + year switcher --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-5 pt-4 pb-3 gap-3">
                        <div class="flex flex-col gap-1 min-w-0">
                            <span class="inline-flex items-center gap-1.5 text-[0.62rem] font-bold tracking-widest uppercase text-rose-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 flex-shrink-0"></span>
                                <span x-text="archivesLabel(weeklyArea)">Regional Archives</span>
                            </span>
                            <h2 class="text-slate-800 dark:text-slate-100 font-black tracking-wide leading-tight lmi-publication-panel-title"
                                x-text="weeklyArea === 'National' ? 'NATIONAL LMI WEEKLY' : 'REGIONAL LMI WEEKLY'">
                                REGIONAL LMI WEEKLY
                            </h2>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                            <span class="text-[0.72rem] font-semibold text-slate-600 dark:text-slate-600 tracking-wider hidden sm:block">ARCHIVE YEAR</span>
                            <select @change="setGroupYear('peso-highlights', $event.target.value)" :value="getGroupYear('peso-highlights')" @click.stop
                                class="w-full sm:w-auto text-[0.75rem] font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg px-3 py-2 shadow-sm cursor-pointer hover:border-[#023E8A] focus:outline-none focus:ring-2 focus:ring-[#023E8A]/30 transition-colors">
                                <template x-for="year in getYearsForGroup('peso-highlights')" :key="year">
                                    <option :value="year" :selected="getGroupYear('peso-highlights') === year" x-text="year + ' Series'"></option>
                                </template>
                            </select>
                            <select @change="selectedMonth = $event.target.value" :value="selectedMonth" @click.stop
                                class="w-full sm:w-auto text-[0.75rem] font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg px-3 py-2 shadow-sm cursor-pointer hover:border-[#023E8A] focus:outline-none focus:ring-2 focus:ring-[#023E8A]/30 transition-colors">
                                <option value="">All Months</option>
                                <template x-for="group in getMonthByYear(getGroupYear('peso-highlights'), 'peso-highlights')" :key="group.month">
                                    <option :value="group.month" :selected="selectedMonth === group.month" x-text="group.month"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div class="border-b border-slate-200 dark:border-slate-700 mx-5"></div>

                    {{-- Weekly content --}}
                    <div class="px-5 py-4">
                        <div class="flex flex-col gap-5">
                            <template x-for="monthGroup in getFilteredWeeklyByMonth(getGroupYear('peso-highlights'), 'peso-highlights')" :key="monthGroup.month">
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="h-px flex-1 bg-slate-200 dark:bg-slate-700"></div>
                                        <span class="text-[1rem] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider px-4"
                                              x-text="monthGroup.month"></span>
                                        <div class="h-px flex-1 bg-slate-200 dark:bg-slate-700"></div>
                                    </div>
                                    <div class="flex flex-wrap justify-center gap-15">
                                        <template x-for="issue in monthGroup.issues" :key="issue.id">
                                            <div class="group/card w-60 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-slate-300 transition-all duration-300 flex flex-col">
                                                <div class="px-3 py-2 bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-700">
                                                    <p class="text-[0.88rem] font-bold text-slate-700 dark:text-slate-200 leading-snug" x-rich="issue.weekLabel"></p>
                                                    <p class="text-[0.72rem] text-slate-600 mt-0.5" x-text="issue.dateRange"></p>
                                                </div>

                                                {{-- Image — clicks open linkUrl in new tab if set, otherwise fallback to zoom --}}
                                                <div class="block flex-shrink-0 bg-slate-100 dark:bg-slate-700 relative lmi-publication-overflow-hidden"
                                                     :class="(issue.linkUrl || issue.imageUrl) ? 'cursor-pointer' : ''"
                                                     @click="openWeeklyIssue(issue)">
                                                    <template x-if="issue.imageUrl">
                                                        <div class="relative">
                                                            <img :src="issue.imageUrl" :alt="issue.weekLabel"
                                                                class="w-full object-contain transition-opacity duration-300 hover:opacity-80 lmi-publication-weekly-img"
                                                                loading="lazy"
                                                                x-on:error="imageUnavailable($event)">
                                                            {{-- Link icon overlay when linkUrl is set --}}
                                                            <template x-if="issue.linkUrl">
                                                                <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-200 bg-black/30">
                                                                    <svg class="w-8 h-8 text-white drop-shadow" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                                    </svg>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </template>
                                                    <template x-if="!issue.imageUrl">
                                                        <div class="w-full flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 text-slate-400 lmi-publication-aspect-3-4">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                            </svg>
                                                            <span class="text-[0.65rem]">No image yet</span>
                                                        </div>
                                                    </template>
                                                </div>

                                                {{-- Footer button --}}
                                                <div class="px-3 py-2 flex items-center justify-center gap-2 mt-auto border-t border-slate-100 dark:border-slate-700">
                                                    <template x-if="issue.linkUrl">
                                                        <a :href="issue.linkUrl" target="_blank" rel="noopener noreferrer"
                                                           class="inline-flex items-center gap-1.5 text-[0.62rem] font-semibold text-[#023E8A] hover:underline">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                            </svg>
                                                            View Full Issue
                                                        </a>
                                                    </template>
                                                    <template x-if="!issue.linkUrl && issue.imageUrl">
                                                        <button @click="openZoom(issue.imageUrl)"
                                                                class="text-[0.62rem] font-semibold text-[#023E8A] hover:underline">View Image</button>
                                                    </template>
                                                    <template x-if="!issue.linkUrl && !issue.imageUrl">
                                                        <span class="text-[0.62rem] text-slate-400 italic">Coming soon</span>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <template x-if="getWeeklyByMonth(getGroupYear('peso-highlights'), 'peso-highlights').length === 0">
                                <div class="py-10 flex flex-col items-center gap-2 text-slate-400">
                                    <svg class="w-7 h-7 opacity-40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                    <p class="text-sm">No issues available yet.</p>
                                </div>
                            </template>
                        </div>
                    </div>{{-- /weekly content --}}

                </div>{{-- /weekly panel --}}

            </div>{{-- /weekly section --}}
            @endif {{-- /is_published --}}

        </div>{{-- /publication groups --}}

    </div>{{-- /card --}}

</div>{{-- /max-w-7xl --}}

<div class="p-4 bg-slate-50 border-t border-slate-200 text-center">
    <p class="text-xs text-slate-500">Source: Philippine Statistics Authority; Labor Force Survey</p>
</div>

{{-- ─── Blade → JS Data Bridge ─────────────────────────────────────────────── --}}
{{-- All PHP data is serialised here; the Alpine component lives in publication.js --}}
@php
    // ── Annual issues — flatten all groups into one array ──
    $flatIssues = [];
    foreach ($groupData as $groupId => $group) {
        foreach ($group['issues'] as $issue) {
            $flatIssues[] = [
                'id'          => $issue['id'],
                'year'        => $issue['year'],
                'groupId'     => $groupId,
                'area'        => $issue['area'] ?? 'Regional',
                'label'       => $issue['title'],
                'subtitle'    => $issue['subtitle']    ?? '',
                'description' => $issue['description'] ?? '',
                'driveFileId' => $issue['drive_file_id'],
            ];
        }
    }

    // ── Weekly issues — only if the card is published ──
    $weeklyIssuesJs = [];
    if (!empty($weeklyCards)) {
        foreach ($weeklyData['issuesByYear'] as $year => $issues) {
            foreach ($issues as $issue) {
                $weeklyIssuesJs[] = [
                    'id'         => $issue['id'],
                    'year'       => $issue['year'],
                    'groupId'    => 'peso-highlights',
                    'area'       => $issue['area'] ?? 'Regional',
                    'month'      => $issue['month'],
                    'monthOrder' => $issue['monthOrder'],
                    'weekLabel'  => 'Week ' . $issue['weekNumber'],
                    'dateRange'  => $issue['dateRange']  ?? '',
                    'imageUrl'   => $issue['imageUrl']   ?? '',
                    'linkUrl'    => $issue['linkUrl']    ?? '',
                ];
            }
        }
    }

    $publicationData = [
        'issues'       => $flatIssues,
        'weeklyIssues' => $weeklyIssuesJs,
        'weeklyCards'  => (object) ($weeklyCards ?? []),
    ];
@endphp
<script type="application/json" id="publication-data">@json($publicationData)</script>
</body>
</html>
