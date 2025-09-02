<?php
namespace Exinent\ConfigurablePriceMarkup\Plugin;


use Magento\ConfigurableProduct\Pricing\Price\ConfigurableRegularPrice as Subject;
use Exinent\ConfigurablePriceMarkup\Model\Price\MarkupApplier;


class ConfigurableRegularPricePlugin
{
private $applier;


public function __construct(MarkupApplier $applier)
{
$this->applier = $applier;
}


public function afterGetValue(Subject $subject, $result)
{
$product = $subject->getProduct();
return $this->applier->apply($product, $result);
}
}