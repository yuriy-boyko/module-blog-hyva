<?php

declare(strict_types=1);

namespace MageOS\BlogHyva\Plugin\Hyva\Theme\ViewModel;

use Hyva\Theme\ViewModel\Navigation as NavigationViewModel;
use MageOS\Blog\Model\Menu\BlogMenu;

/**
 * Keeps the cache tags of the blog on the menu: Hyvä replaces all of them by one tag of its own when the menu has
 * more than 200, and a hidden blog entry has no node to carry them.
 */
class Navigation
{
    public function __construct(private readonly BlogMenu $blogMenu)
    {
    }

    /**
     * @param string[] $result
     * @return string[]
     */
    public function afterGetIdentities(NavigationViewModel $subject, array $result): array
    {
        return array_values(array_unique([...$result, ...$this->blogMenu->getIdentities()]));
    }
}
