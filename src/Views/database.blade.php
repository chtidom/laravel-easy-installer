{{-- Seuls restent ici les éléments propres à l'étape : zone de progression et logique de création. --}}
@extends('installer::layouts.step')

@section('after_form')
    <div id="progress-zone" class="mt-3" hidden>
        <div class="progress">
            <div id="progress-bar" class="progress-bar" role="progressbar" style="width:0%"></div>
        </div>
        <small id="progress-msg" class="text-muted"></small>
    </div>
@endsection

@section('check_env')
        function checkEnv() {
            if (polling) return;
            var data = $("#env-form").serialize();

            // 1. Sauvegarde du .env (le serveur ne doit pas y écrire db_admin*)
            $.post("{!! route('LaravelInstaller::databaseSave') !!}", data)
                .done(function () {
                    // 2. Lancement de la création
                    $.post("{!! route('LaravelInstaller::databaseCreate') !!}", data)
                        .done(function () {
                            polling = true;
                            $('#progress-zone').prop('hidden', false);
                            poll();
                        })
                        .fail(showError);
                })
                .fail(showError);
        }
@endsection

@section('extra_scripts')
    <script>
        var polling = false;

        function poll() {
            $.getJSON("{!! route('LaravelInstaller::databaseStatus') !!}", function (s) {
                $('#progress-msg').text(s.message || '');
                $('#progress-bar').css('width', (s.percent || 0) + '%');

                if (s.state === 'running' || s.state === 'idle') {
                    setTimeout(poll, 1000);
                } else if (s.state === 'error') {
                    polling = false;
                    $.showToastr(s.message, 'error');
                } else { // done
                    $.post("{!! route('LaravelInstaller::databaseReset') !!}").always(function () {
                        window.location.href = "{!! route('LaravelInstaller::' . $nextStep) !!}";
                    });
                }
            }).fail(function () {
                setTimeout(poll, 2000); // coupure brève (restart php-fpm, etc.)
            });
        }

        function showError(xhr) {
            var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erreur inattendue';
            $.showToastr(msg, 'error');

            for (i in xhr.responseJSON.errors) {
                var ele = $("#"+i); 
                var anchor = ele.closest(".input-group");
                if (anchor.length == 0) {
                    anchor = ele;
                }

                ele.addClass("is-invalid");
                anchor.after('<div class="invalid-feedback d-block">' +
                    [].concat(xhr.responseJSON.errors[i]).join('<br>') + '</div>');
            }
        }
    </script>
@endsection