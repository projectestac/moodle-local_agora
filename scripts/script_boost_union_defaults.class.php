<?php

require_once 'agora_script_base.class.php';

class script_boost_union_defaults extends agora_script_base {

    public $title = 'Configura els valors per defecte de Boost Union';
    public $info = 'Activa la icona de visualització del curs a la gestió de cursos i les pàgines de declaració i de suport ' .
        'a l\'accessibilitat del tema Boost Union. Sobreescriu el valor que hi hagi.';
    public $cli = true;
    protected $category = 'Utils';

    /**
     * Settings of theme_boost_union to set to "yes".
     */
    private const SETTINGS = [
        'showviewcourseiconincoursemgnt',
        'enableaccessibilitydeclaration',
        'enableaccessibilitysupport',
    ];

    protected function _execute($params = [], $execute = true): bool {

        $version = get_config('theme_boost_union', 'version');

        if (empty($version)) {
            mtrace('Boost Union is not installed. Nothing to do.', "\n");
            return true;
        }

        // The constants are defined in the theme's lib.php, which is only loaded when Boost Union is the active theme.
        require_once __DIR__ . '/../../../theme/boost_union/lib.php';

        foreach (self::SETTINGS as $name) {
            $current = get_config('theme_boost_union', $name);

            if ($current === THEME_BOOST_UNION_SETTING_SELECT_YES) {
                mtrace("$name: already set to yes", "\n");
                continue;
            }

            if ($execute) {
                set_config($name, THEME_BOOST_UNION_SETTING_SELECT_YES, 'theme_boost_union');
            }

            mtrace("$name: " . var_export($current, true) . ' => ' . THEME_BOOST_UNION_SETTING_SELECT_YES, "\n");
        }

        return true;

    }

}
