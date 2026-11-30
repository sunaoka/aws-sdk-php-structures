<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetExperiment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 */
class GetExperimentRequest extends Request
{
    /**
     * @param array{experimentId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
