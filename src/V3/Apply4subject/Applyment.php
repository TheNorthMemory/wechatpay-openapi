<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Apply4subject;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 * @property-read Applyment\_business_code_ $_business_code_
 * @property-read Applyment\_applyment_id_ $_applyment_id_
 * @property-read Applyment\Merchants $merchants
 */
interface Applyment
{
    /**
     * 提交商户开户意愿申请单(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/apply4subject/applyment
     */
    public function post(array $options = [
        'json' => [
            'channel_id' => '20001111',
            'business_code' => '1900013511_10000',
            'contact_info' => [
                'contact_type' => 'LEGAL | SUPER',
                'name' => '',
                'contact_id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                'id_card_number' => '',
                'contact_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_period_begin' => '2019-06-06',
                'contact_period_end' => '2026-06-06',
                'mobile' => '',
            ],
            'subject_info' => [
                'subject_type' => 'SUBJECT_TYPE_INDIVIDUAL | SUBJECT_TYPE_ENTERPRISE | SUBJECT_TYPE_OTHERS | SUBJECT_TYPE_MICRO',
                'is_finance_institution' => true,
                'certificate_info' => [
                    'cert_type' => 'CERTIFICATE_TYPE_2388 | CERTIFICATE_TYPE_2389 | CERTIFICATE_TYPE_2394 | CERTIFICATE_TYPE_2395',
                    'cert_number' => '111111111111',
                    'cert_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'merchant_name' => 'xx公益团体',
                    'legal_person' => '李四',
                    'company_address' => '广东省深圳市南山区xx路xx号',
                    'cert_valid_date' => new \WeChatPay\OpenAPI\JsonStringable([
                        '1970-01-01',
                        'forever',
                    ]),
                ],
                'company_prove_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                'assist_prove_info' => [
                    'micro_biz_type' => 'MICRO_TYPE_STORE',
                    'store_name' => '大郎烧饼',
                    'store_address_code' => '440305',
                    'store_address' => '广东省深圳市南山区xx大厦x层xxxx室',
                    'store_header_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'store_indoor_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                ],
                'finance_institution_info' => [
                    'finance_type' => 'BANK_AGENT | PAYMENT_AGENT | INSURANCE | TRADE_AND_SETTLE',
                    'finance_license_pics' => ['MediaId'],
                ],
                'business_licence_info' => [
                    'licence_number' => '914201123033363296',
                    'licence_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'merchant_name' => '李四网络有限公司',
                    'legal_person' => '李四',
                    'company_address' => '广东省深圳市南山区xx路xx号',
                    'licence_valid_date' => '[\"2017-10-28\",\"2037-10-28\"]',
                ],
                'special_operation_list' => [[
                    'category_id' => 100,
                    'operation_copy_list' => ['MediaId'],
                ],],
            ],
            'identification_info' => [
                'id_holder_type' => 'LEGAL | SUPER',
                'identification_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                'authorize_letter_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                'identification_name' => '',
                'identification_number' => '',
                'identification_valid_date' => new \WeChatPay\OpenAPI\JsonStringable([
                    '1970-01-01',
                    'forever',
                ]),
                'identification_address' => '',
                'identification_front_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                'identification_back_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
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
            'addition_info' => [
                'confirm_mchid_list' => ['string'],
                'business_addition_pics' => ['string'],
                'business_addition_msg' => 'example_business_addition_msg',
            ],
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): ResponseInterface;

    /**
     * 提交商户开户意愿申请单(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/apply4subject/applyment
     */
    public function postAsync(array $options = [
        'json' => [
            'channel_id' => '20001111',
            'business_code' => '1900013511_10000',
            'contact_info' => [
                'contact_type' => 'LEGAL | SUPER',
                'name' => '',
                'contact_id_doc_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                'id_card_number' => '',
                'contact_id_doc_copy' => 'jTpGmxUXqRTvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_id_doc_copy_back' => 'jTpGmxUX3FBWVQ5NJTZvvDujqhThn4ReFxikqJ5YW6zFQ',
                'contact_period_begin' => '2019-06-06',
                'contact_period_end' => '2026-06-06',
                'mobile' => '',
            ],
            'subject_info' => [
                'subject_type' => 'SUBJECT_TYPE_INDIVIDUAL | SUBJECT_TYPE_ENTERPRISE | SUBJECT_TYPE_OTHERS | SUBJECT_TYPE_MICRO',
                'is_finance_institution' => true,
                'certificate_info' => [
                    'cert_type' => 'CERTIFICATE_TYPE_2388 | CERTIFICATE_TYPE_2389 | CERTIFICATE_TYPE_2394 | CERTIFICATE_TYPE_2395',
                    'cert_number' => '111111111111',
                    'cert_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'merchant_name' => 'xx公益团体',
                    'legal_person' => '李四',
                    'company_address' => '广东省深圳市南山区xx路xx号',
                    'cert_valid_date' => new \WeChatPay\OpenAPI\JsonStringable([
                        '1970-01-01',
                        'forever',
                    ]),
                ],
                'company_prove_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                'assist_prove_info' => [
                    'micro_biz_type' => 'MICRO_TYPE_STORE',
                    'store_name' => '大郎烧饼',
                    'store_address_code' => '440305',
                    'store_address' => '广东省深圳市南山区xx大厦x层xxxx室',
                    'store_header_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'store_indoor_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                ],
                'finance_institution_info' => [
                    'finance_type' => 'BANK_AGENT | PAYMENT_AGENT | INSURANCE | TRADE_AND_SETTLE',
                    'finance_license_pics' => ['MediaId'],
                ],
                'business_licence_info' => [
                    'licence_number' => '914201123033363296',
                    'licence_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                    'merchant_name' => '李四网络有限公司',
                    'legal_person' => '李四',
                    'company_address' => '广东省深圳市南山区xx路xx号',
                    'licence_valid_date' => '[\"2017-10-28\",\"2037-10-28\"]',
                ],
                'special_operation_list' => [[
                    'category_id' => 100,
                    'operation_copy_list' => ['MediaId'],
                ],],
            ],
            'identification_info' => [
                'id_holder_type' => 'LEGAL | SUPER',
                'identification_type' => 'IDENTIFICATION_TYPE_IDCARD | IDENTIFICATION_TYPE_OVERSEA_PASSPORT | IDENTIFICATION_TYPE_HONGKONG_PASSPORT | IDENTIFICATION_TYPE_MACAO_PASSPORT',
                'authorize_letter_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                'identification_name' => '',
                'identification_number' => '',
                'identification_valid_date' => new \WeChatPay\OpenAPI\JsonStringable([
                    '1970-01-01',
                    'forever',
                ]),
                'identification_address' => '',
                'identification_front_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
                'identification_back_copy' => '0P3ng6KTIW4-Q_l2FjKLZuhHjBWoMAjmVtCz7ScmhEIThCaV-4BBgVwtNkCHO_XXqK5dE5YdOmFJBZR9FwczhJehHhAZN6BKXQPcs-VvdSo',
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
            'addition_info' => [
                'confirm_mchid_list' => ['string'],
                'business_addition_pics' => ['string'],
                'business_addition_msg' => 'example_business_addition_msg',
            ],
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): PromiseInterface;

    /**
     * 查询商户开户意愿申请单审核结果(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/apply4subject/applyment#get
     */
    public function get(array $options = [
        'query' => [
            'applyment_id' => '20000011111',
            'business_code' => '1900013511_10000',
        ],
    ]): ResponseInterface;

    /**
     * 查询商户开户意愿申请单审核结果(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/apply4subject/applyment#get
     */
    public function getAsync(array $options = [
        'query' => [
            'applyment_id' => '20000011111',
            'business_code' => '1900013511_10000',
        ],
    ]): PromiseInterface;
}
