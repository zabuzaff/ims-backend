@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Edit InvoiceItem'])
    <div class="container-fluid py-4">
        <div class="row mt-4">
            <div class="col-lg-12 mb-lg-0 mb-4">
                <div class="card mb-4">
                    <div class="card-header pb-0">
                        <h6>Edit InvoiceItem</h6>
                    </div>
                    <div class="card-body p-3">
                        <form role="form" method="POST" action="{{ route('invoice_item.update', ['invoice_item' => $data->id]) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">invoice_id <span class="text-danger">*</span></label>
                                        <select class="form-select" name="invoice_id">
                                            <option selected>Open this select menu</option>
                                            @foreach ($invoices as $invoice)
                                                <option @if($data->invoice_id == $invoice->id) selected @endif value="{{ $invoice->id }}">{{ $invoice->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">product_name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="product_name" required value="{{ $data->product_name }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">quantity <span class="text-danger">*</span></label>
                                        <input class="form-control" type="number" name="quantity" required value="{{ $data->quantity }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">price <span class="text-danger">*</span></label>
                                        <input class="form-control" type="number" name="price" required value="{{ $data->price }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">line_total <span class="text-danger">*</span></label>
                                        <input class="form-control" type="number" name="line_total" required value="{{ $data->line_total }}">
                                    </div>
                                </div>
                            </div>
                            <div class="text-end mt-2">
                                <button type="button" onclick="history.back()" class="btn btn-secondary btn-md ms-auto">Back</button>
                                <button type="submit" class="btn btn-primary btn-md ms-auto">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    <script></script>
@endpush
