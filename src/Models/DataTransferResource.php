<?php

namespace Renish437\Saasify\Models;

use Illuminate\Database\Eloquent\Model;

class DataTransferResource extends Model
{
    protected $table = 'saasify_data_transfer_resources';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'import_enabled' => 'boolean',
            'export_enabled' => 'boolean',
            'unique_columns' => 'array',
            'import_columns' => 'array',
            'export_columns' => 'array',
        ];
    }
}
