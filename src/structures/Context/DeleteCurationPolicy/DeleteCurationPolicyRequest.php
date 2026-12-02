<?php

namespace Sunaoka\Aws\Structures\Context\DeleteCurationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $curationPolicyId
 */
class DeleteCurationPolicyRequest extends Request
{
    /**
     * @param array{curationPolicyId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
