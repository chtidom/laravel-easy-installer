@foreach ($rows as $row)
    <div class="row">
        @foreach ($row as $field)
            @include('installer::partials.form-field', ['field' => $field])
        @endforeach
    </div>
@endforeach