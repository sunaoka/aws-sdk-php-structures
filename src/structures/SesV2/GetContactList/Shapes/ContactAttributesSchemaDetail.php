<?php

namespace Sunaoka\Aws\Structures\SesV2\GetContactList\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'STRING'|'NUMBER'|'BOOLEAN'|'DATE' $Type
 * @property 'PENDING'|'ACTIVE' $Status
 */
class ContactAttributesSchemaDetail extends Shape
{
    /**
     * @param array{
     *     Type: 'STRING'|'NUMBER'|'BOOLEAN'|'DATE',
     *     Status: 'PENDING'|'ACTIVE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
