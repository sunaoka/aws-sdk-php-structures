<?php

namespace Sunaoka\Aws\Structures\Context\UpdateCurationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $curationPolicyId
 * @property string $revisionId
 * @property string|null $name
 * @property string|null $description
 * @property string|null $policyDocument
 * @property int<1, 15552000>|null $autoRejectAfterSeconds
 */
class UpdateCurationPolicyRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     curationPolicyId: string,
     *     revisionId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     policyDocument?: string|null,
     *     autoRejectAfterSeconds?: int<1, 15552000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
