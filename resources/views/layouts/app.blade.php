<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskFlow')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @auth
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        <div class="app-shell">
            <aside class="sidebar" id="appSidebar" aria-label="Sidebar Navigation">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <span class="brand-mark">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </span>
                    <span>TaskFlow</span>
                </a>

                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="user-meta">
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">Workspace Member</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-sidebar">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="main-wrapper">
                <header class="mobile-topbar">
                    <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:0.5rem;font-weight:700;color:var(--tf-text);text-decoration:none;">
                        <span class="brand-mark" style="width:28px;height:28px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        <span>TaskFlow</span>
                    </a>
                    <button type="button" class="btn btn-sm btn-outline" id="sidebarToggle" aria-label="Open navigation">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                </header>

                <main class="main-content">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @yield('content')
    @endauth

    {{-- Delete Confirmation Modal --}}
    <div class="modal" id="deleteTaskModal" tabindex="-1" aria-labelledby="deleteTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="card-title" id="deleteTaskModalLabel">Delete Task</h2>
                    <button type="button" class="btn-close" data-modal-close aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="margin:0;color:var(--tf-muted);">
                        Are you sure you want to delete <strong id="deleteTaskTitle" style="color:var(--tf-text);">this task</strong>? This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline" data-modal-close>Cancel</button>
                    <form id="deleteTaskForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggle = document.getElementById('sidebarToggle');

            if (toggle && sidebar && backdrop) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('open');
                    backdrop.classList.toggle('show');
                });
                backdrop.addEventListener('click', function () {
                    sidebar.classList.remove('open');
                    backdrop.classList.remove('show');
                });
            }

            document.querySelectorAll('[data-alert-close]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const alert = this.closest('.alert');
                    if (alert) alert.remove();
                });
            });

            document.querySelectorAll('.password-toggle-btn').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                });
            });

            const deleteModal = document.getElementById('deleteTaskModal');
            if (deleteModal) {
                document.querySelectorAll('[data-delete-trigger]').forEach(function (trigger) {
                    trigger.addEventListener('click', function () {
                        document.getElementById('deleteTaskForm').setAttribute('action', this.getAttribute('data-delete-url'));
                        document.getElementById('deleteTaskTitle').textContent = this.getAttribute('data-task-title') || 'this task';
                        deleteModal.classList.add('show');
                    });
                });

                deleteModal.querySelectorAll('[data-modal-close]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteModal.classList.remove('show');
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
