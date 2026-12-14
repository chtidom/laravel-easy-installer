{{-- Champ simple.
     Params : name, label (clé sous installer_messages.), [type=text], [value], [help], [helpHtml=false],
              [col='col mb-3'], [class=''], [required=true] --}}
<div class="{{ $col ?? 'col mb-3' }}">
    <label class="form-label {{ ($required ?? true) ? 'required' : '' }}" for="{{ $name }}">
        {{ trans('installer::installer_messages.' . $label) }}
    </label>
    <input type="{{ $type ?? 'text' }}" id="{{ $name }}" name="{{ $name }}"
           class="form-control {{ $class ?? '' }}"
           @if(isset($value)) value="{{ $value }}" @endif>
    @if(!empty($help))
        <i class="help">
            @if($helpHtml ?? false){!! trans('installer::installer_messages.' . $help) !!}@else{{ trans('installer::installer_messages.' . $help) }}@endif
        </i>
    @endif
</div>