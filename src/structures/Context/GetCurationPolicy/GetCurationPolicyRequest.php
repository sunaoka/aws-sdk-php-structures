<?php

namespace Sunaoka\Aws\Structures\Context\GetCurationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $curationPolicyId
 * @property string|null $version
 */
class GetCurationPolicyRequest extends Request
{
    /**
     * @param array{
     *     curationPolicyId: string,
     *     version?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
