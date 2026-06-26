<?php
namespace iboxs\risk\data;

/**
 * 关联数据枚举值（常量方式）
 */
class AssociateData{
    // ==================== 分类一：账户与认证（P0） ====================
    
    /** @var string 注册类型 */
    const REGISTER_TYPE = 'register_type';
    /** @var string 登录类型 */
    const LOGIN_TYPE = 'login_type';
    /** @var string 登出类型 */
    const LOGOUT_TYPE = 'logout_type';
    /** @var string 修改密码类型 */
    const CHANGE_PWD_TYPE = 'change_pwd_type';
    /** @var string 验证方式 */
    const VERIFY_WAY = 'verify_way';
    /** @var string 绑定类型 */
    const BIND_TYPE = 'bind_type';
    /** @var string 绑定操作 */
    const BIND_ACTION = 'bind_action';
    /** @var string 认证渠道 */
    const VERIFY_CHANNEL = 'verify_channel';
    /** @var string 三方平台 */
    const THIRD_PLATFORM = 'third_platform';
    /** @var string 冻结类型 */
    const FREEZE_TYPE = 'freeze_type';
    /** @var string 操作人类型 */
    const OPERATOR_TYPE = 'operator_type';
    /** @var string 删除类型 */
    const DELETE_TYPE = 'delete_type';
    /** @var string 信任类型 */
    const TRUST_TYPE = 'trust_type';
    /** @var string MFA类型 */
    const MFA_TYPE = 'mfa_type';

    // ==================== 分类二：交易与支付（P0） ====================
    
    /** @var string 支付类型 */
    const PAY_TYPE = 'pay_type';
    /** @var string 支付渠道 */
    const PAY_CHANNEL = 'pay_channel';
    /** @var string 退款类型 */
    const REFUND_TYPE = 'refund_type';
    /** @var string 提现类型 */
    const WITHDRAW_TYPE = 'withdraw_type';
    /** @var string 资金托管类型 */
    const ESCROW_TYPE = 'escrow_type';
    /** @var string 货币类型 */
    const CURRENCY = 'currency';

    // ==================== 分类三：营销与权益（P0） ====================
    
    /** @var string 优惠券类型 */
    const COUPON_TYPE = 'coupon_type';
    /** @var string 领取方式 */
    const RECEIVE_WAY = 'receive_way';
    /** @var string 分享类型 */
    const SHARE_TYPE = 'share_type';
    /** @var string 分享渠道 */
    const TARGET_CHANNEL = 'target_channel';
    /** @var string 积分变更类型 */
    const CHANGE_TYPE = 'change_type';
    /** @var string 积分变更场景 */
    const CHANGE_SCENE = 'change_scene';
    /** @var string 返现来源场景 */
    const SOURCE_SCENE = 'source_scene';
    /** @var string 活动类型 */
    const ACTIVITY_TYPE = 'activity_type';

    // ==================== 分类四：信息变更（P1） ====================
    
    /** @var string 地址操作类型 */
    const ACTION_TYPE = 'action_type';
    /** @var string 额度申请场景 */
    const APPLY_SCENE = 'apply_scene';
    /** @var string 支付密码操作类型 */
    const PAY_PWD_ACTION = 'pay_pwd_action';
    /** @var string 银行卡类型 */
    const CARD_TYPE = 'card_type';
    /** @var string 个人信息类型 */
    const PROFILE_TYPE = 'profile_type';

    // ==================== 分类五：网络与流量攻击（P0） ====================
    
    /** @var string 拦截操作 */
    const BLOCK_ACTION = 'block_action';
    /** @var string 攻击类型 */
    const ATTACK_TYPE = 'attack_type';
    /** @var string DDoS攻击类型 */
    const DDOS_ATTACK_TYPE = 'ddos_attack_type';
    /** @var string WAF动作 */
    const WAF_ACTION = 'waf_action';
    /** @var string 扫描类型 */
    const SCAN_TYPE = 'scan_type';
    /** @var string 协议类型 */
    const PROTOCOL = 'protocol';

    // ==================== 分类六：内容与合规（P2） ====================
    
    /** @var string 内容类型 */
    const CONTENT_TYPE = 'content_type';
    /** @var string 风险等级 */
    const RISK_LEVEL = 'risk_level';
    /** @var string 病毒扫描结果 */
    const VIRUS_SCAN_RESULT = 'virus_scan_result';
    /** @var string 举报场景 */
    const REPORT_SCENE = 'report_scene';
    /** @var string 钓鱼类型 */
    const PHISHING_TYPE = 'phishing_type';
    /** @var string 短信类型 */
    const SMS_TYPE = 'sms_type';
    /** @var string 举报原因 */
    const REPORT_REASON = 'report_reason';
    /** @var string 文件类型 */
    const FILE_TYPE = 'file_type';

    // ==================== 分类七：内部操作风险（P1） ====================
    
    /** @var string 员工登录类型 */
    const EMP_LOGIN_TYPE = 'emp_login_type';
    /** @var string 员工查询类型 */
    const QUERY_TYPE = 'query_type';
    /** @var string 员工操作类型 */
    const OPERATE_TYPE = 'operate_type';
    /** @var string 权限变更类型 */
    const GRANT_TYPE = 'grant_type';
    /** @var string 导出类型 */
    const EXPORT_TYPE = 'export_type';
    /** @var string 异常行为类型 */
    const DEVIATION_TYPE = 'deviation_type';
    /** @var string 员工密码变更类型 */
    const EMP_CHANGE_TYPE = 'emp_change_type';
    /** @var string 审批操作 */
    const APPROVAL_ACTION = 'approval_action';
    /** @var string 审批类型 */
    const APPROVAL_TYPE = 'approval_type';

    // ==================== 分类八：三方数据风险（P2） ====================
    
    /** @var string 三方异常类型 */
    const ABNORMAL_TYPE = 'abnormal_type';
    /** @var string 降级原因 */
    const DEGRADE_REASON = 'degrade_reason';
    /** @var string 合规类型 */
    const COMPLIANCE_TYPE = 'compliance_type';
    /** @var string 严重程度 */
    const SEVERITY = 'severity';
    /** @var string 合规处理动作 */
    const COMPLIANCE_ACTION = 'compliance_action';
    /** @var string 供应商状态 */
    const VENDOR_STATUS = 'vendor_status';

    // ==================== 分类九：系统与基础设施（P2） ====================
    
    /** @var string 变更类型（系统） */
    const SYS_CHANGE_TYPE = 'sys_change_type';
    /** @var string 告警类型 */
    const ALERT_TYPE = 'alert_type';
    /** @var string 故障类型 */
    const FAILURE_TYPE = 'failure_type';
    /** @var string 系统操作类型 */
    const SYS_OPERATION = 'sys_operation';
    /** @var string 配置类型 */
    const CONFIG_TYPE = 'config_type';
    /** @var string 资源类型 */
    const RESOURCE_TYPE = 'resource_type';

    // ==================== 风控相关 ====================
    
    /** @var string 风控决策结果 */
    const RISK_DECISION = 'risk_decision';
    /** @var string 风控策略类型 */
    const STRATEGY_TYPE = 'strategy_type';
    /** @var string 风控标签 */
    const RISK_TAG = 'risk_tag';
    
    /** @var string 时间窗口 */
    const TIME_WINDOW = 'time_window';
    /** @var string 设备类型 */
    const DEVICE_TYPE = 'device_type';
}