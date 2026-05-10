@extends('layouts.master')

@section('css')
    <!-- Table css -->
    <link href="{{ URL::asset('plugins/RWD-Table-Patterns/dist/css/rwd-table.min.css') }}"
        rel="stylesheet"
        type="text/css"
        media="screen">
@endsection


@section('breadcrumb')

<div class="col-sm-6">

    <h4 class="page-title text-left">
        Schedules
    </h4>

    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="javascript:void(0);">
                Home
            </a>
        </li>

        <li class="breadcrumb-item">
            <a href="javascript:void(0);">
                Schedule
            </a>
        </li>

    </ol>

</div>

@endsection



@section('button')

<a href="#addnew"
    data-toggle="modal"
    class="btn btn-primary btn-sm btn-flat">

    <i class="mdi mdi-plus mr-2"></i>
    Add

</a>

@endsection



@section('content')

@include('includes.flash')


<!-- Validation Errors -->
@if ($errors->any())

    <div class="alert alert-danger">

        <ul>

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif
<!-- End Validation Errors -->



<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-body">

                <div class="table-rep-plugin">

                    <div class="table-responsive mb-0"
                        data-pattern="priority-columns">

                        <table id="datatable-buttons"
                            class="table table-striped table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                            <thead>

                                <tr>

                                    <th data-priority="1">
                                        ID
                                    </th>

                                    <th data-priority="2">
                                        Shift
                                    </th>

                                    <th data-priority="3">
                                        Time In
                                    </th>

                                    <th data-priority="4">
                                        Time Out
                                    </th>

                                    <th data-priority="5">
                                        Lunch Break
                                    </th>

                                    <th data-priority="6">
                                        Working Time
                                    </th>

                                    <th data-priority="7">
                                        Action
                                    </th>

                                </tr>

                            </thead>



                            <tbody>

                                @foreach ($schedules as $schedule)

                                    @php

                                        // Parse Time
                                        $timeIn = \Carbon\Carbon::parse($schedule->time_in);

                                        $timeOut = \Carbon\Carbon::parse($schedule->time_out);

                                        // Total Minutes
                                        $totalMinutes = $timeIn->diffInMinutes($timeOut);

                                        // Lunch Break From Database
                                        $lunchBreak = $schedule->lunch_break;

                                        // Convert Break Hour to Minutes
                                        $breakMinutes = $lunchBreak * 60;

                                        // Final Working Minutes
                                        $workingMinutes = $totalMinutes - $breakMinutes;

                                        // Convert Hour & Minutes
                                        $workingHours = floor($workingMinutes / 60);

                                        $remainingMinutes = $workingMinutes % 60;

                                    @endphp


                                    <tr>

                                        <!-- ID -->
                                        <td>

                                            {{ $schedule->id }}

                                        </td>


                                        <!-- Shift -->
                                        <td>

                                            {{ $schedule->slug }}

                                        </td>


                                        <!-- Time In -->
                                        <td>

                                            {{ date('h:i A', strtotime($schedule->time_in)) }}

                                        </td>


                                        <!-- Time Out -->
                                        <td>

                                            {{ date('h:i A', strtotime($schedule->time_out)) }}

                                        </td>


                                        <!-- Lunch Break -->
                                        <td>

                                            {{ $schedule->lunch_break }} Hour

                                        </td>


                                        <!-- Working Time -->
                                        <td>

                                            {{ $workingHours }} Hour
                                            {{ $remainingMinutes }} Minute

                                        </td>


                                        <!-- Action -->
                                        <td>

                                            <a href="#edit{{ $schedule->slug }}"
                                                data-toggle="modal"
                                                class="btn btn-success btn-sm edit btn-flat">

                                                <i class='fa fa-edit'></i>
                                                Edit

                                            </a>


                                            <a href="#delete{{ $schedule->slug }}"
                                                data-toggle="modal"
                                                class="btn btn-danger btn-sm delete btn-flat">

                                                <i class='fa fa-trash'></i>
                                                Delete

                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



{{-- Edit/Delete Modal --}}
@foreach ($schedules as $schedule)

    @include('includes.edit_delete_schedule')

@endforeach



{{-- Add Modal --}}
@include('includes.add_schedule')

@endsection



@section('script')

<!-- Responsive-table -->
<script src="{{ URL::asset('plugins/RWD-Table-Patterns/dist/js/rwd-table.min.js') }}"></script>

<script>

    $(function () {

        $('.table-responsive').responsiveTable({
            addDisplayAllBtn: 'btn btn-secondary'
        });

    });

</script>

@endsection