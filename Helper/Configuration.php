<?php

declare(strict_types=1);

namespace MageSuite\SpeculationRules\Helper;

class Configuration
{
    public const XML_PATH_SPECULATION_RULES_IS_ENABLED = 'speculation_rules/general/is_enabled';
    public const XML_PATH_SPECULATION_RULES_CONFIGURATION = 'speculation_rules/general/configuration';

    public function __construct(
        protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
    }

    public function isSpeculationRulesEnabled(int $storeId): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_SPECULATION_RULES_IS_ENABLED, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getSpeculationRulesConfiguration(int $storeId): string
    {
        return (string)$this->scopeConfig->getValue(self::XML_PATH_SPECULATION_RULES_CONFIGURATION, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }
}
