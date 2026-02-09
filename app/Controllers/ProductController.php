<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    protected $service;

    public function __construct()
    {
        $this->service = new \App\Services\ProductService();
    }

    public function index(): ResponseInterface
    {
        $res = $this->service->getAll();

        return $this->success($res->data, $res->message, $res->status);
    }

    public function getList(): ResponseInterface
    {
        $body = $this->request->getJSON(true);

        $search = $body['search'] ?? null;
        $limit  = isset($body['limit']) ? (int) $body['limit'] : 10;
        $page   = isset($body['page']) ? (int) $body['page'] : 1;

        $res = $this->service->getList($search, $limit, $page);

        if (!$res->success) {
            return $this->error($res->message, $res->status, $res->errors ?? null);
        }

        return $this->success($res->data, $res->message, $res->status);
    }

    public function create(): ResponseInterface
    {
        $data = $this->request->getJSON(true);

        if ($data === null) {
            return $this->error('Invalid or missing JSON body', 400, null);
        }

        $res = $this->service->create($data);

        if (!$res->success) {
            return $this->error($res->message, $res->status, $res->errors);
        }

        return $this->success($res->data, $res->message, $res->status);
    }

    public function update($id): ResponseInterface
    {
        $data = $this->request->getJSON(true);

        if ($data === null) {
            return $this->error('Invalid or missing JSON body', 400, null);
        }

        $res = $this->service->update((int) $id, $data);

        if (!$res->success) {
            return $this->error($res->message, $res->status, $res->errors);
        }

        return $this->success($res->data, $res->message, $res->status);
    }

    public function delete($id): ResponseInterface
    {
        $res = $this->service->delete((int) $id);

        if (!$res->success) {
            return $this->error($res->message, $res->status);
        }

        return $this->success(null, $res->message, $res->status);
    }

    public function show($id): ResponseInterface
    {
        $res = $this->service->getById((int) $id);

        if (!$res->success) {
            return $this->error($res->message, $res->status);
        }

        return $this->success($res->data, $res->message, $res->status);
    }
}

