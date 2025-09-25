<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomCategory extends Model
{
    use HasFactory;
    protected $primaryKey = 'incate_id';
    public function creatorInfo(){
        return $this->belongsTo(User::class,'incate_creator','id');/*User::class or 'App\Models\User'*/
    }
    public function editorInfo(){
        return $this->belongsTo('App\Models\User','incate_editor','id');
    }
}
