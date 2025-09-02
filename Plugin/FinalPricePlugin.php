<?php
namespace Exinent\ConfigurablePriceMarkup\Plugin;


use Magento\Catalog\Pricing\Price\FinalPrice as Subject;
use Exinent\ConfigurablePriceMarkup\Model\Price\MarkupApplier;


class FinalPricePlugin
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