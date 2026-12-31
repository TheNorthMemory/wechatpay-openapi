<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Applyment4sub\Applyment;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface _empty_
{
    /**
     * 提交申请单(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/applyment4sub/applyment/
     */
    public function post(array $options = [
        'json' => [
            'business_code' => '1900013511_10000',
            'contact_info' => [
                'contact_type' => 'LEGAL | SUPER',
                'contact_name' => '',
                'contact_id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                'contact_id_number' => '',
                'contact_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_period_begin' => '2019-06-06',
                'contact_period_end' => '2026-06-06',
                'business_authorization_letter' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'openid' => 'pVd1HJ6zyvPedzGaV+X3qtmrq9bb9tP',
                'mobile_phone' => '',
                'contact_email' => '',
            ],
            'subject_info' => [
                'subject_type' => 'SUBJECT_TYPE_INDIVIDUAL | SUBJECT_TYPE_ENTERPRISE | SUBJECT_TYPE_INSTITUTIONS | SUBJECT_TYPE_OTHERS',
                'finance_institution' => true,
                'micro_biz_info' => [
                    'micro_biz_type' => 'MICRO_TYPE_STORE | MICRO_TYPE_MOBILE | MICRO_TYPE_ONLINE',
                    'micro_store_info' => [
                        'micro_name' => '大郎烧饼',
                        'micro_address_code' => '440305',
                        'micro_address' => '南山区xx大厦x层xxxx室',
                        'store_entrance_pic' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                        'micro_indoor_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                        'store_longitude' => '113.941355',
                        'store_latitude' => '22.546245',
                    ],
                    'micro_mobile_info' => [
                        'micro_mobile_name' => '',
                        'micro_mobile_city' => '',
                        'micro_mobile_address' => '',
                        'micro_mobile_pics' => ['MediaId'],
                    ],
                    'micro_online_info' => [
                        'micro_online_store' => '李三服装店',
                        'micro_ec_name' => 'XX购物平台',
                        'micro_qrcode' => 'https://www.qq.com',
                        'micro_link' => 'https://www.qq.com',
                    ],
                ],
                'business_license_info' => [
                    'license_copy' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                    'license_number' => '123456789012345678',
                    'merchant_name' => '腾讯科技有限公司',
                    'legal_person' => '张三',
                    'license_address' => '广东省深圳市南山区xx路xx号',
                    'period_begin' => '2019-08-01',
                    'period_end' => '2029-08-01',
                ],
                'certificate_info' => [
                    'cert_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'cert_type' => 'CERTIFICATE_TYPE_2388 | CERTIFICATE_TYPE_2389 | CERTIFICATE_TYPE_2394 | CERTIFICATE_TYPE_2395',
                    'cert_number' => '111111111111',
                    'merchant_name' => 'xx公益团体',
                    'company_address' => '广东省深圳市南山区xx路xx号',
                    'legal_person' => '李四',
                    'period_begin' => '2019-08-01',
                    'period_end' => '2019-08-01',
                ],
                'certificate_letter_copy' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'finance_institution_info' => [
                    'finance_type' => 'BANK_AGENT | PAYMENT_AGENT | INSURANCE | TRADE_AND_SETTLE',
                    'finance_license_pics' => ['MediaId'],
                ],
                'identity_info' => [
                    'id_holder_type' => 'LEGAL | SUPER',
                    'id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                    'authorize_letter_copy' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                    'id_card_info' => [
                        'id_card_copy' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4cRz7z5NxpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                        'id_card_national' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                        'id_card_name' => '',
                        'id_card_number' => '',
                        'id_card_address' => '',
                        'card_period_begin' => '2026-06-06',
                        'card_period_end' => '2026-06-06',
                    ],
                    'id_doc_info' => [
                        'id_doc_copy' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4cRz7z5NxpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                        'id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                        'id_doc_name' => '',
                        'id_doc_number' => '',
                        'id_doc_address' => '',
                        'doc_period_begin' => '2019-06-06',
                        'doc_period_end' => '2026-06-06',
                    ],
                    'owner' => true,
                ],
                'ubo_info_list' => [[
                    'ubo_id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                    'ubo_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                    'ubo_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                    'ubo_id_doc_name' => '',
                    'ubo_id_doc_number' => '',
                    'ubo_id_doc_address' => '',
                    'ubo_period_begin' => '2019-06-06',
                    'ubo_period_end' => '2026-06-06',
                ],],
            ],
            'business_info' => [
                'merchant_shortname' => '张三餐饮店',
                'service_phone' => '0758XXXXX',
                'sales_info' => [
                    'sales_scenes_type' => ['SALES_SCENES_STORE'],
                    'biz_store_info' => [
                        'biz_store_name' => '大郎烧饼',
                        'biz_address_code' => '440305',
                        'biz_store_address' => '南山区xx大厦x层xxxx室',
                        'store_entrance_pic' => ['MediaId'],
                        'indoor_pic' => ['MediaId'],
                        'biz_sub_appid' => 'wx1234567890123456',
                    ],
                    'mp_info' => [
                        'mp_appid' => 'wx1234567890123456',
                        'mp_sub_appid' => 'wx1234567890123456',
                        'mp_pics' => ['MediaId'],
                    ],
                    'mini_program_info' => [
                        'mini_program_appid' => 'wx1234567890123456',
                        'mini_program_sub_appid' => 'wx1234567890123456',
                        'mini_program_pics' => ['MediaId'],
                    ],
                    'app_info' => [
                        'app_appid' => 'wx1234567890123456',
                        'app_sub_appid' => 'wx1234567890123456',
                        'app_pics' => ['MediaId'],
                    ],
                    'web_info' => [
                        'domain' => 'http://www.qq.com',
                        'web_authorisation' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                        'web_appid' => 'wx1234567890123456',
                    ],
                    'wework_info' => [
                        'sub_corp_id' => 'wx1234567890123456',
                        'wework_pics' => ['MediaId'],
                    ],
                ],
            ],
            'settlement_info' => [
                'settlement_id' => '719',
                'qualification_type' => '餐饮',
                'qualifications' => ['MediaId'],
                'activities_id' => '716',
                'activities_rate' => '0.6',
                'debit_activities_rate' => '0.54',
                'credit_activities_rate' => '0.54',
                'activities_additions' => ['MediaId'],
            ],
            'bank_account_info' => [
                'bank_account_type' => 'BANK_ACCOUNT_TYPE_CORPORATE | BANK_ACCOUNT_TYPE_PERSONAL',
                'account_name' => '',
                'account_bank' => '工商银行',
                'bank_address_code' => '110000',
                'bank_name' => '施秉县农村信用合作联社城关信用社',
                'bank_branch_id' => '402713354941',
                'account_number' => 'ciphertext',
            ],
            'addition_info' => [
                'legal_person_commitment' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'legal_person_video' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'business_addition_pics' => ['MediaId'],
                'business_addition_msg' => '特殊情况，说明原因',
            ],
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): ResponseInterface;

    /**
     * 提交申请单(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/applyment4sub/applyment/
     */
    public function postAsync(array $options = [
        'json' => [
            'business_code' => '1900013511_10000',
            'contact_info' => [
                'contact_type' => 'LEGAL | SUPER',
                'contact_name' => '',
                'contact_id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                'contact_id_number' => '',
                'contact_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_period_begin' => '2019-06-06',
                'contact_period_end' => '2026-06-06',
                'business_authorization_letter' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'openid' => 'pVd1HJ6zyvPedzGaV+X3qtmrq9bb9tP',
                'mobile_phone' => '',
                'contact_email' => '',
            ],
            'subject_info' => [
                'subject_type' => 'SUBJECT_TYPE_INDIVIDUAL | SUBJECT_TYPE_ENTERPRISE | SUBJECT_TYPE_INSTITUTIONS | SUBJECT_TYPE_OTHERS',
                'finance_institution' => true,
                'micro_biz_info' => [
                    'micro_biz_type' => 'MICRO_TYPE_STORE | MICRO_TYPE_MOBILE | MICRO_TYPE_ONLINE',
                    'micro_store_info' => [
                        'micro_name' => '大郎烧饼',
                        'micro_address_code' => '440305',
                        'micro_address' => '南山区xx大厦x层xxxx室',
                        'store_entrance_pic' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                        'micro_indoor_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                        'store_longitude' => '113.941355',
                        'store_latitude' => '22.546245',
                    ],
                    'micro_mobile_info' => [
                        'micro_mobile_name' => '',
                        'micro_mobile_city' => '',
                        'micro_mobile_address' => '',
                        'micro_mobile_pics' => ['MediaId'],
                    ],
                    'micro_online_info' => [
                        'micro_online_store' => '李三服装店',
                        'micro_ec_name' => 'XX购物平台',
                        'micro_qrcode' => 'https://www.qq.com',
                        'micro_link' => 'https://www.qq.com',
                    ],
                ],
                'business_license_info' => [
                    'license_copy' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                    'license_number' => '123456789012345678',
                    'merchant_name' => '腾讯科技有限公司',
                    'legal_person' => '张三',
                    'license_address' => '广东省深圳市南山区xx路xx号',
                    'period_begin' => '2019-08-01',
                    'period_end' => '2029-08-01',
                ],
                'certificate_info' => [
                    'cert_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'cert_type' => 'CERTIFICATE_TYPE_2388 | CERTIFICATE_TYPE_2389 | CERTIFICATE_TYPE_2394 | CERTIFICATE_TYPE_2395',
                    'cert_number' => '111111111111',
                    'merchant_name' => 'xx公益团体',
                    'company_address' => '广东省深圳市南山区xx路xx号',
                    'legal_person' => '李四',
                    'period_begin' => '2019-08-01',
                    'period_end' => '2019-08-01',
                ],
                'certificate_letter_copy' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'finance_institution_info' => [
                    'finance_type' => 'BANK_AGENT | PAYMENT_AGENT | INSURANCE | TRADE_AND_SETTLE',
                    'finance_license_pics' => ['MediaId'],
                ],
                'identity_info' => [
                    'id_holder_type' => 'LEGAL | SUPER',
                    'id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                    'authorize_letter_copy' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                    'id_card_info' => [
                        'id_card_copy' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4cRz7z5NxpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                        'id_card_national' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                        'id_card_name' => '',
                        'id_card_number' => '',
                        'id_card_address' => '',
                        'card_period_begin' => '2026-06-06',
                        'card_period_end' => '2026-06-06',
                    ],
                    'id_doc_info' => [
                        'id_doc_copy' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4cRz7z5NxpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                        'id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                        'id_doc_name' => '',
                        'id_doc_number' => '',
                        'id_doc_address' => '',
                        'doc_period_begin' => '2019-06-06',
                        'doc_period_end' => '2026-06-06',
                    ],
                    'owner' => true,
                ],
                'ubo_info_list' => [[
                    'ubo_id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                    'ubo_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                    'ubo_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                    'ubo_id_doc_name' => '',
                    'ubo_id_doc_number' => '',
                    'ubo_id_doc_address' => '',
                    'ubo_period_begin' => '2019-06-06',
                    'ubo_period_end' => '2026-06-06',
                ],],
            ],
            'business_info' => [
                'merchant_shortname' => '张三餐饮店',
                'service_phone' => '0758XXXXX',
                'sales_info' => [
                    'sales_scenes_type' => ['SALES_SCENES_STORE'],
                    'biz_store_info' => [
                        'biz_store_name' => '大郎烧饼',
                        'biz_address_code' => '440305',
                        'biz_store_address' => '南山区xx大厦x层xxxx室',
                        'store_entrance_pic' => ['MediaId'],
                        'indoor_pic' => ['MediaId'],
                        'biz_sub_appid' => 'wx1234567890123456',
                    ],
                    'mp_info' => [
                        'mp_appid' => 'wx1234567890123456',
                        'mp_sub_appid' => 'wx1234567890123456',
                        'mp_pics' => ['MediaId'],
                    ],
                    'mini_program_info' => [
                        'mini_program_appid' => 'wx1234567890123456',
                        'mini_program_sub_appid' => 'wx1234567890123456',
                        'mini_program_pics' => ['MediaId'],
                    ],
                    'app_info' => [
                        'app_appid' => 'wx1234567890123456',
                        'app_sub_appid' => 'wx1234567890123456',
                        'app_pics' => ['MediaId'],
                    ],
                    'web_info' => [
                        'domain' => 'http://www.qq.com',
                        'web_authorisation' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                        'web_appid' => 'wx1234567890123456',
                    ],
                    'wework_info' => [
                        'sub_corp_id' => 'wx1234567890123456',
                        'wework_pics' => ['MediaId'],
                    ],
                ],
            ],
            'settlement_info' => [
                'settlement_id' => '719',
                'qualification_type' => '餐饮',
                'qualifications' => ['MediaId'],
                'activities_id' => '716',
                'activities_rate' => '0.6',
                'debit_activities_rate' => '0.54',
                'credit_activities_rate' => '0.54',
                'activities_additions' => ['MediaId'],
            ],
            'bank_account_info' => [
                'bank_account_type' => 'BANK_ACCOUNT_TYPE_CORPORATE | BANK_ACCOUNT_TYPE_PERSONAL',
                'account_name' => '',
                'account_bank' => '工商银行',
                'bank_address_code' => '110000',
                'bank_name' => '施秉县农村信用合作联社城关信用社',
                'bank_branch_id' => '402713354941',
                'account_number' => 'ciphertext',
            ],
            'addition_info' => [
                'legal_person_commitment' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'legal_person_video' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'business_addition_pics' => ['MediaId'],
                'business_addition_msg' => '特殊情况，说明原因',
            ],
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): PromiseInterface;
}
