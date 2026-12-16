<?php

namespace Sunaoka\Aws\Structures\CODAAccess\IssueGrantContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AccessGroupArn
 * @property string $CapabilityGrantArn
 */
class IssueGrantContextRequest extends Request
{
    /**
     * @param array{
     *     AccessGroupArn: string,
     *     CapabilityGrantArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
