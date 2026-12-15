<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

/**
 * Lecture de la description d'un formulaire d'étape (clé 'form' de config/installer.php).
 */
class FormSchema
{
    /** Tous les champs à plat, dans l'ordre d'affichage. */
    public static function fields(array $sections): array
    {
        $fields = [];
        foreach ($sections as $section) {
            foreach ($section['rows'] ?? [] as $row) {
                foreach ($row as $field) {
                    $fields[] = $field;
                }
            }
        }

        return $fields;
    }

    /** Noms des champs stockés dans le .env  */
    public static function envNames(array $sections): array
    {
        $names = [];
        foreach (self::fields($sections) as $field) {
            $type = $field['type'] ?? 'text';
            if (isset($field['name']) && ($field['env'] ?? true) && !in_array($type, ['button', 'heading', 'alert'], true)) {
                $names[] = $field['name'];
            }
        }

        return $names;
    }

    /** Champs à remplir obligatoirement avant un test de connexion ('test_required' => true). */
    public static function testRequiredNames(array $sections): array
    {
        $names = [];
        foreach (self::fields($sections) as $field) {
            if (!empty($field['test_required']) && isset($field['name'])) {
                $names[] = $field['name'];
            }
        }

        return $names;
    }
}