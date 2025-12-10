<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Quotation {{ $quotation->number }}</title>
    <style>
        @font-face {
            font-family: 'Dosis';
            font-style: normal;
            font-weight: normal;
            src: url("{{ public_path('fonts/Dosis-Regular.ttf') }}") format('truetype');
        }

        @font-face {
            font-family: 'Dosis';
            font-style: normal;
            font-weight: bold;
            src: url("{{ public_path('fonts/Dosis-Bold.ttf') }}") format('truetype');
        }

        @page {
            background-color: #fef7e9;
            margin: 20px;
        }

        body {
            font-family: 'Dosis', sans-serif;
            font-size: 13px;
            background: transparent !important;
            margin: 20px;
        }

        h1,
        h2 {
            margin-bottom: 5px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {

            padding: 8px;
        }

        th {}

        .section {
            margin-bottom: 20px;
        }

        .text-right {
            text-align: right;
        }

        .total-box {
            margin-top: 15px;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div style="
    position: fixed;
    top: -20px;
    left: -20px;
    width: 120%;
    height: 120%;
    background-color: #fef7e9;
    z-index: -1;
"></div>
    <img src="{{ public_path('images/logo.png') }}"
        style="
        position: absolute;
        top: -70px;
        left:2px;
        width: 250px;
        height:auto;
        z-index: 2;
     ">
    <h1 style="margin-top: 60px;">
        Price Quotation
    </h1>
    <p style="text-align: left;">
        <strong>Quotation number:</strong> Quotation {{ $quotation->number }}<br>
        <strong>Date:</strong> {{ $quotation->date }}
    </p>
    <table width="100%" style="margin-bottom: 20px; ">
        <tr>
            <!-- Left: Company Info -->
            <td width="48%" valign="top" style="padding-right: 10px;">
                <h2 style="margin: 0 0 5px 0; font-weight: bold;">Company Information</h2>

                <p style="margin: 0;">
                    <strong>Name: </strong> Khashab Furniture<br>
                    <strong>Phone: </strong> 01118211126<br>
                    <strong>Address: </strong>11,50,6th Tourist Distric, 6th of October, Giza<br>
                    <strong>E-mail: </strong>info@khashabfurniture.com<br>
                    <strong>Website: </strong>www.khashabfurniture.com
                </p>
            </td>

            <!-- Divider (fixed height) -->
            <td width="4%" valign="middle" align="center">
                <div style="
                width: 1px;
                height: 100px;
                background: #553527;
                margin: 0 auto;
            "></div>
            </td>

            <!-- Right: Customer Info -->
            <td width="48%" valign="top" style="padding-left: 10px;">
                <h2 style="margin: 0 0 5px 0; font-weight: bold;">Client Information</h2>

                <p style="margin: 0;">
                    <strong>Name:</strong> {{ $quotation->customer->name }}<br>
                    <strong>Phone:</strong> {{ $quotation->customer->phone }}<br>
                    <strong>Address:</strong> {{ $quotation->customer->address }}, {{ $quotation->customer->city }} <br>

                </p>
            </td>
        </tr>
    </table>



    <div class="section">
        <h2>Items</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($quotation->items as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box text-right">
            Grand Total: {{ number_format($total, 2) }}
        </div>
    </div>

    <div class="section">
        <h2>Terms</h2>

        @php
        $terms = preg_split('/\r\n|\r|\n/', $quotation->terms);
        @endphp

        <div style="margin:0; padding-left:5px;">
            @foreach ($terms as $term)
            @php $trimmed = trim($term); @endphp

            @if ($trimmed === '')
            <br>

            @elseif ($trimmed === 'Payment Terms:' || $trimmed === 'Delivery Terms:')
            <p style="font-weight:bold; margin:10px 0 5px 0; font-size: 20px;">{{ $trimmed }}</p>

            @else
            <div style="margin-left:15px; line-height:1.5;">
                • {{ $trimmed }}
            </div>
            @endif
            @endforeach
        </div>
    </div>


</body>

</html>