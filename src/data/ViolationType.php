<?php
namespace iboxs\risk\data;

class ViolationType{
    // ==================== 账户安全类违规 ====================
    
    /** @var string 账号被盗/异常登录 */
    const ACCOUNT_STOLEN = 'ACCOUNT_STOLEN';
    /** @var string 账号共享/租借 */
    const ACCOUNT_SHARING = 'ACCOUNT_SHARING';
    /** @var string 批量注册/养号 */
    const BULK_REGISTRATION = 'BULK_REGISTRATION';
    /** @var string 使用虚假身份信息 */
    const FAKE_IDENTITY = 'FAKE_IDENTITY';
    /** @var string 冒用他人身份 */
    const IDENTITY_THEFT = 'IDENTITY_THEFT';
    /** @var string 账号被用于洗钱 */
    const MONEY_LAUNDERING = 'MONEY_LAUNDERING';
    /** @var string 账号被用于诈骗 */
    const FRAUD_ACCOUNT = 'FRAUD_ACCOUNT';
    
    // ==================== 交易违规类 ====================
    
    /** @var string 虚假交易/刷单 */
    const FAKE_TRANSACTION = 'FAKE_TRANSACTION';
    /** @var string 信用卡套现 */
    const CASH_OUT = 'CASH_OUT';
    /** @var string 恶意退款/薅羊毛 */
    const MALICIOUS_REFUND = 'MALICIOUS_REFUND';
    /** @var string 支付欺诈 */
    const PAYMENT_FRAUD = 'PAYMENT_FRAUD';
    /** @var string 盗刷他人银行卡 */
    const CARD_FRAUD = 'CARD_FRAUD';
    /** @var string 虚假交易套取优惠 */
    const COUPON_FRAUD = 'COUPON_FRAUD';
    /** @var string 低价倾销/恶意竞争 */
    const DUMPING = 'DUMPING';
    /** @var string 洗钱交易 */
    const MONEY_LAUNDERING_TRADE = 'MONEY_LAUNDERING_TRADE';
    
    // ==================== 内容违规类 ====================
    
    /** @var string 发布色情内容 */
    const PORNOGRAPHY = 'PORNOGRAPHY';
    /** @var string 发布暴力血腥内容 */
    const VIOLENCE = 'VIOLENCE';
    /** @var string 发布仇恨言论 */
    const HATE_SPEECH = 'HATE_SPEECH';
    /** @var string 发布政治敏感内容 */
    const POLITICAL_SENSITIVE = 'POLITICAL_SENSITIVE';
    /** @var string 发布虚假信息/谣言 */
    const MISINFORMATION = 'MISINFORMATION';
    /** @var string 发布垃圾广告 */
    const SPAM = 'SPAM';
    /** @var string 发布侵权内容 */
    const COPYRIGHT_INFRINGEMENT = 'COPYRIGHT_INFRINGEMENT';
    /** @var string 发布恶意链接/钓鱼 */
    const PHISHING = 'PHISHING';
    /** @var string 发布人身攻击/辱骂 */
    const HARASSMENT = 'HARASSMENT';
    /** @var string 发布骚扰信息 */
    const STALKING = 'STALKING';
    
    // ==================== 恶意行为类 ====================
    
    /** @var string 刷量/刷粉/刷赞 */
    const BOT_BEHAVIOR = 'BOT_BEHAVIOR';
    /** @var string 恶意刷单/刷好评 */
    const FAKE_REVIEW = 'FAKE_REVIEW';
    /** @var string 恶意差评 */
    const MALICIOUS_REVIEW = 'MALICIOUS_REVIEW';
    /** @var string 恶意点击（广告欺诈） */
    const CLICK_FRAUD = 'CLICK_FRAUD';
    /** @var string 批量注册小号 */
    const FAKE_ACCOUNTS = 'FAKE_ACCOUNTS';
    /** @var string 撞库/扫号 */
    const CREDENTIAL_STUFFING = 'CREDENTIAL_STUFFING';
    /** @var string 暴力破解 */
    const BRUTE_FORCE = 'BRUTE_FORCE';
    /** @var string 爬虫/数据抓取 */
    const WEB_CRAWLER = 'WEB_CRAWLER';
    /** @var string 接口滥用 */
    const API_ABUSE = 'API_ABUSE';
    
    // ==================== 网络安全类 ====================
    
    /** @var string DDoS攻击 */
    const DDOS_ATTACK = 'DDOS_ATTACK';
    /** @var string SQL注入 */
    const SQL_INJECTION = 'SQL_INJECTION';
    /** @var string XSS攻击 */
    const XSS_ATTACK = 'XSS_ATTACK';
    /** @var string 恶意扫描/探测 */
    const MALICIOUS_SCAN = 'MALICIOUS_SCAN';
    /** @var string 重放攻击 */
    const REPLAY_ATTACK = 'REPLAY_ATTACK';
    /** @var string 中间人攻击 */
    const MAN_IN_THE_MIDDLE = 'MAN_IN_THE_MIDDLE';
    /** @var string 上传恶意文件 */
    const MALICIOUS_FILE = 'MALICIOUS_FILE';
    
