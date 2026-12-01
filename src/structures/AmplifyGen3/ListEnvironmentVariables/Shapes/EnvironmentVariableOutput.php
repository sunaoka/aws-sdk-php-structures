<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironmentVariables\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property string|null $Value
 * @property 'PLAINTEXT'|'SENSITIVE' $Type
 * @property string|null $Comment
 * @property string|null $SourceIntegrationArn
 * @property 'BUILD'|'RUNTIME'|'ALL'|'BACKEND'|null $Scope
 */
class EnvironmentVariableOutput extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Value?: string|null,
     *     Type: 'PLAINTEXT'|'SENSITIVE',
     *     Comment?: string|null,
     *     SourceIntegrationArn?: string|null,
     *     Scope?: 'BUILD'|'RUNTIME'|'ALL'|'BACKEND'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
