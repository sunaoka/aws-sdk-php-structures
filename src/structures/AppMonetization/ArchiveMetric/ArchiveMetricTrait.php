<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ArchiveMetric;

trait ArchiveMetricTrait
{
    /**
     * @param ArchiveMetricRequest $args
     * @return ArchiveMetricResponse
     */
    public function archiveMetric(ArchiveMetricRequest $args)
    {
        $result = parent::archiveMetric($args->toArray());
        return new ArchiveMetricResponse($result->toArray());
    }
}
