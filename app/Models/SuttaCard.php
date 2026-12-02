<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuttaCard extends Model
{
    protected $table = 'sutta_cards';

    protected $fillable = ['sutta_name', 'collection', 'shown_on', 'aloud_line', 'tradition', 'read_aloud', 'note'];

    protected $casts = ['shown_on' => 'date', 'read_aloud' => 'boolean'];
}
