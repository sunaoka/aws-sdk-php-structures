<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateExperiment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string|null $name
 * @property string|null $description
 * @property Shapes\ExperimentTarget $target
 * @property 'DATASET' $experimentType
 * @property Shapes\ExperimentConfig $experimentConfig
 * @property array<string, string>|null $tags
 */
class CreateExperimentRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name?: string|null,
     *     description?: string|null,
     *     target: Shapes\ExperimentTarget,
     *     experimentType: 'DATASET',
     *     experimentConfig: Shapes\ExperimentConfig,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
