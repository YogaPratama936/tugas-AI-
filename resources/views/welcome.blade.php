<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Perpustakaan Digital</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        /* Animasi khusus saat buku berhasil dipinjam */
        @keyframes pulse-success {
            0% { transform: scale(1); background-color: rgba(16, 185, 129, 0.2); }
            50% { transform: scale(1.02); background-color: rgba(16, 185, 129, 0.5); }
            100% { transform: scale(1); background-color: transparent; }
        }
        .animate-borrow {
            animation: pulse-success 0.8s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen font-sans relative">

    <div id="toast" class="fixed bottom-5 right-5 bg-emerald-600 text-white px-6 py-3 rounded-xl shadow-2xl transition-all duration-300 transform translate-y-20 opacity-0 pointer-events-none z-50 font-semibold flex items-center gap-2">
        <span>🎉</span> <span id="toast-message">Aksi berhasil!</span>
    </div>

    <nav class="bg-gray-800 border-b border-gray-700 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📚</span>
                        <span class="text-xl font-bold tracking-wider text-emerald-400">PustakaModern v13</span>
                    </div>
                    <div class="flex gap-2 bg-gray-900 p-1 rounded-lg border border-gray-700">
                        <button onclick="switchTab('katalog')" id="tab-katalog" class="px-4 py-1.5 text-sm font-medium rounded-md transition cursor-pointer bg-emerald-600 text-white">
                            📖 Katalog Buku
                        </button>
                        <button onclick="switchTab('admin')" id="tab-admin" class="px-4 py-1.5 text-sm font-medium rounded-md transition cursor-pointer text-gray-400 hover:text-white">
                            ⚙️ Dashboard Admin
                        </button>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button onclick="openModal()" class="px-4 py-2 text-sm font-medium bg-emerald-600 hover:bg-emerald-500 rounded-lg transition shadow-md cursor-pointer">+ Tambah Buku Baru</button>
                </div>
            </div>
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">
        <div class="bg-gradient-to-r from-emerald-900 to-gray-800 rounded-2xl p-8 border border-emerald-800/50 shadow-xl">
            <h1 id="page-title" class="text-4xl font-extrabold text-white mb-2">Selamat Datang di Dashboard Perpustakaan</h1>
            <p id="page-desc" class="text-gray-300 max-w-2xl text-lg">Sistem sirkulasi backend berbasis API mandiri dengan Laravel 13, SQLite, dan Queue Processing.</p>
        </div>
    </header>

    <div id="section-katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700">
                <p class="text-sm font-medium text-gray-400 uppercase">Total Koleksi Buku</p>
                <p class="text-3xl font-bold text-emerald-400 mt-2">Aktif</p>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700">
                <p class="text-sm font-medium text-gray-400 uppercase">Sistem Database</p>
                <p class="text-3xl font-bold text-blue-400 mt-2">SQLite 3</p>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700">
                <p class="text-sm font-medium text-gray-400 uppercase">Framework Engine</p>
                <p class="text-3xl font-bold text-purple-400 mt-2">Laravel 13.x</p>
            </div>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden shadow-lg">
            <div class="px-6 py-4 border-b border-gray-700 bg-gray-800/50 flex justify-between items-center">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">📑 Koleksi Buku Saat Ini</h2>
                <button onclick="fetchBooks()" class="text-xs bg-gray-700 hover:bg-gray-600 px-3 py-1.5 rounded-md font-medium transition flex items-center gap-1 cursor-pointer">🔄 Refresh Data</button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-700/50 text-gray-300 text-sm uppercase tracking-wider">
                            <th class="p-4 font-semibold">ID</th>
                            <th class="p-4 font-semibold">Judul Buku</th>
                            <th class="p-4 font-semibold">Penulis</th>
                            <th class="p-4 font-semibold">Nomor ISBN</th>
                            <th class="p-4 font-semibold text-center">Sisa Stok</th>
                            <th class="p-4 font-semibold text-center">Aksi Peminjaman</th>
                        </tr>
                    </thead>
                    <tbody id="book-table-body" class="divide-y divide-gray-700 text-sm">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="section-admin" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 hidden">
        <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden shadow-lg">
            <div class="px-6 py-4 border-b border-gray-700 bg-gray-800/50 flex justify-between items-center">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">⏳ Log Riwayat Peminjaman Buku</h2>
                <button onclick="fetchHistory()" class="text-xs bg-gray-700 hover:bg-gray-600 px-3 py-1.5 rounded-md font-medium transition flex items-center gap-1 cursor-pointer">🔄 Refresh Riwayat</button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-700/50 text-gray-300 text-sm uppercase tracking-wider">
                            <th class="p-4 font-semibold">ID Transaksi</th>
                            <th class="p-4 font-semibold">ID Buku</th>
                            <th class="p-4 font-semibold">Nama Peminjam</th>
                            <th class="p-4 font-semibold">Tanggal Pinjam</th>
                            <th class="p-4 font-semibold">Tanggal Kembali</th>
                            <th class="p-4 font-semibold text-center">Status / Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="history-table-body" class="divide-y divide-gray-700 text-sm">
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">Memuat data riwayat dari database...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modal-add-book" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 z-50">
        <div class="bg-gray-800 border border-gray-700 rounded-2xl w-full max-w-md p-6 shadow-2xl transform scale-95 transition-all duration-300">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-white">➕ Pendaftaran Buku Baru</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white text-2xl cursor-pointer">&times;</button>
            </div>
            <form id="form-book" onsubmit="saveBook(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Judul Buku</label>
                    <input type="text" id="input-title" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Penulis / Pengarang</label>
                    <input type="text" id="input-author" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Nomor ISBN</label>
                    <input type="text" id="input-isbn" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500" placeholder="Contoh: 978-602-...">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase mb-1">Jumlah Stok Awal</label>
                    <input type="number" id="input-stock" min="1" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500" value="5">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm bg-gray-700 hover:bg-gray-600 rounded-lg transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg transition font-semibold cursor-pointer">Simpan Ke Sistem</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 py-6 border-t border-gray-800 text-center text-sm text-gray-500">
        &copy; 2026 Perpustakaan Digital App. Dibuat oleh <strong>Yoga Pratama</strong> untuk Tugas Praktikum.
    </footer>

    <script>
        // Fungsi Pindah Halaman Tab Menu
        function switchTab(tab) {
            const tabKatalog = document.getElementById('tab-katalog');
            const tabAdmin = document.getElementById('tab-admin');
            const secKatalog = document.getElementById('section-katalog');
            const secAdmin = document.getElementById('section-admin');
            const title = document.getElementById('page-title');
            const desc = document.getElementById('page-desc');

            if (tab === 'katalog') {
                tabKatalog.className = "px-4 py-1.5 text-sm font-medium rounded-md transition cursor-pointer bg-emerald-600 text-white";
                tabAdmin.className = "px-4 py-1.5 text-sm font-medium rounded-md transition cursor-pointer text-gray-400 hover:text-white";
                secKatalog.classList.remove('hidden');
                secAdmin.classList.add('hidden');
                title.innerText = "Selamat Datang di Dashboard Perpustakaan";
                desc.innerText = "Sistem sirkulasi backend berbasis API mandiri dengan Laravel 13, SQLite, dan Queue Processing.";
                fetchBooks();
            } else {
                tabAdmin.className = "px-4 py-1.5 text-sm font-medium rounded-md transition cursor-pointer bg-emerald-600 text-white";
                tabKatalog.className = "px-4 py-1.5 text-sm font-medium rounded-md transition cursor-pointer text-gray-400 hover:text-white";
                secAdmin.classList.remove('hidden');
                secKatalog.classList.add('hidden');
                title.innerText = "Panel Kontrol Admin Perpustakaan";
                desc.innerText = "Memantau semua log aktivitas masuk dan keluar sirkulasi buku perpustakaan secara live.";
                fetchHistory();
            }
        }

        // Membuka & Menutup Modal Pop-up Form
        function openModal() {
            const modal = document.getElementById('modal-add-book');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.querySelector('div').classList.remove('scale-95');
        }
        function closeModal() {
            const modal = document.getElementById('modal-add-book');
            modal.classList.add('opacity-0', 'pointer-events-none');
            modal.querySelector('div').classList.add('scale-95');
            document.getElementById('form-book').reset();
        }

        // Tampilan Notifikasi Toast Pop-up
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-message').innerText = message;
            toast.classList.remove('opacity-0', 'translate-y-20', 'pointer-events-none');
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-20', 'pointer-events-none');
            }, 3000);
        }

        // Ambil data buku dari API utama
        async function fetchBooks() {
            const tbody = document.getElementById('book-table-body');
            try {
                const response = await fetch('/books');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    tbody.innerHTML = '';
                    result.data.forEach(book => {
                        tbody.innerHTML += `
                            <tr id="book-row-${book.id}" class="transition duration-300 hover:bg-gray-800/50">
                                <td class="p-4 font-mono text-emerald-400">${book.id}</td>
                                <td class="p-4 font-semibold text-white">${book.title}</td>
                                <td class="p-4 text-gray-300">${book.author}</td>
                                <td class="p-4 font-mono text-gray-400">${book.isbn}</td>
                                <td class="p-4 text-center">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full ${book.stock > 0 ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-red-950 text-red-400 border border-red-800'}">
                                        ${book.stock} Ekspl
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <button onclick="borrowBookDirect(${book.id})" ${book.stock < 1 ? 'disabled' : ''} class="px-3 py-1 text-xs font-semibold rounded-md transition ${book.stock > 0 ? 'bg-blue-600 hover:bg-blue-500 text-white cursor-pointer' : 'bg-gray-700 text-gray-500 cursor-not-allowed'}">
                                        ${book.stock > 0 ? '⚡ Pinjam Buku' : '❌ Habis'}
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    tbody.innerHTML = `<tr><td colspan="6" class="p-8 text-center text-gray-400">❌ Belum ada koleksi buku di database.</td></tr>`;
                }
            } catch (error) {
                tbody.innerHTML = `<tr><td colspan="6" class="p-8 text-center text-red-400">⚠️ Gagal memuat data dari server API.</td></tr>`;
            }
        }

        // AMBIL DATA RIWAYAT PEMINJAMAN DARI DATABASE ASLI + TOMBOL AKSI PENGEMBALIAN
        async function fetchHistory() {
            const tbody = document.getElementById('history-table-body');
            try {
                const response = await fetch('/borrow-history');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    tbody.innerHTML = ''; // Bersihkan loader "Memuat data..."
                    
                    result.data.forEach(log => {
                        const tglKembali = log.return_date ? log.return_date : '-';
                        
                        // Logika kondisional tombol kembalikan berdasarkan status sirkulasi
                        let statusAction = '';
                        if (log.status === 'borrowed') {
                            statusAction = `
                                <div class="flex flex-col items-center gap-1.5">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-950 text-blue-400 border border-blue-800 uppercase">
                                        ${log.status}
                                    </span>
                                    <button onclick="returnBookDirect(${log.id})" class="px-2 py-0.5 text-[10px] font-semibold bg-amber-600 hover:bg-amber-500 text-white rounded transition cursor-pointer">
                                        🔄 Kembalikan
                                    </button>
                                </div>
                            `;
                        } else {
                            statusAction = `
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-950 text-emerald-400 border border-emerald-800 uppercase">
                                    ${log.status}
                                </span>
                            `;
                        }

                        tbody.innerHTML += `
                            <tr class="hover:bg-gray-700/30 transition border-b border-gray-700/50">
                                <td class="p-4 font-mono text-blue-400">TRX-00${log.id}</td>
                                <td class="p-4 font-mono text-gray-400">#${log.book_id}</td>
                                <td class="p-4 font-semibold text-white">${log.borrower_name}</td>
                                <td class="p-4 text-gray-300">${log.borrow_date}</td>
                                <td class="p-4 text-gray-300">${tglKembali}</td>
                                <td class="p-4 text-center flex items-center justify-center min-h-[72px]">
                                    ${statusAction}
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    tbody.innerHTML = `<tr><td colspan="6" class="p-8 text-center text-gray-400">❌ Belum ada catatan riwayat peminjaman di database.</td></tr>`;
                }
            } catch (error) {
                tbody.innerHTML = `<tr><td colspan="6" class="p-8 text-center text-red-400">⚠️ Gagal memuat log riwayat dari database SQLite.</td></tr>`;
            }
        }

        // FUNGSI AKSI LANGSUNG UNTUK MENGEMBALIKAN BUKU VIA AJAX
        async function returnBookDirect(borrowId) {
            if (!confirm("Apakah Anda yakin buku ini sudah dikembalikan?")) return;

            try {
                const response = await fetch(`/return/${borrowId}`, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });
                const result = await response.json();

                if (result.success) {
                    showToast("Buku berhasil dikembalikan! Stok bertambah.");
                    fetchHistory(); // Segarkan riwayat dashboard admin secara asinkron
                } else {
                    showToast("Gagal memproses pengembalian buku.");
                }
            } catch (error) {
                showToast("Terjadi kesalahan koneksi jaringan backend.");
            }
        }

        // Simpan Buku Baru via Form Ajax (CREATE)
        async function saveBook(event) {
            event.preventDefault();
            const payload = {
                title: document.getElementById('input-title').value,
                author: document.getElementById('input-author').value,
                isbn: document.getElementById('input-isbn').value,
                stock: parseInt(document.getElementById('input-stock').value),
            };

            try {
                const response = await fetch('/books', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();

                if (result.success) {
                    closeModal();
                    showToast("Buku baru berhasil didaftarkan!");
                    fetchBooks();
                }
            } catch (error) {
                alert("Terjadi kesalahan.");
            }
        }

        // Jalankan Fitur Sirkulasi Pinjam dengan Efek Animasi
        async function borrowBookDirect(bookId) {
            const payload = { book_id: bookId, borrower_name: "Yoga Pratama Admin" };
            const row = document.getElementById(`book-row-${bookId}`);

            try {
                const response = await fetch('/borrow', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();

                if (result.success) {
                    row.classList.add('animate-borrow');
                    showToast("Buku berhasil dipinjam! Masuk Log Admin.");
                    setTimeout(() => { row.classList.remove('animate-borrow'); }, 1000);
                    fetchBooks();
                }
            } catch (error) {
                showToast("Gagal memproses.");
            }
        }

        // Load awal data
        document.addEventListener('DOMContentLoaded', fetchBooks);
    </script>
</body>
</html>