<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListResourceTargets;

trait ListResourceTargetsTrait
{
    /**
     * @param ListResourceTargetsRequest $args
     * @return ListResourceTargetsResponse
     */
    public function listResourceTargets(ListResourceTargetsRequest $args)
    {
        $result = parent::listResourceTargets($args->toArray());
        return new ListResourceTargetsResponse($result->toArray());
    }
}
