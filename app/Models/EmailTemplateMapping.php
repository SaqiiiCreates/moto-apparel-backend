<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Marketing\Models\Template;

class EmailTemplateMapping extends Model
{
    protected $fillable = [
        'email_type',
        'template_id',
    ];

    public function template()
    {
        return $this->belongsTo(Template::class, 'template_id');
    }
}