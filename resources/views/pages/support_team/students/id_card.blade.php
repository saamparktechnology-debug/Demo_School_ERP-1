<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Student ID Card' }} | {{ Qs::getSystemName() }}</title>
    <link rel="icon" href="{{ asset('global_assets/images/favicon.png') }}">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 24px;
            color: #1f2937;
        }
        .toolbar {
            max-width: 960px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-print { background: #1b2d6b; color: #fff; }
        .btn-back { background: #e5e7eb; color: #1f2937; }
        .cards-grid {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            justify-content: center;
        }
        .id-card {
            width: 340px;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            border: 1px solid #d1d5db;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .id-header {
            background: linear-gradient(135deg, #0f2461 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 3px solid #f59e0b;
        }
        .id-header img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 50%;
            padding: 2px;
            flex-shrink: 0;
        }
        .id-header-text h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .id-header-text p {
            margin: 2px 0 0;
            font-size: 10.5px;
            opacity: 0.9;
        }
        .id-badge {
            text-align: center;
            background: #fef3c7;
            color: #92400e;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 4px 0;
            text-transform: uppercase;
        }
        .id-body {
            padding: 14px 16px 10px;
            text-align: center;
        }
        .student-photo {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1d4ed8;
            margin-bottom: 8px;
        }
        .student-name {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #111827;
        }
        .student-adm {
            margin: 2px 0 12px;
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 12px;
        }
        .info-table td {
            padding: 4px 6px;
            border-bottom: 1px solid #f3f4f6;
        }
        .info-table td.label {
            color: #6b7280;
            font-weight: 600;
            width: 42%;
        }
        .info-table td.val {
            color: #111827;
            font-weight: 600;
        }
        .id-footer {
            background: #f9fafb;
            padding: 10px 16px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 10.5px;
            color: #4b5563;
        }
        .sig-box {
            text-align: center;
        }
        .sig-line {
            width: 95px;
            border-top: 1px solid #374151;
            margin-bottom: 2px;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .id-card {
                box-shadow: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="toolbar">
    <a href="javascript:window.close()" onclick="if(window.history.length > 1){ window.history.back(); return false; }" class="btn btn-back">&larr; Back</a>
    <button onclick="window.print()" class="btn btn-print">Print ID Card{{ $students->count() > 1 ? 's' : '' }}</button>
</div>

<div class="cards-grid">
    @foreach($students as $sr)
        <div class="id-card">
            <div class="id-header">
                @php $logoVal = Qs::getSetting('logo'); @endphp
                <img src="{{ $logoVal ? (\Illuminate\Support\Str::startsWith($logoVal, ['http://', 'https://']) ? $logoVal : asset(ltrim($logoVal, '/'))) : asset('global_assets/images/logo.png') }}" alt="{{ Qs::getSystemName() }}">
                <div class="id-header-text">
                    <h2>{{ Qs::getSystemName() }}</h2>
                    <p>{{ Qs::getSetting('address') }}</p>
                </div>
            </div>
            <div class="id-badge">Student Identity Card</div>
            <div class="id-body">
                <img class="student-photo" src="{{ $sr->user->photo }}" alt="{{ $sr->user->name }}">
                <h3 class="student-name">{{ $sr->user->name }}</h3>
                <div class="student-adm">{{ $sr->adm_no }}</div>

                <table class="info-table">
                    <tr>
                        <td class="label">Class / Section</td>
                        <td class="val">{{ $sr->my_class->name ?? '-' }} {{ $sr->section->name ?? '' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Session</td>
                        <td class="val">{{ $sr->session }}</td>
                    </tr>
                    <tr>
                        <td class="label">Date of Birth</td>
                        <td class="val">{{ $sr->user->dob ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Blood Group</td>
                        <td class="val">{{ optional($sr->user->blood_group)->name ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Phone</td>
                        <td class="val">{{ $sr->user->phone ?: ($sr->user->phone2 ?: Qs::getSetting('phone')) }}</td>
                    </tr>
                </table>
            </div>
            <div class="id-footer">
                <div>
                    <div><strong>Tel:</strong> {{ Qs::getSetting('phone') }}</div>
                    <div><strong>Email:</strong> {{ Qs::getSetting('system_email') }}</div>
                </div>
                <div class="sig-box">
                    <div class="sig-line"></div>
                    <span>Principal / Authority</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

</body>
</html>
