<?php

namespace Arins\Repositories\Roomorder;

use Arins\Repositories\Roomorder\RoomorderRepositoryInterface;

class RoomorderRepository implements RoomorderRepositoryInterface
{
    protected $data;

    public function __construct($parData)
    {
        $this->data = $parData;
    }

    public function getDashboardData()
    {
        
        return $this->data->getDashboardData();
    }

    public function byTodayOrderByIdAndStartdt($id=null, $take=null)
    {
        return '';
    }

    public function byTomorrowOrderByIdAndStartdt($id=null, $take=null)
    {
        return '';
    }

    public function byWeekOrderByIdAndStartdt($id=null, $take=null)
    {
        return '';
    }

}