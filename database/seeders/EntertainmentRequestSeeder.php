<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EntertainmentRequest;
use App\Models\User;

class EntertainmentRequestSeeder extends Seeder
{
    public function run(): void
    {
        EntertainmentRequest::truncate();

        $murphy = User::where('username', 'murphy')->first();
        $axel = User::where('username', 'axel')->first();

        $requests = [
            [
                'request_no' => 'REQ/FIN/10/26/0001',
                'request_date' => date('Y-m-d'),
                'company' => 'PT Bank Mandiri (Persero) Tbk',
                'guest_name' => 'Bpk. Hendra Gunawan & Team',
                'no_person' => 4,
                'department' => 'Finance',
                'entertainer' => 'Murpyyandi Muslih',
                'time' => '19:00',
                'date' => date('Y-m-d', strtotime('+2 days')),
                'place' => 'Le Gran Cafe',
                'items_order' => 'Dinner Buffet, Fresh Juices, Signature Coffee',
                'purpose' => 'Quarterly Corporate Partnership & Credit Line Review Discussion',
                'expected_revenue' => 35000000,
                'ytd_revenue' => 120000000,
                'last_year_revenue' => 95000000,
                'status' => 'Pending',
                'user_id' => $murphy?->id,
            ],
            [
                'request_no' => 'REQ/CS/10/26/0001',
                'request_date' => date('Y-m-d', strtotime('-3 days')),
                'company' => 'Astra International',
                'guest_name' => 'Ibu Maya Indriani',
                'no_person' => 3,
                'department' => 'Legran',
                'entertainer' => 'Axel',
                'time' => '12:30',
                'date' => date('Y-m-d', strtotime('+5 days')),
                'place' => 'AOKI Japanese Restaurant',
                'items_order' => 'Omakase Set Lunch, Green Tea Ice Cream',
                'purpose' => 'Annual Corporate Catering Contract Negotiation',
                'expected_revenue' => 50000000,
                'ytd_revenue' => 210000000,
                'last_year_revenue' => 180000000,
                'status' => 'Acknowledged',
                'acknowledged_at' => now()->subDays(2),
                'user_id' => $axel?->id,
            ],
            [
                'request_no' => 'REQ/FIN/10/26/0002',
                'request_date' => date('Y-m-d', strtotime('-5 days')),
                'company' => 'KPMG Indonesia',
                'guest_name' => 'Bpk. David Wicaksono',
                'no_person' => 2,
                'department' => 'Finance',
                'entertainer' => 'Murpyyandi Muslih',
                'time' => '18:30',
                'date' => date('Y-m-d', strtotime('-1 day')),
                'place' => 'Le Gran Cafe',
                'items_order' => 'A la carte Dinner, Red Wine (1 bottle)',
                'purpose' => 'Annual Audit Clearance & Service Agreement Meeting',
                'expected_revenue' => 25000000,
                'ytd_revenue' => 85000000,
                'last_year_revenue' => 70000000,
                'status' => 'Authorized',
                'acknowledged_at' => now()->subDays(4),
                'approved_at' => now()->subDays(3),
                'authorized_at' => now()->subDays(3),
                'user_id' => $murphy?->id,
            ],
            [
                'request_no' => 'REQ/CS/10/26/0002',
                'request_date' => date('Y-m-d', strtotime('-7 days')),
                'company' => 'Telkomsel Corporate',
                'guest_name' => 'Bpk. Rahmat Hidayat',
                'no_person' => 6,
                'department' => 'Legran',
                'entertainer' => 'Axel',
                'time' => '20:00',
                'date' => date('Y-m-d', strtotime('-4 days')),
                'place' => 'Bar & Lounge',
                'items_order' => 'Cocktails & Tapas',
                'purpose' => 'Vendor Appreciation Gathering',
                'expected_revenue' => 15000000,
                'ytd_revenue' => 40000000,
                'last_year_revenue' => 35000000,
                'status' => 'Rejected',
                'rejection_reason' => 'Budget entertainment untuk vendor gathering bulan ini telah melebihi alokasi kuota per kuartal.',
                'user_id' => $axel?->id,
            ],
        ];

        foreach ($requests as $req) {
            EntertainmentRequest::create($req);
        }
    }
}
