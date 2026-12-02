<?php

namespace Sunaoka\Aws\Structures\Context\CreateCurationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $name
 * @property string|null $description
 * @property string $policyDocument
 * @property int<1, 15552000>|null $autoRejectAfterSeconds
 * @property array<string, string>|null $tags
 */
class CreateCurationPolicyRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name: string,
     *     description?: string|null,
     *     policyDocument: string,
     *     autoRejectAfterSeconds?: int<1, 15552000>|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
