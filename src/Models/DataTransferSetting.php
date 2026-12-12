<?php

namespace Renish437\Saasify\Models;

use Illuminate\Database\Eloquent\Model;

class DataTransferSetting extends Model
{
    protected $table = 'saasify_data_transfer_settings';

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }
}
