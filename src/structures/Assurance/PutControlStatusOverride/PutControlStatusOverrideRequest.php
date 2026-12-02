<?php

namespace Sunaoka\Aws\Structures\Assurance\PutControlStatusOverride;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string|null $requirementId
 * @property 'NOT_APPLICABLE'|'NONE' $type
 * @property string|null $justification
 */
class PutControlStatusOverrideRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     requirementId?: string|null,
     *     type: 'NOT_APPLICABLE'|'NONE',
     *     justification?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
