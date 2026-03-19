<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office Transactions</title>
    <style>
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            margin: 0;
            background-color: #f7f8fa;
        }
        .page {
            max-width: 960px;
            margin: 0 auto;
            padding: 48px 24px 64px;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            letter-spacing: 0.2px;
        }
        .header .actions a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            background: #198754;
            color: #fff;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }
        thead {
            background: #0f172a;
            color: #fff;
        }
        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        th:last-child, td:last-child {
            text-align: right;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .empty-state {
            padding: 48px;
            text-align: center;
            color: #6b7280;
        }
        .office-name {
            font-size: 12px;
            color: #6b7280;
            display: block;
            margin-top: 4px;
        }
        .amount-cell {
            min-width: 120px;
        }
        .amount-cell span {
            float: right;
        }
        .credit {
            color: #16a34a;
        }
        .debit {
            color: #dc2626;
        }
        .eyebrow {
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 4px;
            color: #3a4153;
        }
    </style>
</head>
<body>
<div class="page">
    <header class="header">
        <div>
            <p class="eyebrow">Office Transactions</p>
            <h1>Transactions Grid</h1>
        </div>
        <div class="actions">
            <a href="/transactions/create">+ Add Transaction</a>
        </div>
    </header>

    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Description</th>
            <th class="amount-cell">Credit</th>
            <th class="amount-cell">Debit</th>
            <th class="amount-cell">Running Balance</th>
        </tr>
        </thead>
        <tbody>
        @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->transaction_date?->format('m/d/Y') ?? '-' }}</td>
                <td>
                    {{ $transaction->description }}
                    @if($transaction->office)
                        <span class="office-name">{{ $transaction->office->name }}</span>
                    @endif
                </td>
                <td class="amount-cell">
                    <span class="credit">
                        {{ $transaction->credit_amount ? number_format($transaction->credit_amount, 2) : '-' }}
                    </span>
                </td>
                <td class="amount-cell">
                    <span class="debit">
                        {{ $transaction->debit_amount ? number_format($transaction->debit_amount, 2) : '-' }}
                    </span>
                </td>
                <td class="amount-cell">
                    {{ $transaction->running_balance ? number_format($transaction->running_balance, 2) : '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="empty-state">
                    No transactions yet. Click “+ Add Transaction” to get started.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
