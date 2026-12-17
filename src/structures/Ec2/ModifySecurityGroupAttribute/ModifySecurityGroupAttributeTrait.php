<?php

namespace Sunaoka\Aws\Structures\Ec2\ModifySecurityGroupAttribute;

trait ModifySecurityGroupAttributeTrait
{
    /**
     * @param ModifySecurityGroupAttributeRequest $args
     * @return ModifySecurityGroupAttributeResponse
     */
    public function modifySecurityGroupAttribute(ModifySecurityGroupAttributeRequest $args)
    {
        $result = parent::modifySecurityGroupAttribute($args->toArray());
        return new ModifySecurityGroupAttributeResponse($result->toArray());
    }
}
