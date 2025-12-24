<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AuditHelper
{
    /**
     * Add audit fields to data array based on operation type
     *
     * @param array $data
     * @param string $operation ('create', 'update', 'delete')
     * @return array
     */
    public static function addAuditFields(array $data, string $operation): array
    {
        $userName = Auth::user() ? Auth::user()->name : 'System';

        switch ($operation) {
            case 'create':
                $data['created_by'] = $userName;
                $data['created_date'] = now();
                $data['is_deleted'] = false;
                break;

            case 'update':
                // Don't override during soft delete
                if (!isset($data['is_deleted']) || !$data['is_deleted']) {
                    $data['lastmodified_by'] = $userName;
                    $data['lastmodified_date'] = now();
                }
                break;

            case 'delete':
                $data['is_deleted'] = true;
                $data['deleted_by'] = $userName;
                $data['deleted_date'] = now();
                break;
        }

        return $data;
    }

}