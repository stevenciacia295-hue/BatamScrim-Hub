<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Scrim</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; font-size: 22px; margin-bottom: 5px; }
        h2 { text-align: center; font-size: 14px; color: #666; margin-top: 0; margin-bottom: 20px; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a1a2e; color: #f59e0b; padding: 8px 6px; text-align: left; font-size: 11px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .status-open { color: #22c55e; font-weight: bold; }
        .status-ongoing { color: #eab308; font-weight: bold; }
        .status-completed { color: #6b7280; font-weight: bold; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 20px; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 10px; }
        .badge-approved { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef9c3; color: #854d0e; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <h1>LAPORAN SCRIM</h1>
    <h2>BatamScrim Hub — {{ now()->format('d M Y H:i') }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Title</th>
                <th>Game</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Teams</th>
                <th>Registered Teams</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scrims as $i => $scrim)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $scrim->title }}</td>
                    <td>{{ $scrim->game?->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($scrim->schedule_date)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($scrim->schedule_time)->format('H:i') }}</td>
                    <td class="status-{{ $scrim->status }}">{{ strtoupper($scrim->status) }}</td>
                    <td>{{ $scrim->max_teams }}</td>
                    <td>
                        @if($scrim->registrations->isNotEmpty())
                            @foreach($scrim->registrations as $reg)
                                {{ $reg->team?->team_name }}@if(!$loop->last), @endif
                            @endforeach
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i:s') }} — BatamScrim Hub
    </div>
</body>
</html>
