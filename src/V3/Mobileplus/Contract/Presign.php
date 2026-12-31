<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Mobileplus\Contract;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Presign
{
    /**
     * 预签约(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/presign
     */
    public function post(array $options = [
        'json' => [
            'appid' => 'wx8888888888888888',
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'sub_mchid' => '1900000109',
            'sub_appid' => 'wx8888888888888888',
            'sub_openid' => 'oUpF8uMuAJOM2pxb1Q',
            'plan_id' => '101164396123311331',
            'out_contract_code' => '20190806125346',
            'notify_url' => 'https://www.weixin.qq.com/wxpay/pay',
            'sign_scene' => 'UNKNOWN | MINIPROGRAM | APP',
            'plate' => [
                'plate_no' => '京A12345',
                'plate_color' => 'UNKNOWN | BLUE | YELLOW | BLACK',
                'car_type' => 'UNKNOWN | CAR | TRUCK',
            ],
        ],
    ]): ResponseInterface;

    /**
     * 预签约(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/presign
     */
    public function postAsync(array $options = [
        'json' => [
            'appid' => 'wx8888888888888888',
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'sub_mchid' => '1900000109',
            'sub_appid' => 'wx8888888888888888',
            'sub_openid' => 'oUpF8uMuAJOM2pxb1Q',
            'plan_id' => '101164396123311331',
            'out_contract_code' => '20190806125346',
            'notify_url' => 'https://www.weixin.qq.com/wxpay/pay',
            'sign_scene' => 'UNKNOWN | MINIPROGRAM | APP',
            'plate' => [
                'plate_no' => '京A12345',
                'plate_color' => 'UNKNOWN | BLUE | YELLOW | BLACK',
                'car_type' => 'UNKNOWN | CAR | TRUCK',
            ],
        ],
    ]): PromiseInterface;
}
