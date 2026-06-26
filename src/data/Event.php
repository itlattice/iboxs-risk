<?php
namespace iboxs\risk\data;
/**
 * 事件枚举值
 */
class Event{
    // ==================== 分类一：账户与认证（P0） ====================
    /** @var string 用户注册 */
    const REGISTER = 'REGISTER';
    /** @var string 用户登录 */
    const LOGIN = 'LOGIN';
    /** @var string 用户登出 */
    const LOGOUT = 'LOGOUT';
    /** @var string 修改/重置密码 */
    const CHANGE_PWD = 'CHANGE_PWD';
    /** @var string 绑定/更换手机号或邮箱 */
    const BIND_CHANGE = 'BIND_CHANGE';
    /** @var string 实名认证 */
    const REAL_NAME = 'REAL_NAME';
    /** @var string 忘记密码/找回密码 */
    const FORGET_PWD = 'FORGET_PWD';
    /** @var string 三方账号授权登录（微信/QQ/支付宝） */
    const THIRD_AUTH = 'THIRD_AUTH';
    /** @var string 账号冻结/解冻（系统或人工） */
    const ACCT_FREEZE = 'ACCT_FREEZE';
    /** @var string 账号注销/删除 */
    const ACCT_DELETE = 'ACCT_DELETE';
    /** @var string 设备信任/绑定（记住当前设备） */
    const DEVICE_TRUST = 'DEVICE_TRUST';
    /** @var string 多因素认证（MFA二次验证） */
    const MFA_VERIFY = 'MFA_VERIFY';

    // ==================== 分类二：交易与支付（P0） ====================
    /** @var string 创建/提交订单 */
    const ORDER = 'ORDER';
    /** @var string 支付/扣款 */
    const PAY = 'PAY';
    /** @var string 退款/退货申请 */
    const REFUND = 'REFUND';
    /** @var string 用户间转账 */
    const TRANSFER = 'TRANSFER';
    /** @var string 提现申请 */
    const WITHDRAW = 'WITHDRAW';
    /** @var string 分期付款申请 */
    const INSTALLMENT = 'INSTALLMENT';
    /** @var string 账户充值 */
    const RECHARGE = 'RECHARGE';
    /** @var string 系统扣款（如会员费、手续费） */
    const DEDUCT = 'DEDUCT';
    /** @var string 自动扣款/代扣（签约代扣） */
    const AUTO_PAY = 'AUTO_PAY';
    /** @var string 批量转账（企业发起） */
    const BATCH_TRANSFER = 'BATCH_TRANSFER';
    /** @var string 资金托管/冻结 */
    const ESCROW = 'ESCROW';
    /** @var string 货币兑换 */
    const CURRENCY_EXCHANGE = 'CURRENCY_EXCHANGE';

    // ==================== 分类三：营销与权益（P0） ====================
    /** @var string 领取优惠券/福利 */
    const RECEIVE_COUPON = 'RECEIVE_COUPON';
    /** @var string 核销/使用优惠券 */
    const USE_COUPON = 'USE_COUPON';
    /** @var string 参与拼团/秒杀/抽奖 */
    const JOIN_ACTIVITY = 'JOIN_ACTIVITY';
    /** @var string 积分/余额变动 */
    const POINT_CHANGE = 'POINT_CHANGE';
    /** @var string 分享链接/邀请好友 */
    const SHARE_LINK = 'SHARE_LINK';
    /** @var string 邀请注册（被邀请人完成注册） */
    const INVITE_REGISTER = 'INVITE_REGISTER';
    /** @var string 秒杀/限时抢购 */
    const SECKILL = 'SECKILL';
    /** @var string 抽奖/转盘 */
    const LOTTERY = 'LOTTERY';
    /** @var string 每日签到 */
    const SIGN_IN = 'SIGN_IN';
    /** @var string 返现/佣金到账 */
    const CASHBACK = 'CASHBACK';

    // ==================== 分类四：信息变更（P1） ====================
    /** @var string 修改/新增收货地址 */
    const CHANGE_ADDR = 'CHANGE_ADDR';
    /** @var string 修改个人资料（昵称/头像/性别/签名） */
    const CHANGE_PROFILE = 'CHANGE_PROFILE';
    /** @var string 申请提高额度 */
    const APPLY_LIMIT = 'APPLY_LIMIT';
    /** @var string 申请注销账号 */
    const CLOSE_ACCOUNT = 'CLOSE_ACCOUNT';
    /** @var string 修改绑定邮箱 */
    const UPDATE_EMAIL = 'UPDATE_EMAIL';
    /** @var string 设置/修改支付密码 */
    const SET_PAY_PWD = 'SET_PAY_PWD';
    /** @var string 修改绑定手机号 */
    const UPDATE_PHONE = 'UPDATE_PHONE';
    /** @var string 绑定银行卡 */
    const BIND_CARD = 'BIND_CARD';

