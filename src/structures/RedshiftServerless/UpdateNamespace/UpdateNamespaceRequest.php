<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateNamespace;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string|null $adminUserPassword
 * @property string|null $adminUsername
 * @property string|null $kmsKeyId
 * @property string|null $defaultIamRoleArn
 * @property list<string>|null $iamRoles
 * @property list<'useractivitylog'|'userlog'|'connectionlog'>|null $logExports
 * @property bool|null $manageAdminPassword
 * @property string|null $adminPasswordSecretKmsKeyId
 * @property 's3table'|'cloudwatch'|null $logDestinationType
 * @property 'Enable'|'Disable'|null $s3TableAction
 * @property list<string>|null $s3TableNames
 * @property string|null $s3TableKmsKeyId
 * @property 'namespace'|'account'|null $s3TableGranularity
 * @property Shapes\IdentityConfiguration|null $identityConfiguration
 */
class UpdateNamespaceRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     adminUserPassword?: string|null,
     *     adminUsername?: string|null,
     *     kmsKeyId?: string|null,
     *     defaultIamRoleArn?: string|null,
     *     iamRoles?: list<string>|null,
     *     logExports?: list<'useractivitylog'|'userlog'|'connectionlog'>|null,
     *     manageAdminPassword?: bool|null,
     *     adminPasswordSecretKmsKeyId?: string|null,
     *     logDestinationType?: 's3table'|'cloudwatch'|null,
     *     s3TableAction?: 'Enable'|'Disable'|null,
     *     s3TableNames?: list<string>|null,
     *     s3TableKmsKeyId?: string|null,
     *     s3TableGranularity?: 'namespace'|'account'|null,
     *     identityConfiguration?: Shapes\IdentityConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
