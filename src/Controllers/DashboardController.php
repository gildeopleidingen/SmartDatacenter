<?php
namespace App\Controllers;

use App\Services\DBParser;
use App\Services\Definer;
use App\Services\DeviceStateService;
use App\Services\RelayDownlinkService;
use App\Services\WarningSystem;

class DashboardController {
    public function index() {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');

        $parser = new DBParser();
        $definer = new Definer();
        $deviceStateService = new DeviceStateService();

        $deviceCards = $parser->generateCards();
        $fields = $definer->getFields();
        $initialDoorState = (int) $deviceStateService->getDoorState();

        require __DIR__ . '/../../views/Dashboard.php';
    }

    public function dashboardData() {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');

        $parser = new DBParser();
        $definer = new Definer();
        $deviceCards = $parser->generateCards();

        require __DIR__ . '/../../views/DashboardCards.php';
    }

    public function doorState() {
        $deviceStateService = new DeviceStateService();
        $state = (int) $deviceStateService->getDoorState();

        header('Content-Type: application/json');
        echo json_encode(['door_status' => $state]);
    }

    public function doorAlarm() {
        $payload = json_decode(file_get_contents('php://input'), true);
        $state = (int) ($payload['door_status'] ?? 0);

        $warningSystem = new WarningSystem();
        $result = $warningSystem->updateFromDoorState($state);

        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'ok',
            'door_status' => $state,
            'alarm' => $result['alarm'],
        ]);
    }

    public function browserTest() {
        $alarm = isset($_GET['alarm']) ? (int) $_GET['alarm'] : 0;
        $result = RelayDownlinkService::setFromAlarm($alarm);

        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        echo json_encode([
            'status' => 'ok',
            'alarm' => $alarm,
            'relay_on' => $result['relay_on'] ?? false,
            'ttn_status' => $result['status'],
            'ttn_success' => $result['success'],
            'ttn_response' => $result['response']
        ]);
    }
}
