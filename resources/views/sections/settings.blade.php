@extends('layouts.admin')
@section('title','SYSTEM SETTINGS')
@section('content')
    <div class="p-4">
        <div class="d-flex align-items-start gap-3 mb-3">
            <div class="icon-badge">⚙️</div>
            <div>
                <h5 class="mb-1">System Settings</h5>
                <div class="text-muted">Manage courses, departments & academic years</div>
            </div>
        </div>

        <!-- Controls: panel selector + search & filters -->
        <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
            <div class="btn-group" role="group" aria-label="Panels">
                <button type="button" class="btn btn-outline-primary active" data-panel="#panel-courses">Courses</button>
                <button type="button" class="btn btn-outline-primary" data-panel="#panel-departments">Departments</button>
                <button type="button" class="btn btn-outline-primary" data-panel="#panel-academic">Academic Years</button>
            </div>

            <div class="ms-auto d-flex gap-2 align-items-center">
                <input id="settingsSearch" class="form-control" style="min-width:280px;" placeholder="Search..." aria-label="Search settings">
                <select id="settingsField" class="form-select" style="width:170px">
                    <option value="all">All fields</option>
                    <option value="code">Code</option>
                    <option value="name">Name</option>
                    <option value="department">Department</option>
                </select>
                <select id="settingsStatus" class="form-select" style="width:160px">
                    <option value="all">All status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>

        <!-- Panels -->
        <div id="panel-courses" class="border rounded-3 p-3 p-md-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-semibold">Courses</div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addCourseModal">Add Course</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle settings-table" data-type="courses">
                    <thead>
                        <tr>
                            <th class="col-code">Code</th>
                            <th class="col-name">Name</th>
                            <th class="col-department">Department</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div id="panel-departments" class="border rounded-3 p-3 p-md-4 bg-white d-none">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-semibold">Departments</div>
                <div>
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addDeptModal">Add Department</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle settings-table" data-type="departments">
                    <thead>
                        <tr>
                            <th class="col-code">Code</th>
                            <th class="col-name">Name</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div id="panel-academic" class="border rounded-3 p-3 p-md-4 bg-white d-none">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="fw-semibold">Academic Years</div>
                <div>
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#addAyModal">Add Academic Year</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle settings-table" data-type="academic">
                    <thead>
                        <tr>
                            <th class="col-name">Year</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals (kept from previous layout) -->
    <div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form id="addCourseForm" class="vstack gap-3" method="POST" action="{{ route('dashboard.settings.course.store') }}">
                        @csrf
                        <input class="form-control" name="code" placeholder="Code (e.g., BSIT)" required>
                        <input class="form-control" name="name" placeholder="Name" required>
                        <select class="form-select" name="department">
                            <option value="">Department (optional)</option>
                            @if(!empty($departments) && is_iterable($departments))
                                @foreach($departments as $d)
                                    <option value="{{ $d->code ?? $d->name ?? $d }}">{{ $d->code ?? $d->name ?? $d }}</option>
                                @endforeach
                            @else
                                <option value="CSP">CSP</option>
                                <option value="BAP">BAP</option>
                                <option value="ASP">ASP</option>
                                <option value="THMP">THMP</option>
                                <option value="AP">AP</option>
                                <option value="ETP">ETP</option>
                                <option value="TEP">TEP</option>
                                <option value="CJEP">CJEP</option>
                            @endif
                        </select>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button id="saveCourseBtn" class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addDeptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Department</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form id="addDeptForm" class="vstack gap-3" method="POST" action="{{ route('dashboard.settings.department.store') }}">
                        @csrf
                        <input class="form-control" name="code" placeholder="Code (e.g., CSP)" required>
                        <input class="form-control" name="name" placeholder="Name" required>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button id="saveDeptBtn" class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addAyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Academic Year</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form id="addAyForm" class="vstack gap-3" method="POST" action="{{ route('dashboard.settings.academic.store') }}">
                        @csrf
                        <input class="form-control" name="year" placeholder="Year (e.g., 2025-2026)" required>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button id="saveAyBtn" class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple client-side search & filter for the settings tables
        document.addEventListener('DOMContentLoaded', function(){
            // panel switching
            document.querySelectorAll('[data-panel]').forEach(function(btn){
                btn.addEventListener('click', function(){
                    var panel = document.querySelector(btn.getAttribute('data-panel'));
                    if (!panel) return;
                    // toggle active button
                    document.querySelectorAll('[data-panel]').forEach(function(b){ b.classList.remove('active'); });
                    btn.classList.add('active');
                    // show/hide panels
                    document.querySelectorAll('[id^="panel-"]').forEach(function(p){ p.classList.add('d-none'); });
                    panel.classList.remove('d-none');
                    // reset search when switching
                    applyFilters();
                });
            });

            var searchEl = document.getElementById('settingsSearch');
            var fieldEl = document.getElementById('settingsField');
            var statusEl = document.getElementById('settingsStatus');

            [searchEl, fieldEl, statusEl].forEach(function(el){
                el.addEventListener('input', applyFilters);
                el.addEventListener('change', applyFilters);
            });

            function applyFilters(){
                var query = (searchEl.value || '').trim().toLowerCase();
                var field = fieldEl.value;
                var status = statusEl.value;

                // find visible panel's table
                var visiblePanel = document.querySelector('[id^="panel-"]:not(.d-none)');
                if (!visiblePanel) return;
                var table = visiblePanel.querySelector('.settings-table');
                if (!table) return;

                Array.from(table.tBodies[0].rows).forEach(function(row){
                    var text = '';
                    var matches = true;

                    if (query) {
                        if (field === 'all') {
                            text = row.innerText.toLowerCase();
                            matches = text.indexOf(query) !== -1;
                        } else {
                            var cell = row.querySelector('.col-' + field);
                            text = cell ? cell.innerText.toLowerCase() : '';
                            matches = text.indexOf(query) !== -1;
                        }
                    }

                    if (matches && status !== 'all') {
                        var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
                        matches = (rowStatus === status);
                    }

                    row.style.display = matches ? '' : 'none';
                });
            }

            // initialize
            applyFilters();

            // call JS initializer to render lists from API
            function tryInitSettings(){
                if (window.AdminPages && typeof window.AdminPages.initSettings === 'function') {
                    window.AdminPages.initSettings();
                    return true;
                }
                return false;
            }
            if (!tryInitSettings()) {
                setTimeout(tryInitSettings, 100);
            }
        });
    </script>
@endsection


