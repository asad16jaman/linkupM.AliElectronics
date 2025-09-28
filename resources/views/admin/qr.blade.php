@extends('admin.layout.app')

@section('title', 'Admin Page')

@section('style')
    <style>
        table tbody tr td {
            width: 200px;
            height: 160px;
            background-color: red;
        }

        .qr_image {
            width: 100%;
            height: 150px;
        }
    </style>
@endsection

@section('pageside')
    @include('admin.layout.sidebar', ['page' => 'product'])
@endsection

@section('bodyContent')
    <div class="container">
        <div class="page-inner" style="min-height: 80vh;">
            <div class="card mb-1">
                <div class="card-header pt-1 pb-0">
                    <h4 class="text-center">Download QR Code</h4>
                </div>

            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header p-2">
                            <button onclick="printFunction()" class="btn btn-danger">Print</button>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                @for ($i = 0; $i < 12; $i++)
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-12">
                                        <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                        <p class="text-center qe_name">{{ $product->name }}</p>
                                    </div>
                                @endfor

                            </div>
                            <!-- //this table is only for print qr code -->
                            <table class="table table-bordered d-none" id="printTable">
                                <tbody>
                                    <tr>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td class="">
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                        <td>
                                            <img class="qr_image" src="{{ asset('storage/' . $product->qr_code) }}" alt="">
                                            <p class="text-center qe_name">{{ $product->name }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">

                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection

    @push('script')

        <script>
            function printFunction() {
                var divToPrint = document.getElementById("printTable");
                var newWin = window.open("", "", "width=900,height=700");

                newWin.document.write(`
                    <html>
                        <head>
                            <title>Print</title>
                            <title>{{ $product->name }}</title>
                            <style>
                                .qr_image {
                                    width: 100px;
                                    height: 100px;
                                }
                                .qe_name {
                                    text-align: center;
                                    font-size: 14px;
                                    margin-top:5px;
                                }
                                table {
                                    border-collapse: collapse;
                                    width: 100%;
                                }
                                td {
                                    text-align: center;
                                    padding: 10px;
                                }
                            </style>
                        </head>
                        <body>
                            ${divToPrint.outerHTML}
                        </body>
                    </html>
                `);

                newWin.document.close();

                newWin.onload = function () {
                    newWin.focus();
                    newWin.print();
                    // newWin.close();
                    // setTimeout(() => {
                    //     newWin.close();
                    // }, 500);
                    
                    // Try with onafterprint (supported in modern browsers)
                    if ("onafterprint" in newWin) {
                        newWin.onafterprint = function () {
                            newWin.close();
                        };
                    } else {
                        // fallback if onafterprint not supported
                        setTimeout(() => {
                            newWin.close();
                        }, 500);
                    }
                };

            }

        </script>
    @endpush