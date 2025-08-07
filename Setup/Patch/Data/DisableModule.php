/**
 * DisableModule.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Core\Setup\Patch\Data;
use Magento\Framework\Module\StatusFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

    /**
     * DisableModule class
     * @implements DataPatchInterface
     */
class DisableModule implements DataPatchInterface
{
    private $statusFactory;
    private $moduleDataSetup;
    
        /**
         * __construct method
         *
         * @param StatusFactory $statusFactory
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @return void
         */
public function __construct(
        StatusFactory $statusFactory,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->statusFactory = $statusFactory;
        $this->moduleDataSetup = $moduleDataSetup;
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
        $this->moduleDataSetup->getConnection()->startSetup();
        $moduleStatusFactory = $this->statusFactory->create(); // Set variable value
        $moduleStatusFactory->setIsEnabled(
            true,
            [
                'WeltPixel_LayeredNavigation'
            ]
        );
        $this->moduleDataSetup->getConnection()->endSetup();
    }
}
