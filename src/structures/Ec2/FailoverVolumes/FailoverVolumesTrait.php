<?php

namespace Sunaoka\Aws\Structures\Ec2\FailoverVolumes;

trait FailoverVolumesTrait
{
    /**
     * @param FailoverVolumesRequest $args
     * @return FailoverVolumesResponse
     */
    public function failoverVolumes(FailoverVolumesRequest $args)
    {
        $result = parent::failoverVolumes($args->toArray());
        return new FailoverVolumesResponse($result->toArray());
    }
}
