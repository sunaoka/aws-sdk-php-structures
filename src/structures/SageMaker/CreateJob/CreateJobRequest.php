<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateJob;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $JobName
 * @property string $RoleArn
 * @property 'AgentRFT'|'SyntheticDataGeneration'|'DataQualityEvaluation'|'AgentRFTEvaluation'|'GenAIEvaluation'|'GapAnalysis'|'DataTransformation' $JobCategory
 * @property string $JobConfigSchemaVersion
 * @property string $JobConfigDocument
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateJobRequest extends Request
{
    /**
     * @param array{
     *     JobName: string,
     *     RoleArn: string,
     *     JobCategory: 'AgentRFT'|'SyntheticDataGeneration'|'DataQualityEvaluation'|'AgentRFTEvaluation'|'GenAIEvaluation'|'GapAnalysis'|'DataTransformation',
     *     JobConfigSchemaVersion: string,
     *     JobConfigDocument: string,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
