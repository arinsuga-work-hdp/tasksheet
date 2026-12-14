<?php

namespace Arins\Repositories\Roomorder;

interface RoomorderRepositoryInterface
{
    function getDashboardData();
    function byTodayOrderByIdAndStartdt($id=null, $take=null);
    function byTomorrowOrderByIdAndStartdt($id=null, $take=null);
    function byWeekOrderByIdAndStartdt($id=null, $take=null);
}