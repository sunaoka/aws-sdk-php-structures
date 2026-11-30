<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PublishDraft;

trait PublishDraftTrait
{
    /**
     * @param PublishDraftRequest $args
     * @return PublishDraftResponse
     */
    public function publishDraft(PublishDraftRequest $args)
    {
        $result = parent::publishDraft($args->toArray());
        return new PublishDraftResponse($result->toArray());
    }
}
