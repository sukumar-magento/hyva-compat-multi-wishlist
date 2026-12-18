<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatMultiWishlist\Plugin;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Framework\App\ViewInterface;
use Mage2Expert\MultiWishlist\Controller\Customer\Wishlist\View;

/**
 * Hyvä only: create the shared App\View before the wishlist view page builds its layout.
 *
 * Hyvä's layout contains blocks (e.g. the swatch list renderer) whose dependencies create App\View for the
 * first time while the page is being generated. That swaps in a new, unbuilt layout builder, so the wishlist
 * view's pager (created in _prepareLayout) re-runs the layout build and fails with "An element with a
 * mage2expert.multiwishlist.wishlist.view.pager ID already exists". Creating App\View up front avoids the swap.
 */
class InitViewBeforeWishlistView
{
    /**
     * @param CurrentTheme $currentTheme
     * @param ViewInterface $view Proxy, so App\View is only created on Hyvä store views
     */
    public function __construct(
        private readonly CurrentTheme $currentTheme,
        private readonly ViewInterface $view
    ) {
    }

    /**
     * Instantiate App\View before the controller creates and builds its result page.
     *
     * @param View $subject
     * @return void
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeExecute(View $subject): void
    {
        if ($this->currentTheme->isHyva()) {
            $this->view->isLayoutLoaded();
        }
    }
}
