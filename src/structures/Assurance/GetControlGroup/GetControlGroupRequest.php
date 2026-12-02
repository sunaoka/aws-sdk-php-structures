<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $controlId
 * @property string $frameworkVersion
 */
class GetControlGroupRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     controlId: string,
     *     frameworkVersion: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
