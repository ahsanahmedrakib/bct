@extends('admin.layouts.admin')

@section('title', 'Services | Admin Panel')
@section('pageTitle', 'Services')
@section('pageSubtitle', 'Manage the services shown on the public services page')

@section('content')
    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Services you add here appear on the public services page. When you have services in the database,
            only yours are shown — the default seed content is hidden.
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Services</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-briefcase"></i>
                    </span>
                </div>
                <p id="statTotal" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">This Page</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-list-ol"></i>
                    </span>
                </div>
                <p id="statShown" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
        </div>

        {{-- Services list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your Services</h2>
                <div class="flex items-center gap-2">
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addServiceBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Service
                    </button>
                </div>
            </div>

            {{-- Loading state --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading services...</p>
            </div>

            {{-- Empty state --}}
            <div id="emptyState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-briefcase text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No services added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Service
                </button>
            </div>

            {{-- Error state --}}
            <div id="errorState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-triangle-exclamation text-4xl text-red-300"></i>
                <p id="errorMsg" class="mt-3 text-sm text-red-600"></p>
                <button id="retryBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    Try Again
                </button>
            </div>

            {{-- Services grid --}}
            <div id="gridWrap" class="hidden p-5">
                <div id="servicesGrid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"></div>

                {{-- Pagination --}}
                <div class="mt-5 flex flex-col items-center justify-between gap-3 border-t border-slate-200 pt-5 sm:flex-row"
                    id="paginationWrap">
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
    <div id="serviceModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Service</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Fill in the details below</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="serviceForm" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div>
                        <label for="formTitle" class="mb-1 block text-xs font-semibold text-slate-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" id="formTitle" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Cloud Consulting">
                        <p id="errorTitle" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formDescription" class="mb-1 block text-xs font-semibold text-slate-700">Description <span class="text-red-500">*</span></label>
                        <textarea id="formDescription" rows="6" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="Write the service description..."></textarea>
                        <p id="errorDescription" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formLink" class="mb-1 block text-xs font-semibold text-slate-700">Link <span class="text-red-500">*</span></label>
                        <input type="text" id="formLink" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="/it-support or https://example.com">
                        <p id="errorLink" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formSortOrder" class="mb-1 block text-xs font-semibold text-slate-700">Sort Order</label>
                        <input type="number" id="formSortOrder" min="1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. 1">
                        <p id="errorSortOrder" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                        <input type="checkbox" id="formShowOnHomepage" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-blue focus:ring-brand-blue">
                        <label for="formShowOnHomepage" class="text-sm font-medium text-slate-700">Show on homepage (Explore Our Services)</label>
                    </div>
                    <div>
                        <label for="formImage" class="mb-1 block text-xs font-semibold text-slate-700">Image <span id="imageRequired" class="text-red-500">*</span></label>
                        <div class="mt-1 flex items-start gap-4">
                            <div
                                class="upload-box relative size-24 shrink-0 overflow-hidden rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 transition-colors hover:border-brand-blue">
                                <input type="file" id="formImage" accept="image/png,image/jpeg,image/jpg,image/webp"
                                    class="absolute inset-0 z-20 size-full cursor-pointer opacity-0">
                                <div
                                    class="upload-placeholder pointer-events-none flex size-full flex-col items-center justify-center gap-1 text-slate-400">
                                    <i class="fa-solid fa-plus text-lg"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wide">Upload</span>
                                </div>
                                <div id="imagePreview" class="upload-preview absolute inset-0 hidden">
                                    <img id="previewImg" src="" alt="Preview" class="size-full object-cover">
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-slate-400">Click the box to add or replace the image. PNG, JPG or WebP.</p>
                                <p id="errorImage" class="mt-1 hidden text-xs text-red-500"></p>
                            </div>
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
                        <span id="formBtnText">Save Service</span>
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

        const stripHtml = (str) => String(str || "").replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim();

        const loadingState = document.getElementById("loadingState");
        const emptyState = document.getElementById("emptyState");
        const errorState = document.getElementById("errorState");
        const gridWrap = document.getElementById("gridWrap");
        const servicesGrid = document.getElementById("servicesGrid");
        const pageInfo = document.getElementById("pageInfo");
        const pageNumbers = document.getElementById("pageNumbers");
        const prevPage = document.getElementById("prevPage");
        const nextPage = document.getElementById("nextPage");
        const pageSize = document.getElementById("pageSize");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addServiceBtn = document.getElementById("addServiceBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statShown = document.getElementById("statShown");

        let state = { page: 1, size: 10, data: [] };

        const show = (el) => el.classList.remove("hidden");
        const hide = (el) => el.classList.add("hidden");

        function setLoading(loading) {
            if (loading) { show(loadingState); hide(emptyState); hide(errorState); hide(gridWrap); return; }
            hide(loadingState);
        }

        function renderGrid() {
            show(gridWrap);
            hide(emptyState);
            hide(errorState);
            if (!state.data.length) { hide(gridWrap); show(emptyState); return; }

            servicesGrid.innerHTML = state.data.map(s => `
                <div data-sort-id="${s.id}" class="group flex flex-col rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative h-44 overflow-hidden bg-slate-100">
                        <span class="absolute right-2 top-2 z-10 rounded-full bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white">#${escapeHtml(s.sort_order || "—")}</span>
                        ${s.show_on_homepage ? `<span class="absolute left-2 top-2 z-10 rounded-full bg-emerald-600/90 px-2.5 py-1 text-[11px] font-semibold text-white">Homepage</span>` : ``}
                        ${s.image
                            ? `<img src="${escapeHtml(s.image)}" alt="${escapeHtml(s.title)}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.remove()">`
                            : `<div class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-300"><i class="fa-solid fa-briefcase text-4xl"></i></div>`}
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-sm font-bold text-slate-900 truncate">${escapeHtml(s.title)}</h3>
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">${escapeHtml(stripHtml(s.description).slice(0, 140))}</p>
                        <div class="mt-auto flex items-center gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" data-action="edit" data-id="${s.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${s.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-trash-can text-[10px]"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            `).join("");
            initSortable();
        }

        function renderPagination(pagination) {
            const { total, per_page, current_page, last_page } = pagination;
            pageInfo.textContent = total === 0 ? "No services" : `Showing ${(current_page - 1) * per_page + 1}–${Math.min(current_page * per_page, total)} of ${total} services`;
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

        let sortableBound = false;
        function initSortable() {
            if (sortableBound || !window.BctAdminSortable || !servicesGrid) return;
            sortableBound = true;
            window.BctAdminSortable({
                container: servicesGrid,
                itemSelector: '[data-sort-id]',
                resource: 'services',
                getOrder: () => Array.from(servicesGrid.querySelectorAll('[data-sort-id]')).map((el) => Number(el.dataset.sortId)),
                onSaved: () => loadServices(),
                onError: (msg) => { if (window.toast) window.toast(msg || 'Could not save order', 'error'); }
            });
        }

        async function loadServices() {
            setLoading(true);
            try {
                const listRes = await api(`/services?page=${state.page}&per_page=${state.size}`);

                if (listRes && listRes.ok) {
                    state.data = listRes.data || [];
                    statTotal.textContent = listRes.pagination.total;
                    statShown.textContent = listRes.data.length;
                    renderGrid();
                    renderPagination(listRes.pagination);
                    setLoading(false);
                } else {
                    throw new Error("Failed");
                }
            } catch (e) {
                setLoading(false);
                show(errorState);
                document.getElementById("errorMsg").textContent = "Could not load services. Please try again.";
            }
        }

        refreshBtn.addEventListener("click", loadServices);
        retryBtn.addEventListener("click", loadServices);
        pageSize.addEventListener("change", () => { state.size = Number(pageSize.value); state.page = 1; loadServices(); });
        prevPage.addEventListener("click", () => { if (state.page > 1) { state.page--; loadServices(); } });
        nextPage.addEventListener("click", () => { state.page++; loadServices(); });
        pageNumbers.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-page]");
            if (!btn) return;
            state.page = Number(btn.dataset.page);
            loadServices();
        });

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("serviceModal");
        const form = document.getElementById("serviceForm");
        const formId = document.getElementById("formId");
        const formTitle = document.getElementById("formTitle");
        const formDescription = document.getElementById("formDescription");
        const formLink = document.getElementById("formLink");
        const formSortOrder = document.getElementById("formSortOrder");
        const formImage = document.getElementById("formImage");
        const imageRequired = document.getElementById("imageRequired");
        const imagePreview = document.getElementById("imagePreview");
        const previewImg = document.getElementById("previewImg");
        const formSubmitBtn = document.getElementById("formSubmitBtn");
        const formBtnText = document.getElementById("formBtnText");
        const formSpinner = document.getElementById("formSpinner");

        const setFormSpinner = (on) => {
            formSpinner.classList.toggle("animate-spin", on);
            if (on) formSpinner.removeAttribute("hidden");
            else formSpinner.setAttribute("hidden", "");
        };

        const openModal = (editMode = false, service = null) => {
            form.reset();
            clearErrors();
            setFormSpinner(false);
            formSubmitBtn.disabled = false;
            hide(imagePreview);
            formId.value = "";
            formDescription.value = "";
            formLink.value = "";
            document.getElementById('formShowOnHomepage').checked = false;
            document.getElementById("modalTitle").textContent = editMode ? "Edit Service" : "Add Service";
            formBtnText.textContent = editMode ? "Update Service" : "Save Service";
            imageRequired.style.display = editMode ? "none" : "inline";

            if (editMode && service) {
                formId.value = service.id;
                formTitle.value = service.title || "";
                formSortOrder.value = service.sort_order || "";
                formLink.value = service.link || "";
                document.getElementById('formShowOnHomepage').checked = !!(service.show_on_homepage === true || service.show_on_homepage === 1 || service.show_on_homepage === '1');
                if (service.description) formDescription.value = service.description;
                if (service.image) {
                    previewImg.src = service.image;
                    show(imagePreview);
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

        addServiceBtn.addEventListener("click", () => openModal(false));
        emptyAddBtn.addEventListener("click", () => openModal(false));

        modal.addEventListener("click", (e) => { if (e.target.closest("[data-close-modal]")) closeModalFn(); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeModalFn(); });

        formImage.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => { previewImg.src = ev.target.result; show(imagePreview); };
                reader.readAsDataURL(file);
            }
        });

        function clearErrors() {
            ["errorTitle", "errorImage", "errorSortOrder", "errorDescription", "errorLink"].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.textContent = "";
                hide(el);
            });
        }

        function showErrors(errors) {
            if (errors.title) { document.getElementById("errorTitle").textContent = errors.title[0]; show(document.getElementById("errorTitle")); }
            if (errors.image) { document.getElementById("errorImage").textContent = errors.image[0]; show(document.getElementById("errorImage")); }
            if (errors.sort_order) { document.getElementById("errorSortOrder").textContent = errors.sort_order[0]; show(document.getElementById("errorSortOrder")); }
            if (errors.description) { document.getElementById("errorDescription").textContent = errors.description[0]; show(document.getElementById("errorDescription")); }
            if (errors.link) { document.getElementById("errorLink").textContent = errors.link[0]; show(document.getElementById("errorLink")); }
        }

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            clearErrors();
            formSubmitBtn.disabled = true;
            setFormSpinner(true);
            formBtnText.textContent = "Saving...";

            const id = formId.value;
            const fd = new FormData();
            fd.append("title", formTitle.value.trim());
            fd.append("description", formDescription.value);
            fd.append("link", formLink.value.trim());
            fd.append("show_on_homepage", document.getElementById('formShowOnHomepage').checked ? '1' : '0');
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (formImage.files[0]) fd.append("image", formImage.files[0]);
            if (id) fd.append("_method", "POST");

            try {
                const url = id ? `/api/admin/services/${id}` : "/api/admin/services";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Service saved.");
                closeModalFn();
                loadServices();
            } catch (err) {
                showToast("Network error. Please try again.", "error");
            } finally {
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Service" : "Save Service";
            }
        });

        // ── Grid actions ──────────────────────────────────────────
        servicesGrid.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/services/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this service permanently?")) return;
                const res = await api(`/services/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Service deleted.");
                    await loadServices();
                }
            }
        });

        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(servicesGrid, {
                resource: "services",
                reload: loadServices,
                getOffset: () => (state.page - 1) * state.size,
            });
        });

        loadServices();
    })();
    </script>
@endsection
