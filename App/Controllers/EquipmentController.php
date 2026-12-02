<?php

namespace App\Controllers;

use App\Models\Box;
use App\Models\Equipment;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class EquipmentController extends BaseController
{
    private const STATUSES = ['Dostupná', 'V servise', 'Poškodená'];
    private const CATEGORIES = ['Mikrofóny', 'Mixpulty', 'Kabeláž'];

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
            'boxes' => Box::getAll()
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        $id = $_GET['id'] ?? null;
        $equipment = $id ? Equipment::getOne($id) : null;
        if ($equipment === null) {
            throw new HttpException(404);
        }
        return $this->html([
            'equipment' => $equipment,
            'boxes' => Box::getAll()
        ], 'form');
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $_POST['id'] ?? null;
        $isAdmin = $this->user->hasRole(User::ROLE_ADMIN);

        if (!$id && !$isAdmin) {
            throw new HttpException(403);
        }

        $equipment = ($id) ? Equipment::getOne($id) : new Equipment();
        if ($equipment === null) {
            throw new HttpException(404);
        }

        $status = $_POST['status'] ?? '';
        if (!in_array($status, self::STATUSES, true)) {
            throw new HttpException(400, 'Neplatný stav zariadenia.');
        }
        $equipment->setStatus($status);

        if ($isAdmin) {
            $equipment->setSerialNumber($_POST['serial_number'] ?? '');
            $equipment->setName($_POST['name'] ?? '');
            $category = $_POST['category'] ?? '';
            if (!in_array($category, self::CATEGORIES, true)) {
                throw new HttpException(400, 'Neplatná kategória.');
            }
            $equipment->setCategory($category);

            $box_id = $_POST['box_id'] ?? '';
            $equipment->setBoxId($box_id === '' ? null : (int)$box_id);
        }

        $equipment->save();
        return $this->redirect('?c=equipment');
    }

    public function delete(Request $request): Response
    {
        $id = $_GET['id'] ?? null;
        $equipment = Equipment::getOne($id);

        if ($equipment) {
            $equipment->delete();
        }

        return $this->redirect('?c=equipment');
    }
}