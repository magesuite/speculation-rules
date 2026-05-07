<?php

declare(strict_types=1);

namespace MageSuite\SpeculationRules\Observer;

class ClearSpeculationCacheOnAuthStateChange implements \Magento\Framework\Event\ObserverInterface
{
    protected const CLEAR_SITE_DATA_VALUE = '"prefetchCache", "prerenderCache", "executionContexts"';

    public function __construct(
        protected \Magento\Framework\App\Response\Http $response,
        protected \MageSuite\SpeculationRules\Helper\Configuration $configuration,
        protected \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
    }

    public function execute(\Magento\Framework\Event\Observer $observer): void
    {
        $storeId = (int)$this->storeManager->getStore()->getId();

        if (!$this->configuration->isSpeculationRulesEnabled($storeId)) {
            return;
        }

        $this->response->setHeader('Clear-Site-Data', self::CLEAR_SITE_DATA_VALUE, false);
    }
}
