<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Smartguide;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 * @property-read Guides\_guide_id_ $_guide_id_
 */
interface Guides
{
    /**
     * 服务人员注册(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/smartguide/guides
     */
    public function post(array $options = [
        'json' => [
            'sub_mchid' => '1234567890',
            'corpid' => '1234567890',
            'store_id' => 1234,
            'userid' => 'robert',
            'name' => '',
            'mobile' => '',
            'qr_code' => 'https://open.work.weixin.qq.com/wwopen/userQRCode?vcode=xxx',
            'avatar' => 'http://wx.qlogo.cn/mmopen/ajNVdqHZLLA3WJ6DSZUfiakYe37PKnQhBIeOQBO4czqrnZDS79FH5Wm5m4X69TBicnHFlhiafvDwklOpZeXYQQ2icg/0',
            'group_qrcode' => 'https://work.weixin.qq.com/xxxxxxx',
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): ResponseInterface;

    /**
     * 服务人员注册(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/smartguide/guides
     */
    public function postAsync(array $options = [
        'json' => [
            'sub_mchid' => '1234567890',
            'corpid' => '1234567890',
            'store_id' => 1234,
            'userid' => 'robert',
            'name' => '',
            'mobile' => '',
            'qr_code' => 'https://open.work.weixin.qq.com/wwopen/userQRCode?vcode=xxx',
            'avatar' => 'http://wx.qlogo.cn/mmopen/ajNVdqHZLLA3WJ6DSZUfiakYe37PKnQhBIeOQBO4czqrnZDS79FH5Wm5m4X69TBicnHFlhiafvDwklOpZeXYQQ2icg/0',
            'group_qrcode' => 'https://work.weixin.qq.com/xxxxxxx',
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): PromiseInterface;

    /**
     * 服务人员查询(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/smartguide/guides#get
     */
    public function get(array $options = [
        'query' => [
            'sub_mchid' => '1234567890',
            'store_id' => 1234,
            'userid' => 'robert',
            'mobile' => '',
            'work_id' => 'robert',
            'limit' => 5,
            'offset' => 0,
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): ResponseInterface;

    /**
     * 服务人员查询(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/smartguide/guides#get
     */
    public function getAsync(array $options = [
        'query' => [
            'sub_mchid' => '1234567890',
            'store_id' => 1234,
            'userid' => 'robert',
            'mobile' => '',
            'work_id' => 'robert',
            'limit' => 5,
            'offset' => 0,
        ],
        'headers' => [
            'Wechatpay-Serial' => 'PUB_KEY_ID_0114232134912410000000000000',
        ],
    ]): PromiseInterface;
}
