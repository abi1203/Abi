<?php
/**
 * Render helpers shared by every component.
 * Keep these tiny and pure — components stay declarative.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('content')) {
    /**
     * Resolve a dotted path into the content array, e.g. content('hero.metrics').
     */
    function content(string $path, $default = null)
    {
        static $data = null;
        if ($data === null) {
            $data = require __DIR__ . '/../data/content.php';
        }
        $node = $data;
        foreach (explode('.', $path) as $key) {
            if (!is_array($node) || !array_key_exists($key, $node)) {
                return $default;
            }
            $node = $node[$key];
        }
        return $node;
    }
}

if (!function_exists('component')) {
    /**
     * Render a component file from /components, passing $data into scope.
     */
    function component(string $name, array $data = []): void
    {
        $path = __DIR__ . '/../components/' . $name . '.php';
        if (!is_file($path)) {
            return;
        }
        extract($data, EXTR_SKIP);
        include $path;
    }
}

if (!function_exists('section_header')) {
    /**
     * Standard section header block — used by most sections to stay consistent.
     */
    function section_header(?string $eyebrow, string $title, ?string $subtitle = null): void
    { ?>
        <header class="section-header">
            <?php if ($eyebrow): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
            <h2 class="section-title"><?= e($title) ?></h2>
            <?php if ($subtitle): ?><p class="section-subtitle"><?= e($subtitle) ?></p><?php endif; ?>
        </header>
    <?php }
}
