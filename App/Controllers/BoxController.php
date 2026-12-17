<?php

namespace App\Controllers;

use App\Models\Box;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class BoxController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        if ($action === 'index') {
            return true;
        }
        return $this->user->hasRole(User::ROLE_ADMIN);
    }

    public function index(Request $request): Response
    {
        return $this->html(['boxes' => Box::getAll()]);
    }

    public function create(Request $request): Response
    {
        return $this->html(['box' => null], 'form');
    }

    public function edit(Request $request): Response
    {
        return $this->html(['box' => $this->findBox($request->get('id'))], 'form');
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        $box = $id ? $this->findBox($id) : new Box();

        $box->setCode(trim((string)$request->post('code')));
        $box->setDescription(trim((string)$request->post('description')));
        $box->save();

        return $this->redirect('?c=box');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findBox($request->post('id'))->delete();

        return $this->redirect('?c=box');
    }

    private function findBox(mixed $id): Box
    {
        $box = $id ? Box::getOne($id) : null;
        if ($box === null) {
            throw new HttpException(404);
        }
        return $box;
    }
}