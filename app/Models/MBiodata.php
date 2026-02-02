<?php

namespace App\Models;

use CodeIgniter\Model;
class MBiodata extends Model
{
    protected $table = 'biodata';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'nis', 'tempat_lahir', 'alamat', 'nomer'];
}