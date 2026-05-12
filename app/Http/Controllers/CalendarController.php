<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $current = Carbon::parse($month . '-01');
        $prev = $current->copy()->subMonth()->format('Y-m');
        $next = $current->copy()->addMonth()->format('Y-m');

        $records = Record::where('user_id', Auth::id())
            ->whereYear('date', $current->year)
            ->whereMonth('date', $current->month)
            ->get()
            ->keyBy(fn($r) => $r->date->format('Y-m-d'));

        $weeks = [];
        $start = $current->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $end = $current->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);
        $day = $start->copy();

        while ($day <= $end) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $key = $day->format('Y-m-d');
                $week[] = [
                    'date'       => $day->copy(),
                    'inMonth'    => $day->month === $current->month,
                    'record'     => $records->get($key),
                    'isToday'    => $day->isToday(),
                ];
                $day->addDay();
            }
            $weeks[] = $week;
        }

        return view('calendar', compact('current', 'prev', 'next', 'weeks'));
    }

    public function show(string $date)
    {
        $record = Record::where('user_id', Auth::id())
            ->where('date', $date)
            ->first();

        return view('calendar-detail', compact('record', 'date'));
    }
}
