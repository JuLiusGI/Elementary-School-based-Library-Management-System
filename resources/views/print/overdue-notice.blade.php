<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Overdue Notice - {{ $student->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #333; padding: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a4731; padding-bottom: 15px; }
        .header img { width: 70px; height: 70px; border-radius: 50%; margin-bottom: 8px; }
        .header h1 { font-size: 16pt; color: #1a4731; margin-bottom: 2px; }
        .header p { font-size: 10pt; color: #555; }
        .notice-title { text-align: center; font-size: 14pt; font-weight: bold; color: #ff6b6b; margin: 20px 0; text-transform: uppercase; letter-spacing: 1px; }
        .date-line { text-align: right; margin-bottom: 20px; font-size: 11pt; }
        .recipient { margin-bottom: 20px; line-height: 1.6; }
        .body-text { margin-bottom: 15px; line-height: 1.6; text-align: justify; }
        .student-info { margin: 15px 0; padding: 10px 15px; background: #f9f9f9; border-left: 3px solid #1a4731; }
        .student-info p { line-height: 1.8; }
        .student-info strong { display: inline-block; width: 130px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table th { background: #1a4731; color: white; padding: 8px 12px; text-align: left; font-size: 11pt; }
        table td { padding: 8px 12px; border-bottom: 1px solid #ddd; font-size: 11pt; }
        table tr:nth-child(even) { background: #f9f9f9; }
        .total-row { font-weight: bold; border-top: 2px solid #1a4731; }
        .total-row td { padding-top: 10px; }
        .closing { margin-top: 30px; line-height: 1.6; }
        .signature { margin-top: 40px; }
        .signature-line { border-top: 1px solid #333; width: 250px; margin-top: 40px; padding-top: 5px; }
        .footer { margin-top: 40px; text-align: center; font-size: 9pt; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        .cut-line { margin: 30px 0; border-top: 1px dashed #999; position: relative; }
        .cut-line span { position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: white; padding: 0 10px; font-size: 9pt; color: #999; }
        .acknowledgment { padding: 15px 0; }
        .acknowledgment h3 { font-size: 11pt; margin-bottom: 10px; }
        .ack-fields p { line-height: 2.2; }
        .ack-line { border-bottom: 1px solid #333; display: inline-block; width: 200px; }
        @media print {
            body { padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    {{-- Print Button --}}
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #1a4731; color: white; border: none; border-radius: 5px; font-size: 12pt; cursor: pointer;">Print Notice</button>
        <button onclick="window.close()" style="padding: 10px 30px; background: #999; color: white; border: none; border-radius: 5px; font-size: 12pt; cursor: pointer; margin-left: 10px;">Close</button>
    </div>

    {{-- Header --}}
    <div class="header">
        <img src="{{ asset('schoollogo/logo.svg') }}" alt="School Logo">
        <h1>{{ $schoolName }}</h1>
        <p>@if($schoolAddress){{ $schoolAddress }} | @endif School ID: {{ $schoolId }}</p>
        <p>Library Management System</p>
    </div>

    <div class="notice-title">Overdue Book Notice</div>

    <div class="date-line">Date: {{ now()->format('F d, Y') }}</div>

    <div class="recipient">
        <p>Dear <strong>{{ $student->guardian_name ?: 'Parent/Guardian' }}</strong>,</p>
    </div>

    <div class="body-text">
        <p>This is to inform you that your child/ward has overdue library book(s) that have not been returned past the due date. We kindly request your assistance in ensuring the book(s) listed below are returned to the school library as soon as possible.</p>
    </div>

    {{-- Student Info --}}
    <div class="student-info">
        <p><strong>Student Name:</strong> {{ $student->full_name }}</p>
        <p><strong>LRN:</strong> {{ $student->lrn }}</p>
        <p><strong>Grade & Section:</strong> {{ $student->grade_level_label }}{{ $student->section ? ' - ' . $student->section : '' }}</p>
        @if($student->guardian_contact)
            <p><strong>Contact Number:</strong> {{ $student->guardian_contact }}</p>
        @endif
    </div>

    {{-- Overdue Books Table --}}
    <table>
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Accession #</th>
                <th>Date Borrowed</th>
                <th>Due Date</th>
                <th>Days Overdue</th>
                @if($fineEnabled)
                    <th style="text-align: right;">Fine (₱)</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php $totalFine = 0; @endphp
            @foreach($overdueBooks as $borrowing)
                @php
                    $daysOverdue = (int) $borrowing->due_date->diffInDays(now()->startOfDay());
                    $fine = $fineEnabled ? $daysOverdue * $finePerDay : 0;
                    $totalFine += $fine;
                @endphp
                <tr>
                    <td>{{ $borrowing->bookCopy->book->title }}</td>
                    <td>{{ $borrowing->bookCopy->accession_number }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>{{ $daysOverdue }}</td>
                    @if($fineEnabled)
                        <td style="text-align: right;">{{ number_format($fine, 2) }}</td>
                    @endif
                </tr>
            @endforeach
            @if($fineEnabled)
                <tr class="total-row">
                    <td colspan="5" style="text-align: right;">Total Fine:</td>
                    <td style="text-align: right;">₱{{ number_format($totalFine, 2) }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    @if($fineEnabled)
        <div class="body-text">
            <p>Please note that a fine of <strong>₱{{ number_format($finePerDay, 2) }} per day</strong> per book is applied for overdue items. The fine will continue to accrue until the book(s) are returned.</p>
        </div>
    @endif

    <div class="body-text">
        <p>Please ensure the book(s) are returned in good condition. If the book has been lost or damaged, please coordinate with the librarian for replacement or settlement.</p>
    </div>

    <div class="closing">
        <p>Thank you for your cooperation.</p>
    </div>

    <div class="signature">
        <p>Respectfully,</p>
        <div class="signature-line">
            <p><strong>{{ auth()->user()->name }}</strong></p>
            <p style="font-size: 10pt; color: #555; text-transform: capitalize;">{{ ucfirst(auth()->user()->role) }}</p>
        </div>
    </div>

    {{-- Cut Line & Acknowledgment Slip --}}
    <div class="cut-line"><span>-- Cut Here --</span></div>

    <div class="acknowledgment">
        <h3>Acknowledgment Slip</h3>
        <p style="font-size: 10pt; margin-bottom: 10px;">Please sign below and return this slip to the school library.</p>
        <div class="ack-fields">
            <p>I, <span class="ack-line"></span>, parent/guardian of <strong>{{ $student->full_name }}</strong>, acknowledge receipt of this overdue book notice.</p>
            <p style="margin-top: 15px;">I commit to returning the overdue book(s) by: <span class="ack-line"></span></p>
            <p style="margin-top: 25px;">Signature: <span class="ack-line"></span> &nbsp;&nbsp; Date: <span class="ack-line" style="width: 120px;"></span></p>
        </div>
    </div>

    <div class="footer">
        <p>{{ $schoolName }} &middot; Library Management System &middot; Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>
</body>
</html>
