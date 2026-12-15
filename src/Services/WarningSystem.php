<?php

namespace App\Services;

use App\Models\DeviceModels\Busylight;

class WarningSystem
{
    public int $PowerComp = 0;
    public int $TempComp = 0;
    public int $SoundComp = 0;
    public int $AirComp = 0;
    public int $Deurstate = 0;
    public int $MotionComp = 0;
    public int $Alarm = 0;

    public function updateFromDoorState(int $deurstate): array
    {
        $this->Deurstate = $deurstate;

        return $this->evaluate();
    }

    public function evaluate(): array
    {
        $this->Alarm = (int) max(
            $this->PowerComp,
            $this->TempComp,
            $this->SoundComp,
            $this->AirComp,
            $this->Deurstate,
            $this->MotionComp
        );

        $busylight = new Busylight();
        $previousColor = $busylight->getCurrentColor();
        $previousState = isset($previousColor['state']) ? (int) $previousColor['state'] : null;

        $deviceStateService = new DeviceStateService();
        $busylightResult = $deviceStateService->updateBusylight($this->Alarm);

        $relayResult = null;
        if ($this->Alarm === 2 && $previousState !== 2) {
            $relayResult = RelayDownlinkService::setFromAlarm($this->Alarm);
        } elseif ($this->Alarm !== 2 && $previousState === 2) {
            $relayResult = RelayDownlinkService::setFromAlarm($this->Alarm);
        }

        return [
            'alarm' => $this->Alarm,
            'busylight' => $busylightResult,
            'relay' => $relayResult,
        ];
    }
}