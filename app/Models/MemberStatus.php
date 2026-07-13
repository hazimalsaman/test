<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberStatus extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // العلاقة العكسية: الحالة الواحدة يتبعها العديد من الأعضاء
    public function members()
    {
        return $this->hasMany(Member::class);
    }
}