<?php
declare(strict_types=1);

namespace MageOS\AsyncEventsAdminUi\Ui\Source;

use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;

class Stores implements \Magento\Framework\Option\ArrayInterface
{
    /**
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * List store views with the All Stores option first.
     *
     * @return array[]
     */
    public function toOptionArray()
    {
        $stores = $this->storeManager->getStores();
        $options = array_map(
            function (StoreInterface $store): array {
                return [
                    'value' => $store->getId(),
                    'label' => $store->getName(),
                ];
            },
            $stores
        );
        array_unshift($options, ['value' => '0', 'label' => __('All Stores')]);
        return $options;
    }
}
