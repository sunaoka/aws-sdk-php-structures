<?php

namespace Sunaoka\Aws\Structures\CODA\CreateCapability\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Name
 * @property 'STRING'|'NUMBER'|'BOOLEAN' $Type
 * @property string $Description
 * @property bool $IsRequired
 * @property 'SERVICE_PROVIDER' $Source
 */
class CapabilityParameterDefinition extends Shape
{
    /**
     * @param array{
     *     Name: string,
     *     Type: 'STRING'|'NUMBER'|'BOOLEAN',
     *     Description: string,
     *     IsRequired: bool,
     *     Source: 'SERVICE_PROVIDER'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
