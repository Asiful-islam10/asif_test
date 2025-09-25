<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $primaryKey = 'income_id';
    // public function categoryInfo(){
    //     return $this->belongsTo('App\Models\IncomCategory','income_id','incate_id'); /*User::class or 'App\Models\User'*/
    // }
    public function categoryInfo(){
        return $this->belongsTo(IncomCategory::class, 'incate_id');
    }
    public function creatorInfo(){
        return $this->belongsTo(User::class,'income_creator','id');/*User::class or 'App\Models\User'*/
    }
    public function editorInfo(){
        return $this->belongsTo('App\Models\User','income_editor','id');
    }
}
