{{-- filepath: resources/views/chat/playground.blade.php --}}
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $company->name ?? 'DARIV Waterproofing' }} | Official Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }

        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 3px;
        }
    </style>
</head>
@php
    $companyKey = $company?->api_key ?? request('api_key', '');
    $unitName = $company?->name ?? 'DARIV Waterproofing';
@endphp

<body
    class="min-h-screen flex flex-col justify-between bg-[#F8FAFC] text-[#0F172A] antialiased selection:bg-[#D8210B] selection:text-white">

    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-2.5">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#D8210B]/30 bg-[#D8210B]/10 text-sm font-bold text-[#D8210B]">
                    {{ strtoupper(substr($unitName, 0, 1)) }}
                </div>
                <div class="text-sm font-semibold tracking-tight text-slate-900">{{ $unitName }}</div>
            </div>

            <nav class="hidden items-center gap-6 text-xs font-medium text-slate-600 md:flex">
                <a href="#services" class="transition-colors hover:text-[#D8210B]">Services</a>
                <a href="#reviews" class="transition-colors hover:text-[#D8210B]">Reviews</a>
                <a href="#contact" class="transition-colors hover:text-[#D8210B]">Contact</a>
            </nav>

            <a href="#contact"
                class="inline-flex items-center gap-1.5 rounded-lg bg-[#D8210B] px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">
                <span>Book Inspection</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Hero Section -->
        <section class="border-b border-slate-200 bg-[#0F172A] px-5 py-12 text-center text-white sm:py-16">
            <div class="mx-auto max-w-2xl space-y-4">
                <h1 class="text-2xl font-bold tracking-tight leading-tight sm:text-4xl">
                    Long-Lasting Roof Deck &amp; Concrete Waterproofing
                </h1>
                <p class="mx-auto max-w-xl text-xs leading-relaxed text-slate-300 sm:text-sm">
                    Protect your home and commercial building against leaks, rainwater intrusion, and moisture damage
                    with multi-layer membrane systems.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <a href="#contact"
                        class="rounded-lg bg-white px-4 py-2.5 text-xs font-semibold text-slate-900 transition-colors hover:bg-slate-100">
                        Get Instant Free Quote
                    </a>
                    <button type="button" onclick="window.parent.postMessage({ action: 'triggerChat' }, '*')"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#D8210B] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a.75.75 0 0 1-.974-.94 4.09 4.09 0 0 0 .546-2.127C3.308 16.326 2 14.307 2 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                        <span>Chat with AI Assistant</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Trust Metrics -->
        <section class="border-b border-slate-200 bg-white py-5">
            <div class="mx-auto grid max-w-5xl grid-cols-2 gap-4 px-4 text-center sm:grid-cols-4">
                <div class="p-2">
                    <div class="text-lg font-bold text-slate-900 tabular-nums">10+ Years</div>
                    <div class="mt-0.5 text-[11px] font-medium text-slate-600">Industry Experience</div>
                </div>
                <div class="p-2">
                    <div class="text-lg font-bold text-slate-900 tabular-nums">1,200+</div>
                    <div class="mt-0.5 text-[11px] font-medium text-slate-600">Completed Projects</div>
                </div>
                <div class="p-2">
                    <div class="text-lg font-bold text-[#D8210B] tabular-nums">10-Year</div>
                    <div class="mt-0.5 text-[11px] font-medium text-slate-600">Warranty Guarantee</div>
                </div>
                <div class="p-2">
                    <div class="text-lg font-bold text-slate-900 tabular-nums">100%</div>
                    <div class="mt-0.5 text-[11px] font-medium text-slate-600">Inspection Verified</div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="mx-auto max-w-5xl px-4 py-10">
            <div class="mx-auto mb-8 max-w-md text-center">
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Specialized Waterproofing Services</h2>
                <p class="mt-1 text-xs text-slate-600">Engineered systems for residential and commercial structures.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white p-5 transition-colors hover:border-slate-300">
                    <div
                        class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-900">Roof Deck Sealing</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Polyurethane and elastomeric membrane applications designed to withstand heavy rain and solar UV
                        exposure.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 transition-colors hover:border-slate-300">
                    <div
                        class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 2.25c-3.75 4.35-6.75 7.9-6.75 11.25a6.75 6.75 0 0 0 13.5 0c0-3.35-3-6.9-6.75-11.25Z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-900">Bathroom &amp; Wet Areas</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Under-tile cementitious barrier waterproofing for residential restrooms, kitchens, and laundry
                        zones.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 transition-colors hover:border-slate-300">
                    <div
                        class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-900">Basement &amp; Foundation</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Negative and positive side crystalline waterproofing preventing subterranean water seepage and
                        soil pressure leaks.
                    </p>
                </div>
            </div>
        </section>

        <!-- Customer Reviews -->
        <section id="reviews" class="border-y border-slate-200 bg-white px-4 py-10">
            <div class="mx-auto max-w-5xl">
                <div class="mx-auto mb-8 max-w-md text-center">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">What Our Clients Say</h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs leading-relaxed text-slate-700">
                            "DARIV completely resolved our severe roof deck leak that three previous contractors
                            couldn't fix. Fast, clean, and professional team."
                        </p>
                        <div class="mt-3 text-xs font-semibold text-slate-900">&mdash; Engr. Roberto Tan, Cebu City
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-xs leading-relaxed text-slate-700">
                            "Excellent warranty coverage and responsive customer support. The live chat system gave me
                            instant answers and an inspection schedule right away."
                        </p>
                        <div class="mt-3 text-xs font-semibold text-slate-900">&mdash; Maria Santos, Mandaue City</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Booking Form -->
        <section id="contact" class="mx-auto max-w-5xl px-4 py-10">
            <div class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
                <div class="max-w-xl">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">Book a Waterproofing Inspection</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Leave your contact details or use the chat button in the bottom-right corner to speak with our
                        AI assistant directly.
                    </p>

                    <form
                        onsubmit="event.preventDefault(); alert('Inspection inquiry submitted! In production, our team or AI bot follows up immediately.');"
                        class="mt-5 space-y-3">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="booking-name" class="mb-1 block text-xs font-medium text-slate-700">Your
                                    Name</label>
                                <input id="booking-name" type="text" placeholder="Your Name" required
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-[#D8210B] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="booking-phone" class="mb-1 block text-xs font-medium text-slate-700">Mobile
                                    Number</label>
                                <input id="booking-phone" type="tel" placeholder="Mobile Number" required
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-[#D8210B] focus:bg-white focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label for="booking-location" class="mb-1 block text-xs font-medium text-slate-700">Project
                                Location</label>
                            <input id="booking-location" type="text" placeholder="Project Location (e.g. Cebu City)"
                                required
                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-500 focus:border-[#D8210B] focus:bg-white focus:outline-none">
                        </div>
                        <button type="submit"
                            class="w-full cursor-pointer rounded-lg bg-[#D8210B] py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">
                            Schedule Free On-Site Inspection
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white px-4 py-5 text-center text-xs text-slate-600">
        <p>&copy; {{ date('Y') }} {{ $unitName }}. All rights reserved &middot; Powered by Project RED AI.</p>
    </footer>

    <!-- Injected Chat Widget -->

    <script src="/js/chat-widget.js" data-company-key="{{ $companyKey ?: 'pk_live_xHblmq3yjzHzFyfTp9ZJRDXs' }}" async></script>
</body>

</html>