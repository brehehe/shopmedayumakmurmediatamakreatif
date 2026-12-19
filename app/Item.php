<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
	protected $guarded = ['id'];
	public function store()
	{
		return $this->belongsTo('App\Store');
	}

	public function category()
	{
		return $this->belongsTo('App\Category');
	}
}
