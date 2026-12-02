<?php

namespace Sunaoka\Aws\Structures\Assurance\DeregisterOrganizationDelegatedAdmin;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $accountId
 */
class DeregisterOrganizationDelegatedAdminRequest extends Request
{
    /**
     * @param array{accountId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
