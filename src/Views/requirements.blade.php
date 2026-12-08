@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.requirements.title'))
@section('container')
    <ul class="list">
        <li class="list__item">PHP Version >= {{ $phpSupportInfo['minimum'] }}<i class="right-aligned fa-solid  {{ $phpSupportInfo['supported'] ? 'fa-square-check success' : 'fa-circle-xmark error' }}"></i></li>
    </ul>
    
    <ul class="list">
        <legend>{{ trans('installer::installer_messages.requirements.php_extensions')}}</legend>
        @foreach($requirements['requirements'] as $extention => $enabled)
            <li class="list__item">{{ $extention }}<i class="right-aligned fa-solid  {{ $enabled ? 'fa-square-check success' : 'fa-circle-xmark error' }}"></i></li>
        @endforeach
    </ul>

    @if ( ! isset($requirements['errors']) && $phpSupportInfo['supported'] == 'success')
        <div class="buttons">
            <a class="btn btn-primary" href="{{ route('LaravelInstaller::permissions') }}">
                {{ trans('installer::installer_messages.next') }}
            </a>
        </div>
    @endif
@endsection
