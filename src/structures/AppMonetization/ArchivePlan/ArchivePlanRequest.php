<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ArchivePlan;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $planId
 */
class ArchivePlanRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     planId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
