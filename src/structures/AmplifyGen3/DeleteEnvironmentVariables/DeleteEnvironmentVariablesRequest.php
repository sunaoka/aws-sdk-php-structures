<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteEnvironmentVariables;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property list<string> $Keys
 */
class DeleteEnvironmentVariablesRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     Keys: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
