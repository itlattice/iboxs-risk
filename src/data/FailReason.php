<?php
namespace iboxs\risk\data;

class FailReason{
    // ==================== 认证类 ====================
    /** @var string 密码错误 */
    const PWD_ERR = 'PWD_ERR';
    /** @var string 验证码错误 */
    const CAPTCHA_ERR = 'CAPTCHA_ERR';
    /** @var string 账号不存在 */
    const ACCT_NOT_EXIST = 'ACCT_NOT_EXIST';
    /** @var string 账号被锁定 */
    const ACCT_LOCKED = 'ACCT_LOCKED';
    /** @var string 账号被禁用 */
    const ACCT_DISABLED = 'ACCT_DISABLED';
    /** @var string 多因素认证失败 */
    const MFA_FAILED = 'MFA_FAILED';
    /** @var string Token过期 */
    const TOKEN_EXPIRED = 'TOKEN_EXPIRED';
    /** @var string Token无效 */
    const TOKEN_INVALID = 'TOKEN_INVALID';
    /** @var string 会话已过期 */
    const SESSION_EXPIRED = 'SESSION_EXPIRED';

    // ==================== 交易类 ====================
    /** @var string 余额不足 */
    const BALANCE_INSUFFICIENT = 'BALANCE_INSUFFICIENT';
    /** @var string 银行卡被拒绝 */
    const CARD_DECLINED = 'CARD_DECLINED';
    /** @var string 银行卡过期 */
    const CARD_EXPIRED = 'CARD_EXPIRED';
    /** @var string 额度超限 */
    const LIMIT_EXCEEDED = 'LIMIT_EXCEEDED';
    /** @var string 风控拦截 */
    const RISK_BLOCKED = 'RISK_BLOCKED';
    /** @var string 支付通道拒绝 */
    const CHANNEL_DECLINED = 'CHANNEL_DECLINED';
    /** @var string 金额无效 */
    const AMOUNT_INVALID = 'AMOUNT_INVALID';
    /** @var string 支付通道超时 */
    const CHANNEL_TIMEOUT = 'CHANNEL_TIMEOUT';
    /** @var string 支付通道不可用 */
    const CHANNEL_UNAVAILABLE = 'CHANNEL_UNAVAILABLE';
    /** @var string 单日额度超限 */
    const DAILY_LIMIT_EXCEEDED = 'DAILY_LIMIT_EXCEEDED';
    /** @var string 单月额度超限 */
    const MONTHLY_LIMIT_EXCEEDED = 'MONTHLY_LIMIT_EXCEEDED';
    /** @var string 单笔额度超限 */
    const SINGLE_LIMIT_EXCEEDED = 'SINGLE_LIMIT_EXCEEDED';

    // ==================== 业务类 ====================
    /** @var string 库存不足 */
    const STOCK_INSUFFICIENT = 'STOCK_INSUFFICIENT';
    /** @var string 已领取过 */
    const ALREADY_RECEIVED = 'ALREADY_RECEIVED';
    /** @var string 活动未开始 */
    const ACTIVITY_NOT_STARTED = 'ACTIVITY_NOT_STARTED';
    /** @var string 活动已结束 */
    const ACTIVITY_ENDED = 'ACTIVITY_ENDED';
    /** @var string 不满足参与条件 */
    const CONDITION_NOT_MET = 'CONDITION_NOT_MET';
    /** @var string 操作频率超限 */
    const FREQUENCY_LIMIT = 'FREQUENCY_LIMIT';
    /** @var string 库存扣减失败 */
    const STOCK_DEDUCTION_FAILED = 'STOCK_DEDUCTION_FAILED';
    /** @var string 商品不存在 */
    const SKU_NOT_EXIST = 'SKU_NOT_EXIST';
    /** @var string 商品已下架 */
    const SKU_OFF_SHELF = 'SKU_OFF_SHELF';

