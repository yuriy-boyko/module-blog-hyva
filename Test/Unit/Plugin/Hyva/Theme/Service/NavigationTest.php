<?php

declare(strict_types=1);

namespace MageOS\BlogHyva\Test\Unit\Plugin\Hyva\Theme\Service;

use Hyva\Theme\Service\Navigation as NavigationService;
use Magento\Framework\Data\Tree;
use Magento\Framework\Data\Tree\Node;
use MageOS\Blog\Model\Menu\BlogMenu;
use MageOS\BlogHyva\Plugin\Hyva\Theme\Service\Navigation;
use PHPUnit\Framework\TestCase;

class NavigationTest extends TestCase
{
    /**
     * Hyvä counts levels like the catalog, where the first level of the menu is level 2, and 0 is no limit.
     */
    public function testTheBlogIsAddedWithTheLevelsHyvaAsksFor(): void
    {
        foreach ([0 => 0, 1 => 1, 2 => 1, 3 => 2, 4 => 3] as $maxLevel => $levels) {
            $root = new Node([], 'root', new Tree());
            $menu = $this->createMock(BlogMenu::class);
            $menu->expects($this->once())->method('addTo')->with($root, $levels);

            $plugin = new Navigation($menu);

            $this->assertSame($root, $plugin->afterGetMenuTree($this->createStub(NavigationService::class), $root, $maxLevel));
        }
    }
}
