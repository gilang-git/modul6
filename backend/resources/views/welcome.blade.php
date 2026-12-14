<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REST API Perpustakaan - Codelab Modul 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        pre, code { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen">
    <!-- Header -->
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <span class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-500/20">📚</span>
                <div>
                    <h1 class="font-bold text-base text-white tracking-tight">Perpustakaan API Tester</h1>
                    <p class="text-xs text-slate-400">Codelab Modul 4 &bull; REST API Client</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="/api/members" target="_blank" class="text-xs bg-slate-800 hover:bg-slate-700 text-indigo-400 border border-slate-700 px-3 py-1.5 rounded-lg transition">
                    GET /api/members ↗
                </a>
                <a href="/api/books" target="_blank" class="text-xs bg-slate-800 hover:bg-slate-700 text-indigo-400 border border-slate-700 px-3 py-1.5 rounded-lg transition">
                    GET /api/books ↗
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Notification Banner -->
        <div id="toast" class="hidden rounded-xl p-4 border text-sm transition-all duration-300"></div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left 2 Cols: Data Lists & Action Panels -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Action Tabs -->
                <div class="bg-slate-800/60 border border-slate-800 rounded-2xl p-6 backdrop-blur">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-4">Aksi Codelab</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Form Tambah Buku -->
                        <div class="bg-slate-900/60 border border-slate-700/60 p-4 rounded-xl">
                            <h3 class="text-sm font-semibold text-white mb-2 flex items-center gap-2">
                                <span class="text-xs px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 font-mono">POST</span>
                                Tambah Buku
                            </h3>
                            <form id="formAddBook" class="space-y-3">
                                <input type="text" id="newBookTitle" placeholder="Judul Buku" required class="w-full text-xs bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-indigo-500">
                                <input type="text" id="newBookAuthor" placeholder="Nama Penulis" required class="w-full text-xs bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-indigo-500">
                                <button type="submit" class="w-full text-xs bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-2 rounded-lg transition">
                                    Simpan Buku
                                </button>
                            </form>
                        </div>

                        <!-- Form Pinjam Buku -->
                        <div class="bg-slate-900/60 border border-slate-700/60 p-4 rounded-xl">
                            <h3 class="text-sm font-semibold text-white mb-2 flex items-center gap-2">
                                <span class="text-xs px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-400 font-mono">POST</span>
                                Pinjam Buku (borrow-book)
                            </h3>
                            <form id="formBorrow" class="space-y-3">
                                <div>
                                    <label class="text-[11px] text-slate-400">Pilih Member:</label>
                                    <select id="borrowMemberId" class="w-full text-xs bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-indigo-500 mt-1"></select>
                                </div>
                                <div>
                                    <label class="text-[11px] text-slate-400">Pilih Buku Tersedia:</label>
                                    <select id="borrowBookId" class="w-full text-xs bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-indigo-500 mt-1"></select>
                                </div>
                                <button type="submit" class="w-full text-xs bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-2 rounded-lg transition">
                                    Proses Peminjaman
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Members Card -->
                <div class="bg-slate-800/60 border border-slate-800 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-semibold text-white">Daftar Anggota (Members)</h2>
                            <p class="text-xs text-slate-400">Endpoint: <code class="text-indigo-400">GET /api/members</code></p>
                        </div>
                        <button onclick="loadAll()" class="text-xs bg-slate-700 hover:bg-slate-600 px-3 py-1.5 rounded-lg text-slate-200 transition">
                            ↻ Refresh
                        </button>
                    </div>
                    <div id="membersList" class="space-y-3">
                        <div class="text-xs text-slate-500">Memuat data...</div>
                    </div>
                </div>

                <!-- Books Card -->
                <div class="bg-slate-800/60 border border-slate-800 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-semibold text-white">Daftar Buku (Books)</h2>
                            <p class="text-xs text-slate-400">Endpoint: <code class="text-indigo-400">GET /api/books</code></p>
                        </div>
                    </div>
                    <div id="booksList" class="divide-y divide-slate-700/60">
                        <div class="text-xs text-slate-500 py-3">Memuat data...</div>
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Live API Response Viewer (Postman style) -->
            <div class="space-y-4">
                <div class="bg-slate-800/60 border border-slate-800 rounded-2xl p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-semibold text-white">Live API Response</h2>
                        <span id="statusCodeBadge" class="text-xs font-mono px-2 py-0.5 rounded bg-slate-700 text-slate-300">Idle</span>
                    </div>
                    <div class="text-[11px] text-slate-400 mb-2 flex items-center justify-between">
                        <span id="lastEndpoint" class="truncate font-mono">-</span>
                        <span id="lastTime" class="text-slate-500">-</span>
                    </div>
                    <pre id="jsonViewer" class="bg-slate-950 text-emerald-400 p-4 rounded-xl text-xs overflow-x-auto max-h-[500px] border border-slate-800 leading-relaxed font-mono">// JSON response dari endpoint REST API akan muncul di sini</pre>
                </div>
            </div>

        </div>
    </main>

    <script>
        let membersData = [];
        let booksData = [];

        async function apiCall(method, url, body = null) {
            const timeStart = performance.now();
            const badge = document.getElementById('statusCodeBadge');
            const viewer = document.getElementById('jsonViewer');
            const ep = document.getElementById('lastEndpoint');
            const timeBadge = document.getElementById('lastTime');

            ep.textContent = `${method} ${url}`;

            try {
                const options = {
                    method: method,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                };
                if (body) options.body = JSON.stringify(body);

                const res = await fetch(url, options);
                const duration = Math.round(performance.now() - timeStart);
                const json = await res.json().catch(() => ({}));

                badge.textContent = `${res.status} ${res.statusText || ''}`;
                if (res.ok) {
                    badge.className = 'text-xs font-mono px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';
                } else {
                    badge.className = 'text-xs font-mono px-2 py-0.5 rounded bg-rose-500/20 text-rose-400 border border-rose-500/30';
                }
                timeBadge.textContent = `${duration}ms`;
                viewer.textContent = JSON.stringify(json, null, 2);

                return { status: res.status, ok: res.ok, data: json };
            } catch (err) {
                badge.textContent = 'ERR';
                badge.className = 'text-xs font-mono px-2 py-0.5 rounded bg-rose-500/20 text-rose-400 border border-rose-500/30';
                viewer.textContent = String(err);
                return { status: 0, ok: false, error: err };
            }
        }

        function showToast(msg, isSuccess = true) {
            const toast = document.getElementById('toast');
            toast.className = `rounded-xl p-4 border text-sm ${isSuccess ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30' : 'bg-rose-500/10 text-rose-300 border-rose-500/30'}`;
            toast.textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 4000);
        }

        async function loadAll() {
            const [mRes, bRes] = await Promise.all([
                fetch('/api/members', { headers: { 'Accept': 'application/json' } }),
                fetch('/api/books', { headers: { 'Accept': 'application/json' } })
            ]);

            const mJson = await mRes.json();
            const bJson = await bRes.json();

            membersData = mJson.data || [];
            booksData = bJson.data || [];

            renderMembers();
            renderBooks();
            updateSelects();
        }

        function renderMembers() {
            const container = document.getElementById('membersList');
            if (!membersData.length) {
                container.innerHTML = `<div class="text-xs text-slate-500">Belum ada member.</div>`;
                return;
            }

            container.innerHTML = membersData.map(m => {
                const books = m.books || [];
                return `
                    <div class="bg-slate-900/50 border border-slate-700/50 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs">#${m.id}</span>
                                <span class="font-semibold text-white text-sm">${m.name}</span>
                            </div>
                            <span class="text-xs text-slate-400 font-mono">${books.length} buku dipinjam</span>
                        </div>
                        <div class="space-y-1.5 pl-9">
                            ${books.length === 0 ? '<div class="text-xs text-slate-500 italic">Tidak sedang meminjam buku.</div>' : 
                                books.map(b => `
                                    <div class="flex items-center justify-between bg-slate-800/80 border border-slate-700/60 px-3 py-2 rounded-lg text-xs">
                                        <div>
                                            <span class="font-medium text-slate-200">"${b.title}"</span>
                                            <span class="text-slate-400"> &bull; ${b.author}</span>
                                        </div>
                                        <button onclick="returnBook(${m.id}, ${b.id})" class="text-[11px] bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 px-2.5 py-1 rounded transition">
                                            Kembalikan
                                        </button>
                                    </div>
                                `).join('')}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderBooks() {
            const container = document.getElementById('booksList');
            if (!booksData.length) {
                container.innerHTML = `<div class="text-xs text-slate-500 py-4">Belum ada buku. Tambahkan lewat form di atas.</div>`;
                return;
            }

            container.innerHTML = booksData.map(b => `
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-semibold text-slate-200">#${b.id} ${b.title}</div>
                        <div class="text-slate-400">Penulis: ${b.author}</div>
                    </div>
                    <div>
                        ${b.is_available 
                            ? '<span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-medium">Tersedia</span>'
                            : '<span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 font-medium">Dipinjam</span>'}
                    </div>
                </div>
            `).join('');
        }

        function updateSelects() {
            const mSelect = document.getElementById('borrowMemberId');
            mSelect.innerHTML = membersData.map(m => `<option value="${m.id}">${m.name} (ID: ${m.id})</option>`).join('');

            const bSelect = document.getElementById('borrowBookId');
            const availableBooks = booksData.filter(b => b.is_available);
            if (availableBooks.length === 0) {
                bSelect.innerHTML = `<option value="">-- Tidak ada buku tersedia --</option>`;
            } else {
                bSelect.innerHTML = availableBooks.map(b => `<option value="${b.id}">${b.title} (ID: ${b.id})</option>`).join('');
            }
        }

        // Form Tambah Buku
        document.getElementById('formAddBook').addEventListener('submit', async (e) => {
            e.preventDefault();
            const title = document.getElementById('newBookTitle').value.trim();
            const author = document.getElementById('newBookAuthor').value.trim();
            const res = await apiCall('POST', '/api/books', { title, author });
            if (res.ok) {
                showToast(`Buku "${title}" berhasil ditambahkan!`);
                document.getElementById('newBookTitle').value = '';
                document.getElementById('newBookAuthor').value = '';
                loadAll();
            } else {
                showToast(res.data.message || 'Gagal menambahkan buku', false);
            }
        });

        // Form Pinjam Buku
        document.getElementById('formBorrow').addEventListener('submit', async (e) => {
            e.preventDefault();
            const memberId = document.getElementById('borrowMemberId').value;
            const bookId = document.getElementById('borrowBookId').value;
            if (!bookId) return alert('Pilih buku yang tersedia');

            const res = await apiCall('POST', `/api/members/${memberId}/borrow-book`, { book_id: parseInt(bookId) });
            if (res.ok) {
                showToast(res.data.message || 'Buku berhasil dipinjam!');
                loadAll();
            } else {
                showToast(res.data.message || 'Peminjaman gagal', false);
            }
        });

        // Kembalikan Buku
        async function returnBook(memberId, bookId) {
            const res = await apiCall('PATCH', `/api/members/${memberId}/return-book/${bookId}`);
            if (res.ok) {
                showToast(res.data.message || 'Buku berhasil dikembalikan!');
                loadAll();
            } else {
                showToast(res.data.message || 'Pengembalian gagal', false);
            }
        }

        // Initial Load
        loadAll();
    </script>
</body>
</html>
