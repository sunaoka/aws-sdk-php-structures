<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAnnotation;

trait GetAnnotationTrait
{
    /**
     * @param GetAnnotationRequest $args
     * @return GetAnnotationResponse
     */
    public function getAnnotation(GetAnnotationRequest $args)
    {
        $result = parent::getAnnotation($args->toArray());
        return new GetAnnotationResponse($result->toArray());
    }
}
