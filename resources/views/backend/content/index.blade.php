@extends('layouts.backend')
@section('title', 'List' . ' ' . ucwords(str_replace(['-', '_'], ' ', $type)))
@section('content')

    @php
        $typeLabel   = ucwords(str_replace(['-', '_'], ' ', $type));
        $isProject   = $type === 'project';
        $hiddenCols  = ['body', 'body_2', 'body_3', 'body_4', 'img_paths', 'extra', 'video_path', 'extra_title_body_4', 'status_body_4'];
        $columns     = collect($contents[$type])->reject(fn($d, $f) => in_array($f, $hiddenCols));
        $hasStatus   = array_key_exists('status', $contents[$type]);
        $total       = $datas->count();
        // `extra` can be stored as a JSON string or already decoded
        $extraOf     = function ($item) {
            $e = $item->extra;
            if (is_string($e)) {
                $e = json_decode($e, true);
            }
            return is_array($e) ? $e : [];
        };
        $statusLabels = ['upcoming' => 'Upcoming', 'ongoing' => 'Ongoing', 'complete' => 'Complete', 'available' => 'Available', 'limited-units-available' => 'Limited Units Available', 'sold-out' => 'Sold Out'];
        $statusClass  = ['upcoming' => 'bg-info text-dark', 'ongoing' => 'bg-primary', 'complete' => 'bg-secondary', 'available' => 'bg-success', 'limited-units-available' => 'bg-warning text-dark', 'sold-out' => 'bg-danger'];
    @endphp

    <style>
        .cl-table th { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: #6c757d; white-space: nowrap; background: #f8f9fa; }
        .cl-table td { vertical-align: middle; }
        .cl-thumb { width: 92px; height: 62px; object-fit: cover; border-radius: 6px; border: 1px solid #e9ecef; background: #f1f3f5; }
        .cl-title { font-weight: 600; color: #212529; line-height: 1.25; }
        .cl-sub { font-size: 12px; color: #6c757d; }
        .cl-badges .badge { font-weight: 600; font-size: 11px; }
        .cl-handle { cursor: grab; color: #adb5bd; width: 28px; }
        .cl-handle.cl-locked { cursor: not-allowed; opacity: .35; }
        .cl-filters label { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: #6c757d; margin-bottom: 2px; }
        .cl-empty { display: none; }
        tr.cl-hidden { display: none; }
    </style>

    <div class="container mt-2">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <h3 class="mb-0 fs-4">{{ $typeLabel }} <span class="badge bg-light text-dark border align-middle fs-6">{{ $total }}</span></h3>
                <div class="text-muted small">Search and filter the list below.</div>
            </div>
            <a href="{{ route('content.create', $type) }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Create New
            </a>
        </div>

        {{-- Filters --}}
        <div class="card mb-3">
            <div class="card-body py-3 cl-filters">
                <div class="d-flex flex-wrap gap-2 align-items-end">
                    <div style="flex: 2 1 220px;">
                        <label for="fSearch">Search</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="search" id="fSearch" class="form-control"
                                placeholder="{{ $isProject ? 'Project name, location...' : 'Type to search...' }}" autocomplete="off">
                        </div>
                    </div>

                    @if ($isProject)
                        <div style="flex: 1 1 130px;">
                            <label for="fPStatus">Status</label>
                            <select id="fPStatus" class="form-select form-select-sm" data-filter="pstatus">
                                <option value="all">All</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="complete">Complete</option>
                                <option value="available">Available</option>
                                <option value="limited-units-available">Limited Units Available</option>
                                <option value="sold-out">Sold Out</option>
                            </select>
                        </div>
                        <div style="flex: 1 1 130px;">
                            <label for="fSold">Sold Out</label>
                            <select id="fSold" class="form-select form-select-sm" data-filter="sold">
                                <option value="all">All</option>
                                <option value="1">Sold Out</option>
                                <option value="0">Not sold out</option>
                            </select>
                        </div>
                        <div style="flex: 1 1 130px;">
                            <label for="fType">Type</label>
                            <select id="fType" class="form-select form-select-sm" data-filter="type">
                                <option value="all">All</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                            </select>
                        </div>
                        <div style="flex: 1 1 130px;">
                            <label for="fFeatured">Featured</label>
                            <select id="fFeatured" class="form-select form-select-sm" data-filter="featured">
                                <option value="all">All</option>
                                <option value="1">Featured</option>
                                <option value="0">Not featured</option>
                            </select>
                        </div>
                    @endif

                    @if ($hasStatus)
                        <div style="flex: 1 1 130px;">
                            <label for="fActive">{{ $isProject ? 'Visibility' : 'Status' }}</label>
                            <select id="fActive" class="form-select form-select-sm" data-filter="active">
                                <option value="all">All</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    @endif

                    <div class="ms-auto">
                        <button type="button" id="fClear" class="btn btn-sm btn-outline-secondary" style="display:none;">
                            <i class="bi bi-x-circle"></i> Clear filters
                        </button>
                    </div>
                </div>
                <div class="small text-muted mt-2" id="fCount"></div>
            </div>
        </div>

        {{-- List --}}
        <div class="card mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover cl-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 30px;"></th>
                                <th style="width: 40px;">#</th>
                                @if ($isProject)
                                    <th style="width: 110px;">Photo</th>
                                    <th>Project</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Visibility</th>
                                @else
                                    @foreach ($columns as $field => $data)
                                        <th>{{ $data['label'] }}</th>
                                    @endforeach
                                @endif
                                <th class="text-end" style="width: 1%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="sortable-rows">
                            @foreach ($datas as $key => $item)
                                @php
                                    $extra   = $isProject ? $extraOf($item) : [];
                                    $rawStatus = strtolower(trim($extra['status'] ?? ''));
                                    $availabilityValues = ['available', 'limited-units-available', 'sold-out'];
                                    // Old records kept Available/Sold Out inside status, or only the sold_out flag.
                                    $pavailability = strtolower(trim($extra['availability'] ?? ''));
                                    if ($pavailability === '' && in_array($rawStatus, $availabilityValues, true)) {
                                        $pavailability = $rawStatus;
                                    }
                                    if ($pavailability === '' && !empty($extra['sold_out'])) {
                                        $pavailability = 'sold-out';
                                    }
                                    $pstatus = in_array($rawStatus, $availabilityValues, true) ? '' : $rawStatus;
                                    $sold    = $pavailability === 'sold-out';
                                    $feat    = !empty($extra['featured']);
                                    $search  = mb_strtolower(strip_tags(
                                        $columns->keys()->map(fn($f) => is_scalar($item->$f) ? (string) $item->$f : '')->implode(' ')
                                        . ' ' . $item->title . ' ' . $item->name . ' ' . ($extra['status'] ?? '') . ' ' . ($extra['availability'] ?? '')
                                    ));
                                @endphp
                                <tr data-id="{{ $item->id }}"
                                    data-search="{{ $search }}"
                                    data-active="{{ $item->status == 1 ? 1 : 0 }}"
                                    @if ($isProject)
                                        data-pstatus="{{ trim($pstatus . ' ' . $pavailability) ?: 'none' }}"
                                        data-sold="{{ $sold ? 1 : 0 }}"
                                        data-type="{{ strtolower($item->short ?? '') }}"
                                        data-featured="{{ $feat ? 1 : 0 }}"
                                    @endif>
                                    <td class="drag-handle cl-handle text-center" title="Drag to reorder">
                                        <i class="bi bi-grip-vertical"></i>
                                    </td>
                                    <td class="text-muted">{{ ++$key }}</td>

                                    @if ($isProject)
                                        <td>
                                            @if ($item->img_path)
                                                <img class="cl-thumb" src="{{ asset($item->img_path) }}" alt="{{ $item->title ?? 'Content image' }}" title="Photo: {{ $item->title ?? 'Content image' }}" loading="lazy">
                                            @else
                                                <div class="cl-thumb d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image"></i></div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="cl-title">{{ $item->title }}</div>
                                            <div class="cl-sub"><i class="bi bi-geo-alt"></i> {{ Str::limit($item->location, 60) ?: '—' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $item->short ?: '—' }}</span>
                                        </td>
                                        <td class="cl-badges">
                                            @if ($pstatus && isset($statusLabels[$pstatus]))
                                                <span class="badge {{ $statusClass[$pstatus] }}">{{ $statusLabels[$pstatus] }}</span>
                                            @elseif ($pstatus)
                                                <span class="badge bg-light text-dark border">{{ $extra['status'] }}</span>
                                            @endif
                                            @if ($pavailability && isset($statusLabels[$pavailability]))
                                                <span class="badge {{ $statusClass[$pavailability] }}">{{ $statusLabels[$pavailability] }}</span>
                                            @elseif ($pavailability)
                                                <span class="badge bg-light text-dark border">{{ $extra['availability'] }}</span>
                                            @endif
                                            @if ($feat)
                                                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Featured</span>
                                            @endif
                                            @if (!$pstatus && !$pavailability && !$feat)
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                                <input class="form-check-input status-toggle" type="checkbox" role="switch"
                                                    id="status-{{ $item->id }}"
                                                    data-url="{{ route('content.toggle-status', $item->id) }}"
                                                    {{ $item->status == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label status-label badge {{ $item->status == 1 ? 'bg-success' : 'bg-danger' }}"
                                                    for="status-{{ $item->id }}">{{ $item->status == 1 ? 'Active' : 'Inactive' }}</label>
                                            </div>
                                        </td>
                                    @else
                                        @foreach ($columns as $field => $data)
                                            @if ($field == 'img_path')
                                                <td>
                                                    @if ($item->$field)
                                                        <img class="cl-thumb" src="{{ asset('/') }}{{ $item->$field }}" alt="{{ $item->title ?? 'Content image' }}" title="Photo: {{ $item->title ?? 'Content image' }}" loading="lazy">
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                            @elseif ($field == 'parent')
                                                <td>
                                                    @if ($type == 'doctors' || $type == 'gallery')
                                                        {{ App\Models\Content::find($item->parent_id)?->title ?? 'N/A' }}
                                                    @else
                                                        {{ $item->$field }}
                                                    @endif
                                                </td>
                                            @elseif ($field == 'status')
                                                <td>
                                                    <div class="form-check form-switch d-flex align-items-center gap-2 m-0">
                                                        <input class="form-check-input status-toggle" type="checkbox" role="switch"
                                                            id="status-{{ $item->id }}"
                                                            data-url="{{ route('content.toggle-status', $item->id) }}"
                                                            {{ $item->status == 1 ? 'checked' : '' }}>
                                                        <label class="form-check-label status-label badge {{ $item->status == 1 ? 'bg-success' : 'bg-danger' }}"
                                                            for="status-{{ $item->id }}">{{ $item->status == 1 ? 'Active' : 'Inactive' }}</label>
                                                    </div>
                                                </td>
                                            @else
                                                <td>{{ Str::limit(strip_tags((string) $item->$field), 60) }}</td>
                                            @endif
                                        @endforeach
                                    @endif

                                    <td class="text-end text-nowrap">
                                        @if ($type == 'albums')
                                            <a href="{{ route('content.create', 'gallery') }}?parent={{ $item->id }}"
                                                class="btn btn-sm btn-outline-success">Add</a>
                                        @endif
                                        @if ($type == 'department-sliders')
                                            <a href="{{ route('content.create', 'doctors') }}?parent={{ $item->id }}"
                                                class="btn btn-sm btn-outline-success">Add Doctor</a>
                                        @endif
                                        @if ($isProject && $item->status == 1 && !empty($item->name))
                                            <a href="{{ route('projects.show', ['name' => $item->name]) }}" target="_blank"
                                                class="btn btn-sm btn-outline-secondary" title="View on site">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('content.edit', [$type, $item->id]) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('content.destroy', [$type, $item->id]) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this item? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div id="fEmpty" class="cl-empty text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <div class="fw-semibold" id="fEmptyText">Nothing here yet.</div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="fEmptyClear" style="display:none;">Clear filters</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        $(document).ready(function () {
            var tbody = document.getElementById('sortable-rows');
            var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr[data-id]'));
            var searchBox = document.getElementById('fSearch');
            var selects = Array.prototype.slice.call(document.querySelectorAll('select[data-filter]'));
            var clearBtn = document.getElementById('fClear');
            var countEl = document.getElementById('fCount');
            var emptyBox = document.getElementById('fEmpty');
            var emptyText = document.getElementById('fEmptyText');
            var emptyClear = document.getElementById('fEmptyClear');
            var total = rows.length;
            var sortable = null;

            function filtersActive() {
                if (searchBox.value.trim() !== '') return true;
                return selects.some(function (s) { return s.value !== 'all'; });
            }

            function applyFilters() {
                var q = searchBox.value.trim().toLowerCase();
                var shown = 0;
                rows.forEach(function (r) {
                    var ok = !q || (r.getAttribute('data-search') || '').indexOf(q) !== -1;
                    if (ok) {
                        selects.forEach(function (s) {
                            if (s.value !== 'all') {
                                var attr = r.getAttribute('data-' + s.getAttribute('data-filter')) || '';
                                var match = s.getAttribute('data-filter') === 'pstatus'
                                    ? attr.split(' ').indexOf(s.value) !== -1
                                    : attr === s.value;
                                if (!match) ok = false;
                            }
                        });
                    }
                    r.classList.toggle('cl-hidden', !ok);
                    if (ok) shown++;
                });

                var active = filtersActive();
                clearBtn.style.display = active ? '' : 'none';
                countEl.textContent = total === 0 ? '' : (active ? 'Showing ' + shown + ' of ' + total : total + (total === 1 ? ' item' : ' items'));

                if (shown === 0) {
                    emptyBox.style.display = 'block';
                    emptyText.textContent = total === 0 ? 'Nothing here yet. Click "Create New" to add the first one.' : 'No items match your filters.';
                    emptyClear.style.display = (total > 0 && active) ? '' : 'none';
                } else {
                    emptyBox.style.display = 'none';
                }

                // reordering only makes sense on the full list
                if (sortable) sortable.option('disabled', active);
                document.querySelectorAll('.cl-handle').forEach(function (h) {
                    h.classList.toggle('cl-locked', active);
                    h.title = active ? 'Clear the filters to reorder' : 'Drag to reorder';
                });
            }

            function clearFilters() {
                searchBox.value = '';
                selects.forEach(function (s) { s.value = 'all'; });
                applyFilters();
            }

            searchBox.addEventListener('input', applyFilters);
            selects.forEach(function (s) { s.addEventListener('change', applyFilters); });
            clearBtn.addEventListener('click', clearFilters);
            emptyClear.addEventListener('click', clearFilters);

            // Status toggle (Active / Inactive)
            $(document).on('change', '.status-toggle', function () {
                var box = $(this);
                var label = box.siblings('.status-label');
                var wanted = box.is(':checked');
                box.prop('disabled', true);
                $.ajax({
                    url: box.data('url'),
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (res) {
                        var on = res.status === 1;
                        box.prop('checked', on);
                        label.text(on ? 'Active' : 'Inactive')
                            .toggleClass('bg-success', on).toggleClass('bg-danger', !on);
                        box.closest('tr').attr('data-active', on ? 1 : 0);
                        applyFilters();
                    },
                    error: function () {
                        box.prop('checked', !wanted);
                        alert('Could not update status. Please try again.');
                    },
                    complete: function () { box.prop('disabled', false); }
                });
            });

            // Drag to reorder (only when no filter is active)
            sortable = new Sortable(tbody, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: function () {
                    var order = [];
                    $('#sortable-rows tr[data-id]').each(function () { order.push($(this).attr('data-id')); });
                    $.ajax({
                        url: "{{ route('content.reorder') }}",
                        method: 'POST',
                        data: { _token: '{{ csrf_token() }}', order: order }
                    });
                }
            });

            applyFilters();
        });
    </script>
@endpush
