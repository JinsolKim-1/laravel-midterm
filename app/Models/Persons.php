<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persons extends Model
{
    public $timestamps = false;
    public $table = 'Persons';

    protected $primaryKey = 'PersonID';

    protected $fillable = [
        'Person_Name',
        'Person_Age',
        'Person_Address'
    ];

}
