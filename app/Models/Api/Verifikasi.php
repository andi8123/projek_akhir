<?php

namespace App\Models\Api;

class Verifikasi extends BaseApiModel
{
    protected static $endpoint = 'surat/v2/verifikasi-pengajuan';

    public static function update($id, array $data)
    {
        $instance = new static();
        $response = $instance->service->put($data, "/$id");
        return self::handleResponse($response);
    }
}