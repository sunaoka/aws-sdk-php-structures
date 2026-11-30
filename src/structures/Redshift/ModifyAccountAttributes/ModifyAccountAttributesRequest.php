<?php

namespace Sunaoka\Aws\Structures\Redshift\ModifyAccountAttributes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\AccountIdentityConfiguration|null $IdentityConfiguration
 */
class ModifyAccountAttributesRequest extends Request
{
    /**
     * @param array{IdentityConfiguration?: Shapes\AccountIdentityConfiguration|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
