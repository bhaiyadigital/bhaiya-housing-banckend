@extends('layouts.backend')
@section('title', 'Edit Project')
@section('content')

    <div class="container mt-2">
        <form action="{{ route('content.update', [$type, $content->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('post')
            <input type="hidden" name="type" value="project">
            <input type="hidden" name="id" value="{{ $content->id }}">

            <div class="card card-success card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Edit Project — {{ $content->title }}</div>
                    <div class="card-tools">
                        <a href="{{ route('content.index', $type) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    {{-- Row 1: Basic Info --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Project Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                {{-- আইডি 'projectTitle' যোগ করা হয়েছে --}}
                                <input type="text" class="form-control" name="title" id="projectTitle" required
                                    value="{{ $content->title }}">
                                <button type="button" class="btn btn-outline-secondary" onclick="generateSlug()">
                                    <i class="bi bi-link-45deg"></i> Generate Slug
                                </button>
                            </div>
                        </div>

                        {{-- স্লাগ ফিল্ড (name কলাম) --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">URL Slug (Name) <span class="text-danger">*</span></label>
                            {{-- ডাটাবেজ থেকে $content->name এখানে আসবে --}}
                            <input type="text" class="form-control" name="name" id="projectSlug" required
                                value="{{ $content->name }}" placeholder="url-friendly-name">
                            <small class="text-muted">URL: bhaiya.com/project/<strong>{{ $content->name }}</strong></small>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Project Type <span class="text-danger">*</span></label>
                            <select name="short" class="form-select" required>
                                <option value="">-- Select --</option>
                                <option value="Residential" {{ $content->short === 'Residential' ? 'selected' : '' }}>
                                    Residential</option>
                                <option value="Commercial" {{ $content->short === 'Commercial' ? 'selected' : '' }}>
                                    Commercial</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ $content->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $content->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Location / Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="location" required
                            value="{{ $content->location }}">
                    </div>

                    {{-- Extra JSON Builder --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Project Details</label>
                        <div class="card bg-light border">
                            <div class="card-body pb-0">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Project Status</label>
                                        @php
                                            $knownStatuses = ['ongoing', 'upcoming', 'complete'];
                                            $knownAvailability = ['available', 'limited-units-available', 'sold-out'];
                                            $rawStatus = $extra['status'] ?? '';
                                            // Old records kept Available/Sold Out inside status, or only the sold_out flag.
                                            $currentAvailability = $extra['availability']
                                                ?? (in_array($rawStatus, $knownAvailability, true)
                                                    ? $rawStatus
                                                    : (!empty($extra['sold_out']) ? 'sold-out' : ''));
                                            $currentStatus = in_array($rawStatus, $knownAvailability, true) ? '' : $rawStatus;
                                            $isCustomStatus = $currentStatus !== '' && !in_array($currentStatus, $knownStatuses, true);
                                            $isCustomAvailability = $currentAvailability !== '' && !in_array($currentAvailability, $knownAvailability, true);
                                        @endphp
                                            <select name="extra_status" id="extraStatus" class="form-select form-select-sm">
                                                <option value="" {{ $currentStatus === '' ? 'selected' : '' }}>-- Select --</option>
                                                <option value="ongoing"
                                                    {{ $currentStatus === 'ongoing' ? 'selected' : '' }}>Ongoing
                                                </option>
                                                <option value="upcoming"
                                                    {{ $currentStatus === 'upcoming' ? 'selected' : '' }}>Upcoming
                                                </option>
                                                <option value="complete"
                                                    {{ $currentStatus === 'complete' ? 'selected' : '' }}>Handover
                                                </option>
                                            </select>
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 mt-2"
                                            onclick="toggleCustomStatus()">+ Add Status</button>
                                        <div id="customStatusRow" class="mt-2" style="display:{{ $isCustomStatus ? 'block' : 'none' }};">
                                            <input type="text" name="extra_custom_status" id="extraCustomStatus"
                                                class="form-control form-control-sm" maxlength="80"
                                                value="{{ $isCustomStatus ? $currentStatus : '' }}"
                                                placeholder="Custom status, e.g. Ready to Move">
                                            <small class="text-muted">Custom status likhle dropdown er bodle etai show korbe.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Project Availability</label>
                                            <select name="extra_availability" id="extraAvailability" class="form-select form-select-sm">
                                                <option value="" {{ $currentAvailability === '' ? 'selected' : '' }}>-- Select --</option>
                                                <option value="available"
                                                    {{ $currentAvailability === 'available' ? 'selected' : '' }}>Available
                                                </option>
                                                <option value="limited-units-available"
                                                    {{ $currentAvailability === 'limited-units-available' ? 'selected' : '' }}>Limited Units Available
                                                </option>
                                                <option value="sold-out"
                                                    {{ $currentAvailability === 'sold-out' ? 'selected' : '' }}>Sold Out
                                                </option>
                                            </select>
                                        <div id="availabilityTextRow" class="mt-2" style="display:{{ $currentAvailability === 'available' ? 'block' : 'none' }};">
                                            <input type="text" name="extra_availability_text" id="extraAvailabilityText"
                                                class="form-control form-control-sm" maxlength="120"
                                                value="{{ $extra['availability_text'] ?? '' }}"
                                                placeholder="Write availability text">
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 mt-2"
                                            onclick="toggleCustomAvailability()">+ Add Availability</button>
                                        <div id="customAvailabilityRow" class="mt-2" style="display:{{ $isCustomAvailability ? 'block' : 'none' }};">
                                            <input type="text" name="extra_custom_availability" id="extraCustomAvailability"
                                                class="form-control form-control-sm" maxlength="80"
                                                value="{{ $isCustomAvailability ? $currentAvailability : '' }}"
                                                placeholder="Custom availability, e.g. Booking Open">
                                            <small class="text-muted">Custom availability likhle dropdown er bodle etai show korbe.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small">Size / Apartment Types</label>
                                        <div id="sizeRows">
                                            @php
                                                $sizes = isset($extra['size'])
                                                    ? (is_array($extra['size'])
                                                        ? $extra['size']
                                                        : [$extra['size']])
                                                    : [''];
                                            @endphp
                                            @foreach ($sizes as $sz)
                                                <div class="size-row d-flex gap-2 mb-2 align-items-center">
                                                    <input type="text" name="extra_size[]"
                                                        class="form-control form-control-sm" value="{{ $sz }}"
                                                        placeholder="e.g. Type A - 1558 Sq. ft.">
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="removeSizeRow(this)" title="Remove">−</button>
                                                </div>
                                            @endforeach
                                            <div class="size-row d-flex gap-2 mb-2 align-items-center">
                                                <button type="button" class="btn btn-sm btn-outline-success w-100"
                                                    onclick="addSizeRow()">+ Add Type</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Building Height</label>
                                        <input type="text" name="extra_height" id="extraHeight"
                                            class="form-control form-control-sm"
                                            value="{{ $extra['building_height'] ?? '' }}" placeholder="G+M+8">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Facing</label>
                                        <select name="extra_facing" id="extraFacing" class="form-select form-select-sm">
                                            <option value="">-- Select --</option>
                                            @foreach (['North', 'South', 'East', 'West', 'North-East', 'North-West', 'South-East', 'South-West', 'East-West', 'North-South'] as $dir)
                                                <option value="{{ $dir }}"
                                                    {{ ($extra['facing'] ?? '') === $dir ? 'selected' : '' }}>
                                                    {{ $dir }}</option>
                                            @endforeach
                                        </select>
                                        @php($isCustomFacing = !empty($extra['facing']) && !in_array($extra['facing'], ['North', 'South', 'East', 'West', 'North-East', 'North-West', 'South-East', 'South-West', 'East-West', 'North-South'], true))
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 mt-2"
                                            onclick="toggleCustomFacing()">+ Add Facing</button>
                                        <div id="customFacingRow" class="mt-2" style="display:{{ $isCustomFacing ? 'block' : 'none' }};">
                                            <input type="text" name="extra_custom_facing" id="extraCustomFacing"
                                                class="form-control form-control-sm" maxlength="80"
                                                value="{{ $isCustomFacing ? $extra['facing'] : '' }}"
                                                placeholder="Custom facing, e.g. South-East Facing">
                                            <small class="text-muted">Custom facing likhle dropdown er bodle etai show korbe.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small">Google Map Embed URL</label>
                                        <input type="text" name="extra_map" id="extraMap"
                                            class="form-control form-control-sm"
                                            placeholder="Optional: Paste embed URL here"
                                            value="{{ old('extra_map', $extra['map_url'] ?? '') }}">
                                        <small class="text-muted">Copy only the <b>src</b> URL from Google Maps Embed
                                            code.</small>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Featured?</label>
                                        <select name="extra_featured" id="extraFeatured"
                                            class="form-select form-select-sm">
                                            <option value="false" {{ empty($extra['featured']) ? 'selected' : '' }}>No
                                            </option>
                                            <option value="true" {{ !empty($extra['featured']) ? 'selected' : '' }}>Yes
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            {{-- Featured features: text list, shown on the page when Featured? = Yes --}}
                            @include('backend.content.partials.featured-features', ['features' => $extra['features'] ?? []])
                            </div>
                        </div>
                    </div>

                    {{-- Custom Key / Name / Value fields --}}
                    @include('backend.content.partials.custom-fields', ['customFields' => $extra['custom_fields'] ?? []])
                    {{-- Descriptions with Individual Status --}}
                    <div class="row mt-4">
                        {{-- Body 3: Short Description --}}
                        <div class="col-md-10 mb-3">
                            <label class="form-label fw-semibold">Short Description (Box 3)</label>
                            <textarea class="form-control" name="body_3" rows="3">{{ $content->body_3 }}</textarea>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Box 3 Status</label>
                            <select name="extra_status_body_3" class="form-select">
                                <option value="1" {{ ($extra['status_body_3'] ?? '1') == '1' ? 'selected' : '' }}>
                                    Active</option>
                                <option value="0" {{ ($extra['status_body_3'] ?? '1') == '0' ? 'selected' : '' }}>
                                    Inactive</option>
                            </select>
                        </div>

                        {{-- Body 1: Main Description --}}
                        <div class="col-md-10 mb-3">
                            <label class="form-label fw-semibold">Description (Box 1)</label>
                            <textarea class="ckeditor form-control" name="body" rows="4">{!! $content->body !!}</textarea>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Box 1 Status</label>
                            <select name="extra_status_body" class="form-select">
                                <option value="1" {{ ($extra['status_body'] ?? '1') == '1' ? 'selected' : '' }}>
                                    Active</option>
                                <option value="0" {{ ($extra['status_body'] ?? '1') == '0' ? 'selected' : '' }}>
                                    Inactive</option>
                            </select>
                        </div>

                        {{-- Body 2: Description Box 2 --}}
                        <div class="col-md-10 mb-3">
                            <label class="form-label fw-semibold">Description Box 2</label>
                            <textarea class="ckeditor form-control" name="body_2" rows="4">{!! $content->body_2 !!}</textarea>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Box 2 Status</label>
                            <select name="extra_status_body_2" class="form-select">
                                <option value="1" {{ ($extra['status_body_2'] ?? '1') == '1' ? 'selected' : '' }}>
                                    Active</option>
                                <option value="0" {{ ($extra['status_body_2'] ?? '1') == '0' ? 'selected' : '' }}>
                                    Inactive</option>
                            </select>
                        </div>

                        {{-- Body 4: Description Box 4 --}}
                        <div class="col-12 mb-4">
                            <div class="bg-light p-3 border rounded">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label fw-bold text-primary">Description Title 4</label>
                                        <input type="text" name="extra_title_body_4" class="form-control"
                                            value="{{ $extra['title_body_4'] ?? '' }}"
                                            placeholder="Project Details / Features">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Box 4 Status</label>
                                        <select name="extra_status_body_4" class="form-select">
                                            <option value="1"
                                                {{ ($extra['status_body_4'] ?? '1') == '1' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0"
                                                {{ ($extra['status_body_4'] ?? '1') == '0' ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Description Box 4</label>
                                        <textarea class="ckeditor form-control" name="body_4" id="body_4">{!! $content->body_4 !!}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Thumbnail --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-semibold mb-0">Thumbnail Image</label>
                                <span class="badge bg-light text-primary border" style="font-size: 11px; font-weight: 600;" title="Recommended aspect ratio and dimensions">
                                    <i class="bi bi-aspect-ratio me-1"></i>800 × 500 px (16:10, Max: 500 KB)
                                </span>
                            </div>
                            @if ($content->img_path)
                                <div class="mb-2 d-flex align-items-center gap-3 p-2 border rounded bg-light" style="max-width: fit-content;">
                                    <img src="{{ asset($content->img_path) }}" alt="Current image" title="Currently saved image" id="thumbCurrent"
                                        style="height:80px; border-radius:4px; border:1px solid #dee2e6;"
                                        onload="displayImageDimensions(this, 'thumbCurrentDim')">
                                    <div>
                                        <span class="badge bg-light text-dark border p-1 px-2 mb-1 d-inline-block" id="thumbCurrentDim" style="font-size: 11px; font-weight: 600;">
                                            <i class="bi bi-arrows-fullscreen me-1 text-primary"></i>Measuring...
                                        </span>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input border-danger" type="checkbox"
                                                name="delete_img_path" id="deleteThumb" value="1"
                                                onchange="toggleShade('thumbCurrent', this)">
                                            <label class="form-check-label text-danger small fw-semibold"
                                                for="deleteThumb">Delete</label>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <input type="file" class="form-control" name="img_path" accept="image/*"
                                onchange="previewSingleWithDimensions(this, 'thumbPreview')">
                            <div class="mt-2 d-flex gap-2 flex-wrap" id="thumbPreview"></div>
                        </div>

                        {{-- Video --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Video</label>
                            @if ($content->video_path)
                                <div class="mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <video id="videoCurrentPreview" controls
                                            style="height:100px; border-radius:4px; border:1px solid #dee2e6;">
                                            <source src="{{ asset($content->video_path) }}">
                                        </video>
                                        <div>
                                            <div class="badge bg-secondary d-block mb-1">
                                                {{ basename($content->video_path) }}</div>
                                            <div class="form-check mb-0">
                                                <input class="form-check-input border-danger" type="checkbox"
                                                    name="delete_video" id="deleteVideo" value="1"
                                                    onchange="toggleShade('videoCurrentPreview', this)">
                                                <label class="form-check-label text-danger small"
                                                    for="deleteVideo">Delete</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <input type="file" class="form-control" name="video_path" accept="video/mp4"
                                onchange="previewVideo(this)">
                            <div class="mt-2" id="videoPreview"></div>
                            <small class="text-muted">নতুন file upload না করলে আগেরটা থাকবে।</small>
                        </div>
                    </div>

                    {{-- Project photos: one list for saved + new photos (set cover, reorder, remove) --}}
                    @include('backend.content.partials.project-images', ['existingImages' => $imgPaths ?? []])

                    {{-- SEO --}}
                    <div class="card border mt-3">
                        <div class="card-header bg-light py-2 cursor-pointer" data-bs-toggle="collapse"
                            data-bs-target="#seoSection">
                            <small class="fw-semibold">⚙ SEO (optional)</small>
                        </div>
                        <div class="collapse" id="seoSection">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small">Meta Title</label>
                                        <input type="text" class="form-control form-control-sm" name="meta_title"
                                            value="{{ $content->meta_title }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small">Meta Keywords</label>
                                        <input type="text" class="form-control form-control-sm" name="meta_keywords"
                                            value="{{ $content->meta_keywords }}">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label small">Meta Description</label>
                                        <textarea class="form-control form-control-sm" name="meta_description" rows="4">{{ $content->meta_description }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>{{-- /card-body --}}
                <div class="card-footer">
                    <button type="submit" class="btn btn-success px-5">Update Project</button>
                    <a href="{{ route('projects.show', $content->name ?? $content->id) }}" target="_blank"
                        class="btn btn-dark  text-white">
                        <i class="fa-solid fa-eye mr-1"></i> View Content
                    </a>
                    <a href="{{ route('content.index', $type) }}" class="btn btn-secondary ms-2">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="{{ asset('backend/summernote/summernote.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('backend/summernote/summernote.css') }}">
    <script src="{{ asset('backend/tinymce/js/tinymce/tinymce.min.js') }}"></script>

    <style>
        .img-shaded {
            opacity: .25;
            outline: 2px solid red;
            border-radius: 4px;
        }

        .preview-wrap {
            position: relative;
            text-align: center;
        }

        .preview-wrap .remove-btn {
            position: absolute;
            top: -6px;
            right: -6px;
            background: red;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            line-height: 18px;
            cursor: pointer;
            padding: 0;
        }
    </style>

    <script>
        // ════════════════════════════════════════════════════════
        // Summernote editors
        // ════════════════════════════════════════════════════════
        $(document).ready(function() {
            tinymce.init({
                selector: '.ckeditor',
                license_key: 'gpl',
                height: 380,
                menubar: false,
                plugins: ['advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview', 'anchor',
                    'searchreplace', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media',
                    'table', 'help', 'wordcount',
                ],
                // 👇 এখানে image কে backcolor এর ঠিক পরে নিয়ে আসা হয়েছে
                toolbar: 'undo redo | blocks fontsize | bold italic forecolor backcolor image | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link media code removeformat',
                color_map: [
                    "000000", "Black",
                    "66267b", "Purple (Brand)",
                    "ce9131", "Gold",
                    "FF0000", "Red",
                    "008000", "Green",
                    "0000FF", "Blue",
                    "808080", "Gray",
                    "ffffff", "White"
                ],
                content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px; color: #333; }',
                paste_data_images: true,
                automatic_uploads: false,
                file_picker_types: 'image',
                file_picker_callback: function(cb) {
                    var inp = document.createElement('input');
                    inp.setAttribute('type', 'file');
                    inp.setAttribute('accept', 'image/*');
                    inp.onchange = function() {
                        var reader = new FileReader();
                        reader.onload = function() {
                            cb(reader.result, {
                                title: inp.files[0].name
                            });
                        };
                        reader.readAsDataURL(inp.files[0]);
                    };
                    inp.click();
                }
            });
        });

        const $tooltip = $('<div id="tag-tooltip" style="' +
            'position:fixed;' +
            'background:#333;' +
            'color:#fff;' +
            'padding:3px 8px;' +
            'border-radius:4px;' +
            'font-size:11px;' +
            'font-family:monospace;' +
            'pointer-events:none;' +
            'z-index:99999;' +
            'display:none;' +
            '"></div>');
        $('body').append($tooltip);

        function updateTagInfo(e) {
            const selection = window.getSelection();
            if (!selection || selection.rangeCount === 0) return;
            let node = selection.anchorNode;
            if (node && node.nodeType === Node.TEXT_NODE) node = node.parentNode;
            let tagName = null,
                current = node;
            while (current && current !== document) {
                const tag = current.tagName ? current.tagName.toLowerCase() : '';
                if (['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'blockquote', 'li'].includes(tag)) {
                    tagName = tag.toUpperCase();
                    break;
                }
                current = current.parentNode;
            }
            if (!tagName) {
                $tooltip.hide();
                return;
            }
            $tooltip.html(`&lt;${tagName}&gt;`).css({
                left: (e.clientX + 10) + 'px',
                top: (e.clientY - 30) + 'px'
            }).show();
            clearTimeout(window._tagTooltipTimer);
            window._tagTooltipTimer = setTimeout(() => $tooltip.hide(), 2000);
        }

        // ════════════════════════════════════════════════════════
        // Shade helper — thumbnail / video delete checkbox
        // ════════════════════════════════════════════════════════
        function toggleShade(elemId, checkbox) {
            const el = document.getElementById(elemId);
            if (el) el.classList.toggle('img-shaded', checkbox.checked);
        }

        // ════════════════════════════════════════════════════════
        // Helper functions for image dimension measurement
        // ════════════════════════════════════════════════════════
        function displayImageDimensions(imgEl, badgeId) {
            const badge = document.getElementById(badgeId);
            if (!badge) return;
            if (imgEl.naturalWidth && imgEl.naturalHeight) {
                badge.innerHTML = `<i class="bi bi-arrows-fullscreen me-1 text-primary"></i>Current: ${imgEl.naturalWidth} × ${imgEl.naturalHeight} px`;
            }
        }

        function displayCompactDimensions(imgEl, badgeId) {
            const badge = document.getElementById(badgeId);
            if (!badge) return;
            if (imgEl.naturalWidth && imgEl.naturalHeight) {
                badge.textContent = `${imgEl.naturalWidth} × ${imgEl.naturalHeight}`;
            }
        }

        function previewSingleWithDimensions(input, previewId) {
            const preview = document.getElementById(previewId);
            preview.innerHTML = '';
            if (!input.files || !input.files[0]) return;

            const file = input.files[0];
            const sizeFormatted = file.size > 1024 * 1024
                ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                : (file.size / 1024).toFixed(1) + ' KB';

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    preview.innerHTML = `
                        <div class="card p-2 border shadow-sm position-relative" style="max-width: 220px; background: #fff;">
                            <img src="${e.target.result}" alt="Image preview" title="Preview of the selected file" style="width: 100%; height: 110px; object-fit: cover; border-radius: 4px;" class="border">
                            <div class="mt-2 text-center">
                                <span class="badge bg-primary text-white p-1 px-2 mb-1 d-inline-block" style="font-size: 11px;">
                                    <i class="bi bi-arrows-fullscreen me-1"></i>New: ${this.naturalWidth} × ${this.naturalHeight} px
                                </span>
                                <div class="text-muted small" style="font-size: 11px;">${file.name.substring(0, 18)} (${sizeFormatted})</div>
                            </div>
                            <button type="button" class="remove-btn" style="position:absolute;top:-7px;right:-7px;width:20px;height:20px;border-radius:50%;background:red;color:#fff;border:none;font-size:13px;line-height:18px;cursor:pointer;padding:0;z-index:10;" onclick="clearEditSingleInput('${input.name}', '${previewId}')">&times;</button>
                        </div>
                    `;
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        function clearEditSingleInput(inputName, previewId) {
            const inp = document.querySelector(`input[name="${inputName}"]`);
            if (inp) inp.value = '';
            const prev = document.getElementById(previewId);
            if (prev) prev.innerHTML = '';
        }

        // ════════════════════════════════════════════════════════
        // Thumbnail — single preview with × remove
        // ════════════════════════════════════════════════════════
        function previewSingle(input, previewId) {
            const preview = document.getElementById(previewId);
            preview.innerHTML = '';
            if (!input.files || !input.files[0]) return;

            const wrap = document.createElement('div');
            wrap.className = 'preview-wrap';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(input.files[0]);
            img.alt = img.title = 'Image preview';
            img.style.cssText = 'height:80px; width:100px; object-fit:cover; border-radius:4px; border:1px solid #dee2e6;';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'remove-btn';
            btn.innerHTML = '&times;';
            btn.onclick = () => {
                input.value = '';
                preview.innerHTML = '';
            };

            wrap.appendChild(img);
            wrap.appendChild(btn);
            preview.appendChild(wrap);
        }

        // ════════════════════════════════════════════════════════
        // Video — preview with × remove
        // ════════════════════════════════════════════════════════
        function previewVideo(input) {
            const preview = document.getElementById('videoPreview');
            preview.innerHTML = '';
            if (!input.files || !input.files[0]) return;

            const wrap = document.createElement('div');
            wrap.className = 'preview-wrap d-inline-block';

            const video = document.createElement('video');
            video.src = URL.createObjectURL(input.files[0]);
            video.controls = true;
            video.style.cssText = 'height:100px; border-radius:4px; border:1px solid #dee2e6;';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'remove-btn';
            btn.innerHTML = '&times;';
            btn.onclick = () => {
                input.value = '';
                preview.innerHTML = '';
            };

            wrap.appendChild(video);
            wrap.appendChild(btn);
            preview.appendChild(wrap);
        }

        // ── Custom project status ──────────────────────────────────
        function toggleCustomStatus() {
            const row = document.getElementById('customStatusRow');
            const input = document.getElementById('extraCustomStatus');
            const opening = row.style.display === 'none';
            row.style.display = opening ? 'block' : 'none';
            if (opening) {
                input.focus();
            } else {
                input.value = '';
            }
        }

        // ── Custom project availability ────────────────────────────
        function toggleCustomAvailability() {
            const row = document.getElementById('customAvailabilityRow');
            const input = document.getElementById('extraCustomAvailability');
            const opening = row.style.display === 'none';
            row.style.display = opening ? 'block' : 'none';
            if (opening) {
                input.focus();
            } else {
                input.value = '';
            }
        }


        // ── Availability free text (only when Available is selected) ──
        function toggleAvailabilityText() {
            const select = document.getElementById('extraAvailability');
            const row = document.getElementById('availabilityTextRow');
            if (select && row) {
                row.style.display = select.value === 'available' ? 'block' : 'none';
            }
        }
        document.getElementById('extraAvailability')?.addEventListener('change', toggleAvailabilityText);
        toggleAvailabilityText();

        // ── Custom project facing ──────────────────────────────────
        function toggleCustomFacing() {
            const row = document.getElementById('customFacingRow');
            const input = document.getElementById('extraCustomFacing');
            const opening = row.style.display === 'none';
            row.style.display = opening ? 'block' : 'none';
            if (opening) {
                input.focus();
            } else {
                input.value = '';
            }
        }

        // ── Size rows ──────────────────────────────────────────────
        function addSizeRow() {
            const container = document.getElementById('sizeRows');
            // "Add Type" button row এর আগে insert করো
            const addBtnRow = container.querySelector('.size-row:last-child');

            const row = document.createElement('div');
            row.className = 'size-row d-flex gap-2 mb-2 align-items-center';
            row.innerHTML = `
        <input type="text" name="extra_size[]" class="form-control form-control-sm"
            placeholder="e.g. Type B - 1552 Sq. ft.">
        <button type="button" class="btn btn-sm btn-outline-danger"
            onclick="removeSizeRow(this)" title="Remove">−</button>
    `;
            container.insertBefore(row, addBtnRow);
            row.querySelector('input').focus();
        }

        function removeSizeRow(btn) {
            const row = btn.closest('.size-row');
            // কমপক্ষে ১টা input row থাকবে
            const inputRows = document.querySelectorAll('#sizeRows input[name="extra_size[]"]');
            if (inputRows.length <= 1) {
                row.querySelector('input').value = '';
                return;
            }
            row.remove();
        }
    </script>
    <script>
        // স্লাগ জেনারেট করার ফাংশন
        function generateSlug() {
            const titleInput = document.getElementById('projectTitle');
            const slugInput = document.getElementById('projectSlug');

            if (!titleInput.value) {
                alert('Please enter a project name first.');
                return;
            }

            const slug = titleInput.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '') // স্পেশাল ক্যারেক্টার রিমুভ
                .replace(/[\s_-]+/g, '-') // স্পেসকে ড্যাশ করা
                .replace(/^-+|-+$/g, ''); // শুরু ও শেষের ড্যাশ রিমুভ

            slugInput.value = slug;
        }

        // টাইটেল পরিবর্তন করলে অটো স্লাগ সাজেস্ট করবে
        document.getElementById('projectTitle').addEventListener('input', function() {
            const slugInput = document.getElementById('projectSlug');
            // এডিট ফর্মে অটো স্লাগ না হওয়া ভালো, তবে ইউজার চাইলে এই লজিক রাখতে পারেন
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');

            // যদি ইউজার নতুন কিছু টাইপ করে তবেই আপডেট হবে
            // slugInput.value = slug;
        });
        document.addEventListener('DOMContentLoaded', function() {
            // Check pre-existing images in case onload already fired
            const thumb = document.getElementById('thumbCurrent');
            if (thumb && thumb.complete && thumb.naturalWidth) {
                displayImageDimensions(thumb, 'thumbCurrentDim');
            }
        });
    </script>
@endpush
