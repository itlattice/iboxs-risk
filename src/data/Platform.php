<?php
namespace iboxs\risk\data;

class Platform
{
    /**
     * @var string 腾讯风控
     */
    const Tencent = 'tencent';
    /**
     * @var string 网易风控
     */
    const WANGYI = 'wangyi';
    /**
     * @var string 阿里巴巴风控
     */
    const Alibaba = 'alibaba';
    /**
     * @var string 其他风控
     */
    const Other = 'other';

    /**
     * 风险标识
     */
    public static $riskMethod=[
        'P0'=>'超高风险',
        'P1'=>'高风险',
        'P2'=>'中风险',
        'P3'=>'低风险',
        'P100'=>'无风险',
    ];
}