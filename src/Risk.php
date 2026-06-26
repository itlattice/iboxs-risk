<?php
/**
 * PHP - 懒猿风控系统接口SDK
 * @author  zqu zqu1016@qq.com
 */
namespace iboxs\risk;

use iboxs\risk\api\MacEvent;
use iboxs\risk\api\RegUser;
use iboxs\risk\api\UserEvent;

/**
 * @see \iboxs\risk\lib\Base
 * @package iboxs\risk
 */
class Risk
{
    /**
     * 用户信息注册
     * @param string $userID 用户ID
     * @return RegUser
     */
    public static function regUser(string $userID='0'):RegUser
    {
        return new RegUser($userID);
    }

    /**
     * 用户事件上报
     * @param string $userID 用户ID
     * @param string $event 事件类型
     * @param string $eventResult 事件结果
     * @param int $riskTime 风险时间
     * @param int $endTime 结束时间
     * @return UserEvent
     */
    public static function userEvent(string $userID, string $event, string $eventResult, int $riskTime=0, int $endTime=0):UserEvent
    {
        return new UserEvent($userID, $event, $eventResult, $riskTime, $endTime);
    }

    /**
     * 设备风险行为上报
     * @param string $event 事件类型
     * @param int $count 事件次数
     * @param int $riskTime 风险时间
     * @param int $endTime 结束时间
     * @return MacEvent
     */
    public static function macEvent(string $event, int $count=1, int $riskTime=0, int $endTime=0):MacEvent
    {
        return new MacEvent($event, $count, $riskTime, $endTime);
    }
}
