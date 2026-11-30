<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ArchivePlan;

trait ArchivePlanTrait
{
    /**
     * @param ArchivePlanRequest $args
     * @return ArchivePlanResponse
     */
    public function archivePlan(ArchivePlanRequest $args)
    {
        $result = parent::archivePlan($args->toArray());
        return new ArchivePlanResponse($result->toArray());
    }
}
