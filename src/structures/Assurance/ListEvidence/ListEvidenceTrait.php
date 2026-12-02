<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidence;

trait ListEvidenceTrait
{
    /**
     * @param ListEvidenceRequest $args
     * @return ListEvidenceResponse
     */
    public function listEvidence(ListEvidenceRequest $args)
    {
        $result = parent::listEvidence($args->toArray());
        return new ListEvidenceResponse($result->toArray());
    }
}
