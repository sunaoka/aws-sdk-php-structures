<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetImageStatus;

trait SetImageStatusTrait
{
    /**
     * @param SetImageStatusRequest $args
     * @return SetImageStatusResponse
     */
    public function setImageStatus(SetImageStatusRequest $args)
    {
        $result = parent::setImageStatus($args->toArray());
        return new SetImageStatusResponse($result->toArray());
    }
}
