<?php

namespace Sunaoka\Aws\Structures\Assurance\EnableFramework;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $project
 * @property string|null $frameworkVersion
 * @property 'SCHEDULED'|'CONTINUOUS'|null $assessmentMode
 */
class EnableFrameworkRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     project: string,
     *     frameworkVersion?: string|null,
     *     assessmentMode?: 'SCHEDULED'|'CONTINUOUS'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
