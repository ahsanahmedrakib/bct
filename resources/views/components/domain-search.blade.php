@props([
    'action' => 'https://client.bct.com.bd/domains/register',
    'api' => 'https://client.bct.com.bd/api/client/order/domains/search',
    'title' => 'Find Your Perfect Domain',
    'subtitle' => 'Search availability, compare prices and register in seconds.',
    'tlds' => ['.com', '.net', '.org', '.bd', '.xyz'],
    'tall' => false,
])

@php
    $id = 'domain-search-'.\Illuminate\Support\Str::random(6);
    $sectionPadding = $tall ? 'py-24 md:py-32' : 'py-14 md:py-20';
    $bgHeight = $tall ? 'h-[40rem] sm:h-[48rem] lg:h-[56rem]' : 'h-[28rem] sm:h-[36rem] lg:h-[44rem]';
    $sectionMinHeight = $tall ? 'min-h-[40rem] sm:min-h-[48rem] lg:min-h-[56rem]' : 'min-h-[28rem] sm:min-h-[36rem] lg:min-h-[44rem]';
@endphp

<style>
    #{{ $id }} [data-domain-list] {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .2) transparent;
    }

    #{{ $id }} [data-domain-list]::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    #{{ $id }} [data-domain-list]::-webkit-scrollbar-track,
    #{{ $id }} [data-domain-list]::-webkit-scrollbar-corner {
        background: transparent;
    }

    #{{ $id }} [data-domain-list]::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, .18);
        border-radius: 9999px;
    }

    #{{ $id }} [data-domain-list]::-webkit-scrollbar-thumb:hover {
        background-color: rgba(255, 255, 255, .3);
    }

    #{{ $id }} [data-domain-result] {
        animation: domain-result-in .35s ease-out both;
    }

    @keyframes domain-result-in {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

</style>

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'relative overflow-hidden bg-slate-50 px-4 ' . $sectionPadding . ' sm:px-6 lg:px-8 ' . $sectionMinHeight]) }}>
    {{-- Background image: fixed height so it does not resize when search results expand --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 top-0 overflow-hidden {{ $bgHeight }}">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('images/web/hosting/domain-bg.png') }}');"></div>
        {{-- Readability overlay --}}
        <div class="absolute inset-0 bg-[#100e2e]/15"></div>
        {{-- Fade the image into the section background --}}
        <div class="absolute inset-x-0 bottom-0 h-24 bg-linear-to-b from-transparent to-slate-50"></div>
    </div>

    <div class="relative mx-auto max-w-4xl">
        {{-- Heading --}}
        @if (! $slot->isEmpty())
            <div class="mb-8 text-center">{{ $slot }}</div>
        @else
            <div class="mb-8 text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm ring-1 ring-white/30 backdrop-blur">
                    <i class="fa-solid fa-globe text-[10px]"></i> Domain Search
                </span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-white drop-shadow-sm sm:text-4xl">{{ $title }}</h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-white/85 sm:text-base">{{ $subtitle }}</p>
            </div>
        @endif

        <div class="relative overflow-hidden rounded-3xl bg-[#0b1526] p-6 shadow-2xl ring-1 ring-white/10 md:p-9">
            {{-- Decorative glows --}}
            <div class="pointer-events-none absolute -top-24 -right-16 size-64 rounded-full bg-[#1d65f5]/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 size-64 rounded-full bg-brand-blue/25 blur-3xl"></div>

            <div class="relative">
                <form data-domain-form class="flex flex-col gap-3 sm:flex-row" novalidate>
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input data-domain-input type="text" inputmode="url" autocomplete="off" spellcheck="false"
                            placeholder="Type the domain you want, e.g. yourbusiness.com"
                            aria-label="Domain name"
                            class="h-14 w-full rounded-2xl border border-white/10 bg-white/5 pl-11 pr-4 text-base font-medium text-white placeholder:text-slate-500 focus:border-white/20 focus:bg-white/5 focus:outline-none focus:ring-0">
                    </div>
                    <button data-domain-submit type="submit"
                        class="group flex h-14 items-center justify-center gap-2 rounded-2xl bg-linear-to-r from-[#1d65f5] to-brand-blue px-8 text-sm font-bold text-white shadow-lg shadow-[#1d65f5]/30 transition-all duration-300 hover:from-[#1450c9] hover:to-brand-hover hover:shadow-xl active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70 disabled:active:scale-100">
                        <span data-domain-label>Search Domain</span>
                        <i class="fa-solid fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                    </button>
                </form>

                @if (! empty($tlds))
                    <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
                        <span class="font-semibold uppercase tracking-wider">Popular:</span>
                        @foreach ($tlds as $tld)
                            <button type="button" data-tld="{{ $tld }}"
                                class="rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 font-semibold text-slate-200 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#1d65f5]/60 hover:bg-[#1d65f5]/20 hover:text-white">{{ $tld }}</button>
                        @endforeach
                    </div>
                @endif

                <div data-domain-results class="mt-5 hidden"></div>
            </div>
        </div>

        {{-- Trust badges --}}
        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="flex items-center justify-center gap-2.5 rounded-2xl bg-white/70 px-4 py-3 text-center shadow-sm ring-1 ring-white/60 backdrop-blur">
                <i class="fa-solid fa-shield-halved text-brand-blue"></i>
                <span class="text-xs font-semibold text-slate-700">Free WHOIS privacy</span>
            </div>
            <div class="flex items-center justify-center gap-2.5 rounded-2xl bg-white/70 px-4 py-3 text-center shadow-sm ring-1 ring-white/60 backdrop-blur">
                <i class="fa-solid fa-bolt text-amber-500"></i>
                <span class="text-xs font-semibold text-slate-700">Instant activation</span>
            </div>
            <div class="flex items-center justify-center gap-2.5 rounded-2xl bg-white/70 px-4 py-3 text-center shadow-sm ring-1 ring-white/60 backdrop-blur">
                <i class="fa-solid fa-headset text-emerald-500"></i>
                <span class="text-xs font-semibold text-slate-700">24/7 local support</span>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const root = document.getElementById(@json($id));
            if (!root) return;

            const action = @json($action);
            const api = @json($api);
            const form = root.querySelector('[data-domain-form]');
            const input = root.querySelector('[data-domain-input]');
            const submitBtn = root.querySelector('[data-domain-submit]');
            const submitLabel = root.querySelector('[data-domain-label]');
            const results = root.querySelector('[data-domain-results]');

            let searchToken = 0;

            const registerUrl = (domain) =>
                action + (action.includes('?') ? '&' : '?') + 'q=' + encodeURIComponent(domain);

            const escapeHtml = (value) => {
                if (value === null || value === undefined) return '';
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            const money = (value) => {
                const n = Number(value);
                if (!value || isNaN(n)) return '';
                return '৳' + n.toLocaleString('en-BD', { maximumFractionDigits: 0 });
            };

            const cleanQuery = () =>
                input.value.trim().toLowerCase()
                    .replace(/^https?:\/\//, '')
                    .replace(/\/.*$/, '')
                    .replace(/\s+/g, '');

            const setBusy = (busy) => {
                submitBtn.disabled = busy;
                submitBtn.style.cursor = busy ? 'not-allowed' : '';
                submitLabel.textContent = busy ? 'Searching…' : 'Search Domain';
            };

            // ── Skeletons ──────────────────────────────────────────────
            // Each API call gets its own skeleton so the primary result can
            // paint the moment it arrives while the extension prices are
            // still loading.
            const primarySkeleton = () => `
                <div class="mb-4 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 flex-1 items-center gap-3">
                            <div class="size-10 shrink-0 animate-pulse rounded-xl bg-white/10"></div>
                            <div class="min-w-0 flex-1 space-y-2">
                                <div class="h-3.5 w-2/3 animate-pulse rounded-full bg-white/15"></div>
                                <div class="h-2.5 w-1/3 animate-pulse rounded-full bg-white/10"></div>
                            </div>
                        </div>
                        <div class="h-10 w-full shrink-0 animate-pulse rounded-xl bg-white/10 sm:w-32"></div>
                    </div>
                </div>`;

            const othersSkeleton = () => {
                const card = `
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3">
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="h-3 w-2/3 animate-pulse rounded-full bg-white/15"></div>
                            <div class="h-2 w-1/2 animate-pulse rounded-full bg-white/10"></div>
                        </div>
                        <div class="h-5 w-16 shrink-0 animate-pulse rounded-full bg-white/10"></div>
                    </div>`;
                return `
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">More extensions</p>
                        <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-400"><i class="fa-solid fa-spinner animate-spin"></i> Checking prices…</span>
                    </div>
                    <div class="grid max-h-64 grid-cols-1 gap-2 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-3">
                        ${card.repeat(9)}
                    </div>`;
            };

            const ensureLayout = () => {
                results.classList.remove('hidden');
                results.innerHTML = `
                    <div data-primary-slot>${primarySkeleton()}</div>
                    <div data-others-slot>${othersSkeleton()}</div>`;
                return {
                    primary: results.querySelector('[data-primary-slot]'),
                    others: results.querySelector('[data-others-slot]'),
                };
            };

            // ── Renderers ──────────────────────────────────────────────
            const renderCard = (s) => {
                const domain = escapeHtml(s.domain);
                const price = money(s.register);
                const renew = money(s.renew);
                const badge = s.available
                    ? '<span class="shrink-0 rounded-full bg-emerald-500/15 px-2.5 py-1 text-[10px] font-bold text-emerald-400">Available</span>'
                    : '<span class="shrink-0 rounded-full bg-slate-500/15 px-2.5 py-1 text-[10px] font-bold text-slate-400">Taken</span>';

                const inner = `
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-white">${domain}</span>
                        ${price ? `<span class="block text-[11px] text-slate-400">${s.available ? 'Register' : 'From'} ${price}${renew ? ` &middot; Renew ${renew}` : ''}</span>` : ''}
                    </span>
                    ${badge}`;

                return s.available
                    ? `<a href="${escapeHtml(registerUrl(s.domain))}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-400/40 hover:bg-emerald-400/10">${inner}</a>`
                    : `<div class="flex cursor-not-allowed items-center justify-between gap-3 rounded-2xl border border-white/5 bg-white/[0.03] px-4 py-3 opacity-60">${inner}</div>`;
            };

            const renderPrimaryBlock = (primary, notice) => {
                if (primary && primary.available) {
                    const price = money(primary.register);
                    const renew = money(primary.renew);
                    return `
                        <div data-domain-result class="mb-4 flex flex-col gap-3 rounded-2xl border border-emerald-400/40 bg-linear-to-r from-emerald-400/15 to-emerald-400/5 p-4 shadow-lg shadow-emerald-500/10 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-400"><i class="fa-solid fa-circle-check"></i></span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-white">${escapeHtml(primary.domain)} is available!</p>
                                    <p class="text-[11px] text-slate-300">${price ? `Register ${price}` : ''}${renew ? `${price ? ' &middot; ' : ''}Renew ${renew}` : ''}</p>
                                </div>
                            </div>
                            <a href="${escapeHtml(registerUrl(primary.domain))}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-emerald-500/25 transition-colors hover:bg-emerald-600">
                                Register now <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>`;
                }

                if (primary && !primary.available) {
                    return `
                        <div data-domain-result class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3.5">
                            <i class="fa-solid fa-circle-xmark mt-0.5 text-rose-400"></i>
                            <div>
                                <p class="text-sm font-bold text-white">${escapeHtml(primary.domain)} is already taken.</p>
                                <p class="text-[11px] text-slate-300">Pick one of the available alternatives below.</p>
                            </div>
                        </div>`;
                }

                if (notice) {
                    return `
                        <div data-domain-result class="mb-4 flex items-start gap-3 rounded-2xl border border-amber-400/30 bg-amber-400/10 px-4 py-3.5">
                            <i class="fa-solid fa-circle-info mt-0.5 text-amber-400"></i>
                            <p class="text-sm text-slate-200">${escapeHtml(notice)}</p>
                        </div>`;
                }

                return '';
            };

            const renderAlternatives = (list, query) => {
                // Available extensions first, keeping the API order within
                // each group.
                const sorted = [...list].sort((a, b) => Number(b.available) - Number(a.available));
                const availableCount = sorted.filter((s) => s.available).length;

                if (!sorted.length) {
                    return `
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                            No other extensions found for <span class="font-semibold text-white">${escapeHtml(query)}</span>.
                        </div>`;
                }

                return `
                    <div data-domain-result>
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">More extensions</p>
                            <p class="text-xs text-slate-400"><span class="font-semibold text-emerald-400">${availableCount}</span> available</p>
                        </div>
                        <div data-domain-list class="grid max-h-64 grid-cols-1 gap-2 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-3">${sorted.map(renderCard).join('')}</div>
                    </div>`;
            };

            const renderPrimaryError = (query) => `
                <div class="mb-4 flex items-start gap-3 rounded-2xl border border-amber-400/30 bg-amber-400/10 px-4 py-3.5">
                    <i class="fa-solid fa-triangle-exclamation mt-0.5 text-amber-400"></i>
                    <div>
                        <p class="text-sm text-slate-200">Couldn't check <span class="font-semibold text-white">${escapeHtml(query)}</span> right now.</p>
                        <a target="_blank" rel="noopener noreferrer" class="text-[11px] font-semibold text-sky-400 hover:text-sky-300" href="${escapeHtml(registerUrl(query))}">Continue to registration</a>
                    </div>
                </div>`;

            const renderOthersError = () => `
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                    Couldn't load other extensions. Please try again.
                </div>`;

            const renderGlobalError = (query) => `
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                    Could not check availability right now.
                    <a target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-400 hover:text-sky-300" href="${escapeHtml(registerUrl(query))}">Continue to registration</a>
                </div>`;

            const fetchScope = async (query, scope) => {
                const res = await fetch(`${api}?q=${encodeURIComponent(query)}&scope=${scope}`, {
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error('Request failed');
                return res.json();
            };

            const search = async () => {
                const query = cleanQuery();
                if (!query) {
                    input.focus();
                    return;
                }

                const token = ++searchToken;
                setBusy(true);

                // Show an instant skeleton for both APIs.
                const slots = ensureLayout();

                let primaryDomain = null;
                let othersList = null;
                let primarySettled = false;

                const paintOthers = () => {
                    // The primary result always paints first; the extension
                    // list paints once the primary call has settled.
                    if (token !== searchToken || othersList === null || !primarySettled) return;
                    const filtered = primaryDomain
                        ? othersList.filter((s) => s.domain !== primaryDomain)
                        : othersList;
                    slots.others.innerHTML = renderAlternatives(filtered, query);
                };

                // The two requests run in parallel but render independently:
                // the primary result paints as soon as it resolves, then the
                // extension list paints when its own skeleton finishes.
                const primaryReq = fetchScope(query, 'primary')
                    .then((data) => {
                        if (token !== searchToken) return null;
                        primaryDomain = data && data.primary ? data.primary.domain : null;
                        slots.primary.innerHTML = renderPrimaryBlock(
                            data && data.primary ? data.primary : null,
                            data && data.notice ? data.notice : null,
                        );
                        primarySettled = true;
                        paintOthers();
                        return true;
                    })
                    .catch(() => {
                        if (token !== searchToken) return null;
                        slots.primary.innerHTML = renderPrimaryError(query);
                        primarySettled = true;
                        paintOthers();
                        return null;
                    });

                const othersReq = fetchScope(query, 'others')
                    .then((data) => {
                        if (token !== searchToken) return null;
                        othersList = Array.isArray(data && data.suggestions) ? data.suggestions : [];
                        paintOthers();
                        return true;
                    })
                    .catch(() => {
                        if (token !== searchToken) return null;
                        slots.others.innerHTML = renderOthersError();
                        return null;
                    });

                const [primaryOk, othersOk] = await Promise.all([primaryReq, othersReq]);

                if (token !== searchToken) return;
                setBusy(false);

                if (!primaryOk && !othersOk) {
                    results.innerHTML = renderGlobalError(query);
                }
            };

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                search();
            });

            root.querySelectorAll('[data-tld]').forEach((chip) => {
                chip.addEventListener('click', () => {
                    const base = cleanQuery().replace(/\.[a-z0-9-]+$/, '').replace(/\.$/, '');
                    if (!base) {
                        input.focus();
                        return;
                    }
                    input.value = base + chip.dataset.tld;
                    input.focus();
                });
            });
        })();
    </script>
</section>
