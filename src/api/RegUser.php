<?php
namespace iboxs\risk\api;

use iboxs\basic\Basic;
use iboxs\risk\data\UserInfo;
use iboxs\risk\lib\BaseApi;

class RegUser extends BaseApi
{
    protected $action='risk.user.reguser';

    private array $userInfo=[];

    private array $associate=[];

    public function __construct(string $userID='0')
    {
        $this->userID = $userID;
    }

    public function setUserInfo($key,$value,$remark=''){
        $item=[
            'key'=>$key,
            'value'=>$value,
            'remark'=>$remark
        ];
        $this->userInfo[]=array_filter($item,function($v){
            return !Basic::isEmpty($v);
        });
        return $this;
    }

    public function setAssociate($relationShip,$userID){
        $relationShip=array_flip(UserInfo::$relationship)[$relationShip] ?? null;
        if(Basic::isEmpty($relationShip) || Basic::isEmpty($userID)){
            throw new \InvalidArgumentException('关联关系不存在或用户ID不能为空');
        }
        $this->associate[]=[
            'relationShip'=>$relationShip,
            'cuid'=>$userID
        ];
        return $this;
    }

    public function getParams(){
        return array_filter([
            'cuid'=>$this->userID,
            'userinfo'=>$this->userInfo,
            'associate'=>$this->associate,
            'mac_info'=>$this->macInfo
        ],function ($value) {
            return !Basic::isEmpty($value);
        });
    }
}