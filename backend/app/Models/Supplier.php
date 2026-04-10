<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';
    protected $fillable = [
        'name',
        'address',
        'phone'
    ];

    // Relaciones
    public function purchasings()
    {
        return $this->hasMany(Purchasing::class, 'id_supplier');
    }

    // Metodos
    public function getAll()
    {
        return Supplier::all();
    }

    public function findSupplier($id)
    {
        return Supplier::findOrFail($id);
    }

    public function createSupplier(Supplier $obj)
    {
        return $obj->save();
    }

    public function updateSupplier(Supplier $obj)
    {
        return $obj->save();
    }

    public function deleteSupplier(Supplier $obj)
    {
        return $obj->delete();
    }
}
