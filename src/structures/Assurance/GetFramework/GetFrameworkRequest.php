<?php

namespace Sunaoka\Aws\Structures\Assurance\GetFramework;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $framework
 * @property string $environmentArn
 * @property string $frameworkVersion
 */
class GetFrameworkRequest extends Request
{
    /**
     * @param array{
     *     framework: string,
     *     environmentArn: string,
     *     frameworkVersion: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
