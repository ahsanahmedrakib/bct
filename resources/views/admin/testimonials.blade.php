@extends('admin.layouts.admin')

@section('title', 'Testimonials | Admin Panel')
@section('pageTitle', 'Testimonials')
@section('pageSubtitle', 'Manage the client testimonials shown on the homepage')

@section('content')
    <div data-admin-page class="space-y-6">
        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Testimonials</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-quote-right"></i>
                    </span>
                </div>
                <p id="statTotal" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">With Photo</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-image"></i>
                    </span>
                </div>
                <p id="statPhoto" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Average Rating</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-star"></i>
                    </span>
                </div>
                <p id="statRating" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
        </div>

        {{-- Testimonials list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your Testimonials</h2>
                <div class="flex items-center gap-2">
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Testimonial
                    </button>
                </div>
            </div>

            {{-- Loading state --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading testimonials...</p>
            </div>

            {{-- Empty state --}}
            <div id="emptyState" class="hidden flex-col items-center justify-center py-16">
                <i class="fa-solid fa-quote-right text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No testimonials added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Testimonial
                </button>
            </div>

            {{-- Error state --}}
            <div id="errorState" class="hidden flex-col items-center justify-center py-16">
                <i class="fa-solid fa-triangle-exclamation text-4xl text-red-300"></i>
                <p id="errorMsg" class="mt-3 text-sm text-red-600"></p>
                <button id="retryBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    Try Again
                </button>
            </div>

            {{-- Table --}}
            <div id="tableWrap" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                                <th class="px-5 py-3 font-semibold">Client</th>
                                <th class="px-5 py-3 font-semibold">Testimonial</th>
                                <th class="px-5 py-3 font-semibold">Rating</th>
                                <th class="px-5 py-3 font-semibold">Order</th>
                                <th class="px-5 py-3 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="testimonialsBody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="flex flex-col items-center justify-between gap-3 border-t border-slate-200 px-5 py-4 sm:flex-row" id="paginationWrap">
                    <div class="flex items-center gap-2">
                        <label for="pageSize" class="text-xs font-medium text-slate-500">Show</label>
                        <select id="pageSize"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-brand-blue/40">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <p id="pageInfo" class="text-center text-xs text-slate-500"></p>
                    <div class="flex items-center gap-2">
                        <button id="prevPage" type="button"
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">
                            <i class="fa-solid fa-chevron-left"></i> Prev
                        </button>
                        <span id="pageNumbers" class="flex items-center gap-1"></span>
                        <button id="nextPage" type="button"
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">
                            Next <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    <div id="testimonialModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Testimonial</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Shown in the homepage slider</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="testimonialForm" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="formName" class="mb-1 block text-sm font-semibold text-slate-700">Client Name <span class="text-red-500">*</span></label>
                            <input type="text" id="formName"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="e.g. Sarah Jenkins">
                            <p id="errorName" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                        <div>
                            <label for="formRole" class="mb-1 block text-sm font-semibold text-slate-700">Role / Company</label>
                            <input type="text" id="formRole"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="e.g. Operations Lead">
                            <p id="errorRole" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                    </div>
                    <div>
                        <label for="formQuote" class="mb-1 block text-sm font-semibold text-slate-700">Testimonial <span class="text-red-500">*</span></label>
                        <textarea id="formQuote" rows="4"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="What did the client say?"></textarea>
                        <p id="errorQuote" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formAvatar" class="mb-1 block text-sm font-semibold text-slate-700">Photo</label>
                        <div class="mt-1 flex items-start gap-4">
                            <div
                                class="upload-box relative size-24 shrink-0 overflow-hidden rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 transition-colors hover:border-brand-blue">
                                <input type="file" id="formAvatar" accept="image/png,image/jpeg,image/jpg,image/webp,image/jfif"
                                    class="absolute inset-0 z-20 size-full cursor-pointer opacity-0">
                                <div
                                    class="upload-placeholder pointer-events-none flex size-full flex-col items-center justify-center gap-1 text-slate-400">
                                    <i class="fa-solid fa-plus text-lg"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wide">Upload</span>
                                </div>
                                <div id="avatarPreview" class="upload-preview absolute inset-0 hidden">
                                    <img id="previewImg" src="" alt="Preview" class="size-full object-cover">
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-slate-400">Click the box to add or replace the photo. PNG, JPG, WebP or JFIF.</p>
                                <p id="errorAvatar" class="mt-1 hidden text-xs text-red-500"></p>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="formRating" class="mb-1 block text-sm font-semibold text-slate-700">Rating</label>
                            <select id="formRating"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                                <option value="5">5 stars</option>
                                <option value="4">4 stars</option>
                                <option value="3">3 stars</option>
                                <option value="2">2 stars</option>
                                <option value="1">1 star</option>
                            </select>
                            <p id="errorRating" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                        <div>
                            <label for="formSortOrder" class="mb-1 block text-sm font-semibold text-slate-700">Sort Order</label>
                            <input type="number" id="formSortOrder" min="1"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="e.g. 1">
                            <p id="errorSortOrder" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button" data-close-modal
                        class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" id="formSubmitBtn"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i id="formSpinner" hidden class="fa-solid fa-circle-notch"></i>
                        <span id="formBtnText">Save Testimonial</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (() => {
        const TOKEN_KEY = "bct_admin_token";
        const token = () => localStorage.getItem(TOKEN_KEY);

        const api = window.BctAdminApi || ((path, options = {}) => {
            const headers = options.headers || {};
            headers["Accept"] = "application/json";
            if (token()) headers["Authorization"] = "Bearer " + token();
            return fetch("/api/admin" + path, { ...options, headers })
                .then(async (res) => {
                    const data = await res.json().catch(() => ({}));
                    if (res.status === 401) {
                        window.location.href = "/admin/login";
                        return null;
                    }
                    return { status: res.status, ok: res.ok, ...data };
                });
        });

        const showToast = (message, type = "success") => {
            const container = document.getElementById("toastContainer");
            if (!container) return;
            const colors = type === "error"
                ? "border-red-200 bg-red-50 text-red-700"
                : "border-emerald-200 bg-emerald-50 text-emerald-700";
            const icon = type === "error" ? "fa-circle-exclamation" : "fa-circle-check";
            const el = document.createElement("div");
            el.className = "flex items-center gap-2 rounded-lg border px-4 py-3 text-sm font-medium shadow-lg animate-[nav-slide-in_0.3s_ease-out] " + colors;
            el.innerHTML = `<i class="fa-solid ${icon}"></i><span>${message}</span>`;
            container.appendChild(el);
            setTimeout(() => { el.style.opacity = "0"; el.style.transition = "opacity 0.3s"; setTimeout(() => el.remove(), 300); }, 3200);
        };

        const escapeHtml = (str) => {
            if (str === null || str === undefined) return "";
            return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        };

        const loadingState = document.getElementById("loadingState");
        const emptyState = document.getElementById("emptyState");
        const errorState = document.getElementById("errorState");
        const tableWrap = document.getElementById("tableWrap");
        const testimonialsBody = document.getElementById("testimonialsBody");
        const pageInfo = document.getElementById("pageInfo");
        const pageNumbers = document.getElementById("pageNumbers");
        const prevPage = document.getElementById("prevPage");
        const nextPage = document.getElementById("nextPage");
        const pageSize = document.getElementById("pageSize");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addBtn = document.getElementById("addBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statPhoto = document.getElementById("statPhoto");
        const statRating = document.getElementById("statRating");

        let state = { page: 1, size: 10, data: [] };

        const show = (el) => el.classList.remove("hidden");
        const hide = (el) => el.classList.add("hidden");
        // Flex containers are only flex while visible, so `hidden` and
        // `flex` never sit on the element together.
        const showFlex = (el) => { el.classList.remove("hidden"); el.classList.add("flex"); };
        const hideFlex = (el) => { el.classList.add("hidden"); el.classList.remove("flex"); };

        function setLoading(loading) {
            if (loading) { show(loadingState); hideFlex(emptyState); hideFlex(errorState); hide(tableWrap); return; }
            hide(loadingState);
        }

        function renderRows() {
            show(tableWrap);
            hideFlex(emptyState);
            hideFlex(errorState);
            if (!state.data.length) { hide(tableWrap); showFlex(emptyState); return; }

            testimonialsBody.innerHTML = state.data.map((t) => {
                const stars = Array.from({ length: 5 }, (_, i) =>
                    `<i class="fa-solid fa-star text-[10px] ${i < (t.rating || 0) ? "text-amber-400" : "text-slate-200"}"></i>`
                ).join("");

                const avatar = t.avatar
                    ? `<img src="${escapeHtml(t.avatar)}" alt="${escapeHtml(t.name)}" class="size-9 rounded-full object-cover">`
                    : `<span class="flex size-9 items-center justify-center rounded-full bg-brand-blue/10 text-xs font-bold text-brand-blue">${escapeHtml((t.name || "?").charAt(0).toUpperCase())}</span>`;

                return `
                <tr data-sort-id="${t.id}" class="hover:bg-slate-50">
                    <td class="px-5 py-3">
                        <span class="flex items-center gap-3">
                            ${avatar}
                            <span class="min-w-0">
                                <span class="block truncate font-semibold text-slate-900">${escapeHtml(t.name)}</span>
                                <span class="block truncate text-xs text-slate-500">${escapeHtml(t.role || "")}</span>
                            </span>
                        </span>
                    </td>
                    <td class="max-w-95 px-5 py-3 text-slate-600 line-clamp-2">${escapeHtml(t.quote)}</td>
                    <td class="px-5 py-3"><span class="flex items-center gap-0.5">${stars}</span></td>
                    <td class="px-5 py-3 text-slate-500">#${t.sort_order || "—"}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" data-action="edit" data-id="${t.id}"
                                class="flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-brand-blue/10 hover:text-brand-blue"
                                title="Edit">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </button>
                            <button type="button" data-action="delete" data-id="${t.id}"
                                class="flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600"
                                title="Delete">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
            }).join("");
        }

        function renderPagination(pagination) {
            const { total, per_page, current_page, last_page } = pagination;
            pageInfo.textContent = total === 0 ? "No testimonials" : `Showing ${(current_page - 1) * per_page + 1}–${Math.min(current_page * per_page, total)} of ${total} testimonials`;
            prevPage.disabled = current_page <= 1;
            nextPage.disabled = current_page >= last_page;
            let html = "";
            for (let i = 1; i <= last_page; i++) {
                if (last_page > 7 && i > 2 && i < last_page - 1 && Math.abs(i - current_page) > 1) {
                    if (!html.endsWith("…")) html += '<span class="text-xs text-slate-400">…</span>';
                    continue;
                }
                html += `<button type="button" data-page="${i}"
                    class="h-8 min-w-8 rounded-lg px-2 text-xs font-semibold ${i === current_page ? "bg-brand-blue text-white" : "text-slate-600 hover:bg-slate-100"}">${i}</button>`;
            }
            pageNumbers.innerHTML = html;
        }

        async function load() {
            setLoading(true);
            try {
                const listRes = await api(`/testimonials?page=${state.page}&per_page=${state.size}`);

                if (listRes && listRes.ok) {
                    state.data = listRes.data || [];
                    statTotal.textContent = listRes.pagination.total;
                    statPhoto.textContent = state.data.filter((t) => t.avatar).length;
                    const rated = state.data.filter((t) => t.rating);
                    statRating.textContent = rated.length
                        ? (rated.reduce((n, t) => n + t.rating, 0) / rated.length).toFixed(1)
                        : "—";

                    renderRows();
                    renderPagination(listRes.pagination);
                    setLoading(false);
                } else {
                    throw new Error("Failed");
                }
            } catch (e) {
                setLoading(false);
                showFlex(errorState);
                document.getElementById("errorMsg").textContent = "Could not load testimonials. Please try again.";
            }
        }

        refreshBtn.addEventListener("click", load);
        retryBtn.addEventListener("click", load);
        pageSize.addEventListener("change", () => { state.size = Number(pageSize.value); state.page = 1; load(); });
        prevPage.addEventListener("click", () => { if (state.page > 1) { state.page--; load(); } });
        nextPage.addEventListener("click", () => { state.page++; load(); });
        pageNumbers.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-page]");
            if (!btn) return;
            state.page = Number(btn.dataset.page);
            load();
        });

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("testimonialModal");
        const form = document.getElementById("testimonialForm");
        const formId = document.getElementById("formId");
        const formName = document.getElementById("formName");
        const formRole = document.getElementById("formRole");
        const formQuote = document.getElementById("formQuote");
        const formAvatar = document.getElementById("formAvatar");
        const formRating = document.getElementById("formRating");
        const formSortOrder = document.getElementById("formSortOrder");
        const avatarPreview = document.getElementById("avatarPreview");
        const previewImg = document.getElementById("previewImg");
        const formSubmitBtn = document.getElementById("formSubmitBtn");
        const formBtnText = document.getElementById("formBtnText");
        const formSpinner = document.getElementById("formSpinner");

        const setFormSpinner = (on) => {
            formSpinner.classList.toggle("animate-spin", on);
            if (on) formSpinner.removeAttribute("hidden");
            else formSpinner.setAttribute("hidden", "");
        };

        const openModal = (editMode = false, testimonial = null) => {
            form.reset();
            clearErrors();
            formSubmitBtn.disabled = false;
            setFormSpinner(false);
            hide(avatarPreview);
            formId.value = "";
            formRating.value = "5";
            document.getElementById("modalTitle").textContent = editMode ? "Edit Testimonial" : "Add Testimonial";
            formBtnText.textContent = editMode ? "Update Testimonial" : "Save Testimonial";

            if (editMode && testimonial) {
                formId.value = testimonial.id;
                formName.value = testimonial.name || "";
                formRole.value = testimonial.role || "";
                formQuote.value = testimonial.quote || "";
                formRating.value = String(testimonial.rating || 5);
                formSortOrder.value = testimonial.sort_order || "";
                if (testimonial.avatar) {
                    previewImg.src = testimonial.avatar;
                    show(avatarPreview);
                }
            }

            modal.classList.remove("hidden");
            modal.classList.add("flex");
            document.body.style.overflow = "hidden";
        };

        const closeModalFn = () => {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
            document.body.style.overflow = "";
        };

        addBtn.addEventListener("click", () => openModal(false));
        emptyAddBtn.addEventListener("click", () => openModal(false));
        modal.addEventListener("click", (e) => { if (e.target.closest("[data-close-modal]")) closeModalFn(); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeModalFn(); });

        formAvatar.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => { previewImg.src = ev.target.result; show(avatarPreview); };
                reader.readAsDataURL(file);
            } else {
                hide(avatarPreview);
            }
        });

        function clearErrors() {
            ["errorName", "errorRole", "errorQuote", "errorAvatar", "errorRating", "errorSortOrder"].forEach(id => {
                const el = document.getElementById(id);
                el.textContent = "";
                hide(el);
            });
        }

        function showErrors(errors) {
            const map = { name: "errorName", role: "errorRole", quote: "errorQuote", avatar: "errorAvatar", rating: "errorRating", sort_order: "errorSortOrder" };
            Object.keys(errors).forEach((key) => {
                const el = map[key] && document.getElementById(map[key]);
                if (el) { el.textContent = errors[key][0]; show(el); }
            });
        }

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            clearErrors();
            formSubmitBtn.disabled = true;
            setFormSpinner(true);
            formBtnText.textContent = "Saving...";

            const id = formId.value;
            const fd = new FormData();
            fd.append("name", formName.value.trim());
            fd.append("role", formRole.value.trim());
            fd.append("quote", formQuote.value.trim());
            fd.append("rating", formRating.value);
            if (formAvatar.files[0]) fd.append("avatar", formAvatar.files[0]);
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (id) fd.append("_method", "POST");

            try {
                const url = id ? `/api/admin/testimonials/${id}` : "/api/admin/testimonials";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Testimonial saved.");
                closeModalFn();
                load();
            } catch (err) {
                showToast("Network error. Please try again.", "error");
            } finally {
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Testimonial" : "Save Testimonial";
            }
        });

        // ── Row actions ──────────────────────────────────────────
        testimonialsBody.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/testimonials/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this testimonial permanently?")) return;
                const res = await api(`/testimonials/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Testimonial deleted.");
                    if (state.data.length === 1 && state.page > 1) state.page--;
                    await load();
                }
            }
        });

        // ── Init ────────────────────────────────────────────────
        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(testimonialsBody, {
                resource: "testimonials",
                reload: load,
                getOffset: () => (state.page - 1) * state.size,
            });
        });
        load();
    })();
    </script>
@endsection
