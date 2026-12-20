<?php

namespace App\Support;

use App\Models\Equipment;
use App\Models\EquipmentService;
use App\Models\VehicleService;
use Framework\Core\Model;

class ServiceSync
{
    private const BUSY = 'V servise';

    public static function sync(Model $target, string $oldStatus, ?int $userId): void
    {
        $newStatus = $target->getStatus();

        if ($newStatus === self::BUSY && $oldStatus !== self::BUSY) {
            self::open($target, $userId);
        } elseif ($oldStatus === self::BUSY && $newStatus !== self::BUSY) {
            self::closeAll($target);
        }
    }

    private static function open(Model $target, ?int $userId): void
    {
        if ($target instanceof Equipment) {
            if (EquipmentService::getCount('equipment_id = ? AND date_to IS NULL', [$target->getId()]) > 0) {
                return;
            }
            $record = new EquipmentService();
            $record->setEquipmentId($target->getId());
        } else {
            if (VehicleService::getCount('vehicle_id = ? AND date_to IS NULL', [$target->getId()]) > 0) {
                return;
            }
            $record = new VehicleService();
            $record->setVehicleId($target->getId());
        }

        $record->setDescription('Servis začatý zmenou stavu');
        $record->setDateFrom(date('Y-m-d'));
        $record->setUserId($userId);
        $record->save();
    }

    private static function closeAll(Model $target): void
    {
        if ($target instanceof Equipment) {
            $records = EquipmentService::getAll('equipment_id = ? AND date_to IS NULL', [$target->getId()]);
        } else {
            $records = VehicleService::getAll('vehicle_id = ? AND date_to IS NULL', [$target->getId()]);
        }

        foreach ($records as $record) {
            $record->setDateTo(max(date('Y-m-d'), $record->getDateFrom()));
            $record->save();
        }
    }
}
