{{--
    Project photos manager (used on both "Create Project" and "Edit Project").

    One single list holds every photo - the ones already saved and the newly chosen ones -
    so any photo can be made the Cover, moved, or removed without deleting the others.

    Expects (optional):  $existingImages  => array of saved image paths, keyed by their index
    Sends to the server:
      img_paths[]     the NEW files, in the order they appear on screen
      image_order     final order, e.g. "e2,n0,e0,n1"  (eX = saved photo X, nX = X-th new file)
      delete_images[] indexes of saved photos the user removed
--}}
@php
    $pmExisting = [];
    foreach (($existingImages ?? []) as $pmIdx => $pmPath) {
        if (!empty($pmPath)) {
            $pmExisting[] = ['idx' => (int) $pmIdx, 'url' => asset($pmPath)];
        }
    }
@endphp

<style>
    .pm-tile { width: 176px; border: 1px solid #dee2e6; border-radius: 8px; background: #fff; overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .15s, border-color .15s; }
    .pm-tile.pm-cover { border: 2px solid #198754; box-shadow: 0 0 0 3px rgba(25, 135, 84, .12); }
    .pm-tile.pm-over { outline: 3px solid #0d6efd; }
    .pm-tile.pm-drag { opacity: .35; }
    .pm-thumb { position: relative; height: 118px; background: #f1f3f5; cursor: grab; }
    .pm-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; }
    .pm-num { position: absolute; top: 6px; left: 6px; background: rgba(0, 0, 0, .65); color: #fff; font-size: 12px; font-weight: 700; border-radius: 999px; min-width: 24px; height: 24px; line-height: 24px; text-align: center; padding: 0 6px; }
    .pm-new { position: absolute; top: 6px; right: 6px; background: #0d6efd; color: #fff; font-size: 10px; font-weight: 700; border-radius: 4px; padding: 2px 6px; letter-spacing: .04em; }
    .pm-role { font-size: 12px; font-weight: 600; text-align: center; padding: 5px 6px; color: #fff; }
    .pm-role.r-cover { background: #198754; } .pm-role.r-glance { background: #0d6efd; } .pm-role.r-gallery { background: #6f42c1; } .pm-role.r-slider { background: #495057; }
    .pm-actions { padding: 8px; display: flex; flex-direction: column; gap: 6px; }
    .pm-actions .pm-row { display: flex; gap: 6px; }
    .pm-actions .btn { font-size: 12px; padding: 3px 6px; }
    .pm-meta { font-size: 11px; color: #6c757d; text-align: center; padding: 0 6px 6px; word-break: break-all; }
    .pm-warn { color: #b45309; }
    #pmDrop { border: 2px dashed #adb5bd; border-radius: 10px; background: #f8f9fa; padding: 1.1rem; text-align: center; cursor: pointer; transition: .15s; }
    #pmDrop.pm-hover { border-color: #0d6efd; background: #e8f0fe; }
    .pm-removed { display: flex; align-items: center; gap: 8px; border: 1px solid #f1aeb5; background: #fff5f5; border-radius: 8px; padding: 4px 8px 4px 4px; }
    .pm-removed img { width: 54px; height: 38px; object-fit: cover; border-radius: 4px; opacity: .55; }
</style>

<div class="mb-3" id="photoManager">
    <div class="d-flex align-items-center justify-content-between mb-1 flex-wrap gap-2">
        <label class="form-label fw-semibold mb-0">Project Photos</label>
        <span class="badge bg-light text-primary border" style="font-size: 11px; font-weight: 600;">
            <i class="bi bi-aspect-ratio me-1"></i>Best size: 1200 × 800 px (landscape)
        </span>
    </div>


    <div class="d-flex gap-2 flex-wrap align-items-center mb-2" style="font-size: 12px;">
        <span class="badge" style="background:#198754">1st → Cover</span>
        <span class="badge" style="background:#0d6efd">2nd → At a Glance</span>
        <span class="badge" style="background:#6f42c1">3rd → Gallery Left</span>
        <span class="badge" style="background:#6f42c1">4th → Gallery Right</span>
        <span class="badge" style="background:#495057">5th+ → Slider</span>
        <span class="text-muted ms-auto" id="pmCount"></span>
    </div>

    <div id="pmGrid" class="d-flex gap-3 flex-wrap align-items-start mb-2"></div>
    <div id="pmEmpty" class="text-muted small mb-2" style="display:none;">No photos yet. Use Add Photos below.</div>

    <div id="pmRemovedWrap" class="mb-2" style="display:none;">
        <div class="small text-danger fw-semibold mb-1"><i class="bi bi-trash"></i> Will be removed when you save:</div>
        <div id="pmRemoved" class="d-flex gap-2 flex-wrap"></div>
    </div>

    <input type="file" id="pmFileInput" name="img_paths[]" multiple accept="image/*" style="display:none">
    <input type="hidden" name="image_order" id="pmOrder" value="">
    <div id="pmDeleteInputs"></div>

    <div id="pmDrop" role="button" tabindex="0">
        <i class="bi bi-cloud-upload fs-3 text-muted"></i>
        <div class="fw-semibold mt-1">Add Photos</div>
        <div class="text-muted small">Click to choose photos, or drag &amp; drop them here</div>
    </div>
</div>

<script>
    (function () {
        var SAVED = @json($pmExisting);
        var items = SAVED.map(function (s) { return { kind: 'existing', idx: s.idx, url: s.url }; });
        var removed = [];
        var dragFrom = null;

        var grid = document.getElementById('pmGrid');
        var drop = document.getElementById('pmDrop');
        var input = document.getElementById('pmFileInput');
        var orderInput = document.getElementById('pmOrder');
        var deleteBox = document.getElementById('pmDeleteInputs');
        var removedWrap = document.getElementById('pmRemovedWrap');
        var removedList = document.getElementById('pmRemoved');
        var emptyMsg = document.getElementById('pmEmpty');
        var countEl = document.getElementById('pmCount');

        function role(pos) {
            if (pos === 0) return { text: 'Cover', cls: 'r-cover', icon: '★ ' };
            if (pos === 1) return { text: 'At a Glance', cls: 'r-glance', icon: '' };
            if (pos === 2) return { text: 'Gallery Left', cls: 'r-gallery', icon: '' };
            if (pos === 3) return { text: 'Gallery Right', cls: 'r-gallery', icon: '' };
            return { text: 'Slider ' + (pos - 3), cls: 'r-slider', icon: '' };
        }

        function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

        // Keep the hidden form fields in step with what is on screen.
        function sync() {
            var dt = new DataTransfer();
            var tokens = [];
            var n = 0;
            items.forEach(function (it) {
                if (it.kind === 'existing') { tokens.push('e' + it.idx); }
                else { dt.items.add(it.file); tokens.push('n' + (n++)); }
            });
            input.files = dt.files;
            orderInput.value = tokens.join(',');
            deleteBox.innerHTML = removed.map(function (r) { return '<input type="hidden" name="delete_images[]" value="' + r.idx + '">'; }).join('');
            countEl.textContent = items.length ? items.length + (items.length === 1 ? ' photo' : ' photos') : '';
        }

        function render() {
            grid.innerHTML = '';
            items.forEach(function (it, i) {
                var r = role(i);
                var tile = document.createElement('div');
                tile.className = 'pm-tile' + (i === 0 ? ' pm-cover' : '');
                tile.setAttribute('draggable', 'true');
                tile.dataset.i = i;
                var meta = '';
                if (it.kind === 'new') {
                    var mb = it.file.size / 1048576;
                    meta = '<div class="pm-meta">' + esc(it.file.name) + '<br>' + mb.toFixed(1) + ' MB' +
                        (mb > 2 ? ' <span class="pm-warn">· large file</span>' : '') + '</div>';
                }
                tile.innerHTML =
                    '<div class="pm-thumb" title="Drag to reorder"><img src="' + it.url + '" alt="">' +
                    '<span class="pm-num">' + (i + 1) + '</span>' + (it.kind === 'new' ? '<span class="pm-new">NEW</span>' : '') + '</div>' +
                    '<div class="pm-role ' + r.cls + '">' + r.icon + r.text + '</div>' +
                    '<div class="pm-actions">' +
                    (i === 0 ? '<div class="text-center small text-success fw-semibold" style="padding:3px 0">✔ Current cover</div>'
                        : '<button type="button" class="btn btn-outline-success" data-act="cover"><i class="bi bi-star-fill"></i> Make Cover</button>') +
                    '<div class="pm-row">' +
                    '<button type="button" class="btn btn-outline-secondary flex-fill" data-act="left" title="Move earlier"' + (i === 0 ? ' disabled' : '') + '><i class="bi bi-arrow-left"></i></button>' +
                    '<button type="button" class="btn btn-outline-secondary flex-fill" data-act="right" title="Move later"' + (i === items.length - 1 ? ' disabled' : '') + '><i class="bi bi-arrow-right"></i></button>' +
                    '<button type="button" class="btn btn-outline-danger flex-fill" data-act="remove" title="Remove"><i class="bi bi-trash"></i></button>' +
                    '</div></div>' + meta;
                grid.appendChild(tile);
            });

            emptyMsg.style.display = items.length ? 'none' : 'block';

            removedList.innerHTML = '';
            removed.forEach(function (r, k) {
                var el = document.createElement('div');
                el.className = 'pm-removed';
                el.innerHTML = '<img src="' + r.url + '" alt=""><button type="button" class="btn btn-sm btn-outline-secondary" data-undo="' + k + '">Undo</button>';
                removedList.appendChild(el);
            });
            removedWrap.style.display = removed.length ? 'block' : 'none';
            sync();
        }

        function move(from, to) {
            if (to < 0 || to >= items.length || from === to) return;
            items.splice(to, 0, items.splice(from, 1)[0]);
            render();
        }

        grid.addEventListener('click', function (e) {
            var btn = e.target.closest('button[data-act]');
            if (!btn) return;
            var tile = btn.closest('.pm-tile');
            var i = parseInt(tile.dataset.i, 10);
            var act = btn.dataset.act;
            if (act === 'cover') move(i, 0);
            else if (act === 'left') move(i, i - 1);
            else if (act === 'right') move(i, i + 1);
            else if (act === 'remove') {
                var it = items[i];
                if (it.kind === 'existing') { removed.push(it); }
                else { try { URL.revokeObjectURL(it.url); } catch (x) {} }
                items.splice(i, 1);
                render();
            }
        });

        removedList.addEventListener('click', function (e) {
            var btn = e.target.closest('button[data-undo]');
            if (!btn) return;
            var it = removed.splice(parseInt(btn.dataset.undo, 10), 1)[0];
            // put it back at its original place among the saved photos when possible
            items.push(it);
            items.sort(function (a, b) {
                if (a.kind === 'existing' && b.kind === 'existing') return a.idx - b.idx;
                return 0;
            });
            render();
        });

        // drag & drop to reorder
        grid.addEventListener('dragstart', function (e) {
            var tile = e.target.closest('.pm-tile');
            if (!tile) return;
            dragFrom = parseInt(tile.dataset.i, 10);
            tile.classList.add('pm-drag');
            e.dataTransfer.effectAllowed = 'move';
            try { e.dataTransfer.setData('text/plain', String(dragFrom)); } catch (x) {}
        });
        grid.addEventListener('dragend', function () {
            dragFrom = null;
            grid.querySelectorAll('.pm-tile').forEach(function (t) { t.classList.remove('pm-drag', 'pm-over'); });
        });
        grid.addEventListener('dragover', function (e) {
            if (dragFrom === null) return;
            e.preventDefault();
            var tile = e.target.closest('.pm-tile');
            grid.querySelectorAll('.pm-tile').forEach(function (t) { t.classList.remove('pm-over'); });
            if (tile) tile.classList.add('pm-over');
        });
        grid.addEventListener('drop', function (e) {
            if (dragFrom === null) return;
            e.preventDefault();
            var tile = e.target.closest('.pm-tile');
            if (tile) move(dragFrom, parseInt(tile.dataset.i, 10));
            dragFrom = null;
        });

        // adding new photos
        function addFiles(list) {
            Array.prototype.forEach.call(list, function (f) {
                if (!f.type || f.type.indexOf('image/') !== 0) return;
                items.push({ kind: 'new', file: f, url: URL.createObjectURL(f) });
            });
            render();
        }
        function pick() {
            var tmp = document.createElement('input');
            tmp.type = 'file'; tmp.multiple = true; tmp.accept = 'image/*';
            tmp.onchange = function () { addFiles(tmp.files); };
            tmp.click();
        }
        drop.addEventListener('click', pick);
        drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pick(); } });
        drop.addEventListener('dragover', function (e) {
            if (dragFrom !== null) return;
            e.preventDefault(); drop.classList.add('pm-hover');
        });
        drop.addEventListener('dragleave', function () { drop.classList.remove('pm-hover'); });
        drop.addEventListener('drop', function (e) {
            if (dragFrom !== null) return;
            e.preventDefault(); drop.classList.remove('pm-hover');
            addFiles(e.dataTransfer.files);
        });

        // make sure the hidden fields are final right before the form is sent
        var form = input.closest('form');
        if (form) form.addEventListener('submit', sync);

        render();
    })();
</script>