    // ==================== 权限类 ====================
    /** @var string 权限不足 */
    const PERMISSION_DENIED = 'PERMISSION_DENIED';
    /** @var string 角色限制 */
    const ROLE_LIMITED = 'ROLE_LIMITED';
    /** @var string IP被限制 */
    const IP_BLOCKED = 'IP_BLOCKED';
    /** @var string 设备被限制 */
    const DEVICE_BLOCKED = 'DEVICE_BLOCKED';

    // ==================== 账户认证类 ====================
    /** @var string 手机号已被注册 */
    const PHONE_ALREADY_EXISTS = 'PHONE_ALREADY_EXISTS';
    /** @var string 邮箱已被注册 */
    const EMAIL_ALREADY_EXISTS = 'EMAIL_ALREADY_EXISTS';
    /** @var string 用户名已被占用 */
    const USERNAME_ALREADY_EXISTS = 'USERNAME_ALREADY_EXISTS';
    /** @var string 验证码已过期 */
    const CAPTCHA_EXPIRED = 'CAPTCHA_EXPIRED';
    /** @var string 邀请码无效 */
    const INVITE_CODE_INVALID = 'INVITE_CODE_INVALID';
    /** @var string 身份证号格式错误 */
    const ID_CARD_FORMAT_ERROR = 'ID_CARD_FORMAT_ERROR';
    /** @var string 密码强度不足 */
    const PASSWORD_WEAK = 'PASSWORD_WEAK';
    /** @var string 手机号格式错误 */
    const PHONE_FORMAT_ERROR = 'PHONE_FORMAT_ERROR';
    /** @var string 邮箱格式错误 */
    const EMAIL_FORMAT_ERROR = 'EMAIL_FORMAT_ERROR';
    /** @var string 姓名与身份证不匹配 */
    const REAL_NAME_MISMATCH = 'REAL_NAME_MISMATCH';
    /** @var string 系统异常 */
    const SYSTEM_ERROR = 'SYSTEM_ERROR';
    /** @var string 三方授权失败 */
    const THIRD_AUTH_FAILED = 'THIRD_AUTH_FAILED';
    /** @var string 年龄不符合要求 */
    const AGE_RESTRICTION = 'AGE_RESTRICTION';
    /** @var string 地区限制 */
    const REGION_RESTRICTION = 'REGION_RESTRICTION';
    /** @var string 账号已过期 */
    const ACCOUNT_EXPIRED = 'ACCOUNT_EXPIRED';
    /** @var string 需要二次验证 */
    const TWO_FA_REQUIRED = 'TWO_FA_REQUIRED';
    /** @var string 二次验证失败 */
    const TWO_FA_FAILED = 'TWO_FA_FAILED';
    /** @var string 登录频率超限 */
    const LOGIN_FREQUENCY_LIMIT = 'LOGIN_FREQUENCY_LIMIT';
    /** @var string 地理位置异常 */
    const GEO_LOCATION_ANOMALY = 'GEO_LOCATION_ANOMALY';
    /** @var string 设备变更需验证 */
    const DEVICE_CHANGED = 'DEVICE_CHANGED';
    /** @var string 三方Token无效 */
    const THIRD_TOKEN_INVALID = 'THIRD_TOKEN_INVALID';
    /** @var string 单点登录失败 */
    const SSO_FAILED = 'SSO_FAILED';
    /** @var string 旧密码错误 */
    const OLD_PASSWORD_ERROR = 'OLD_PASSWORD_ERROR';
    /** @var string 新密码不能与旧密码相同 */
    const NEW_PASSWORD_SAME_AS_OLD = 'NEW_PASSWORD_SAME_AS_OLD';
    /** @var string 不支持的验证方式 */
    const VERIFY_WAY_NOT_SUPPORTED = 'VERIFY_WAY_NOT_SUPPORTED';
    /** @var string 手机号未绑定 */
    const PHONE_NOT_BIND = 'PHONE_NOT_BIND';
    /** @var string 邮箱未绑定 */
    const EMAIL_NOT_BIND = 'EMAIL_NOT_BIND';
    /** @var string 重置Token无效 */
    const RESET_TOKEN_INVALID = 'RESET_TOKEN_INVALID';
    /** @var string 重置Token已过期 */
    const RESET_TOKEN_EXPIRED = 'RESET_TOKEN_EXPIRED';
    /** @var string 原绑定未验证 */
    const OLD_BIND_NOT_VERIFIED = 'OLD_BIND_NOT_VERIFIED';
    /** @var string 绑定操作频率超限 */
    const BIND_FREQUENCY_LIMIT = 'BIND_FREQUENCY_LIMIT';
    /** @var string 身份证已过期 */
    const ID_CARD_EXPIRED = 'ID_CARD_EXPIRED';
    /** @var string 身份证被冻结 */
    const ID_CARD_FROZEN = 'ID_CARD_FROZEN';
    /** @var string 身份证已被其他账号实名 */
    const ID_CARD_ALREADY_USED = 'ID_CARD_ALREADY_USED';
    /** @var string 人脸识别失败 */
    const FACE_RECOGNITION_FAILED = 'FACE_RECOGNITION_FAILED';
    /** @var string 人脸识别超时 */
    const FACE_RECOGNITION_TIMEOUT = 'FACE_RECOGNITION_TIMEOUT';
    /** @var string 认证通道不可用 */
    const VERIFY_CHANNEL_UNAVAILABLE = 'VERIFY_CHANNEL_UNAVAILABLE';
    /** @var string 认证通道超时 */
    const VERIFY_CHANNEL_TIMEOUT = 'VERIFY_CHANNEL_TIMEOUT';
    /** @var string 认证通道拒绝 */
    const VERIFY_CHANNEL_REJECTED = 'VERIFY_CHANNEL_REJECTED';
    /** @var string 国籍限制 */
    const NATIONALITY_RESTRICTION = 'NATIONALITY_RESTRICTION';
    /** @var string 认证频率超限 */
    const VERIFY_FREQUENCY_LIMIT = 'VERIFY_FREQUENCY_LIMIT';
    /** @var string 三方平台错误 */
    const THIRD_PLATFORM_ERROR = 'THIRD_PLATFORM_ERROR';
    /** @var string 获取三方用户信息失败 */
    const THIRD_USER_INFO_FAILED = 'THIRD_USER_INFO_FAILED';
    /** @var string 用户取消授权 */
    const THIRD_AUTH_CANCELED = 'THIRD_AUTH_CANCELED';
    /** @var string 三方账号未绑定 */
    const THIRD_ACCOUNT_NOT_EXIST = 'THIRD_ACCOUNT_NOT_EXIST';
    /** @var string 绑定的账号不匹配 */
    const BIND_ACCOUNT_MISMATCH = 'BIND_ACCOUNT_MISMATCH';
    /** @var string 不支持的平台 */
    const PLATFORM_NOT_SUPPORTED = 'PLATFORM_NOT_SUPPORTED';
    /** @var string 账号已冻结 */
    const ACCOUNT_FROZEN = 'ACCOUNT_FROZEN';
    /** @var string 账号未冻结 */
    const ACCOUNT_NOT_FROZEN = 'ACCOUNT_NOT_FROZEN';
    /** @var string 冻结原因无效 */
    const FREEZE_REASON_INVALID = 'FREEZE_REASON_INVALID';
    /** @var string 操作人无权限 */
    const OPERATOR_NO_PERMISSION = 'OPERATOR_NO_PERMISSION';
    /** @var string 冻结时长无效 */
    const FROZEN_DURATION_INVALID = 'FROZEN_DURATION_INVALID';
    /** @var string 账号有余额无法注销 */
    const ACCOUNT_HAS_BALANCE = 'ACCOUNT_HAS_BALANCE';
    /** @var string 账号有欠款无法注销 */
    const ACCOUNT_HAS_DEBT = 'ACCOUNT_HAS_DEBT';
    /** @var string 账号有进行中订单无法注销 */
    const ACCOUNT_HAS_ORDER = 'ACCOUNT_HAS_ORDER';
    /** @var string 账号有订阅服务无法注销 */
    const ACCOUNT_HAS_SUBSCRIPTION = 'ACCOUNT_HAS_SUBSCRIPTION';
    /** @var string 未达到冷静期要求 */
    const COOLING_PERIOD_NOT_MET = 'COOLING_PERIOD_NOT_MET';
    /** @var string 设备ID无效 */
    const DEVICE_ID_INVALID = 'DEVICE_ID_INVALID';
    /** @var string 设备已信任 */
    const DEVICE_ALREADY_TRUSTED = 'DEVICE_ALREADY_TRUSTED';
    /** @var string 信任设备数量超限 */
    const DEVICE_TRUST_LIMIT_EXCEEDED = 'DEVICE_TRUST_LIMIT_EXCEEDED';
    /** @var string 设备指纹不匹配 */
    const DEVICE_FINGERPRINT_MISMATCH = 'DEVICE_FINGERPRINT_MISMATCH';
    /** @var string TOTP验证码错误 */
    const TOTP_CODE_ERROR = 'TOTP_CODE_ERROR';
    /** @var string TOTP验证码已过期 */
    const TOTP_CODE_EXPIRED = 'TOTP_CODE_EXPIRED';
    /** @var string TOTP密钥无效 */
    const TOTP_SECRET_INVALID = 'TOTP_SECRET_INVALID';
    /** @var string 短信验证码错误 */
    const SMS_CODE_ERROR = 'SMS_CODE_ERROR';
    /** @var string 短信验证码已过期 */
    const SMS_CODE_EXPIRED = 'SMS_CODE_EXPIRED';
    /** @var string 邮箱验证码错误 */
    const EMAIL_CODE_ERROR = 'EMAIL_CODE_ERROR';
    /** @var string 邮箱验证码已过期 */
    const EMAIL_CODE_EXPIRED = 'EMAIL_CODE_EXPIRED';
    /** @var string 生物识别失败 */
    const BIOMETRIC_FAILED = 'BIOMETRIC_FAILED';
    /** @var string 设备不支持生物识别 */
    const BIOMETRIC_NOT_SUPPORTED = 'BIOMETRIC_NOT_SUPPORTED';
    /** @var string 生物识别超时 */
    const BIOMETRIC_TIMEOUT = 'BIOMETRIC_TIMEOUT';
    /** @var string 不支持的MFA方式 */
    const MFA_TYPE_NOT_SUPPORTED = 'MFA_TYPE_NOT_SUPPORTED';
    /** @var string MFA未开启 */
    const MFA_NOT_ENABLED = 'MFA_NOT_ENABLED';

