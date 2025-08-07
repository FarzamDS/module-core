/**
 * DisableDynamicBlock.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Core\Setup\Patch\Data;
use Magento\Banner\Model\BannerFactory;
use Magento\Banner\Model\ResourceModel\Banner\CollectionFactory;
use Magento\Config\Model\ResourceModel\Config;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

    /**
     * DisableDynamicBlock class
     * @implements DataPatchInterface
     */
class DisableDynamicBlock implements DataPatchInterface
{
    private $resourceConfig;
    private $moduleDataSetup;
    private $bannerCollectionFactory;
    private $banner;
    
        /**
         * __construct method
         *
         * @param Config $resourceConfig
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param CollectionFactory $bannerCollectionFactory
         * @param BannerFactory $banner
         * @return void
         */
public function __construct(
        Config $resourceConfig,
        ModuleDataSetupInterface $moduleDataSetup,
        CollectionFactory $bannerCollectionFactory,
        BannerFactory $banner
    ) {
        $this->resourceConfig = $resourceConfig;
        $this->moduleDataSetup = $moduleDataSetup;
        $this->bannerCollectionFactory = $bannerCollectionFactory;
        $this->banner = $banner;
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
        $bannerCollection = $this->bannerCollectionFactory->create(); // Set variable value
        foreach($bannerCollection as $banners){ // Iterate through items
            $banner=$banners->setIsEnabled(0); // Set variable value
            $banner->save();
        }
    }
}
