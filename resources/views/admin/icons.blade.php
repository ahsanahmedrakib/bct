@extends('admin.layouts.admin')

@section('title', 'Icons | Admin Panel')
@section('pageTitle', 'Icons')
@section('pageSubtitle', 'Manage the icons used across the website')

@section('content')
    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Icons you add here are available in the Icon dropdown of the Domain &amp; Hosting Plans page. Each icon
            needs a title (so it is easy to recognise) and an image file.
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Icons</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-icons"></i>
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

        {{-- Icons list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your Icons</h2>
                <div class="flex items-center gap-2">
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addIconBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Icon
                    </button>
                </div>
            </div>

            {{-- Loading state --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading icons...</p>
            </div>

            {{-- Empty state --}}
            <div id="emptyState" data-display="flex" class="hidden flex-col items-center justify-center py-16">
                <i class="fa-solid fa-icons text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No icons added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Icon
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

            {{-- Icons grid --}}
            <div id="gridWrap" class="hidden p-5">
                <div id="iconsGrid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"></div>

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
    <div id="iconModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Icon</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Give the icon a title and upload its image</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="iconForm" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div>
                        <label for="formTitle" class="mb-1 block text-sm font-semibold text-slate-700">Title <span class="text-red-500">*</span></label>
                        <input type="text" id="formTitle"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Globe">
                        <p class="mt-1 text-xs text-slate-400">A short name so you can recognise the icon in dropdowns.</p>
                        <p id="errorTitle" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formImage" class="mb-1 block text-sm font-semibold text-slate-700">Icon Image <span id="imageRequired" class="text-red-500">*</span></label>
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
                                <div id="imagePreview" class="upload-preview absolute inset-0 hidden bg-white">
                                    <img id="previewImg" src="" alt="Preview" class="size-full object-contain p-2">
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-slate-400">Click the box to add or replace the image. PNG, JPG, JPEG or WebP, max 2MB.</p>
                                <p class="mt-1 text-xs font-semibold text-amber-600"><i class="fa-solid fa-square mr-1"></i>Prefer square images (e.g. 512 &times; 512) so icons look consistent.</p>
                                <p class="mt-1 text-xs text-slate-400">A transparent PNG works best.</p>
                                <p id="errorImage" class="mt-1 hidden text-xs text-red-500"></p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="formSortOrder" class="mb-1 block text-sm font-semibold text-slate-700">Sort Order</label>
                        <input type="number" id="formSortOrder" min="1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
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
                        <span id="formBtnText">Save Icon</span>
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
        const gridWrap = document.getElementById("gridWrap");
        const iconsGrid = document.getElementById("iconsGrid");
        const pageInfo = document.getElementById("pageInfo");
        const pageNumbers = document.getElementById("pageNumbers");
        const prevPage = document.getElementById("prevPage");
        const nextPage = document.getElementById("nextPage");
        const pageSize = document.getElementById("pageSize");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addIconBtn = document.getElementById("addIconBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statShown = document.getElementById("statShown");

        let state = { page: 1, size: 10, data: [], total: 0 };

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

            iconsGrid.innerHTML = state.data.map((icon) => `
                <div data-sort-id="${icon.id}" class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-shadow">
                    <div class="relative flex h-40 items-center justify-center overflow-hidden bg-slate-50 p-6">
                        <img src="${escapeHtml(icon.image || '')}" alt="${escapeHtml(icon.title)}"
                            class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-105"
                            onerror="this.style.display='none'">
                        <span class="absolute right-2 top-2 rounded-full bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white">#${escapeHtml(icon.sort_order || "—")}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="truncate text-sm font-bold text-slate-900">${escapeHtml(icon.title)}</h3>
                        ${icon.domain_hosting_plans_count > 0 ? `<span class="mt-1 inline-flex w-fit items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700"><i class="fa-solid fa-lock text-[9px]"></i> Used by ${icon.domain_hosting_plans_count} plan(s)</span>` : ""}
                        <div class="mt-auto flex items-center gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" data-action="edit" data-id="${icon.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            ${icon.domain_hosting_plans_count > 0
                                ? `<button type="button" disabled title="In use by domain & hosting plans"
                                    class="flex cursor-not-allowed items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-400">
                                    <i class="fa-solid fa-lock text-[10px]"></i> In Use
                                </button>`
                                : `<button type="button" data-action="delete" data-id="${icon.id}"
                                    class="flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                    <i class="fa-solid fa-trash-can text-[10px]"></i> Delete
                                </button>`}
                        </div>
                    </div>
                </div>`).join("");
        }

        function renderPagination(pagination) {
            const { total, per_page, current_page, last_page } = pagination;
            pageInfo.textContent = total === 0 ? "No icons" : `Showing ${(current_page - 1) * per_page + 1}–${Math.min(current_page * per_page, total)} of ${total} icons`;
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

        async function loadIcons() {
            setLoading(true);
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000);
            try {
                const listRes = await api(`/icons?page=${state.page}&per_page=${state.size}`, { signal: controller.signal });

                if (listRes && listRes.ok) {
                    state.data = listRes.data || [];
                    state.total = listRes.pagination.total;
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
                document.getElementById("errorMsg").textContent = "Could not load icons. Please try again.";
            } finally {
                clearTimeout(timeoutId);
            }
        }

        refreshBtn.addEventListener("click", loadIcons);
        retryBtn.addEventListener("click", loadIcons);
        pageSize.addEventListener("change", () => { state.size = Number(pageSize.value); state.page = 1; loadIcons(); });
        prevPage.addEventListener("click", () => { if (state.page > 1) { state.page--; loadIcons(); } });
        nextPage.addEventListener("click", () => { state.page++; loadIcons(); });
        pageNumbers.addEventListener("click", (e) => {
            const btn = e.target.closest("[data-page]");
            if (!btn) return;
            state.page = Number(btn.dataset.page);
            loadIcons();
        });

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("iconModal");
        const form = document.getElementById("iconForm");
        const formId = document.getElementById("formId");
        const formTitle = document.getElementById("formTitle");
        const formImage = document.getElementById("formImage");
        const formSortOrder = document.getElementById("formSortOrder");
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

        const openModal = (editMode = false, icon = null) => {
            form.reset();
            clearErrors();
            formSubmitBtn.disabled = false;
            setFormSpinner(false);
            hide(imagePreview);
            formId.value = "";
            document.getElementById("modalTitle").textContent = editMode ? "Edit Icon" : "Add Icon";
            formBtnText.textContent = editMode ? "Update Icon" : "Save Icon";
            imageRequired.style.display = editMode ? "none" : "inline";

            if (editMode && icon) {
                formId.value = icon.id;
                formTitle.value = icon.title || "";
                formSortOrder.value = icon.sort_order || "";
                if (icon.image) {
                    previewImg.src = icon.image;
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

        addIconBtn.addEventListener("click", () => openModal(false));
        emptyAddBtn.addEventListener("click", () => openModal(false));

        modal.addEventListener("click", (e) => { if (e.target.closest("[data-close-modal]")) closeModalFn(); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeModalFn(); });

        formImage.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => { previewImg.src = ev.target.result; show(imagePreview); };
                reader.readAsDataURL(file);
            } else {
                hide(imagePreview);
            }
        });

        // ── Validation ───────────────────────────────────────────
        function clearErrors() {
            ["errorTitle", "errorImage", "errorSortOrder"].forEach(id => {
                const el = document.getElementById(id);
                el.textContent = "";
                hide(el);
            });
        }

        function validateAll() {
            let valid = true;
            if (!formTitle.value.trim()) {
                document.getElementById("errorTitle").textContent = "Icon title is required.";
                show(document.getElementById("errorTitle"));
                valid = false;
            }
            const hasFile = formImage.files && formImage.files.length > 0;
            if (!formId.value && !hasFile) {
                document.getElementById("errorImage").textContent = "Icon image is required.";
                show(document.getElementById("errorImage"));
                valid = false;
            }
            return valid;
        }

        function showErrors(errors) {
            ["title", "image", "sort_order"].forEach((key) => {
                if (errors[key]) {
                    const id = "error" + key.split("_").map((p) => p.charAt(0).toUpperCase() + p.slice(1)).join("");
                    const el = document.getElementById(id);
                    if (el) {
                        el.textContent = errors[key][0];
                        show(el);
                    }
                }
            });
        }

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            clearErrors();
            if (!validateAll()) return;
            formSubmitBtn.disabled = true;
            setFormSpinner(true);
            formBtnText.textContent = "Saving...";

            const id = formId.value;
            const fd = new FormData();
            fd.append("title", formTitle.value.trim());
            if (formImage.files[0]) fd.append("image", formImage.files[0]);
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (id) fd.append("_method", "POST");

            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 60000);

            try {
                const url = id ? `/api/admin/icons/${id}` : "/api/admin/icons";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd, signal: controller.signal });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Icon saved.");
                closeModalFn();
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Icon" : "Save Icon";
                loadIcons();
            } catch (err) {
                const msg = err && err.name === "AbortError"
                    ? "Request timed out. Please try again."
                    : "Network error. Please try again.";
                showToast(msg, "error");
            } finally {
                clearTimeout(timeoutId);
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Icon" : "Save Icon";
            }
        });

        // ── Grid actions ──────────────────────────────────────────
        iconsGrid.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/icons/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this icon permanently?")) return;
                const res = await api(`/icons/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Icon deleted.");
                    await loadIcons();
                } else if (res) {
                    showToast(res.message || "Could not delete icon.", "error");
                }
            }
        });

        // ── Init ────────────────────────────────────────────────
        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(iconsGrid, {
                resource: "icons",
                reload: loadIcons,
                getOffset: () => (state.page - 1) * state.size,
            });
        });
        loadIcons();
    })();
    </script>
@endsection
