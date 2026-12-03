<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GajiKu - Salary & Expense Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes slideIn {
            from { transform: translateY(100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .toast-enter { animation: slideIn 0.3s ease-out forwards; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- HALAMAN 1: LOGIN & REGISTER -->
    <section id="authSection" class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-100 via-emerald-50/40 to-indigo-50/50">
        <div class="max-w-4xl w-full bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-5 bg-slate-900 text-white p-8 sm:p-10 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-slate-900 flex items-center justify-center shadow-lg mb-6">
                        <i class="ph-bold ph-wallet text-2xl"></i>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">GajiKu Tracker</h1>
                    <p class="text-slate-300 text-sm mt-3 leading-relaxed">
                        Platform pencatatan gaji bulanan dan kontrol pengeluaran pribadi berbasis Laravel API & Database.
                    </p>
                </div>
                <div class="space-y-4 mt-8 pt-8 border-t border-slate-800">
                    <div class="flex items-start gap-3">
                        <i class="ph-fill ph-users-three text-emerald-400 text-xl shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-xs font-bold text-white uppercase tracking-wider">Multi-User Database</p>
                            <p class="text-xs text-slate-400 mt-0.5">Siapa pun dapat membuat akun sendiri dan datanya tersimpan aman di database.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
                <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-100 rounded-2xl mb-6">
                    <button type="button" id="tabLoginBtn" onclick="switchAuthTab('login')" class="py-2.5 px-4 rounded-xl text-sm font-bold bg-white text-slate-900 shadow-sm transition">
                        Masuk (Login)
                    </button>
                    <button type="button" id="tabRegisterBtn" onclick="switchAuthTab('register')" class="py-2.5 px-4 rounded-xl text-sm font-bold text-slate-500 hover:text-slate-900 transition">
                        Daftar Akun Baru
                    </button>
                </div>

                <!-- FORM LOGIN -->
                <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Selamat Datang Kembali</h2>
                        <p class="text-xs text-slate-500 mt-1">Masuk menggunakan email dan kata sandi akun Anda.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <input type="email" id="loginEmail" required placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                        <input type="password" id="loginPassword" required placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <i class="ph-bold ph-sign-in text-lg"></i>
                        <span>Masuk ke Dashboard Saya</span>
                    </button>
                    <p class="text-xs text-slate-500 text-center">Belum punya akun? Klik tab <strong>Daftar Akun Baru</strong> di atas.</p>
                </form>

                <!-- FORM REGISTER -->
                <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-4 hidden">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Buat Akun Baru (Gratis)</h2>
                        <p class="text-xs text-slate-500 mt-1">Otomatis dibuatkan 5 kategori gaji & pengeluaran di database.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                        <input type="text" id="regName" required placeholder="Misal: Budi Santoso" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <input type="email" id="regEmail" required placeholder="budi@email.com" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Kata Sandi (Min. 6 Karakter)</label>
                        <input type="password" id="regPassword" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Ulangi Kata Sandi</label>
                        <input type="password" id="regPasswordConfirm" required minlength="6" placeholder="Ketik ulang kata sandi" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <i class="ph-bold ph-user-plus text-lg"></i>
                        <span>Daftar & Mulai Catat Gaji</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- HALAMAN 2: DASHBOARD PENGGUNA -->
    <div id="dashboardWrapper" class="hidden flex-1 flex-col">
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-sm">
                        <i class="ph-bold ph-wallet text-xl"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-slate-900 leading-tight">GajiKu Tracker</h1>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                    <div id="userAvatarInitials" class="w-8 h-8 rounded-full bg-slate-800 text-white flex items-center justify-center text-xs font-bold">U</div>
                    <div class="hidden md:block text-left">
                        <p id="userNameDisplay" class="text-xs font-bold text-slate-800 leading-none">User</p>
                        <p id="userEmailDisplay" class="text-[11px] text-slate-400 mt-0.5">user@email.com</p>
                    </div>
                    <button onclick="handleLogout()" class="ml-1 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold flex items-center gap-1 transition">
                        <i class="ph-bold ph-sign-out text-sm"></i>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Ringkasan Keuangan Pribadi</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Pantau total gaji masuk, pengeluaran, dan sisa saldo Anda setiap bulan.</p>
                </div>
                <div class="flex items-center gap-2">
                    <label for="monthFilter" class="text-xs font-semibold text-slate-500 uppercase">Periode:</label>
                    <input type="month" id="monthFilter" onchange="loadDashboardData()" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 text-sm font-semibold text-slate-800 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <span class="text-xs font-semibold uppercase text-slate-500">Total Gaji & Pemasukan</span>
                    <p id="totalIncomeDisplay" class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-3">Rp 0</p>
                </div>
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <span class="text-xs font-semibold uppercase text-slate-500">Total Pengeluaran</span>
                    <p id="totalExpenseDisplay" class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-3">Rp 0</p>
                    <p id="expenseRatioDisplay" class="text-xs text-slate-400 mt-1.5">0% dari total gaji terpakai</p>
                </div>
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 p-5 sm:p-6 rounded-2xl text-white shadow-md">
                    <span class="text-xs font-semibold uppercase text-slate-300">Sisa Gaji / Saldo Bersih</span>
                    <p id="remainingBalanceDisplay" class="text-2xl sm:text-3xl font-extrabold text-white mt-3">Rp 0</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h3 class="font-bold text-base sm:text-lg text-slate-900 mb-4">Catat Transaksi Baru</h3>
                        <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl mb-4">
                            <button type="button" id="btnTypeExpense" onclick="setTransactionType('expense')" class="py-2.5 px-3 rounded-lg text-sm font-semibold bg-white text-rose-600 shadow-sm">Pengeluaran</button>
                            <button type="button" id="btnTypeIncome" onclick="setTransactionType('income')" class="py-2.5 px-3 rounded-lg text-sm font-semibold text-slate-600">Gaji / Masuk</button>
                        </div>

                        <form id="transactionForm" onsubmit="handleAddTransaction(event)" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1.5">Kategori</label>
                                <select id="categoryInput" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm outline-none"></select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1.5">Nominal (Rp)</label>
                                <input type="number" id="amountInput" required min="1" placeholder="Contoh: 50000" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1.5">Tanggal</label>
                                <input type="date" id="dateInput" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1.5">Keterangan</label>
                                <input type="text" id="descInput" placeholder="Misal: Gaji Bulanan / Makan Siang" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm outline-none">
                            </div>
                            <button type="submit" id="submitBtn" class="w-full py-3 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm">Simpan Pengeluaran</button>
                        </form>
                    </div>

                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h3 class="font-bold text-base text-slate-900 mb-4">Rincian Pengeluaran per Kategori</h3>
                        <div id="categoryBreakdownList" class="space-y-4"></div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <h3 class="font-bold text-base sm:text-lg text-slate-900">Riwayat Gaji & Pengeluaran</h3>
                            <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
                                <button onclick="setHistoryFilter('all')" id="filterAll" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm">Semua</button>
                                <button onclick="setHistoryFilter('income')" id="filterIncome" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600">Gaji / Masuk</button>
                                <button onclick="setHistoryFilter('expense')" id="filterExpense" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600">Pengeluaran</button>
                            </div>
                        </div>
                        <div id="transactionList" class="divide-y divide-slate-100"></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 space-y-2"></div>

    <script>
        let authToken = localStorage.getItem('gajiku_token') || null;
        let currentUser = JSON.parse(localStorage.getItem('gajiku_user') || 'null');
        let userCategories = [];
        let currentTransactions = [];
        let currentFormType = 'expense';
        let currentHistoryFilter = 'all';

        const today = new Date();
        document.getElementById('monthFilter').value = today.toISOString().slice(0, 7);
        document.getElementById('dateInput').value = today.toISOString().slice(0, 10);

        async function apiFetch(url, options = {}) {
            const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json', ...(options.headers || {}) };
            if (authToken) headers['Authorization'] = `Bearer ${authToken}`;
            const response = await fetch(url, { ...options, headers });
            const data = await response.json();
            if (!response.ok) {
                const msg = data.message || Object.values(data.errors || {})[0]?.[0] || 'Terjadi kesalahan';
                throw new Error(msg);
            }
            return data;
        }

        function switchAuthTab(tab) {
            document.getElementById('loginForm').classList.toggle('hidden', tab !== 'login');
            document.getElementById('registerForm').classList.toggle('hidden', tab !== 'register');
            document.getElementById('tabLoginBtn').className = tab === 'login' ? 'py-2.5 px-4 rounded-xl text-sm font-bold bg-white text-slate-900 shadow-sm' : 'py-2.5 px-4 rounded-xl text-sm font-bold text-slate-500';
            document.getElementById('tabRegisterBtn').className = tab === 'register' ? 'py-2.5 px-4 rounded-xl text-sm font-bold bg-white text-slate-900 shadow-sm' : 'py-2.5 px-4 rounded-xl text-sm font-bold text-slate-500';
        }

        async function handleRegister(e) {
            e.preventDefault();
            try {
                const res = await apiFetch('/api/register', {
                    method: 'POST',
                    body: JSON.stringify({
                        name: document.getElementById('regName').value,
                        email: document.getElementById('regEmail').value,
                        password: document.getElementById('regPassword').value,
                        password_confirmation: document.getElementById('regPasswordConfirm').value
                    })
                });
                saveSessionAndEnter(res.access_token, res.user, res.message);
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        async function handleLogin(e) {
            e.preventDefault();
            try {
                const res = await apiFetch('/api/login', {
                    method: 'POST',
                    body: JSON.stringify({
                        email: document.getElementById('loginEmail').value,
                        password: document.getElementById('loginPassword').value
                    })
                });
                saveSessionAndEnter(res.access_token, res.user, res.message);
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        async function saveSessionAndEnter(token, user, msg) {
            authToken = token;
            currentUser = user;
            localStorage.setItem('gajiku_token', token);
            localStorage.setItem('gajiku_user', JSON.stringify(user));

            document.getElementById('userAvatarInitials').textContent = user.name.substring(0, 2).toUpperCase();
            document.getElementById('userNameDisplay').textContent = user.name;
            document.getElementById('userEmailDisplay').textContent = user.email;

            document.getElementById('authSection').classList.add('hidden');
            document.getElementById('dashboardWrapper').classList.remove('hidden');
            document.getElementById('dashboardWrapper').classList.add('flex');

            await loadCategories();
            setTransactionType('expense');
            await loadDashboardData();
            if (msg) showToast(msg, 'success');
        }

        async function handleLogout() {
            try { await apiFetch('/api/logout', { method: 'POST' }); } catch (_) {}
            authToken = null;
            currentUser = null;
            localStorage.removeItem('gajiku_token');
            localStorage.removeItem('gajiku_user');
            document.getElementById('dashboardWrapper').classList.add('hidden');
            document.getElementById('dashboardWrapper').classList.remove('flex');
            document.getElementById('authSection').classList.remove('hidden');
            showToast('Berhasil keluar dari akun.');
        }

        async function loadCategories() {
            const res = await apiFetch('/api/categories');
            userCategories = res.data;
        }

        function setTransactionType(type) {
            currentFormType = type;
            const btnExpense = document.getElementById('btnTypeExpense');
            const btnIncome = document.getElementById('btnTypeIncome');
            const submitBtn = document.getElementById('submitBtn');
            if (type === 'expense') {
                btnExpense.className = 'py-2.5 px-3 rounded-lg text-sm font-semibold bg-white text-rose-600 shadow-sm';
                btnIncome.className = 'py-2.5 px-3 rounded-lg text-sm font-semibold text-slate-600';
                submitBtn.className = 'w-full py-3 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm';
                submitBtn.textContent = 'Simpan Pengeluaran';
            } else {
                btnIncome.className = 'py-2.5 px-3 rounded-lg text-sm font-semibold bg-white text-emerald-600 shadow-sm';
                btnExpense.className = 'py-2.5 px-3 rounded-lg text-sm font-semibold text-slate-600';
                submitBtn.className = 'w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm';
                submitBtn.textContent = 'Simpan Gaji / Pemasukan';
            }
            const select = document.getElementById('categoryInput');
            select.innerHTML = userCategories.filter(c => c.type === type).map(c => `<option value="${c.id}">${c.name}</option>`).join('');
        }

        async function loadDashboardData() {
            const [year, month] = document.getElementById('monthFilter').value.split('-');
            const [summaryRes, txRes] = await Promise.all([
                apiFetch(`/api/summary?month=${month}&year=${year}`),
                apiFetch(`/api/transactions?month=${month}&year=${year}`)
            ]);

            const s = summaryRes.summary;
            const ratio = s.total_income > 0 ? Math.round((s.total_expense / s.total_income) * 100) : 0;
            document.getElementById('totalIncomeDisplay').textContent = formatRupiah(s.total_income);
            document.getElementById('totalExpenseDisplay').textContent = formatRupiah(s.total_expense);
            document.getElementById('remainingBalanceDisplay').textContent = formatRupiah(s.remaining_balance);
            document.getElementById('expenseRatioDisplay').textContent = `${ratio}% dari total gaji terpakai`;

            const expensesOnly = summaryRes.breakdown_by_category.filter(b => b.category_type === 'expense');
            const breakdownEl = document.getElementById('categoryBreakdownList');
            breakdownEl.innerHTML = expensesOnly.length === 0
                ? `<p class="text-sm text-slate-400 text-center py-4">Belum ada pengeluaran bulan ini.</p>`
                : expensesOnly.map(b => {
                    const pct = s.total_expense > 0 ? Math.round((b.total_amount / s.total_expense) * 100) : 0;
                    return `<div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span>${b.category_name}</span>
                            <span>${formatRupiah(b.total_amount)} (${pct}%)</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-600 rounded-full" style="width:${pct}%"></div>
                        </div>
                    </div>`;
                }).join('');

            currentTransactions = txRes.data;
            renderTransactions();
        }

        function renderTransactions() {
            const filtered = currentTransactions.filter(t => currentHistoryFilter === 'all' || t.category?.type === currentHistoryFilter);
            const listEl = document.getElementById('transactionList');
            listEl.innerHTML = filtered.length === 0
                ? `<p class="text-sm text-slate-400 text-center py-8">Belum ada catatan transaksi.</p>`
                : filtered.map(t => {
                    const isInc = t.category?.type === 'income';
                    return `<div class="py-3.5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">${t.description || t.category?.name}</p>
                            <p class="text-xs text-slate-500">${t.category?.name} • ${t.transaction_date}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold ${isInc ? 'text-emerald-600' : 'text-slate-900'}">${isInc ? '+' : '-'} ${formatRupiah(t.amount)}</span>
                            <button onclick="deleteTransaction(${t.id})" class="p-1.5 text-slate-400 hover:text-rose-600"><i class="ph-bold ph-trash"></i></button>
                        </div>
                    </div>`;
                }).join('');
        }

        async function handleAddTransaction(e) {
            e.preventDefault();
            try {
                const res = await apiFetch('/api/transactions', {
                    method: 'POST',
                    body: JSON.stringify({
                        category_id: document.getElementById('categoryInput').value,
                        amount: document.getElementById('amountInput').value,
                        transaction_date: document.getElementById('dateInput').value,
                        description: document.getElementById('descInput').value
                    })
                });
                document.getElementById('amountInput').value = '';
                document.getElementById('descInput').value = '';
                await loadDashboardData();
                showToast(res.message);
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        async function deleteTransaction(id) {
            try {
                await apiFetch(`/api/transactions/${id}`, { method: 'DELETE' });
                await loadDashboardData();
                showToast('Transaksi dihapus');
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        function setHistoryFilter(filter) {
            currentHistoryFilter = filter;
            ['All', 'Income', 'Expense'].forEach(k => {
                document.getElementById('filter' + k).className = k.toLowerCase() === filter
                    ? 'px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-900 shadow-sm'
                    : 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600';
            });
            renderTransactions();
        }

        function formatRupiah(n) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
        }

        function showToast(msg, type = 'success') {
            const el = document.createElement('div');
            el.className = `${type === 'success' ? 'bg-slate-900' : 'bg-rose-600'} text-white px-4 py-3 rounded-xl shadow-lg text-sm font-medium toast-enter`;
            el.textContent = msg;
            document.getElementById('toastContainer').appendChild(el);
            setTimeout(() => el.remove(), 3500);
        }

        if (authToken && currentUser) {
            saveSessionAndEnter(authToken, currentUser);
        }
    </script>
</body>
</html>