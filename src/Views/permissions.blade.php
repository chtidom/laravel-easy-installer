@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.permissions.title'))
@section('container')
    @if (isset($permissions['errors']))
        <div class="alert alert-danger">{{ trans('installer::installer_messages.fix_the_errors')}} {{ trans('installer::installer_messages.permissions.checkPermissionAgain') }}</div>
    @endif
    <ul class="list">
        @foreach($permissions['permissions'] as $permission)
        <li class="list__item list__item--permissions">
            {{ $permission['folder'] }} ({{ $permission['permission'] }})
            <i class="right-aligned fa-solid  {{ $permission['isSet'] ? 'fa-square-check success' : 'fa-circle-xmark error' }}"></i>
        </li>
        @endforeach
    </ul>


    <div class="buttons">
        @if ( ! isset($permissions['errors']))
            <a class="btn btn-primary" href="{{ route('LaravelInstaller::environment') }}">
                {{ trans('installer::installer_messages.next') }}
            </a>
        @else
            <a class="btn-primary" href="javascript:window.location.href='';">
                {{ trans('installer::installer_messages.permissions.checkPermissionAgain') }}
            </a>
        @endif
    </div>

@endsection
