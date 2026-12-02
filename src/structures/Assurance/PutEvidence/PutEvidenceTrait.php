<?php

namespace Sunaoka\Aws\Structures\Assurance\PutEvidence;

trait PutEvidenceTrait
{
    /**
     * @param PutEvidenceRequest $args
     * @return PutEvidenceResponse
     */
    public function putEvidence(PutEvidenceRequest $args)
    {
        $result = parent::putEvidence($args->toArray());
        return new PutEvidenceResponse($result->toArray());
    }
}
