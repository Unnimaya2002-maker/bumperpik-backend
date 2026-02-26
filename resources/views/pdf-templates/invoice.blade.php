<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .invoice-box {
            width: 700px;
            margin: 0 auto;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }

        .no-border td,
        .no-border th {
            border: none;
        }

        .invoice-header td {
            height: 90px !important;
        }

        .invoice-body td {
            height: 200px !important;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .small {
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="invoice-box">

        <!-- Header -->
        <table class="no-border">
            <tr>
                <td class="no-border" width="70%">
                    <b>TRIOSYS MARKETING SOLUTIONS</b><br>
                    13/593/A, Neelambari (Anthanattu, Karott)<br>
                    Kidangur P.O, Kottayam-686 572, Kerala<br>
                    Email: triosys@gmail.com<br>
                    Phone: +91 94462 30392 | www.triosys.in<br><br>
                    GSTIN: 32AAXFT6790R1ZV<br>
                    PAN: AAXFT6790R
                </td>
                <td class="no-border right" width="30%">
                    <img src="{{ public_path('assets/images/logo.png') }}" style="width:100px;">
                </td>
            </tr>
        </table>

        <p class="center bold" style="margin:10px 0;">INVOICE</p>

        <!-- Invoice To -->
        <table>
            <tr class="invoice-header">
                <td>

                    <div style="width:70%; float:left;">
                        To,<br>
                        <b>{{ $vendor->name ?? $vendor->establishment_name ?? 'Customer' }}</b>
                    </div>

                    <div style="width:30%; float:right; text-align:right;">
                        Invoice No: INV-{{ str_pad($vendorSubscription->id, 6, '0', STR_PAD_LEFT) }}<br>
                        Date: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                    </div>

                    <div style="clear:both;"></div>

                </td>
            </tr>
        </table>

        @php $adjustmentAmount = ($subscription->price - ($amountWithGst / (1 + 0.18))) ?? 0; @endphp

        <!-- Item Table -->
        <table>
            <tr class="bold center">
                <td width="10%">S.No.</td>
                <td width="32%">Particulars</td>
                <td width="10%">Qty.</td>
                <td width="16%">Rate</td>
                @if($adjustmentAmount > 0)
                    <td width="16%">Current Package Adjustment Amount</td>
                @endif
                <td width="16%">Amount</td>
            </tr>
            <tr class="center invoice-body">
                <td>1</td>
                <td>{{ $subscription->name ?? 'Silver Plan' }}</td>
                <td>1</td>
                <td>₹ {{ number_format($subscription->price ?? 0, 2) }}</td> <!-- Base amount without GST -->
                @if($adjustmentAmount > 0)
                    <td>₹ {{ number_format($adjustmentAmount, 2) }}</td>
                @endif
                <td>₹ {{ number_format(($amountWithGst / (1 + 0.18)) ?? 0, 2) }}</td> <!-- Base amount without GST -->
            </tr>
            <tr>
                <td colspan="{{ $adjustmentAmount > 0 ? 6 : 5 }}">Total (in words): {{ \App\Helpers\Helper::numberToWords($amountWithGst) }}</td>
                <!-- Convert amount to words -->
            </tr>
        </table>

        <p class="small" style="margin:5px 0;">GST @18%</p>

        <!-- Tax Table -->
        <table>
            <tr class="bold center">
                <td>Taxable Value</td>
                <td>GST 18% Rate</td>
                <td>GST 18% Amount</td>
                <td>Total Amount</td>
            </tr>
            <tr class="center">
                <td>₹ {{ number_format(($amountWithGst / (1 + 0.18)) ?? 0, 2) }}</td> <!-- Base amount without GST -->
                <td>18%</td>
                <td>₹ {{ number_format(($amountWithGst - ($amountWithGst / (1 + 0.18))), 2) }}</td> <!-- GST amount -->
                <td>₹ {{ max((int) round($amountWithGst), 0) }}</td> <!-- Total amount with GST -->
            </tr>
        </table>

        <!-- Footer -->
        <p class="small" style="margin-top:10px;">
            <b>Bank details</b><br>
            Name: TRIOSYS MARKETING SOLUTIONS<br>
            Bank: Axis Bank Ltd, Ettumanoor<br>
            Account No: 920020067574345<br>
            IFSC Code: UTIB0003213
        </p>

        <p class="small">This is a computer-generated invoice; signature not required.</p>
        <p class="small">E&O.E</p>

        <p class="right bold" style="margin-top:30px;">Authorised Signatory</p>

    </div>
</body>

</html>