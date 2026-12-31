<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Mobileplus;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 * @property-read Orders\OutTradeNo $outTradeNo
 */
interface Orders
{
    /**
     * 创建代扣订单(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/orders
     */
    public function post(array $options = [
        'json' => [
            'appid' => 'wx8888888888888888',
            'openid' => 'oUpF8uMuAJO_M2pxb1Q9zNjWeS6o',
            'sub_appid' => 'wx8888888888888888',
            'sub_mchid' => '1900000109',
            'body' => '高速通行费',
            'detail' => 'example_detail',
            'attach' => 'example_attach',
            'out_trade_no' => '1217752501201407033233368018',
            'total_fee' => 100,
            'currency' => 'CNY',
            'goods_tag' => 'example_goods_tag',
            'notify_url' => 'https://example.com/pay/notify',
            'contract_no' => 'EE088059BBC9141264F8D14293AD6C4B',
            'scene_info' => [
                'mobile_plus_info' => [
                    'plate_number' => '粤B888888',
                    'plate_color' => 'UNKNOWN | BLUE | YELLOW | BLACK',
                    'start_time' => '2017-08-26T09:43:39+08:00',
                    'end_time' => '2017-08-26T10:43:39+08:00',
                    'channel_type' => 'UNKNOWN | MOBILE_PLUS',
                    'car_type' => 'UNKNOWN | CAR | TRUCK',
                    'entrance' => '沿江深圳-大铲湾',
                    'exit' => '广珠东线-珠海站',
                    'carrying_capacity' => 5,
                    'carrying_range' => '6-12',
                ],
            ],
            'client_ip' => '8.8.8.8',
            'device_id' => 'example_device_id',
            'outer_id' => 'example_outer_id',
            'version' => '1.0',
        ],
    ]): ResponseInterface;

    /**
     * 创建代扣订单(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/orders
     */
    public function postAsync(array $options = [
        'json' => [
            'appid' => 'wx8888888888888888',
            'openid' => 'oUpF8uMuAJO_M2pxb1Q9zNjWeS6o',
            'sub_appid' => 'wx8888888888888888',
            'sub_mchid' => '1900000109',
            'body' => '高速通行费',
            'detail' => 'example_detail',
            'attach' => 'example_attach',
            'out_trade_no' => '1217752501201407033233368018',
            'total_fee' => 100,
            'currency' => 'CNY',
            'goods_tag' => 'example_goods_tag',
            'notify_url' => 'https://example.com/pay/notify',
            'contract_no' => 'EE088059BBC9141264F8D14293AD6C4B',
            'scene_info' => [
                'mobile_plus_info' => [
                    'plate_number' => '粤B888888',
                    'plate_color' => 'UNKNOWN | BLUE | YELLOW | BLACK',
                    'start_time' => '2017-08-26T09:43:39+08:00',
                    'end_time' => '2017-08-26T10:43:39+08:00',
                    'channel_type' => 'UNKNOWN | MOBILE_PLUS',
                    'car_type' => 'UNKNOWN | CAR | TRUCK',
                    'entrance' => '沿江深圳-大铲湾',
                    'exit' => '广珠东线-珠海站',
                    'carrying_capacity' => 5,
                    'carrying_range' => '6-12',
                ],
            ],
            'client_ip' => '8.8.8.8',
            'device_id' => 'example_device_id',
            'outer_id' => 'example_outer_id',
            'version' => '1.0',
        ],
    ]): PromiseInterface;
}
