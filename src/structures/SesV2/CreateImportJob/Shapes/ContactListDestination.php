<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateImportJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ContactListName
 * @property 'DELETE'|'PUT' $ContactListImportAction
 * @property EmailAddressValidation|null $EmailAddressValidation
 */
class ContactListDestination extends Shape
{
    /**
     * @param array{
     *     ContactListName: string,
     *     ContactListImportAction: 'DELETE'|'PUT',
     *     EmailAddressValidation?: EmailAddressValidation|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
