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
        // سطر مهم عشان نتجنب إيرور Area code not set واحنا بنعمل Update
        try {
            $this->appState->setAreaCode(\Magento\Framework\App\Area::AREA_ADMINHTML);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            // Area code is already set
        }

        $this->moduleDataSetup->getConnection()->startSetup();

        // إنشاء وتجهيز المنتج الجديد
        $product = $this->productFactory->create();
        $product->setSku('scandiweb-test-product') // كود المنتج
            ->setName('Scandiweb Test Simple Product') // اسم المنتج
            ->setAttributeSetId(4) // Default Attribute Set
            ->setStatus(\Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED) // تفعيل المنتج
            ->setVisibility(\Magento\Catalog\Model\Product\Visibility::VISIBILITY_BOTH) // يظهر في البحث والكاتالوج
            ->setTypeId(\Magento\Catalog\Model\Product\Type::TYPE_SIMPLE) // نوع المنتج
            ->setPrice(99.99) // سعر المنتج
            ->setStockData([
                'use_config_manage_stock' => 1,
                'manage_stock' => 1,
                'is_in_stock' => 1,
                'qty' => 100 // كمية المخزون
            ])
            ->setCategoryIds([2]); // رقم 2 ده بيربطه بالقسم الأساسي (Default Category)

        // حفظ المنتج في قاعدة البيانات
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