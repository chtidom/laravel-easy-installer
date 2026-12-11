@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.final.title'))
@section('container')
    @if ($finished)
    {!! trans('installer::installer_messages.final.finished') !!}
    <div class="buttons">
        <a href="{{ $nextUrl }}" class="btn btn-primary">{{ trans('installer::installer_messages.final.exit') }}</a>
    </div>
    @else
    {!! trans('installer::installer_messages.final.not_finished') !!}
    <div class="buttons">
        <a href="{{ $nextUrl }}" class="btn btn-warning">{{ trans('installer::installer_messages.final.complete') }}</a>
    </div>
    @endif
@endsection

@section("scripts")
<script>
setTimeout(() => {
    console.log("Redirection à suivre {{ $nextUrl }}");
    window.location.href = "{{ $nextUrl }}";
}, 3000);
</script>
@endsection
