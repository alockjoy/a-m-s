<!-- Edit -->
<div class="modal fade" id="edit{{ $schedule->slug }}">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">

                <button type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <h4 class="modal-title">
                <b>Update Schedule</b>
            </h4>

            <!-- Modal Body -->
            <div class="modal-body text-left">

                <form class="form-horizontal"
                    method="POST"
                    action="{{ route('schedule.update', $schedule->slug) }}">

                    @csrf

                    <input type="hidden"
                        name="_method"
                        value="PUT">


                    <!-- Schedule Name -->
                    <div class="form-group">

                        <label for="name"
                            class="col-sm-3 control-label">

                            Name
                        </label>

                        <div class="bootstrap-timepicker">

                            <input type="text"
                                class="form-control timepicker"
                                id="name"
                                name="slug"
                                value="{{ $schedule->slug }}"
                                required>

                        </div>

                    </div>


                    <!-- Time In -->
                    <div class="form-group">

                        <label for="edit_time_in"
                            class="col-sm-3 control-label">

                            Time In
                        </label>

                        <div class="bootstrap-timepicker">

                            <input type="time"
                                class="form-control timepicker"
                                id="edit_time_in"
                                name="time_in"
                                value="{{ $schedule->time_in }}"
                                required>

                        </div>

                    </div>


                    <!-- Time Out -->
                    <div class="form-group">

                        <label for="edit_time_out"
                            class="col-sm-3 control-label">

                            Time Out
                        </label>

                        <div class="bootstrap-timepicker">

                            <input type="time"
                                class="form-control timepicker"
                                id="edit_time_out"
                                name="time_out"
                                value="{{ $schedule->time_out }}"
                                required>

                        </div>

                    </div>


                    <!-- Lunch Break -->
                    <div class="form-group">

                        <label for="lunch_break"
                            class="col-sm-3 control-label">

                            Lunch Break
                        </label>

                        <div class="bootstrap-timepicker">

                            <select class="form-control"
                                id="lunch_break"
                                name="lunch_break"
                                required>

                                <option value="">
                                    Select Lunch Break
                                </option>

                                <option value="1"
                                    {{ $schedule->lunch_break == 1 ? 'selected' : '' }}>

                                    1 Hour
                                </option>

                                <option value="2"
                                    {{ $schedule->lunch_break == 2 ? 'selected' : '' }}>

                                    2 Hours
                                </option>

                            </select>

                        </div>

                    </div>

            </div>


            <!-- Modal Footer -->
            <div class="modal-footer">

                <button type="button"
                    class="btn btn-default btn-flat pull-left"
                    data-dismiss="modal">

                    <i class="fa fa-close"></i>
                    Close
                </button>

                <button type="submit"
                    class="btn btn-success btn-flat">

                    <i class="fa fa-check-square-o"></i>
                    Update
                </button>

                </form>

            </div>

        </div>
    </div>
</div>



<!-- Delete -->
<div class="modal fade" id="delete{{ $schedule->slug }}">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Delete Header -->
            <div class="modal-header"
                style="align-items: center">

                <h4 class="modal-title">

                    <span class="employee_id">
                        Delete Schedule
                    </span>

                </h4>

                <button type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>


            <!-- Delete Body -->
            <div class="modal-body">

                <form class="form-horizontal"
                    method="POST"
                    action="{{ route('schedule.destroy', $schedule->slug) }}">

                    @csrf

                    {{ method_field('DELETE') }}

                    <div class="text-center">

                        <h6>
                            Are you sure you want to delete:
                        </h6>

                        <h2 class="bold del_employee_name">
                            {{ $schedule->slug }}
                        </h2>

                    </div>

            </div>


            <!-- Delete Footer -->
            <div class="modal-footer">

                <button type="button"
                    class="btn btn-default btn-flat pull-left"
                    data-dismiss="modal">

                    <i class="fa fa-close"></i>
                    Close
                </button>

                <button type="submit"
                    class="btn btn-danger btn-flat">

                    <i class="fa fa-trash"></i>
                    Delete
                </button>

                </form>

            </div>

        </div>
    </div>
</div>