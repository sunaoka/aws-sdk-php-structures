<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEvidenceContent;

trait GetEvidenceContentTrait
{
    /**
     * @param GetEvidenceContentRequest $args
     * @return GetEvidenceContentResponse
     */
    public function getEvidenceContent(GetEvidenceContentRequest $args)
    {
        $result = parent::getEvidenceContent($args->toArray());
        return new GetEvidenceContentResponse($result->toArray());
    }
}
