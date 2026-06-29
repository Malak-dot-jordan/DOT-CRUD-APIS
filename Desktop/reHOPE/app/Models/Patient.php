<?php

namespace App\Models;

use App\Http\Controllers\ProstheticsController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'age',
        'gender',
        'has_disease',
    ];
    protected $dates = [
        'last_visit',
    ];

    public function user() {
        return $this->belongsTo(User::class);}

    public function prosthetics()
    {
        return $this->hasMany(Prosthetic::class, 'patient_id');
    }

        public function doctor()
    {
        return $this->belongsTo(Doctor::class)->withTrashed();
    }

    public function documents()
    {
        return $this->hasMany(PatientDocument::class);
    }

}
