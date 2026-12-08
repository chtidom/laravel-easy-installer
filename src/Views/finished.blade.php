@extends('installer::layouts.master')

@section('title', trans('installer::installer_messages.final.title'))
@section('container')
    <div class="buttons">
        <a href="{{ url('/') }}" class="btn btn-primary">{{ trans('installer::installer_messages.final.exit') }}</a>
    </div>
@stop
