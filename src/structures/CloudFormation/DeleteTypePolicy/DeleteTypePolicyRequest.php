<?php

namespace Sunaoka\Aws\Structures\CloudFormation\DeleteTypePolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'RESOURCE'|'MODULE'|'HOOK' $Type
 * @property string $TypeName
 */
class DeleteTypePolicyRequest extends Request
{
    /**
     * @param array{
     *     Type: 'RESOURCE'|'MODULE'|'HOOK',
     *     TypeName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
