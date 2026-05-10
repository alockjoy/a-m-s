@extends('layouts.master')

@section('css')
<style>
    .profile-card{
        border-radius: 15px;
        overflow: hidden;
    }

    .profile-header{
        background: linear-gradient(135deg, #4e73df, #224abe);
        padding: 40px 20px;
        text-align: center;
        color: #fff;
    }

    .profile-avatar{
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #fff;
        color: #4e73df;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
        font-weight: bold;
        margin: auto;
        border: 5px solid rgba(255,255,255,0.3);
        text-transform: uppercase;
    }

    .profile-name{
        margin-top: 15px;
        font-size: 28px;
        font-weight: 700;
    }

    .profile-position{
        font-size: 16px;
        opacity: 0.9;
    }

    .info-box{
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        height: 100%;
    }

    .info-title{
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 5px;
    }

    .info-value{
        font-size: 18px;
        font-weight: 600;
        color: #343a40;
    }

    .badge-custom{
        font-size: 14px;
        padding: 8px 15px;
        border-radius: 30px;
    }
</style>
@endsection

@section('breadcrumb')
<div class="col-sm-6">
    <h4 class="page-title text-left">Employee Profile</h4>

    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('admin') }}">Home</a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route('employees.index') }}">Employees</a>
        </li>

        <li class="breadcrumb-item active">
            {{ $employee->name }}
        </li>
    </ol>
</div>
@endsection

@section('button')
<a href="{{ route('employees.index') }}"
   class="btn btn-secondary btn-sm btn-flat">
    <i class="fa fa-arrow-left mr-1"></i> Back
</a>
@endsection

@section('content')

<div class="row">

    <div class="col-lg-4">

        <div class="card profile-card">

            <div class="profile-header">

                <div class="profile-avatar">
                    {{ substr($employee->name,0,1) }}
                </div>

                <div class="profile-name">
                    {{ $employee->name }}
                </div>

                <div class="profile-position">
                    {{ $employee->position }}
                </div>

                <div class="mt-3">
                    <span class="badge badge-light badge-custom">
                        Employee ID : #{{ $employee->id }}
                    </span>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="row">

            <div class="col-md-6 mb-4">
                <div class="info-box">

                    <div class="info-title">
                        Email Address
                    </div>

                    <div class="info-value">
                        {{ $employee->email }}
                    </div>

                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="info-box">

                    <div class="info-title">
                        Position
                    </div>

                    <div class="info-value">
                        {{ $employee->position }}
                    </div>

                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="info-box">

                    <div class="info-title">
                        Schedule
                    </div>

                    <div class="info-value">

                        @if(isset($employee->schedules->first()->slug))
                            {{ $employee->schedules->first()->slug }}
                        @else
                            No Schedule Assigned
                        @endif

                    </div>

                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="info-box">

                    <div class="info-title">
                        Member Since
                    </div>

                    <div class="info-value">
                        {{ $employee->created_at->format('d M Y') }}
                    </div>

                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="info-box">

                    <div class="info-title">
                        Account Created
                    </div>

                    <div class="info-value">
                        {{ $employee->created_at->diffForHumans() }}
                    </div>

                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="info-box">

                    <div class="info-title">
                        Last Updated
                    </div>

                    <div class="info-value">
                        {{ $employee->updated_at->diffForHumans() }}
                    </div>

                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-body">

                <h4 class="mb-4">
                    <i class="fa fa-user mr-2"></i>
                    Employee Details
                </h4>

                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Employee ID</th>
                        <td>#{{ $employee->id }}</td>
                    </tr>

                    <tr>
                        <th>Full Name</th>
                        <td>{{ $employee->name }}</td>
                    </tr>

                    <tr>
                        <th>Email Address</th>
                        <td>{{ $employee->email }}</td>
                    </tr>

                    <tr>
                        <th>Position</th>
                        <td>{{ $employee->position }}</td>
                    </tr>

                    <tr>
                        <th>Schedule</th>
                        <td>
                            @if(isset($employee->schedules->first()->slug))
                                {{ $employee->schedules->first()->slug }}
                            @else
                                No Schedule Assigned
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Created At</th>
                        <td>{{ $employee->created_at }}</td>
                    </tr>

                    <tr>
                        <th>Updated At</th>
                        <td>{{ $employee->updated_at }}</td>
                    </tr>

                </table>

            </div>
        </div>

    </div>

</div>

@endsection

@section('script')
@endsection