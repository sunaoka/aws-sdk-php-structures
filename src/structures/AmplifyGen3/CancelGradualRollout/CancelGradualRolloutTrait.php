<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CancelGradualRollout;

trait CancelGradualRolloutTrait
{
    /**
     * @param CancelGradualRolloutRequest $args
     * @return CancelGradualRolloutResponse
     */
    public function cancelGradualRollout(CancelGradualRolloutRequest $args)
    {
        $result = parent::cancelGradualRollout($args->toArray());
        return new CancelGradualRolloutResponse($result->toArray());
    }
}
