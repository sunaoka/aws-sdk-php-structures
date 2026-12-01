<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutEnvironmentVariables\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property string $Value
 * @property 'PLAINTEXT'|'SENSITIVE' $Type
 * @property string|null $Comment
 * @property 'BUILD'|'RUNTIME'|'ALL'|'BACKEND'|null $Scope
 */
class EnvironmentVariableInput extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Value: string,
     *     Type: 'PLAINTEXT'|'SENSITIVE',
     *     Comment?: string|null,
     *     Scope?: 'BUILD'|'RUNTIME'|'ALL'|'BACKEND'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