    // ==================== 交易支付类 ====================
    /** @var string 银行卡限额超限 */
    const CARD_LIMIT_EXCEEDED = 'CARD_LIMIT_EXCEEDED';
    /** @var string 不支持的银行卡类型 */
    const CARD_NOT_SUPPORTED = 'CARD_NOT_SUPPORTED';
    /** @var string 银行卡被冻结 */
    const CARD_FROZEN = 'CARD_FROZEN';
    /** @var string 支付密码错误 */
    const PAY_PASSWORD_ERROR = 'PAY_PASSWORD_ERROR';
    /** @var string 支付密码锁定 */
    const PAY_PASSWORD_LOCKED = 'PAY_PASSWORD_LOCKED';
    /** @var string 订单不存在 */
    const ORDER_NOT_EXIST = 'ORDER_NOT_EXIST';
    /** @var string 订单已支付 */
    const ORDER_ALREADY_PAID = 'ORDER_ALREADY_PAID';
    /** @var string 订单已取消 */
    const ORDER_ALREADY_CANCELED = 'ORDER_ALREADY_CANCELED';
    /** @var string 订单已过期 */
    const ORDER_EXPIRED = 'ORDER_EXPIRED';
    /** @var string 商户被限制 */
    const MERCHANT_BLOCKED = 'MERCHANT_BLOCKED';
    /** @var string 商户额度超限 */
    const MERCHANT_LIMIT_EXCEEDED = 'MERCHANT_LIMIT_EXCEEDED';
    /** @var string 不支持的币种 */
    const CURRENCY_NOT_SUPPORTED = 'CURRENCY_NOT_SUPPORTED';
    /** @var string 设备不受信任 */
    const DEVICE_NOT_TRUSTED = 'DEVICE_NOT_TRUSTED';
    /** @var string 第三方风控拦截 */
    const THIRD_PARTY_RISK = 'THIRD_PARTY_RISK';
    /** @var string 超过单人限购数量 */
    const LIMIT_PER_USER_EXCEEDED = 'LIMIT_PER_USER_EXCEEDED';
    /** @var string 超过单笔订单限购数量 */
    const LIMIT_PER_ORDER_EXCEEDED = 'LIMIT_PER_ORDER_EXCEEDED';
    /** @var string 活动库存已抢完 */
    const ACTIVITY_STOCK_EMPTY = 'ACTIVITY_STOCK_EMPTY';
    /** @var string 用户不符合参与条件 */
    const USER_NOT_ELIGIBLE = 'USER_NOT_ELIGIBLE';
    /** @var string 用户已参与该活动 */
    const USER_ALREADY_PARTICIPATED = 'USER_ALREADY_PARTICIPATED';
    /** @var string 用户等级不满足 */
    const USER_LEVEL_NOT_MET = 'USER_LEVEL_NOT_MET';
    /** @var string 地区不支持配送 */
    const REGION_NOT_SUPPORTED = 'REGION_NOT_SUPPORTED';
    /** @var string 收货地址无效 */
    const ADDRESS_INVALID = 'ADDRESS_INVALID';
    /** @var string 预授权余额不足 */
    const BALANCE_INSUFFICIENT_FOR_PRE_ORDER = 'BALANCE_INSUFFICIENT_FOR_PRE_ORDER';
    /** @var string 商户不可用 */
    const MERCHANT_NOT_AVAILABLE = 'MERCHANT_NOT_AVAILABLE';
    /** @var string 订单状态无效 */
    const ORDER_STATUS_INVALID = 'ORDER_STATUS_INVALID';
    /** @var string 退款窗口已过 */
    const REFUND_WINDOW_EXPIRED = 'REFUND_WINDOW_EXPIRED';
    /** @var string 退款金额无效 */
    const REFUND_AMOUNT_INVALID = 'REFUND_AMOUNT_INVALID';
    /** @var string 退款金额超过实付 */
    const REFUND_AMOUNT_EXCEED_PAID = 'REFUND_AMOUNT_EXCEED_PAID';
    /** @var string 退款已处理 */
    const REFUND_ALREADY_PROCESSED = 'REFUND_ALREADY_PROCESSED';
    /** @var string 支付通道不支持退款 */
    const PAYMENT_CHANNEL_NOT_SUPPORT_REFUND = 'PAYMENT_CHANNEL_NOT_SUPPORT_REFUND';
    /** @var string 退款频率超限 */
    const REFUND_FREQUENCY_LIMIT = 'REFUND_FREQUENCY_LIMIT';
    /** @var string 退款风控拦截 */
    const REFUND_RISK_BLOCKED = 'REFUND_RISK_BLOCKED';
    /** @var string 原始支付记录不存在 */
    const ORIGINAL_PAYMENT_NOT_FOUND = 'ORIGINAL_PAYMENT_NOT_FOUND';
    /** @var string 原始支付失败无法退款 */
    const ORIGINAL_PAYMENT_FAILED = 'ORIGINAL_PAYMENT_FAILED';
    /** @var string 不支持部分退款 */
    const PARTIAL_REFUND_NOT_SUPPORTED = 'PARTIAL_REFUND_NOT_SUPPORTED';
    /** @var string 商户余额不足 */
    const MERCHANT_BALANCE_INSUFFICIENT = 'MERCHANT_BALANCE_INSUFFICIENT';
    /** @var string 银行退款失败 */
    const BANK_REFUND_FAILED = 'BANK_REFUND_FAILED';
    /** @var string 用户不存在 */
    const TARGET_USER_NOT_EXIST = 'TARGET_USER_NOT_EXIST';
    /** @var string 收款账户被冻结 */
    const TARGET_ACCOUNT_FROZEN = 'TARGET_ACCOUNT_FROZEN';
    /** @var string 收款账户额度限制 */
    const TARGET_ACCOUNT_LIMIT = 'TARGET_ACCOUNT_LIMIT';
    /** @var string 转账金额无效 */
    const TRANSFER_AMOUNT_INVALID = 'TRANSFER_AMOUNT_INVALID';
    /** @var string 转账密码错误 */
    const TRANSFER_PASSWORD_ERROR = 'TRANSFER_PASSWORD_ERROR';
    /** @var string 转账密码锁定 */
    const TRANSFER_PASSWORD_LOCKED = 'TRANSFER_PASSWORD_LOCKED';
    /** @var string 可疑收款方 */
    const SUSPICIOUS_TARGET = 'SUSPICIOUS_TARGET';
    /** @var string 不能转账给自己 */
    const SAME_ACCOUNT_TRANSFER = 'SAME_ACCOUNT_TRANSFER';
    /** @var string 附言包含敏感词 */
    const MEMO_CONTAINS_SENSITIVE_KEYWORD = 'MEMO_CONTAINS_SENSITIVE_KEYWORD';
    /** @var string 提现金额无效 */
    const WITHDRAW_AMOUNT_INVALID = 'WITHDRAW_AMOUNT_INVALID';
    /** @var string 提现金额小于最低限额 */
    const WITHDRAW_AMOUNT_TOO_SMALL = 'WITHDRAW_AMOUNT_TOO_SMALL';
    /** @var string 提现金额大于最高限额 */
    const WITHDRAW_AMOUNT_TOO_LARGE = 'WITHDRAW_AMOUNT_TOO_LARGE';
    /** @var string 银行卡未绑定 */
    const BANK_CARD_NOT_BIND = 'BANK_CARD_NOT_BIND';
    /** @var string 银行卡无效 */
    const BANK_CARD_INVALID = 'BANK_CARD_INVALID';
    /** @var string 银行名称与卡号不匹配 */
    const BANK_NAME_MISMATCH = 'BANK_NAME_MISMATCH';
    /** @var string 实名信息与银行卡持有人不一致 */
    const REAL_NAME_BANK_MISMATCH = 'REAL_NAME_BANK_MISMATCH';
    /** @var string 提现功能已关闭 */
    const WITHDRAW_CLOSED = 'WITHDRAW_CLOSED';
    /** @var string 可疑提现行为 */
    const SUSPICIOUS_WITHDRAW = 'SUSPICIOUS_WITHDRAW';
    /** @var string 开户行信息无效 */
    const BANK_BRANCH_INVALID = 'BANK_BRANCH_INVALID';

