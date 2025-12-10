<?php

namespace App\Models;

// 👇 මෙන්න මේ පේළිය තමයි අඩුවෙලා තිබුණේ
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calculation extends Model
{
    use HasFactory; // දැන් මේක වැඩ කරයි

    protected $table = 'calculations';

    protected $fillable = ['length', 'width', 'area'];
}