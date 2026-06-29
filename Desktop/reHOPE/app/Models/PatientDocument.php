<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientDocument extends Model
{
    use HasFactory;
    protected $table = 'patient__documents';
    protected $fillable = [
        'patient_id',
        'file_path',
        'description',
    ];


    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }}
