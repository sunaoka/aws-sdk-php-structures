<?php

namespace Sunaoka\Aws\Structures\IAMToolbox;

class IAMToolboxClient extends \Aws\IAMToolbox\IAMToolboxClient
{
    use GetRequestAuthorizationDetails\GetRequestAuthorizationDetailsTrait;
    use GetRequestAuthorizationPolicy\GetRequestAuthorizationPolicyTrait;
    use TestRequestAuthorizationPolicies\TestRequestAuthorizationPoliciesTrait;
}
