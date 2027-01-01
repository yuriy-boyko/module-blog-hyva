<?php

declare(strict_types=1);

namespace MageOS\BlogHyva\Test\Unit\Plugin\Hyva\Theme\Block;

use Hyva\Theme\Block\ViewModelCacheTagsBlock as CacheTagsBlock;
use Magento\PageCache\Model\Config as PageCacheConfig;
use MageOS\Blog\Model\Menu\BlogMenu;
use MageOS\BlogHyva\Plugin\Hyva\Theme\Block\ViewModelCacheTagsBlock;
use PHPUnit\Framework\TestCase;

class ViewModelCacheTagsBlockTest extends TestCase
{
    public function testThePageHasTheTagsOfTheMenuOnlyWhenTheMenuIsStoredWithIt(): void
    {
        $this->assertSame(['cat_p_1', 'mageos_blog_menu'], $this->identities(PageCacheConfig::BUILT_IN));
        $this->assertSame(['cat_p_1'], $this->identities(PageCacheConfig::VARNISH));
    }

    /**
     * @return string[]
     */
    private function identities(int $cacheType): array
    {
        $menu = $this->createStub(BlogMenu::class);
        $menu->method('getIdentities')->willReturn(['mageos_blog_menu']);
        $config = $this->createStub(PageCacheConfig::class);
        $config->method('getType')->willReturn($cacheType);

        return (new ViewModelCacheTagsBlock($menu, $config))
            ->afterGetIdentities($this->createStub(CacheTagsBlock::class), ['cat_p_1']);
    }
}
