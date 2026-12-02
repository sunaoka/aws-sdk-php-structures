<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListRoleAssociations;

trait ListRoleAssociationsTrait
{
    /**
     * @param ListRoleAssociationsRequest $args
     * @return ListRoleAssociationsResponse
     */
    public function listRoleAssociations(ListRoleAssociationsRequest $args)
    {
        $result = parent::listRoleAssociations($args->toArray());
        return new ListRoleAssociationsResponse($result->toArray());
    }
}
