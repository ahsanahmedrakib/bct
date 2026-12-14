@extends('admin.layouts.admin')

@section('title', 'Admin Users | Admin Panel')
@section('pageTitle', 'Admin Users')
@section('pageSubtitle', 'Manage superadmin and admin accounts')

@section('content')
    <div data-admin-page class="space-y-6">

        {{-- Info banner --}}
        <div class="flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 px-5 py-4 text-sm text-blue-800">
            <i class="fa-solid fa-circle-info mt-0.5"></i>
            <p>
                Superadmins can add, update and delete admin users. Admins can add, update and view
                content but cannot delete anything, and can only update their own account details.
                Passwords can only ever be changed by the account owner.
            </p>
        </div>

        {{-- Stats row --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Admin Users</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fa-solid fa-users-gear"></i>
                    </span>
                </div>
                <p id="statTotal" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Superadmins</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                        <i class="fa-solid fa-crown"></i>
                    </span>
                </div>
                <p id="statSuper" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Admins</p>
                    <span class="flex size-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <i class="fa-solid fa-user"></i>
                    </span>
                </div>
                <p id="statAdmin" class="mt-2 text-2xl font-extrabold text-slate-900">—</p>
            </div>
        </div>

        {{-- Toolbar --}}
        <div
            class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Accounts</h2>
                <p class="mt-0.5 text-xs text-slate-500">Every superadmin and admin can sign in here.</p>
            </div>
            <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input id="searchInput" type="search" placeholder="Search name or email..."
                        class="w-full rounded-lg border border-slate-300 py-1.5 pl-8 pr-3 text-xs text-slate-700 placeholder:text-slate-400 focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue sm:w-56">
                </div>
                <button id="refreshBtn" type="button"
                    class="flex items-center justify-center gap-2 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    <i class="fa-solid fa-rotate"></i> Refresh
                </button>
                <button id="addAdminBtn" type="button"
                    class="hidden items-center justify-center gap-2 rounded-lg bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                    <i class="fa-solid fa-plus"></i> Add Admin
                </button>
            </div>
        </div>

        {{-- Loading state --}}
        <div id="loadingState" class="flex flex-col items-center justify-center py-16">
            <i class="fa-solid fa-circle-notch animate-spin text-3xl text-brand-blue"></i>
            <p class="mt-3 text-sm text-slate-500">Loading admin users...</p>
        </div>

        {{-- Empty state --}}
        <div id="emptyState" class="hidden flex-col items-center justify-center py-16">
            <i class="fa-solid fa-user-shield text-4xl text-slate-300"></i>
            <p class="mt-3 text-sm font-medium text-slate-500">No admin users found</p>
            <button id="emptyAddBtn" type="button"
                class="mt-4 hidden items-center gap-2 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                <i class="fa-solid fa-plus"></i> Add Your First Admin
            </button>
        </div>

        <div id="errorState" class="hidden flex-col items-center justify-center py-16">
            <i class="fa-solid fa-triangle-exclamation text-4xl text-red-300"></i>
            <p id="errorMsg" class="mt-3 text-sm font-medium text-red-600"></p>
            <button id="retryBtn" type="button"
                class="mt-4 flex items-center gap-2 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                <i class="fa-solid fa-rotate"></i> Try Again
            </button>
        </div>

        <div id="listWrap" class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">User</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Role</th>
                            <th class="px-4 py-3 font-semibold">Added</th>
                            <th class="px-4 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="adminsBody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
            <div class="flex flex-col items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 sm:flex-row"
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

    {{-- Modal --}}
    <div id="adminModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-5 lg:pl-[17rem]">
        <div class="absolute inset-0 bg-black/60" data-close-modal></div>
        <div class="relative z-10 w-full max-w-none rounded-xl bg-white p-6 shadow-2xl">
            <div class="mb-4 flex items-center justify-between">
                <h3 id="modalTitle" class="text-sm font-bold text-slate-900">Add Admin User</h3>
                <button type="button" data-close-modal
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="adminForm" class="space-y-4">
                <input type="hidden" id="formId">
                <div id="formError"
                    class="hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>
                <div>
                    <label for="formName" class="mb-1 block text-sm font-semibold text-slate-700">Name <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="formName"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                        placeholder="e.g. Jane Doe">
                    <p id="errorName" class="mt-1 hidden text-xs text-red-500"></p>
                </div>
                <div>
                    <label for="formEmail" class="mb-1 block text-sm font-semibold text-slate-700">Email <span
                            class="text-red-500">*</span></label>
                    <input type="email" id="formEmail"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                        placeholder="e.g. jane@bct.com">
                    <p id="errorEmail" class="mt-1 hidden text-xs text-red-500"></p>
                </div>
                <div id="roleWrap">
                    <label for="formRole" class="mb-1 block text-sm font-semibold text-slate-700">Role <span
                            class="text-red-500">*</span></label>
                    <select id="formRole"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue">
                        <option value="admin">Admin</option>
                        <option value="superadmin">Superadmin</option>
                    </select>
                    <p id="errorRole" class="mt-1 hidden text-xs text-red-500"></p>
                </div>
                <div id="passwordWrap" class="space-y-3">
                    <div>
                        <label for="formPassword" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                        <div class="relative">
                            <input type="password" id="formPassword" autocomplete="new-password"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 pr-10 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="At least 6 characters">
                            <button type="button" data-toggle-password="formPassword" aria-label="Show password"
                                class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-slate-400 transition hover:text-brand-blue focus:outline-none">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <p id="passwordHint" class="mt-1 hidden text-xs text-slate-500"></p>
                        <p id="errorPassword" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                    <div>
                        <label for="formPasswordConfirm" class="mb-1 block text-sm font-semibold text-slate-700">Confirm
                            Password</label>
                        <div class="relative">
                            <input type="password" id="formPasswordConfirm" autocomplete="new-password"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 pr-10 text-base focus:border-brand-blue focus:outline-none focus:ring-1 focus:ring-brand-blue"
                                placeholder="Repeat the password">
                            <button type="button" data-toggle-password="formPasswordConfirm" aria-label="Show password"
                                class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-slate-400 transition hover:text-brand-blue focus:outline-none">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <p id="errorPasswordConfirm" class="mt-1 hidden text-xs text-red-500"></p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-slate-200 pt-4">
                    <button type="button" data-close-modal
                        class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" id="adminSubmitBtn"
                        class="flex items-center gap-2 rounded-lg bg-brand-blue px-4 py-2 text-xs font-semibold text-white hover:bg-brand-hover">
                        <i id="adminSpinner" hidden class="fa-solid fa-circle-notch animate-spin"></i>
                        <span id="adminBtnText">Add Admin</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const TOKEN_KEY = 'bct_admin_token';
            const token = () => localStorage.getItem(TOKEN_KEY);
            const api = window.BctAdminApi || ((path, options = {}) => {
                const headers = { ...(options.headers || {}) };
                headers['Accept'] = 'application/json';
                if (token()) headers['Authorization'] = 'Bearer ' + token();
                return fetch('/api/admin' + path, { ...options, headers })
                    .then(async (res) => {
                        const data = await res.json().catch(() => ({}));
                        if (res.status === 401) {
                            localStorage.removeItem(TOKEN_KEY);
                            window.location.href = '/admin/login';
                            return null;
                        }
                        return { ok: res.ok, status: res.status, ...data };
                    });
            });

            const $ = (id) => document.getElementById(id);
            const state = { page: 1, size: 10, search: '', data: [], total: 0 };
            const me = { id: null, role: 'admin' };
            const isSuper = () => me.role === 'superadmin';

            const el = {
                loading: $('loadingState'), empty: $('emptyState'), error: $('errorState'),
                listWrap: $('listWrap'), body: $('adminsBody'), pageInfo: $('pageInfo'),
                pageSize: $('pageSize'), search: $('searchInput'),
                prev: $('prevPage'), next: $('nextPage'), pageNumbers: $('pageNumbers'),
                statTotal: $('statTotal'), statSuper: $('statSuper'), statAdmin: $('statAdmin'),
                errorMsg: $('errorMsg'), retry: $('retryBtn'), refresh: $('refreshBtn'),
                add: $('addAdminBtn'), emptyAdd: $('emptyAddBtn'),
                modal: $('adminModal'), form: $('adminForm'), formId: $('formId'),
                formError: $('formError'),
                name: $('formName'), email: $('formEmail'), role: $('formRole'),
                roleWrap: $('roleWrap'), passwordWrap: $('passwordWrap'),
                password: $('formPassword'), passwordConfirm: $('formPasswordConfirm'),
                passwordHint: $('passwordHint'),
                modalTitle: $('modalTitle'), submitBtn: $('adminSubmitBtn'),
                spinner: $('adminSpinner'), btnText: $('adminBtnText'),
            };

            const show = (e) => e && e.classList.remove('hidden');
            const hide = (e) => e && e.classList.add('hidden');

            function escapeHtml(s) {
                if (s === null || s === undefined) return '';
                return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
            }

            function formatDate(value) {
                if (!value) return '—';
                const d = new Date(value);
                if (isNaN(d.getTime())) return value;
                return d.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
            }

            function toast(message, type = 'success') {
                const container = $('toastContainer');
                if (!container) return;
                const colors = type === 'error'
                    ? 'border-red-200 bg-red-50 text-red-700'
                    : 'border-emerald-200 bg-emerald-50 text-emerald-700';
                const icon = type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check';
                const div = document.createElement('div');
                div.className = `flex items-center gap-2 rounded-lg border px-4 py-3 text-sm font-medium shadow-lg ${colors}`;
                div.innerHTML = `<i class="fa-solid ${icon}"></i><span>${escapeHtml(message)}</span>`;
                container.appendChild(div);
                setTimeout(() => {
                    div.style.opacity = '0';
                    div.style.transition = 'opacity 0.3s';
                    setTimeout(() => div.remove(), 300);
                }, 3200);
            }

            function roleBadge(role) {
                return role === 'superadmin'
                    ? '<span class="inline-flex items-center gap-1.5 rounded-full bg-purple-50 px-2.5 py-1 text-[11px] font-semibold text-purple-700"><i class="fa-solid fa-crown text-[10px]"></i>Superadmin</span>'
                    : '<span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700"><i class="fa-solid fa-user text-[10px]"></i>Admin</span>';
            }

            function renderRows() {
                if (!state.data.length) {
                    hide(el.listWrap); show(el.empty);
                    el.pageInfo.textContent = '';
                    return;
                }
                show(el.listWrap); hide(el.empty);
                el.body.innerHTML = state.data.map((a) => {
                    const initial = (a.name || '?').trim().charAt(0).toUpperCase() || '?';
                    const actions = [];
                    if (a.can_edit) {
                        actions.push(`
                            <button type="button" data-action="edit" data-id="${a.id}"
                                class="mr-1 inline-flex items-center gap-1.5 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>`);
                    }
                    if (a.can_delete) {
                        actions.push(`
                            <button type="button" data-action="delete" data-id="${a.id}"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-trash-can"></i> Delete
                            </button>`);
                    }
                    return `
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-blue/10 text-xs font-bold text-brand-blue">${escapeHtml(initial)}</span>
                                    <p class="truncate font-semibold text-slate-900">
                                        ${escapeHtml(a.name)}
                                        ${a.is_self ? '<span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">You</span>' : ''}
                                    </p>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">${escapeHtml(a.email)}</td>
                            <td class="px-4 py-3">${roleBadge(a.role)}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">${formatDate(a.created_at)}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                ${actions.length ? actions.join('') : '<span class="text-xs text-slate-400">—</span>'}
                            </td>
                        </tr>`;
                }).join('');
            }

            function renderPagination(pag) {
                if (!pag || !pag.total) {
                    el.prev.disabled = true; el.next.disabled = true;
                    el.pageInfo.textContent = 'No admin users';
                    el.pageNumbers.innerHTML = '';
                    return;
                }
                const { total, per_page, current_page, last_page } = pag;
                el.pageInfo.textContent = `Showing ${(current_page - 1) * per_page + 1}–${Math.min(current_page * per_page, total)} of ${total}`;
                el.prev.disabled = current_page <= 1;
                el.next.disabled = current_page >= last_page;
                let html = '';
                for (let i = 1; i <= last_page; i++) {
                    if (last_page > 7 && i > 2 && i < last_page - 1 && Math.abs(i - current_page) > 1) {
                        if (!html.includes('…')) html += '<span class="text-xs text-slate-400 px-1">…</span>';
                        continue;
                    }
                    html += `<button type="button" data-page="${i}"
                        class="size-8 rounded-lg text-xs font-semibold ${i === current_page ? 'bg-brand-blue text-white' : 'text-slate-600 hover:bg-slate-100'}">${i}</button>`;
                }
                el.pageNumbers.innerHTML = html;
            }

            async function loadSession() {
                const res = await api('/session');
                if (res && res.admin) {
                    me.id = res.admin.id;
                    me.role = res.admin.role || 'admin';
                }
                document.documentElement.dataset.adminRole = isSuper() ? 'superadmin' : 'admin';
                if (isSuper()) {
                    el.add.classList.remove('hidden');
                    el.add.classList.add('flex');
                    el.emptyAdd.classList.remove('hidden');
                    el.emptyAdd.classList.add('flex');
                }
            }

            async function load() {
                show(el.loading); hide(el.empty); hide(el.error); hide(el.listWrap);
                try {
                    const query = new URLSearchParams({ page: state.page, per_page: state.size });
                    if (state.search) query.set('search', state.search);
                    const res = await api('/admin-users?' + query.toString());
                    if (!res || res.status === 401) return;
                    if (!res.ok && !res.success) {
                        el.errorMsg.textContent = 'Could not load admin users. Please try again.';
                        show(el.error); hide(el.loading);
                        return;
                    }
                    state.data = res.data || [];
                    if (res.stats) {
                        el.statTotal.textContent = res.stats.total;
                        el.statSuper.textContent = res.stats.superadmins;
                        el.statAdmin.textContent = res.stats.admins;
                    }
                    renderRows();
                    renderPagination(res.pagination);
                    hide(el.loading);
                } catch (err) {
                    el.errorMsg.textContent = 'Network error. Please check your connection.';
                    show(el.error); hide(el.loading);
                }
            }

            function clearErrors() {
                hide(el.formError);
                ['Name', 'Email', 'Role', 'Password', 'PasswordConfirm'].forEach((k) => {
                    const e = $(`error${k}`), f = $(`form${k}`);
                    if (e) { e.textContent = ''; e.classList.add('hidden'); }
                    if (f) { f.classList.remove('border-red-400'); f.classList.add('border-slate-300'); }
                });
            }

            function showError(key, msg) {
                const e = $(`error${key}`), f = $(`form${key}`);
                if (e) { e.textContent = msg; e.classList.remove('hidden'); }
                if (f) { f.classList.add('border-red-400'); }
            }

            function validate() {
                let ok = true;
                if (!el.name.value.trim()) { showError('Name', 'Name is required.'); ok = false; }
                const email = el.email.value.trim();
                if (!email) { showError('Email', 'Email is required.'); ok = false; }
                else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('Email', 'Enter a valid email address.'); ok = false; }
                if (!el.passwordWrap.classList.contains('hidden')) {
                    const passwordRequired = el.password.required;
                    if (passwordRequired && !el.password.value) { showError('Password', 'Password is required.'); ok = false; }
                    else if (el.password.value && el.password.value.length < 6) { showError('Password', 'Password must be at least 6 characters.'); ok = false; }
                    if (el.password.value !== el.passwordConfirm.value) { showError('PasswordConfirm', 'Passwords do not match.'); ok = false; }
                }
                return ok;
            }

            function openModal(admin) {
                clearErrors();
                el.form.reset();
                const editing = !!admin;
                const editingSelf = editing && admin.id === me.id;
                el.formId.value = editing ? admin.id : '';
                el.modalTitle.textContent = editing ? (editingSelf ? 'Edit My Profile' : 'Edit Admin User') : 'Add Admin User';
                el.btnText.textContent = editing ? 'Save Changes' : 'Add Admin';
                el.name.value = editing ? admin.name : '';
                el.email.value = editing ? admin.email : '';

                if (isSuper() && !editingSelf) {
                    show(el.roleWrap);
                    el.role.value = editing ? admin.role : 'admin';
                } else {
                    hide(el.roleWrap);
                }

                if (!editing || editingSelf) {
                    show(el.passwordWrap);
                    el.password.required = !editing;
                    el.passwordConfirm.required = !editing;
                    if (editing) {
                        el.passwordHint.textContent = 'Leave both password fields blank to keep the current password.';
                        show(el.passwordHint);
                    } else {
                        hide(el.passwordHint);
                    }
                } else {
                    hide(el.passwordWrap);
                    el.password.required = false;
                    el.passwordConfirm.required = false;
                }

                el.modal.classList.remove('hidden');
                el.modal.classList.add('flex');
                el.name.focus();
            }

            function closeModal() {
                el.modal.classList.add('hidden');
                el.modal.classList.remove('flex');
            }

            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const input = $(btn.dataset.togglePassword);
                    if (!input) return;
                    const showPassword = input.type === 'password';
                    input.type = showPassword ? 'text' : 'password';
                    const icon = btn.querySelector('i');
                    icon.classList.toggle('fa-eye', !showPassword);
                    icon.classList.toggle('fa-eye-slash', showPassword);
                    input.focus();
                });
            });

            let searchTimer = null;
            el.search.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    state.search = el.search.value.trim();
                    state.page = 1;
                    load();
                }, 300);
            });

            el.refresh.addEventListener('click', () => load());
            el.retry.addEventListener('click', () => load());
            el.add.addEventListener('click', () => openModal());
            el.emptyAdd.addEventListener('click', () => openModal());
            el.modal.addEventListener('click', (e) => {
                if (e.target.closest('[data-close-modal]')) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModal();
            });

            el.body.addEventListener('click', async (e) => {
                const btn = e.target.closest('[data-action]');
                if (!btn) return;
                const { action, id } = btn.dataset;
                if (action === 'edit') {
                    const res = await api(`/admin-users/${id}`);
                    if (res && res.success && res.data) openModal(res.data);
                } else if (action === 'delete') {
                    if (!confirm('Delete this admin user permanently?')) return;
                    const res = await api(`/admin-users/${id}`, { method: 'DELETE' });
                    if (res && res.success) {
                        toast(res.message || 'Admin user deleted.');
                        if (state.data.length === 1 && state.page > 1) state.page--;
                        load();
                    } else if (res && res.message) {
                        toast(res.message, 'error');
                    }
                }
            });

            el.pageNumbers.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-page]');
                if (!btn) return;
                state.page = Number(btn.dataset.page);
                load();
            });
            el.pageSize.addEventListener('change', () => { state.size = Number(el.pageSize.value); state.page = 1; load(); });
            el.prev.addEventListener('click', () => { if (state.page > 1) { state.page--; load(); } });
            el.next.addEventListener('click', () => { state.page++; load(); });

            el.form.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearErrors();
                if (!validate()) return;
                const id = el.formId.value;
                el.submitBtn.disabled = true;
                el.spinner.hidden = false;
                el.btnText.textContent = 'Saving...';
                const payload = {
                    name: el.name.value.trim(),
                    email: el.email.value.trim(),
                };
                if (!el.roleWrap.classList.contains('hidden')) payload.role = el.role.value;
                if (!el.passwordWrap.classList.contains('hidden') && el.password.value) {
                    payload.password = el.password.value;
                }
                try {
                    const res = await api(id ? `/admin-users/${id}` : '/admin-users', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload),
                    });
                    if (res && res.success) {
                        closeModal();
                        toast(res.message || 'Saved.');
                        load();
                    } else if (res && res.errors) {
                        const map = { name: 'Name', email: 'Email', role: 'Role', password: 'Password' };
                        Object.keys(res.errors).forEach((k) => {
                            if (map[k]) showError(map[k], res.errors[k][0]);
                        });
                    } else if (res && res.message) {
                        el.formError.textContent = res.message;
                        show(el.formError);
                    }
                } catch (err) {
                    el.formError.textContent = 'Network error. Please try again.';
                    show(el.formError);
                }
                finally {
                    el.submitBtn.disabled = false;
                    el.spinner.hidden = true;
                    el.btnText.textContent = id ? 'Save Changes' : 'Add Admin';
                }
            });

            (async () => {
                await loadSession();
                load();
            })();
        })();
    </script>
@endsection
