<?php
declare(strict_types=1);

namespace MageOS\AsyncEventsAdminUi\Model;

use Magento\Framework\Config\DataInterface;

class Config
{
    /**
     * @param DataInterface $dataStorage
     */
    public function __construct(
        private readonly DataInterface $dataStorage
    ) {
    }

    /**
     * Retrieve the merged async_events.xml configuration or a single entry.
     *
     * @param string|null $key
     * @return array
     */
    public function get(?string $key = null): array
    {
        return $this->dataStorage->get($key, []);
    }
}
