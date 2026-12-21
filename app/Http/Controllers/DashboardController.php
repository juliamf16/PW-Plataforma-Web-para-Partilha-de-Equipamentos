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

        $users = User::orderBy('name')->get(['id', 'name']);

        // Os dois filtros aplicam-se aos dois gráficos
        $linhas = Reservation::query()
            ->when($categoria, fn ($q) => $q->whereHas('equipments', fn ($e) => $e->where('type', $categoria)))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->selectRaw("user_id, DATE_FORMAT(reservation_date, '%Y-%m') as mes, COUNT(*) as total")
            ->groupBy('user_id', 'mes')
            ->get();

        // Todos os meses com reservas, para o eixo não mudar ao filtrar
        $meses = Reservation::selectRaw("DATE_FORMAT(reservation_date, '%Y-%m') as mes")
            ->distinct()
            ->orderBy('mes')
            ->pluck('mes');

        // Barras: total por mês
        $totais = $linhas->groupBy('mes')->map->sum('total');
        $porMes = $meses->mapWithKeys(fn ($m) => [$m => (int) ($totais[$m] ?? 0)]);

        // Linhas: uma série por utilizador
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
