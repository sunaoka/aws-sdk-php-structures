<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environmentId
 * @property string|null $environmentName
 * @property string $environmentArn
 * @property string|null $description
 * @property IdentityStoreInfo|null $identityStore
 * @property string|null $domainPrefix
 * @property string|null $serviceRole
 * @property string|null $operatorRole
 * @property string|null $kmsKeyArn
 * @property 'CREATED' $status
 * @property list<string>|null $regions
 * @property 'ORGANIZATION'|'SINGLE_ACCOUNT'|null $environmentScope
 * @property list<string>|null $organizationalUnitIds
 * @property string|null $evidenceLocation
 * @property list<Tag>|null $tags
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class Environment extends Shape
{
    /**
     * @param array{
     *     environmentId: string,
     *     environmentName?: string|null,
     *     environmentArn: string,
     *     description?: string|null,
     *     identityStore?: IdentityStoreInfo|null,
     *     domainPrefix?: string|null,
     *     serviceRole?: string|null,
     *     operatorRole?: string|null,
     *     kmsKeyArn?: string|null,
     *     status: 'CREATED',
     *     regions?: list<string>|null,
     *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT'|null,
     *     organizationalUnitIds?: list<string>|null,
     *     evidenceLocation?: string|null,
     *     tags?: list<Tag>|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
