<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentName
 * @property string|null $description
 * @property string|null $domainPrefix
 * @property string|null $operatorRole
 * @property Shapes\IdentityStoreConfig|null $identityStore
 * @property string|null $kmsKeyArn
 * @property list<string>|null $regions
 * @property 'ORGANIZATION'|'SINGLE_ACCOUNT'|null $environmentScope
 * @property list<string>|null $organizationalUnitIds
 * @property list<Shapes\Tag>|null $tags
 */
class CreateEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     environmentName: string,
     *     description?: string|null,
     *     domainPrefix?: string|null,
     *     operatorRole?: string|null,
     *     identityStore?: Shapes\IdentityStoreConfig|null,
     *     kmsKeyArn?: string|null,
     *     regions?: list<string>|null,
     *     environmentScope?: 'ORGANIZATION'|'SINGLE_ACCOUNT'|null,
     *     organizationalUnitIds?: list<string>|null,
     *     tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
