<?php
namespace iboxs\risk\data;

/**
 * 设备信息
 */
class MacInfo{
    /**
     * @var string 设备指纹
     */
    const DEVICE_FINGERPRINT = 'device_fingerprint';
    
    /**
     * @var string 设备标识
     */
    const DEVICE_ID = 'device_id';
    
    /**
     * @var string IMEI（国际移动设备识别码）
     */
    const IMEI = 'imei';
    
    /**
     * @var string 网卡序列号
     */
    const MAC_ADDRESS = 'mac_address';
    
    /**
     * @var string 机器码
     */
    const MACHINE_CODE = 'machine_code';
    
    /**
     * @var string IP地址
     */
    const IP_ADDRESS = 'ip_address';
    
    /**
     * @var string 浏览器名称及版本
     */
    const BROWSER_NAME_VERSION = 'browser_name_version';
    
    /**
     * @var string 浏览器用户代理（User-Agent）
     */
    const USER_AGENT = 'user_agent';
    
    /**
     * @var string 浏览器语言
     */
    const BROWSER_LANGUAGE = 'browser_language';
    
    /**
     * @var string 浏览器时区
     */
    const BROWSER_TIMEZONE = 'browser_timezone';
    
    /**
     * @var string 浏览器屏幕分辨率
     */
    const SCREEN_RESOLUTION = 'screen_resolution';
    
    /**
     * @var string 浏览器是否启用Cookie
     */
    const COOKIE_ENABLED = 'cookie_enabled';
    
    /**
     * @var string 浏览器是否启用JavaScript
     */
    const JAVASCRIPT_ENABLED = 'javascript_enabled';
    
    /**
     * @var string 操作系统名称及版本
     */
    const OS_NAME_VERSION = 'os_name_version';
    
    /**
     * @var string 设备型号
     */
    const DEVICE_MODEL = 'device_model';
    
    /**
     * @var string 设备品牌
     */
    const DEVICE_BRAND = 'device_brand';
    
    /**
     * @var string 设备类型
     */
    const DEVICE_TYPE = 'device_type';
    
    /**
     * @var string 屏幕尺寸（英寸）
     */
    const SCREEN_SIZE = 'screen_size';
    
    /**
     * @var string 设备是否启用GPS
     */
    const GPS_ENABLED = 'gps_enabled';
    
    /**
     * @var string 设备是否Root/越狱
     */
    const IS_ROOTED_JAILBROKEN = 'is_rooted_jailbroken';
    
    /**
     * @var string 设备总内存（GB）
     */
    const DEVICE_MEMORY = 'device_memory';
    
    /**
     * @var string 设备总存储（GB）
     */
    const DEVICE_STORAGE = 'device_storage';
}