<?php

namespace App\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentService;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleService;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Core\Model;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

class ServiceController extends BaseController
{
    private const BUSY = 'V servise';

    private const LABELS = [
        'equipment' => 'Technika',
        'vehicle' => 'Vozidlá',
    ];

    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        if ($action === 'delete' && !$this->user->hasRole(User::ROLE_ADMIN)) {
            return false;
        }

        return in_array($this->typeOf($request), $this->allowedTypes(), true);
    }

    public function index(Request $request): Response
    {
        $type = $this->typeOf($request);
        $history = $request->get('history') === '1';

        $names = [];
        foreach ($this->targets($type) as $target) {
            $names[$target->getId()] = $target->getName();
        }

        $rows = [];
        foreach ($this->records($type, $history) as $record) {
            $rows[] = [
                'id' => $record->getId(),
                'target' => $names[$this->targetIdOf($type, $record)] ?? '?',
                'description' => $record->getDescription(),
                'date_from' => $record->getDateFrom(),
                'date_to' => $record->getDateTo(),
                'cost' => $record->getCost(),
            ];
        }

        return $this->html([
            'type' => $type,
            'labels' => array_intersect_key(self::LABELS, array_flip($this->allowedTypes())),
            'history' => $history,
            'rows' => $rows,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->form($this->typeOf($request), [
            'target_id' => '',
            'description' => '',
            'date_from' => date('Y-m-d'),
            'cost' => '',
        ]);
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $type = $this->typeOf($request);

        $values = [
            'target_id' => (string)$request->post('target_id'),
            'description' => trim((string)$request->post('description')),
            'date_from' => (string)$request->post('date_from'),
            'cost' => trim((string)$request->post('cost')),
        ];

        $target = $this->findTarget($type, (int)$values['target_id']);

        $validator = (new Validator())
            ->check('target_id', $target !== null, 'Vyberte platnú položku.')
            ->required('description', $values['description'], 'Popis')
            ->maxLength('description', $values['description'], 255, 'Popis')
            ->check('date_from', $this->isDate($values['date_from']), 'Zadajte platný dátum.')
            ->check('cost', $values['cost'] === '' || preg_match('/^\d{1,8}([.,]\d{1,2})?$/', $values['cost']) === 1, 'Náklady zadajte ako číslo, napr. 120,50.');

        if ($validator->fails()) {
            return $this->form($type, $values, $validator->errors())->setStatusCode(422);
        }

        $record = $this->newRecord($type, $target->getId());
        $record->setDescription($values['description']);
        $record->setDateFrom($values['date_from']);
        $record->setCost($values['cost'] === '' ? null : str_replace(',', '.', $values['cost']));
        $record->setUserId($this->user->getId());
        $record->save();

        $target->setStatus(self::BUSY);
        $target->save();

        return $this->redirect('?c=service&type=' . $type);
    }

    public function finish(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $type = $this->typeOf($request);
        $record = $this->findRecord($type, $request->post('id'));

        if ($record->getDateTo() !== null) {
            throw new HttpException(409, 'Servis je už ukončený.');
        }

        $record->setDateTo(max(date('Y-m-d'), $record->getDateFrom()));
        $record->save();

        $this->releaseTarget($type, $this->targetIdOf($type, $record));

        return $this->redirect('?c=service&type=' . $type);
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $type = $this->typeOf($request);
        $record = $this->findRecord($type, $request->post('id'));
        $targetId = $this->targetIdOf($type, $record);

        $record->delete();
        $this->releaseTarget($type, $targetId);

        return $this->redirect('?c=service&type=' . $type . '&history=1');
    }

    private function allowedTypes(): array
    {
        if ($this->user->hasRole(User::ROLE_ADMIN)) {
            return ['equipment', 'vehicle'];
        }
        if ($this->user->hasRole(User::ROLE_TECHNIK)) {
            return ['equipment'];
        }
        if ($this->user->hasRole(User::ROLE_SOFER)) {
            return ['vehicle'];
        }

        return [];
    }

    private function typeOf(Request $request): ?string
    {
        $type = $request->value('type');

        return $type === null ? ($this->allowedTypes()[0] ?? null) : (string)$type;
    }

    private function records(string $type, bool $history): array
    {
        $where = $history ? 'date_to IS NOT NULL' : 'date_to IS NULL';
        $order = 'date_from DESC, id DESC';

        if ($type === 'equipment') {
            return EquipmentService::getAll($where, [], $order);
        }

        return VehicleService::getAll($where, [], $order);
    }

    private function findRecord(string $type, mixed $id): Model
    {
        $record = null;
        if ($id) {
            $record = $type === 'equipment' ? EquipmentService::getOne($id) : VehicleService::getOne($id);
        }
        if ($record === null) {
            throw new HttpException(404);
        }

        return $record;
    }

    private function newRecord(string $type, int $targetId): Model
    {
        if ($type === 'equipment') {
            $record = new EquipmentService();
            $record->setEquipmentId($targetId);

            return $record;
        }

        $record = new VehicleService();
        $record->setVehicleId($targetId);

        return $record;
    }

    private function targetIdOf(string $type, Model $record): int
    {
        return $type === 'equipment' ? $record->getEquipmentId() : $record->getVehicleId();
    }

    private function targets(string $type): array
    {
        return $type === 'equipment' ? Equipment::getAll(null, [], 'name') : Vehicle::getAll(null, [], 'name');
    }

    private function findTarget(string $type, int $id): ?Model
    {
        return $type === 'equipment' ? Equipment::getOne($id) : Vehicle::getOne($id);
    }

    private function openRecordsCount(string $type, int $targetId): int
    {
        if ($type === 'equipment') {
            return EquipmentService::getCount('equipment_id = ? AND date_to IS NULL', [$targetId]);
        }

        return VehicleService::getCount('vehicle_id = ? AND date_to IS NULL', [$targetId]);
    }

    private function releaseTarget(string $type, int $targetId): void
    {
        if ($this->openRecordsCount($type, $targetId) > 0) {
            return;
        }

        $target = $this->findTarget($type, $targetId);
        if ($target !== null && $target->getStatus() === self::BUSY) {
            $target->setStatus($type === 'equipment' ? Equipment::STATUSES[0] : Vehicle::STATUSES[0]);
            $target->save();
        }
    }

    private function isDate(string $value): bool
    {
        $date = \DateTime::createFromFormat('Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function form(string $type, array $values, array $errors = []): ViewResponse
    {
        return $this->html([
            'type' => $type,
            'label' => self::LABELS[$type],
            'values' => $values,
            'errors' => $errors,
            'targets' => $this->targets($type),
        ], 'form');
    }
}
