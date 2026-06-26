<?php
namespace iboxs\risk\api;

use iboxs\basic\Basic;
use iboxs\risk\data\Evidence;
use iboxs\risk\lib\BaseApi;

class Violation extends BaseApi
{
    protected $action='risk.user.violation';

    protected array $evidence;

    protected array $result;

    public function __construct(protected string $userID,protected string $event,protected string $content,protected int $riskTime=0,protected int $endTime=0)
    {
        
    }

    public function setEvidence(Evidence $evidence){
        $this->evidence[]=$evidence->getData();
        return $this;
    }

    /**
     * 设置处理结果
     * @param string $resultKey 处理结果key
     * @param string $endTime 处理结果结束时间
     * @return $this
     */
    public function setResult(string $resultKey,string $endTime){
        $this->result=[
            'key'=>$resultKey,
            'end_time'=>$endTime
        ];
        return $this;
    }

    public function getParams()
    {
        $data=[
            'cuid'=>$this->userID,
            'event'=>$this->event,
            'content'=>$this->content,
            'risk_time'=>$this->riskTime,
            'end_time'=>$this->endTime,
            'mac_info'=>$this->macInfo,
            'result'=>$this->result,
            'evidence'=>$this->evidence
        ];
        return array_filter($data,function ($value) {
            return !Basic::isEmpty($value);
        });
    }
}