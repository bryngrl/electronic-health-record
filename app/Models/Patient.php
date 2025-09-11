<?php
namespace App\Models;

use App\Http\Controllers\PatientController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';
    protected $fillable = [
        'name',
        'age',
        'sex',
        'address',
        'birthplace',
        'religion',
        'ethnicity',
        'chief_complaints',
        'admission_date',
    ];
}
