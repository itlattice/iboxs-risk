<?php
namespace iboxs\risk\api;

use iboxs\basic\Basic;
use iboxs\risk\lib\BaseApi;
use Override;

class PlatformData extends BaseApi
{
    protected $action='risk.user.platform';

    protected int $leval=0;

    public function __construct(
        protected string $userID,protected string $platform,protected string $result,protected array $data
    )
    {
        
    }

    public function setLeval(int $level){
        $this->leval=$level;
        return $this;
    }

    public function getParams()
    {
        $data=[
            'cuid'=>$this->userID,
            'platform'=>$this->platform,
            'result'=>$this->result,
            'data'=>$this->data,
            'level'=>$this->leval
        ];
        return array_filter($data,function ($value) {
            return !Basic::isEmpty($value);
        });
    }
}