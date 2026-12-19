<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudioController extends Controller
{
    public function home()
    {
        $categories = DB::table('categories')->where('is_active', true)->get();
        $packages = DB::table('packages')
            ->join('categories', 'packages.category_id', '=', 'categories.id')
            ->select('packages.*', 'categories.name as category_name')
            ->where('packages.is_active', true)
            ->get();

        return view('home', compact('categories', 'packages'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $role = $user->role?->slug ?? 'klien';

        $stats = [
            'total_bookings' => DB::table('bookings')->count(),
            'active_bookings' => DB::table('bookings')->whereNotIn('status', ['selesai', 'dibatalkan'])->count(),
            'pending_approvals' => DB::table('reschedules_refunds')->where('status', 'menunggu')->count(),
            'total_revenue' => DB::table('payments')->where('status', 'terverifikasi')->where('payment_type', '!=', 'refund')->sum('amount'),
        ];

        $bookingsQuery = DB::table('bookings')
            ->join('packages', 'bookings.package_id', '=', 'packages.id')
            ->join('users as clients', 'bookings.client_id', '=', 'clients.id')
            ->leftJoin('locations', 'bookings.location_id', '=', 'locations.id')
            ->select('bookings.*', 'packages.name as package_name', 'clients.name as client_name', 'locations.name as location_name')
            ->orderByDesc('bookings.created_at');

        if ($role === 'klien') {
            $bookingsQuery->where('bookings.client_id', $user->id);
        }

        $bookings = $bookingsQuery->limit(15)->get();
        $packages = DB::table('packages')->where('is_active', true)->get();
        $locations = DB::table('locations')->where('is_active', true)->get();
        $approvals = DB::table('reschedules_refunds')
            ->join('bookings', 'reschedules_refunds.booking_id', '=', 'bookings.id')
            ->join('users', 'reschedules_refunds.requested_by', '=', 'users.id')
            ->select('reschedules_refunds.*', 'bookings.booking_code', 'users.name as requester_name')
            ->orderByDesc('reschedules_refunds.created_at')
            ->limit(10)
            ->get();
        $auditLogs = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.name as user_name')
            ->orderByDesc('audit_logs.created_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact('user', 'role', 'stats', 'bookings', 'packages', 'locations', 'approvals', 'auditLogs'));
    }

    public function storeBooking(Request $request)
    {
        $data = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'shoot_date' => ['required', 'date', 'after_or_equal:today'],
            'shoot_time' => ['required'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $package = DB::table('packages')->where('id', $data['package_id'])->first();
        $locationFee = $data['location_id']
            ? (float) DB::table('locations')->where('id', $data['location_id'])->value('extra_fee')
            : 0;

        $total = (float) $package->price + $locationFee;
        $dp = round($total * ($package->dp_percentage / 100), 2);
        $code = 'BK-' . strtoupper(Str::random(6));

        $bookingId = DB::table('bookings')->insertGetId([
            'booking_code' => $code,
            'client_id' => auth()->id(),
            'package_id' => $package->id,
            'location_id' => $data['location_id'] ?? null,
            'shoot_date' => $data['shoot_date'],
            'shoot_time' => $data['shoot_time'],
            'total_amount' => $total,
            'dp_amount' => $dp,
            'discount_amount' => 0,
            'status' => 'menunggu_dp',
            'notes' => $data['notes'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::record('create_booking', 'Booking', $bookingId, null, ['booking_code' => $code, 'total' => $total]);

        return back()->with('success', "Pemesanan {$code} berhasil dibuat. Silakan lakukan pembayaran DP sebesar Rp " . number_format($dp, 0, ',', '.'));
    }

    public function storePayment(Request $request, int $bookingId)
    {
        $data = $request->validate([
            'payment_type' => ['required', 'in:dp,pelunasan'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'method' => ['required', 'in:transfer_bank,qris,tunai,kartu'],
        ]);

        $code = 'PAY-' . strtoupper(Str::random(6));
        $paymentId = DB::table('payments')->insertGetId([
            'booking_id' => $bookingId,
            'payment_code' => $code,
            'payment_type' => $data['payment_type'],
            'amount' => $data['amount'],
            'method' => $data['method'],
            'status' => 'terverifikasi',
            'paid_at' => now(),
            'verified_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newStatus = $data['payment_type'] === 'dp' ? 'terjadwal' : 'selesai';
        DB::table('bookings')->where('id', $bookingId)->update(['status' => $newStatus, 'updated_at' => now()]);
        AuditLog::record('payment', 'Payment', $paymentId, null, ['booking_id' => $bookingId, 'amount' => $data['amount']]);

        return back()->with('success', "Pembayaran {$code} berhasil dicatat.");
    }

    public function requestRescheduleOrRefund(Request $request, int $bookingId)
    {
        $data = $request->validate([
            'request_type' => ['required', 'in:reschedule,pembatalan,retur,refund,diskon_besar'],
            'requested_date' => ['nullable', 'date'],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $reqId = DB::table('reschedules_refunds')->insertGetId([
            'booking_id' => $bookingId,
            'requested_by' => auth()->id(),
            'request_type' => $data['request_type'],
            'requested_date' => $data['requested_date'] ?? null,
            'refund_amount' => $data['refund_amount'] ?? 0,
            'reason' => $data['reason'],
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::record('request_approval', 'RescheduleRefund', $reqId, null, $data);

        return back()->with('success', 'Pengajuan berhasil dikirim dan menunggu persetujuan.');
    }

    public function decideApproval(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'decision_notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::table('reschedules_refunds')->where('id', $id)->update([
            'status' => $data['status'],
            'approved_by' => auth()->id(),
            'decision_notes' => $data['decision_notes'] ?? null,
            'updated_at' => now(),
        ]);

        AuditLog::record('decide_approval', 'RescheduleRefund', $id, null, $data);

        return back()->with('success', 'Keputusan persetujuan berhasil disimpan.');
    }
}
