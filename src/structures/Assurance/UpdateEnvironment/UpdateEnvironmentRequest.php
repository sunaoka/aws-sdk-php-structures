<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|null $description
 * @property Shapes\IdentityStoreUpdate|null $identityStore
 * @property string|null $operatorRole
 * @property string|null $kmsKeyArn
 * @property list<string>|null $regions
 * @property 'ORGANIZATION'|'SINGLE_ACCOUNT'|null $environmentScope
 * @property Shapes\OrganizationalUnitIdsUpdate|null $organizationalUnitIds
 */
class UpdateEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     description?: string|null,
     *     identityStore?: Shapes\IdentityStoreUpdate|null,
     *     operatorRole?: string|null,
     *     kmsKeyArn?: string|null,
     *     regions?: list<string>|null,
     *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT'|null,
     *     organizationalUnitIds?: Shapes\OrganizationalUnitIdsUpdate|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
