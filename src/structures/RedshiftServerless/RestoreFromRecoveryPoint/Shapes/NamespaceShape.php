<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreFromRecoveryPoint\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $namespaceArn
 * @property string|null $namespaceId
 * @property string|null $namespaceName
 * @property string|null $adminUsername
 * @property string|null $dbName
 * @property string|null $kmsKeyId
 * @property string|null $defaultIamRoleArn
 * @property list<string>|null $iamRoles
 * @property list<'useractivitylog'|'userlog'|'connectionlog'>|null $logExports
 * @property 'AVAILABLE'|'MODIFYING'|'DELETING'|null $status
 * @property \Aws\Api\DateTimeResult|null $creationDate
 * @property string|null $adminPasswordSecretArn
 * @property string|null $adminPasswordSecretKmsKeyId
 * @property string|null $lakehouseRegistrationStatus
 * @property string|null $catalogArn
 * @property S3TablePublishStatus|null $s3TablePublishStatus
 * @property IdentityConfiguration|null $identityConfiguration
 */
class NamespaceShape extends Shape
{
    /**
     * @param array{
     *     namespaceArn?: string|null,
     *     namespaceId?: string|null,
     *     namespaceName?: string|null,
     *     adminUsername?: string|null,
     *     dbName?: string|null,
     *     kmsKeyId?: string|null,
     *     defaultIamRoleArn?: string|null,
     *     iamRoles?: list<string>|null,
     *     logExports?: list<'useractivitylog'|'userlog'|'connectionlog'>|null,
     *     status?: 'AVAILABLE'|'MODIFYING'|'DELETING'|null,
     *     creationDate?: \Aws\Api\DateTimeResult|null,
     *     adminPasswordSecretArn?: string|null,
     *     adminPasswordSecretKmsKeyId?: string|null,
     *     lakehouseRegistrationStatus?: string|null,
     *     catalogArn?: string|null,
     *     s3TablePublishStatus?: S3TablePublishStatus|null,
     *     identityConfiguration?: IdentityConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
