<?php

namespace Sunaoka\Aws\Structures\Account\AcceptPrimaryEmailUpdate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $AccountId
 * @property string $PrimaryEmail
 * @property string $Otp
 * @property string|null $RequesterComment
 */
class AcceptPrimaryEmailUpdateRequest extends Request
{
    /**
     * @param array{
     *     AccountId?: string|null,
     *     PrimaryEmail: string,
     *     Otp: string,
     *     RequesterComment?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
