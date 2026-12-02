<?php

namespace Sunaoka\Aws\Structures\Assurance\RegisterOrganizationDelegatedAdmin;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $accountId
 */
class RegisterOrganizationDelegatedAdminRequest extends Request
{
    /**
     * @param array{accountId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
