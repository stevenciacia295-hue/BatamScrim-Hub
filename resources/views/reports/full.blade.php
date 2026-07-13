<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Lengkap BatamScrim</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; font-size: 22px; margin-bottom: 5px; }
        .subtitle { text-align: center; font-size: 14px; color: #666; margin-top: 0; margin-bottom: 30px; }
        h3 { font-size: 16px; color: #1a1a2e; border-bottom: 2px solid #f59e0b; padding-bottom: 4px; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a1a2e; color: #f59e0b; padding: 8px 6px; text-align: left; font-size: 11px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .status-open { color: #22c55e; font-weight: bold; }
        .status-ongoing { color: #eab308; font-weight: bold; }
        .status-completed { color: #6b7280; font-weight: bold; }
        .role-admin { color: #f59e0b; font-weight: bold; }
        .role-user { color: #3b82f6; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 20px; }
        .summary { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .summary-item { text-align: center; }
        .summary-value { font-size: 24px; font-weight: bold; color: #f59e0b; }
        .summary-label { font-size: 11px; color: #666; }
    </style>
</head>
<body>
    <h1>LAPORAN LENGKAP</h1>
    <p class="subtitle">BatamScrim Hub — Sistem Manajemen Scrim & Turnamen Esports</p>
    <p class="subtitle">Dicetak: {{ now()->format('d M Y H:i') }}</p>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-value">{{ $games->count() }}</div>
            <div class="summary-label">Total Games</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $scrims->count() }}</div>
            <div class="summary-label">Total Scrims</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $users->count() }}</div>
            <div class="summary-label">Total Users</div>
        </div>
    </div>

    <h3>Data Scrim</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Title</th>
                <th>Game</th>
                <th>Date</th>
                <th>Status</th>
                <th>Teams</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scrims as $i => $scrim)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $scrim->title }}</td>
                    <td>{{ $scrim->game?->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($scrim->schedule_date)->format('d M Y') }}</td>
                    <td class="status-{{ $scrim->status }}">{{ strtoupper($scrim->status) }}</td>
                    <td>{{ $scrim->registrations_count }}/{{ $scrim->max_teams }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Data Pengguna</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Team</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $i => $user)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="role-{{ $user->role }}">{{ strtoupper($user->role) }}</td>
                    <td>{{ $user->team?->team_name ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Data Game</h3>
    <table>
        <thead>
            <tr><th>No</th><th>Game</th><th>Genre</th></tr>
        </thead>
        <tbody>
            @foreach($games as $i => $game)
                <tr><td>{{ $i + 1 }}</td><td>{{ $game->name }}</td><td>{{ $game->genre }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i:s') }} — BatamScrim Hub
    </div>
</body>
</html>
