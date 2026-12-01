<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutEnvironmentVariables;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property list<Shapes\EnvironmentVariableInput> $EnvironmentVariables
 */
class PutEnvironmentVariablesRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     EnvironmentVariables: list<Shapes\EnvironmentVariableInput>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
