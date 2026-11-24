<?php

declare(strict_types=1);

namespace korcontrol\classy;

use CraftCms\Cms\Plugin\Plugin as BasePlugin;
use CraftCms\Cms\Twig\Twig;
use CraftCms\Cms\View\TemplateMode;

class Plugin extends BasePlugin
{
    public function boot(Twig $twig): void
    {
        // Craft 5 registered the extension on site requests only. Site template mode covers those,
        // plus site templates rendered from the console or queue (such as emails).
        $twig->registerExtension(new Extension(), TemplateMode::Site);
    }
}
