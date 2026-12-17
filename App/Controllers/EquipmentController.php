<?php

namespace App\Controllers;

use App\Models\Box;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

class EquipmentController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        if ($this->user->hasRole(User::ROLE_ADMIN)) {
            return true;
        }
        if ($this->user->hasRole(User::ROLE_TECHNIK)) {
            return in_array($action, ['index', 'edit', 'store'], true);
        }
        return false;
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'equipment' => Equipment::getAll()
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->form(null, $this->valuesOf(null));
    }

    public function edit(Request $request): Response
    {
        $equipment = $this->findEquipment($request->get('id'));

        return $this->form($equipment, $this->valuesOf($equipment));
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        $isAdmin = $this->user->hasRole(User::ROLE_ADMIN);

        if (!$id && !$isAdmin) {
            throw new HttpException(403);
        }

        $equipment = $id ? $this->findEquipment($id) : null;

        if (!$isAdmin) {
            return $this->saveStatus($equipment, (string)$request->post('status'));
        }

        $values = [
            'serial_number' => trim((string)$request->post('serial_number')),
            'name' => trim((string)$request->post('name')),
            'category_id' => (string)$request->post('category_id'),
            'box_id' => (string)$request->post('box_id'),
            'status' => (string)$request->post('status'),
        ];

        $validator = $this->validate($values, $equipment?->getId() ?? 0);
        if ($validator->fails()) {
            return $this->form($equipment, $values, $validator->errors())->setStatusCode(422);
        }

        $equipment ??= new Equipment();
        $equipment->setSerialNumber($values['serial_number']);
        $equipment->setName($values['name']);
        $equipment->setCategoryId((int)$values['category_id']);
        $equipment->setBoxId($values['box_id'] === '' ? null : (int)$values['box_id']);
        $equipment->setStatus($values['status']);
        $equipment->save();

        return $this->redirect('?c=equipment');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findEquipment($request->post('id'))->delete();

        return $this->redirect('?c=equipment');
    }

    private function findEquipment(mixed $id): Equipment
    {
        $equipment = $id ? Equipment::getOne($id) : null;
        if ($equipment === null) {
            throw new HttpException(404);
        }
        return $equipment;
    }

    private function saveStatus(Equipment $equipment, string $status): Response
    {
        if (!in_array($status, Equipment::STATUSES, true)) {
            throw new HttpException(400, 'Neplatný stav zariadenia.');
        }

        $equipment->setStatus($status);
        $equipment->save();

        return $this->redirect('?c=equipment');
    }

    private function form(?Equipment $equipment, array $values, array $errors = []): ViewResponse
    {
        return $this->html([
            'equipment' => $equipment,
            'values' => $values,
            'errors' => $errors,
            'categories' => Category::getAll(),
            'boxes' => Box::getAll(),
        ], 'form');
    }

    private function valuesOf(?Equipment $equipment): array
    {
        return [
            'serial_number' => $equipment?->getSerialNumber() ?? '',
            'name' => $equipment?->getName() ?? '',
            'category_id' => (string)($equipment?->getCategoryId() ?? ''),
            'box_id' => (string)($equipment?->getBoxId() ?? ''),
            'status' => $equipment?->getStatus() ?? Equipment::STATUSES[0],
        ];
    }

    private function validate(array $values, int $ignoreId): Validator
    {
        return (new Validator())
            ->required('serial_number', $values['serial_number'], 'Sériové číslo')
            ->maxLength('serial_number', $values['serial_number'], 50, 'Sériové číslo')
            ->check('serial_number', Equipment::getCount('serial_number = ? AND id <> ?', [$values['serial_number'], $ignoreId]) === 0, 'Zariadenie s týmto sériovým číslom už existuje.')
            ->required('name', $values['name'], 'Názov')
            ->maxLength('name', $values['name'], 100, 'Názov')
            ->check('category_id', Category::getOne((int)$values['category_id']) !== null, 'Vyberte platnú kategóriu.')
            ->check('box_id', $values['box_id'] === '' || Box::getOne((int)$values['box_id']) !== null, 'Vybraný box neexistuje.')
            ->check('status', in_array($values['status'], Equipment::STATUSES, true), 'Vyberte platný stav.');
    }
}