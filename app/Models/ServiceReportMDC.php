<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

use App\Notifications\ServiceReportVendorNotification;

class ServiceReportMDC extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'service_report_mdc';

    protected $fillable = [
        'ticket_id',
        'analysis',
        'action_plan',
        'kategori_kerusakan',
        'penyebab_kerusakan',
        'penyebab_kerusakan_lainnya',
        'hasil_perbaikan',
        'hasil_perbaikan_text',
        'status',
        'teknisi_id',
        'teknisi_name',
        'vendor_name',
        'vendor_ttd',
        'page_load_count',
        'vendor_mail',
        'vendor_status',
        // Add other fields if necessary
    ];

    // send to email target
    public function routeNotificationForMail($notifiable)
    {
        return $this->toMail($this->vendor_mail);
    }

    public function notifyVerifyServiceReportNotification($confirmationLink = '')
    {
        
        $this->notify(new ServiceReportVendorNotification($this, $confirmationLink));
    }
}