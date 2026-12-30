<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = ['category_id', 'nama', 'harga', 'stok', 'satuan', 'masa_simpan_hari'];

public function saleItems()
{
    return $this->hasMany(SaleItem::class);
}
public function category()
{
    return $this->belongsTo(Category::class);
}
}
