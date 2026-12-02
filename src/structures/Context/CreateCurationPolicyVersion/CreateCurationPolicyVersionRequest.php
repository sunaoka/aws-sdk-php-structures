<?php

namespace Sunaoka\Aws\Structures\Context\CreateCurationPolicyVersion;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $curationPolicyId
 * @property string $revisionId
 */
class CreateCurationPolicyVersionRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     curationPolicyId: string,
     *     revisionId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
