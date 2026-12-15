<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const TYPES = ['Sound System', 'Video System', 'Light System', 'Other'];

    // Público
    public function general()
    {
        $total = Equipment::count();
        $reservados = Equipment::whereHas('reservations', fn ($q) => $q->whereNull('return_date'))->count();

        // Reservas por categoria (barras)
        $contagem = DB::table('equipments_reservations as er')
            ->join('equipments as e', 'e.id', '=', 'er.equipment_id')
            ->select('e.type', DB::raw('COUNT(*) as total'))
            ->groupBy('e.type')
            ->pluck('total', 'type');

        $porCategoria = collect(self::TYPES)->mapWithKeys(fn ($t) => [$t => (int) ($contagem[$t] ?? 0)]);

        // Top 3 equipamentos de cada categoria (linhas)
        $top = Equipment::withCount('reservations')
            ->orderByDesc('reservations_count')
            ->get()
            ->groupBy('type')
            ->map(fn ($g) => $g->take(3)->map(fn ($e) => [
                'name' => $e->name,
                'total' => $e->reservations_count,
            ])->values());

        return view('dashboard-general', [
            'pie' => ['Reservados' => $reservados, 'Disponíveis' => $total - $reservados],
            'porCategoria' => $porCategoria,
            'top' => $top,
        ]);
    }

    // Cliente
    public function personal(Request $request)
    {
        $contagem = DB::table('equipments_reservations as er')
            ->join('reservations as r', 'r.id', '=', 'er.reservation_id')
            ->join('records as rec', 'rec.reservation_id', '=', 'r.id')
            ->where('r.user_id', $request->user()->id)
            ->select('rec.type', DB::raw('COUNT(*) as total'))
            ->groupBy('rec.type')
            ->pluck('total', 'type');

        $pie = [
            'Reservados' => (int) ($contagem['Reserved'] ?? 0),
            'Em uso' => (int) ($contagem['In use'] ?? 0),
            'Devolvidos' => (int) ($contagem['Returned'] ?? 0),
        ];

        return view('dashboard-personal', compact('pie'));
    }

    // Admin
    public function technic(Request $request)
    {
        $categoria = $request->query('categoria');
        $userId = $request->query('user_id');

        // Barras: reservas por mês (filtro por categoria)
        $porMes = DB::table('reservations as r')
            ->join('equipments_reservations as er', 'er.reservation_id', '=', 'r.id')
            ->join('equipments as e', 'e.id', '=', 'er.equipment_id')
            ->when($categoria, fn ($q) => $q->where('e.type', $categoria))
            ->selectRaw("DATE_FORMAT(r.reservation_date, '%Y-%m') as mes, COUNT(DISTINCT r.id) as total")
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');

        // Linhas: reservas por utilizador ao longo dos meses (filtro por id)
        $linhas = Reservation::query()
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->selectRaw("user_id, DATE_FORMAT(reservation_date, '%Y-%m') as mes, COUNT(*) as total")
            ->groupBy('user_id', 'mes')
            ->orderBy('mes')
            ->get();

        $users = User::orderBy('name')->get(['id', 'name']);
        $meses = $linhas->pluck('mes')->unique()->sort()->values();

        $series = $linhas->groupBy('user_id')->map(fn ($rows, $id) => [
            'label' => $users->firstWhere('id', $id)->name ?? "Utilizador $id",
            'data' => $meses->map(fn ($m) => $rows->firstWhere('mes', $m)->total ?? 0)->all(),
        ])->values();

        return view('dashboard-tecnic', [
            'porMes' => $porMes,
            'meses' => $meses,
            'series' => $series,
            'users' => $users,
            'tipos' => self::TYPES,
            'categoria' => $categoria,
            'userId' => $userId,
        ]);
    }
}
