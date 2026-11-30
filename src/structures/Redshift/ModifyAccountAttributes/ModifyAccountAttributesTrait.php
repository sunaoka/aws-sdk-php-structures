<?php

namespace Sunaoka\Aws\Structures\Redshift\ModifyAccountAttributes;

trait ModifyAccountAttributesTrait
{
    /**
     * @param ModifyAccountAttributesRequest $args
     * @return ModifyAccountAttributesResponse
     */
    public function modifyAccountAttributes(ModifyAccountAttributesRequest $args)
    {
        $result = parent::modifyAccountAttributes($args->toArray());
        return new ModifyAccountAttributesResponse($result->toArray());
    }
}
