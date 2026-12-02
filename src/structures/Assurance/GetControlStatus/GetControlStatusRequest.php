<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlStatus;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 */
class GetControlStatusRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
