<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMDC extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'department_id',
        'lokasi_id',
        'status_id',
        'category_id',
        'alat',
        'merk',
        'serial_number',
        'case_id',
        'subject',
        'from',
        'to',
        'requestor_name',
        'severity_id',
        'id_alat',
        'case_text',
        'description',
        'assign_by',
        'response_time',
        'start_time',
        'end_time',
        'progress',
        'liability',
        'assign_proc',
        'assign_proc_date',
        'state_proses',
    ];

    protected $guarded = ['case_id', 'case_text'];

    protected $table = 'ticket_mdc';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            $ticket->ticket_number = $ticket->generateTicketNumber();
        });
    }

    public function generateTicketNumber()
    {
        $currentMonth = now()->format('Y/m/'); // e.g., 202405 for May 2024
        $lastTicket = self::where('ticket_number', 'like', 'MDC/TKT/'.$currentMonth . '%')->orderBy('ticket_number', 'desc')->first();

        if ($lastTicket) {
            // Get the last sequence number and increment it
            $lastSequenceNumber = (int) substr($lastTicket->ticket_number, -5);
            $ticket_number = 'MDC/TKT/'.$currentMonth . str_pad($lastSequenceNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // No tickets for the current month, start with 00001
            $ticket_number = 'MDC/TKT/'.$currentMonth . '00001';
        }
        return $ticket_number;
    }
}