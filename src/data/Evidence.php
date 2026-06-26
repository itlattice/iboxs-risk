<?php
namespace iboxs\risk\data;

class Evidence
{
    /**
     * @var string 证据类型--图片
     */
    const EVIDENCE_TYPE_IMAGE='image';
    /**
     * @var string 证据类型--视频
     */
    const EVIDENCE_TYPE_VIDEO='video';
    /**
     * @var string 证据类型--音频
     */
    const EVIDENCE_TYPE_AUDIO='audio';
    /**
     * @var string 证据类型--办公文档
     */
    const EVIDENCE_TYPE_OFFICE='office';
    /**
     * @var string 证据类型--聊天记录
     */
    const EVIDENCE_TYPE_CHAT='chat';
    /**
     * @var string 证据类型--日志
     */
    const EVIDENCE_TYPE_LOG='log';
    /**
     * @var string 证据类型--风险信息
     */
    const EVIDENCE_TYPE_RISK='risk';


    /**
     * @param string $evidenceType 证据类型
     * @param string $ext 证据扩展信息
     * @param int $time 证据时间
     * @param string $evidenceContent 证据内容
     * @param string $base64Content 证据base64内容
     */
    public function __construct(
        protected string $evidenceType,
        protected string $ext,
        protected int $time,
        protected string $evidenceContent='',
        protected string $base64Content='',
    )
    {
        
    }

    public function getData(){
        $data=[
            'type'=>$this->evidenceType,
            'ext'=>$this->ext,
            'time'=>$this->time,
            'info'=>$this->evidenceContent,
            'base64'=>$this->base64Content
        ];
        return array_filter($data,function ($value) {
            return !empty($value);
        });
    }
}