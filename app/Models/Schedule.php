<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Fields
    |--------------------------------------------------------------------------
    |
    | These fields are allowed for insert/update using create()
    | and update() methods.
    |
    */

    protected $fillable = [

        'slug',
        'time_in',
        'time_out',
        'lunch_break'

    ];


    /*
    |--------------------------------------------------------------------------
    | Route Model Binding
    |--------------------------------------------------------------------------
    */

    public function getRouteKeyName()
    {
        return 'slug';
    }


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employees()
    {
        return $this->belongsToMany(
            'App\Models\Employee',
            'schedule_employees',
            'schedule_id',
            'emp_id'
        );
    }
}