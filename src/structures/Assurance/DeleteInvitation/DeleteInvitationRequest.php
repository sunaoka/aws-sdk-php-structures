<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteInvitation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $inviteeAccountId
 */
class DeleteInvitationRequest extends Request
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
