<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicyException;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\SupplyChainPolicyException $exception
 * @property array<string, string>|null $tags
 * @property string|null $clientToken
 */
class CreateSupplyChainPolicyExceptionRequest extends Request
{
    /**
     * @param array{
     *     exception: Shapes\SupplyChainPolicyException,
     *     tags?: array<string, string>|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
