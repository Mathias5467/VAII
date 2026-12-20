<?php

namespace App\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentService;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleService;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

class ServiceController extends BaseController
{
    private const TYPES = [
        'equipment' => [
            'label' => 'Technika',
            'service' => EquipmentService::class,
            'target' => Equipment::class,
            'fk' => 'equipment_id',
            'busy' => 'V servise',
            'free' => 'Dostupná',
            'role' => User::ROLE_TECHNIK,
        ],
        'vehicle' => [
            'label' => 'Vozidlá',
            'service' => VehicleService::class,
            'target' => Vehicle::class,
            'fk' => 'vehicle_id',
            'busy' => 'V servise',
            'free' => 'Dostupné',
            'role' => User::ROLE_SOFER,
        ],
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
        $service = self::TYPES[$type]['service'];

        $records = $service::getAll($history ? 'date_to IS NOT NULL' : 'date_to IS NULL', [], 'date_from DESC, id DESC');
        $names = $this->targetNames($type);

        return $this->html([
            'type' => $type,
            'types' => array_intersect_key(self::TYPES, array_flip($this->allowedTypes())),
            'history' => $history,
            'rows' => array_map(fn ($record) => $this->row($record, $names), $records),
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
        $config = self::TYPES[$type];
        $targetClass = $config['target'];

        $values = [
            'target_id' => (string)$request->post('target_id'),
            'description' => trim((string)$request->post('description')),
            'date_from' => (string)$request->post('date_from'),
            'cost' => trim((string)$request->post('cost')),
        ];

        $target = $targetClass::getOne((int)$values['target_id']);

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

        $target->setStatus($config['busy']);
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

        $this->releaseTarget($type, $this->targetIdOf($record));

        return $this->redirect('?c=service&type=' . $type);
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $type = $this->typeOf($request);
        $record = $this->findRecord($type, $request->post('id'));
        $targetId = $this->targetIdOf($record);

        $record->delete();
        $this->releaseTarget($type, $targetId);

        return $this->redirect('?c=service&type=' . $type . '&history=1');
    }

    private function allowedTypes(): array
    {
        if ($this->user->hasRole(User::ROLE_ADMIN)) {
            return array_keys(self::TYPES);
        }

        return array_keys(array_filter(self::TYPES, fn ($config) => $this->user->hasRole($config['role'])));
    }

    private function typeOf(Request $request): ?string
    {
        $type = $request->value('type');

        return $type === null ? ($this->allowedTypes()[0] ?? null) : (string)$type;
    }

    private function findRecord(string $type, mixed $id): EquipmentService|VehicleService
    {
        $service = self::TYPES[$type]['service'];
        $record = $id ? $service::getOne($id) : null;
        if ($record === null) {
            throw new HttpException(404);
        }
        return $record;
    }

    private function newRecord(string $type, int $targetId): EquipmentService|VehicleService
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

    private function targetIdOf(EquipmentService|VehicleService $record): int
    {
        return $record instanceof EquipmentService ? $record->getEquipmentId() : $record->getVehicleId();
    }

    private function targetNames(string $type): array
    {
        $targetClass = self::TYPES[$type]['target'];

        $names = [];
        foreach ($targetClass::getAll() as $target) {
            $names[$target->getId()] = $target->getName();
        }
        return $names;
    }

    private function row(EquipmentService|VehicleService $record, array $names): array
    {
        return [
            'id' => $record->getId(),
            'target' => $names[$this->targetIdOf($record)] ?? '?',
            'description' => $record->getDescription(),
            'date_from' => $record->getDateFrom(),
            'date_to' => $record->getDateTo(),
            'cost' => $record->getCost(),
        ];
    }

    private function releaseTarget(string $type, int $targetId): void
    {
        $config = self::TYPES[$type];
        $service = $config['service'];
        $targetClass = $config['target'];

        if ($service::getCount($config['fk'] . ' = ? AND date_to IS NULL', [$targetId]) > 0) {
            return;
        }

        $target = $targetClass::getOne($targetId);
        if ($target !== null && $target->getStatus() === $config['busy']) {
            $target->setStatus($config['free']);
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
        $targetClass = self::TYPES[$type]['target'];

        return $this->html([
            'type' => $type,
            'config' => self::TYPES[$type],
            'values' => $values,
            'errors' => $errors,
            'targets' => $targetClass::getAll(null, [], 'name'),
        ], 'form');
    }
}
