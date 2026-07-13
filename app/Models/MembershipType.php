<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'duration'];

    // العلاقة العكسية: النوع الواحد يتبعه العديد من الأعضاء
    public function members()
    {
        return $this->hasMany(Member::class);
    }
}