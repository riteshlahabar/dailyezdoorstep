<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeslotsTranslation extends Model
{
    use HasFactory;

    public $table = 'timeslots_translations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'timeslot_id',
        'lang_code'
    ];
}
