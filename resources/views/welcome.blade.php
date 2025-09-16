<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        /* Small overrides for the landing page */
        .hero {
            padding: 6rem 0;
            background: linear-gradient(180deg, rgba(13,110,253,0.08), rgba(13,110,253,0.02));
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(13,110,253,0.08);
            color: var(--bs-primary);
            font-size: 28px;
        }
        footer.site-footer {
            padding: 2rem 0;
            background: var(--bs-body-bg);
            border-top: 1px solid var(--bs-border-color);
        }
        /* Improve discoverability for action buttons inside the table */
        #profilesTable .btn-edit, #profilesTable .btn-delete { cursor: pointer; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">MyApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item">
                        <button class="btn btn-outline-primary ms-2" type="button" data-bs-toggle="modal" data-bs-target="#profilesModal">
                            Profiles
                        </button>
                    </li>
                    <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="#">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="display-5 fw-bold">A simple starter UI for your Laravel app</h1>
                    <p class="lead text-muted">Clean, responsive and ready to connect to your backend. Customize components below to suit your project.</p>
                    <p>
                        <a class="btn btn-primary btn-lg me-2" href="#" role="button">Get Started</a>
                        <a class="btn btn-outline-secondary btn-lg" href="#about" role="button">Learn more</a>
                    </p>
                </div>
                <div class="col-md-5 text-center mt-4 mt-md-0">
                    <div class="shadow-sm rounded p-4 bg-white">
                        <img src="/css/app.css" alt="placeholder" style="max-width:100%;height:200px;object-fit:cover;" />
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="features" class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col text-center">
                    <h2 class="fw-bold">Features</h2>
                    <p class="text-muted">Everything you need to get your project off the ground.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="feature-icon mx-auto mb-3">⚡</div>
                    <h5>Fast setup</h5>
                    <p class="text-muted">Includes Bootstrap, tooling and sensible defaults.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-icon mx-auto mb-3">🔒</div>
                    <h5>Secure</h5>
                    <p class="text-muted">Auth scaffolding and secure defaults ready to use.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-icon mx-auto mb-3">⚙️</div>
                    <h5>Customizable</h5>
                    <p class="text-muted">Easily adapt styles and components to match your brand.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="fw-bold">About this starter</h3>
                    <p class="text-muted">This is a small, clean landing page using Bootstrap and Laravel Mix. Replace sections or wire up dynamic data as needed.</p>
                </div>
                <div class="col-md-6 text-center">
                    <div class="p-4 bg-white rounded shadow-sm">Replace with screenshots or app preview</div>
                </div>
            </div>
        </div>
    </section>

        <!-- Profiles UI moved into a modal; opened via the 'Profiles' button in the navbar -->

        <!-- Profiles Modal -->
        <div class="modal fade" id="profilesModal" tabindex="-1" aria-labelledby="profilesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profilesModalLabel">Manage Profiles</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <h5 class="card-title">Create Profile</h5>
                                              <form id="profileForm">
                                                <div class="mb-2">
                                                    <label class="form-label">First name</label>
                                                    <input type="text" name="fname" class="form-control" required />
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Last name</label>
                                                    <input type="text" name="lname" class="form-control" required />
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" class="form-control" required />
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Phone</label>
                                                    <input type="text" name="phone" class="form-control" />
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Address</label>
                                                    <input type="text" name="address" class="form-control" />
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Age</label>
                                                    <input type="number" name="age" class="form-control" />
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Gender</label>
                                                    <select name="gender" class="form-select">
                                                        <option value="">Select</option>
                                                        <option value="male">Male</option>
                                                        <option value="female">Female</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                                                        <button class="btn btn-primary" type="submit" id="submitBtn">Create</button>
                                                                        <button type="button" class="btn btn-secondary ms-2 d-none" id="cancelEditBtn">Cancel</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Existing Profiles</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="profilesTable">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Name</th>
                                                            <th>Email</th>
                                                            <th>Phone</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Rows injected by JS -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    <footer class="site-footer">
        <div class="container text-center">
            <small class="text-muted">&copy; {{ date('Y') }} MyApp. Built with Laravel and Bootstrap.</small>
        </div>
    </footer>

    <script>
        // Simple client-side code to load and create profiles via the API
        async function fetchProfiles() {
            try {
                console.debug('fetchProfiles: start');
                const res = await fetch('/api/profiles', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                const tbody = document.querySelector('#profilesTable tbody');
                tbody.innerHTML = '';
                    data.forEach((p, i) => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${i + 1}</td>
                        <td>${p.fname} ${p.lname}</td>
                        <td>${p.email}</td>
                        <td>${p.phone || ''}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning me-2 btn-edit" data-id="${p.id}">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${p.id}">Delete</button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
                console.debug('fetchProfiles: rendered', data.length, 'rows');
            } catch (err) {
                console.error('fetchProfiles error', err);
            }
        }

        async function createProfile(formData) {
            try {
                const res = await fetch('/api/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(Object.fromEntries(formData)),
                });
                if (!res.ok) {
                    let errText = await res.text();
                    try { errText = JSON.stringify(JSON.parse(errText)); } catch(e){}
                    alert('Error creating profile: ' + res.status + ' - ' + errText);
                    return;
                }
                await fetchProfiles();
            } catch (err) {
                console.error(err);
            }
        }

        async function deleteProfile(id) {
            if (!confirm('Delete this profile?')) return;
            try {
                const res = await fetch('/api/profiles/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Delete failed');
                await fetchProfiles();
            } catch (err) {
                console.error(err);
            }
        }

        // Start editing a profile by fetching its data and populating the form
        async function startEdit(id) {
            console.debug('startEdit called', id);
                const modalEl = document.getElementById('profilesModal');
                // Use a dataset counter to robustly prevent hides across async operations
                modalEl.dataset.preventHideCount = String((parseInt(modalEl.dataset.preventHideCount || '0', 10) || 0) + 1);
                let modal;
                try {
                    if (window.bootstrap && bootstrap.Modal) {
                        modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                        // show the modal (safe to call even if already visible)
                        console.debug('Showing modal via bootstrap API');
                        modal.show();
                    } else {
                        const opener = document.querySelector('[data-bs-target="#profilesModal"]');
                        if (opener) opener.click();
                    }

                    // show loading state
                    const submitBtn = document.getElementById('submitBtn');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Loading...';

                    const res = await fetch('/api/profiles/' + id, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) {
                        const body = await res.text();
                        throw new Error(`Failed to load profile (status ${res.status}): ${body}`);
                    }
                    const p = await res.json();
                    const form = document.getElementById('profileForm');
                    form.elements['fname'].value = p.fname || '';
                    form.elements['lname'].value = p.lname || '';
                    form.elements['email'].value = p.email || '';
                    form.elements['phone'].value = p.phone || '';
                    form.elements['address'].value = p.address || '';
                    form.elements['age'].value = p.age || '';
                    form.elements['gender'].value = p.gender || '';
                    // set editing state
                    editingId = id;
                    document.getElementById('submitBtn').textContent = 'Update';
                    document.getElementById('cancelEditBtn').classList.remove('d-none');

                    // restore submit button state
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Update';
                    console.debug('startEdit: populated form for id=', id);
                } catch (err) {
                    console.error(err);
                    alert('Could not load profile for editing: ' + (err.message || err));
                } finally {
                    // decrement prevention counter
                    modalEl.dataset.preventHideCount = String(Math.max(0, (parseInt(modalEl.dataset.preventHideCount || '0', 10) || 0) - 1));
                    console.debug('startEdit: finished, preventHideCount=', modalEl.dataset.preventHideCount);
                }
            }

        async function updateProfile(id, formData) {
            try {
                let res = await fetch('/api/profiles/' + id, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(Object.fromEntries(formData)),
                });
                if (!res.ok) {
                    // If PUT fails (some servers block PUT), retry with POST + X-HTTP-Method-Override
                    if (res.status === 405 || res.status === 403 || res.status === 0) {
                        try {
                            res = await fetch('/api/profiles/' + id, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-HTTP-Method-Override': 'PUT' },
                                body: JSON.stringify(Object.fromEntries(formData)),
                            });
                        } catch (e) {
                            console.warn('Fallback POST/override failed', e);
                        }
                    }
                }
                if (!res.ok) {
                    let errText = await res.text();
                    try { errText = JSON.stringify(JSON.parse(errText)); } catch(e){}
                    alert('Error updating profile: ' + res.status + ' - ' + errText);
                    return;
                }
                await fetchProfiles();
                exitEditMode();
            } catch (err) {
                console.error(err);
            }
        }

        function exitEditMode() {
            editingId = null;
            document.getElementById('submitBtn').textContent = 'Create';
            document.getElementById('cancelEditBtn').classList.add('d-none');
            document.getElementById('profileForm').reset();
        }

    let editingId = null;

        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('profileForm');
            const cancelBtn = document.getElementById('cancelEditBtn');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const fd = new FormData(form);
                if (editingId) {
                    updateProfile(editingId, fd);
                } else {
                    createProfile(fd);
                }
            });

            cancelBtn.addEventListener('click', function () {
                exitEditMode();
            });

            // When modal opens, fetch profiles
            const profilesModalEl = document.getElementById('profilesModal');
            profilesModalEl.addEventListener('show.bs.modal', function () {
                console.debug('profilesModal: show event');
                fetchProfiles();
            });
            profilesModalEl.addEventListener('hide.bs.modal', function (e) {
                const count = parseInt(profilesModalEl.dataset.preventHideCount || '0', 10) || 0;
                if (count > 0 || editingId) {
                    console.debug('Prevented modal hide while edit in progress (count=' + count + ', editingId=' + editingId + ')');
                    e.preventDefault();
                }
            });

            // Reset table and form when modal hides
            profilesModalEl.addEventListener('hidden.bs.modal', function () {
                console.debug('profilesModal: hidden event');
                document.querySelector('#profilesTable tbody').innerHTML = '';
                exitEditMode();
            });

            // Delegated handlers for edit/delete buttons inside the table
            const tbody = document.querySelector('#profilesTable tbody');
            tbody.addEventListener('click', function (ev) {
                const editBtn = ev.target.closest('.btn-edit');
                if (editBtn) {
                    ev.stopPropagation(); ev.preventDefault();
                    const id = editBtn.dataset.id;
                    console.debug('Edit clicked for id=', id);
                    // ensure modal won't auto-close while we load
                    profilesModalEl.dataset.preventHideCount = String((parseInt(profilesModalEl.dataset.preventHideCount || '0', 10) || 0) + 1);
                    startEdit(id);
                    return;
                }
                const delBtn = ev.target.closest('.btn-delete');
                if (delBtn) {
                    ev.stopPropagation(); ev.preventDefault();
                    const id = delBtn.dataset.id;
                    console.debug('Delete clicked for id=', id);
                    deleteProfile(id);
                    return;
                }
            });
        });
    </script>

    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>