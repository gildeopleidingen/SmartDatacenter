<?php
namespace App\Models\DeviceModels;

use App\Models\Sensor;

class MotionSensor extends Sensor
{
   
    private const MAX_STAP = 500;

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
                // grotere sprong tussen twee metingen = foutieve meting
                if ($verschil >= 0 && $verschil <= self::MAX_STAP) {
                    $totaal += $verschil;
                } elseif ($verschil < 0 && $count <= self::MAX_STAP) {
                    $totaal += $count;
                }
            }
            $vorige = $count;
        }

        return $totaal;
    }
}