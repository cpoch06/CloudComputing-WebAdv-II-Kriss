<?php

namespace App\Helpers;

use DateTime;
use DateInterval;
use DatePeriod;

class ScheduleHelper
{
    public static function generateTimeSlots($start, $end, $interval)
    {
        $start = new \DateTime($start);
        $end = new \DateTime($end);
        $interval = new \DateInterval('PT' . $interval . 'M');
        $slots = [];

        while ($start < $end) {
            $slotEnd = clone $start;
            $slotEnd->add($interval);
            $slots[] = [
                'start' => $start->format('H:i'),
                'end' => $slotEnd->format('H:i')
            ];
            $start->add($interval);
        }

        return $slots;
    }
    
}
