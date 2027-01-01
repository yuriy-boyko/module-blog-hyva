<?php

declare(strict_types=1);

namespace MageOS\BlogHyva\Test\Unit\Plugin\Hyva\Theme\ViewModel;

use Hyva\Theme\ViewModel\Navigation as NavigationViewModel;
use MageOS\Blog\Model\Menu\BlogMenu;
use MageOS\BlogHyva\Plugin\Hyva\Theme\ViewModel\Navigation;
use PHPUnit\Framework\TestCase;

class NavigationTest extends TestCase
{
    /**
     * Hyvä returns only its own tag for a menu with more than 200.
     */
    public function testTheTagsOfTheBlogAreKept(): void
    {
        $menu = $this->createStub(BlogMenu::class);
        $menu->method('getIdentities')->willReturn(['CONFIG', 'mageos_blog_menu']);
        $plugin = new Navigation($menu);
        $subject = $this->createStub(NavigationViewModel::class);

        $this->assertSame(['hyva_nav', 'CONFIG', 'mageos_blog_menu'], $plugin->afterGetIdentities($subject, ['hyva_nav']));
        $this->assertSame(['CONFIG', 'mageos_blog_menu'], $plugin->afterGetIdentities($subject, ['CONFIG']));
    }
}
