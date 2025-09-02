<?php
namespace Exinent\ConfigurablePriceMarkup\Model\Price;


use Exinent\ConfigurablePriceMarkup\Helper\Data as Config;
use Magento\Catalog\Model\Product;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Exception\LocalizedException;


class MarkupApplier
{
/** @var Config */
private $config;

/** @var Configurable */
private $configurableType;

/** @var array */
private static $processedPrices = [];

public function __construct(
    Config $config,
    Configurable $configurableType
) {
    $this->config = $config;
    $this->configurableType = $configurableType;
}


/**
* Apply markup if product is configurable or a child of configurable product and module enabled.
* Uses conservative approach to prevent multiple applications.
*/
public function apply(Product $product, $price)
{
// Basic debug to verify plugin is being called
error_log("EXINENT DEBUG: Plugin called for Product ID: " . $product->getId() . ", Type: " . $product->getTypeId() . ", Price: " . $price . ", SKU: " . $product->getSku());

if ($price === null) {
return $price; // nothing to do
}
if (!$this->config->isEnabled((int)$product->getStoreId())) {
error_log("EXINENT DEBUG: Extension is DISABLED in admin");
return $price;
}

// Check if product should get markup
if (!$this->shouldApplyMarkup($product)) {
// Debug logging for skipped products
error_log("EXINENT DEBUG: Product ID: " . $product->getId() . 
          ", Type: " . $product->getTypeId() . 
          ", Price: " . $price . 
          ", Markup Applied: NO (not eligible)");
return $price;
}

$percent = $this->config->getPercent((int)$product->getStoreId());
if ($percent <= 0) {
return $price;
}

// Smart caching: prevent double markup but allow child products
$priceKey = $product->getId() . '_' . number_format($price, 2);

// For configurable products, be strict about preventing double markup
if ($product->getTypeId() === 'configurable') {
if (isset(self::$processedPrices[$priceKey])) {
error_log("EXINENT DEBUG: Configurable Product ID: " . $product->getId() . 
          ", Price: " . $price . 
          ", Markup Applied: NO (already processed to prevent double markup)");
return $price;
}
self::$processedPrices[$priceKey] = true;
}

// For simple products (child products), be more lenient with caching
if ($product->getTypeId() === 'simple') {
// Don't use strict caching for simple products - they need to be processed for dropdown options
error_log("EXINENT DEBUG: Simple Product ID: " . $product->getId() . 
          ", Price: " . $price . 
          ", Allowing markup for child product");
}

$multiplier = 1 + ($percent / 100);
$finalPrice = (float) $price * $multiplier;

// Debug logging - Remove this after testing
error_log("EXINENT DEBUG: Product ID: " . $product->getId() . 
          ", Type: " . $product->getTypeId() . 
          ", Original Price: " . $price . 
          ", Markup Applied: YES" . 
          ", Final Price: " . $finalPrice);

return $finalPrice;
}

/**
* Clear the processed prices cache.
*/
public static function clearCache(): void
{
self::$processedPrices = [];
}

/**
* Check if product should receive markup.
* Apply to ALL configurable products and their child/simple products.
*/
private function shouldApplyMarkup(Product $product): bool
{
// Apply markup to ALL configurable products
if ($product->getTypeId() === 'configurable') {
return true;
}

// Apply markup to simple products ONLY if they are children of configurable products
if ($product->getTypeId() === 'simple') {
try {
$parentIds = $this->configurableType->getParentIdsByChild($product->getId());
$hasConfigurableParent = !empty($parentIds);
error_log("EXINENT DEBUG: Simple Product ID: " . $product->getId() . 
          ", SKU: " . $product->getSku() . 
          ", Parent IDs: " . implode(',', $parentIds) . 
          ", Has Configurable Parents: " . ($hasConfigurableParent ? 'YES' : 'NO') . 
          ", Will Apply Markup: " . ($hasConfigurableParent ? 'YES' : 'NO'));
// Only return true if this simple product has configurable parents
return $hasConfigurableParent;
} catch (LocalizedException $e) {
// If we can't determine parent products, don't apply markup
error_log("EXINENT DEBUG: Simple Product ID: " . $product->getId() . 
          ", SKU: " . $product->getSku() . 
          ", Error getting parents: " . $e->getMessage() . 
          ", Will Apply Markup: NO");
return false;
}
}

return false;
}
}