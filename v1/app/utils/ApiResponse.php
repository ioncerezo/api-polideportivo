<?php

declare(strict_types=1);

namespace App\Utils;

class ApiResponse implements \JsonSerializable
{
    private string $status;
    private int $code;
    private string $message;
    private mixed $data;

    public function __construct(string $status, int $code, string $message, mixed $data)
    {
        $this->status = $status;
        $this->code = $code;
        $this->message = $message;
        $this->data = $data;

        http_response_code($code);
    }

    public function jsonSerialize(): mixed
    {
        if ($this->data === null) {
            return [
                'status' => $this->status,
                'code' => $this->code,
                'message' => $this->message,
            ];
        } else {
            return [
                'status' => $this->status,
                'code' => $this->code,
                'message' => $this->message,
                'data' => $this->data
            ];
        }

    }
}