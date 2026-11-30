<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateSpace;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $spaceId
 * @property Shapes\SpaceIdentityCenterConfiguration|null $identityCenterConfiguration
 * @property string|null $name
 * @property string|null $agentCoreEvaluationRoleArn
 * @property Shapes\EncryptionConfiguration|null $encryptionConfiguration
 */
class UpdateSpaceRequest extends Request
{
    /**
     * @param array{
     *     spaceId: string,
     *     identityCenterConfiguration?: Shapes\SpaceIdentityCenterConfiguration|null,
     *     name?: string|null,
     *     agentCoreEvaluationRoleArn?: string|null,
     *     encryptionConfiguration?: Shapes\EncryptionConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
