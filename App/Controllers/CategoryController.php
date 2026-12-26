<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Support\Validator;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

class CategoryController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->hasRole(User::ROLE_ADMIN);
    }

    public function index(Request $request): Response
    {
        // dotaz bez podmienky, bez parametrov, zoradene podla name
        return $this->html(['categories' => Category::getAll(null, [], 'name')]);
    }

    public function create(Request $request): Response
    {
        return $this->form(null, $this->valuesOf(null));
    }

    public function edit(Request $request): Response
    {
        $category = $this->findCategory($request->get('id'));

        return $this->form($category, $this->valuesOf($category));
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        $category = $id ? $this->findCategory($id) : null;

        $values = [
            'name' => trim((string)$request->post('name')),
            'description' => trim((string)$request->post('description')),
        ];

        $validator = $this->validate($values, $category?->getId() ?? 0);
        if ($validator->fails()) {
            return $this->form($category, $values, $validator->errors())->setStatusCode(422);
        }

        $category ??= new Category();
        $category->setName($values['name']);
        $category->setDescription($values['description']);
        $category->save();

        return $this->redirect('?c=category');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $category = $this->findCategory($request->post('id'));

        $used = $category->getEquipmentCount();
        if ($used > 0) {
            throw new HttpException(409, "Kategóriu nemožno zmazať, používa ju $used zariadení.");
        }

        $category->delete();

        return $this->redirect('?c=category');
    }

    private function findCategory(mixed $id): Category
    {
        $category = $id ? Category::getOne($id) : null;
        if ($category === null) {
            throw new HttpException(404);
        }
        return $category;
    }

    private function form(?Category $category, array $values, array $errors = []): ViewResponse
    {
        return $this->html([
            'category' => $category,
            'values' => $values,
            'errors' => $errors,
        ], 'form');
    }

    private function valuesOf(?Category $category): array
    {
        return [
            'name' => $category?->getName() ?? '',
            'description' => $category?->getDescription() ?? '',
        ];
    }

    private function validate(array $values, int $ignoreId): Validator
    {
        return (new Validator())
            ->required('name', $values['name'], 'Názov')
            ->maxLength('name', $values['name'], 50, 'Názov')
            ->check('name', Category::getCount('name = ? AND id <> ?', [$values['name'], $ignoreId]) === 0, 'Kategória s týmto názvom už existuje.')
            ->maxLength('description', $values['description'], 255, 'Popis');
    }
}
