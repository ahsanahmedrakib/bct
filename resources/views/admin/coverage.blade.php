@extends('admin.layouts.admin')

@section('title', 'Coverage Areas | Admin Panel')
@section('pageTitle', 'Internet Coverage')
@section('pageSubtitle', 'Manage the areas listed on the public /internet/coverage page')

@section('content')
    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Areas you add here appear on the public Coverage page grouped by region. When you have areas in the
            database, only your areas are shown — the default seed content is hidden.
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Areas</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-location-dot"></i>
                    </span>
                </div>
                <p id="statTotal" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Regions</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-map"></i>
                    </span>
                </div>
                <p id="statRegions" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Coverage Status</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-signal"></i>
                    </span>
                </div>
                <p id="statStatus" class="mt-2 text-sm font-bold text-emerald-600">Available</p>
            </div>
        </div>

        {{-- Areas list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your Coverage Areas</h2>
                <div class="flex items-center gap-2">
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addAreaBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Area
                    </button>
                </div>
            </div>

            {{-- Loading state --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading coverage areas...</p>
            </div>

            {{-- Empty state --}}
            <div id="emptyState" data-display="flex" class="hidden flex-col items-center justify-center py-16">
                <i class="fa-solid fa-location-dot text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No coverage areas added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Area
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

            {{-- Areas grid --}}
            <div id="gridWrap" class="hidden p-5">
                <div id="areasGrid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"></div>
            </div>
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    <div id="areaModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Area</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Areas are grouped by region on the public page</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="areaForm" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div>
                        <label for="formRegion" class="mb-1 block text-sm font-semibold text-slate-700">Region <span class="text-red-500">*</span></label>
                        <input type="text" id="formRegion"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Dhaka">
                        <p class="mt-1 text-xs text-slate-400">e.g. Dhaka, Gazipur, Narayanganj</p>
                        <p id="errorRegion" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formName" class="mb-1 block text-sm font-semibold text-slate-700">Area Name <span class="text-red-500">*</span></label>
                        <input type="text" id="formName"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Uttara">
                        <p id="errorName" class="mt-1 hidden text-xs text-red-500"></p>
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
                        <span id="formBtnText">Save Area</span>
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
        const areasGrid = document.getElementById("areasGrid");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addAreaBtn = document.getElementById("addAreaBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statRegions = document.getElementById("statRegions");

        let state = { data: [] };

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

            areasGrid.innerHTML = state.data.map((area) => `
                <div data-sort-id="${area.id}" class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900 truncate">${escapeHtml(area.name)}</h3>
                            <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-semibold text-blue-700">${escapeHtml(area.region)}</span>
                        </div>
                        <p class="mt-1 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                            <i class="fa-solid fa-circle-check text-[10px]"></i> Available
                        </p>
                        <div class="mt-auto flex items-center gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" data-action="edit" data-id="${area.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${area.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-trash-can text-[10px]"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>`).join("");
        }

        async function loadAreas() {
            setLoading(true);
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000);
            try {
                const listRes = await api(`/coverage`, { signal: controller.signal });

                if (listRes && listRes.ok) {
                    state.data = listRes.data || [];
                    statTotal.textContent = state.data.length;
                    statRegions.textContent = [...new Set(state.data.map((a) => a.region))].length;

                    renderGrid();
                    setLoading(false);
                } else {
                    throw new Error("Failed");
                }
            } catch (e) {
                setLoading(false);
                show(errorState);
                document.getElementById("errorMsg").textContent = "Could not load coverage areas. Please try again.";
            } finally {
                clearTimeout(timeoutId);
            }
        }

        refreshBtn.addEventListener("click", loadAreas);
        retryBtn.addEventListener("click", loadAreas);

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("areaModal");
        const form = document.getElementById("areaForm");
        const formId = document.getElementById("formId");
        const formRegion = document.getElementById("formRegion");
        const formName = document.getElementById("formName");
        const formSortOrder = document.getElementById("formSortOrder");
        const formSubmitBtn = document.getElementById("formSubmitBtn");
        const formBtnText = document.getElementById("formBtnText");
        const formSpinner = document.getElementById("formSpinner");

        const setFormSpinner = (on) => {
            formSpinner.classList.toggle("animate-spin", on);
            if (on) formSpinner.removeAttribute("hidden");
            else formSpinner.setAttribute("hidden", "");
        };

        const openModal = (editMode = false, area = null) => {
            form.reset();
            clearErrors();
            formSubmitBtn.disabled = false;
            setFormSpinner(false);
            formId.value = "";
            document.getElementById("modalTitle").textContent = editMode ? "Edit Area" : "Add Area";
            formBtnText.textContent = editMode ? "Update Area" : "Save Area";

            if (editMode && area) {
                formId.value = area.id;
                formRegion.value = area.region || "";
                formName.value = area.name || "";
                formSortOrder.value = area.sort_order || "";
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

        addAreaBtn.addEventListener("click", () => openModal(false));
        emptyAddBtn.addEventListener("click", () => openModal(false));

        modal.addEventListener("click", (e) => { if (e.target.closest("[data-close-modal]")) closeModalFn(); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeModalFn(); });

        // ── Validation ───────────────────────────────────────────
        const validationSchema = {
            region: { required: "Region is required." },
            name: { required: "Area name is required." },
        };

        const fieldEls = { region: formRegion, name: formName };
        const touched = { region: false, name: false };

        const errorEl = (key) =>
            document.getElementById("error" + key.charAt(0).toUpperCase() + key.slice(1));

        function validateField(key) {
            const el = errorEl(key);
            const input = fieldEls[key];
            const value = (input.value || "").trim();
            if (!value) {
                el.textContent = validationSchema[key].required;
                show(el);
                input.classList.add("border-red-400", "focus:border-red-400", "focus:ring-red-400");
                input.classList.remove("border-slate-300", "focus:border-brand-blue", "focus:ring-brand-blue");
                return false;
            }
            el.textContent = "";
            hide(el);
            input.classList.remove("border-red-400", "focus:border-red-400", "focus:ring-red-400");
            input.classList.add("border-slate-300", "focus:border-brand-blue", "focus:ring-brand-blue");
            return true;
        }

        function validateAll() {
            let valid = true;
            ["region", "name"].forEach((key) => {
                if (!validateField(key)) valid = false;
            });
            return valid;
        }

        ["region", "name"].forEach((key) => {
            fieldEls[key].addEventListener("blur", () => {
                touched[key] = true;
                validateField(key);
            });
            fieldEls[key].addEventListener("input", () => {
                if (touched[key]) validateField(key);
            });
        });

        function clearErrors() {
            ["errorRegion", "errorName", "errorSortOrder"].forEach(id => {
                const el = document.getElementById(id);
                el.textContent = "";
                hide(el);
            });
            Object.keys(fieldEls).forEach((key) => {
                const input = fieldEls[key];
                input.classList.remove("border-red-400", "focus:border-red-400", "focus:ring-red-400");
                input.classList.add("border-slate-300", "focus:border-brand-blue", "focus:ring-brand-blue");
            });
        }

        function showErrors(errors) {
            ["region", "name", "sort_order"].forEach((key) => {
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
            fd.append("region", formRegion.value.trim());
            fd.append("name", formName.value.trim());
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (id) fd.append("_method", "POST");

            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000);

            try {
                const url = id ? `/api/admin/coverage/${id}` : "/api/admin/coverage";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd, signal: controller.signal });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Coverage area saved.");
                closeModalFn();
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Area" : "Save Area";
                loadAreas();
            } catch (err) {
                const msg = err && err.name === "AbortError"
                    ? "Request timed out. Please try again."
                    : "Network error. Please try again.";
                showToast(msg, "error");
            } finally {
                clearTimeout(timeoutId);
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Area" : "Save Area";
            }
        });

        // ── Grid actions ──────────────────────────────────────────
        areasGrid.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/coverage/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this coverage area permanently?")) return;
                const res = await api(`/coverage/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Coverage area deleted.");
                    await loadAreas();
                }
            }
        });

        // ── Init ────────────────────────────────────────────────
        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(areasGrid, {
                resource: "coverage",
                reload: loadAreas,
            });
        });
        loadAreas();
    })();
    </script>
@endsection
