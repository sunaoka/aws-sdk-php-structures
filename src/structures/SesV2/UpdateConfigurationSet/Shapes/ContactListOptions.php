<?php

namespace Sunaoka\Aws\Structures\SesV2\UpdateConfigurationSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property NoContactListOptions|null $NoContactListOptions
 * @property ConfigurationSetListManagementOptions|null $ListManagementOptions
 */
class ContactListOptions extends Shape
{
    /**
     * @param array{
     *     NoContactListOptions?: NoContactListOptions|null,
     *     ListManagementOptions?: ConfigurationSetListManagementOptions|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
