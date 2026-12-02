<?php

namespace Sunaoka\Aws\Structures\Assurance\AssignPermissionSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property 'USER'|'GROUP' $principalType
 * @property string $principalId
 * @property string $permissionSetId
 * @property list<Shapes\AssignmentScope>|null $scopes
 */
class AssignPermissionSetRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     principalType: 'USER'|'GROUP',
     *     principalId: string,
     *     permissionSetId: string,
     *     scopes?: list<Shapes\AssignmentScope>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
