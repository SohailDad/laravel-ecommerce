@extends('admin.master')

@section('title', 'Contact')

@section('content')


<main class="app-wrapper">

    <div class="container">

        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div class="clearfix">
                <h1 class="app-page-title">Contacts</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="index.html">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Recruitment</li>
                    </ol>
                </nav>
            </div>
            <!-- <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#createJobModal">
                <i class="fi fi-rr-plus me-1"></i> Create Job
            </button> -->
        </div>

        <div class="row">





            <div class="col-lg-12">
                <div class="card overflow-hidden">
                    <div class="card-header d-flex gap-3 flex-wrap align-items-center justify-content-between border-0 pb-0">
                        <h6 class="card-title mb-0">All Contacts</h6>
                        <div class="d-flex gap-3 flex-wrap">
                            <div id="dt_PageEmployeeLeave_Search"></div>
                            <!-- <button type="button" class="btn btn-sm btn-outline-light btn-shadow waves-effect">Download Contacts</button>
                            <select class="selectpicker" data-style="btn-sm btn-outline-light btn-shadow waves-effect">
                                <option value="pending">2024</option>
                                <option>2023</option>
                                <option>2022</option>
                                <option>2021</option>
                            </select> -->
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <table id="dt_PageEmployeeLeave" class="table display table-row-rounded">
                            <thead class="table-light">
                                <tr>
                                    
                                    <th class="minw-200px">Name</th>
                                    <th class="minw-200px">Subject</th>
                                    <th class="minw-150px">Phone No.</th>
                                    <th class="minw-200px">Mail ID</th>
                                    <th class="minw-150px">Status</th>
                                    <!-- <th class="minw-200px">Interview schedule</th> -->
                                    <!-- <th class="minw-100px text-end">Action</th> -->
                                </tr>
                            </thead>
                            <tbody>

                                @if ($contacts->count() > 0)
                                <tr>
                                    @foreach($contacts as $contact)
                                    
                                    <td>
                                        <div class="d-flex align-items-center mw-175px">
                                            <!-- <div class="avatar avatar-xxs rounded-circle">
                                                <img src="{{asset('admin/assets/images/avatar/avatar4.webp')}}" alt="">
                                            </div> -->
                                            <div class="ms-2 me-auto">{{$contact->name}}</div>
                                        </div>
                                    </td>
                                    <td>{{$contact->subject}}</td>
                                    <td>{{$contact->phone}}</td>
                                    <td>{{$contact->email}}</td>
                                    <td>
                                        <div class="dropdown select-status">
                                            <button class="btn btn-sm btn-subtle-success dropdown-toggle waves-effect waves-light " type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Select Status
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);" data-class="btn-subtle-success" data-selected="true">Hired</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);" data-class="btn-subtle-info">Shortlisted</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);" data-class="btn-subtle-secondary">Pending</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);" data-class="btn-subtle-primary">Interviewed</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);" data-class="btn-subtle-danger">Reject</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>

                                    <!-- <td>
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle" type="button">
                                                <i class="fi fi-rr-eye"></i>
                                            </button>
                                            <div class="btn-group">
                                                <button class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fi fi-rr-menu-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" href="javascript:void(0);">Edit</a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td> -->
                                </tr>
                                @endforeach

                                @else
                                <p>No contacts found.</p>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="modal fade" id="createJobModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-3">
                        <h5 class="modal-title">Create Job</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="jobTitle" class="form-label">Job Title</label>
                                <input type="text" class="form-control" id="jobTitle" placeholder="Enter job title">
                            </div>
                            <div class="mb-3">
                                <label for="jobDepartment" class="form-label">Department</label>
                                <select class="form-select" id="jobDepartment">
                                    <option selected disabled>Select department</option>
                                    <option>Human Resources</option>
                                    <option>Marketing</option>
                                    <option>Development</option>
                                    <option>Sales</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="jobType" class="form-label">Job Type</label>
                                <select class="form-select" id="jobType">
                                    <option selected disabled>Select type</option>
                                    <option>Full-time</option>
                                    <option>Part-time</option>
                                    <option>Internship</option>
                                    <option>Contract</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" placeholder="Enter location">
                            </div>
                            <div class="mb-3">
                                <label for="salaryRange" class="form-label">Salary Range</label>
                                <input type="text" class="form-control" id="salaryRange" placeholder="$40,000 - $60,000">
                            </div>
                            <div class="mb-3">
                                <label for="flatpickr_basic" class="form-label">Application Deadline</label>
                                <input type="date" class="form-control" id="flatpickr_basic">
                            </div>
                            <div class="mb-3">
                                <label for="jobDescription" class="form-label">Job Description</label>
                                <textarea class="form-control" id="jobDescription" rows="4" placeholder="Enter job responsibilities and requirements"></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Post Job</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

</main>

@endsection