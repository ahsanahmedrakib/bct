@extends('admin.layouts.admin')

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
@endpush

@section('title', 'Projects | Admin Panel')
@section('pageTitle', 'Projects')
@section('pageSubtitle', 'Manage the projects shown under each project category')

@section('content')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Projects you add here appear on the public projects page, grouped by project category.
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Projects</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-diagram-project"></i>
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

        {{-- Projects list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your Projects</h2>
                <div class="flex items-center gap-2">
                    <select id="filterCategory"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 focus:outline-none focus:ring-2 focus:ring-brand-blue/40">
                        <option value="">All categories</option>
                    </select>
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Project
                    </button>
                </div>
            </div>

            {{-- Loading --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading projects...</p>
            </div>

            {{-- Empty --}}
            <div id="emptyState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-diagram-project text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No projects added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Project
                </button>
            </div>

            {{-- Error --}}
            <div id="errorState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-triangle-exclamation text-4xl text-red-300"></i>
                <p id="errorMsg" class="mt-3 text-sm text-red-600"></p>
                <button id="retryBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    Try Again
                </button>
            </div>

            {{-- Grid --}}
            <div id="gridWrap" class="hidden p-5">
                <div id="grid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"></div>

                <div class="mt-5 flex flex-col items-center justify-between gap-3 border-t border-slate-200 pt-5 sm:flex-row">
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

    {{-- Add / Edit modal --}}
    <div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Project</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Fill in the details below</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="form" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div>
                        <label for="formCategory" class="mb-1 block text-xs font-semibold text-slate-700">Project Category <span class="text-red-500">*</span></label>
                        <select id="formCategory"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                            <option value="">Select a category</option>
                        </select>
                        <p id="errorCategory" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formTitle" class="mb-1 block text-xs font-semibold text-slate-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" id="formTitle"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Corporate Website Redesign">
                        <p id="errorTitle" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formSlug" class="mb-1 block text-xs font-semibold text-slate-700">Slug</label>
                        <input type="text" id="formSlug"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="auto-generated from title">
                        <p class="mt-1 text-xs text-slate-400">Leave empty to generate from the title automatically.</p>
                        <p id="errorSlug" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Description</label>
                        <div id="quillEditor"
                            class="rounded-b-lg border border-slate-300 bg-white [&_.ql-toolbar]:rounded-t-lg [&_.ql-container]:rounded-b-lg [&_.ql-container]:border-0 [&_.ql-editor]:min-h-32">
                        </div>
                        <p id="errorDescription" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formUrl" class="mb-1 block text-xs font-semibold text-slate-700">Live URL</label>
                        <input type="url" id="formUrl"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="https://example.com">
                        <p id="errorUrl" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formImage" class="mb-1 block text-xs font-semibold text-slate-700">Image <span class="text-red-500">*</span></label>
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
                    <div>
                        <label for="formGallery" class="mb-1 block text-xs font-semibold text-slate-700">Gallery Images</label>
                        <div class="mt-1 flex flex-wrap items-start gap-3">
                            <div id="galleryExisting" data-display="flex" class="hidden flex-wrap gap-3"></div>
                            <div id="galleryPreview" data-display="flex" class="hidden flex-wrap gap-3"></div>
                            <label for="formGallery"
                                class="flex size-24 shrink-0 cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 text-slate-400 transition-colors hover:border-brand-blue hover:text-brand-blue">
                                <i class="fa-solid fa-plus text-lg"></i>
                                <span class="text-[10px] font-bold uppercase tracking-wide">Add</span>
                                <input type="file" id="formGallery" multiple accept="image/png,image/jpeg,image/jpg,image/webp"
                                    class="hidden">
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">Up to 10 images total, maximum 5MB each. Existing images can be viewed or removed.</p>
                        <p id="errorGallery" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formSortOrder" class="mb-1 block text-xs font-semibold text-slate-700">Sort Order</label>
                        <input type="number" id="formSortOrder" min="1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. 1">
                        <p id="errorSortOrder" class="mt-1 hidden text-xs text-red-500"></p>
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
                        <span id="formBtnText">Save Project</span>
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
            el.className = "flex items-center gap-2 rounded-lg border px-4 py-3 text-sm font-medium shadow-lg " + colors;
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
        const grid = document.getElementById("grid");
        const pageInfo = document.getElementById("pageInfo");
        const pageNumbers = document.getElementById("pageNumbers");
        const prevPage = document.getElementById("prevPage");
        const nextPage = document.getElementById("nextPage");
        const pageSize = document.getElementById("pageSize");
        const filterCategory = document.getElementById("filterCategory");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addBtn = document.getElementById("addBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statShown = document.getElementById("statShown");

        let state = { page: 1, size: 10, data: [] };
        let categories = [];

        const show = (el) => { el.classList.remove("hidden"); if (el.dataset.display) el.classList.add(el.dataset.display); };
        const hide = (el) => { el.classList.add("hidden"); if (el.dataset.display) el.classList.remove(el.dataset.display); };

        function setLoading(loading) {
            if (loading) { show(loadingState); hide(emptyState); hide(errorState); hide(gridWrap); return; }
            hide(loadingState);
        }

        function renderGrid() {
            show(gridWrap);
            hide(emptyState);
            hide(errorState);
            if (!state.data.length) { hide(gridWrap); show(emptyState); return; }

            grid.innerHTML = state.data.map(p => `
                <div data-sort-id="${p.id}" class="group flex flex-col rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative h-44 overflow-hidden bg-slate-100">
                        <span class="absolute left-2 top-2 z-10 rounded-full bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white">${escapeHtml(p.category_title || "—")}</span>
                        ${p.image
                            ? `<img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.title)}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.remove()">`
                            : `<div class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-300"><i class="fa-solid fa-diagram-project text-4xl"></i></div>`}
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-sm font-bold text-slate-900 truncate">${escapeHtml(p.title)}</h3>
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">${escapeHtml(stripHtml(p.description).slice(0, 140))}</p>
                        <div class="mt-auto flex items-center gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" data-action="edit" data-id="${p.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${p.id}"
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
            pageInfo.textContent = total === 0 ? "No projects" : `Showing ${(current_page - 1) * per_page + 1}–${Math.min(current_page * per_page, total)} of ${total} projects`;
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

        async function loadCategories() {
            const res = await api("/project-categories/options");
            if (!res || !res.ok) return;
            categories = res.data || [];
            const options = categories.map(c => `<option value="${c.id}">${escapeHtml(c.title)}</option>`).join("");
            filterCategory.innerHTML = `<option value="">All categories</option>` + options;
            document.getElementById("formCategory").innerHTML = `<option value="">Select a category</option>` + options;
        }

        async function loadProjects() {
            setLoading(true);
            try {
                const params = new URLSearchParams({ page: state.page, per_page: state.size });
                if (filterCategory.value) params.set("project_category_id", filterCategory.value);
                const listRes = await api(`/projects?` + params.toString());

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
                document.getElementById("errorMsg").textContent = "Could not load projects. Please try again.";
            }
        }

        refreshBtn.addEventListener("click", loadProjects);
        retryBtn.addEventListener("click", loadProjects);
        filterCategory.addEventListener("change", () => { state.page = 1; loadProjects(); });
        pageSize.addEventListener("change", () => { state.size = Number(pageSize.value); state.page = 1; loadProjects(); });
        prevPage.addEventListener("click", () => { if (state.page > 1) { state.page--; loadProjects(); } });
        nextPage.addEventListener("click", () => { state.page++; loadProjects(); });
        pageNumbers.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-page]");
            if (!btn) return;
            state.page = Number(btn.dataset.page);
            loadProjects();
        });

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("modal");
        const form = document.getElementById("form");
        const formId = document.getElementById("formId");
        const formCategory = document.getElementById("formCategory");
        const formTitle = document.getElementById("formTitle");
        const formSlug = document.getElementById("formSlug");
        const quill = new Quill("#quillEditor", {
            theme: "snow",
            placeholder: "Describe the project...",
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
        const formGallery = document.getElementById("formGallery");
        const galleryExisting = document.getElementById("galleryExisting");
        const galleryPreview = document.getElementById("galleryPreview");
        const errorGallery = document.getElementById("errorGallery");
        const MAX_GALLERY = 10;
        const MAX_GALLERY_BYTES = 5 * 1024 * 1024;
        let removedGallery = [];
        let newGalleryFiles = [];
        const formUrl = document.getElementById("formUrl");
        const formImage = document.getElementById("formImage");
        const formSortOrder = document.getElementById("formSortOrder");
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

        function clearErrors() {
            ["errorCategory", "errorTitle", "errorSlug", "errorDescription", "errorUrl", "errorGallery", "errorImage", "errorSortOrder"].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.textContent = "";
                hide(el);
            });
        }

        function showErrors(errors) {
            const map = {
                project_category_id: "errorCategory",
                title: "errorTitle",
                slug: "errorSlug",
                description: "errorDescription",
                url: "errorUrl",
                gallery: "errorGallery",
                image: "errorImage",
                sort_order: "errorSortOrder",
            };
            Object.entries(map).forEach(([key, elId]) => {
                if (errors[key]) {
                    document.getElementById(elId).textContent = errors[key][0];
                    show(document.getElementById(elId));
                }
            });
        }

        const openModal = (editMode = false, project = null) => {
            form.reset();
            clearErrors();
            setFormSpinner(false);
            formSubmitBtn.disabled = false;
            removedGallery = [];
            newGalleryFiles.forEach((file) => URL.revokeObjectURL(file.previewUrl));
            newGalleryFiles = [];
            formGallery.value = "";
            galleryExisting.innerHTML = "";
            hide(galleryExisting);
            galleryPreview.innerHTML = "";
            hide(galleryPreview);
            quill.root.innerHTML = "";
            hide(imagePreview);
            formId.value = "";
            document.getElementById("modalTitle").textContent = editMode ? "Edit Project" : "Add Project";
            formBtnText.textContent = editMode ? "Update Project" : "Save Project";
            if (editMode && project) {
                formId.value = project.id;
                formCategory.value = project.project_category_id || "";
                formTitle.value = project.title || "";
                formSlug.value = project.slug || "";
                quill.root.innerHTML = project.description || "";
                renderExistingGallery(project.gallery_images || project.galleryImages || []);
                formUrl.value = project.url || "";
                formSortOrder.value = project.sort_order || "";
                if (project.image) { previewImg.src = project.image; show(imagePreview); }
            } else if (filterCategory.value) {
                formCategory.value = filterCategory.value;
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

        function galleryError(message) {
            errorGallery.textContent = message;
            show(errorGallery);
        }

        function renderExistingGallery(images) {
            galleryExisting.innerHTML = "";
            if (!images.length) { hide(galleryExisting); return; }
            images.forEach((img) => {
                const wrap = document.createElement("div");
                wrap.className = "group relative h-24 w-24 overflow-hidden rounded-lg border border-slate-200";
                wrap.innerHTML = `<a href="${escapeHtml(img.image)}" target="_blank" rel="noopener noreferrer" title="View image">
                        <img src="${escapeHtml(img.image)}" alt="Gallery image" class="size-full object-cover">
                    </a>
                    <button type="button" data-remove-gallery="${img.id}" class="absolute right-1 top-1 flex size-6 items-center justify-center rounded-full bg-red-600 text-white text-[11px] hover:bg-red-700" aria-label="Remove image">&times;</button>`;
                galleryExisting.appendChild(wrap);
            });
            show(galleryExisting);
        }

        galleryExisting.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-remove-gallery]");
            if (!btn) return;
            removedGallery.push(Number(btn.dataset.removeGallery));
            btn.closest("div").remove();
            if (!galleryExisting.children.length) hide(galleryExisting);
            errorGallery.textContent = "";
            hide(errorGallery);
        });

        function renderNewGallery() {
            galleryPreview.innerHTML = "";
            newGalleryFiles.forEach((item, index) => {
                const wrap = document.createElement("div");
                wrap.className = "group relative h-24 w-24 overflow-hidden rounded-lg border border-slate-200";
                wrap.innerHTML = `<a href="${escapeHtml(item.previewUrl)}" target="_blank" rel="noopener noreferrer" title="View image">
                        <img src="${escapeHtml(item.previewUrl)}" alt="New gallery image" class="size-full object-cover">
                    </a>
                    <button type="button" data-remove-new-gallery="${index}" class="absolute right-1 top-1 flex size-6 items-center justify-center rounded-full bg-red-600 text-white text-[11px] hover:bg-red-700" aria-label="Remove image">&times;</button>`;
                galleryPreview.appendChild(wrap);
            });
            if (newGalleryFiles.length) show(galleryPreview); else hide(galleryPreview);
        }

        galleryPreview.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-remove-new-gallery]");
            if (!btn) return;
            const index = Number(btn.dataset.removeNewGallery);
            URL.revokeObjectURL(newGalleryFiles[index].previewUrl);
            newGalleryFiles.splice(index, 1);
            renderNewGallery();
            errorGallery.textContent = "";
            hide(errorGallery);
        });

        formGallery.addEventListener("change", () => {
            errorGallery.textContent = "";
            hide(errorGallery);
            let slots = MAX_GALLERY - galleryExisting.children.length - newGalleryFiles.length;
            const rejected = [];

            Array.from(formGallery.files).forEach((file) => {
                if (slots <= 0) { rejected.push("limit"); return; }
                if (file.size > MAX_GALLERY_BYTES) { rejected.push("size"); return; }
                newGalleryFiles.push({ file, previewUrl: URL.createObjectURL(file) });
                slots--;
            });

            formGallery.value = "";
            renderNewGallery();

            if (rejected.includes("limit")) galleryError(`You can add at most ${MAX_GALLERY} gallery images.`);
            else if (rejected.includes("size")) galleryError("Each gallery image must not exceed 5MB.");
        });

        formImage.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => { previewImg.src = ev.target.result; show(imagePreview); };
                reader.readAsDataURL(file);
            }
        });

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            clearErrors();

            let valid = true;
            if (!formCategory.value) {
                document.getElementById("errorCategory").textContent = "Please select a category.";
                show(document.getElementById("errorCategory"));
                valid = false;
            }
            if (!formTitle.value.trim()) {
                document.getElementById("errorTitle").textContent = "Title is required.";
                show(document.getElementById("errorTitle"));
                valid = false;
            }
            const id = formId.value;
            if (!id && !formImage.files[0]) {
                document.getElementById("errorImage").textContent = "Image is required.";
                show(document.getElementById("errorImage"));
                valid = false;
            }
            if (!errorGallery.classList.contains("hidden")) valid = false;
            if (galleryExisting.children.length + newGalleryFiles.length > MAX_GALLERY) {
                galleryError(`You can add at most ${MAX_GALLERY} gallery images.`);
                valid = false;
            }
            if (!valid) return;

            formSubmitBtn.disabled = true;
            setFormSpinner(true);
            formBtnText.textContent = "Saving...";

            const fd = new FormData();
            fd.append("project_category_id", formCategory.value);
            fd.append("title", formTitle.value.trim());
            if (formSlug.value.trim()) fd.append("slug", formSlug.value.trim());
            const descriptionHtml = quill.root.innerHTML.trim();
            if (descriptionHtml && descriptionHtml !== "<p><br></p>") fd.append("description", descriptionHtml);
            if (formUrl.value.trim()) fd.append("url", formUrl.value.trim());
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (formImage.files[0]) fd.append("image", formImage.files[0]);
            removedGallery.forEach((id) => fd.append("removed_gallery[]", id));
            newGalleryFiles.forEach((item) => fd.append("gallery[]", item.file));

            try {
                const url = id ? `/api/admin/projects/${id}` : "/api/admin/projects";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Project saved.");
                closeModalFn();
                loadProjects();
            } catch (err) {
                showToast("Network error. Please try again.", "error");
            } finally {
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Project" : "Save Project";
            }
        });

        // ── Grid actions ─────────────────────────────────────────
        grid.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/projects/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this project permanently?")) return;
                const res = await api(`/projects/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Project deleted.");
                    await loadProjects();
                } else if (res && res.message) {
                    showToast(res.message, "error");
                }
            }
        });

        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(grid, {
                resource: "projects",
                reload: loadProjects,
                getOffset: () => (state.page - 1) * state.size,
            });
        });

        loadCategories();
        loadProjects();
    })();
    </script>
@endsection
