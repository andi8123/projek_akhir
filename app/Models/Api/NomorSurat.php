<?php

namespace App\Models\Api;

class NomorSurat extends BaseApiModel
{
    protected static $endpoint = 'surat/v2/pengajuan/no-surat';

    public static function update($id, array $data)
    {
        $instance = new static();
        $response = $instance->service->post($data, "/$id");
        return self::handleResponse($response);
    }
}
