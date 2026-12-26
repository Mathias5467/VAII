<?php

namespace App\Controllers;

use App\Models\Box;
use App\Models\User;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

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
        return $this->form(null, $this->valuesOf(null));
    }

    public function edit(Request $request): Response
    {
        $box = $this->findBox((int)$request->get('id'));

        return $this->form($box, $this->valuesOf($box));
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $box = $id ? $this->findBox($id) : null;

        $values = [
            'code' => trim((string)$request->post('code')),
            'description' => trim((string)$request->post('description')),
        ];

        // validator skontroluje ci box existuje a posle id alebo 0, kontrola duplicity
        $validator = $this->validate($values, $box?->getId() ?? 0);
        if ($validator->fails()) {
            return $this->form($box, $values, $validator->errors())->setStatusCode(422);
        }

        // ak box neexistuje vytvor
        $box ??= new Box();
        $box->setCode($values['code']);
        $box->setDescription($values['description']);
        $box->save();

        // presmerovanie aby obnovenie neodoslalo formular znova
        return $this->redirect('?c=box');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findBox((int)$request->post('id'))->delete();

        return $this->redirect('?c=box');
    }

    private function findBox(int $id): Box
    {
        $box = $id ? Box::getOne($id) : null;
        if ($box === null) {
            throw new HttpException(404);
        }
        return $box;
    }

    private function form(?Box $box, array $values, array $errors = []): ViewResponse
    {
        return $this->html([
            'box' => $box,
            'values' => $values,
            'errors' => $errors,
        ], 'form');
    }

    // hodnoty na predvyplnenie formulara
    private function valuesOf(?Box $box): array
    {
        return [
            'code' => $box?->getCode() ?? '',
            'description' => $box?->getDescription() ?? '',
        ];
    }

    private function validate(array $values, int $ignoreId): Validator
    {
        return (new Validator())
            ->required('code', $values['code'], 'Kód')
            ->maxLength('code', $values['code'], 50, 'Kód')
            ->matches('code', $values['code'], '/^[A-Za-z0-9-]+$/', 'Kód smie obsahovať len písmená bez diakritiky, čísla a pomlčku.')
            // $ignoreId zabezpeci ze pri dotaze sa nebude porovnavat sam so sebou
            ->check('code', Box::getCount('code = ? AND id <> ?', [$values['code'], $ignoreId]) === 0, 'Box s týmto kódom už existuje.')
            ->required('description', $values['description'], 'Popis')
            ->maxLength('description', $values['description'], 255, 'Popis');
    }
}
