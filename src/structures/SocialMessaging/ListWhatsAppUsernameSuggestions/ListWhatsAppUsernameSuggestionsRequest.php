<?php

namespace Sunaoka\Aws\Structures\SocialMessaging\ListWhatsAppUsernameSuggestions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $originationPhoneNumberId
 */
class ListWhatsAppUsernameSuggestionsRequest extends Request
{
    /**
     * @param array{originationPhoneNumberId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
