<?php

namespace Sunaoka\Aws\Structures\CODA\CreateDelegation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CapabilityArn
 * @property list<ParameterValue>|null $Parameters
 * @property string|null $RoleName
 */
class DelegationCapabilityParameter extends Shape
{
    /**
     * @param array{
     *     CapabilityArn: string,
     *     Parameters?: list<ParameterValue>|null,
     *     RoleName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