    // ==================== 分类五：网络与流量攻击（P0） ====================
    /** @var string 高频恶意调用业务API（撞库、扫号、批量查询） */
    const API_ABUSE = 'API_ABUSE';
    /** @var string 爬虫抓取商品/价格/用户信息 */
    const CRAWLER = 'CRAWLER';
    /** @var string 暴力破解密码/验证码 */
    const BRUTE_FORCE = 'BRUTE_FORCE';
    /** @var string 分布式拒绝服务攻击 */
    const DDoS_ATTACK = 'DDoS_ATTACK';
    /** @var string 请求重放攻击 */
    const REPLAY_ATTACK = 'REPLAY_ATTACK';
    /** @var string SQL注入尝试 */
    const SQL_INJECTION = 'SQL_INJECTION';
    /** @var string 跨站脚本攻击尝试 */
    const XSS_ATTACK = 'XSS_ATTACK';
    /** @var string 端口/路径扫描探测 */
    const SCAN_PROBE = 'SCAN_PROBE';

    // ==================== 分类六：内容与合规（P2） ====================
    /** @var string 发布垃圾广告/色情/政治敏感内容 */
    const SPAM_CONTENT = 'SPAM_CONTENT';
    /** @var string 用户举报/系统识别到的钓鱼链接 */
    const PHISHING_REPORT = 'PHISHING_REPORT';
    /** @var string 短信/邮件接口被恶意调用（短信轰炸） */
    const SMS_ABUSE = 'SMS_ABUSE';
    /** @var string 上传违规文件（木马/病毒/侵权内容） */
    const ILLEGAL_FILE = 'ILLEGAL_FILE';
    /** @var string 评论被举报 */
    const COMMENT_REPORT = 'COMMENT_REPORT';
    /** @var string 调用敏感数据API（如批量导出用户信息） */
    const SENSITIVE_API_CALL = 'SENSITIVE_API_CALL';

    // ==================== 分类七：内部操作风险（P1） ====================
    /** @var string 内部员工登录后台/运维系统 */
    const EMP_LOGIN = 'EMP_LOGIN';
    /** @var string 员工查询用户敏感信息（核心审计事件） */
    const EMP_QUERY = 'EMP_QUERY';
    /** @var string 员工执行敏感操作（审核/退款/改单） */
    const EMP_OPERATE = 'EMP_OPERATE';
    /** @var string 员工权限变更（授予/回收/提升） */
    const EMP_GRANT = 'EMP_GRANT';
    /** @var string 员工批量导出/下载数据 */
    const EMP_DATA_EXPORT = 'EMP_DATA_EXPORT';
    /** @var string 员工异常行为偏离（系统自动检出） */
    const EMP_DEVIATION = 'EMP_DEVIATION';
    /** @var string 员工登出后台 */
    const EMP_LOGOUT = 'EMP_LOGOUT';
    /** @var string 员工修改密码 */
    const EMP_PWD_CHANGE = 'EMP_PWD_CHANGE';
    /** @var string 员工修改个人资料（手机/邮箱/部门） */
    const EMP_PROFILE_CHANGE = 'EMP_PROFILE_CHANGE';
    /** @var string 员工提交/审批工单（如退款审批、提额审批） */
    const EMP_APPROVAL = 'EMP_APPROVAL';
    /** @var string 员工调用内部API接口（非前台操作） */
    const EMP_API_CALL = 'EMP_API_CALL';
    /** @var string 员工角色/岗位变更 */
    const EMP_ROLE_CHANGE = 'EMP_ROLE_CHANGE';

    // ==================== 分类八：三方数据风险（P2） ====================
    /** @var string 调用三方数据供应商API */
    const VENDOR_CALL = 'VENDOR_CALL';
    /** @var string 三方供应商返回异常数据 */
    const VENDOR_ABNORMAL = 'VENDOR_ABNORMAL';
    /** @var string 三方供应商费用异常 */
    const VENDOR_COST = 'VENDOR_COST';
    /** @var string 三方供应商降级/熔断 */
    const VENDOR_DEGRADE = 'VENDOR_DEGRADE';
    /** @var string 三方供应商合规事件 */
    const VENDOR_COMPLIANCE = 'VENDOR_COMPLIANCE';
    /** @var string 三方供应商QPS超限 */
    const VENDOR_QPS = 'VENDOR_QPS';

    // ==================== 分类九：系统与基础设施（P2） ====================
    /** @var string 系统发布/变更（代码上线/配置变更/DB变更） */
    const SYS_DEPLOY = 'SYS_DEPLOY';
    /** @var string 系统监控告警（CPU/内存/磁盘/网络/应用） */
    const SYS_ALERT = 'SYS_ALERT';
    /** @var string 系统故障/宕机/服务不可用 */
    const SYS_FAILURE = 'SYS_FAILURE';
    /** @var string 系统操作审计日志（非人工操作的系统动作） */
    const SYS_AUDIT = 'SYS_AUDIT';
    /** @var string 风控策略/规则/模型变更（风控系统自审计） */
    const CONFIG_CHANGE = 'CONFIG_CHANGE';
    /** @var string 数据管道任务执行（ETL/特征计算/报表生成） */
    const DATA_PIPELINE = 'DATA_PIPELINE';



    /**
     *  @var string 事件结果枚举:成功
     */
    const EVENT_SUCCESS='success';
    /**
     *  @var string 事件结果枚举:失败
     */
    const EVENT_FAILED='failed';
}