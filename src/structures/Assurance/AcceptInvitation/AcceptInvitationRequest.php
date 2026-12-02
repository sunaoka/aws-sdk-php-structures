<?php

namespace Sunaoka\Aws\Structures\Assurance\AcceptInvitation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 */
class AcceptInvitationRequest extends Request
{
    /**
     * @param array{environmentArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
