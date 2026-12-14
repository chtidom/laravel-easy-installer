{{-- Aiguille un champ de la config vers le bon rendu. Param : field --}}
@php
    $name     = $field['name'] ?? null;
    $type     = $field['type'] ?? 'text';
    $col      = $field['col'] ?? 'col mb-3';
    $required = $field['required'] ?? true;
    $prefill  = $field['prefill'] ?? ($field['env'] ?? true);
    $value    = ($prefill && $name) ? ($screenData[$name] ?? null) : null;
    $common   = [
        'name'      => $name, 
        'label'     => $field['label'] ?? null, 
        'col'       => $col,
        'class'     => $field['class'] ?? '', 
        'required'  => $required, 
        'value'     => $value,
        'help'      => $field['help'] ?? null, 
        'helpHtml'  => $field['help_html'] ?? false,
    ];
@endphp

@switch($type)
    @case('password')
        @if ($field['confirmed'] ?? false)
            @include('installer::partials.password-pair', $common)
        @else
            @include('installer::partials.field', $common + ['type' => 'password'])
        @endif
        @break

    @case('generated')
        @include('installer::partials.generated-field', $common + ['charset' => $field['charset'] ?? 'alnum'])
        @break

    @case('select')
        <div class="{{ $col }}">
            <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">
                {{ trans('installer::installer_messages.' . $field['label']) }}
            </label>
            <select id="{{ $name }}" name="{{ $name }}" class="form-control {{ $field['class'] ?? '' }}">
                @foreach ($field['options'] as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected($value == $optValue)>
                        {{ trans('installer::installer_messages.' . $optLabel) }}
                    </option>
                @endforeach
            </select>
        </div>
        @break

    @case('checkbox')
        <div class="{{ $col }}">
            <div class="checkbox-container">
                <input type="hidden" name="{{ $name }}" value="0">
                <input type="checkbox" name="{{ $name }}" id="{{ $name }}" value="1" @checked(!empty($field['default']))>
                <label for="{{ $name }}">{{ trans('installer::installer_messages.' . $field['label']) }}</label>
            </div>
        </div>
        @break

    @case('button')
        <div class="{{ $col }}">
            <a class="btn {{ $field['btn'] ?? 'btn-primary' }}" onclick="{{ $field['onclick'] }};return false">
                {{ trans('installer::installer_messages.' . $field['label']) }}
            </a>
        </div>
        @break

    @default
        @include('installer::partials.field', $common + ['type' => $type])
@endswitch