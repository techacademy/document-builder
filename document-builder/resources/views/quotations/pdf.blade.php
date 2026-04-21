<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $quotation->reference_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { margin: 36px 38px 70px 38px; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            background: #ffffff;
        }

        /* Page Layout */
        .page { padding: 32px 38px 80px 38px; }

        /* Header */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #1e293b;
        }
        .header-left  { display: table-cell; vertical-align: middle; width: 55%; }
        .header-right { display: table-cell; vertical-align: middle; text-align: right; }

        .logo-img { max-height: 54px; max-width: 160px; margin-bottom: 6px; display: block; }
        .company-name-text {
            font-size: 17px;
            font-weight: bold;
            color: #1e293b;
            letter-spacing: 0.3px;
            margin-bottom: 4px;
        }
        .company-meta { font-size: 9px; color: #64748b; line-height: 1.65; }

        .doc-label {
            font-size: 28px;
            font-weight: bold;
            color: #1e293b;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .ref-badge {
            display: inline-block;
            margin-top: 6px;
            background: #1e293b;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            padding: 3px 10px;
            border-radius: 3px;
            letter-spacing: 0.5px;
        }

        /* Info Strip */
        .info-strip {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }
        .info-strip-left  { display: table-cell; width: 60%; padding: 12px 14px; vertical-align: top; border-right: 1px solid #e2e8f0; }
        .info-strip-right { display: table-cell; width: 40%; padding: 12px 14px; vertical-align: top; }

        .info-label { font-size: 8.5px; font-weight: bold; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px; margin-bottom: 2px; }
        .info-value { font-size: 10.5px; color: #1e293b; font-weight: bold; margin-bottom: 8px; }

        .meta-row { display: table; width: 100%; margin-bottom: 4px; }
        .meta-key { display: table-cell; width: 90px; font-size: 9.5px; font-weight: bold; color: #64748b; }
        .meta-val { display: table-cell; font-size: 9.5px; color: #334155; }

        /* Subject */
        .subject-line {
            font-size: 13px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Section heading */
        .section-heading {
            font-size: 10px;
            font-weight: bold;
            color: #1e293b;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 5px;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .items-table thead tr { background-color: #1e293b; }
        .items-table thead th {
            padding: 7px 10px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .items-table thead th.r { text-align: right; }
        .items-table thead th.c { text-align: center; }
        .items-table tbody tr { border-bottom: 1px solid #e2e8f0; }
        .items-table tbody tr:nth-child(even) { background-color: #f8fafc; }
        .items-table tbody td {
            padding: 8px 10px;
            vertical-align: top;
            font-size: 10px;
            color: #334155;
        }
        .items-table tbody td.r { text-align: right; }
        .items-table tbody td.c { text-align: center; }
        .item-name { font-weight: bold; color: #1e293b; font-size: 10.5px; }
        .item-desc { color: #64748b; margin-top: 3px; font-size: 9px; line-height: 1.5; }

        /* Total */
        .total-wrap { margin-bottom: 22px; }
        .total-row-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .total-row-table td { padding: 5px 10px; font-size: 10px; border-top: 1px solid #e2e8f0; }
        .total-label-cell { color: #64748b; }
        .total-amount-cell { text-align: right; font-weight: bold; color: #1e293b; font-size: 11px; }
        .clearfix::after { content: ''; display: table; clear: both; }

        /* Custom Sections */
        .custom-section { margin-bottom: 20px; page-break-inside: avoid; }
        .custom-section-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #1e293b;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin-bottom: 8px;
            page-break-after: avoid;
        }
        .custom-section-body { font-size: 10px; color: #334155; line-height: 1.7; }
        .custom-section-body p  { margin-bottom: 5px; }
        .custom-section-body ul { padding-left: 18px; margin-bottom: 5px; list-style-type: disc; }
        .custom-section-body ol { padding-left: 18px; margin-bottom: 5px; list-style-type: decimal; }
        .custom-section-body li { display: list-item; margin-bottom: 2px; }
        .custom-section-body strong { font-weight: bold; }
        .custom-section-body em    { font-style: italic; }
        .custom-section-body h1,.custom-section-body h2,.custom-section-body h3 { font-weight: bold; margin-bottom: 4px; }
        .custom-section-body table { border-collapse: collapse; width: 100%; margin-bottom: 6px; }
        .custom-section-body td, .custom-section-body th {
            border: 1px solid #94a3b8;
            padding: 5px 8px;
            font-size: 9.5px;
            vertical-align: top;
        }
        .custom-section-body thead td, .custom-section-body th { background: #f1f5f9; font-weight: bold; }

        /* Divider */
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 20px 0; }

        /* Signature */
        .sig-section { margin-top: 8px; }
        .sig-thanks  { font-size: 11px; font-weight: bold; color: #1e293b; margin-bottom: 4px; }
        .sig-regards { font-size: 9.5px; color: #64748b; margin-bottom: 18px; }
        .sig-name    { font-size: 11.5px; font-weight: bold; color: #1e293b; margin-bottom: 1px; }
        .sig-title   { font-size: 9px; color: #64748b; margin-bottom: 4px; }
        .sig-meta    { font-size: 9px; color: #475569; line-height: 1.8; }

        /* Page Footer */
        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            background: #1e293b;
            color: #cbd5e1;
            font-size: 8px;
            text-align: center;
            padding: 8px 38px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- Header --}}
    <div class="header">
        <div class="header-left">
            @if(!empty($logoBase64))
                <img src="{{ $logoBase64 }}" class="logo-img">
            @else
                <div class="company-name-text">{{ $company['name'] }}</div>
            @endif
            <div class="company-meta">
                {{ $company['address'] }}<br>
                Tel: {{ $company['phone'] }} &nbsp;&bull;&nbsp; {{ $company['email'] }}
            </div>
        </div>
        <div class="header-right">
            <div class="doc-label">Quotation</div>
            <div class="ref-badge">{{ $quotation->reference_no }}</div>
        </div>
    </div>

    {{-- Info Strip --}}
    <div class="info-strip">
        <div class="info-strip-left">
            <div class="info-label">Prepared For</div>
            <div class="info-value">{{ $quotation->client?->name ?? '&#8212;' }}</div>
            @if($quotation->client?->company)
                <div class="meta-row">
                    <div class="meta-key">Company:</div>
                    <div class="meta-val">{{ $quotation->client->company }}</div>
                </div>
            @endif
            @if($quotation->client?->email)
                <div class="meta-row">
                    <div class="meta-key">Email:</div>
                    <div class="meta-val">{{ $quotation->client->email }}</div>
                </div>
            @endif
            @if($quotation->client?->phone)
                <div class="meta-row">
                    <div class="meta-key">Phone:</div>
                    <div class="meta-val">{{ $quotation->client->phone }}</div>
                </div>
            @endif
            @if($quotation->client?->address)
                <div class="meta-row">
                    <div class="meta-key">Address:</div>
                    <div class="meta-val">{{ $quotation->client->address }}</div>
                </div>
            @endif
        </div>
        <div class="info-strip-right">
            <div class="info-label">Quotation Details</div>
            <div class="meta-row" style="margin-top:4px;">
                <div class="meta-key">Date:</div>
                <div class="meta-val">{{ $quotation->created_at->format('d M Y') }}</div>
            </div>
            @if($quotation->valid_until)
            <div class="meta-row">
                <div class="meta-key">Valid Until:</div>
                <div class="meta-val">{{ $quotation->valid_until->format('d M Y') }}</div>
            </div>
            @endif
            @if($quotation->project_id)
            <div class="meta-row">
                <div class="meta-key">Project:</div>
                <div class="meta-val">{{ $quotation->project->name }}</div>
            </div>
            @endif
            <div class="meta-row">
                <div class="meta-key">Status:</div>
                <div class="meta-val">{{ ucfirst($quotation->status) }}</div>
            </div>
        </div>
    </div>

    {{-- Subject --}}
    @if($quotation->subject)
    <div class="subject-line">Subject: {{ $quotation->subject }}</div>
    @endif

    {{-- Line Items --}}
    <div class="section-heading">Scope of Work &amp; Pricing</div>
    <table class="items-table">
        <thead>
            <tr>
                <th class="c" style="width:28px;">#</th>
                <th style="width:130px;">Item</th>
                <th>Particulars / Description</th>
                <th style="width:88px;">Timeline</th>
                <th class="r" style="width:100px;">Price (BDT)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $i => $item)
            <tr>
                <td class="c" style="color:#94a3b8;">{{ $i + 1 }}</td>
                <td><div class="item-name">{{ $item->item_name }}</div></td>
                <td>
                    @if($item->description)
                        <div class="item-desc">{{ $item->description }}</div>
                    @else
                        <span style="color:#cbd5e1;">&#8212;</span>
                    @endif
                </td>
                <td style="color:#475569;">{{ $item->timeline ?? '&#8212;' }}</td>
                <td class="r" style="font-weight:bold; color:#1e293b;">{{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Total --}}
    <table class="total-row-table">
        <tr>
            <td class="total-label-cell">Net Total (Exclusive of VAT &amp; TAX)</td>
            <td class="total-amount-cell">BDT {{ number_format($quotation->total_amount, 2) }}</td>
        </tr>
    </table>

    {{-- Additional Sections --}}
    @foreach($quotation->sections as $section)
    <div class="custom-section">
        <div class="custom-section-title">{{ $section->title }}</div>
        <div class="custom-section-body">{!! $section->content !!}</div>
    </div>
    @endforeach

    <hr class="divider">

    {{-- Signature --}}
    <div class="sig-section">
        <div class="sig-thanks">Thank you for considering {{ $company['name'] }}.</div>
        <div class="sig-regards">We look forward to working with you. Please feel free to reach out for any clarifications.</div>
        @if(!empty($signatureBase64))
            <div style="margin-bottom:6px;"><img src="{{ $signatureBase64 }}" style="max-height:50px; max-width:160px;"></div>
        @endif
        <div class="sig-name">{{ $company['sender_name'] }}</div>
        <div class="sig-title">{{ $company['sender_title'] }}</div>
        <div class="sig-meta">
            {{ $company['name'] }}<br>
            Phone &amp; WhatsApp: {{ $company['sender_phone'] }}<br>
            Email: {{ $company['sender_email'] }}
        </div>
    </div>

</div>

{{-- Page Footer --}}
<div class="page-footer">
    {{ $company['name'] }} &nbsp;&bull;&nbsp; {{ $company['address'] }} &nbsp;&bull;&nbsp; {{ $company['phone'] }} &nbsp;&bull;&nbsp; {{ $company['email'] }}
    @if(!empty($company['footer_text']))
        <br>{{ $company['footer_text'] }}
    @endif
</div>

</body>
</html>
