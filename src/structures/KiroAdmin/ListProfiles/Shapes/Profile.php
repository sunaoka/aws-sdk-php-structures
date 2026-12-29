<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListProfiles\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $arn
 * @property IdentityDetails|null $identityDetails
 * @property string $profileName
 * @property string|null $description
 * @property 'ACTIVE'|'CREATING'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED'|null $status
 * @property list<CreditPool>|null $creditPools
 */
class Profile extends Shape
{
    /**
     * @param array{
     *     arn: string,
     *     identityDetails?: IdentityDetails|null,
     *     profileName: string,
     *     description?: string|null,
     *     status?: 'ACTIVE'|'CREATING'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED'|null,
     *     creditPools?: list<CreditPool>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
