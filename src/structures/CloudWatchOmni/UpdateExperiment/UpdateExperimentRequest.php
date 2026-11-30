<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateExperiment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 * @property string|null $name
 * @property string|null $description
 * @property Shapes\ExperimentConfig|null $experimentConfig
 * @property string|null $baselineRunId
 */
class UpdateExperimentRequest extends Request
{
    /**
     * @param array{
     *     experimentId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     experimentConfig?: Shapes\ExperimentConfig|null,
     *     baselineRunId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
