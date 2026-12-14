@extends('admin.layouts.admin')

@section('title', 'Footer | Admin Panel')
@section('pageTitle', 'Footer')
@section('pageSubtitle', 'Manage the content and links shown in the public footer')

@section('content')
    <div data-admin-page class="space-y-6">
        {{-- Info banner --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mr-1.5"></i>
            Everything shown in the public website footer is managed here. Update the text and contact details,
            then add, edit or remove the navigation and bottom-bar links.
        </div>

        {{-- Settings --}}
        <form id="footerSettingsForm" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Footer Content</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Text, contact details and social profiles.</p>
                </div>
                <button type="submit" id="settingsSaveBtn"
                    class="flex items-center gap-2 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i id="settingsSpinner" hidden class="fa-solid fa-circle-notch"></i>
                    <span id="settingsBtnText">Save Changes</span>
                </button>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 lg:grid-cols-2">
                <div class="lg:col-span-2">
                    <label for="sAbout" class="mb-1 block text-sm font-semibold text-slate-700">About Text</label>
                    <textarea id="sAbout" rows="3"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"></textarea>
                    <p id="errorAboutText" class="mt-1 hidden text-xs text-red-500"></p>
                </div>

                <div>
                    <label for="sEmail" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="text" id="sEmail"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                        placeholder="contact@bct.com.bd">
                    <p id="errorEmail" class="mt-1 hidden text-xs text-red-500"></p>
                </div>
                <div>
                    <label for="sCopyright" class="mb-1 block text-sm font-semibold text-slate-700">Copyright Text</label>
                    <input type="text" id="sCopyright"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                        placeholder="Bismillah Computer & Technology. All Rights Reserved">
                    <p id="errorCopyrightText" class="mt-1 hidden text-xs text-red-500"></p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-2">
                    <div>
                        <label for="sPhone1" class="mb-1 block text-sm font-semibold text-slate-700">Phone 1</label>
                        <input type="text" id="sPhone1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="+880 1972-721388">
                        <p id="errorPhone1" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="sPhone2" class="mb-1 block text-sm font-semibold text-slate-700">Phone 2</label>
                        <input type="text" id="sPhone2"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="+880 9666-777100">
                        <p id="errorPhone2" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                </div>

                <div>
                    <label for="sHeadOffice" class="mb-1 block text-sm font-semibold text-slate-700">Head Office Address</label>
                    <textarea id="sHeadOffice" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"></textarea>
                    <p id="errorHeadOfficeAddress" class="mt-1 hidden text-xs text-red-500"></p>
                </div>
                <div>
                    <label for="sBranchOffice" class="mb-1 block text-sm font-semibold text-slate-700">Branch Office Address</label>
                    <textarea id="sBranchOffice" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"></textarea>
                    <p id="errorBranchOfficeAddress" class="mt-1 hidden text-xs text-red-500"></p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 lg:col-span-2">
                    <h3 class="mb-3 text-sm font-bold text-slate-900">Social Profiles</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="sFacebook" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Facebook URL</label>
                            <input type="text" id="sFacebook"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="https://facebook.com/...">
                            <p id="errorFacebookUrl" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                        <div>
                            <label for="sTwitter" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">X / Twitter URL</label>
                            <input type="text" id="sTwitter"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="https://twitter.com/...">
                            <p id="errorTwitterUrl" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                        <div>
                            <label for="sLinkedin" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">LinkedIn URL</label>
                            <input type="text" id="sLinkedin"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="https://linkedin.com/...">
                            <p id="errorLinkedinUrl" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                        <div>
                            <label for="sInstagram" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Instagram URL</label>
                            <input type="text" id="sInstagram"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="https://instagram.com/...">
                            <p id="errorInstagramUrl" class="mt-1 hidden text-xs text-red-500"></p>
                        </div>
                    </div>
                </div>

            </div>
        </form>

        {{-- Footer navigation toggles --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Footer Navigation</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Toggle which mega menu items are shown in the footer navigation column.
                </p>
            </div>

            <div id="navLoading" class="flex flex-col items-center justify-center py-12">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading navigation...</p>
            </div>

            <div id="navWrap" class="hidden">
                <div id="navToggles" class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3"></div>
            </div>
        </div>

        {{-- Bottom bar links --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Bottom Bar Links</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Links shown next to the copyright line.</p>
                </div>
                <button id="addLinkBtn" type="button"
                    class="flex items-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus"></i> Add Link
                </button>
            </div>

            <div id="linksLoading" class="flex flex-col items-center justify-center py-16">
                <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
                <p class="mt-3 text-sm text-slate-500">Loading footer links...</p>
            </div>

            <div id="linksEmpty" class="hidden flex-col items-center justify-center py-16">
                <i class="fa-solid fa-link-slash text-4xl text-slate-300"></i>
                <p class="mt-3 text-sm font-medium text-slate-500">No bottom bar links added yet</p>
            </div>

            <div id="linksWrap" class="hidden overflow-x-auto">
                <table class="w-full min-w-140 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Label</th>
                            <th class="px-5 py-3 font-semibold">URL</th>
                            <th class="px-5 py-3 font-semibold">Order</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="linksTableBody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Link Modal --}}
    <div id="linkModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-[17rem]">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none overflow-hidden rounded-xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h3 id="linkModalTitle" class="text-sm font-bold text-slate-900">Add Footer Link</h3>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="linkForm" class="px-5 py-4">
                <input type="hidden" id="linkId">
                <div class="space-y-4">
                    <div>
                        <label for="linkLabel" class="mb-1 block text-sm font-semibold text-slate-700">Label <span class="text-red-500">*</span></label>
                        <input type="text" id="linkLabel"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. Internet">
                        <p id="errorLabel" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="linkUrl" class="mb-1 block text-sm font-semibold text-slate-700">URL <span class="text-red-500">*</span></label>
                        <input type="text" id="linkUrl"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                            placeholder="e.g. /internet">
                        <p id="errorUrl" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="linkSort" class="mb-1 block text-sm font-semibold text-slate-700">Sort Order</label>
                        <input type="number" id="linkSort" min="1"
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
                    <button type="submit" id="linkSubmitBtn"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i id="linkSpinner" hidden class="fa-solid fa-circle-notch"></i>
                        <span id="linkBtnText">Save Link</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (() => {
        const TOKEN_KEY = "bct_admin_token";
        const token = () => localStorage.getItem(TOKEN_KEY);

        const request = (path, options = {}) => {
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
        };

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

        const show = (el) => el && el.classList.remove("hidden");
        const hide = (el) => el && el.classList.add("hidden");

        const fields = {
            about_text: document.getElementById("sAbout"),
            email: document.getElementById("sEmail"),
            phone1: document.getElementById("sPhone1"),
            phone2: document.getElementById("sPhone2"),
            head_office_address: document.getElementById("sHeadOffice"),
            branch_office_address: document.getElementById("sBranchOffice"),
            facebook_url: document.getElementById("sFacebook"),
            twitter_url: document.getElementById("sTwitter"),
            linkedin_url: document.getElementById("sLinkedin"),
            instagram_url: document.getElementById("sInstagram"),
            copyright_text: document.getElementById("sCopyright"),
        };

        let navigationLinks = [];
        let bottomLinks = [];

        function renderNavigation() {
            const wrap = document.getElementById("navWrap");
            const toggles = document.getElementById("navToggles");

            show(wrap);
            toggles.innerHTML = navigationLinks.map((link) => `
                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-lg border border-slate-200 px-4 py-3 hover:bg-slate-50">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-800">${escapeHtml(link.label)}</span>
                        <span class="block truncate text-xs text-slate-400">${escapeHtml(link.url)}</span>
                    </span>
                    <input type="checkbox" data-nav-toggle data-id="${link.id}" ${link.is_visible ? "checked" : ""}
                        class="size-5 shrink-0 rounded border-slate-300 text-brand-blue focus:ring-brand-blue">
                </label>`).join("");
        }

        function renderLinks() {
            const body = document.getElementById("linksTableBody");
            const wrap = document.getElementById("linksWrap");
            const empty = document.getElementById("linksEmpty");

            if (!bottomLinks.length) {
                hide(wrap);
                show(empty);
                empty.classList.add("flex");
                return;
            }

            show(wrap);
            hide(empty);
            empty.classList.remove("flex");

            body.innerHTML = bottomLinks.map((link) => `
                <tr data-sort-id="${link.id}" class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-semibold text-slate-800">${escapeHtml(link.label)}</td>
                    <td class="px-5 py-3 text-slate-500"><span class="break-all">${escapeHtml(link.url)}</span></td>
                    <td class="px-5 py-3 text-slate-500">${escapeHtml(link.sort_order)}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" data-action="edit" data-id="${link.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${link.id}"
                                class="flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-trash-can text-[10px]"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>`).join("");
        }

        async function loadFooter() {
            show(document.getElementById("navLoading"));
            show(document.getElementById("linksLoading"));
            try {
                const res = await request("/footer");
                if (!res || !res.ok) throw new Error("Failed");

                const settings = res.settings || {};
                Object.keys(fields).forEach((key) => {
                    if (fields[key]) fields[key].value = settings[key] || "";
                });

                const links = res.links || [];
                navigationLinks = links.filter((link) => link.section === "navigation");
                bottomLinks = links.filter((link) => link.section === "bottom");

                hide(document.getElementById("navLoading"));
                hide(document.getElementById("linksLoading"));
                renderNavigation();
                renderLinks();
            } catch (e) {
                hide(document.getElementById("navLoading"));
                hide(document.getElementById("linksLoading"));
                showToast("Could not load footer settings.", "error");
            }
        }

        document.getElementById("navToggles").addEventListener("change", async (e) => {
            const checkbox = e.target.closest("[data-nav-toggle]");
            if (!checkbox) return;
            const id = checkbox.dataset.id;
            const visible = checkbox.checked;

            const fd = new FormData();
            fd.append("visible", visible ? "1" : "0");

            try {
                const res = await request(`/footer/navigation/${id}`, { method: "POST", body: fd });
                if (!res || !res.ok || !res.success) {
                    checkbox.checked = !visible;
                    showToast((res && res.message) || "Could not update footer navigation.", "error");
                    return;
                }
                showToast(res.message || "Footer navigation updated.");
            } catch (err) {
                checkbox.checked = !visible;
                showToast("Network error. Please try again.", "error");
            }
        });

        // ── Settings form ────────────────────────────────────────
        const settingsForm = document.getElementById("footerSettingsForm");
        const settingsBtn = document.getElementById("settingsSaveBtn");
        const settingsSpinner = document.getElementById("settingsSpinner");
        const settingsBtnText = document.getElementById("settingsBtnText");

        settingsForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            settingsBtn.disabled = true;
            settingsSpinner.removeAttribute("hidden");
            settingsSpinner.classList.add("animate-spin");
            settingsBtnText.textContent = "Saving...";

            const fd = new FormData();
            Object.keys(fields).forEach((key) => {
                fd.append(key, fields[key].value.trim());
            });

            try {
                const res = await request("/footer", { method: "POST", body: fd });
                if (!res || !res.ok || !res.success) {
                    if (res && res.errors) showToast(Object.values(res.errors)[0][0], "error");
                    else showToast((res && res.message) || "Could not save footer settings.", "error");
                    return;
                }
                showToast(res.message || "Footer settings updated.");
            } catch (err) {
                showToast("Network error. Please try again.", "error");
            } finally {
                settingsBtn.disabled = false;
                settingsSpinner.setAttribute("hidden", "");
                settingsSpinner.classList.remove("animate-spin");
                settingsBtnText.textContent = "Save Changes";
            }
        });

        // ── Links modal ─────────────────────────────────────────
        const modal = document.getElementById("linkModal");
        const linkForm = document.getElementById("linkForm");
        const linkId = document.getElementById("linkId");
        const linkLabel = document.getElementById("linkLabel");
        const linkUrl = document.getElementById("linkUrl");
        const linkSort = document.getElementById("linkSort");
        const linkSubmitBtn = document.getElementById("linkSubmitBtn");
        const linkSpinner = document.getElementById("linkSpinner");
        const linkBtnText = document.getElementById("linkBtnText");

        const clearLinkErrors = () => {
            ["Label", "Url", "SortOrder"].forEach((key) => {
                const el = document.getElementById("error" + key);
                if (el) { el.textContent = ""; hide(el); }
            });
        };

        const openLinkModal = (editMode = false, link = null) => {
            linkForm.reset();
            clearLinkErrors();
            linkId.value = "";
            linkSubmitBtn.disabled = false;
            linkSpinner.setAttribute("hidden", "");
            linkSpinner.classList.remove("animate-spin");
            document.getElementById("linkModalTitle").textContent = editMode ? "Edit Footer Link" : "Add Footer Link";
            linkBtnText.textContent = editMode ? "Update Link" : "Save Link";

            if (editMode && link) {
                linkId.value = link.id;
                linkLabel.value = link.label || "";
                linkUrl.value = link.url || "";
                linkSort.value = link.sort_order || "";
            }

            modal.classList.remove("hidden");
            modal.classList.add("flex");
            document.body.style.overflow = "hidden";
        };

        const closeLinkModal = () => {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
            document.body.style.overflow = "";
        };

        document.getElementById("addLinkBtn").addEventListener("click", () => openLinkModal(false));
        modal.addEventListener("click", (e) => { if (e.target.closest("[data-close-modal]")) closeLinkModal(); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeLinkModal(); });

        linkForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            clearLinkErrors();

            if (!linkLabel.value.trim()) {
                const el = document.getElementById("errorLabel");
                el.textContent = "Link label is required.";
                show(el);
                return;
            }
            if (!linkUrl.value.trim()) {
                const el = document.getElementById("errorUrl");
                el.textContent = "Link URL is required.";
                show(el);
                return;
            }

            const id = linkId.value;
            const fd = new FormData();
            fd.append("section", "bottom");
            fd.append("label", linkLabel.value.trim());
            fd.append("url", linkUrl.value.trim());
            if (linkSort.value) fd.append("sort_order", linkSort.value);
            if (id) fd.append("_method", "POST");

            linkSubmitBtn.disabled = true;
            linkSpinner.removeAttribute("hidden");
            linkSpinner.classList.add("animate-spin");
            linkBtnText.textContent = "Saving...";

            try {
                const url = id ? `/api/admin/footer/links/${id}` : "/api/admin/footer/links";
                const headers = { "Accept": "application/json" };
                if (token()) headers["Authorization"] = "Bearer " + token();

                const res = await fetch(url, { method: "POST", headers, body: fd });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.success) {
                    if (data.errors) showToast(Object.values(data.errors)[0][0], "error");
                    else showToast(data.message || "Could not save link.", "error");
                    return;
                }

                showToast(data.message || "Footer link saved.");
                closeLinkModal();
                loadFooter();
            } catch (err) {
                showToast("Network error. Please try again.", "error");
            } finally {
                linkSubmitBtn.disabled = false;
                linkSpinner.setAttribute("hidden", "");
                linkSpinner.classList.remove("animate-spin");
                linkBtnText.textContent = id ? "Update Link" : "Save Link";
            }
        });

        document.getElementById("linksTableBody").addEventListener("click", async (e) => {
            const btn = e.target.closest("[data-action]");
            if (!btn) return;
            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === "edit") {
                const link = bottomLinks.find((item) => String(item.id) === String(id));
                if (link) openLinkModal(true, link);
            }

            if (action === "delete") {
                if (!confirm("Delete this footer link?")) return;
                const res = await request(`/footer/links/${id}`, { method: "DELETE" });
                if (res && res.ok) {
                    showToast(res.message || "Footer link deleted.");
        document.addEventListener("DOMContentLoaded", () => {
            window.BctAdminSortable?.(document.getElementById("linksTableBody"), {
                resource: "footer-links",
                reload: loadFooter,
            });
        });

        loadFooter();
                }
            }
        });

        loadFooter();
    })();
    </script>
@endsection
