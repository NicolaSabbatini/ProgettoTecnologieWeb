<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


namespace App\Models\Resources;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class Faq extends Model {

    protected $table = 'faqs';
    protected $primaryKey = 'id';
    
    protected $guarded = ['id'];
    
    public $timestamps = false;

    
    public function getFaq(): Collection{
        return Faq::all();
    }

}
