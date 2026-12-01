<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Marketing\Paygiftactivity;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface UniqueThresholdActivity
{
    /**
     * 创建全场满额送活动(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/marketing/paygiftactivity/unique-threshold-activity
     */
    public function post(array $options = [
        'json' => [
            'activity_base_info' => [
                'activity_name' => '良品铺子回馈活动',
                'activity_second_title' => '海飞丝的券',
                'merchant_logo_url' => 'https://tool.oschina.net/regex.jpg',
                'background_color' => 'Color010 | Color020 | Color030 | Color040',
                'begin_time' => '2015-05-20T13:29:35.120+08:00',
                'end_time' => '2015-05-20T13:29:35.120+08:00',
                'available_periods' => [
                    'available_time' => [[
                        'begin_time' => '2015-05-20T00:00:00.000+08:00',
                        'end_time' => '2015-05-20T23:59:59.000+08:00',
                    ],],
                    'available_day_time' => [[
                        'begin_day_time' => '110000',
                        'end_day_time' => '135959',
                    ],],
                ],
                'out_request_no' => '100002322019090134234sfdf',
                'delivery_purpose' => 'OFF_LINE_PAY | JUMP_MINI_APP',
                'mini_programs_appid' => 'wx23232232323',
                'mini_programs_path' => '/path/index/index',
            ],
            'advanced_setting' => [
                'payment_method_information' => [
                    'payment_method' => 'CFT',
                    'bank_abbreviation' => 'AHRCUB_CREDIT',
                ],
                'delivery_user_category' => 'DELIVERY_ALL_PERSON | DELIVERY_MEMBER_PERSON',
                'merchant_member_appid' => '34567890',
                'payment_mode' => [
                    'payment_scene_list' => ['APP_SCENE'],
                ],
                'goods_tags' => ['string'],
            ],
            'award_send_rule' => [
                'award_type' => 'BUSIFAVOR',
                'merchant_option' => 'IN_SEVICE_COUPON_MERCHANT | MANUAL_INPUT_MERCHANT',
                'transaction_amount_minimum' => 100,
                'send_content' => 'SINGLE_COUPON | GIFT_PACKAGE',
                'award_list' => [[
                    'stock_id' => '98065001',
                    'original_image_url' => 'https://tool.oschina.net/regex.jpg',
                    'thumbnail_url' => 'https://tool.oschina.net/regex.jpg',
                ],],
                'merchant_id_list' => ['string'],
            ],
        ],
    ]): ResponseInterface;

    /**
     * 创建全场满额送活动(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/marketing/paygiftactivity/unique-threshold-activity
     */
    public function postAsync(array $options = [
        'json' => [
            'activity_base_info' => [
                'activity_name' => '良品铺子回馈活动',
                'activity_second_title' => '海飞丝的券',
                'merchant_logo_url' => 'https://tool.oschina.net/regex.jpg',
                'background_color' => 'Color010 | Color020 | Color030 | Color040',
                'begin_time' => '2015-05-20T13:29:35.120+08:00',
                'end_time' => '2015-05-20T13:29:35.120+08:00',
                'available_periods' => [
                    'available_time' => [[
                        'begin_time' => '2015-05-20T00:00:00.000+08:00',
                        'end_time' => '2015-05-20T23:59:59.000+08:00',
                    ],],
                    'available_day_time' => [[
                        'begin_day_time' => '110000',
                        'end_day_time' => '135959',
                    ],],
                ],
                'out_request_no' => '100002322019090134234sfdf',
                'delivery_purpose' => 'OFF_LINE_PAY | JUMP_MINI_APP',
                'mini_programs_appid' => 'wx23232232323',
                'mini_programs_path' => '/path/index/index',
            ],
            'advanced_setting' => [
                'payment_method_information' => [
                    'payment_method' => 'CFT',
                    'bank_abbreviation' => 'AHRCUB_CREDIT',
                ],
                'delivery_user_category' => 'DELIVERY_ALL_PERSON | DELIVERY_MEMBER_PERSON',
                'merchant_member_appid' => '34567890',
                'payment_mode' => [
                    'payment_scene_list' => ['APP_SCENE'],
                ],
                'goods_tags' => ['string'],
            ],
            'award_send_rule' => [
                'award_type' => 'BUSIFAVOR',
                'merchant_option' => 'IN_SEVICE_COUPON_MERCHANT | MANUAL_INPUT_MERCHANT',
                'transaction_amount_minimum' => 100,
                'send_content' => 'SINGLE_COUPON | GIFT_PACKAGE',
                'award_list' => [[
                    'stock_id' => '98065001',
                    'original_image_url' => 'https://tool.oschina.net/regex.jpg',
                    'thumbnail_url' => 'https://tool.oschina.net/regex.jpg',
                ],],
                'merchant_id_list' => ['string'],
            ],
        ],
    ]): PromiseInterface;
}
