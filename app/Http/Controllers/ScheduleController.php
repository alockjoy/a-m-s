<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Http\Requests\ScheduleEmp;

class ScheduleController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Display Schedule List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('admin.schedule')->with(
            'schedules',
            Schedule::all()
        );
    }



    /*
    |--------------------------------------------------------------------------
    | Store Schedule
    |--------------------------------------------------------------------------
    */

    public function store(ScheduleEmp $request)
    {
        // Validate Request
        $request->validated();


        // Create New Schedule
        $schedule = new Schedule;

        $schedule->slug = $request->slug;

        $schedule->time_in = $request->time_in;

        $schedule->time_out = $request->time_out;

        $schedule->lunch_break = $request->lunch_break;

        $schedule->save();


        // Success Message
        flash()->success(
            'Success',
            'Schedule has been created successfully!'
        );


        return redirect()->route('schedule.index');
    }



    /*
    |--------------------------------------------------------------------------
    | Update Schedule
    |--------------------------------------------------------------------------
    */

    public function update(ScheduleEmp $request, Schedule $schedule)
    {
        // Validate Request
        $request->validated();


        // Update Schedule
        $schedule->slug = $request->slug;

        $schedule->time_in = $request->time_in;

        $schedule->time_out = $request->time_out;

        $schedule->lunch_break = $request->lunch_break;

        $schedule->save();


        // Success Message
        flash()->success(
            'Success',
            'Schedule has been updated successfully!'
        );


        return redirect()->route('schedule.index');
    }



    /*
    |--------------------------------------------------------------------------
    | Delete Schedule
    |--------------------------------------------------------------------------
    */

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();


        // Success Message
        flash()->success(
            'Success',
            'Schedule has been deleted successfully!'
        );


        return redirect()->route('schedule.index');
    }
}