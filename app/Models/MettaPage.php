<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MettaPage extends Model
{
    protected $table = 'metta_pages';

    protected $fillable = ['page_title', 'offered_on', 'included_who', 'minutes', 'private', 'tradition', 'words'];

    protected $casts = ['offered_on' => 'date', 'private' => 'boolean'];
}
