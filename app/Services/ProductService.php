<?php

namespace App\Services;

use App\Models\ProductModel;
use App\Responses\ServiceResult;

class ProductService
{
    protected ProductModel $model;

    public function __construct(ProductModel $model = null)
    {
        $this->model = $model ?? new ProductModel();
    }

    public function getAll(): ServiceResult
    {
        $data = $this->model->findAll();

        return new ServiceResult(
            success: true,
            status: 200,
            message: 'Products retrieved successfully',
            data: $data,
        );
    }

    public function getList(?string $search = null, int $limit = 10, int $page = 1): ServiceResult
    {
        $limit = max(1, $limit);
        $page  = max(1, $page);
        $offset = ($page - 1) * $limit;

        $builder = $this->model->builder();
        if ($search) {
            $builder->like('name', $search);
        }

        $total = (int) $builder->countAllResults(false);

        $items = $builder->limit($limit, $offset)->get()->getResultArray();

        $totalPages = $limit ? (int) ceil($total / $limit) : 1;

        $data = [
            'items' => $items,
            'pagination' => [
                'total' => $total,
                'limit' => $limit,
                'page'  => $page,
                'total_pages' => $totalPages,
            ],
        ];

        return new ServiceResult(
            success: true,
            status: 200,
            message: 'Products retrieved successfully',
            data: $data,
        );
    }

    public function getById(int $id): ServiceResult
    {
        $item = $this->model->find($id);
        if (!$item) {
            return new ServiceResult(
                success: false,
                status: 404,
                message: 'Product not found',
            );
        }

        return new ServiceResult(
            success: true,
            status: 200,
            message: 'Product retrieved successfully',
            data: $item,
        );
    }

    public function create(array $data): ServiceResult
    {
        // Validate using model rules
        if (!$this->model->validate($data)) {
            return new ServiceResult(
                success: false,
                status: 422,
                message: 'Validation failed',
                errors: $this->model->errors(),
            );
        }

        if ($this->model->insert($data)) {
            return new ServiceResult(
                success: true,
                status: 201,
                message: 'Product created successfully',
                data: ['id' => $this->model->insertID],
            );
        }

        return new ServiceResult(
            success: false,
            status: 400,
            message: 'Failed to create product',
            errors: $this->model->errors(),
        );
    }

    public function update(int $id, array $data): ServiceResult
    {
        $exists = $this->model->find($id);
        if (!$exists) {
            return new ServiceResult(
                success: false,
                status: 404,
                message: 'Product not found',
            );
        }

        if (!$this->model->validate($data)) {
            return new ServiceResult(
                success: false,
                status: 422,
                message: 'Validation failed',
                errors: $this->model->errors(),
            );
        }

        $this->model->update($id, $data);

        return new ServiceResult(
            success: true,
            status: 200,
            message: 'Product updated successfully',
        );
    }

    public function delete(int $id): ServiceResult
    {
        $exists = $this->model->find($id);
        if (!$exists) {
            return new ServiceResult(
                success: false,
                status: 404,
                message: 'Product not found',
            );
        }

        $this->model->delete($id);

        return new ServiceResult(
            success: true,
            status: 200,
            message: 'Product deleted successfully',
        );
    }
}
