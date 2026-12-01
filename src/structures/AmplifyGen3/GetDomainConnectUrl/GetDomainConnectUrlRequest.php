<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDomainConnectUrl;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $DomainName
 * @property string|null $CallbackUrl
 */
class GetDomainConnectUrlRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     DomainName: string,
     *     CallbackUrl?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
