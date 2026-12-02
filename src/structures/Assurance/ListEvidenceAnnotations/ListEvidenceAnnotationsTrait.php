<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidenceAnnotations;

trait ListEvidenceAnnotationsTrait
{
    /**
     * @param ListEvidenceAnnotationsRequest $args
     * @return ListEvidenceAnnotationsResponse
     */
    public function listEvidenceAnnotations(ListEvidenceAnnotationsRequest $args)
    {
        $result = parent::listEvidenceAnnotations($args->toArray());
        return new ListEvidenceAnnotationsResponse($result->toArray());
    }
}
