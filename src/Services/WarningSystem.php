<?php

$PowerComp = 0;
$TempComp = 0;
$SoundComp = 0;
$AirComp = 0;
$Deurstate = 0;
$MotionComp = 0;

$Alarm = max(
    $PowerComp,
    $TempComp,
    $SoundComp,
    $AirComp,
    $Deurstate,
    $MotionComp
);

if ($Alarm === 2) {
    $result = \App\Services\RelayDownlinkService::setFromAlarm($Alarm);
}