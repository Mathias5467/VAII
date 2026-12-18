<?php

namespace App\Controllers;

use App\Models\Box;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use App\Support\Validator;
use App\Support\ServiceSync;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;
use App\Models\EquipmentPhoto;
use App\Support\FileResponse;
use App\Support\PhotoStorage;
use Framework\Http\UploadedFile;

class EquipmentController extends BaseController
{
    private const SORTABLE = [
        'serial_number' => 'serial_number',
        'name' => 'name',
        'category' => '(SELECT categories.name FROM categories WHERE categories.id = equipment.category_id)',
        'box' => '(SELECT boxes.code FROM boxes WHERE boxes.id = equipment.box_id)',
        'status' => 'status',
    ];

    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        if ($this->user->hasRole(User::ROLE_ADMIN)) {
            return true;
        }
        if ($this->user->hasRole(User::ROLE_TECHNIK)) {
            return in_array($action, ['index', 'edit', 'store', 'list', 'changeStatus', 'photo', 'uploadPhoto'], true);
        }

        return false;
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'categories' => Category::getAll(null, [], 'name'),
            'boxes' => Box::getAll(),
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
            $this->updateStatus($equipment, (string)$request->post('status'));

            return $this->redirect('?c=equipment');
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

        $oldStatus = $equipment?->getStatus() ?? '';

        $equipment ??= new Equipment();
        $equipment->setSerialNumber($values['serial_number']);
        $equipment->setName($values['name']);
        $equipment->setCategoryId((int)$values['category_id']);
        $equipment->setBoxId($values['box_id'] === '' ? null : (int)$values['box_id']);
        $equipment->setStatus($values['status']);
        $equipment->save();
        ServiceSync::sync($equipment, $oldStatus, $this->user->getId());
        
        return $this->redirect('?c=equipment');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $equipment = $this->findEquipment($request->post('id'));

        foreach ($equipment->getPhotos() as $photo) {
            PhotoStorage::delete($photo->getFileName());
        }

        $equipment->delete();

        return $this->redirect('?c=equipment');
    }

    public function list(Request $request): Response
    {
        [$where, $params] = $this->filters($request);

        $perPage = 10;
        $total = Equipment::getCount($where, $params);
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, (int)$request->get('page')), $pages);

        $items = Equipment::getAll($where, $params, $this->orderBy($request), $perPage, ($page - 1) * $perPage);

        return $this->json([
            'items' => array_map(fn (Equipment $item) => $this->toArray($item), $items),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function changeStatus(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        try {
            $data = $request->json();
        } catch (\JsonException) {
            throw new HttpException(400, 'Neplatný JSON.');
        }

        if (!is_object($data)) {
            throw new HttpException(400, 'Neplatná požiadavka.');
        }

        $equipment = $this->findEquipment((int)($data->id ?? 0));
        $this->updateStatus($equipment, (string)($data->status ?? ''));

        return $this->json($this->toArray($equipment));
    }

    public function photo(Request $request): Response
    {
        $photo = EquipmentPhoto::getOne((int)$request->get('id'));
        if ($photo === null || !is_file(PhotoStorage::path($photo->getFileName()))) {
            throw new HttpException(404);
        }

        return new FileResponse(
            PhotoStorage::path($photo->getFileName()),
            PhotoStorage::mimeOf($photo->getFileName())
        );
    }

    public function uploadPhoto(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $equipment = $this->findEquipment($request->get('id'));
        $file = $request->file('photo');
        $file = $file instanceof UploadedFile ? $file : null;
        $caption = trim((string)$request->post('caption'));

        $error = PhotoStorage::validate($file);
        if ($error === null && mb_strlen($caption) > 255) {
            $error = 'Popis môže mať najviac 255 znakov.';
        }

        if ($error !== null) {
            return $this->form($equipment, $this->valuesOf($equipment), ['photo' => $error])->setStatusCode(422);
        }

        $photo = new EquipmentPhoto();
        $photo->setEquipmentId($equipment->getId());
        $photo->setFileName(PhotoStorage::save($file));
        $photo->setCaption($caption === '' ? null : $caption);
        $photo->setUploadedBy($this->user->getId());
        $photo->setUploadedAt(date('Y-m-d H:i:s'));
        $photo->save();

        return $this->redirect('?c=equipment&a=edit&id=' . $equipment->getId());
    }

    public function deletePhoto(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $photo = EquipmentPhoto::getOne((int)$request->post('id'));
        if ($photo === null) {
            throw new HttpException(404);
        }

        $equipmentId = $photo->getEquipmentId();
        PhotoStorage::delete($photo->getFileName());
        $photo->delete();

        return $this->redirect('?c=equipment&a=edit&id=' . $equipmentId);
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
            'photos' => $equipment ? $equipment->getPhotos() : [],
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

    private function filters(Request $request): array
    {
        $conditions = [];
        $params = [];

        $search = trim((string)$request->get('search'));
        if ($search !== '') {
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $conditions[] = '(serial_number LIKE ? OR name LIKE ?)';
            array_push($params, $like, $like);
        }

        $categoryId = (int)$request->get('category_id');
        if ($categoryId > 0) {
            $conditions[] = 'category_id = ?';
            $params[] = $categoryId;
        }

        $status = (string)$request->get('status');
        if (in_array($status, Equipment::STATUSES, true)) {
            $conditions[] = 'status = ?';
            $params[] = $status;
        }

        $box = (string)$request->get('box');
        if ($box === 'none') {
            $conditions[] = 'box_id IS NULL';
        } elseif ((int)$box > 0) {
            $conditions[] = 'box_id = ?';
            $params[] = (int)$box;
        }

        return [$conditions ? implode(' AND ', $conditions) : null, $params];
    }

    private function toArray(Equipment $item): array
    {
        return [
            'id' => $item->getId(),
            'serial_number' => $item->getSerialNumber(),
            'name' => $item->getName(),
            'category' => $item->getCategoryObj()?->getName() ?? '',
            'box' => $item->getBoxObj()?->getCode() ?? 'Sklad',
            'status' => $item->getStatus(),
        ];
    }

    private function updateStatus(Equipment $equipment, string $status): void
    {
        if (!in_array($status, Equipment::STATUSES, true)) {
            throw new HttpException(400, 'Neplatný stav zariadenia.');
        }

        $oldStatus = $equipment->getStatus();
        $equipment->setStatus($status);
        $equipment->save();

        ServiceSync::sync($equipment, $oldStatus, $this->user->getId());
    }

    private function orderBy(Request $request): string
    {
        $column = self::SORTABLE[(string)$request->get('sort')] ?? self::SORTABLE['name'];
        $direction = $request->get('dir') === 'desc' ? 'DESC' : 'ASC';

        return "$column $direction, id";
    }

}