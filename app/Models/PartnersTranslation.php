<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnersTranslation extends Model
{
    use HasFactory;

    public $table = 'partners_translations';

    public $fillable = [
        'lang_code',
        'partner_id',
        'name',
    ];
}
