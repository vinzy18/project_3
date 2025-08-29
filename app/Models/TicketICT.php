<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketICT extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'status_id',
        'category_id',
        'subcategory_id',
        'case_id',
        'ict_severity_id',
        'creator_id',
        'creator_name',
        'creator_dept',
        'assign_to',
        'assign_by',
        'subject',
        'description',
        'response_time',
        'response_date',
        'transfer_from',
        'assign_time',
        'start_time',
        'end_time',
        'status_response',
        'status_resolve',
        'resolve_date',
        'progress',
        'ticket_type',
        'asset_id',
    ];

    protected $table = 'ticket_ict';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            $ticket->ticket_number = $ticket->generateTicketNumber();
        });
    }

    public function generateTicketNumber()
    {
        $currentMonth = now()->format('Ym'); // e.g., 202405 for May 2024
        $lastTicket = self::where('ticket_number', 'like', $currentMonth . '%')->orderBy('ticket_number', 'desc')->first();

        if ($lastTicket) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastTicket->ticket_number, -5);
            $ticket_number = $currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $ticket_number = $currentMonth . '00001';
        }
        return $ticket_number;
    }
    
    public function requestForm()
    {
        return $this->belongsTo(ICTRequestForm::class, 'request_form_id');
    }

    public function items()
    {
        return $this->hasMany(ICTRequestFormItems::class, 'ticket_ict_id', 'id');
    }
}