<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageElements\Test\Unit\Plugin\Framework\View\Result;

use Infrangible\PageElements\Helper\Data;
use Infrangible\PageElements\Plugin\Framework\View\Result\Page;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\View\Design\ThemeInterface;
use Magento\Framework\View\DesignInterface;
use Magento\Framework\View\Page\Config;
use Magento\Framework\View\Result\Page as ResultPage;
use PHPUnit\Framework\TestCase;

/**
 * Tests the classes the plugin adds to the body of the page.
 */
class PageTest extends TestCase
{
    /**
     * Returns the classes added to the body with the settings that are switched on.
     *
     * @param list<string> $enabled
     *
     * @return list<string>
     */
    private function bodyClasses(array $enabled): array
    {
        $theme = $this->createStub(ThemeInterface::class);
        $theme->method('getCode')->willReturn('Magento/luma');

        $design = $this->createStub(DesignInterface::class);
        $design->method('getDesignTheme')->willReturn($theme);

        $helper = $this->createStub(Data::class);
        $helper->method('isEnabled')->willReturnCallback(
            fn(string $setting): bool => in_array($setting, $enabled, true)
        );

        $classes = [];

        $pageConfig = $this->createStub(Config::class);
        $pageConfig->method('addBodyClass')->willReturnCallback(
            function (string $className) use (&$classes, &$pageConfig): Config {
                $classes[] = $className;

                return $pageConfig;
            }
        );

        $resultPage = $this->createStub(ResultPage::class);
        $resultPage->method('getConfig')->willReturn($pageConfig);

        $response = $this->createStub(ResponseInterface::class);

        $plugin = new Page($design, $helper);

        $this->assertSame([$response], $plugin->beforeRenderResult($resultPage, $response));

        return $classes;
    }

    /**
     * The code of the theme is always a class of the body.
     */
    public function testAddsTheCodeOfTheTheme(): void
    {
        $this->assertSame(['Magento/luma'], $this->bodyClasses([]));
    }

    /**
     * The class for the quantity of the minicart is only added if the setting is switched on.
     */
    public function testAddsTheClassForTheQuantityOfTheMinicart(): void
    {
        $this->assertSame(
            ['Magento/luma', Page::BODY_CLASS_HIDE_MINICART_QTY],
            $this->bodyClasses(['header/hide_minicart_qty'])
        );
        $this->assertSame(
            ['Magento/luma', 'page-elements-hide-minicart', 'page-elements-hide-search'],
            $this->bodyClasses(['header/hide_search', 'header/hide_minicart'])
        );
    }
}
