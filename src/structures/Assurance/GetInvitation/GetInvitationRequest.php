<?php

namespace Sunaoka\Aws\Structures\Assurance\GetInvitation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|null $inviteeAccountId
 */
class GetInvitationRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     inviteeAccountId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
