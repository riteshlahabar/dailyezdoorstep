<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\File;

class Translation extends Model
{
    use HasFactory;

    protected $table = "translations";

    public function language(){
        return $this->hasOne('App\Models\Language',"id","language_id");
    }

    
}
