<?php

namespace App\Support;

use App\Models\Equipment;
use App\Models\EquipmentService;
use App\Models\Vehicle;
use App\Models\VehicleService;

class ServiceSync
{
    private const BUSY = 'V servise';

    public static function sync(Equipment|Vehicle $target, string $oldStatus, ?int $userId): void
    {
        $newStatus = $target->getStatus();

        if ($newStatus === self::BUSY && $oldStatus !== self::BUSY) {
            self::open($target, $userId);
        } elseif ($oldStatus === self::BUSY && $newStatus !== self::BUSY) {
            self::closeAll($target);
        }
    }

    private static function open(Equipment|Vehicle $target, ?int $userId): void
    {
        [$service, $column] = self::tableOf($target);

        if ($service::getCount("$column = ? AND date_to IS NULL", [$target->getId()]) > 0) {
            return;
        }

        $record = new $service();
        if ($target instanceof Equipment) {
            $record->setEquipmentId($target->getId());
        } else {
            $record->setVehicleId($target->getId());
        }
        $record->setDescription('Servis začatý zmenou stavu');
        $record->setDateFrom(date('Y-m-d'));
        $record->setUserId($userId);
        $record->save();
    }

    private static function closeAll(Equipment|Vehicle $target): void
    {
        [$service, $column] = self::tableOf($target);

        foreach ($service::getAll("$column = ? AND date_to IS NULL", [$target->getId()]) as $record) {
            $record->setDateTo(max(date('Y-m-d'), $record->getDateFrom()));
            $record->save();
        }
    }

    private static function tableOf(Equipment|Vehicle $target): array
    {
        return $target instanceof Equipment
            ? [EquipmentService::class, 'equipment_id']
            : [VehicleService::class, 'vehicle_id'];
    }
}
