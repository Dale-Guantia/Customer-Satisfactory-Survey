<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staffs';

    protected $fillable = [
        'name',
        'avatar',
        'created_at',
        'updated_at',
    ];

    public function getAvatarUrl()
    {
        // Check if the staff member has a profile picture
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // If not, generate a placeholder avatar using ui-avatars
        // You can customize the size, background color, and font
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random&color=fff&font-size=0.35&length=3';
    }

    public function staff() //
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}
