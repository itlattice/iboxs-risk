<?php
namespace iboxs\risk\data;

/**
 * 用户信息
 */
class UserInfo{

    // 字段名常量定义
    /** @var string 姓名 */
    const FULL_NAME = 'full_name';
    /** @var string 中国大陆身份证号 */
    const ID_NUMBER = 'id_number';
    /** @var string 护照编号 */
    const PASSPORT_NUMBER = 'passport_number';
    /** @var string 婚姻情况 */
    const MARITAL_STATUS = 'marital_status';
    /** @var string 性别 */
    const GENDER = 'gender';
    /** @var string 学历 */
    const EDUCATION = 'education';
    /** @var string 工作单位 */
    const COMPANY = 'company';
    /** @var string 手机号 */
    const PHONE = 'phone';
    /** @var string QQ */
    const QQ = 'qq';
    /** @var string 微信号 */
    const WECHAT = 'wechat';
    /** @var string 微博 */
    const WEIBO = 'weibo';
    /** @var string 淘宝 */
    const TAOBAO = 'taobao';
    /** @var string 邮箱 */
    const EMAIL = 'email';
    /** @var string 用户名 */
    const USERNAME = 'username';
    /** @var string 昵称 */
    const NICKNAME = 'nickname';
    /** @var string 所在学校 */
    const SCHOOL = 'school';
    /** @var string 收货地址 */
    const SHIPPING_ADDRESS = 'shipping_address';
    /** @var string 其他证件号 */
    const OTHER_ID_NUMBER = 'other_id_number';
    /** @var string 银行卡号 */
    const BANK_CARD = 'bank_card';
    /** @var string 出生日期 */
    const BIRTH_DATE = 'birth_date';
    /** @var string 户籍地址 */
    const REGISTERED_ADDRESS = 'registered_address';
    /** @var string 现居住地址 */
    const RESIDENCE_ADDRESS = 'residence_address';
    /** @var string 居住年限 */
    const RESIDENCE_YEARS = 'residence_years';
    /** @var string 行业类别 */
    const INDUSTRY = 'industry';
    /** @var string 其他平台账号 */
    const OTHER_PLATFORM_ACCOUNTS = 'other_platform_accounts';

    /**
     * 婚姻情况枚举
     */
    public static $maritalStatus = [
        'single' => '未婚',
        'married' => '已婚',
        'divorced' => '离异',
        'widowed' => '丧偶'
    ];

    /**
     * 性别枚举
     */
    public static $gender = [
        'male' => '男',
        'female' => '女',
        'other' => '其他'
    ];

    /**
     * 学历枚举
     */
    public static $education = [
        'no_education' => '无学历/文盲',
        'preschool' => '学前教育/幼儿园',
        'primary' => '小学',
        'middle_school' => '初中',
        'high_school' => '高中',
        'secondary_vocational' => '中专/中职',
        'associate' => '大专/高职',
        'bachelor' => '本科',
        'master' => '硕士',
        'phd' => '博士',
        'postdoctoral' => '博士后',
        'other' => '其他'
    ];

    /**
     * 行业类别枚举
     */
    public static $industry = [
        'it' => '信息技术',
        'finance' => '金融',
        'education' => '教育',
        'medical' => '医疗',
        'manufacturing' => '制造业',
        'retail' => '零售',
        'real_estate' => '房地产',
        'government' => '政府/事业单位',
        'other' => '其他'
    ];

    /**
     * 关系枚举
     */
    public static $relationship = [
        'family' => '家人',
        'relative' => '亲戚',
        'friend' => '朋友',
        'roommate' => '室友',
        'partner' => '情侣',
        'colleague' => '同事',
        'comrade_in_arms' => '战友',
        'spouse' => '夫妻',
        'business' => '业务往来',
        'classmate' => '同学',
        'business_partner' => '合作伙伴',
        'teacher_student' => '师生',
        'neighbor' => '邻居',
        'other' => '其他'
    ];

    /**
     * 获取枚举值的文本说明
     * @param string $field 字段名
     * @param string $value 枚举值
     * @return string|null 返回对应的中文说明，如果不存在则返回null
     */
    public static function getEnumText($field, $value)
    {
        $map = [
            self::MARITAL_STATUS => self::$maritalStatus,
            self::GENDER => self::$gender,
            self::EDUCATION => self::$education,
            self::INDUSTRY => self::$industry
        ];

        if (isset($map[$field]) && isset($map[$field][$value])) {
            return $map[$field][$value];
        }

        return null;
    }

    /**
     * 获取所有枚举字段的映射关系
     * @return array
     */
    public static function getAllEnumMaps()
    {
        return [
            self::MARITAL_STATUS => self::$maritalStatus,
            self::GENDER => self::$gender,
            self::EDUCATION => self::$education,
            self::INDUSTRY => self::$industry
        ];
    }

    /**
     * 检查指定字段的枚举值是否有效
     * @param string $field 字段名
     * @param string $value 枚举值
     * @return bool
     */
    public static function isValidEnumValue($field, $value)
    {
        $maps = self::getAllEnumMaps();
        if (isset($maps[$field])) {
            return isset($maps[$field][$value]);
        }
        return false;
    }
}