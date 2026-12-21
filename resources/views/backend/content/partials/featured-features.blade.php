{{-- Featured features: plain text entries (e.g. Corner Plot, EV Parking, Lift).
     Saved in extra['features'] as a list of strings. Shown on the project page only when Featured = Yes. --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Featured Features</label>
    <div class="card bg-light border">
        <div class="card-body">
            <small class="text-muted d-block mb-2">
                One feature per row (e.g. Corner Plot, EV Parking, Lift). Shown on the project page only when <b>Featured = Yes</b>.
            </small>

            <div id="featureRows">
                @foreach ($features ?? [] as $feature)
                    <div class="feature-row d-flex gap-2 mb-2 align-items-center">
                        <input type="text" name="extra_features[]" class="form-control form-control-sm"
                            value="{{ $feature }}" placeholder="e.g. Corner Plot">
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFeatureRow(this)" title="Remove">−</button>
                    </div>
                @endforeach
            </div>

            <template id="featureRowTemplate">
                <div class="feature-row d-flex gap-2 mb-2 align-items-center">
                    <input type="text" name="extra_features[]" class="form-control form-control-sm" placeholder="e.g. Corner Plot">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFeatureRow(this)" title="Remove">−</button>
                </div>
            </template>

            <button type="button" class="btn btn-sm btn-outline-success" onclick="addFeatureRow()">+ Add Feature</button>
        </div>
    </div>
</div>

<script>
    function addFeatureRow() {
        const tpl = document.getElementById('featureRowTemplate');
        const row = tpl.content.firstElementChild.cloneNode(true);
        document.getElementById('featureRows').appendChild(row);
        row.querySelector('input').focus();
    }

    function removeFeatureRow(btn) {
        btn.closest('.feature-row').remove();
    }
</script>
