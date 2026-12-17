<?php

namespace App\Controllers;

use App\Models\Box;
use App\Models\Equipment;
use App\Models\User;
use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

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
        return $this->html([
            'equipment' => null,
            'categories' => Category::getAll(),
            'boxes' => Box::getAll()
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        return $this->html([
            'equipment' => $this->findEquipment($request->get('id')),
            'categories' => Category::getAll(),
            'boxes' => Box::getAll()
        ], 'form');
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

        $equipment = $id ? $this->findEquipment($id) : new Equipment();

        $status = (string)$request->post('status');
        if (!in_array($status, Equipment::STATUSES, true)) {
            throw new HttpException(400, 'Neplatný stav zariadenia.');
        }
        $equipment->setStatus($status);

        if ($isAdmin) {
            $equipment->setSerialNumber(trim((string)$request->post('serial_number')));
            $equipment->setName(trim((string)$request->post('name')));

            $category = Category::getOne((int)$request->post('category_id'));
            if ($category === null) {
                throw new HttpException(400, 'Neplatná kategória.');
            }
            $equipment->setCategoryId($category->getId());

            $boxId = $request->post('box_id');
            $equipment->setBoxId($boxId === null || $boxId === '' ? null : (int)$boxId);
        }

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
}