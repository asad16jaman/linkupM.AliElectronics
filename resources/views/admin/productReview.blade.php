@extends('admin.layout.app')

@section('title', 'Admin Page')

@section('style')
    <style>
        .table>tbody>tr>td {
            padding: 0px !important;
            margin-bottom: 2px;
        }

        .iconsize {
            font-size: 15px;
        }

        .profileImg {
            width: auto;
            height: 100px;
            object-fit: cover;
            border: 2px dashed #ccc;
            border-radius: 6px;
        }

        .tablepicture {
            width: 30px;
            height: 30px;
            object-fit: fill;
        }

        .headbg>tr>th {
            background-color: #3c5236;
            color: #fff;
            padding: 2px !important;
            margin-bottom: 2px;
        }

        .productimages {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .preview-img {
            position: relative;
            display: inline-block;
        }

        .preview-img img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .preview-img .remove-btn {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
        }
    </style>
@endsection

@section('pageside')
    @include('admin.layout.sidebar', ['page' => 'review'])
@endsection

@section('bodyContent')
    <div class="container">
        <div class="page-inner">



            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header p-2">
                            <h5 class="card-title ">Product Review</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <div id="basic-datatables_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                    <div class="row">

                                        <div class="col-sm-12 col-md-6 offset-md-6">
                                            <div id="basic-datatables_filter" class="dataTables_filter">
                                                <!-- <label class="d-flex justify-content-end">Search:
                                                        <form>

                                                            <input type="search" value=" request()->query('search') }}" name="search" class="form-control form-control-sm"
                                                                placeholder="" aria-controls="basic-datatables">
                                                        </form>
                                                    </label> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table id="basic-datatables"
                                                class="display table table-striped table-hover dataTable" role="grid"
                                                aria-describedby="basic-datatables_info">
                                                <thead class="headbg">
                                                    <tr role="row bg-dark">
                                                        <th style="width: 70.031px;">SL NO:</th>
                                                        <th style="width: 214.469px;">Product Name</th>
                                                        <th style="width: 35.875px;">Name</th>
                                                        <th style="width: 100.469px;">Email</th>
                                                        <th style="width: 514.469px;">Review</th>
                                                        <th style="width: 101.219px;">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    @forelse($reviews as $review)

                                                        <tr role="row" class="odd">
                                                            <td class="sorting_1">{{ $loop->iteration }}</td>
                                                            <td>
                                                                {{ $review->product->name }}
                                                            </td>
                                                            <td>{{ $review->name }}</td>
                                                            <td>{{ $review->email }}</td>
                                                            <td>{{ $review->review }}</td>
                                                            <td class="d-flex justify-content-center">
                                                                <form action="{{ route('admin.product.review.delete',['id'=>$review->id]) }}" method="post">
                                                                    @csrf
                                                                    <button type="button" class="btn deleteBtn btn-danger p-1">
                                                                        <i class="fas fa-trash-alt iconsize"></i>
                                                                    </button>
                                                                </form>
                                                            </td>

                                                        </tr>
                                                    @empty
                                                        <p>there is no Review</p>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 d-flex justify-content-end me-2">
                        @if ($reviews->previousPageUrl())
                            <a href="{{ $reviews->previousPageUrl() }}" class="btn btn-primary mx-2 p-1"><i
                                    class="fas fa-hand-point-left"></i></a>
                        @endif
                        @if ($reviews->nextPageUrl())
                            <a href="{{ $reviews->nextPageUrl() }}" class="btn btn-primary mx-2 p-1"><i
                                    class="fas fa-hand-point-right "></i></a>
                        @endif
                    </div>
                </div>


            </div>
        </div>

@endsection

    @push('script')
    <script>
         $(document).on("click", ".deleteBtn", function (e) {
                e.preventDefault();
                let form = $(this).closest("form"); // nearest form select korbe

                swal({
                    title: "Are you sure?",
                    text: "You Want To Delete",
                    icon: "warning",
                    buttons: {
                        cancel: {
                            text: "Cancel",
                            visible: true,
                            className: "btn btn-danger"
                        },
                        confirm: {
                            text: "Yes, delete it!",
                            className: "btn btn-success"
                        }
                    },
                    dangerMode: true,
                }).then((willDelete) => {
                    console.log(willDelete)
                    if (willDelete) {
                        form.submit(); // confirm hole form submit hobe
                    }
                });
            });
    </script>


    @endpush