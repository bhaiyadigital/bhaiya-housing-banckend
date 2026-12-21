{{-- Custom fields: admin adds Name / Value rows under Project Details.
     The key is generated from Name on save (unique). Saved in extra['custom_fields'] as [{key, name, value}]. --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Custom Fields</label>
    <div class="card bg-light border">
        <div class="card-body">
            <small class="text-muted d-block mb-2">
                <b>Name</b>: label to show (e.g. RERA No.) &nbsp;|&nbsp; <b>Value</b>: the text
            </small>
            <div class="row g-2 small fw-semibold text-muted px-1 mb-1">
                <div class="col-md-4">Name</div>
                <div class="col-md-7">Value</div>
            </div>

            <div id="customRows">
                @foreach ($customFields ?? [] as $field)
                    <div class="custom-row row g-2 mb-2 align-items-center">
                        <div class="col-md-4">
                            <input type="text" name="custom_name[]" class="form-control form-control-sm"
                                value="{{ $field['name'] ?? '' }}" placeholder="e.g. RERA No.">
                        </div>
                        <div class="col-md-7">
                            <input type="text" name="custom_value[]" class="form-control form-control-sm"
                                value="{{ $field['value'] ?? '' }}" placeholder="Value">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger w-100"
                                onclick="removeCustomRow(this)" title="Remove">−</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <template id="customRowTemplate">
                <div class="custom-row row g-2 mb-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="custom_name[]" class="form-control form-control-sm" placeholder="e.g. RERA No.">
                    </div>
                    <div class="col-md-7">
                        <input type="text" name="custom_value[]" class="form-control form-control-sm" placeholder="Value">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-sm btn-outline-danger w-100"
                            onclick="removeCustomRow(this)" title="Remove">−</button>
                    </div>
                </div>
            </template>

            <button type="button" class="btn btn-sm btn-outline-success mb-3" onclick="addCustomRow()">+ Add Custom Field</button>
        </div>
    </div>
</div>

<script>
    function addCustomRow() {
        const tpl = document.getElementById('customRowTemplate');
        const row = tpl.content.firstElementChild.cloneNode(true);
        document.getElementById('customRows').appendChild(row);
        row.querySelector('input').focus();
    }

    function removeCustomRow(btn) {
        btn.closest('.custom-row').remove();
    }
</script>
