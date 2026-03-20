<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warkah extends Model
{
    protected $table = 'documents';

    protected $fillable = [
        'unit_id',
        'borrower_name',
        'applicant_name',
        'right_holder_name',
        'right_number',
        'document_type',
        'village_id',
        'borrow_date',
        'return_date',
        'status',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('warkah', function ($query) {
            $query->where('document_type', 'warkah');
        });

        static::creating(function ($model) {
            $model->document_type = 'warkah';
        });
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    // TAMBAHKAN INI
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}