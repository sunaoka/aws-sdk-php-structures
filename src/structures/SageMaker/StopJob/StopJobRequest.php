<?php

namespace Sunaoka\Aws\Structures\SageMaker\StopJob;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $JobName
 * @property 'AgentRFT'|'SyntheticDataGeneration'|'DataQualityEvaluation'|'AgentRFTEvaluation'|'GenAIEvaluation'|'GapAnalysis'|'DataTransformation' $JobCategory
 */
class StopJobRequest extends Request
{
    /**
     * @param array{
     *     JobName: string,
     *     JobCategory: 'AgentRFT'|'SyntheticDataGeneration'|'DataQualityEvaluation'|'AgentRFTEvaluation'|'GenAIEvaluation'|'GapAnalysis'|'DataTransformation'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
