/**
 * UpdateConfigurationSettingPatch.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Core\Setup\Patch\Data;
use Magento\Config\Model\ResourceModel\Config;
use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\App\ScopeInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\App\ResourceConnection;

    /**
     * UpdateConfigurationSettingPatch class
     * @implements DataPatchInterface
     */
class UpdateConfigurationSettingPatch implements DataPatchInterface
{
    private $moduleDataSetup;
    private $resourceConfig;
    
        /**
         * __construct method
         *
         * @param Config $resourceConfig
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @return void
         */
public function __construct(
        Config $resourceConfig,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->resourceConfig = $resourceConfig;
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
        $configPath = [
            'contact/contact/enabled',
            'web/cookie/cookie_restriction',
            'catalog/magento_catalogpermissions/grant_catalog_category_view',
            'catalog/review/active',
            'catalog/review/allow_guest',
            'sendfriend/email/enabled',
            'sales/gift_options/allow_order',
            'sales/gift_options/allow_items',
            'sales/gift_options/wrapping_allow_order',
            'sales/gift_options/wrapping_allow_items',
            'multishipping/options/checkout_multiple',
            'magento_giftregistry/general/enabled',
            'catalog/downloadable/shareable',
            'magento_invitation/general/enabled',
            'magento_invitation/general/enabled_on_front',
            'magento_reward/general/is_enabled',
            'magento_reward/general/is_enabled_on_front',
            'fraud_protection/signifyd/active',
            'btob/website_configuration/sharedcatalog_active'
        ]; // Set variable value
        $this->moduleDataSetup->getConnection()->startSetup();
            foreach ($configPath as $key => $path) { // Iterate through items
                $this->resourceConfig->saveConfig(
                    $path,
                    0,
                    ScopeInterface::SCOPE_DEFAULT,
                    0
                ); // Set variable value
            }
        $this->moduleDataSetup->getConnection()->endSetup();
    }
}
