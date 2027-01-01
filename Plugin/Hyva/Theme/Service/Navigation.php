<?php

declare(strict_types=1);

namespace MageOS\BlogHyva\Plugin\Hyva\Theme\Service;

use Hyva\Theme\Service\Navigation as NavigationService;
use Magento\Framework\Data\Tree\Node;
use MageOS\Blog\Model\Menu\BlogMenu;

/**
 * Adds the blog and its categories to the Hyvä main menu, which does not use the block MageOS_Blog extends on Luma.
 */
class Navigation
{
    public function __construct(private readonly BlogMenu $blogMenu)
    {
    }

    /**
     * @param int $maxLevel Counted like the catalog: level 2 is the first level of the menu, 0 is no limit
     */
    public function afterGetMenuTree(NavigationService $subject, Node $result, $maxLevel): Node
    {
        $this->blogMenu->addTo($result, $maxLevel > 0 ? max(1, (int) $maxLevel - 1) : 0);

        return $result;
    }
}
