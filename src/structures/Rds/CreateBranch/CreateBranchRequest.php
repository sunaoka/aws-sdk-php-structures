<?php

namespace Sunaoka\Aws\Structures\Rds\CreateBranch;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchName
 * @property Shapes\BranchScalingConfiguration|null $ScalingConfiguration
 * @property string|null $SourceBranchName
 * @property string $SourceDBClusterIdentifier
 * @property list<Shapes\Tag>|null $Tags
 * @property int|null $TtlSeconds
 */
class CreateBranchRequest extends Request
{
    /**
     * @param array{
     *     BranchName: string,
     *     ScalingConfiguration?: Shapes\BranchScalingConfiguration|null,
     *     SourceBranchName?: string|null,
     *     SourceDBClusterIdentifier: string,
     *     Tags?: list<Shapes\Tag>|null,
     *     TtlSeconds?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
