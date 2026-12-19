@extends('admin.layouts.admin')

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
@endpush

@section('title', 'Case Studies | Admin Panel')
@section('pageTitle', 'Case Studies')
@section('pageSubtitle', 'Manage case studies shown on the public case studies page')

@section('content')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Case studies you add here appear on the public case studies page. When you have case studies in the
            database, only yours are shown — the default seed content is hidden.
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Case Studies</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-diagram-project"></i>
                    </span>
                </div>
                <p id="statTotal" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Categories</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-tags"></i>
                    </span>
                </div>
                <p id="statCategories" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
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

        {{-- Case studies list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your Case Studies</h2>
                <div class="flex flex-wrap items-center gap-2">
                    <select id="filterCategory"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-brand-blue/40">
                        <option value="">All Categories</option>
                    </select>
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addCaseStudyBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Case Study
                    </button>
                </div>
            </div>

            {{-- Loading state --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading case studies...</p>
            </div>

            {{-- Empty state --}}
            <div id="emptyState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-diagram-project text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No case studies added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Case Study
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

            {{-- Case studies grid --}}
            <div id="gridWrap" class="hidden p-5">
                <div id="caseStudiesGrid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"></div>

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
    <div id="caseStudyModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Case Study</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Fill in the details below</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="caseStudyForm" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div>
                        <label for="formTitle" class="mb-1 block text-xs font-semibold text-slate-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" id="formTitle" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Custom Web Platform">
                        <p id="errorTitle" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formCategory" class="mb-1 block text-xs font-semibold text-slate-700">Category <span class="text-red-500">*</span></label>
                        <select id="formCategory" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                            <option value="">Select a category</option>
                        </select>
                        <p id="errorCategory" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formLink" class="mb-1 block text-xs font-semibold text-slate-700">Link (optional)</label>
                        <input type="url" id="formLink"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="https://example.com">
                        <p id="errorLink" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Description</label>
                        <div id="quillEditor"
                            class="rounded-b-lg border border-slate-300 bg-white [&_.ql-toolbar]:rounded-t-lg [&_.ql-container]:rounded-b-lg [&_.ql-container]:border-0 [&_.ql-editor]:min-h-32">
                        </div>
                        <p id="errorDescription" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formSortOrder" class="mb-1 block text-xs font-semibold text-slate-700">Sort Order</label>
                        <input type="number" id="formSortOrder" min="1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. 1">
                        <p id="errorSortOrder" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formImage" class="mb-1 block text-xs font-semibold text-slate-700">Cover Image <span id="imageRequired" class="text-red-500">*</span></label>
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
                        <span id="formBtnText">Save Case Study</span>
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
        const caseStudiesGrid = document.getElementById("caseStudiesGrid");
        const pageInfo = document.getElementById("pageInfo");
        const pageNumbers = document.getElementById("pageNumbers");
        const prevPage = document.getElementById("prevPage");
        const nextPage = document.getElementById("nextPage");
        const pageSize = document.getElementById("pageSize");
        const filterCategory = document.getElementById("filterCategory");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addCaseStudyBtn = document.getElementById("addCaseStudyBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statCategories = document.getElementById("statCategories");
        const statShown = document.getElementById("statShown");

        let state = { page: 1, size: 10, data: [], categories: [] };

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

            caseStudiesGrid.innerHTML = state.data.map(c => `
                <div data-sort-id="${c.id}" class="group flex flex-col rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative h-48 overflow-hidden bg-slate-100">
                        <span class="absolute right-2 top-2 z-10 rounded-full bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white">#${escapeHtml(c.sort_order || "—")}</span>
                        ${c.image
                            ? `<img src="${escapeHtml(c.image)}" alt="${escapeHtml(c.title)}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.remove()">`
                            : `<div class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-300"><i class="fa-solid fa-diagram-project text-4xl"></i></div>`}
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <span class="inline-block rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">${escapeHtml(c.category_name || "")}</span>
                        <h3 class="mt-2 text-sm font-bold text-slate-900 truncate">${escapeHtml(c.title)}</h3>
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">${escapeHtml(stripHtml(c.description).slice(0, 140))}</p>
                        <div class="mt-auto flex items-center gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" data-action="edit" data-id="${c.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${c.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-trash-can text-[10px]"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            `).join("");
        }

        function renderPagination(pagination) {
            const { total, per_page, current_page, last_page } = pagination;
            pageInfo.textContent = total === 0 ? "No case studies" : `Showing ${(current_page - 1) * per_page + 1}–${Math.min(current_page * per_page, total)} of ${total} case studies`;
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

        async function loadCaseStudies() {
            setLoading(true);
            try {
                const query = `?page=${state.page}&per_page=${state.size}` +
                    (filterCategory && filterCategory.value ? `&category_id=${encodeURIComponent(filterCategory.value)}` : "");
                const listRes = await api(`/case-studies${query}`);

                if (listRes && listRes.ok) {
                    state.data = listRes.data || [];
                    statTotal.textContent = listRes.pagination.total;
                    statShown.textContent = listRes.data.length;
                    statCategories.textContent = [...new Set(state.data.map(c => c.category_name).filter(Boolean))].length;

                    renderGrid();
                    renderPagination(listRes.pagination);
                    setLoading(false);
                } else {
                    throw new Error("Failed");
                }
            } catch (e) {
                setLoading(false);
                show(errorState);
                document.getElementById("errorMsg").textContent = "Could not load case studies. Please try again.";
            }
        }

        refreshBtn.addEventListener("click", loadCaseStudies);
        retryBtn.addEventListener("click", loadCaseStudies);
        filterCategory.addEventListener("change", () => { state.page = 1; loadCaseStudies(); });
        pageSize.addEventListener("change", () => { state.size = Number(pageSize.value); state.page = 1; loadCaseStudies(); });
        prevPage.addEventListener("click", () => { if (state.page > 1) { state.page--; loadCaseStudies(); } });
        nextPage.addEventListener("click", () => { state.page++; loadCaseStudies(); });
        pageNumbers.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-page]");
            if (!btn) return;
            state.page = Number(btn.dataset.page);
            loadCaseStudies();
        });

        // ── Quill ────────────────────────────────────────────────
        const quill = new Quill("#quillEditor", {
            theme: "snow",
            placeholder: "Write the case study description...",
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ["bold", "italic", "underline", "strike"],
                    [{ list: "ordered" }, { list: "bullet" }],
                    [{ align: [] }],
                    ["link", "blockquote", "code-block"],
                    ["clean"]
                ]
            }
        });

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("caseStudyModal");
        const form = document.getElementById("caseStudyForm");
        const formId = document.getElementById("formId");
        const formTitle = document.getElementById("formTitle");
        const formCategory = document.getElementById("formCategory");
        const formLink = document.getElementById("formLink");
        const formSortOrder = document.getElementById("formSortOrder");
        const formImage = document.getElementById("formImage");
        const imagePreview = document.getElementById("imagePreview");
        const previewImg = document.getElementById("previewImg");
        const formSubmitBtn = document.getElementById("formSubmitBtn");
        const formBtnText = document.getElementById("formBtnText");
        const formSpinner = document.getElementById("formSpinner");
        const imageRequired = document.getElementById("imageRequired");

        const setFormSpinner = (on) => {
            formSpinner.classList.toggle("animate-spin", on);
            if (on) formSpinner.removeAttribute("hidden");
            else formSpinner.setAttribute("hidden", "");
        };

        const openModal = (editMode = false, caseStudy = null) => {
            form.reset();
            clearErrors();
            setFormSpinner(false);
            formSubmitBtn.disabled = false;
            hide(imagePreview);
            formId.value = "";
            quill.root.innerHTML = "";
            document.getElementById("modalTitle").textContent = editMode ? "Edit Case Study" : "Add Case Study";
            formBtnText.textContent = editMode ? "Update Case Study" : "Save Case Study";
            imageRequired.style.display = editMode ? "none" : "inline";

            if (editMode && caseStudy) {
                formId.value = caseStudy.id;
                formTitle.value = caseStudy.title || "";
                formCategory.value = caseStudy.category_id || "";
                formLink.value = caseStudy.link || "";
                formSortOrder.value = caseStudy.sort_order || "";
                if (caseStudy.description) quill.root.innerHTML = caseStudy.description;
                if (caseStudy.image) {
                    previewImg.src = caseStudy.image;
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

        addCaseStudyBtn.addEventListener("click", () => openModal(false));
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
            ["errorTitle", "errorCategory", "errorLink", "errorImage", "errorSortOrder", "errorDescription"].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.textContent = "";
                hide(el);
            });
        }

        function showErrors(errors) {
            if (errors.title) { document.getElementById("errorTitle").textContent = errors.title[0]; show(document.getElementById("errorTitle")); }
            if (errors.category_id) { document.getElementById("errorCategory").textContent = errors.category_id[0]; show(document.getElementById("errorCategory")); }
            if (errors.link) { document.getElementById("errorLink").textContent = errors.link[0]; show(document.getElementById("errorLink")); }
            if (errors.image) { document.getElementById("errorImage").textContent = errors.image[0]; show(document.getElementById("errorImage")); }
            if (errors.sort_order) { document.getElementById("errorSortOrder").textContent = errors.sort_order[0]; show(document.getElementById("errorSortOrder")); }
            if (errors.description) { document.getElementById("errorDescription").textContent = errors.description[0]; show(document.getElementById("errorDescription")); }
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
            fd.append("category_id", formCategory.value);
            fd.append("link", formLink.value.trim());
            fd.append("description", quill.root.innerHTML);
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (formImage.files[0]) fd.append("image", formImage.files[0]);
            if (id) fd.append("_method", "POST");

            try {
                const url = id ? `/api/admin/case-studies/${id}` : "/api/admin/case-studies";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Case study saved.");
                closeModalFn();
                loadCaseStudies();
            } catch (err) {
                showToast("Network error. Please try again.", "error");
            } finally {
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Case Study" : "Save Case Study";
            }
        });

        // ── Grid actions ──────────────────────────────────────────
        caseStudiesGrid.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/case-studies/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this case study permanently?")) return;
                const res = await api(`/case-studies/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Case study deleted.");
                    await loadCaseStudies();
                }
            }
        });

        // ── Category dropdown ────────────────────────────────────
        let categoryOptions = [];

        async function loadCategoryOptions() {
            const res = await api("/categories/options?type=case-study");
            if (res && res.ok) {
                categoryOptions = res.data || [];
                populateCategoryDropdown();
            }
        }

        function populateCategoryDropdown() {
            const options = categoryOptions.map(c =>
                `<option value="${c.id}">${escapeHtml(c.name)}</option>`
            ).join("");

            const currentFilter = filterCategory.value;
            filterCategory.innerHTML = '<option value="">All Categories</option>' + options;
            filterCategory.value = currentFilter;

            if (!categoryOptions.length) {
                formCategory.innerHTML = '<option value="">No categories yet — add one first</option>';
                formCategory.disabled = true;
                return;
            }
            formCategory.disabled = false;
            formCategory.innerHTML = '<option value="">Select a category</option>' + options;
        }

        loadCategoryOptions();

        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(caseStudiesGrid, {
                resource: "case-studies",
                reload: loadCaseStudies,
                getOffset: () => (state.page - 1) * state.size,
            });
        });

        loadCaseStudies();
    })();
    </script>
@endsection
