<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BudgetPulse — Kontrola wydatków</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 40px 16px; }
        .container { max-width: 820px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .header-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        h1 { margin: 0; font-size: 26px; color: #0f172a; }
        .badge { background: #059669; color: #fff; padding: 10px 16px; border-radius: 8px; font-weight: 600; font-size: 15px; }
        .btn-logout { background: #e2e8f0; color: #0f172a; border: none; padding: 10px 14px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; }
        .btn-logout:hover { background: #cbd5e1; }
        .card { background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 24px; }
        .card h2 { margin: 0 0 16px 0; font-size: 18px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; }
        input, select { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; font-size: 14px; width: 100%; box-sizing: border-box; }
        .btn-primary { grid-column: 1 / -1; background: #0f172a; color: #fff; border: none; padding: 11px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-primary:hover { background: #1e293b; }
        .table-wrap { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #f8fafc; padding: 12px 16px; font-size: 12px; text-transform: uppercase; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        td { padding: 14px 16px; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
        .text-right { text-align: right; }
        .empty { padding: 24px; text-align: center; color: #94a3b8; }
        .btn-delete { background: none; border: none; color: #dc2626; cursor: pointer; font-size: 13px; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>BudgetPulse</h1>
            <div class="header-right">
                <div class="badge">
                    Suma wydatków: {{ number_format($total, 2, ',', ' ') }} zł
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        Wyloguj ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <h2>Dodaj wydatek</h2>
            <form action="{{ route('expenses.store') }}" method="POST" class="form-grid">
                @csrf
                <input type="text" name="title" placeholder="Opis (np. Zakupy)" required>
                <select name="category">
                    <option value="Jedzenie">Jedzenie</option>
                    <option value="Rachunki">Rachunki</option>
                    <option value="Transport">Transport</option>
                    <option value="Inne">Inne</option>
                </select>
                <input type="number" step="0.01" name="amount" placeholder="Kwota (zł)" required>
                <input type="date" name="spent_at" value="{{ date('Y-m-d') }}" required>
                <button type="submit" class="btn-primary">Zapisz wydatek</button>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Opis</th>
                        <th>Kategoria</th>
                        <th class="text-right">Kwota</th>
                        <th class="text-right">Akcja</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->spent_at }}</td>
                            <td><strong>{{ $expense->title }}</strong></td>
                            <td>{{ $expense->category }}</td>
                            <td class="text-right"><strong>{{ number_format($expense->amount, 2, ',', ' ') }} zł</strong></td>
                            <td class="text-right">
                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Usuń</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Brak zapisanych wydatków na tym koncie. Dodaj pierwszy powyżej.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
