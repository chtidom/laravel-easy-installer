{{-- Section repliable. À utiliser avec @component. Params : id, title (clé), [open=false] --}}
@php($open = $open ?? false)
<fieldset>
    <legend>
        <button type="button" class="toggle btn btn-primary"
                aria-expanded="{{ $open ? 'true' : 'false' }}"
                aria-controls="{{ $id }}">{{ trans('installer::installer_messages.' . $title) }}</button>
    </legend>
    <div id="{{ $id }}" @unless($open) hidden @endunless>
        {{ $slot }}
    </div>
</fieldset>