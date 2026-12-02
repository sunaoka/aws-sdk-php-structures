<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteControlGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 */
class DeleteControlGroupRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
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
