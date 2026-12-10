<?php

namespace Sunaoka\Aws\Structures\CloudFormation\PutTypePolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'RESOURCE'|'MODULE'|'HOOK' $Type
 * @property string $TypeName
 * @property string $PolicyDocument
 */
class PutTypePolicyRequest extends Request
{
    /**
     * @param array{
     *     Type: 'RESOURCE'|'MODULE'|'HOOK',
     *     TypeName: string,
     *     PolicyDocument: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
