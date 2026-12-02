<?php
declare(strict_types=1);

/**
 * Tiny view-component system (no framework).
 *
 *   echo render('components/alert', ['type' => 'success', 'text' => t('contact.sent')]);
 *
 * renders partials/components/alert.php with the given variables and returns the HTML.
 * Each component file documents the variables it accepts at the top.
 */
function render(string $view, array $vars = []): string
{
    $file = APP_ROOT . '/partials/' . $view . '.php';
    if (!preg_match('#^[a-z_/]+$#', $view) || !is_file($file)) {
        throw new InvalidArgumentException('Unknown view: ' . $view);
    }
    extract($vars, EXTR_SKIP);
    ob_start();
    require $file;
    return (string) ob_get_clean();
}

/** Build an HTML attribute string from an array: ['maxlength' => 50, 'required' => true] → ' maxlength="50" required'. */
function attrs(array $attributes): string
{
    $out = '';
    foreach ($attributes as $name => $value) {
        if ($value === false || $value === null) {
            continue;
        }
        $out .= $value === true ? ' ' . e((string) $name) : ' ' . e((string) $name) . '="' . e((string) $value) . '"';
    }
    return $out;
}

/** Stylesheets for the current page: shared core + page components, effects last. */
function stylesheets(array $pageStyles = []): array
{
    // Order matters: generic components first, then layout (which may override them), page components, effects last.
    $core = ['base', 'components/buttons', 'components/forms', 'layout'];
    $list = array_unique(array_merge($core, $pageStyles, ['effects']));
    return array_map(static fn (string $s): string => 'assets/css/' . $s . '.css', $list);
}
