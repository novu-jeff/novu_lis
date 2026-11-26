<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionAgendaAction extends Model
{
    protected $connection = 'cms_mysql';

    protected $table = 'session_agenda_actions';

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function sessionDocument()
    {
        return $this->belongsTo(SessionDocument::class, 'session_document_id');
    }
}