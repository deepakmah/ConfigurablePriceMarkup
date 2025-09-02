<?php
namespace Exinent\ConfigurablePriceMarkup\Plugin;


use Magento\ConfigurableProduct\Pricing\Price\ConfigurableFinalPrice as Subject;
use Exinent\ConfigurablePriceMarkup\Model\Price\MarkupApplier;


class ConfigurableFinalPricePlugin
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