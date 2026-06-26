<?php
namespace iboxs\risk\api;

use iboxs\basic\Basic;
use iboxs\risk\lib\BaseApi;
use Override;

class MacEvent extends BaseApi
{
    protected $action='risk.user.macevent';

    public function __construct(protected string $event, protected int $count=1, protected int $riskTime=0, protected int $endTime=0)
    {
        
    }

    public function setUserID(string $userID){
        $this->userID=$userID;
        return $this;
    }

    public function getParams()
    {
        $data=[
            'cuid'=>$this->userID,
            'event'=>$this->event,
            'risk_time'=>$this->riskTime,
            'end_time'=>$this->endTime,
            'mac_info'=>$this->macInfo,
            'count'=>$this->count
        ];
        if($this->userID=='0'){
            unset($data['cuid']);
        }
        return array_filter($data,function ($value) {
            return !Basic::isEmpty($value);
        });
    }
}