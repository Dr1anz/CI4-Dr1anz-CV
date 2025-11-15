<?php namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model 
{
    protected $table = 'biodata';

    // BERI TAHU CI4 NAMA PRIMARY KEY YANG BENAR (DARI SCREENSHOT)
    protected $primaryKey = 'user_id'; 
}