<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>E-Ticket {{ $transaction->booking_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b; background: #ffffff; font-size: 12px; line-height: 1.5; }
        .page-break { page-break-after: always; }
        .page-break:last-child { page-break-after: avoid; }
        .ticket-wrapper { max-width: 650px; margin: 20px auto; border: 2px solid #0f172a; border-radius: 16px; overflow: hidden; }
        .header { background: #0f172a; color: #ffffff; padding: 20px 30px; display: table; width: 100%; }
        .header-left { display: table-cell; vertical-align: middle; width: 50%; }
        .header-right { display: table-cell; vertical-align: middle; text-align: right; width: 50%; }
        .brand-name { font-size: 22px; font-weight: 900; letter-spacing: -0.5px; }
        .brand-sub { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-top: 2px; }
        .booking-code { font-size: 18px; font-weight: 900; letter-spacing: 2px; font-family: 'Courier New', monospace; }
        .booking-label { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; }
        .status-badge { display: inline-block; background: #14b8a6; color: #0f172a; font-size: 9px; font-weight: 900; padding: 2px 8px; border-radius: 4px; text-transform: uppercase; margin-top: 4px; margin-right: 5px; }
        .body { padding: 25px 30px; }
        .route-row { display: table; width: 100%; margin-bottom: 20px; }
        .route-from, .route-to { display: table-cell; width: 40%; vertical-align: top; }
        .route-to { text-align: right; }
        .route-middle { display: table-cell; width: 20%; text-align: center; vertical-align: middle; color: #94a3b8; font-size: 18px; }
        .city-code { font-size: 32px; font-weight: 900; color: #0f172a; line-height: 1; }
        .city-time { font-size: 13px; color: #64748b; margin-top: 4px; }
        .divider { border: none; border-top: 2px dashed #cbd5e1; margin: 15px 0; }
        .details-grid { display: table; width: 100%; }
        .detail-cell { display: table-cell; vertical-align: top; padding-right: 15px; }
        .detail-label { font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: 700; letter-spacing: 1.5px; margin-bottom: 3px; }
        .detail-value { font-size: 13px; font-weight: 700; color: #0f172a; }
        .detail-value.large { font-size: 22px; font-weight: 900; color: #4f46e5; }
        .detail-value.mono { font-family: 'Courier New', monospace; font-size: 11px; color: #475569; }
        .qr-section { display: table; width: 100%; margin-top: 15px; }
        .qr-info { display: table-cell; vertical-align: middle; width: 100%; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 30px; display: table; width: 100%; font-size: 10px; color: #94a3b8; }
        .footer-left { display: table-cell; vertical-align: middle; }
        .footer-right { display: table-cell; vertical-align: middle; text-align: right; }
    </style>
</head>

<body>
    @foreach($transaction->passengers as $passenger)
        <div class="ticket-wrapper page-break">
            {{-- Header --}}
            <div class="header">
                <div class="header-left">
                    <div class="brand-name">✈ SkyTravel</div>
                    <div class="brand-sub">E-Ticket / Boarding Pass</div>
                </div>
                <div class="header-right">
                    <div class="booking-label">Booking Code</div>
                    <div class="booking-code">{{ $transaction->booking_code }}</div>
                    <div class="status-badge">{{ $transaction->status?->label() ?? 'COMPLETED' }}</div>
                </div>
            </div>

            {{-- Body --}}
            <div class="body">
                {{-- Route --}}
                <div class="route-row">
                    <div class="route-from">
                        <div class="detail-label">From</div>
                        <div class="city-code">{{ $transaction->schedule?->origin ?? '—' }}</div>
                        <div class="city-time">{{ $transaction->schedule?->departure_time?->format('H:i') ?? '—' }}</div>
                    </div>
                    <div class="route-middle">
                        ✈ →
                        <div style="font-size: 9px; margin-top: 2px; letter-spacing: 1px;">
                            {{ $transaction->schedule?->flight_number ?? '—' }}
                        </div>
                    </div>
                    <div class="route-to">
                        <div class="detail-label">To</div>
                        <div class="city-code">{{ $transaction->schedule?->destination ?? '—' }}</div>
                        <div class="city-time">{{ $transaction->schedule?->arrival_time?->format('H:i') ?? '—' }}</div>
                    </div>
                </div>

                <hr class="divider">

                {{-- Passenger Details --}}
                <div class="details-grid">
                    <div class="detail-cell" style="width: 35%;">
                        <div class="detail-label">Passenger</div>
                        <div class="detail-value">{{ $passenger->title }}. {{ $passenger->name }}</div>
                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">{{ $passenger->identity_type }}: {{ $passenger->identity_number }}</div>
                    </div>
                    <div class="detail-cell" style="width: 15%;">
                        <div class="detail-label">Seat</div>
                        <div class="detail-value large">{{ $passenger->seat_number }}</div>
                    </div>
                    <div class="detail-cell" style="width: 25%;">
                        <div class="detail-label">Flight Date</div>
                        <div class="detail-value">{{ $transaction->schedule?->departure_time?->format('d M Y') ?? '—' }}</div>
                    </div>
                    <div class="detail-cell" style="width: 25%;">
                        <div class="detail-label">Ticket No.</div>
                        <div class="detail-value mono">{{ $passenger->ticket_number }}</div>
                    </div>
                </div>

                <hr class="divider">

                {{-- Information --}}
                <div class="qr-section">
                    <div class="qr-info">
                        <div class="detail-label">Boarding Instructions</div>
                        <p style="font-size: 11px; color: #475569; margin-top: 4px; line-height: 1.6;">
                            Present this e-ticket at the boarding gate. Arrive at least <strong>60 minutes</strong>
                            before departure. A valid government-issued photo ID matching the name on this ticket
                            is required.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="footer">
                <div class="footer-left">
                    Purchased By: {{ $transaction->customer_name }} ({{ $transaction->customer_phone }})
                </div>
                <div class="footer-right">
                    Issued: {{ $transaction->created_at->format('d M Y, H:i') }}
                </div>
            </div>
        </div>
    @endforeach
</body>

</html>
