<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Acknowledgment Letter - {{ $donation->donor->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #333; padding: 40px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a4731; padding-bottom: 15px; }
        .header img { width: 70px; height: 70px; border-radius: 50%; margin-bottom: 8px; }
        .header h1 { font-size: 16pt; color: #1a4731; margin-bottom: 2px; }
        .header p { font-size: 10pt; color: #555; }
        .letter-title { text-align: center; font-size: 14pt; font-weight: bold; color: #1a4731; margin: 25px 0; text-transform: uppercase; letter-spacing: 1px; }
        .date-line { text-align: right; margin-bottom: 20px; font-size: 11pt; }
        .recipient { margin-bottom: 20px; line-height: 1.6; }
        .body-text { margin-bottom: 15px; line-height: 1.8; text-align: justify; text-indent: 40px; }
        .donation-info { margin: 20px 0; padding: 12px 15px; background: #f9f9f9; border-left: 3px solid #1a4731; }
        .donation-info p { line-height: 1.8; }
        .donation-info strong { display: inline-block; width: 150px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table th { background: #1a4731; color: white; padding: 8px 12px; text-align: left; font-size: 11pt; }
        table td { padding: 8px 12px; border-bottom: 1px solid #ddd; font-size: 11pt; }
        table tr:nth-child(even) { background: #f9f9f9; }
        .closing { margin-top: 30px; line-height: 1.8; }
        .signature { margin-top: 50px; }
        .signature-line { border-top: 1px solid #333; width: 250px; margin-top: 50px; padding-top: 5px; }
        .footer { margin-top: 40px; text-align: center; font-size: 9pt; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        .no-print { margin-bottom: 20px; text-align: center; }
        .no-print button { background: #1a4731; color: white; border: none; padding: 10px 30px; font-size: 12pt; cursor: pointer; border-radius: 5px; }
        .no-print button:hover { background: #2d6b4d; }
        @media print {
            body { padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Print Acknowledgment Letter</button>
    </div>

    {{-- School Header --}}
    <div class="header">
        <img src="{{ asset('schoollogo/logo.svg') }}" alt="School Logo">
        <h1>{{ $schoolName }}</h1>
        @if($schoolId)<p>School ID: {{ $schoolId }}</p>@endif
        @if($schoolAddress)<p>{{ $schoolAddress }}</p>@endif
    </div>

    <div class="letter-title">Acknowledgment of Book Donation</div>

    <div class="date-line">{{ $donation->donation_date->format('F d, Y') }}</div>

    {{-- Recipient --}}
    <div class="recipient">
        <strong>{{ $donation->donor->name }}</strong><br>
        @if($donation->donor->contact_person)
            Attn: {{ $donation->donor->contact_person }}<br>
        @endif
        @if($donation->donor->address)
            {{ $donation->donor->address }}<br>
        @endif
    </div>

    <p class="body-text">
        Dear <strong>{{ $donation->donor->contact_person ?? $donation->donor->name }}</strong>,
    </p>

    <p class="body-text">
        On behalf of {{ $schoolName }}, we would like to express our sincerest gratitude for your generous donation of books to our school library. Your contribution plays a vital role in enriching the learning experiences of our students and in fostering a love of reading among them.
    </p>

    {{-- Donation Details --}}
    <div class="donation-info">
        <p><strong>Donation Date:</strong> {{ $donation->donation_date->format('F d, Y') }}</p>
        <p><strong>Total Books Donated:</strong> {{ $donation->total_books }}</p>
        @if($donation->description)
            <p><strong>Description:</strong> {{ $donation->description }}</p>
        @endif
        <p><strong>Received By:</strong> {{ $donation->receivedByUser->name ?? 'N/A' }}</p>
    </div>

    @if($donation->bookCopies->isNotEmpty())
        <p class="body-text" style="text-indent: 0; margin-top: 20px;">
            The following books have been cataloged and added to our library collection:
        </p>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Accession No.</th>
                    <th>Condition</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donation->bookCopies as $index => $copy)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $copy->book->title }}</td>
                        <td>{{ $copy->book->author ?? '-' }}</td>
                        <td style="font-family: monospace;">{{ $copy->accession_number }}</td>
                        <td style="text-transform: capitalize;">{{ $copy->condition }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p class="body-text">
        Your generosity directly impacts the educational development of our learners. The books you donated will be utilized by our students and teachers to support classroom learning and independent reading.
    </p>

    <p class="body-text">
        We truly appreciate your support and hope that this partnership will continue in the years to come. May God bless you abundantly.
    </p>

    <div class="closing">
        <p>Respectfully yours,</p>

        <div class="signature">
            <div class="signature-line">
                <strong>{{ auth()->user()->name }}</strong><br>
                <span style="font-size: 10pt; color: #555; text-transform: capitalize;">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>{{ $schoolName }}@if($schoolId) &bull; School ID: {{ $schoolId }}@endif</p>
        @if($schoolAddress)<p>{{ $schoolAddress }}</p>@endif
    </div>
</body>
</html>
