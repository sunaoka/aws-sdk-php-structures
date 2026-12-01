<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess;

trait AnalyzeAccessTrait
{
    /**
     * @param AnalyzeAccessRequest $args
     * @return AnalyzeAccessResponse
     */
    public function analyzeAccess(AnalyzeAccessRequest $args)
    {
        $result = parent::analyzeAccess($args->toArray());
        return new AnalyzeAccessResponse($result->toArray());
    }
}
