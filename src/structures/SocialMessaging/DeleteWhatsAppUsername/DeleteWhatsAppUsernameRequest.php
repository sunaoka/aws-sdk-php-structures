<?php

namespace Sunaoka\Aws\Structures\SocialMessaging\DeleteWhatsAppUsername;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $originationPhoneNumberId
 */
class DeleteWhatsAppUsernameRequest extends Request
{
    /**
     * @param array{originationPhoneNumberId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
