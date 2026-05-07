<?php

declare(strict_types=1);

namespace MageSuite\SpeculationRules\Test\Unit\Block;

class SpeculationRulesTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\TestFramework\ObjectManager $objectManager;

    /**
     * @var \MageSuite\SpeculationRules\Helper\Configuration
     */
    protected ?\PHPUnit\Framework\MockObject\MockObject $configurationStub;

    protected ?\MageSuite\SpeculationRules\Block\SpeculationRules $speculationRulesBlock;

    public function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\ObjectManager::getInstance();

        $this->configurationStub = $this->createMock(\MageSuite\SpeculationRules\Helper\Configuration::class);

        $this->speculationRulesBlock = $this->objectManager->create(
            \MageSuite\SpeculationRules\Block\SpeculationRules::class,
            ['configuration' => $this->configurationStub]
        );
    }

    public function testToHtmlReturnsEmptyStringWhenSpeculationRulesAreDisabled(): void
    {
        $this->configurationStub
            ->method('isSpeculationRulesEnabled')
            ->willReturn(false);

        $result = $this->invokeToHtml();

        $this->assertSame('', $result);
    }

    public function testToHtmlRendersSpeculationRulesScript(): void
    {
        $configuration = '{"prefetch":[{"where":{"selector_matches":".cs-product-tile__name-link"},"eagerness":"moderate"}]}';

        $this->configurationStub
            ->method('isSpeculationRulesEnabled')
            ->willReturn(true);
        $this->configurationStub
            ->method('getSpeculationRulesConfiguration')
            ->willReturn($configuration);

        $result = $this->invokeToHtml();

        $this->assertStringContainsString('<script type="speculationrules">', $result);
        $this->assertStringContainsString('"prefetch"', $result);
        $this->assertStringContainsString('"eagerness":"moderate"', $result);
        $this->assertStringContainsString('</script>', $result);
    }

    public function testToHtmlReturnsEmptyStringWhenConfigurationIsInvalidJson(): void
    {
        $this->configurationStub
            ->method('isSpeculationRulesEnabled')
            ->willReturn(true);
        $this->configurationStub
            ->method('getSpeculationRulesConfiguration')
            ->willReturn('not-a-json');

        $result = $this->invokeToHtml();

        $this->assertSame('', $result);
    }

    public function testToHtmlNeutralizesTagBreakingPayload(): void
    {
        $maliciousConfiguration = '{"x":"</script><script>alert(1)</script>"}';

        $this->configurationStub
            ->method('isSpeculationRulesEnabled')
            ->willReturn(true);
        $this->configurationStub
            ->method('getSpeculationRulesConfiguration')
            ->willReturn($maliciousConfiguration);

        $result = $this->invokeToHtml();

        $this->assertStringNotContainsStringIgnoringCase('</script><script', $result);
        $this->assertStringNotContainsStringIgnoringCase('<script>alert', $result);
    }

    protected function invokeToHtml(): string
    {
        $reflection = new \ReflectionClass($this->speculationRulesBlock);
        $method = $reflection->getMethod('_toHtml');

        return $method->invoke($this->speculationRulesBlock);
    }
}
