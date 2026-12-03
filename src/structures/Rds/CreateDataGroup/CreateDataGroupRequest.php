<?php

namespace Sunaoka\Aws\Structures\Rds\CreateDataGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterIdentifier
 * @property string $DataGroupName
 * @property string|null $KmsKeyId
 * @property array<string, string>|null $AdditionalEncryptionContext
 * @property bool|null $EnableEndpoint
 * @property string|null $DataGroupEndpointName
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateDataGroupRequest extends Request
{
    /**
     * @param array{
     *     DBClusterIdentifier: string,
     *     DataGroupName: string,
     *     KmsKeyId?: string|null,
     *     AdditionalEncryptionContext?: array<string, string>|null,
     *     EnableEndpoint?: bool|null,
     *     DataGroupEndpointName?: string|null,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
