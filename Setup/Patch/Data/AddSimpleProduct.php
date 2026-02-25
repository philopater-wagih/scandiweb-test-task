<?php
declare(strict_types=1);

namespace Scandiweb\Test\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Framework\App\State;

class AddSimpleProduct implements DataPatchInterface
{
    private $moduleDataSetup;
    private $productFactory;
    private $productResource;
    private $appState;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        ProductFactory $productFactory,
        ProductResource $productResource,
        State $appState
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->productFactory = $productFactory;
        $this->productResource = $productResource;
        $this->appState = $appState;
    }

    public function apply()
    {
        try {
            $this->appState->setAreaCode(\Magento\Framework\App\Area::AREA_ADMINHTML);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
        }

        $this->moduleDataSetup->getConnection()->startSetup();

        $product = $this->productFactory->create();
        $product->setSku('scandiweb-test-product') 
            ->setName('Scandiweb Test Simple Product') 
            ->setAttributeSetId(4) 
            ->setStatus(\Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED)
            ->setVisibility(\Magento\Catalog\Model\Product\Visibility::VISIBILITY_BOTH) 
            ->setTypeId(\Magento\Catalog\Model\Product\Type::TYPE_SIMPLE) 
            ->setPrice(99.99) 
            ->setStockData([
                'use_config_manage_stock' => 1,
                'manage_stock' => 1,
                'is_in_stock' => 1,
                'qty' => 100 
            ])
            ->setCategoryIds([2]); 

       
        $this->productResource->save($product);

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}
