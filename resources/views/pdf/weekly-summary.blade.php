<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fintrace Weekly Financial Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.45;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: -0.3px;
        }
        .subtitle {
            color: #475569;
            font-size: 11px;
            margin-top: 2px;
        }
        .meta {
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .kpi-table td {
            width: 33.33%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 16px;
            font-weight: bold;
        }
        .green { color: #059669; }
        .red { color: #e11d48; }
        .slate { color: #0f172a; }
        .badge {
            display: inline-block;
            font-size: 9px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
            margin-top: 4px;
            background: #e2e8f0;
            color: #334155;
        }
        .narrative-box {
            margin-top: 16px;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #eff6ff;
            border-left: 4px solid #2563eb;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            margin: 16px 0 8px 0;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        .data-table th {
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            font-size: 10px;
            padding: 7px 8px;
        }
        .data-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 7px 8px;
            font-size: 10px;
        }
        .right { text-align: right; }
        .bar-track {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }
        .bar-fill-expense {
            height: 8px;
            background: #e11d48;
        }
        .bar-fill-merchant {
            height: 8px;
            background: #2563eb;
        }
        .footer {
            margin-top: 24px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 9px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
@php
    $agg = $summary->sql_aggregates ?? [];
    $wow = $agg['week_over_week'] ?? [];
    $categories = collect($agg['by_category'] ?? [])->where('type', 'expense')->values();
    $merchants = collect($agg['top_expense_merchants'] ?? [])->values();
    $totalExpense = max((float) $summary->total_expense, 1);
    $netCashflow = (float) ($agg['net_cashflow'] ?? ((float) $summary->total_income - (float) $summary->total_expense));
    $expPct = $wow['expense_change_percent'] ?? null;
    $rupiah = fn ($val) => ($val < 0 ? '-Rp ' : 'Rp ') . number_format(abs((float) $val), 0, ',', '.');
@endphp

    <table class="header">
        <tr>
            <td>
                <div class="brand">Fintrace — Laporan Keuangan Mingguan</div>
                <div class="subtitle">
                    Periode:
                    <strong>{{ \Illuminate\Support\Carbon::parse($summary->week_start_date)->format('d M Y') }}</strong>
                    s.d.
                    <strong>{{ \Illuminate\Support\Carbon::parse($summary->week_end_date)->format('d M Y') }}</strong>
                </div>
            </td>
            <td class="meta">
                Akun: {{ $user->name }}<br>
                {{ $user->email }}<br>
                Dibuat: {{ \Illuminate\Support\Carbon::parse($summary->generated_at)->format('d M Y H:i') }}
            </td>
        </tr>
    </table>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Total Pemasukan</div>
                <div class="kpi-value green">{{ $rupiah($summary->total_income) }}</div>
                <div class="badge">Minggu lalu: {{ $rupiah($wow['previous_income'] ?? 0) }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Pengeluaran</div>
                <div class="kpi-value red">{{ $rupiah($summary->total_expense) }}</div>
                <div class="badge">
                    @if (! is_null($expPct))
                        {{ $expPct > 0 ? '+' : '' }}{{ $expPct }}% vs minggu lalu
                    @else
                        Minggu lalu: {{ $rupiah($wow['previous_expense'] ?? 0) }}
                    @endif
                </div>
            </td>
            <td>
                <div class="kpi-label">Net Cashflow</div>
                <div class="kpi-value {{ $netCashflow >= 0 ? 'green' : 'red' }}">{{ $rupiah($netCashflow) }}</div>
                <div class="badge">{{ $agg['transaction_count'] ?? 0 }} transaksi tercatat</div>
            </td>
        </tr>
    </table>

    <div class="narrative-box">
        <div class="kpi-label" style="color:#1d4ed8;">Ringkasan AI (Gemini)</div>
        <div>{{ $summary->ai_narrative }}</div>
    </div>

    <div class="section-title">Pengeluaran per Kategori</div>
    @if ($categories->isEmpty())
        <p style="color:#64748b; font-size:10px;">Tidak ada data pengeluaran pada periode ini.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:32%;">Kategori</th>
                    <th style="width:12%;" class="right">Tx</th>
                    <th style="width:24%;">Proporsi</th>
                    <th style="width:10%;" class="right">%</th>
                    <th style="width:22%;" class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $cat)
                    @php $pct = min(100, round(((float) ($cat['total'] ?? 0) / $totalExpense) * 100, 1)); @endphp
                    <tr>
                        <td>{{ $cat['category'] ?? 'Tanpa Kategori' }}</td>
                        <td class="right">{{ $cat['count'] ?? 0 }}</td>
                        <td>
                            <div class="bar-track">
                                <div class="bar-fill-expense" style="width: {{ $pct }}%;"></div>
                            </div>
                        </td>
                        <td class="right">{{ $pct }}%</td>
                        <td class="right">{{ $rupiah($cat['total'] ?? 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="section-title">Merchant Pengeluaran Terbesar</div>
    @if ($merchants->isEmpty())
        <p style="color:#64748b; font-size:10px;">Tidak ada data merchant pada periode ini.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:32%;">Merchant</th>
                    <th style="width:12%;" class="right">Tx</th>
                    <th style="width:24%;">Proporsi</th>
                    <th style="width:10%;" class="right">%</th>
                    <th style="width:22%;" class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($merchants as $m)
                    @php $pct = min(100, round(((float) ($m['total'] ?? 0) / $totalExpense) * 100, 1)); @endphp
                    <tr>
                        <td>{{ $m['merchant'] ?? '-' }}</td>
                        <td class="right">{{ $m['count'] ?? 0 }}</td>
                        <td>
                            <div class="bar-track">
                                <div class="bar-fill-merchant" style="width: {{ $pct }}%;"></div>
                            </div>
                        </td>
                        <td class="right">{{ $pct }}%</td>
                        <td class="right">{{ $rupiah($m['total'] ?? 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dihasilkan otomatis oleh <strong>Fintrace</strong> — Automated Personal Financial Tracker &amp; Auditor (Gmail API + Gemini AI)
    </div>
</body>
</html>