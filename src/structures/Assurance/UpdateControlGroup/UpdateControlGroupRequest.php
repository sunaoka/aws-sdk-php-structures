<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateControlGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string|null $title
 * @property string|null $description
 * @property int|null $displayOrder
 */
class UpdateControlGroupRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     title?: string|null,
     *     description?: string|null,
     *     displayOrder?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
