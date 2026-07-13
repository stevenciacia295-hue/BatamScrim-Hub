<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Pertandingan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; font-size: 22px; margin-bottom: 5px; }
        h2 { text-align: center; font-size: 14px; color: #666; margin-top: 0; margin-bottom: 20px; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #1a1a2e; color: #f59e0b; padding: 8px 6px; text-align: left; font-size: 11px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .scrim-title { font-weight: bold; font-size: 13px; margin-top: 20px; margin-bottom: 8px; color: #1a1a2e; border-bottom: 2px solid #f59e0b; padding-bottom: 4px; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>LAPORAN HASIL PERTANDINGAN</h1>
    <h2>BatamScrim Hub — {{ now()->format('d M Y H:i') }}</h2>

    @forelse($scrims as $scrim)
        <div class="scrim-title">{{ $scrim->title }} ({{ $scrim->game?->name }}) — {{ \Carbon\Carbon::parse($scrim->schedule_date)->format('d M Y') }}</div>
        <table>
            <thead>
                <tr>
                    <th>Team</th>
                    <th>Captain</th>
                    <th>Score</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scrim->registrations as $reg)
                    <tr>
                        <td>{{ $reg->team?->team_name }}</td>
                        <td>{{ $reg->team?->user?->name ?? 'N/A' }}</td>
                        <td>{{ $reg->match_score ?? '—' }}</td>
                        <td>{{ strtoupper($reg->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @empty
        <p style="text-align: center; color: #999; margin-top: 40px;">Belum ada pertandingan dengan hasil.</p>
    @endforelse

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i:s') }} — BatamScrim Hub
    </div>
</body>
</html>