    // ==================== 违反平台规则类 ====================
    
    /** @var string 违反服务条款 */
    const TOS_VIOLATION = 'TOS_VIOLATION';
    /** @var string 违反社区准则 */
    const COMMUNITY_GUIDELINES = 'COMMUNITY_GUIDELINES';
    /** @var string 商业机密泄露 */
    const TRADE_SECRET_LEAK = 'TRADE_SECRET_LEAK';
    /** @var string 内部信息泄露 */
    const INTERNAL_LEAK = 'INTERNAL_LEAK';
    /** @var string 虚假宣传 */
    const FALSE_ADVERTISING = 'FALSE_ADVERTISING';
    /** @var string 非法促销 */
    const ILLEGAL_PROMOTION = 'ILLEGAL_PROMOTION';
    
    // ==================== 交易安全类 ====================
    
    /** @var string 异常大额交易 */
    const LARGE_TRANSACTION = 'LARGE_TRANSACTION';
    /** @var string 频繁小额交易 */
    const FREQUENT_SMALL_TRANSACTION = 'FREQUENT_SMALL_TRANSACTION';
    /** @var string 跨境异常交易 */
    const CROSS_BORDER_ANOMALY = 'CROSS_BORDER_ANOMALY';
    /** @var string 洗钱风险 */
    const MONEY_LAUNDERING_RISK = 'MONEY_LAUNDERING_RISK';
    /** @var string 恐怖融资 */
    const TERRORISM_FINANCING = 'TERRORISM_FINANCING';
    /** @var string 传销/庞氏骗局 */
    const PYRAMID_SCHEME = 'PYRAMID_SCHEME';
    
    // ==================== 实名认证类 ====================
    
    /** @var string 使用虚假证件 */
    const FAKE_ID = 'FAKE_ID';
    /** @var string 使用他人证件 */
    const STOLEN_ID = 'STOLEN_ID';
    /** @var string 证件过期未更新 */
    const ID_EXPIRED = 'ID_EXPIRED';
    /** @var string 实名与本人不符 */
    const ID_MISMATCH = 'ID_MISMATCH';
    /** @var string 使用伪造人脸 */
    const FAKE_FACE = 'FAKE_FACE';
    
    // ==================== 内部违规类 ====================
    
    /** @var string 员工泄露用户信息 */
    const EMPLOYEE_LEAK = 'EMPLOYEE_LEAK';
    /** @var string 员工滥用权限 */
    const EMPLOYEE_ABUSE = 'EMPLOYEE_ABUSE';
    /** @var string 员工收受贿赂 */
    const EMPLOYEE_BRIBERY = 'EMPLOYEE_BRIBERY';
    /** @var string 员工舞弊 */
    const EMPLOYEE_FRAUD = 'EMPLOYEE_FRAUD';
    /** @var string 员工违规操作 */
    const EMPLOYEE_VIOLATION = 'EMPLOYEE_VIOLATION';
    
    // ==================== 合规类 ====================
    
    /** @var string 违反数据安全法 */
    const DATA_SECURITY_VIOLATION = 'DATA_SECURITY_VIOLATION';
    /** @var string 违反网络安全法 */
    const CYBERSECURITY_VIOLATION = 'CYBERSECURITY_VIOLATION';
    /** @var string 违反个人信息保护法 */
    const PRIVACY_VIOLATION = 'PRIVACY_VIOLATION';
    /** @var string 反洗钱合规风险 */
    const AML_VIOLATION = 'AML_VIOLATION';
    /** @var string 外汇管制违规 */
    const FOREIGN_EXCHANGE_VIOLATION = 'FOREIGN_EXCHANGE_VIOLATION';


    /**
     * 违规类型分类
     */
    public static $violationCategory = [
        'account_security' => '账户安全类',
        'transaction' => '交易违规类',
        'content' => '内容违规类',
        'malicious_behavior' => '恶意行为类',
        'network_security' => '网络安全类',
        'platform_rules' => '违反平台规则类',
        'transaction_security' => '交易安全类',
        'verification' => '实名认证类',
        'internal' => '内部违规类',
        'compliance' => '合规类'
    ];

