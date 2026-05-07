<?php

declare(strict_types=1);

namespace MageSuite\SpeculationRules\Block;

class SpeculationRules extends \Magento\Framework\View\Element\Template
{
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        protected \MageSuite\SpeculationRules\Helper\Configuration $configuration,
        protected \Magento\Framework\View\Helper\SecureHtmlRenderer $secureRenderer,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    protected function _toHtml(): string
    {
        $storeId = (int)$this->_storeManager->getStore()->getId();

        if (!$this->configuration->isSpeculationRulesEnabled($storeId)) {
            return '';
        }

        $speculationRulesConfig = $this->configuration->getSpeculationRulesConfiguration($storeId);

        if (empty($speculationRulesConfig)) {
            return '';
        }

        $tagSafeConfig = $this->getTagSafeJson($speculationRulesConfig);
        if ($tagSafeConfig === '') {
            return '';
        }

        return $this->secureRenderer->renderTag(
            'script',
            ['type' => 'speculationrules'],
            $tagSafeConfig,
            false
        );
    }

    protected function getTagSafeJson(string $json): string
    {
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return '';
        }

        $encoded = json_encode($decoded, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($encoded === false) {
            return '';
        }

        return $encoded;
    }
}
