<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GymClass;

class Member extends Model // ملاحظة: حرف M يجب أن يكون كبيراً (Model)
{
    use HasFactory;

    // الحقول المسموح بتعبئتها (تم تحديثها لتطابق الفورم الجديد)
   protected $fillable = [
    'first_name', 'father_name', 'last_name', 'email', 'birth_date', 
    'national_id', 'phone', 'photo', 'membership_duration', 
    'membership_type_id', 'member_status_id'
];
    /**
     * علاقة العضو بنوع الاشتراك
     */
    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }

    public function classes() {
    return $this->belongsToMany(GymClass::class);
}
    /**
     * علاقة العضو بحالته (نشط، متوقف، إلخ)
     */
    public function memberStatus()
    {
        return $this->belongsTo(MemberStatus::class);
    }
}