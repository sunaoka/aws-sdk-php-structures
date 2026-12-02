<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\SupplyChainPolicy $policy
 * @property array<string, string>|null $tags
 * @property string|null $clientToken
 */
class CreateSupplyChainPolicyRequest extends Request
{
    /**
     * @param array{
     *     policy: Shapes\SupplyChainPolicy,
     *     tags?: array<string, string>|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
