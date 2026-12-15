{{-- Aiguille un champ de la config vers le bon rendu. Param : field --}}
@php
    $name     = $field['name'] ?? null;
    $type     = $field['type'] ?? 'text';
    $col      = $field['col'] ?? 'col mb-3';
    $required = $field['required'] ?? true;
    $env      = $field['env'] ?? true;
    $value    = (($field['prefill'] ?? $env) && $name) ? ($screenData[$name] ?? null) : null;
    $label    = isset($field['label']) ? trans('installer::installer_messages.' . $field['label']) : null;
    $common   = [
        'name' => $name, 'label' => $field['label'] ?? null, 'col' => $col,
        'class' => $field['class'] ?? '', 'required' => $required, 'value' => $value,
        'help' => $field['help'] ?? null, 'helpHtml' => $field['help_html'] ?? false,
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
        @php
            $vars      = get_defined_vars();
            $options   = isset($field['options_from']) ? ($vars[$field['options_from']] ?? []) : ($field['options'] ?? []);
            $translate = $field['translate'] ?? true;
        @endphp
        <div class="{{ $col }}">
            <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">{{ $label }}</label>
            <select id="{{ $name }}" name="{{ $name }}" class="form-control {{ $field['class'] ?? '' }}">
                @foreach ($options as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected($value == $optValue)>
                        {{ $translate ? trans('installer::installer_messages.' . $optLabel) : $optLabel }}
                    </option>
                @endforeach
            </select>
        </div>
        @break

    @case('checkbox')
        @php
            $hidden  = $field['hidden'] ?? true;   // false : pas d'input caché, la case décochée n'est pas envoyée
            $checked = $env ? !empty($screenData[$name] ?? null) : !empty($field['default']);
        @endphp
        <div class="{{ $col }}">
            <div class="checkbox-container">
                @if ($hidden)<input type="hidden" name="{{ $name }}" value="0">@endif
                <input type="checkbox" name="{{ $name }}" id="{{ $name }}" @if ($hidden) value="1" @endif @checked($checked)>
                <label for="{{ $name }}">{{ $label }}</label>
            </div>
        </div>
        @break

    @case('switch')
        @include('installer::partials.switch-field', [
            'name' => $name, 'col' => $col, 'off' => $field['off'], 'on' => $field['on'],
            'checked' => $value == $field['on']['value'],
        ])
        @break

    @case('heading')
        <div class="{{ $field['col'] ?? 'col' }}"><b><u>{{ $label }}</u></b></div>
        @break

    @case('alert')
        <div class="col-12">
            <div class="alert alert-{{ $field['level'] ?? 'info' }}">{{ $label }}</div>
        </div>
        @break

    @case('button')
        <div class="{{ $col }}">
            <a class="btn {{ $field['btn'] ?? 'btn-primary' }}" onclick="{{ $field['onclick'] }};return false">{{ $label }}</a>
        </div>
        @break

    @default
        @include('installer::partials.field', $common + ['type' => $type])
@endswitch