    // ==================== 分期付款类 ====================
    /** @var string 信用评分不足 */
    const CREDIT_SCORE_INSUFFICIENT = 'CREDIT_SCORE_INSUFFICIENT';
    /** @var string 分期期数无效 */
    const INSTALLMENT_PERIOD_INVALID = 'INSTALLMENT_PERIOD_INVALID';
    /** @var string 分期金额无效 */
    const INSTALLMENT_AMOUNT_INVALID = 'INSTALLMENT_AMOUNT_INVALID';
    /** @var string 未达到最低分期金额 */
    const MIN_AMOUNT_NOT_MET = 'MIN_AMOUNT_NOT_MET';
    /** @var string 超过最高分期金额 */
    const MAX_AMOUNT_EXCEEDED = 'MAX_AMOUNT_EXCEEDED';
    /** @var string 用户有逾期记录 */
    const USER_HAS_OVERDUE = 'USER_HAS_OVERDUE';
    /** @var string 用户分期额度不足 */
    const USER_INSTALLMENT_LIMIT_EXCEEDED = 'USER_INSTALLMENT_LIMIT_EXCEEDED';
    /** @var string 申请频率超限 */
    const APPLY_FREQUENCY_LIMIT = 'APPLY_FREQUENCY_LIMIT';
    /** @var string 商户不支持分期 */
    const MERCHANT_NOT_SUPPORT_INSTALLMENT = 'MERCHANT_NOT_SUPPORT_INSTALLMENT';
    /** @var string 分期费率已变更 */
    const INSTALLMENT_RATE_CHANGED = 'INSTALLMENT_RATE_CHANGED';

