<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
    <div class="d-flex" style="min-height:100vh;">
        <!-- Sidebar -->
        <aside class="text-white sidebar-gradient" style="width:260px;">
            <div class="p-4 d-flex align-items-center gap-2 border-bottom border-white border-opacity-25">
                <div>
                    <div class="fw-bold"></div>
                    <small class="text-white-50">Father Saturnino Urios University</small>
                </div>
            </div>
            <nav class="p-3">
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard">Dashboard</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/faculty') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/faculty') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/faculty">Faculty</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/students') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/students') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/students">Students</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/reports') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/reports') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/reports">Reports</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/settings') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/settings') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/settings">System Settings</a>
            </nav>
            <div class="mt-auto p-3">
                <a class="btn btn-outline-light w-100" href="{{ route('logout') }}">Logout</a>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-grow-1">
            <div class="d-flex align-items-center justify-content-between border-bottom topbar">
                <span class="fw-semibold">@yield('title', 'Dashboard')</span>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name ?? 'ADMINISTRATOR' }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">Personal Information</a></li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#passwordModal">Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            @yield('content')
        </main>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Personal Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="profileForm" method="POST" action="{{ route('user.profile.update') }}">
                        @csrf
                        <div id="profileAlert" class="d-none"></div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ auth()->user()->email ?? '' }}" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="passwordForm" method="POST" action="{{ route('user.password.update') }}">
                        @csrf
                        <div id="passwordAlert" class="d-none"></div>
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ mix('js/app.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var links = document.querySelectorAll('aside nav a');
            links.forEach(function (a) {
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    var href = a.getAttribute('href');
                    if (href) window.location.assign(href);
                });
            });

            // AJAX submit for profile/password
            async function submitAjax(formId, alertId, onSuccess) {
                const form = document.getElementById(formId);
                if (!form) return;
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const alertBox = document.getElementById(alertId);
                    if (alertBox) { alertBox.className = 'alert alert-info'; alertBox.textContent = 'Saving...'; alertBox.classList.remove('d-none'); }
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: new FormData(form)
                    });
                    const text = await res.text();
                    let data = null;
                    try { data = text ? JSON.parse(text) : null; } catch (_) {}
                    if (!res.ok) {
                        let msg = 'Failed to save';
                        if (data && data.errors) {
                            const first = Object.values(data.errors)[0];
                            if (Array.isArray(first) && first.length) msg = first[0];
                        } else if (data && data.message) {
                            msg = data.message;
                        }
                        if (alertBox) { alertBox.className = 'alert alert-danger'; alertBox.textContent = msg; alertBox.classList.remove('d-none'); }
                        return;
                    }
                    if (alertBox) { alertBox.className = 'alert alert-success'; alertBox.textContent = (data && data.message) || 'Saved.'; alertBox.classList.remove('d-none'); }
                    if (typeof onSuccess === 'function') onSuccess(data);
                });
            }

            submitAjax('profileForm', 'profileAlert', function (data) {
                try {
                    // update dropdown button label to new name
                    if (data && data.user && data.user.name) {
                        const btn = document.querySelector('.topbar .dropdown .btn');
                        if (btn) btn.textContent = data.user.name;
                    }
                    // close modal after short delay
                    setTimeout(function(){
                        const modalEl = document.getElementById('profileModal');
                        if (modalEl) { modalEl.classList.remove('show'); modalEl.style.display='none'; document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove()); document.body.classList.remove('modal-open'); }
                    }, 600);
                } catch (_) {}
            });

            submitAjax('passwordForm', 'passwordAlert', function () {
                try {
                    document.getElementById('passwordForm').reset();
                    setTimeout(function(){
                        const modalEl = document.getElementById('passwordModal');
                        if (modalEl) { modalEl.classList.remove('show'); modalEl.style.display='none'; document.querySelectorAll('.modal-backdrop').forEach(b=>b.remove()); document.body.classList.remove('modal-open'); }
                    }, 600);
                } catch (_) {}
            });
        });
    </script>
</body>
</html>


