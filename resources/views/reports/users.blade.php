<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan User</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; font-size: 22px; margin-bottom: 5px; }
        h2 { text-align: center; font-size: 14px; color: #666; margin-top: 0; margin-bottom: 20px; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a1a2e; color: #f59e0b; padding: 8px 6px; text-align: left; font-size: 11px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .role-admin { color: #f59e0b; font-weight: bold; }
        .role-user { color: #3b82f6; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>LAPORAN PENGGUNA</h1>
    <h2>BatamScrim Hub — {{ now()->format('d M Y H:i') }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Team</th>
                <th>Registered</th>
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
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d M Y H:i:s') }} — BatamScrim Hub
    </div>
</body>
</html>
