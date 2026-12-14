{{-- Champ texte + bouton "Générer". Si la valeur est vide, une valeur est générée au chargement.
     Params : name, label, charset ('alnum'|'digits'), [value], [help] --}}
@once
    <script>
        var CHARSETS = {
            alnum:  'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',
            digits: '0123456789'
        };

        // Tirage uniforme : on rejette les octets au-dessus du plus grand multiple de alphabet.length
        // (248 pour 62 caractères, 250 pour 10 chiffres).
        function randomString(n, alphabet) {
            var limit = 256 - (256 % alphabet.length);
            var bytes = new Uint8Array(n * 2);
            var result = '';

            while (result.length < n) {
                window.crypto.getRandomValues(bytes);
                for (var i = 0; i < bytes.length && result.length < n; i++) {
                    if (bytes[i] < limit) {
                        result += alphabet.charAt(bytes[i] % alphabet.length);
                    }
                }
            }
            return result;
        }

        function generateRandom(targetId, charset) {
            document.getElementById(targetId).value = randomString(16, CHARSETS[charset]);
        }
    </script>
@endonce
<div class="{{ $col ?? 'col mb-3' }}">
    <label class="form-label required" for="{{ $name }}">
        {{ trans('installer::installer_messages.' . $label) }}
    </label>
    <div class="input-group">
        <input type="text" id="{{ $name }}" name="{{ $name }}" class="form-control"
               aria-describedby="generate-{{ $name }}" value="{{ $value ?? '' }}">
        <button class="btn btn-secondary" type="button" id="generate-{{ $name }}"
                onclick="generateRandom('{{ $name }}', '{{ $charset }}')">
            <i class="fa fa-key"></i> {{ trans('installer::installer_messages.generate') }}
        </button>
    </div>
    @if (!empty($help))
        <i class="help">{{ trans('installer::installer_messages.' . $help) }}</i>
    @endif
    @if (empty($value))
        <script>generateRandom('{{ $name }}', '{{ $charset }}');</script>
    @endif
</div>