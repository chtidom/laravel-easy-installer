{{-- Interrupteur à deux états. Si décoché, la valeur du champ caché (off) est envoyée.
     Params : name, col, off ['value','label'], on ['value','label'], checked --}}
@once
    <style>
        .switch-field:has(input[type=checkbox]:checked) label:last-child,
        .switch-field:has(input[type=checkbox]:not(:checked)) label:first-child {
            color: #0d6efd;
            font-weight: 600;
        }
    </style>
@endonce
<div class="{{ $col }}">
    <div class="d-inline-flex align-items-center gap-3 px-3 py-2 bg-light rounded border">
        <div class="d-flex align-items-center switch-field">
            <label class="form-check-label" for="{{ $name }}">
                {{ trans('installer::installer_messages.' . $off['label']) }}
            </label>

            <input type="hidden" name="{{ $name }}" value="{{ $off['value'] }}">

            <div class="form-check form-switch mx-4">
                <input class="form-check-input" type="checkbox" id="{{ $name }}" name="{{ $name }}"
                       value="{{ $on['value'] }}" @checked($checked)>
            </div>

            <label class="form-check-label" for="{{ $name }}">
                {{ trans('installer::installer_messages.' . $on['label']) }}
            </label>
        </div>
    </div>
</div>