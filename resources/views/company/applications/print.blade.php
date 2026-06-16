<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Data Lamaran Company - CareerHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            margin: 24px;
            background: #ffffff;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #111827;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .title {
            font-size: 24px;
            font-weight: 800;
            margin: 0;
        }

        .subtitle {
            margin: 6px 0 0;
            color: #4b5563;
            font-size: 13px;
        }

        .company-box {
            text-align: right;
            font-size: 13px;
            color: #374151;
        }

        .company-name {
            font-weight: 800;
            color: #111827;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .card {
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 12px;
        }

        .card-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .card-value {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            background: #111827;
            color: #ffffff;
            padding: 10px 8px;
            border: 1px solid #111827;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
        }

        td {
            padding: 9px 8px;
            border: 1px solid #d1d5db;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background: #f9fafb;
        }

        .status {
            font-weight: 700;
            text-transform: capitalize;
        }

        .footer {
            margin-top: 28px;
            font-size: 11px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
        }

        .print-button {
            display: inline-block;
            margin-bottom: 18px;
            padding: 10px 14px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .back-link {
            display: inline-block;
            margin-left: 8px;
            margin-bottom: 18px;
            padding: 10px 14px;
            background: #f3f4f6;
            color: #111827;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            font-size: 13px;
        }

        @media print {
            body {
                margin: 12mm;
            }

            .no-print {
                display: none !important;
            }

            .header {
                margin-top: 0;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>

<body>

<div class="no-print">
    <button onclick="window.print()" class="print-button">
        Print / Save as PDF
    </button>

    <a href="{{ route('company.applications.index') }}" class="back-link">
        Kembali
    </a>
</div>

<div class="header">
    <div>
        <h1 class="title">Data Lamaran Company</h1>
        <p class="subtitle">
            Laporan data pelamar yang masuk ke lowongan perusahaan.
        </p>
    </div>

    <div class="company-box">
        <div class="company-name">
            {{ $company->name ?? '-' }}
        </div>

        <div>
            {{ $company->user->email ?? '-' }}
        </div>

        <div>
            Dicetak: {{ now()->format('d M Y H:i') }}
        </div>
    </div>
</div>

@php
    $total = $applications->count();
    $submitted = $applications->where('status', 'submitted')->count();
    $interview = $applications->where('status', 'interview')->count();
    $accepted = $applications->where('status', 'accepted')->count();
@endphp

<div class="summary">
    <div class="card">
        <div class="card-label">Total Lamaran</div>
        <div class="card-value">{{ $total }}</div>
    </div>

    <div class="card">
        <div class="card-label">Submitted</div>
        <div class="card-value">{{ $submitted }}</div>
    </div>

    <div class="card">
        <div class="card-label">Interview</div>
        <div class="card-value">{{ $interview }}</div>
    </div>

    <div class="card">
        <div class="card-label">Accepted</div>
        <div class="card-value">{{ $accepted }}</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Applicant</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Lowongan</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Tanggal Lamar</th>
        </tr>
    </thead>

    <tbody>
        @forelse($applications as $index => $application)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    <strong>{{ $application->applicant->name ?? '-' }}</strong><br>
                    <span>{{ $application->applicant->education ?? '-' }}</span>
                </td>

                <td>{{ $application->applicant->user->email ?? '-' }}</td>

                <td>{{ $application->applicant->phone ?? '-' }}</td>

                <td>
                    <strong>{{ $application->job->title ?? '-' }}</strong><br>
                    <span>{{ ucfirst($application->job->employment_type ?? '-') }}</span>
                </td>

                <td>{{ $application->job->category->name ?? '-' }}</td>

                <td>{{ $application->job->location ?? '-' }}</td>

                <td class="status">{{ $application->status ?? '-' }}</td>

                <td>
                    {{ $application->created_at ? $application->created_at->format('d-m-Y') : '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 20px;">
                    Belum ada data lamaran.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <div>
        CareerHub - Company Application Report
    </div>

    <div>
        Total data: {{ $applications->count() }}
    </div>
</div>

<script>
    window.addEventListener('load', function () {
        // Sengaja tidak auto-print supaya user bisa cek tampilan dulu.
        // Klik tombol Print / Save as PDF untuk menyimpan PDF.
    });
</script>

</body>
</html>