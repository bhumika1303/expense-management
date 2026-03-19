<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Transaction</title>
    <style>
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f3f4f6;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
        }
        .panel {
            width: min(560px, 100%);
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
            padding: 32px;
        }
        .header{
            display: flex;
            justify-content: space-between;
        }
        h1 {
            margin: 0 0 24px;
            font-size: 26px;
        }
        .header a{
            text-decoration: none;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        label {
            font-weight: 600;
            font-size: 14px;
            color: #0f172a;
        }
        select,
        input,
        textarea {
            font-size: 16px;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #fff;
            outline: none;
            transition: border 0.2s ease;
        }
        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }
        .form-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 18px;
        }
        .form-table th,
        .form-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        .form-table th {
            font-weight: 600;
            text-align: left;
            width: 32%;
            color: #0f172a;
        }
        .form-table td {
            padding-left: 0;
            text-align: right;
        }
        .form-table select,
        .form-table input,
        .form-table textarea {
            width: 90%;
        }
        .actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 12px;
            gap: 5px;
        }
        .actions a {
            font-size: 14px;
            color: #4b5563;
            text-decoration: none;
        }
        .primary-btn {
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 15px;
            cursor: pointer;
        }
        .secondary-btn {
            background: #686b72;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 15px;
            cursor: pointer;
        }
        .errors {
            padding: 12px 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #991b1b;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="panel">
<div class="header">
    <h1>New Transaction</h1>
    <a href="{{ route('office-transactions.index') }}">X</a>
</div>

    @if ($errors->any())
        <div class="errors">
            <p><strong>Fix the following issues:</strong></p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('office-transactions.store') }}">
        @csrf
        <table class="form-table">
            <tr>
                <th><label for="transaction_type">Transaction type</label>
                </th>
                <td>
                    <select id="transaction_type" name="transaction_type" required>
                        <option value="credit"{{ old('transaction_type') === 'credit' ? ' selected' : '' }}>Credit</option>
                        <option value="debit"{{ old('transaction_type') === 'debit' ? ' selected' : '' }}>Debit</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="amount">Amount</label></th>
                <td>
                    <input id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" required>
                </td>
            </tr>
            <tr>
                <th><label for="description">Description</label></th>
                <td>
                    <textarea id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                </td>
            </tr>
        </table>
        <div class="actions">
          
            <button class="primary-btn" type="submit">Save</button>
            <button type="button" class="secondary-btn" onclick="window.location.href='{{ route('office-transactions.index') }}'">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>
