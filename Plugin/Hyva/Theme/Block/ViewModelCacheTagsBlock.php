<?php

declare(strict_types=1);

namespace MageOS\BlogHyva\Plugin\Hyva\Theme\Block;

use Hyva\Theme\Block\ViewModelCacheTagsBlock as CacheTagsBlock;
use Magento\PageCache\Model\Config as PageCacheConfig;
use MageOS\Blog\Model\Menu\BlogMenu;

/**
 * Puts the cache tags of the blog menu on every page.
 *
 * Hyvä collects the tags of the menu while it renders it. When the menu comes from the block cache, the page would be
 * stored without them and keep an old menu. With Varnish the menu is stored apart from the pages, with its own tags.
 */
class ViewModelCacheTagsBlock
{
    public function __construct(
        private readonly BlogMenu $blogMenu,
        private readonly PageCacheConfig $pageCacheConfig
    ) {
    }

    /**
     * @param string[] $result
     * @return string[]
     */
    public function afterGetIdentities(CacheTagsBlock $subject, array $result): array
    {
        if ($this->pageCacheConfig->getType() === PageCacheConfig::VARNISH) {
            return $result;
        }

        return array_values(array_unique([...$result, ...$this->blogMenu->getIdentities()]));
    }
}
