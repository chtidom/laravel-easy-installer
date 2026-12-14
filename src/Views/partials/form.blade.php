{{-- Rend les sections décrites dans config/installer.php. Param : sections --}}
@foreach ($sections as $section)
    @if (!empty($section['title']))
        @component('installer::partials.collapsible', [
            'id' => $section['id'], 'title' => $section['title'], 'open' => $section['open'] ?? false,
        ])
            @include('installer::partials.form-rows', ['rows' => $section['rows']])
        @endcomponent
    @else
        <div class="{{ $section['class'] ?? '' }}">
            @include('installer::partials.form-rows', ['rows' => $section['rows']])
        </div>
    @endif
@endforeach