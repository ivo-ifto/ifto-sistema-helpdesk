<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'campus',
        'status',
        'priority',
        'protocol',
        'user_id',
        'assigned_to',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
    
    // relação com usuário atribuído
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // relação com solicitante
    public function requester()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
