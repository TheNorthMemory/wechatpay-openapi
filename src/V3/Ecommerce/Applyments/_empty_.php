<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Ecommerce\Applyments;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface _empty_
{
    /**
     * 二级商户进件(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/ecommerce/applyments/
     */
    public function post(array $options = [
        'json' => [
            'out_request_no' => 'APPLYMENT_00000000001',
            'organization_type' => '2401 | 2500 | 4 | 2',
            'finance_institution' => true,
            'business_license_info' => [
                'cert_type' => 'CERTIFICATE_TYPE_2388 | CERTIFICATE_TYPE_2389 | CERTIFICATE_TYPE_2390 | CERTIFICATE_TYPE_2391',
                'business_license_copy' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'business_license_number' => '123456789012345678',
                'merchant_name' => '腾讯科技有限公司',
                'legal_person' => '张三',
                'company_address' => '深圳南山区科苑路',
                'business_time' => new \WeChatPay\OpenAPI\JsonStringable([
                    '2014-01-01',
                    '长期',
                ]),
            ],
            'finance_institution_info' => [
                'finance_type' => 'BANK_AGENT | PAYMENT_AGENT | INSURANCE | TRADE_AND_SETTLE',
                'finance_license_pics' => ['MediaId'],
            ],
            'id_holder_type' => 'LEGAL | SUPER',
            'id_doc_type' => 'IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_FOREIGN_RESIDENT | IDENTIFICATION_TYPE_HONGKONG_MACAO_RESIDENT | IDENTIFICATION_TYPE_TAIWAN_RESIDENT',
            'authorize_letter_copy' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
            'id_card_info' => [
                'id_card_copy' => 'xpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'id_card_national' => 'vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'id_card_name' => 'pVd1HJ6v/69bDnuC4EL5Kz4jBHLiCa8MRtelw/wDa4SzfeespQO/0kjiwfqdfg==',
                'id_card_number' => 'zV+BEmytMNQCqQ8juwEc4P4TG5xzchG/5IL9DBd+Z0zZXkw==4',
                'id_card_valid_time_begin' => '2019-06-06',
                'id_card_valid_time' => '2026-06-06',
            ],
            'id_doc_info' => [
                'id_doc_name' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4LC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'id_doc_number' => 'jTpGmxUX3FBWVQ5NJTZvlKX_go0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'id_doc_copy' => 'xi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'id_doc_copy_back' => 'xi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'doc_period_begin' => '2020-01-02',
                'doc_period_end' => '2020-01-02',
            ],
            'owner' => true,
            'ubo_info_list' => [[
                'ubo_id_doc_type' => 'IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_FOREIGN_RESIDENT | IDENTIFICATION_TYPE_HONGKONG_MACAO_RESIDENT | IDENTIFICATION_TYPE_TAIWAN_RESIDENT',
                'ubo_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'ubo_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'ubo_id_doc_name' => '',
                'ubo_id_doc_number' => '',
                'ubo_id_doc_address' => '',
                'ubo_id_doc_period_begin' => '2019-06-06',
                'ubo_id_doc_period_end' => '2026-06-06',
            ],],
            'account_info' => [
                'bank_account_type' => '75',
                'account_bank' => '工商银行',
                'account_name' => 'AOZdYGISxo4yw96uY1Pk7Rq79Jtt7+I8juwEc4P4TG5xzchG/5IL9DBd+Z0zZXkw==',
                'bank_address_code' => '110000',
                'bank_branch_id' => '402713354941',
                'bank_name' => '施秉县农村信用合作联社城关信用社',
                'account_number' => 'd+xT+MQCvrLHUVDWv/8MR/dB7TkXLVfSrUxMPZy6jWWYzpRrEEaYQE8ZRGYoeorwC+w==',
            ],
            'contact_info' => [
                'contact_type' => '65',
                'contact_name' => 'pVd1HJ6zyvPedzGaV+X3IdGdbDnuC4Eelw/wDa4SzfeespQO/0kjiwfqdfg==',
                'contact_id_doc_type' => 'IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_FOREIGN_RESIDENT | IDENTIFICATION_TYPE_HONGKONG_MACAO_RESIDENT | IDENTIFICATION_TYPE_TAIWAN_RESIDENT',
                'contact_id_card_number' => 'pVd1HJ6zmty7/mYNxLMpRSvMRtelw/wDa4SzfeespQO/0kjiwfqdfg==',
                'contact_id_doc_copy' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'business_authorization_letter' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'mobile_phone' => 'pVd1HJ6zyvPedzGaV+X3qtmrq9bb9tPROvwia4ibL+F6mfjbzQIzfb3HHLEjZ4YiNWWNeespQO/0kjiwfqdfg==',
                'contact_id_doc_period_begin' => '2019-06-06',
                'contact_id_doc_period_end' => '2026-06-06',
            ],
            'sales_scene_info' => [
                'store_name' => '爱烧烤',
                'store_url' => 'http://www.qq.com',
                'store_qr_code' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4cRz7z5NxpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'mini_program_sub_appid' => 'wxa123344545577',
            ],
            'settlement_info' => [
                'settlement_id' => '719',
                'qualification_type' => '零售批发/生活娱乐/其他',
            ],
            'merchant_shortname' => '腾讯',
            'qualifications' => ['MediaId'],
            'business_addition_pics' => ['MediaId'],
            'business_addition_desc' => ['MediaId'],
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): ResponseInterface;

    /**
     * 二级商户进件(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/ecommerce/applyments/
     */
    public function postAsync(array $options = [
        'json' => [
            'out_request_no' => 'APPLYMENT_00000000001',
            'organization_type' => '2401 | 2500 | 4 | 2',
            'finance_institution' => true,
            'business_license_info' => [
                'cert_type' => 'CERTIFICATE_TYPE_2388 | CERTIFICATE_TYPE_2389 | CERTIFICATE_TYPE_2390 | CERTIFICATE_TYPE_2391',
                'business_license_copy' => '47ZC6GC-vnrbEny__Ie_An5-tCpqxucuxi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'business_license_number' => '123456789012345678',
                'merchant_name' => '腾讯科技有限公司',
                'legal_person' => '张三',
                'company_address' => '深圳南山区科苑路',
                'business_time' => new \WeChatPay\OpenAPI\JsonStringable([
                    '2014-01-01',
                    '长期',
                ]),
            ],
            'finance_institution_info' => [
                'finance_type' => 'BANK_AGENT | PAYMENT_AGENT | INSURANCE | TRADE_AND_SETTLE',
                'finance_license_pics' => ['MediaId'],
            ],
            'id_holder_type' => 'LEGAL | SUPER',
            'id_doc_type' => 'IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_FOREIGN_RESIDENT | IDENTIFICATION_TYPE_HONGKONG_MACAO_RESIDENT | IDENTIFICATION_TYPE_TAIWAN_RESIDENT',
            'authorize_letter_copy' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
            'id_card_info' => [
                'id_card_copy' => 'xpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'id_card_national' => 'vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'id_card_name' => 'pVd1HJ6v/69bDnuC4EL5Kz4jBHLiCa8MRtelw/wDa4SzfeespQO/0kjiwfqdfg==',
                'id_card_number' => 'zV+BEmytMNQCqQ8juwEc4P4TG5xzchG/5IL9DBd+Z0zZXkw==4',
                'id_card_valid_time_begin' => '2019-06-06',
                'id_card_valid_time' => '2026-06-06',
            ],
            'id_doc_info' => [
                'id_doc_name' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4LC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'id_doc_number' => 'jTpGmxUX3FBWVQ5NJTZvlKX_go0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'id_doc_copy' => 'xi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'id_doc_copy_back' => 'xi-vByf3Gjm7KE53JXvGy9tqZm2XAUf-4KGprrKhpVBDIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'doc_period_begin' => '2020-01-02',
                'doc_period_end' => '2020-01-02',
            ],
            'owner' => true,
            'ubo_info_list' => [[
                'ubo_id_doc_type' => 'IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_FOREIGN_RESIDENT | IDENTIFICATION_TYPE_HONGKONG_MACAO_RESIDENT | IDENTIFICATION_TYPE_TAIWAN_RESIDENT',
                'ubo_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'ubo_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'ubo_id_doc_name' => '',
                'ubo_id_doc_number' => '',
                'ubo_id_doc_address' => '',
                'ubo_id_doc_period_begin' => '2019-06-06',
                'ubo_id_doc_period_end' => '2026-06-06',
            ],],
            'account_info' => [
                'bank_account_type' => '75',
                'account_bank' => '工商银行',
                'account_name' => 'AOZdYGISxo4yw96uY1Pk7Rq79Jtt7+I8juwEc4P4TG5xzchG/5IL9DBd+Z0zZXkw==',
                'bank_address_code' => '110000',
                'bank_branch_id' => '402713354941',
                'bank_name' => '施秉县农村信用合作联社城关信用社',
                'account_number' => 'd+xT+MQCvrLHUVDWv/8MR/dB7TkXLVfSrUxMPZy6jWWYzpRrEEaYQE8ZRGYoeorwC+w==',
            ],
            'contact_info' => [
                'contact_type' => '65',
                'contact_name' => 'pVd1HJ6zyvPedzGaV+X3IdGdbDnuC4Eelw/wDa4SzfeespQO/0kjiwfqdfg==',
                'contact_id_doc_type' => 'IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_FOREIGN_RESIDENT | IDENTIFICATION_TYPE_HONGKONG_MACAO_RESIDENT | IDENTIFICATION_TYPE_TAIWAN_RESIDENT',
                'contact_id_card_number' => 'pVd1HJ6zmty7/mYNxLMpRSvMRtelw/wDa4SzfeespQO/0kjiwfqdfg==',
                'contact_id_doc_copy' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'business_authorization_letter' => '47ZC6GC-vnrbEny_Ie_An5-tCpqxucuxi-vByf3Gjm7KEIUv0OF4wFNIO4kqg05InE4d2I6_H7I4',
                'mobile_phone' => 'pVd1HJ6zyvPedzGaV+X3qtmrq9bb9tPROvwia4ibL+F6mfjbzQIzfb3HHLEjZ4YiNWWNeespQO/0kjiwfqdfg==',
                'contact_id_doc_period_begin' => '2019-06-06',
                'contact_id_doc_period_end' => '2026-06-06',
            ],
            'sales_scene_info' => [
                'store_name' => '爱烧烤',
                'store_url' => 'http://www.qq.com',
                'store_qr_code' => 'jTpGmxUX3FBWVQ5NJTZvlKX_gdU4cRz7z5NxpnFuAxhBTEO_PvWkfSCJ3zVIn001D8daLC-ehEuo0BJqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'mini_program_sub_appid' => 'wxa123344545577',
            ],
            'settlement_info' => [
                'settlement_id' => '719',
                'qualification_type' => '零售批发/生活娱乐/其他',
            ],
            'merchant_shortname' => '腾讯',
            'qualifications' => ['MediaId'],
            'business_addition_pics' => ['MediaId'],
            'business_addition_desc' => ['MediaId'],
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): PromiseInterface;
}
