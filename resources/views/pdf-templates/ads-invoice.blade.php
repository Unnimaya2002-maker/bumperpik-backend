<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Ads Invoice</title>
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
            height: 230px !important;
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
                        <b>{{ $invoiceData['vendor_name'] ?? 'Customer' }}</b><br>
                        @if ($invoiceData['vendor_address'])
                            <b>{{ $invoiceData['vendor_address'] }}</b><br>
                        @endif
                        @if ($invoiceData['vendor_gst'])
                            <b>{{ $invoiceData['vendor_gst'] }}</b>
                        @endif
                    </div>

                    <div style="width:30%; float:right; text-align:right;">
                        Invoice No: ADINV-{{ $invoiceData['invoice_number'] }}<br>
                        Date: {{ $invoiceData['start_date'] }}
                    </div>

                    <div style="clear:both;"></div>

                </td>
            </tr>
        </table>

        <!-- Item Table -->
        <table>
            <tr class="bold center">
                <td>S.No.</td>
                <td colspan="5">Particulars</td>
                <td>Qty.</td>
                <td>Rate</td>
                @if($invoiceData['adjustment_amount'] > 0)
                    <td style="width: 15%">Current Package Adjustment Amount</td>
                @endif
                <td>Amount</td>
            </tr>
            <tr class="center invoice-body">
                <td>1</td>
                <td colspan="5" style="text-align: left; position: relative;">{{ $invoiceData['subscription_name'] ?? 'Starter' }}
                    <div
                        style="position: absolute; bottom: 0; right: 0; font-style: italic; text-align: right; margin-bottom: 5px; margin-right: 5px;">
                        CGST @% <br>
                        SGST @%
                    </div>
                </td>
                <td style="position: relative;">1
                    <div
                        style="position: absolute; bottom: 0; right: 0; font-style: italic; text-align: center; width: 100%; margin-bottom: 5px;">
                        9% <br> 9%
                    </div>
                </td>
                <td>₹ {{ number_format($invoiceData['rate'] ?? 0, 2) }}</td>
                @if($invoiceData['adjustment_amount'] > 0)
                    <td>₹ {{ number_format($invoiceData['adjustment_amount'], 2) }}</td>
                @endif
                <td style="position: relative;">₹ {{ number_format($invoiceData['amount'] ?? 0, 2) }}
                    <div
                        style="position: absolute; bottom: 0; right: 0; font-style: italic; text-align: center; width: 100%; margin-bottom: 5px;">
                        ₹ {{ number_format($invoiceData['cgst_amount'] ?? 0, 2) }} <br>
                        ₹ {{ number_format($invoiceData['sgst_amount'] ?? 0, 2) }}
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="6">
                    <div style="display: flex; justify-content: space-between; width: 100%;">
                        <span style="margin-right: 50px;">Total (in words):
                            {{ $invoiceData['amount_with_gst_in_word'] }}</span>
                        <span style="float: right;"><strong>Total</strong></span>
                    </div>
                </td>
                <td></td>
                <td></td>
                @if($invoiceData['adjustment_amount'] > 0)
                    <td></td>
                @endif
                <td class="center" style="vertical-align: bottom;">₹ {{ $invoiceData['amount_with_gst'] }}</td>
            </tr>
            <tr>
                <td rowspan="4" colspan="2" style="text-align: right; vertical-align: bottom;">
                    <div><strong>Total</strong></div>
                </td>
                <td rowspan="2" colspan="{{ $invoiceData['adjustment_amount'] > 0 ? 2 : 1 }}" style="text-align: center; vertical-align: middle;"><strong>Taxable Value</strong></td>
                <td colspan="2" style="text-align: center; vertical-align: middle;"><strong>CGST @%</strong></td>
                <td colspan="2" style="text-align: center; vertical-align: middle;"><strong>SGST @%</strong></td>
                <td colspan="2" rowspan="2"
                    style="text-align: center; vertical-align: middle;"><strong>Total Tax Amount</strong></td>
            </tr>
            <tr>
                <td style="text-align: center; vertical-align: middle;"><strong>Rate</strong></td>
                <td style="text-align: center; vertical-align: middle;"><strong>Amount</strong></td>
                <td style="text-align: center; vertical-align: middle;"><strong>Rate</strong></td>
                <td style="text-align: center; vertical-align: middle;"><strong>Amount</strong></td>
            </tr>
            <tr>
                <td colspan="{{ $invoiceData['adjustment_amount'] > 0 ? 2 : 1 }}" style="text-align: center; vertical-align: middle;">₹
                    {{ number_format($invoiceData['amount'] ?? 0, 2) }}
                </td>
                <td style="text-align: center; vertical-align: middle;">9%</td>
                <td style="text-align: center; vertical-align: middle;">₹
                    {{ number_format($invoiceData['cgst_amount'] ?? 0, 2) }}
                </td>
                <td style="text-align: center; vertical-align: middle;">9%</td>
                <td style="text-align: center; vertical-align: middle;">₹
                    {{ number_format($invoiceData['sgst_amount'] ?? 0, 2) }}
                </td>
                <td colspan="2" style="text-align: center; vertical-align: middle;">₹ {{ number_format($invoiceData['total_gst_amount'] ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td colspan="{{ $invoiceData['adjustment_amount'] > 0 ? 2 : 1 }}"></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td colspan="2" style="text-align: center; vertical-align: middle;">₹
                    {{ $invoiceData['amount_with_gst'] }}
                </td>
            </tr>
            <tr>
                <td colspan="{{ $invoiceData['adjustment_amount'] > 0 ? 10 : 9 }}">Total (in words):
                    {{ $invoiceData['amount_with_gst_in_word'] }}
                </td>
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