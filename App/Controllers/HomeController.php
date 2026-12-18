<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\EquipmentService;
use App\Models\Vehicle;
use App\Models\VehicleService;

class HomeController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $action !== 'stats' || $this->user->isLoggedIn();
    }

    /**
     * Akcia pre úvodnú stránku (Dashboard s placeholderom)
     * URL: ?c=home
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }

        public function stats(Request $request): Response
    {
        $statuses = array_fill_keys(Equipment::STATUSES, 0);

        $categories = [];
        foreach (Category::getAll(null, [], 'name') as $category) {
            $categories[$category->getId()] = ['name' => $category->getName(), 'counts' => $statuses];
        }

        $totals = $statuses;
        $rows = Equipment::executeRawSQL(
            'SELECT category_id, status, COUNT(*) AS total FROM equipment GROUP BY category_id, status'
        );
        foreach ($rows as $row) {
            $count = (int)$row['total'];
            if (isset($totals[$row['status']])) {
                $totals[$row['status']] += $count;
            }
            if (isset($categories[$row['category_id']]['counts'][$row['status']])) {
                $categories[$row['category_id']]['counts'][$row['status']] = $count;
            }
        }

        $vehicleCounts = [];
        foreach (Vehicle::STATUSES as $status) {
            $vehicleCounts[$status] = Vehicle::getCount('status = ?', [$status]);
        }

        $inService = [];
        foreach (EquipmentService::getAll('date_to IS NULL', [], 'date_from DESC', 5) as $record) {
            $inService[] = [
                'kind' => 'Technika',
                'name' => Equipment::getOne($record->getEquipmentId())?->getName() ?? '?',
                'since' => $record->getDateFrom(),
            ];
        }
        foreach (VehicleService::getAll('date_to IS NULL', [], 'date_from DESC', 5) as $record) {
            $inService[] = [
                'kind' => 'Vozidlo',
                'name' => Vehicle::getOne($record->getVehicleId())?->getName() ?? '?',
                'since' => $record->getDateFrom(),
            ];
        }
        usort($inService, fn (array $a, array $b) => strcmp($b['since'], $a['since']));

        return $this->json([
            'equipment' => ['total' => array_sum($totals), 'counts' => $totals],
            'categories' => array_values($categories),
            'vehicles' => ['total' => array_sum($vehicleCounts), 'counts' => $vehicleCounts],
            'inService' => $inService,
        ]);
    }

    public function contact(Request $request): Response
    {
        return $this->html();
    }
}