<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email'];

    // belongsToMany - Quan hệ Many-to-Many với Course
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('id', 'created_at')
                    ->withTimestamps();
    }

    // Giữ lại để dễ quản lý (tùy chọn)
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}