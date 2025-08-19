<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Generate Label') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- JS -->
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/general.js') }}"></script>

    <!-- Styles -->
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            width: 320px;
            margin: auto;
            border-collapse: collapse;
            border: 1px solid #333;
        }

        td {
            padding: 10px;
            vertical-align: top;
        }

        .assetname {
            font-size: 16px;
            font-weight: bold;
        }

        .assettag, .assetserial, .assettype2 {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .assetbarcode, .assetlinebarcode {
            margin-top: 10px;
            text-align: center;
        }

        @media print {
            body {
                margin: 0;
            }
            .noprint {
                display: none;
            }
        }
    </style>
</head>
<body>

<input type="hidden" id="id" value="{{ $id }}">

<table>
    <tr>
        <td>
            <p class="assetname"></p>
            <p class="assettag"></p>
            <p class="assetserial"></p>
            <p class="assettype2"></p>
        </td>
        <td width="120" align="center">
            <div class="assetbarcode"></div>
            <div class="assetlinebarcode"></div>
        </td>
    </tr>
</table>

<div class="noprint" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px;">🖨️ {{ __('Print Label') }}</button>
</div>

<script>
    (function($){
        "use strict";
        var id = $("#id").val();

        $.ajax({
            type: "POST",
            url: "{{ url('assetbyid') }}",
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            dataType: "json",
            success: function(data) {
                if(data.success === 'success') {
                    $(".assetname").html(data.message.assetname);
                    $(".assettag").html("Tag: " + data.message.assettag);
                    $(".assetserial").html("Serial: " + data.message.serial);
                    $(".assettype2").html("Type: " + data.message.type);
                    $(".assetbarcode").html(data.assetbarcode);
                    $(".assetlinebarcode").html(data.assetlinebarcode);
                } else {
                    alert('Asset not found!');
                }
            },
            error: function(xhr) {
                console.log("Error: ", xhr.responseText);
                alert("Failed to load asset data.");
            }
        });
    })(jQuery);
</script>

</body>
</html>
