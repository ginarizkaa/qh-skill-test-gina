<?php

namespace App\Traits;

use CodeIgniter\HTTP\ResponseInterface;

trait ApiResponse
{
    /**
     * Return a success response
     *
     * @param mixed $data The response data
     * @param string $message The response message
     * @param int $code The HTTP status code
     * @return ResponseInterface
     */
    protected function success($data = null, string $message = 'Success', int $code = 200): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Return an error response
     *
     * @param string $message The error message
     * @param int $code The HTTP status code
     * @param mixed $data Additional error data
     * @return ResponseInterface
     */
    protected function error(string $message = 'Error', int $code = 400, $data = null): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }
}
