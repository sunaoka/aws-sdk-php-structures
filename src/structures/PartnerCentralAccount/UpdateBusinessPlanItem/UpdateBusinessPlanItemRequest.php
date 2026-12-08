<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\UpdateBusinessPlanItem;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property 'GOAL'|'KPI'|'INITIATIVE'|'ACTIVITY'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL'|null $Type
 * @property string $Name
 * @property 'NOT_STARTED'|'ON_TRACK'|'AT_RISK'|'DROPPED'|'COMPLETED'|'MISSED'|'NOT_COMPLETE'|null $Status
 * @property string|null $Owner
 * @property 'GLOBAL'|'ASIA_PACIFIC_AND_JAPAN'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'GREATER_CHINA'|'LATIN_AMERICA'|'NORTH_AMERICA'|'AUSTRALIA_AND_NEW_ZEALAND'|'BRAZIL_SUB_REGION'|'CANADA_SUB_REGION'|'CHINA_MAINLAND_AND_HONG_KONG'|'EUROPE_CENTRAL'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FRANCE_SUB_REGION'|'GERMANY_SUB_REGION'|'INDIA_SUB_REGION'|'ISRAEL_SUB_REGION'|'JAPAN_SUB_REGION'|'KOREA_SUB_REGION'|'MEXICO_SUB_REGION'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'NORTHERN_LATIN_AMERICA'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SUB_SAHARAN_AFRICA'|'TAIWAN_SUB_REGION'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'AT'|'AU'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CD'|'CF'|'CG'|'CH'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'GA'|'GB'|'GD'|'GE'|'GF'|'GG'|'GH'|'GI'|'GL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'IO'|'IQ'|'IR'|'IS'|'IT'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MF'|'MG'|'MH'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SR'|'SS'|'ST'|'SV'|'SX'|'SY'|'SZ'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW'|null $Location
 * @property 'BUILD'|'MARKET'|'SELL'|'ONBOARD'|null $Stage
 * @property \Aws\Api\DateTimeResult|null $DueAt
 * @property string|null $ParentItemId
 * @property list<string>|null $ContributesToItemIds
 * @property list<string>|null $Keywords
 * @property Shapes\BusinessPlanItemDetail|null $Detail
 * @property string $PlanItemId
 */
class UpdateBusinessPlanItemRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     Type?: 'GOAL'|'KPI'|'INITIATIVE'|'ACTIVITY'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL'|null,
     *     Name: string,
     *     Status?: 'NOT_STARTED'|'ON_TRACK'|'AT_RISK'|'DROPPED'|'COMPLETED'|'MISSED'|'NOT_COMPLETE'|null,
     *     Owner?: string|null,
     *     Location?: 'GLOBAL'|'ASIA_PACIFIC_AND_JAPAN'|'EUROPE_MIDDLE_EAST_AND_AFRICA'|'GREATER_CHINA'|'LATIN_AMERICA'|'NORTH_AMERICA'|'AUSTRALIA_AND_NEW_ZEALAND'|'BRAZIL_SUB_REGION'|'CANADA_SUB_REGION'|'CHINA_MAINLAND_AND_HONG_KONG'|'EUROPE_CENTRAL'|'EUROPE_NORTH'|'EUROPE_SOUTH'|'FRANCE_SUB_REGION'|'GERMANY_SUB_REGION'|'INDIA_SUB_REGION'|'ISRAEL_SUB_REGION'|'JAPAN_SUB_REGION'|'KOREA_SUB_REGION'|'MEXICO_SUB_REGION'|'MIDDLE_EAST_NORTH_AFRICA_AND_TURKEY'|'NORTHERN_LATIN_AMERICA'|'SOUTHEAST_ASIA'|'SOUTHERN_LATIN_AMERICA'|'SUB_SAHARAN_AFRICA'|'TAIWAN_SUB_REGION'|'UNITED_KINGDOM_AND_IRELAND'|'UNITED_STATES_SUB_REGION'|'AD'|'AE'|'AF'|'AG'|'AI'|'AL'|'AM'|'AO'|'AQ'|'AR'|'AS'|'AT'|'AU'|'AW'|'AX'|'AZ'|'BA'|'BB'|'BD'|'BE'|'BF'|'BG'|'BH'|'BI'|'BJ'|'BL'|'BM'|'BN'|'BO'|'BQ'|'BR'|'BS'|'BT'|'BV'|'BW'|'BY'|'BZ'|'CA'|'CD'|'CF'|'CG'|'CH'|'CI'|'CL'|'CM'|'CN'|'CO'|'CR'|'CU'|'CV'|'CW'|'CY'|'CZ'|'DE'|'DJ'|'DK'|'DM'|'DO'|'DZ'|'EC'|'EE'|'EG'|'EH'|'ER'|'ES'|'ET'|'FI'|'FJ'|'FK'|'FM'|'FO'|'FR'|'GA'|'GB'|'GD'|'GE'|'GF'|'GG'|'GH'|'GI'|'GL'|'GM'|'GN'|'GP'|'GQ'|'GR'|'GS'|'GT'|'GU'|'GW'|'GY'|'HK'|'HN'|'HR'|'HT'|'HU'|'ID'|'IE'|'IL'|'IM'|'IN'|'IO'|'IQ'|'IR'|'IS'|'IT'|'JE'|'JM'|'JO'|'JP'|'KE'|'KG'|'KH'|'KI'|'KM'|'KN'|'KR'|'KW'|'KY'|'KZ'|'LA'|'LB'|'LC'|'LI'|'LK'|'LR'|'LS'|'LT'|'LU'|'LV'|'LY'|'MA'|'MC'|'MD'|'ME'|'MF'|'MG'|'MH'|'MK'|'ML'|'MM'|'MN'|'MO'|'MP'|'MQ'|'MR'|'MS'|'MT'|'MU'|'MV'|'MW'|'MX'|'MY'|'MZ'|'NA'|'NC'|'NE'|'NF'|'NG'|'NI'|'NL'|'NO'|'NP'|'NR'|'NU'|'NZ'|'OM'|'PA'|'PE'|'PF'|'PG'|'PH'|'PK'|'PL'|'PM'|'PN'|'PR'|'PS'|'PT'|'PW'|'PY'|'QA'|'RE'|'RO'|'RS'|'RU'|'RW'|'SA'|'SB'|'SC'|'SD'|'SE'|'SG'|'SH'|'SI'|'SK'|'SL'|'SM'|'SN'|'SO'|'SR'|'SS'|'ST'|'SV'|'SX'|'SY'|'SZ'|'TC'|'TD'|'TF'|'TG'|'TH'|'TJ'|'TK'|'TL'|'TM'|'TN'|'TO'|'TR'|'TT'|'TV'|'TW'|'TZ'|'UA'|'UG'|'UM'|'US'|'UY'|'UZ'|'VA'|'VC'|'VE'|'VG'|'VI'|'VN'|'VU'|'WF'|'XK'|'YE'|'YT'|'ZA'|'ZM'|'ZW'|null,
     *     Stage?: 'BUILD'|'MARKET'|'SELL'|'ONBOARD'|null,
     *     DueAt?: \Aws\Api\DateTimeResult|null,
     *     ParentItemId?: string|null,
     *     ContributesToItemIds?: list<string>|null,
     *     Keywords?: list<string>|null,
     *     Detail?: Shapes\BusinessPlanItemDetail|null,
     *     PlanItemId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
