/**
 * DisableTypeProduct.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Core\Setup\Patch\Data;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Config\Model\ResourceModel\Config;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

    /**
     * DisableTypeProduct class
     * @implements DataPatchInterface
     */
class DisableTypeProduct implements DataPatchInterface
{
    private $moduleDataSetup;
    private $resourceConfig;
    private $productCollectionFactory;
    private $product;
    private $state;
    
        /**
         * __construct method
         *
         * @param Config $resourceConfig
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param CollectionFactory $productCollectionFactory
         * @param ProductFactory $product
         * @param State $state
         * @return void
         */
public function __construct(
        Config $resourceConfig,
        ModuleDataSetupInterface $moduleDataSetup,
        CollectionFactory $productCollectionFactory,
        ProductFactory $product,
        State $state
    ) {
        $this->resourceConfig = $resourceConfig;
        $this->moduleDataSetup = $moduleDataSetup;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->product = $product;
        $this->state = $state;
    }
    
        /**
         * getVersion method
         * @return void
         */
public static function getVersion()
    {
        return '2.0.0';
    }
    
        /**
         * getDependencies method
         * @return void
         */
public static function getDependencies()
    {
        return [];
    }
    
        /**
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $this->state->setAreaCode(Area::AREA_FRONTEND);
        $productCollection = $this->productCollectionFactory->create()
                        ->addAttributeToFilter('type_id',array('configurable','virtual','downloadable'))
                        ->addAttributeToSelect('*'); // Set variable value
        foreach ($productCollection as $products) { // Iterate through items 
            $product = $this->product->create()->load($products->getEntityId()); // Set variable value
            $product->setStatus(0);
            $product->save();
        }
    }
}