    // ==================== 充值类 ====================
    /** @var string 充值金额无效 */
    const RECHARGE_AMOUNT_INVALID = 'RECHARGE_AMOUNT_INVALID';
    /** @var string 充值金额小于最低限额 */
    const RECHARGE_AMOUNT_TOO_SMALL = 'RECHARGE_AMOUNT_TOO_SMALL';
    /** @var string 充值金额大于最高限额 */
    const RECHARGE_AMOUNT_TOO_LARGE = 'RECHARGE_AMOUNT_TOO_LARGE';
    /** @var string 支付通道拒绝 */
    const PAYMENT_CHANNEL_DECLINED = 'PAYMENT_CHANNEL_DECLINED';
    /** @var string 银行卡被拒绝（支付） */
    const BANK_CARD_DECLINED = 'BANK_CARD_DECLINED';

    // ==================== 营销权益类 ====================
    /** @var string 优惠券库存已空 */
    const COUPON_STOCK_EMPTY = 'COUPON_STOCK_EMPTY';
    /** @var string 用户当日领取次数超限 */
    const USER_DAILY_LIMIT_EXCEEDED = 'USER_DAILY_LIMIT_EXCEEDED';
    /** @var string 用户累计领取次数超限 */
    const USER_TOTAL_LIMIT_EXCEEDED = 'USER_TOTAL_LIMIT_EXCEEDED';
    /** @var string 优惠券不存在 */
    const COUPON_NOT_EXIST = 'COUPON_NOT_EXIST';
    /** @var string 优惠券已过期 */
    const COUPON_EXPIRED = 'COUPON_EXPIRED';
    /** @var string 优惠券已被使用 */
    const COUPON_ALREADY_USED = 'COUPON_ALREADY_USED';
    /** @var string 优惠券被冻结 */
    const COUPON_FROZEN = 'COUPON_FROZEN';
    /** @var string 订单不符合使用条件 */
    const ORDER_NOT_ELIGIBLE = 'ORDER_NOT_ELIGIBLE';
    /** @var string 商品品类不符合 */
    const CATEGORY_NOT_ELIGIBLE = 'CATEGORY_NOT_ELIGIBLE';
    /** @var string 商户不符合 */
    const MERCHANT_NOT_ELIGIBLE = 'MERCHANT_NOT_ELIGIBLE';
    /** @var string 不允许叠加使用 */
    const STACKING_NOT_ALLOWED = 'STACKING_NOT_ALLOWED';
    /** @var string 叠加数量超限 */
    const STACKING_LIMIT_EXCEEDED = 'STACKING_LIMIT_EXCEEDED';
    /** @var string 活动名额已满 */
    const ACTIVITY_STOCK_FULL = 'ACTIVITY_STOCK_FULL';
    /** @var string 用户已参与 */
    const USER_ALREADY_JOINED = 'USER_ALREADY_JOINED';
    /** @var string 设备参与次数超限 */
    const DEVICE_LIMIT_EXCEEDED = 'DEVICE_LIMIT_EXCEEDED';
    /** @var string 客户端版本不支持 */
    const CLIENT_VERSION_NOT_SUPPORTED = 'CLIENT_VERSION_NOT_SUPPORTED';
    /** @var string 积分余额不足 */
    const POINT_INSUFFICIENT = 'POINT_INSUFFICIENT';
    /** @var string 积分数量无效 */
    const POINT_AMOUNT_INVALID = 'POINT_AMOUNT_INVALID';
    /** @var string 超过单日积分获取上限 */
    const POINT_AMOUNT_EXCEED_DAILY_LIMIT = 'POINT_AMOUNT_EXCEED_DAILY_LIMIT';
    /** @var string 超过单次积分获取上限 */
    const POINT_AMOUNT_EXCEED_SINGLE_LIMIT = 'POINT_AMOUNT_EXCEED_SINGLE_LIMIT';
    /** @var string 积分已过期 */
    const POINT_EXPIRED = 'POINT_EXPIRED';
    /** @var string 积分被冻结 */
    const POINT_FROZEN = 'POINT_FROZEN';
    /** @var string 场景不支持积分变动 */
    const SCENE_NOT_SUPPORTED = 'SCENE_NOT_SUPPORTED';
    /** @var string 积分活动未生效 */
    const ACTIVITY_NOT_ACTIVE = 'ACTIVITY_NOT_ACTIVE';
    /** @var string 秒杀未开始 */
    const SECKILL_NOT_STARTED = 'SECKILL_NOT_STARTED';
    /** @var string 秒杀已结束 */
    const SECKILL_ENDED = 'SECKILL_ENDED';
    /** @var string 秒杀库存已空 */
    const SECKILL_STOCK_EMPTY = 'SECKILL_STOCK_EMPTY';
    /** @var string 用户已购买过 */
    const USER_ALREADY_BOUGHT = 'USER_ALREADY_BOUGHT';
    /** @var string 用户当日秒杀次数超限 */
    const USER_DAILY_SECKILL_LIMIT = 'USER_DAILY_SECKILL_LIMIT';
    /** @var string 秒杀价格已变更 */
    const PRICE_CHANGED = 'PRICE_CHANGED';