    /**
     * 违规类型枚举
     */
    public static array $violationMethod = [
        // 账户安全类
        'ACCOUNT_STOLEN' => '账号被盗/异常登录',
        'ACCOUNT_SHARING' => '账号共享/租借',
        'BULK_REGISTRATION' => '批量注册/养号',
        'FAKE_IDENTITY' => '使用虚假身份信息',
        'IDENTITY_THEFT' => '冒用他人身份',
        'MONEY_LAUNDERING' => '账号被用于洗钱',
        'FRAUD_ACCOUNT' => '账号被用于诈骗',
        
        // 交易违规类
        'FAKE_TRANSACTION' => '虚假交易/刷单',
        'CASH_OUT' => '信用卡套现',
        'MALICIOUS_REFUND' => '恶意退款/薅羊毛',
        'PAYMENT_FRAUD' => '支付欺诈',
        'CARD_FRAUD' => '盗刷他人银行卡',
        'COUPON_FRAUD' => '虚假交易套取优惠',
        'DUMPING' => '低价倾销/恶意竞争',
        'MONEY_LAUNDERING_TRADE' => '洗钱交易',
        
        // 内容违规类
        'PORNOGRAPHY' => '发布色情内容',
        'VIOLENCE' => '发布暴力血腥内容',
        'HATE_SPEECH' => '发布仇恨言论',
        'POLITICAL_SENSITIVE' => '发布政治敏感内容',
        'MISINFORMATION' => '发布虚假信息/谣言',
        'SPAM' => '发布垃圾广告',
        'COPYRIGHT_INFRINGEMENT' => '发布侵权内容',
        'PHISHING' => '发布恶意链接/钓鱼',
        'HARASSMENT' => '发布人身攻击/辱骂',
        'STALKING' => '发布骚扰信息',
        
        // 恶意行为类
        'BOT_BEHAVIOR' => '刷量/刷粉/刷赞',
        'FAKE_REVIEW' => '恶意刷单/刷好评',
        'MALICIOUS_REVIEW' => '恶意差评',
        'CLICK_FRAUD' => '恶意点击（广告欺诈）',
        'FAKE_ACCOUNTS' => '批量注册小号',
        'CREDENTIAL_STUFFING' => '撞库/扫号',
        'BRUTE_FORCE' => '暴力破解',
        'WEB_CRAWLER' => '爬虫/数据抓取',
        'API_ABUSE' => '接口滥用',
        
        // 网络安全类
        'DDOS_ATTACK' => 'DDoS攻击',
        'SQL_INJECTION' => 'SQL注入',
        'XSS_ATTACK' => 'XSS攻击',
        'MALICIOUS_SCAN' => '恶意扫描/探测',
        'REPLAY_ATTACK' => '重放攻击',
        'MAN_IN_THE_MIDDLE' => '中间人攻击',
        'MALICIOUS_FILE' => '上传恶意文件',
        
        // 违反平台规则类
        'TOS_VIOLATION' => '违反服务条款',
        'COMMUNITY_GUIDELINES' => '违反社区准则',
        'TRADE_SECRET_LEAK' => '商业机密泄露',
        'INTERNAL_LEAK' => '内部信息泄露',
        'FALSE_ADVERTISING' => '虚假宣传',
        'ILLEGAL_PROMOTION' => '非法促销',
        
        // 交易安全类
        'LARGE_TRANSACTION' => '异常大额交易',
        'FREQUENT_SMALL_TRANSACTION' => '频繁小额交易',
        'CROSS_BORDER_ANOMALY' => '跨境异常交易',
        'MONEY_LAUNDERING_RISK' => '洗钱风险',
        'TERRORISM_FINANCING' => '恐怖融资',
        'PYRAMID_SCHEME' => '传销/庞氏骗局',
        
        // 实名认证类
        'FAKE_ID' => '使用虚假证件',
        'STOLEN_ID' => '使用他人证件',
        'ID_EXPIRED' => '证件过期未更新',
        'ID_MISMATCH' => '实名与本人不符',
        'FAKE_FACE' => '使用伪造人脸',
        
        // 内部违规类
        'EMPLOYEE_LEAK' => '员工泄露用户信息',
        'EMPLOYEE_ABUSE' => '员工滥用权限',
        'EMPLOYEE_BRIBERY' => '员工收受贿赂',
        'EMPLOYEE_FRAUD' => '员工舞弊',
        'EMPLOYEE_VIOLATION' => '员工违规操作',
        
        // 合规类
        'DATA_SECURITY_VIOLATION' => '违反数据安全法',
        'CYBERSECURITY_VIOLATION' => '违反网络安全法',
        'PRIVACY_VIOLATION' => '违反个人信息保护法',
        'AML_VIOLATION' => '反洗钱合规风险',
        'FOREIGN_EXCHANGE_VIOLATION' => '外汇管制违规'
    ];
    
    /**
     * 违规等级枚举
     */
    public static $violationLevel = [
        'critical' => '严重',
        'high' => '高',
        'medium' => '中',
        'low' => '低',
        'min'=>'轻微'
    ];
    
    /**
     * 违规状态枚举
     */
    public static $violationStatus = [
        'pending' => '待审核',
        'confirmed' => '已确认',
        'processing' => '处理中',
        'resolved' => '已处理',
        'appealing' => '申诉中',
        'overturned' => '已撤销'
    ];
    
    /**
     * 处罚措施
     */
    public static $penaltyAction = [
        'warning' => '警告',
        'restriction' => '功能限制',
        'account_freeze' => '账号冻结',
        'account_ban' => '永久封禁',
        'points_deduct' => '扣除积分',
        'fine' => '罚款',
        'blacklist' => '列入黑名单',
        'legal_action' => '法律追诉'
    ];
}