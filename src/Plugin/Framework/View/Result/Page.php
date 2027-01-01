<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageElements\Plugin\Framework\View\Result;

use Infrangible\PageElements\Helper\Data;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\View\DesignInterface;
use Magento\Framework\View\Result\Page as ResultPage;

/**
 * Adds the code of the theme as class to the body of every page, for example "Magento/luma", and the classes of the
 * settings that the styles of the module carry out, because the browser renders these elements (the products of the
 * minicart).
 */
class Page
{
    /** The class of the body if the quantity and the edit link of the products in the minicart are hidden. */
    public const BODY_CLASS_HIDE_MINICART_QTY = 'page-elements-hide-minicart-qty';

    /** The classes of the body for settings that the styles of the module apply: by setting. */
    private const BODY_CLASSES = [
        'header/hide_minicart_qty' => self::BODY_CLASS_HIDE_MINICART_QTY,
        'header/hide_minicart'     => 'page-elements-hide-minicart',
        'header/hide_search'       => 'page-elements-hide-search',
        'product/hide_compare'     => 'page-elements-hide-compare',
        'product/hide_sku'         => 'page-elements-hide-sku'
    ];

    /**
     * @param DesignInterface $design
     * @param Data $helper
     */
    public function __construct(protected DesignInterface $design, protected Data $helper)
    {
    }

    /**
     * Adds the classes of the theme and the settings before the page is rendered.
     *
     * @param ResultPage $subject
     * @param ResponseInterface $response
     *
     * @return array
     * @phpstan-return array{ResponseInterface}
     */
    public function beforeRenderResult(ResultPage $subject, ResponseInterface $response): array
    {
        $pageConfig = $subject->getConfig();

        $pageConfig->addBodyClass($this->design->getDesignTheme()->getCode());

        foreach (self::BODY_CLASSES as $setting => $bodyClass) {
            if ($this->helper->isEnabled($setting)) {
                $pageConfig->addBodyClass($bodyClass);
            }
        }

        return [$response];
    }
}
