<?php

namespace App\Controllers;

use App\Models\Vehicle;
use App\Models\User;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

class VehicleController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        if (in_array($action, ['index', 'detail', 'changeStatus'], true)) {
            return true;
        }
        return $this->user->hasRole(User::ROLE_ADMIN);
    }

    public function index(Request $request): Response
    {
        return $this->html(['vehicles' => Vehicle::getAll(null, [], 'name')]);
    }

    public function detail(Request $request): Response
    {
        return $this->html(['vehicle' => $this->findVehicle($request->get('id'))]);
    }

    public function create(Request $request): Response
    {
        return $this->form(null, $this->valuesOf(null));
    }

    public function edit(Request $request): Response
    {
        $vehicle = $this->findVehicle($request->get('id'));

        return $this->form($vehicle, $this->valuesOf($vehicle));
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        $vehicle = $id ? $this->findVehicle($id) : null;

        $values = [
            'name' => trim((string)$request->post('name')),
            'capacity' => trim((string)$request->post('capacity')),
            'status' => (string)$request->post('status'),
        ];

        $validator = $this->validate($values);
        if ($validator->fails()) {
            return $this->form($vehicle, $values, $validator->errors())->setStatusCode(422);
        }

        $vehicle ??= new Vehicle();
        $vehicle->setName($values['name']);
        $vehicle->setCapacity((int)$values['capacity']);
        $vehicle->setStatus($values['status']);
        $vehicle->save();

        return $this->redirect('?c=vehicle');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findVehicle($request->post('id'))->delete();

        return $this->redirect('?c=vehicle');
    }

    private function findVehicle(mixed $id): Vehicle
    {
        $vehicle = $id ? Vehicle::getOne($id) : null;
        if ($vehicle === null) {
            throw new HttpException(404);
        }
        return $vehicle;
    }

    private function form(?Vehicle $vehicle, array $values, array $errors = []): ViewResponse
    {
        return $this->html([
            'vehicle' => $vehicle,
            'values' => $values,
            'errors' => $errors,
        ], 'form');
    }

    private function valuesOf(?Vehicle $vehicle): array
    {
        return [
            'name' => $vehicle?->getName() ?? '',
            'capacity' => (string)($vehicle?->getCapacity() ?? ''),
            'status' => $vehicle?->getStatus() ?? Vehicle::STATUSES[0],
        ];
    }

    private function validate(array $values): Validator
    {
        return (new Validator())
            ->required('name', $values['name'], 'Názov')
            ->maxLength('name', $values['name'], 100, 'Názov')
            ->matches('capacity', $values['capacity'], '/^[1-9][0-9]{0,2}$/', 'Kapacita musí byť celé číslo od 1 do 999.')
            ->check('status', in_array($values['status'], Vehicle::STATUSES, true), 'Vyberte platný stav.');
    }
}