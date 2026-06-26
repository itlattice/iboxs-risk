<?php
namespace iboxs\risk\api;

use iboxs\basic\Basic;
use iboxs\risk\lib\BaseApi;

class UserEvent extends BaseApi
{
    protected $action='risk.user.event';
    protected string $event;

    protected string $eventResult;
    protected int $riskTime=0;
    protected int $endTime=0;

    protected string $reason='';
    protected string $reasonContent='';

    protected array $associate=[];

    public function __construct(string $userID,string $event,string $eventResult,int $riskTime=0,int $endTime=0)
    {
        $this->userID = $userID;
        $this->event = $event;
        $this->eventResult = $eventResult;
        if($riskTime>0){
            $this->riskTime=$riskTime;
        }
        if($endTime>0){
            $this->endTime=$endTime;
        }
    }

    /**
     * 设置失败原因
     * @param string $reason 失败原因
     * @param string $reasonContent 失败原因内容
     */
    public function setFailReson(string $reason,string $reasonContent){
        $this->reason=$reason;
        $this->reasonContent=$reasonContent;
        return $this;
    }

    /**
     * 事件关联数据
     * @param string $key 关联数据key
     * @param string $value 关联数据value
     */
    public function setAssoiciate(string $key,string $value){
        $this->associate[]=[
            'key'=>$key,
            'value'=>$value
        ];
        return $this;
    }
    
    public function getParams()
    {
        $data=[
            'cuid'=>$this->userID,
            'event'=>$this->event,
            'event_result'=>$this->eventResult,
            'fail_reason'=>$this->reason,
            'fail_reason_content'=>$this->reasonContent,
            'risk_time'=>$this->riskTime,
            'end_time'=>$this->endTime,
            'associate'=>$this->associate,
            'mac_info'=>$this->macInfo
        ];
        return array_filter($data,function ($value) {
            return !Basic::isEmpty($value);
        });
    }
}
