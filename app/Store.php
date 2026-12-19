<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    //
	protected $guarded = ['id'];

    public function items()
    {
    	return $this->hasMany('App\Item');
    }

	public static function boot() {
        parent::boot();

        static::deleting(function($delete) {
            $delete->items()->delete();
        });
    }
    
}
