{{-- Gabarit générique d'une étape. Variables : $step, $notice, $sections, $screenData (cf. InstallerStepController).
     Une vue spécifique peut ajouter @section('after_form') et surcharger @section('scripts'). --}}
@extends('installer::layouts.master')

@section('title', trans("installer::installer_messages.{$step}.title"))
@section('container')
    <form method="post" action="{{ route('LaravelInstaller::' . $step . 'Save') }}" id="env-form">
        @csrf
        <div id="alert"></div>

        @if (!empty($notice))
            <div class="alert alert-warning">{{ trans('installer::installer_messages.' . $notice) }}</div>
        @endif

        @include('installer::partials.form', ['sections' => $sections])

        @yield('after_form')

        <div class="modal-footer">
            <div class="buttons">
                <a class="btn btn-primary" onclick="checkEnv();return false">
                    {{ trans('installer::installer_messages.next') }}
                </a>
            </div>
        </div>
    </form>
    <label class="required">{{ trans('installer::installer_messages.compulsory_fields') }}</label>
@endsection

{{-- Comportement par défaut : simple envoi du formulaire. Surchargé par les étapes qui ont un traitement propre. --}}
@section('scripts')
    <script>
        function checkEnv() {
            $.easyAjax({
                url: "{!! route('LaravelInstaller::' . $step . 'Save') !!}",
                type: "POST",
                data: $("#env-form").serialize(),
                container: "#env-form",
                messagePosition: "toastr"
            });
        }
    </script>
@endsection