{{-- Mot de passe + confirmation (nom : {name}_confirmation, libellé : {label}_confirmation).
     Params : name, label, [value], [help], [helpHtml], [col], [class], [required] --}}
@include('installer::partials.field', [
    'name' => $name, 
    'label' => $label, 
    'type' => 'password',
    'value' => $value ?? null, 
    'help' => $help ?? null, 
    'helpHtml' => $helpHtml ?? false,
    'col' => $col ?? 'col mb-3', 
    'class' => $class ?? '', 
    'required' => $required ?? true,
])
@include('installer::partials.field', [
    'name' => $name . '_confirmation', 
    'label' => $label . '_confirmation', 
    'type' => 'password',
    'value' => $value ?? null, 
    'help' => null, 
    'helpHtml' => false,
    'col' => $col ?? 'col mb-3', 
    'class' => $class ?? '', 
    'required' => $required ?? true,
])