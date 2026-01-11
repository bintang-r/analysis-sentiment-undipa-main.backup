<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analisis Sentimen</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }
        .info-box {
            background-color: #f8f9fa;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        .info-box table {
            width: 100%;
        }
        .info-box td {
            padding: 4px 8px;
        }
        .stats {
            margin-bottom: 20px;
        }
        .stats table {
            width: 100%;
            border-collapse: collapse;
        }
        .stats td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
        }
        .stats .label {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #2c3e50;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        .data-table td {
            border: 1px solid #dee2e6;
            padding: 6px;
            font-size: 10px;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            color: white;
        }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-primary { background-color: #007bff; }
        .badge-info { background-color: #17a2b8; }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ANALISIS SENTIMEN</h1>
        <p>{{ config('app.name') }}</p>
        <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td style="width: 150px;"><strong>Periode:</strong></td>
                <td>{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</td>
            </tr>
            @if($socialMedia)
            <tr>
                <td><strong>Media Sosial:</strong></td>
                <td>{{ strtoupper($socialMedia->name_232187) }}</td>
            </tr>
            @endif
            @if($status)
            <tr>
                <td><strong>Status Sentimen:</strong></td>
                <td>{{ strtoupper($status) }}</td>
            </tr>
            @endif
        </table>
    </div>

    <table style="width: 100%; margin: 20px 0;">
        <tr>
            <td style="width: 50%; vertical-align: top; padding-right: 15px;">
                <h3 style="margin-bottom: 15px; text-align: center;">Distribusi Sentimen</h3>
                
                @php
                    $positifPercent = $statistics['positif_percent'];
                    $negatifPercent = $statistics['negatif_percent'];
                    $netralPercent = $statistics['netral_percent'];
                    
                    $positifAngle = ($positifPercent / 100) * 360;
                    $negatifAngle = ($negatifPercent / 100) * 360;
                    $netralAngle = ($netralPercent / 100) * 360;
                    
                    function polarToCartesian($centerX, $centerY, $radius, $angleInDegrees) {
                        $angleInRadians = ($angleInDegrees - 90) * pi() / 180.0;
                        return [
                            'x' => $centerX + ($radius * cos($angleInRadians)),
                            'y' => $centerY + ($radius * sin($angleInRadians))
                        ];
                    }
                    
                    function describeSvgArc($x, $y, $radius, $startAngle, $endAngle) {
                        $start = polarToCartesian($x, $y, $radius, $endAngle);
                        $end = polarToCartesian($x, $y, $radius, $startAngle);
                        $largeArcFlag = $endAngle - $startAngle <= 180 ? "0" : "1";
                        return "M {$x} {$y} L {$start['x']} {$start['y']} A {$radius} {$radius} 0 {$largeArcFlag} 0 {$end['x']} {$end['y']} Z";
                    }
                    
                    $centerX = 100;
                    $centerY = 100;
                    $radius = 90;
                    
                    $startAngle = 0;
                    $positifPath = describeSvgArc($centerX, $centerY, $radius, $startAngle, $startAngle + $positifAngle);
                    
                    $startAngle += $positifAngle;
                    $negatifPath = describeSvgArc($centerX, $centerY, $radius, $startAngle, $startAngle + $negatifAngle);
                    
                    $startAngle += $negatifAngle;
                    $netralPath = describeSvgArc($centerX, $centerY, $radius, $startAngle, $startAngle + $netralAngle);
                @endphp
                
                <div style="text-align: center;">
                    <svg width="200" height="200" viewBox="0 0 200 200" style="margin: 0 auto;">
                        @if($positifPercent > 0)
                            <path d="{{ $positifPath }}" fill="#28a745" stroke="#fff" stroke-width="1"/>
                        @endif
                        @if($negatifPercent > 0)
                            <path d="{{ $negatifPath }}" fill="#dc3545" stroke="#fff" stroke-width="1"/>
                        @endif
                        @if($netralPercent > 0)
                            <path d="{{ $netralPath }}" fill="#007bff" stroke="#fff" stroke-width="1"/>
                        @endif
                    </svg>
                </div>
                
                <table style="width: 100%; margin-top: 15px; font-size: 11px;">
                    <tr>
                        <td style="padding: 5px;">
                            <span style="display: inline-block; width: 15px; height: 15px; background-color: #28a745; margin-right: 5px; vertical-align: middle;"></span>
                            <strong>Positif:</strong> {{ $statistics['positif'] }} ({{ $positifPercent }}%)
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;">
                            <span style="display: inline-block; width: 15px; height: 15px; background-color: #dc3545; margin-right: 5px; vertical-align: middle;"></span>
                            <strong>Negatif:</strong> {{ $statistics['negatif'] }} ({{ $negatifPercent }}%)
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;">
                            <span style="display: inline-block; width: 15px; height: 15px; background-color: #007bff; margin-right: 5px; vertical-align: middle;"></span>
                            <strong>Netral:</strong> {{ $statistics['netral'] }} ({{ $netralPercent }}%)
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 50%; vertical-align: top; padding-left: 15px;">
                <h3 style="margin-bottom: 15px;">Ringkasan Statistik</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td class="label" style="border: 1px solid #dee2e6; padding: 8px; background-color: #f8f9fa; font-weight: bold;">Total Komentar</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                            <strong style="font-size: 18px;">{{ $statistics['total'] }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td class="label" style="border: 1px solid #dee2e6; padding: 8px; background-color: #f8f9fa; font-weight: bold;">Positif</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                            <strong style="font-size: 16px;">{{ $statistics['positif'] }}</strong><br>
                            <span class="badge badge-success">{{ $statistics['positif_percent'] }}%</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label" style="border: 1px solid #dee2e6; padding: 8px; background-color: #f8f9fa; font-weight: bold;">Negatif</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                            <strong style="font-size: 16px;">{{ $statistics['negatif'] }}</strong><br>
                            <span class="badge badge-danger">{{ $statistics['negatif_percent'] }}%</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="label" style="border: 1px solid #dee2e6; padding: 8px; background-color: #f8f9fa; font-weight: bold;">Netral</td>
                        <td style="border: 1px solid #dee2e6; padding: 8px; text-align: center;">
                            <strong style="font-size: 16px;">{{ $statistics['netral'] }}</strong><br>
                            <span class="badge badge-primary">{{ $statistics['netral_percent'] }}%</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <h3 style="margin-bottom: 10px;">Detail Data Komentar</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 80px;">Tanggal</th>
                <th style="width: 70px;">Media Sosial</th>
                <th>Komentar</th>
                <th style="width: 60px;">Sentimen</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $index => $comment)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($comment->created_at_232187)->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge badge-info">
                            {{ strtoupper($comment->social_media->name_232187 ?? '-') }}
                        </span>
                    </td>
                    <td>{{ $comment->comment_232187 }}</td>
                    <td style="text-align: center;">
                        <span class="badge {{ $comment->status_232187 === 'positif' ? 'badge-success' : ($comment->status_232187 === 'negatif' ? 'badge-danger' : 'badge-primary') }}">
                            {{ strtoupper($comment->status_232187) }}
                        </span>
                    </td>
                </tr>
                @if(($index + 1) % 20 == 0 && $index + 1 < $comments->count())
                    </tbody>
                </table>
                <div class="page-break"></div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 25px;">No</th>
                            <th style="width: 80px;">Tanggal</th>
                            <th style="width: 70px;">Media Sosial</th>
                            <th>Komentar</th>
                            <th style="width: 60px;">Sentimen</th>
                        </tr>
                    </thead>
                    <tbody>
                @endif
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">
                        Tidak ada data komentar yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} {{ config('app.name') }} - Laporan ini digenerate secara otomatis</p>
    </div>
</body>
</html>
