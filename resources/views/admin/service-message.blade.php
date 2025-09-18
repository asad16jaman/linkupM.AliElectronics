<!-- service-message -->
 @extends('admin.layout.app')

@section('title', 'Admin Page')

@section('style')
    <style>
        .table > tbody > tr > td{
            padding: 0px !important;
            margin-bottom: 2px;
        }
        .iconsize{
            font-size: 15px;
        }
        .profileImg{
            width: auto;
            height: 100px; 
            object-fit: cover;
            border: 2px dashed #ccc;
            border-radius: 6px;
        }
        .tablepicture{
            width: 30px;
            height: 30px;
            object-fit: fill;
        }
         .headbg > tr > th{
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
      @include('admin.layout.sidebar', ['page' => 's-message'])
@endsection

@section('bodyContent')
    <div class="container">
        <div class="page-inner">
            
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header p-2">
                            <h5 class="card-title ">ALL Message About Service</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <div id="basic-datatables_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6 offset-md-6">
                                            <div id="basic-datatables_filter" class="dataTables_filter">
                                                <label class="d-flex justify-content-end">Search:
                                                    <form>
                                                        <input type="search" value="{{ request()->query('search') }}" name="search" class="form-control form-control-sm"
                                                            placeholder="" aria-controls="basic-datatables">
                                                    </form>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table id="basic-datatables"
                                                class="display table table-striped table-hover dataTable" role="grid"
                                                aria-describedby="basic-datatables_info">
                                                <thead class="headbg">
                                                    <tr role="row bg-dark" >
                                                        <th style="width: 136.031px;">SL NO:</th>
                                                        <th style="width: 100.875px;">ServiceName</th>
                                                        <th style="width: 214.469px;">Name</th>
                                                        <th style="width: 150.469px;">Phone</th>
                                                        <th style="width: 214.469px;">Subject</th>
                                                        <th style="width: 514.469px;">Message</th>
                                                        <th style="width: 200.469px;">Date</th>
                                                        <th style="width: 81.375px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($datas as $data)
                                                    <tr role="row" class="odd" >
                                                        <td class="sorting_1">{{ $loop->iteration }}</td>
                                                        <td>
                                                            {{ $data->service->name }}
                                                        </td>
                                                        <td>{{ $data->name }}</td>
                                                        <td>{{ $data->phone}}</td>
                                                        <td>{{ $data->subject}}</td>
                                                        <td>{{ $data->message }}</td>
                                                        <td>{{ $data->created_at->format('d M Y') }}</td>
                                                        <td class="d-flex justify-content-center">
                                                            
                                                            <form action="{{ route('admin.service.message.delete', ['id' => $data->id]) }}" method="post">
                                                                @csrf
                                                                <!-- <input type="submit" value="Delete"> -->
                                                                 <button type="submit" class="btn btn-danger p-1"><i class="fas fa-trash-alt iconsize"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <p>there is no Product</p>
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                   <div class="row">
                                        <div class="col-12 d-flex justify-content-end me-2">
                                            @if ($datas->previousPageUrl())
                                                <a href="{{ $datas->previousPageUrl() }}"
                                                    class="btn btn-primary mx-2 p-1"><i class="fas fa-hand-point-left"></i></a>
                                            @endif
                                            @if ($datas->nextPageUrl())
                                                <a href="{{ $datas->nextPageUrl() }}" class="btn btn-primary mx-2 p-1"><i
                                                        class="fas fa-hand-point-right "></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection

