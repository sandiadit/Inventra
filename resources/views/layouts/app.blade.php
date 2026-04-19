<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventra — @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #4338ca;
            --accent: #6366f1;
            --sidebar-bg: #ffffff;
            --sidebar-text: #6b7280;
            --bg: #eff6fa;
        }

        /* ── Base ─────────────────────────────────────────── */
        body {
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            color: #374151;
        }

        /* ── Sidebar ──────────────────────────────────────── */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            padding-top: 0;
            z-index: 1040;
            transition: transform .3s ease;
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid #e5e7eb;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #111827;
            font-weight: 700;
            font-size: 1.25rem;
            text-decoration: none;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .sidebar-brand .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 32px;
            height: 32px;
        }

        .sidebar-brand .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar .menu-header {
            color: #9ca3af;
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            margin: 1.4rem 1.4rem .4rem;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: .72rem 1.5rem;
            margin: .1rem .8rem;
            border-radius: 7px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            font-size: .92rem;
            transition: all .25s ease;
            position: relative;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            color: #111827;
            background: #f3f4f6;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            color: var(--primary);
            background: #eef2ff;
            border-left: 3px solid var(--primary);
            font-weight: 600;
        }

        .sidebar-badge {
            margin-left: auto;
            background: #e53e3e;
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            border-radius: 999px;
            padding: 2px 7px;
            line-height: 1.4;
            min-width: 20px;
            text-align: center;
        }

        /* ── Main Content ─────────────────────────────────── */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Top Navbar ───────────────────────────────────── */
        .top-navbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: .85rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .breadcrumb-item a {
            color: var(--sidebar-text);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: var(--primary);
        }

        .breadcrumb-item.active {
            color: #111827;
        }

        /* ── Avatar Button ────────────────────────────────── */
        .avatar-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            color: #fff;
            font-weight: 700;
            font-size: .9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* ── Cards ────────────────────────────────────────── */
        .card {
            border: 1px solid rgba(0, 0, 0, .04);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, .05), 0 2px 4px -1px rgba(0, 0, 0, .03);
            margin-bottom: 1.5rem;
            transition: transform .28s ease, box-shadow .28s ease;
            background: #fff;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, .1), 0 4px 6px -2px rgba(0, 0, 0, .05);
        }

        .card-top-accent {
            border-top: none;
        }

        /* ── Stat Cards ───────────────────────────────────── */
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        /* ── Table ────────────────────────────────────────── */
        .table-green-header thead th {
            background: #e6f0f9;
            color: #4b5563;
            font-size: .85rem;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            padding: .85rem 1rem;
            letter-spacing: 0.5px;
            border-top: none;
        }

        .table> :not(caption)>*>* {
            padding: .75rem 1rem;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            vertical-align: middle;
        }

        .table-row-overdue {
            background: #fef2f2 !important;
        }

        /* ── Buttons ──────────────────────────────────────── */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            transition: all .25s;
            font-weight: 500;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--secondary);
            border-color: var(--secondary);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, .3);
        }

        /* ── Forms ────────────────────────────────────────── */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 .25rem rgba(99, 102, 241, .2);
        }

        /* ── Toast Stack ──────────────────────────────────── */
        #toast-container {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .app-toast {
            min-width: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .15);
            animation: slideIn .35s ease;
        }

        .app-toast .toast-progress {
            height: 3px;
            background: rgba(255, 255, 255, .4);
            animation: progress 4s linear forwards;
        }

        @keyframes progress {
            from {
                width: 100%;
            }

            to {
                width: 0;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(60px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(60px);
            }
        }

        .app-toast.hide {
            animation: slideOut .3s ease forwards;
        }

        /* ── Delete Confirm Modal ─────────────────────────── */
        #deleteModal .modal-header {
            border-bottom: 0;
        }

        #deleteModal .modal-footer {
            border-top: 0;
        }

        /* ── Mobile ───────────────────────────────────────── */
        @media (max-width:768px) {
            .sidebar {
                transform: translateX(-250px);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
                box-shadow: 6px 0 30px rgba(0, 0, 0, .25);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-overlay {
                display: block;
            }
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1039;
        }
    </style>
    @yield('styles')
</head>

<body>

    {{-- ── Sidebar Overlay (mobile) ───────────────────────────── --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- ══════════════════════════ SIDEBAR ══════════════════════════ --}}
    <div class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-icon">
                <img src="{{ asset('images/logo.png') }}" alt="Inventra" style="width: 32px; height: 32px;">
            </div>
            <span>Inventra</span>
        </a>

        <nav class="nav flex-column pb-4">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @if(Auth::user()->role === 'admin')
                <div class="menu-header">Master Data</div>
                <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Barang
                </a>
                <a href="{{ route('kategori.index') }}"
                    class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a href="{{ route('satuan.index') }}" class="nav-link {{ request()->routeIs('satuan.*') ? 'active' : '' }}">
                    <i class="bi bi-rulers"></i> Satuan
                </a>

                <div class="menu-header">Transaksi</div>
                <a href="{{ route('pengeluaran.index') }}"
                    class="nav-link {{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-up"></i> Pengeluaran
                </a>
                <a href="{{ route('supplier.index') }}"
                    class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Supplier
                </a>
                <a href="{{ route('purchase-order.index') }}"
                    class="nav-link {{ request()->routeIs('purchase-order.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check"></i> Purchase Order
                </a>
            @endif

            <div class="menu-header">Layanan</div>
            <a href="{{ route('peminjaman.index') }}"
                class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Peminjaman
                @if(!empty($globalPendingPeminjaman) && $globalPendingPeminjaman > 0)
                    <span class="sidebar-badge">{{ $globalPendingPeminjaman }}</span>
                @endif
            </a>

            @if(Auth::user()->role === 'admin')
                <div class="menu-header">Pengaturan</div>
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Manajemen User
                    @if(!empty($globalPendingUsers) && $globalPendingUsers > 0)
                        <span class="sidebar-badge">{{ $globalPendingUsers }}</span>
                    @endif
                </a>
                <div class="menu-header">Laporan</div>
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan Bulanan
                </a>
            @endif
        </nav>
    </div>

    {{-- ══════════════════════════ MAIN ══════════════════════════════ --}}
    <div class="main-content">

        {{-- ── Top Navbar ─────────────────────────────────────────── --}}
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active fw-semibold" aria-current="page">@yield('title')</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex align-items-center gap-3">
                {{-- Bell --}}
                <div class="position-relative">
                    <a href="{{ route('peminjaman.index') }}"
                        class="btn btn-sm btn-light border rounded-circle p-2 d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;" title="Peminjaman Pending">
                        <i class="bi bi-bell text-muted"></i>
                    </a>
                    @if(!empty($globalPendingPeminjaman) && $globalPendingPeminjaman > 0)
                        <span class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-danger"
                            style="font-size:.55rem">
                            {{ $globalPendingPeminjaman }}
                        </span>
                    @endif
                </div>

                {{-- User Dropdown --}}
                <div class="dropdown">
                    <button class="dropdown-toggle-no-caret d-flex align-items-center gap-2 bg-transparent border-0 p-0"
                        data-bs-toggle="dropdown" aria-expanded="false" style="background:none!important">
                        <div class="avatar-btn">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="d-none d-md-block text-start">
                            <div class="fw-semibold small lh-1" style="color:#1a1a1a">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:.72rem">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                        <i class="bi bi-chevron-down d-none d-md-block text-muted small ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2"
                        style="min-width:200px">
                        <li>
                            <div class="px-3 py-2 border-bottom">
                                <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size:.78rem">{{ auth()->user()->email }}</div>
                            </div>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i
                                    class="bi bi-person-circle me-2 text-muted"></i>Profil Saya</a></li>
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger py-2"><i
                                        class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── Page Content ────────────────────────────────────────── --}}
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0" style="color:#111827">@yield('title')</h5>
                <div>@yield('page-actions')</div>
            </div>

            @yield('content')
        </div>
    </div>

    {{-- ══════════════════════════ TOAST CONTAINER ═══════════════════ --}}
    <div id="toast-container"></div>

    {{-- ══════════════════════════ DELETE MODAL ═════════════════════ --}}
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header pb-0">
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3">
                        <i class="bi bi-trash3 text-danger fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Konfirmasi Hapus</h6>
                        <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
                <div class="modal-body py-3">
                    <p class="mb-0">Apakah Anda yakin ingin menghapus <strong id="deleteItemName">item ini</strong>?</p>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">
                            <i class="bi bi-trash3 me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ── Auto-dismiss Toast ────────────────────────────────────────────
        function showToast(message, type = 'success') {
            const colors = {
                success: { bg: '#4f46e5', icon: 'bi-check-circle-fill' },
                error: { bg: '#ef4444', icon: 'bi-exclamation-triangle-fill' },
                warning: { bg: '#f59e0b', icon: 'bi-exclamation-circle-fill' },
            };
            const c = colors[type] || colors.success;
            const id = 'toast_' + Date.now();
            const el = document.createElement('div');
            el.id = id;
            el.className = 'app-toast';
            el.style.cssText = `background:${c.bg};color:#fff;padding:14px 18px;display:flex;align-items:center;gap:12px;border-radius:10px;`;
            el.innerHTML = `
        <i class="bi ${c.icon} fs-5 flex-shrink-0"></i>
        <div style="flex:1;font-size:.92rem">${message}</div>
        <button onclick="closeToast('${id}')" style="background:none;border:none;color:#fff;opacity:.7;cursor:pointer;font-size:1.1rem;line-height:1">×</button>
        <div class="toast-progress" style="position:absolute;bottom:0;left:0;height:3px;background:rgba(255,255,255,.4);width:100%;animation:progress 4s linear forwards;border-radius:0 0 10px 10px"></div>`;
            el.style.position = 'relative';
            document.getElementById('toast-container').appendChild(el);
            setTimeout(() => closeToast(id), 4200);
        }
        function closeToast(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.add('hide');
            setTimeout(() => el.remove(), 320);
        }

        // ── Flash Messages as Toast ───────────────────────────────────────
        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @endif
        @if(session('error'))
            showToast(@json(session('error')), 'error');
        @endif
        @if(session('warning'))
            showToast(@json(session('warning')), 'warning');
        @endif

        // ── Global Delete Modal ───────────────────────────────────────────
        window.confirmDelete = function(url, itemName) {
            document.getElementById('deleteItemName').textContent = itemName || 'item ini';
            document.getElementById('deleteForm').action = url;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        };

        // ── Mobile Sidebar Toggle ─────────────────────────────────────────
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggler = document.getElementById('sidebarToggle');
        if (toggler) {
            toggler.addEventListener('click', () => {
                sidebar.classList.toggle('mobile-open');
                overlay.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
            });
        }
        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('mobile-open');
                overlay.style.display = 'none';
            });
        }
    </script>
    @yield('scripts')
</body>

</html>