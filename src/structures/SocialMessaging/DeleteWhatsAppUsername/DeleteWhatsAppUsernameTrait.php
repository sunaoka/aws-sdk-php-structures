<?php

namespace Sunaoka\Aws\Structures\SocialMessaging\DeleteWhatsAppUsername;

trait DeleteWhatsAppUsernameTrait
{
    /**
     * @param DeleteWhatsAppUsernameRequest $args
     * @return DeleteWhatsAppUsernameResponse
     */
    public function deleteWhatsAppUsername(DeleteWhatsAppUsernameRequest $args)
    {
        $result = parent::deleteWhatsAppUsername($args->toArray());
        return new DeleteWhatsAppUsernameResponse($result->toArray());
    }
}
