<?php

namespace App\Controllers;

use App\Models\User;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

class UserController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->hasRole(User::ROLE_ADMIN);
    }

    public function index(Request $request): Response
    {
        return $this->html(['users' => User::getAll(null, [], 'name')]);
    }

    public function create(Request $request): Response
    {
        return $this->form(null, $this->valuesOf(null));
    }

    public function edit(Request $request): Response
    {
        $account = $this->findUser($request->get('id'));

        return $this->form($account, $this->valuesOf($account));
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        $account = $id ? $this->findUser($id) : null;
        $isSelf = $account !== null && $account->getId() === $this->user->getId();

        $values = [
            'username' => $account?->getUsername() ?? trim((string)$request->post('username')),
            'name' => trim((string)$request->post('name')),
            'email' => trim((string)$request->post('email')),
            'role' => $isSelf ? $account->getRole() : (string)$request->post('role'),
        ];
        $password = (string)$request->post('password');

        $validator = $this->validate($values, $password, $account);
        if ($validator->fails()) {
            return $this->form($account, $values, $validator->errors())->setStatusCode(422);
        }

        $isNew = $account === null;
        $account ??= new User();
        if ($isNew) {
            $account->setUsername($values['username']);
            $account->setCreatedAt(date('Y-m-d H:i:s'));
        }
        $account->setName($values['name']);
        $account->setEmail($values['email']);
        $account->setRole($values['role']);
        if ($password !== '') {
            $account->setPassword($password);
        }
        $account->save();

        return $this->redirect('?c=user');
    }

    public function toggleActive(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $account = $this->findUser($request->post('id'));
        if ($account->getId() === $this->user->getId()) {
            throw new HttpException(409, 'Vlastný účet nemožno deaktivovať.');
        }

        $account->setActive(!$account->isActive());
        $account->save();

        return $this->redirect('?c=user');
    }

    private function findUser(mixed $id): User
    {
        $account = $id ? User::getOne($id) : null;
        if ($account === null) {
            throw new HttpException(404);
        }
        return $account;
    }

    private function form(?User $account, array $values, array $errors = []): ViewResponse
    {
        return $this->html([
            'account' => $account,
            'values' => $values,
            'errors' => $errors,
            'isSelf' => $account !== null && $account->getId() === $this->user->getId(),
        ], 'form');
    }

    private function valuesOf(?User $account): array
    {
        return [
            'username' => $account?->getUsername() ?? '',
            'name' => $account?->getName() ?? '',
            'email' => $account?->getEmail() ?? '',
            'role' => $account?->getRole() ?? User::ROLE_TECHNIK,
        ];
    }

    private function validate(array $values, string $password, ?User $account): Validator
    {
        $ignoreId = $account?->getId() ?? 0;

        $validator = (new Validator())
            ->required('username', $values['username'], 'Prihlasovacie meno')
            ->maxLength('username', $values['username'], 50, 'Prihlasovacie meno')
            ->matches('username', $values['username'], '/^[A-Za-z0-9._-]+$/', 'Meno smie obsahovať len písmená bez diakritiky, čísla a znaky . _ -')
            ->check('username', User::getCount('username = ? AND id <> ?', [$values['username'], $ignoreId]) === 0, 'Používateľ s týmto menom už existuje.')
            ->required('name', $values['name'], 'Meno a priezvisko')
            ->maxLength('name', $values['name'], 100, 'Meno a priezvisko')
            ->required('email', $values['email'], 'E-mail')
            ->maxLength('email', $values['email'], 100, 'E-mail')
            ->check('email', filter_var($values['email'], FILTER_VALIDATE_EMAIL) !== false, 'Zadajte platný e-mail.')
            ->check('email', User::getCount('email = ? AND id <> ?', [$values['email'], $ignoreId]) === 0, 'Používateľ s týmto e-mailom už existuje.')
            ->check('role', array_key_exists($values['role'], User::ROLES), 'Vyberte platnú rolu.');

        if ($account === null || $password !== '') {
            $validator
                ->check('password', mb_strlen($password) >= 8, 'Heslo musí mať aspoň 8 znakov.')
                ->check('password', strlen($password) <= 72, 'Heslo môže mať najviac 72 bajtov.');
        }

        return $validator;
    }
}
