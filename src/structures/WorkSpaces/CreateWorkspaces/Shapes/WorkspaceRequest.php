<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateWorkspaces\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DirectoryId
 * @property string $UserName
 * @property string $BundleId
 * @property string|null $VolumeEncryptionKey
 * @property bool|null $UserVolumeEncryptionEnabled
 * @property bool|null $RootVolumeEncryptionEnabled
 * @property WorkspaceProperties|null $WorkspaceProperties
 * @property list<Tag>|null $Tags
 * @property string|null $WorkspaceName
 * @property string|null $Ipv6Address
 * @property string|null $AgenticPersonaConfigurationId
 * @property IamProperties|null $IamProperties
 */
class WorkspaceRequest extends Shape
{
    /**
     * @param array{
     *     DirectoryId: string,
     *     UserName: string,
     *     BundleId: string,
     *     VolumeEncryptionKey?: string|null,
     *     UserVolumeEncryptionEnabled?: bool|null,
     *     RootVolumeEncryptionEnabled?: bool|null,
     *     WorkspaceProperties?: WorkspaceProperties|null,
     *     Tags?: list<Tag>|null,
     *     WorkspaceName?: string|null,
     *     Ipv6Address?: string|null,
     *     AgenticPersonaConfigurationId?: string|null,
     *     IamProperties?: IamProperties|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
