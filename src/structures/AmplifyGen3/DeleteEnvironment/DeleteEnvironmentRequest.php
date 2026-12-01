<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 */
class DeleteEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
