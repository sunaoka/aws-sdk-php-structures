<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateInvitation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $inviteeAccountId
 */
class CreateInvitationRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     inviteeAccountId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