    // ==================== 内部操作风险类 ====================
    /** @var string 员工不存在 */
    const EMPLOYEE_NOT_EXIST = 'EMPLOYEE_NOT_EXIST';
    /** @var string IP不在白名单内 */
    const IP_NOT_WHITELIST = 'IP_NOT_WHITELIST';
    /** @var string 需要连接VPN */
    const VPN_REQUIRED = 'VPN_REQUIRED';
    /** @var string OTP验证码错误 */
    const OTP_CODE_ERROR = 'OTP_CODE_ERROR';
    /** @var string OTP验证码已过期 */
    const OTP_CODE_EXPIRED = 'OTP_CODE_EXPIRED';
    /** @var string 角色无登录权限 */
    const ROLE_NOT_PERMITTED = 'ROLE_NOT_PERMITTED';
    /** @var string 非工作时间登录受限 */
    const OUTSIDE_WORKING_HOURS = 'OUTSIDE_WORKING_HOURS';
    /** @var string 员工无操作权限 */
    const EMPLOYEE_NO_PERMISSION = 'EMPLOYEE_NO_PERMISSION';
    /** @var string 操作类型不允许 */
    const OPERATION_TYPE_NOT_ALLOWED = 'OPERATION_TYPE_NOT_ALLOWED';
    /** @var string 目标用户不存在 */
    /** @var string 目标订单不存在 */
    const TARGET_ORDER_NOT_EXIST = 'TARGET_ORDER_NOT_EXIST';
    /** @var string 目标用户已冻结 */
    const TARGET_USER_FROZEN = 'TARGET_USER_FROZEN';
    /** @var string 操作原因无效 */
    const OPERATION_REASON_INVALID = 'OPERATION_REASON_INVALID';
    /** @var string 审批未完成 */
    const APPROVAL_NOT_COMPLETED = 'APPROVAL_NOT_COMPLETED';
    /** @var string 审批被驳回 */
    const APPROVAL_REJECTED = 'APPROVAL_REJECTED';
    /** @var string 操作次数超限 */
    const OPERATION_LIMIT_EXCEEDED = 'OPERATION_LIMIT_EXCEEDED';
    /** @var string 重复操作 */
    const DUPLICATE_OPERATION = 'DUPLICATE_OPERATION';
    /** @var string 操作超时 */
    const OPERATION_TIMEOUT = 'OPERATION_TIMEOUT';
    /** @var string 权限不存在 */
    const PERMISSION_NOT_EXIST = 'PERMISSION_NOT_EXIST';
    /** @var string 权限已授予 */
    const PERMISSION_ALREADY_GRANTED = 'PERMISSION_ALREADY_GRANTED';
    /** @var string 权限未被授予 */
    const PERMISSION_NOT_GRANTED = 'PERMISSION_NOT_GRANTED';
    /** @var string 变更类型无效 */
    const GRANT_TYPE_INVALID = 'GRANT_TYPE_INVALID';
}