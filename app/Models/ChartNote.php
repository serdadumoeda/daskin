<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartNote extends Model
{
    protected $table = 'chart_note';

    protected $fillable = [
        'chart_name',
        'note'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $cast = [
        'chart_name' => 'string',
        'note' => 'string'
    ];
}
