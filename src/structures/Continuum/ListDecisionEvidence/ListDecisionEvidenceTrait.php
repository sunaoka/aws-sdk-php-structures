<?php

namespace Sunaoka\Aws\Structures\Continuum\ListDecisionEvidence;

trait ListDecisionEvidenceTrait
{
    /**
     * @param ListDecisionEvidenceRequest $args
     * @return ListDecisionEvidenceResponse
     */
    public function listDecisionEvidence(ListDecisionEvidenceRequest $args)
    {
        $result = parent::listDecisionEvidence($args->toArray());
        return new ListDecisionEvidenceResponse($result->toArray());
    }
}
