<?php
namespace App\Models\DeviceModels;

use App\Models\Sensor;

class MotionSensor extends Sensor
{
   
    private const MaxStap = 500;

    public $battery_volt;
    public $button;
    public $count;
    public $motion;
    public $tamper;
    public $time;
    public $humi;
    public $temperature;

    public static function dagTotaal(array $counts): int
    {
        $totaal = 0;
        $vorige = null;

        foreach ($counts as $count) {
            if ($vorige !== null) {
                $verschil = $count - $vorige;

                if ($verschil >= 0 && $verschil <= self::MaxStap) {
                    $totaal += $verschil;
                } elseif ($verschil < 0 && $count <= self::MaxStap) {
                    $totaal += $count;
                }
            }
            $vorige = $count;
        }

        return $totaal;
    }
}