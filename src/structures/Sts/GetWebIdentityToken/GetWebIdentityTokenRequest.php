<?php

namespace Sunaoka\Aws\Structures\Sts\GetWebIdentityToken;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $Audience
 * @property int<60, 3600>|null $DurationSeconds
 * @property string $SigningAlgorithm
 * @property string|null $Scope
 * @property 'AWSIdentity'|'OriginIdentity'|null $SubjectMode
 * @property list<Shapes\Tag>|null $Tags
 * @property 'AWSIdentity'|'JWT_SVID'|null $TokenType
 */
class GetWebIdentityTokenRequest extends Request
{
    /**
     * @param array{
     *     Audience: list<string>,
     *     DurationSeconds?: int<60, 3600>|null,
     *     SigningAlgorithm: string,
     *     Scope?: string|null,
     *     SubjectMode?: 'AWSIdentity'|'OriginIdentity'|null,
     *     Tags?: list<Shapes\Tag>|null,
     *     TokenType?: 'AWSIdentity'|'JWT_SVID'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
