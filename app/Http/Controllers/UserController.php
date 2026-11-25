<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function formUser(Request $request)
    {
        $filters = $this->validateReportDates($request);
        $orders = $this->purchaseHistoryQuery($filters);

        return view('backend.v_laporan.user', [
            'judul' => 'Laporan Riwayat Pembelian User',
            'orders' => $orders->paginate(20)->withQueryString(),
            'summary' => $this->purchaseHistorySummary($filters),
            'filters' => $filters,
            'printMode' => false,
        ]);
    }

    public function cetakUser(Request $request)
    {
        $filters = $this->validateReportDates($request);
        $orders = $this->purchaseHistoryQuery($filters)->get();

        return view('backend.v_laporan.user', [
            'judul' => 'Laporan Riwayat Pembelian User',
            'orders' => $orders,
            'summary' => $this->purchaseHistorySummary($filters),
            'filters' => $filters,
            'printMode' => true,
        ]);
    }

    private function validateReportDates(Request $request): array
    {
        return $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
        ]);
    }

    private function purchaseHistoryQuery(array $filters)
    {
        return Order::with(['customer.user', 'orderItems.produk'])
            ->when($filters['tanggal_awal'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['tanggal_akhir'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
            ->latest('created_at');
    }

    private function purchaseHistorySummary(array $filters): array
    {
        $orders = Order::query()
            ->when($filters['tanggal_awal'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['tanggal_akhir'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date));

        return [
            'orders' => (clone $orders)->count(),
            'customers' => (clone $orders)->distinct()->count('customer_id'),
            'paid_total' => (clone $orders)->where('payment_status', 'paid')->sum('total_harga'),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::orderBy('updated_at', 'desc')->get();
        return view('backend.v_user.index', [
            'judul' => 'Halaman User',
            'index' => $user
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_user.create', [
            'judul' => 'Tambah User',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|max:255|email|unique:user',
            'role' => 'required',
            'hp' => 'required|min:10|max:13',
            'password' => 'required|min:4|confirmed'
        ]);
        $validatedData['status'] = 0;
        // password kombinasi 
        $password = $request->input('password');
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/';
        // huruf kecil ([a-z]), huruf besar ([A-Z]), dan angka (\d) (?=.*[\W_]) simbol karakter (non-alphanumeric)
        if (preg_match($pattern, $password)) {
            $validatedData['password'] = Hash::make($validatedData['password']);
            User::create($validatedData);
            return redirect()->route('backend.user.index')->with('success', 'Data berhasil tersimpan');
        } else {
            return redirect()->back()->withErrors(['password' => 'Password harus terdiri dari kombinasi huruf besar, huruf kecil, angka, dan simbol karakter.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('backend.v_user.edit', [
            'judul' => 'Ubah User',
            'edit' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
