<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateFramework;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string|null $title
 * @property string|null $description
 */
class UpdateFrameworkRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     title?: string|null,
     *     description?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
