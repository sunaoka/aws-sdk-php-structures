<?php

namespace Sunaoka\Aws\Structures\Ec2\ResetSecurityGroupAttribute;

trait ResetSecurityGroupAttributeTrait
{
    /**
     * @param ResetSecurityGroupAttributeRequest $args
     * @return ResetSecurityGroupAttributeResponse
     */
    public function resetSecurityGroupAttribute(ResetSecurityGroupAttributeRequest $args)
    {
        $result = parent::resetSecurityGroupAttribute($args->toArray());
        return new ResetSecurityGroupAttributeResponse($result->toArray());
    }
}
