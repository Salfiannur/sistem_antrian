<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    use HasFactory;

    protected $fillable = ['nomor_antrian', 'status', 'estimasi', 'waktu_mulai'];

    public static function generateNomor()
    {
        $last = self::whereDate('created_at', today())->orderBy('id', 'desc')->first();
        if (!$last) {
            return 'A001';
        }
        $lastNumber = intval(substr($last->nomor_antrian, 1));
        $newNumber = $lastNumber + 1;
        return 'A' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}