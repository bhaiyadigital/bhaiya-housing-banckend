@extends('layouts.backend')
@section('title', 'Create Project')
@section('content')

    <div class="container mt-2">
        <form action="{{ route('content.store', $type) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="project">

            <div class="card card-success card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Create New Project</div>
                    <div class="card-tools">
                        <a href="{{ route('content.index', $type) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">

                    {{-- Row 1: Basic Info --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Project Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="title" id="projectTitle" required
                                    placeholder="Enter project full name">
                                <button type="button" class="btn btn-outline-secondary" onclick="generateSlug()">
                                    <i class="bi bi-link-45deg"></i> Generate Slug
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">URL Slug (Name) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="projectSlug" required
                                placeholder="url-friendly-name">
                            <small class="text-muted">This will be used in the URL:
                                bhaiya.com/project/<strong>slug-name</strong></small>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Project Type <span class="text-danger">*</span></label>
                            <select name="short" class="form-select" required>
                                <option value="">-- Select --</option>
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Location / Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="location" required>
                    </div>

                    {{-- Extra JSON Builder --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Project Details</label>
                        <div class="card bg-light border">
                            <div class="card-body pb-0">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Project Status</label>
                                            <select name="extra_status" id="extraStatus" class="form-select form-select-sm">
                                                <option value="">-- Select --</option>
                                                <option value="ongoing" selected>Ongoing</option>
                                                <option value="upcoming">Upcoming</option>
                                                <option value="complete">Handover</option>
                                            </select>
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 mt-2"
                                            onclick="toggleCustomStatus()">+ Add Status</button>
                                        <div id="customStatusRow" class="mt-2" style="display:none;">
                                            <input type="text" name="extra_custom_status" id="extraCustomStatus"
                                                class="form-control form-control-sm" maxlength="80"
                                                placeholder="Custom status, e.g. Ready to Move">
                                            <small class="text-muted">Custom status likhle dropdown er bodle etai show korbe.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Project Availability</label>
                                            <select name="extra_availability" id="extraAvailability" class="form-select form-select-sm">
                                                <option value="">-- Select --</option>
                                                <option value="available">Available</option>
                                                <option value="limited-units-available">Limited Units Available</option>
                                                <option value="sold-out">Sold Out</option>
                                            </select>
                                        <div id="availabilityTextRow" class="mt-2" style="display:none;">
                                            <input type="text" name="extra_availability_text" id="extraAvailabilityText"
                                                class="form-control form-control-sm" maxlength="120"
                                                placeholder="Write availability text">
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 mt-2"
                                            onclick="toggleCustomAvailability()">+ Add Availability</button>
                                        <div id="customAvailabilityRow" class="mt-2" style="display:none;">
                                            <input type="text" name="extra_custom_availability" id="extraCustomAvailability"
                                                class="form-control form-control-sm" maxlength="80"
                                                placeholder="Custom availability, e.g. Booking Open">
                                            <small class="text-muted">Custom availability likhle dropdown er bodle etai show korbe.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small">Size / Apartment Types</label>
                                        <div id="sizeRows">
                                            <div class="size-row d-flex gap-2 mb-2 align-items-center">
                                                <input type="text" name="extra_size[]"
                                                    class="form-control form-control-sm"
                                                    placeholder="e.g. Type A - 1558 Sq. ft.">
                                                <button type="button" class="btn btn-sm btn-outline-success"
                                                    onclick="addSizeRow()" title="Add row">+</button>
                                            </div>
                                        </div>
                                        <small class="text-muted">Multiple type + press</small>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Building Height</label>
                                        <input type="text" name="extra_height" id="extraHeight"
                                            class="form-control form-control-sm" placeholder="G+M+8">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Facing</label>
                                        <select name="extra_facing" id="extraFacing" class="form-select form-select-sm">
                                            <option value="">-- Select --</option>
                                            @foreach (['North', 'South', 'East', 'West', 'North-East', 'North-West', 'South-East', 'South-West', 'East-West', 'North-South'] as $dir)
                                                <option value="{{ $dir }}">{{ $dir }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn btn-sm btn-outline-success w-100 mt-2"
                                            onclick="toggleCustomFacing()">+ Add Facing</button>
                                        <div id="customFacingRow" class="mt-2" style="display:none;">
                                            <input type="text" name="extra_custom_facing" id="extraCustomFacing"
                                                class="form-control form-control-sm" maxlength="80"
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
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label small">Featured?</label>
                                        <select name="extra_featured" id="extraFeatured"
                                            class="form-select form-select-sm">
                                            <option value="false">No</option>
                                            <option value="true">Yes</option>
                                        </select>
                                    </div>
                                </div>
                            {{-- Featured features: text list, shown on the page when Featured? = Yes --}}
                            @include('backend.content.partials.featured-features', ['features' => []])
                            </div>
                        </div>
                    </div>

                    {{-- Custom Key / Name / Value fields --}}
                    @include('backend.content.partials.custom-fields', ['customFields' => []])
                    {{-- Descriptions --}}
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">ShortDescription</label>
                            <textarea class=" form-control" name="body_3" rows="4"></textarea>
                        </div>

                    </div>
                    {{-- Descriptions with Individual Status & Titles --}}
                    <div class="row mt-4">
                       <div class="col-md-10 mb-3">
                            <label class="form-label fw-semibold">Description (Box 1)</label>
                            <textarea class="ckeditor form-control" name="body" rows="4"></textarea>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Box 1 Status</label>
                            <select name="extra_status_body" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- Body 2: Description Box 2 --}}
                        <div class="col-md-10 mb-3">
                            <label class="form-label fw-semibold">Description Box 2</label>
                            <textarea class="ckeditor form-control" name="body_2" id="body_2" rows="4"></textarea>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Box 2 Status</label>
                            <select name="extra_status_body_2" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        {{-- Body 4: Special Collapsible Box (শুধুমাত্র এটিতে টাইটেল ইনপুট থাকবে) --}}
                        <div class="col-12 mb-4">
                            <div class="bg-light p-3 border rounded">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label class="form-label fw-bold text-primary">Description Box 4 Title</label>
                                        <input type="text" name="extra_title_body_4" class="form-control" placeholder="Project Details / Features">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">Box 4 Status</label>
                                        <select name="extra_status_body_4" class="form-select">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Description Box 4</label>
                                        <textarea class="ckeditor form-control" name="body_4" id="body_4"></textarea>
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
                            <input type="file" class="form-control" name="img_path" accept="image/*"
                                onchange="previewSingleWithDimensions(this, 'thumbPreview')">
                            <div class="mt-2 d-flex gap-2 flex-wrap" id="thumbPreview"></div>
                        </div>

                        {{-- Video --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Video</label>
                            <input type="file" class="form-control" name="video_path" accept="video/mp4"
                                onchange="previewVideo(this)">
                            <div class="mt-2" id="videoPreview"></div>
                        </div>
                    </div>

                    {{-- Project photos: one list for new photos (set cover, reorder, remove) --}}
                    @include('backend.content.partials.project-images', ['existingImages' => []])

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
                                        <input type="text" class="form-control form-control-sm" name="meta_title">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small">Meta Keywords</label>
                                        <input type="text" class="form-control form-control-sm" name="meta_keywords">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label small">Meta Description</label>
                                        <textarea class="form-control form-control-sm" name="meta_description" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success px-5">Create Project</button>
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
        // Summernote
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
        // Thumbnail — single preview with Live Dimensions
        // ════════════════════════════════════════════════════════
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
                                    <i class="bi bi-arrows-fullscreen me-1"></i>${this.naturalWidth} × ${this.naturalHeight} px
                                </span>
                                <div class="text-muted small" style="font-size: 11px;">${file.name.substring(0, 18)} (${sizeFormatted})</div>
                            </div>
                            <button type="button" class="remove-btn" style="position:absolute;top:-7px;right:-7px;width:20px;height:20px;border-radius:50%;background:red;color:#fff;border:none;font-size:13px;line-height:18px;cursor:pointer;padding:0;z-index:10;" onclick="clearSingleInput('${input.name}', '${previewId}')">&times;</button>
                        </div>
                    `;
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        function clearSingleInput(inputName, previewId) {
            const inp = document.querySelector(`input[name="${inputName}"]`);
            if (inp) inp.value = '';
            const prev = document.getElementById(previewId);
            if (prev) prev.innerHTML = '';
        }

        // ════════════════════════════════════════════════════════
        // Video — preview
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
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');

            slugInput.value = slug;
        }

        document.getElementById('projectTitle').addEventListener('input', function() {
            const slugInput = document.getElementById('projectSlug');
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
        });
    </script>
@endpush
