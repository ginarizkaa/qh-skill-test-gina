<?php

namespace App\Responses;

/**
 * ServiceResult DTO (Data Transfer Object)
 * Standardized response structure for service layer
 */
class ServiceResult
{
    public function __construct(
        public bool $success,
        public int $status,
        public string $message,
        public mixed $data = null,
        public mixed $errors = null,
    ) {}

    /**
     * Convert to array for API response
     */
    public function toArray(): array
    {
        $result = [
            'success' => $this->success,
            'status'  => $this->status,
            'message' => $this->message,
            'data'    => $this->data,
        ];

        if ($this->errors !== null) {
            $result['errors'] = $this->errors;
        }

        return $result;
    }
}
