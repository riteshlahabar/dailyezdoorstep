<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsPagesTranslation extends Model
{
    use HasFactory;

    public $table = 'cms_content_translations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'cms_id',
        'lang_code',
        'page_title',
        'description'
    ];
}
