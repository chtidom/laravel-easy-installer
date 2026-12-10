@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.final.title'))
@section('container')
    {!! trans('installer::installer_messages.final.finished') !!}
    <div class="buttons">
        <a href="{{ url('/') }}" class="btn btn-primary">{{ trans('installer::installer_messages.final.exit') }}</a>
    </div>
@endsection

@section("scripts")
<script>
setTimeout(() => {
    console.log("Redirection à suivre {{ url('/') }}");
    window.location.href = "{{ url('/') }}";
}, 3000);
</script>
@endsection
