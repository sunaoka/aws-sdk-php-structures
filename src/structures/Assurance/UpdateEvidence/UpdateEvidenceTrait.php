<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateEvidence;

trait UpdateEvidenceTrait
{
    /**
     * @param UpdateEvidenceRequest $args
     * @return UpdateEvidenceResponse
     */
    public function updateEvidence(UpdateEvidenceRequest $args)
    {
        $result = parent::updateEvidence($args->toArray());
        return new UpdateEvidenceResponse($result->toArray());
    }
}
