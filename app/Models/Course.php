<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'price', 'description', 'image', 'status'
    ];

    // Relationship theo yêu cầu đề bài
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    // belongsToMany - Quan hệ Many-to-Many với Student qua bảng enrollments
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
                    ->withPivot('id', 'created_at')
                    ->withTimestamps();
    }

    // Giữ lại để dễ đếm và tối ưu (đề bài không cấm)
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }
}