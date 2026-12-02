<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateSupplyChainPolicyException;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $id
 * @property Shapes\SupplyChainPolicyException $exception
 */
class UpdateSupplyChainPolicyExceptionRequest extends Request
{
    /**
     * @param array{
     *     id: string,
     *     exception: Shapes\SupplyChainPolicyException
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
