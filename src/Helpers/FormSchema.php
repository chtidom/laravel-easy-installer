<?php

namespace Chtidom\LaravelEasyInstaller\Helpers;

/**
 * Lecture de la description d'un formulaire d'étape (clé 'form' de config/installer.php).
 */
class FormSchema
{
    /** Tous les champs à plat, dans l'ordre d'affichage */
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

    /** Noms des champs stockés dans le .env */
    public static function envNames(array $sections): array
    {
        $names = [];
        foreach (self::fields($sections) as $field) {
            if (isset($field['name']) && ($field['env'] ?? true) && ($field['type'] ?? 'text') !== 'button') {
                $names[] = $field['name'];
            }
        }

        return $names;
    }
}