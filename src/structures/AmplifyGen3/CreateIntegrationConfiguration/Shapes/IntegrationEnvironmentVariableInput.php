<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property string|null $KeyOverride
 * @property string|null $Value
 * @property 'PLAINTEXT'|'SENSITIVE'|null $Type
 */
class IntegrationEnvironmentVariableInput extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     KeyOverride?: string|null,
     *     Value?: string|null,
     *     Type?: 'PLAINTEXT'|'SENSITIVE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
