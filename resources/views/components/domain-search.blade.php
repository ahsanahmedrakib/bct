@props([
    'action' => 'https://client.bct.com.bd/domains/register',
    'api' => 'https://client.bct.com.bd/api/client/order/domains/search',
    'title' => 'Find Your Perfect Domain',
    'subtitle' => 'Search availability, compare prices and register in seconds.',
    'tlds' => ['.com', '.net', '.org', '.bd', '.xyz'],
])

@php
    $id = 'domain-search-'.\Illuminate\Support\Str::random(6);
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
</style>

<section id="{{ $id }}" {{ $attributes->merge(['class' => 'relative overflow-hidden bg-linear-to-br from-slate-50 via-sky-50 to-blue-50 px-4 py-10 sm:px-6 md:py-14 lg:px-8']) }}>
    {{-- Textured backdrop --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background-image: radial-gradient(circle at 1px 1px, rgba(21, 124, 193, .14) 1px, transparent 0); background-size: 22px 22px;">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-20 size-72 rounded-full bg-[#1d65f5]/10 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-20 -bottom-24 size-72 rounded-full bg-brand-blue/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-4xl">
        @if (! $slot->isEmpty())
            <div class="mb-8 text-center">{{ $slot }}</div>
        @endif
        <div class="relative overflow-hidden rounded-3xl bg-[#0b1526] p-6 shadow-2xl ring-1 ring-white/10 md:p-8">
            {{-- Decorative glows --}}
            <div class="pointer-events-none absolute -top-24 -right-16 size-64 rounded-full bg-[#1d65f5]/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 size-64 rounded-full bg-brand-blue/25 blur-3xl"></div>

            <div class="relative">
                <div class="flex items-center gap-3">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-[#1d65f5] to-brand-blue text-white shadow-lg">
                        <i class="fa-solid fa-globe"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-bold text-white md:text-xl">{{ $title }}</h2>
                        <p class="text-xs text-slate-400 md:text-sm">{{ $subtitle }}</p>
                    </div>
                </div>

                <form data-domain-form class="mt-5 flex flex-col gap-3 sm:flex-row" novalidate>
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input data-domain-input type="text" inputmode="url" autocomplete="off" spellcheck="false"
                            placeholder="yourbusiness.com"
                            aria-label="Domain name"
                            class="h-14 w-full rounded-2xl border border-white/10 bg-white/5 pl-11 pr-4 text-base font-medium text-white placeholder:text-slate-500 focus:border-[#1d65f5] focus:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#1d65f5]/40">
                    </div>
                    <button data-domain-submit type="submit"
                        class="group flex h-14 items-center justify-center gap-2 rounded-2xl bg-linear-to-r from-[#1d65f5] to-brand-blue px-8 text-sm font-bold text-white shadow-lg shadow-[#1d65f5]/30 transition-all duration-300 hover:from-[#1450c9] hover:to-brand-hover hover:shadow-xl active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-70 disabled:active:scale-100">
                        <span data-domain-label>Search</span>
                        <i class="fa-solid fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                    </button>
                </form>

                @if (! empty($tlds))
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
                        <span class="font-semibold uppercase tracking-wider">Popular:</span>
                        @foreach ($tlds as $tld)
                            <button type="button" data-tld="{{ $tld }}"
                                class="rounded-full border border-white/10 bg-white/5 px-3 py-1 font-semibold text-slate-200 transition-colors hover:border-[#1d65f5]/60 hover:bg-[#1d65f5]/20 hover:text-white">{{ $tld }}</button>
                        @endforeach
                    </div>
                @endif

                <div data-domain-results class="mt-5 hidden"></div>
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

            const renderMessage = (html) => {
                results.innerHTML = `<div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">${html}</div>`;
                results.classList.remove('hidden');
            };

            const renderCard = (s) => {
                const domain = escapeHtml(s.domain);
                const price = money(s.register);
                const renew = money(s.renew);
                const badge = s.available
                    ? '<span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-[10px] font-bold text-emerald-400">Available</span>'
                    : '<span class="rounded-full bg-slate-500/15 px-2.5 py-1 text-[10px] font-bold text-slate-400">Taken</span>';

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
                        <div class="mb-4 flex flex-col gap-3 rounded-2xl border border-emerald-400/40 bg-emerald-400/10 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-400"><i class="fa-solid fa-circle-check"></i></span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-white">${escapeHtml(primary.domain)} is available!</p>
                                    <p class="text-[11px] text-slate-300">${price ? `Register ${price}` : ''}${renew ? `${price ? ' &middot; ' : ''}Renew ${renew}` : ''}</p>
                                </div>
                            </div>
                            <a href="${escapeHtml(registerUrl(primary.domain))}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-emerald-600">
                                Register now <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>`;
                }

                if (primary && !primary.available) {
                    return `
                        <div class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3">
                            <i class="fa-solid fa-circle-xmark mt-0.5 text-rose-400"></i>
                            <div>
                                <p class="text-sm font-bold text-white">${escapeHtml(primary.domain)} is unavailable.</p>
                                <p class="text-[11px] text-slate-300">Try one of the alternatives below.</p>
                            </div>
                        </div>`;
                }

                if (notice) {
                    return `
                        <div class="mb-4 flex items-start gap-3 rounded-2xl border border-amber-400/30 bg-amber-400/10 px-4 py-3">
                            <i class="fa-solid fa-circle-info mt-0.5 text-amber-400"></i>
                            <p class="text-sm text-slate-200">${escapeHtml(notice)}</p>
                        </div>`;
                }

                return '';
            };

            const renderResults = ({ primary, notice, others, query }) => {
                // Available extensions first, keeping the API order within
                // each group.
                const sorted = [...others].sort((a, b) => Number(b.available) - Number(a.available));
                const availableCount = sorted.filter((s) => s.available).length;

                const alternatives = sorted.length
                    ? `<div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alternatives</p>
                            <p class="text-xs text-slate-400"><span class="font-semibold text-emerald-400">${availableCount}</span> available</p>
                        </div>
                        <div data-domain-list class="pt-2 grid max-h-64 grid-cols-1 gap-2 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-3">${sorted.map(renderCard).join('')}</div>`
                    : '';

                const html = renderPrimaryBlock(primary, notice) + alternatives;

                if (!html) {
                    renderMessage(`No results for <span class="font-semibold text-white">${escapeHtml(query)}</span>. <a target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-400 hover:text-sky-300" href="${escapeHtml(registerUrl(query))}">Continue to registration</a>`);
                    return;
                }

                results.innerHTML = html;
                results.classList.remove('hidden');
            };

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

                submitBtn.disabled = true;
                submitBtn.style.cursor = 'not-allowed';
                submitLabel.textContent = 'Searching...';
                renderMessage('Checking availability&hellip;');

                try {
                    // First check the exact domain (primary), then the
                    // suggestions for the other extensions.
                    const primaryData = await fetchScope(query, 'primary').catch(() => null);
                    const othersData = await fetchScope(query, 'others').catch(() => null);

                    if (!primaryData && !othersData) throw new Error('Request failed');

                    const notice = primaryData && primaryData.notice ? primaryData.notice : null;
                    const primary = primaryData && primaryData.primary ? primaryData.primary : null;
                    const others = (othersData && Array.isArray(othersData.suggestions) ? othersData.suggestions : [])
                        .filter((s) => !primary || s.domain !== primary.domain);

                    renderResults({ primary, notice, others, query });
                } catch (err) {
                    renderMessage(`Could not check availability right now. <a target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-400 hover:text-sky-300" href="${escapeHtml(registerUrl(query))}">Continue to registration</a>`);
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.style.cursor = '';
                    submitLabel.textContent = 'Search';
                }
            };

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                search();
            });

            root.querySelectorAll('[data-tld]').forEach((chip) => {
                chip.addEventListener('click', () => {
                    const name = cleanQuery().split('.')[0];
                    if (!name) {
                        input.focus();
                        return;
                    }
                    input.value = name + chip.dataset.tld;
                    input.focus();
                });
            });
        })();
    </script>
</section>
