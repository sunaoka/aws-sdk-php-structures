<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEvidence;

trait DeleteEvidenceTrait
{
    /**
     * @param DeleteEvidenceRequest $args
     * @return DeleteEvidenceResponse
     */
    public function deleteEvidence(DeleteEvidenceRequest $args)
    {
        $result = parent::deleteEvidence($args->toArray());
        return new DeleteEvidenceResponse($result->toArray());
    }
}
