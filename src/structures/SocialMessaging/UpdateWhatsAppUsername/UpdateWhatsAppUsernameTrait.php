<?php

namespace Sunaoka\Aws\Structures\SocialMessaging\UpdateWhatsAppUsername;

trait UpdateWhatsAppUsernameTrait
{
    /**
     * @param UpdateWhatsAppUsernameRequest $args
     * @return UpdateWhatsAppUsernameResponse
     */
    public function updateWhatsAppUsername(UpdateWhatsAppUsernameRequest $args)
    {
        $result = parent::updateWhatsAppUsername($args->toArray());
        return new UpdateWhatsAppUsernameResponse($result->toArray());
    }
}
