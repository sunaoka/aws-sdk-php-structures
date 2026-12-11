<?php

namespace Sunaoka\Aws\Structures\SocialMessaging\UpdateWhatsAppUsername;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $originationPhoneNumberId
 * @property string $username
 * @property string|null $transferAction
 */
class UpdateWhatsAppUsernameRequest extends Request
{
    /**
     * @param array{
     *     originationPhoneNumberId: string,
     *     username: string,
     *     transferAction?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
