<?php
namespace iboxs\risk\lib;

use iboxs\basicapi\IBoxsApi;

class BaseApi{
    protected string $userID='0';

    protected $action='';

    protected array $macInfo=[];

    public function getParams(){
        return [];
    }

    public function send(){
        $params=$this->getParams();
        return IBoxsApi::Request($this->action,$params);
    }

    public function setMacInfo($key,$value){
        $this->macInfo[]=[
            'key'=>$key,
            'value'=>$value
        ];
        return $this;
    }
}