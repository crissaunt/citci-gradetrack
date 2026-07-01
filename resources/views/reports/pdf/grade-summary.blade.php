<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grade Summary — {{ $subject->code }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; font-size: 12px; color: #111827; padding: 24px; }
        .header { margin-bottom: 20px; border-bottom: 2px solid #1e3a5f; padding-bottom: 12px; }
        .header h1 { font-size: 18px; font-weight: 800; color: #1e3a5f; margin-bottom: 4px; }
        .header p { font-size: 12px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f3f4f6; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        tr:nth-child(even) { background: #f9fafb; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-pass { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
        .badge-fail { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 2px 8px; border-radius: 9999px; font-weight: 700; font-size: 10px; }
        .footer { margin-top: 20px; font-size: 10px; color: #9ca3af; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Grade Summary Report</h1>
        <p>{{ $subject->code }} — {{ $subject->name }} · Generated on {{ $generatedAt }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Student ID</th>
                <th class="text-center">Initial Grade</th>
                <th class="text-center">Quarterly Grade</th>
                <th>Rating</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $enrollment)
            @php
                $summary = $summaries->get($enrollment->student_id)?->get('final');
            @endphp
            <tr>
                <td style="font-weight:600;">{{ $enrollment->student->name }}</td>
                <td>{{ $enrollment->student->student_id ?? 'N/A' }}</td>
                <td class="text-center">{{ $summary ? number_format($summary->weighted_average, 2) : '—' }}</td>
                <td class="text-center" style="font-weight:700;">{{ $summary ? (int) $summary->final_grade : '—' }}</td>
                <td>{{ $summary ? $summary->grade_equivalent : '—' }}</td>
                <td class="text-center">
                    @if($summary)
                        <span class="{{ $summary->is_passing ? 'badge-pass' : 'badge-fail' }}">
                            {{ $summary->is_passing ? 'Passed' : 'Failed' }}
                        </span>
                    @else — @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total students: {{ $enrollments->count() }} · CITCI GradeTrack
    </div>
</body>
</html>
