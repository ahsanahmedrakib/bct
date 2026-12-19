@extends('admin.layouts.admin')

@section('title', 'FTP & Media Servers | Admin Panel')
@section('pageTitle', 'FTP & Media Servers')
@section('pageSubtitle', 'Manage the servers listed on the public /internet/ftp page')

@section('content')
    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Servers you add here appear on the public FTP &amp; Media Server page. When you have servers in the
            database, only your servers are shown — the default seed content is hidden.
        </div>

        {{-- Stats cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Servers</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-server"></i>
                    </span>
                </div>
                <p id="statTotal" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">FTP Servers</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-hard-drive"></i>
                    </span>
                </div>
                <p id="statFtp" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">TV Servers</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-tv"></i>
                    </span>
                </div>
                <p id="statTv" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
        </div>

        {{-- Servers list --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your FTP &amp; Media Servers</h2>
                <div class="flex items-center gap-2">
                    <button id="refreshBtn" type="button"
                        class="flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <i class="fa-solid fa-rotate"></i> Refresh
                    </button>
                    <button id="addServerBtn" type="button"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i class="fa-solid fa-plus"></i> Add Server
                    </button>
                </div>
            </div>

            {{-- Loading state --}}
            <div id="loadingState" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading servers...</p>
            </div>

            {{-- Empty state --}}
            <div id="emptyState" data-display="flex" class="hidden flex-col items-center justify-center py-16">
                <i class="fa-solid fa-server text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No servers added yet</p>
                <button id="emptyAddBtn" type="button"
                    class="mt-4 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus mr-1"></i> Add Your First Server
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

            {{-- Servers grid --}}
            <div id="gridWrap" class="hidden p-5">
                <div id="serversGrid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"></div>
            </div>
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    <div id="serverModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-68">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Server</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Servers are grouped by type on the public page</p>
                </div>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="serverForm" class="max-h-[75vh] overflow-y-auto px-5 py-4">
                <input type="hidden" id="formId">
                <div class="space-y-4">
                    <div>
                        <label for="formName" class="mb-1 block text-sm font-semibold text-slate-700">Server Name <span class="text-red-500">*</span></label>
                        <input type="text" id="formName"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. FTP-1">
                        <p id="errorName" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formUrl" class="mb-1 block text-sm font-semibold text-slate-700">Server URL <span class="text-red-500">*</span></label>
                        <input type="text" id="formUrl"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. http://10.10.10.3/">
                        <p class="mt-1 text-xs text-slate-400">Full link including http:// or https://</p>
                        <p id="errorUrl" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formType" class="mb-1 block text-sm font-semibold text-slate-700">Server Type <span class="text-red-500">*</span></label>
                        <select id="formType"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                            <option value="ftp">FTP Server</option>
                            <option value="tv">TV Server</option>
                        </select>
                        <p id="errorType" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formDescription" class="mb-1 block text-sm font-semibold text-slate-700">Description</label>
                        <textarea id="formDescription" rows="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="Optional short note shown on the card"></textarea>
                        <p id="errorDescription" class="mt-1 hidden text-xs text-red-500"></p>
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
                        <span id="formBtnText">Save Server</span>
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

        const typeMeta = (type) => {
            const map = {
                ftp: { label: "FTP Server", icon: "fa-hard-drive", badge: "bg-blue-50 text-blue-700" },
                tv: { label: "TV Server", icon: "fa-tv", badge: "bg-purple-50 text-purple-700" },
            };
            return map[type] || { label: type, icon: "fa-network-wired", badge: "bg-slate-100 text-slate-700" };
        };

        const loadingState = document.getElementById("loadingState");
        const emptyState = document.getElementById("emptyState");
        const errorState = document.getElementById("errorState");
        const gridWrap = document.getElementById("gridWrap");
        const serversGrid = document.getElementById("serversGrid");
        const refreshBtn = document.getElementById("refreshBtn");
        const retryBtn = document.getElementById("retryBtn");
        const addServerBtn = document.getElementById("addServerBtn");
        const emptyAddBtn = document.getElementById("emptyAddBtn");
        const statTotal = document.getElementById("statTotal");
        const statFtp = document.getElementById("statFtp");
        const statTv = document.getElementById("statTv");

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

            serversGrid.innerHTML = state.data.map((server) => {
                const meta = typeMeta(server.type);
                return `
                <div data-sort-id="${server.id}" class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-start justify-between gap-2">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <i class="fa-solid ${meta.icon}"></i>
                            </span>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold ${meta.badge}">${escapeHtml(meta.label)}</span>
                        </div>
                        <h3 class="mt-3 text-sm font-bold text-slate-900 truncate">${escapeHtml(server.name)}</h3>
                        <a href="${escapeHtml(server.url)}" target="_blank" rel="noopener noreferrer"
                            class="mt-1 truncate text-xs font-medium text-brand-blue hover:underline" title="${escapeHtml(server.url)}">${escapeHtml(server.url)}</a>
                        ${server.description ? `<p class="mt-1.5 line-clamp-2 text-xs text-slate-500">${escapeHtml(server.description)}</p>` : ""}
                        <div class="mt-auto flex items-center gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" data-action="edit" data-id="${server.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${server.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-trash-can text-[10px]"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>`;
            }).join("");
        }

        async function loadServers() {
            setLoading(true);
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000);
            try {
                const listRes = await api(`/ftp-servers`, { signal: controller.signal });

                if (listRes && listRes.ok) {
                    state.data = listRes.data || [];
                    statTotal.textContent = state.data.length;
                    statFtp.textContent = state.data.filter((s) => s.type === "ftp").length;
                    statTv.textContent = state.data.filter((s) => s.type === "tv").length;

                    renderGrid();
                    setLoading(false);
                } else {
                    throw new Error("Failed");
                }
            } catch (e) {
                setLoading(false);
                show(errorState);
                document.getElementById("errorMsg").textContent = "Could not load servers. Please try again.";
            } finally {
                clearTimeout(timeoutId);
            }
        }

        refreshBtn.addEventListener("click", loadServers);
        retryBtn.addEventListener("click", loadServers);

        // ── Modal / Form ─────────────────────────────────────────
        const modal = document.getElementById("serverModal");
        const form = document.getElementById("serverForm");
        const formId = document.getElementById("formId");
        const formName = document.getElementById("formName");
        const formUrl = document.getElementById("formUrl");
        const formType = document.getElementById("formType");
        const formDescription = document.getElementById("formDescription");
        const formSortOrder = document.getElementById("formSortOrder");
        const formSubmitBtn = document.getElementById("formSubmitBtn");
        const formBtnText = document.getElementById("formBtnText");
        const formSpinner = document.getElementById("formSpinner");

        const setFormSpinner = (on) => {
            formSpinner.classList.toggle("animate-spin", on);
            if (on) formSpinner.removeAttribute("hidden");
            else formSpinner.setAttribute("hidden", "");
        };

        const openModal = (editMode = false, server = null) => {
            form.reset();
            clearErrors();
            formSubmitBtn.disabled = false;
            setFormSpinner(false);
            formId.value = "";
            document.getElementById("modalTitle").textContent = editMode ? "Edit Server" : "Add Server";
            formBtnText.textContent = editMode ? "Update Server" : "Save Server";

            if (editMode && server) {
                formId.value = server.id;
                formName.value = server.name || "";
                formUrl.value = server.url || "";
                formType.value = server.type || "ftp";
                formDescription.value = server.description || "";
                formSortOrder.value = server.sort_order || "";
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

        addServerBtn.addEventListener("click", () => openModal(false));
        emptyAddBtn.addEventListener("click", () => openModal(false));

        modal.addEventListener("click", (e) => { if (e.target.closest("[data-close-modal]")) closeModalFn(); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeModalFn(); });

        // ── Validation ───────────────────────────────────────────
        const validationSchema = {
            name: { required: "Server name is required." },
            url: { required: "Server URL is required." },
            type: { required: "Server type is required." },
        };

        const fieldEls = { name: formName, url: formUrl, type: formType };
        const touched = { name: false, url: false, type: false };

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
            ["name", "url", "type"].forEach((key) => {
                if (!validateField(key)) valid = false;
            });
            return valid;
        }

        ["name", "url", "type"].forEach((key) => {
            fieldEls[key].addEventListener("blur", () => {
                touched[key] = true;
                validateField(key);
            });
            fieldEls[key].addEventListener("input", () => {
                if (touched[key]) validateField(key);
            });
        });

        function clearErrors() {
            ["errorName", "errorUrl", "errorType", "errorDescription", "errorSortOrder"].forEach(id => {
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
            ["name", "url", "type", "description", "sort_order"].forEach((key) => {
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
            fd.append("name", formName.value.trim());
            fd.append("url", formUrl.value.trim());
            fd.append("type", formType.value);
            fd.append("description", formDescription.value.trim());
            if (formSortOrder.value) fd.append("sort_order", formSortOrder.value);
            if (id) fd.append("_method", "POST");

            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000);

            try {
                const url = id ? `/api/admin/ftp-servers/${id}` : "/api/admin/ftp-servers";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd, signal: controller.signal });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showErrors(data.errors);
                    else showToast(data.message || "Something went wrong.", "error");
                    return;
                }

                showToast(data.message || "Server saved.");
                closeModalFn();
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Server" : "Save Server";
                loadServers();
            } catch (err) {
                const msg = err && err.name === "AbortError"
                    ? "Request timed out. Please try again."
                    : "Network error. Please try again.";
                showToast(msg, "error");
            } finally {
                clearTimeout(timeoutId);
                formSubmitBtn.disabled = false;
                setFormSpinner(false);
                formBtnText.textContent = id ? "Update Server" : "Save Server";
            }
        });

        // ── Grid actions ──────────────────────────────────────────
        serversGrid.addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const res = await api(`/ftp-servers/${id}`);
                if (res && res.ok) openModal(true, res.data);
            }

            if (action === "delete") {
                if (!confirm("Delete this server permanently?")) return;
                const res = await api(`/ftp-servers/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Server deleted.");
                    await loadServers();
                }
            }
        });

        // ── Init ────────────────────────────────────────────────
        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(serversGrid, {
                resource: "ftp-servers",
                reload: loadServers,
            });
        });
        loadServers();
    })();
    </script>
@endsection
