@extends('layouts.backend.app')

@section('meta')
    <title>All Managers</title>
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">All Managers</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.manager.create') }}" class="btn btn-primary waves-effect waves-light"><i
                                    class="fas fa-plus"></i> Add New Manager</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">
                    <div class="card border">
                        <div class="card-body">

                            <table class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th class="col-1">Sr.No.</th>
                                        <th>User Manager</th>
                                        <th>Email</th>
                                        <th class="col-1">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($managers as $key => $manager)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="text-wrap"><a href="{{ 'manager/' . $manager->id . '/edit' }}"
                                                    style="color: black">{{ $manager->name }}</a></td>
                                            <td class="text-wrap">{{ $manager->email }}</td>
                                            <td class="text-center">
                                                <a href="{{ 'manager/' . $manager->id . '/edit' }}"
                                                    class="btn btn-soft-info btn-sm waves-effect waves-light"><i
                                                        class="bx bx-pencil font-size-16"></i></a>
                                                <a href="javascript:void(0);"
                                                    class="btn btn-soft-danger btn-sm waves-effect waves-light sa-delete"
                                                    title="Delete Brand" data-id="{{ $manager->id }}"
                                                    data-link="/manager/delete/"><i
                                                        class="bx bx-trash font-size-16"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> <!-- end col -->

            </div> <!-- end row -->

        </div>
        <!-- container-fluid -->
    </div>
@endsection
