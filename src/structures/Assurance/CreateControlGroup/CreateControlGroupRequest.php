<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateControlGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $title
 * @property string|null $description
 * @property int|null $displayOrder
 */
class CreateControlGroupRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     title: string,
     *     description?: string|null,
     *     displayOrder?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
