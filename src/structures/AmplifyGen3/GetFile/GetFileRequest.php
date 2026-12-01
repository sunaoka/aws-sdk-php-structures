<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetFile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $Owner
 * @property string|null $RepositoryName
 * @property string $RepositoryPath
 * @property string $FilePath
 * @property string $Branch
 */
class GetFileRequest extends Request
{
    /**
     * @param array{
     *     Provider: 'GITHUB'|'GITLAB',
     *     Owner: string,
     *     RepositoryName?: string|null,
     *     RepositoryPath: string,
     *     FilePath: string,
     *     Branch: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
