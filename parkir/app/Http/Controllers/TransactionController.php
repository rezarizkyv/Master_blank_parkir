<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\VehicleType;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    /**
     * Dashboard / Main Transaction View
     */
    public function index()
    {
        $locations = Location::all();
        $vehicleTypes = VehicleType::all();
        // Get only currently parked vehicles for exit selection
        $parkedTransactions = Transaction::whereNull('keluar')
            ->with(['location', 'vehicleType'])
            ->get();
            
        // Get recent transactions for the tickets panel
        $recentTransactions = Transaction::with(['location', 'vehicleType'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('transactions.index', compact('locations', 'vehicleTypes', 'parkedTransactions', 'recentTransactions'));
    }

    /**
     * AJAX to check capacity
     */
    public function checkCapacity(Request $request)
    {
        $locationId = $request->get('location_id');
        $vehicleTypeId = $request->get('vehicle_type_id');

        if (!$locationId || !$vehicleTypeId) {
            return response()->json(['capacity' => 0]);
        }

        $location = Location::find($locationId);
        $vehicleType = VehicleType::find($vehicleTypeId);

        if (!$location || !$vehicleType) {
            return response()->json(['capacity' => 0]);
        }

        $remaining = $location->getRemainingCapacity($vehicleType->jenis);

        return response()->json(['remaining' => $remaining]);
    }

    /**
     * AJAX to get ticket details for exit form
     */
    public function getTicketDetails($id)
    {
        $transaction = Transaction::with(['location', 'vehicleType'])->find($id);
        if (!$transaction) {
            return response()->json(['error' => 'Ticket not found'], 404);
        }

        return response()->json([
            'location' => $transaction->location->location_name,
            'vehicle_type' => $transaction->vehicleType->jenis,
            'entry_time' => $transaction->masuk->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Handle Entry of Vehicle
     */
    public function storeEntry(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
        ]);

        $location = Location::findOrFail($request->location_id);
        $vehicleType = VehicleType::findOrFail($request->vehicle_type_id);

        // Check if there is capacity
        $remaining = $location->getRemainingCapacity($vehicleType->jenis);
        if ($remaining <= 0) {
            return redirect()->back()->with('error', 'Kapasitas parkir penuh untuk jenis kendaraan ini di lokasi tersebut!');
        }

        // Generate Ticket Number (format: TKT-YYYYMMDD-XXXX where XXXX is random code)
        $ticketNumber = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        // Create transaction
        $transaction = Transaction::create([
            'no_tiket' => $ticketNumber,
            'id_lokasi' => $location->id,
            'id_jenis' => $vehicleType->id,
            'masuk' => Carbon::now(),
            'permenit_pertama' => $vehicleType->permenit_pertama,
            'permenit_berikutnya' => $vehicleType->permenit_berikutnya,
            'max_perhari' => $vehicleType->max_perhari,
        ]);

        return redirect()->route('transactions.index')->with([
            'success' => 'Kendaraan berhasil masuk! Tiket ' . $ticketNumber . ' telah dicetak.',
            'ticket_url' => route('transactions.print_ticket', $transaction->id),
            'ticket_number' => $ticketNumber
        ]);
    }

    /**
     * Handle Exit of Vehicle
     */
    public function storeExit(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'plate_number' => 'required|string|max:15',
        ]);

        $transaction = Transaction::findOrFail($request->transaction_id);

        if ($transaction->keluar !== null) {
            return redirect()->back()->with('error', 'Kendaraan ini sudah keluar sebelumnya!');
        }

        $exitTime = Carbon::now();
        $feeDetails = $transaction->calculateFee($exitTime);

        $transaction->update([
            'no_polisi' => strtoupper($request->plate_number),
            'keluar' => $exitTime,
            'total_menit' => $feeDetails['total_menit'],
            'total_bayar' => $feeDetails['total_bayar'],
        ]);

        return redirect()->route('transactions.index')->with([
            'exit_success' => true,
            'total_fee' => number_format($feeDetails['total_bayar'], 0, ',', '.'),
            'duration' => $feeDetails['total_menit'],
            'ticket_number' => $transaction->no_tiket,
        ]);
    }

    /**
     * View All Transactions
     */
    public function viewAll()
    {
        $transactions = Transaction::with(['location', 'vehicleType'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('transactions.view-all', compact('transactions'));
    }

    /**
     * Show HTML Ticket for printing
     */
    public function printTicket($id)
    {
        $transaction = Transaction::with(['location', 'vehicleType'])->findOrFail($id);
        return view('transactions.ticket-print', compact('transaction'));
    }
}
