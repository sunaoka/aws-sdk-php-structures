<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\DeleteExperiment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 */
class DeleteExperimentRequest extends Request
{
    /**
     * @param array{experimentId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
