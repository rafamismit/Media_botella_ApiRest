<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';
    protected $fillable = [
        'name'
    ];

    //Relaciones
    public function products()
    {
        return $this->hasMany(Category::class, 'id_category');
    }

    //Metodos
    public function getAll()
    {
        return Category::all();
    }

    public function createCategory(Category $obj)
    {
        return $obj->save();
    }

    public function findCategory($id)
    {
        return Category::findOrFail($id);
    }

    public function updateCategory(Category $obj)
    {
        return $obj->save();
    }

    public function deleteCategory(Category $obj)
    {
        return $obj->delete();
    }
}
