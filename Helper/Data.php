<?php
namespace Exinent\ConfigurablePriceMarkup\Helper;


use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;


class Data extends AbstractHelper
{
public const XML_PATH_ENABLED = 'exinent_price_markup/general/enabled';
public const XML_PATH_PERCENT = 'exinent_price_markup/general/percent';


public function isEnabled($storeId = null): bool
{
return (bool) $this->scopeConfig->getValue(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
}


public function getPercent($storeId = null): float
{
$val = (float) $this->scopeConfig->getValue(self::XML_PATH_PERCENT, ScopeInterface::SCOPE_STORE, $storeId);
return max(0.0, $val);
}
}