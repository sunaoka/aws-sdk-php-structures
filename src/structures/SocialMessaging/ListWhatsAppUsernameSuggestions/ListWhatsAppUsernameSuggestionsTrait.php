<?php

namespace Sunaoka\Aws\Structures\SocialMessaging\ListWhatsAppUsernameSuggestions;

trait ListWhatsAppUsernameSuggestionsTrait
{
    /**
     * @param ListWhatsAppUsernameSuggestionsRequest $args
     * @return ListWhatsAppUsernameSuggestionsResponse
     */
    public function listWhatsAppUsernameSuggestions(ListWhatsAppUsernameSuggestionsRequest $args)
    {
        $result = parent::listWhatsAppUsernameSuggestions($args->toArray());
        return new ListWhatsAppUsernameSuggestionsResponse($result->toArray());
    }
}
